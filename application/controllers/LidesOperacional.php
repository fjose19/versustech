<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class LidesOperacional extends CI_Controller {

    private $usuario_permissoes;

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }


        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );

        if($this->usuario_permissoes->lidesOperacional != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }

    }


    public function index() {
        
        $data = array(
            'titulo' => 'Lides Operacionais',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/instanciasWhatsapp.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/instanciasWhatsapp.js',
                'js/lides.js' // Arquivo JS customizado para as ações AJAX
            )
        );

        // Busca todos os registros da tabela LidesOperacional
        $data['lides'] = $this->core_model->get_all('LidesOperacional');

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('lides/index', $data);
        $this->load->view('layout/cadastros/footer');
    }

    // ------------------------------------------------------------------------
    // CARREGAR TELA DE ADICIONAR / EDITAR (Renderização das Views)
    // ------------------------------------------------------------------------
    public function form($controle = NULL) {
        if ($this->usuario_permissoes->clientes_add != '1') {
            redirect('alertas/permissaoacesso/0/0');
        }

        $data = array(
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'css/lides-operacional.css'
            ),
            'scripts' => array(
                'vendor/mask/jquery.mask.min.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/lides.js'
            )
        );

        if ($controle) {
            // Modo Edição
            $data['titulo'] = 'Editar Lide Operacional';
            $data['lide'] = $this->core_model->get_by_id('LidesOperacional', array('controle' => $controle));
            
            if (!$data['lide']) {
                show_404();
            }
        } else {
            // Modo Criação
            $data['titulo'] = 'Adicionar Lide Operacional';
            $data['lide'] = NULL;
        }

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('lides/form', $data);
        $this->load->view('layout/cadastros/footer');
    }

    // ------------------------------------------------------------------------
    // SALVAR / ATUALIZAR (Processamento AJAX Post)
    // ------------------------------------------------------------------------
    public function salvar() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        // Definição das validações do CI3
        $this->form_validation->set_rules('nome', 'Nome', 'required|max_length[50]');
        $this->form_validation->set_rules('whatsapp', 'WhatsApp', 'required|max_length[15]');
        $this->form_validation->set_rules('situacao', 'Situação', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
            echo json_encode($response);
            return;
        }

        // Mapeia e sanitiza as colunas que vêm do Post baseado na sua tabela
        $data = elements(
            array(
                'nome',
                'whatsapp',
                'vendaCancelada',
                'vendaAlterada',
                'apontamentoCCx',
                'fechamentoCCx',
                'recebimentoSangrias',
                'sangriaAlterada',
                'situacao',
                'motivoSituacao'
            ),
            $this->input->post()
        );

        // Define os valores padrões para os inputs do tipo 'checkbox' ou 'char(1)' caso venham vazios
        $data['vendaCancelada']     = $this->input->post('vendaCancelada') ? 'S' : 'N';
        $data['vendaAlterada']      = $this->input->post('vendaAlterada') ? 'S' : 'N';
        $data['apontamentoCCx']     = $this->input->post('apontamentoCCx') ? 'S' : 'N';
        $data['fechamentoCCx']      = $this->input->post('fechamentoCCx') ? 'S' : 'N';
        $data['recebimentoSangrias'] = $this->input->post('recebimentoSangrias') ? 'S' : 'N';
        $data['sangriaAlterada']    = $this->input->post('sangriaAlterada') ? 'S' : 'N';

        // Atualiza a data da situação caso ela mude
        $data['dtSituacao'] = date('Y-m-d H:i:s');

        $controle = $this->input->post('controle');

        if ($controle) {
            // EDITAR
            $condicao = array('controle' => $controle);
            

            try {
                    // Tenta realizar a ALTERACAO
                    $this->core_model->update('LidesOperacional', $data, $condicao);    
                    $response = array(
                        'status' => 'success', 
                        'message' => 'Lide atualizado com sucesso!'
                    );

                    echo json_encode($response);
                    
            } catch (Exception $e) {
                    // Captura qualquer erro de execução ou do banco de dados
                    $response = array(
                        'status' => 'error', 
                        'message' => 'enhuma alteração realizada ou erro ao salvar. Motivo: ' . $e->getMessage()
                    );
            
                    
                    echo json_encode($response);
            }


        } else {
            // CRIAR
            $data['criado_em'] = date('Y-m-d H:i:s');
            


            // verifica se o Lide ja existe
            $Lide = $this->core_model->get_by_id('LidesOperacional', array(
                'whatsapp' => $data['whatsapp']
            ));

            if($Lide){

                $response = array(
                        'status' => 'error', 
                        'message' => 'Lide ja está cadastrado!'
                );

                echo json_encode($response);
                exit();


            }
                    
                

            try {
                    // Tenta realizar a inserção
                    $this->core_model->insert('LidesOperacional', $data);
                    
                    $response = array(
                        'status' => 'success', 
                        'message' => 'Lide criado com sucesso!'
                    );

                    echo json_encode($response);
                    
            } catch (Exception $e) {
                    // Captura qualquer erro de execução ou do banco de dados
                    $response = array(
                        'status' => 'error', 
                        'message' => 'Erro ao criar o lide: ' . $e->getMessage()
                    );
            
                    
                echo json_encode($response);
            }
        }


    }
  
    public function salvarinstancia() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        // Definição das validações do CI3
        $this->form_validation->set_rules('nome', 'Nome', 'required|max_length[50]');
        $this->form_validation->set_rules('whatsapp', 'WhatsApp', 'required|max_length[15]');
        $this->form_validation->set_rules('cobranca', 'Cobranca', 'integer');
        $this->form_validation->set_rules('oferta', 'Oferta', 'integer');
        $this->form_validation->set_rules('venda', 'Venda', 'integer');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
            echo json_encode($response);
            return;
        }

        // Mapeia e sanitiza as colunas que vêm do Post baseado na sua tabela
        $data = elements(
            array(
                'nome',
                'whatsapp',
                'cobranca',
                'oferta',
                'venda',
            ),
            $this->input->post()
        );

        // Define os valores padrões para os inputs do tipo 'checkbox' ou 'char(1)' caso venham vazios
        $data['filial_Id'] = $_SESSION['idFilial'];

        $controle = $this->input->post('controle');

        if ($controle) {
            // EDITAR
            $condicao = array('controle' => $controle);
            

            try {
                    // Tenta realizar a ALTERACAO
                    $this->core_model->update('whatsapp', $data, $condicao);    
                    $response = array(
                        'status' => 'success', 
                        'message' => 'Instancia atualizada com sucesso!'
                    );

                    echo json_encode($response);
                    
            } catch (Exception $e) {
                    // Captura qualquer erro de execução ou do banco de dados
                    $response = array(
                        'status' => 'error', 
                        'message' => 'Nenhuma alteração realizada ou erro ao salvar. Motivo: ' . $e->getMessage()
                    );
            
                    
                    echo json_encode($response);
            }


        } else {
            // CRIAR
            $data['criado_em'] = date('Y-m-d H:i:s');
            
            // verifica se o Lide ja existe
            $Instancia = $this->core_model->get_by_id('whatsapp', array(
                'whatsapp'  => $data['whatsapp'],
                'filial_id' => $_SESSION['idFilial']
            ));

            if($Instancia){

                $response = array(
                        'status' => 'error', 
                        'message' => 'Instancia ja está cadastrado!'
                );

                echo json_encode($response);
                exit();


            }
                    
                

            try {
                    // Tenta realizar a inserção
                    $this->core_model->insert('whatsapp', $data);
                    
                    $response = array(
                        'status' => 'success', 
                        'message' => 'Lide criado com sucesso!'
                    );

                    echo json_encode($response);
                    
            } catch (Exception $e) {
                    // Captura qualquer erro de execução ou do banco de dados
                    $response = array(
                        'status' => 'error', 
                        'message' => 'Erro ao criar o lide: ' . $e->getMessage()
                    );
            
                    
                echo json_encode($response);
            }
        }


    }

    // ------------------------------------------------------------------------
    // DELETAR (Processamento AJAX)
    // ------------------------------------------------------------------------
    public function deletar() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $controle = $this->input->post('controle');

        if ($controle) {
            $condicao = array('controle' => $controle);
            
            
            try {
                    // Tenta realizar a inserção
                    $this->core_model->delete('LidesOperacional', $condicao);
                    
                    $response = array(
                        'status' => 'success', 
                        'message' => 'Lide deletado com sucesso!'
                    );

                    echo json_encode($response);
                    
            } catch (Exception $e) {
                    // Captura qualquer erro de execução ou do banco de dados
                    $response = array(
                        'status' => 'error', 
                        'message' => 'Erro ao tentar deletar o lide. Motivo: ' . $e->getMessage()
                    );
            
                    
                    echo json_encode($response);
            }
            
        } else {
            $response = array('status' => 'error', 'message' => 'ID de controle inválido.');
            echo json_encode($response);
        }

        
    }
}