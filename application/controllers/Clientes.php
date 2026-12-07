<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Clientes extends CI_Controller
{

    private $usuario_permissoes;

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');
            redirect('login');
        };

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

        $this->load->model('vendas_model');
        $this->load->model('Receber_model');

        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );

        if($this->usuario_permissoes->clientes_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }

    }

    public function index()
    {


        if($this->usuario_permissoes->clientes_index != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $data = array(
            'titulo' => 'Clientes Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'js/clientes.js',
                'js/endereco.js',
                'js/busca-cidade.js'
            ),
            'clientes' => $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_nome')),
            
        );


        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('clientes/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function imobile()
    {


        if($this->usuario_permissoes->clientes_index != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $data = array(
            'titulo' => 'Clientes Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'css/clientes.css',
                 'css/menu-iMobile.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/clientes/iMobileClientes.js',
                'js/buscacnpjMobile.js',
                'js/endereco.js',
                'js/busca-cidade.js'
            ),
            'clientes' => $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_nome')),
            
        );



        $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
        $data['idFilial'] = $this->input->post('idFilial');

                if (!is_null($data['idFilial'])) {


                    $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                    $_SESSION['idFilial'] = $this->input->post('idFilial');
                    $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
                }
           

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
                



        $this->load->view('layout/cadastros/header-iMobile', $data);
        $this->load->view('clientes/imobile');
        $this->load->view('layout/cadastros/footer-iMobile');

    }


    public function add()
    {

        $this->form_validation->set_rules('cliente_nome', '', 'required|max_length[100]');
        $this->form_validation->set_rules('cliente_apelido', '', 'required|max_length[50]');

        $cliente_tipo = $this->input->post('cliente_tipo');

        if (!empty($this->input->post('cliente_fone'))) {
            $this->form_validation->set_rules('cliente_fone', '', 'trim|max_length[15]');
        }

        if (!empty($this->input->post('cliente_fone2'))) {
            $this->form_validation->set_rules('cliente_fone2', '', 'trim|max_length[15]');
        }


        $this->form_validation->set_rules('cliente_email', '', 'trim|valid_email|max_length[50]');
        $this->form_validation->set_rules('cliente_rg_ie', '', 'trim|max_length[20]');

        if ($this->form_validation->run()) {

            
            $data = elements(
                array(
                    'cliente_email',
                    'cliente_fone',
                    'cliente_fone2',
                    'cliente_ativo',
                    'cliente_motivo_ativo',
                    'cliente_est_civil',
                    'cliente_tipo',
                    'cliente_tabela_preco'
                ),
                $this->input->post()
            );



            $data['cliente_nome'] = strtoupper(tirarAcentos($this->input->post('cliente_nome')));
            $data['cliente_apelido'] = strtoupper(tirarAcentos($this->input->post('cliente_apelido')));
            $data['cliente_pai'] = strtoupper(tirarAcentos($this->input->post('cliente_pai')));
            $data['cliente_mae'] = strtoupper(tirarAcentos($this->input->post('cliente_mae')));

            $cliente_tipo = $this->input->post('cliente_tipo');
            $dt_nascimento = $this->input->post('cliente_dt_nascimento');

            if ($dt_nascimento) {
                $data['cliente_dt_nascimento'] = $dt_nascimento;
            }

            $dt_credito = $this->input->post('cliente_dt_credito');

            if ($dt_credito) {
                $data['cliente_dt_credito'] = $dt_credito;
            }

            if ($this->input->post('cliente_credito_liberado') == '') {
                $data['cliente_credito_liberado'] = 0;
            } else {
                $data['cliente_credito_liberado'] = str_replace(',', '', $this->input->post('cliente_credito_liberado'));
            }

            if ($cliente_tipo == 1) {
                $data['cliente_cpf_cnpj'] =  preg_replace('/[^0-9]/', '', $this->input->post('cliente_cpf'));
                $data['cliente_rg_ie'] = preg_replace('/[^0-9]/', '', $this->input->post('cliente_rg'));
            } else {
                $data['cliente_cpf_cnpj'] = preg_replace('/[^0-9]/', '', $this->input->post('cliente_cnpj'));
                $data['cliente_rg_ie'] = preg_replace('/[^0-9]/', '', $this->input->post('cliente_ie'));
            }

            $ult_reg = $this->core_model->get_increment('cliente_id', 'clientes', array('franquia' => $_SESSION['franquia']));

            $id = 0;
            if ($ult_reg) {
                $id = $ult_reg->id + 1;
            } else {
                $id = 1;
            }

            $data['cliente_id'] = $id;

            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['cliente_dt_cadastro'] = date('y/m/d H:i:s');
            $data['cliente_user_id_cad'] = $this->session->userdata('user_id');

            // Enderecos
            $cep = $this->input->post('cep');
            $uf = $this->input->post('uf');
            $ibge = $this->input->post('ibge');
            $cidade = $this->input->post('cidade');
            $bairro = $this->input->post('bairro');
            $logradouro = $this->input->post('logradouro');
            $complemento = $this->input->post('complemento');
            $referencia = $this->input->post('referencia');
            $tipoEndereco = $this->input->post('tipoEndereco');

            $data = html_escape($data);

            if($uf != ''){
            
                for ($i = 0; $i < count($tipoEndereco); $i++) {
                    if ($tipoEndereco[$i] == 'Residencia') {
                        $data['cliente_uf'] = strtoupper($uf[$i]);
                        $data['cliente_cep'] = strtoupper($cep[$i]);
                        $data['cliente_cmunicipio'] = strtoupper($ibge[$i]);
                        $data['cliente_xmunicipio'] = strtoupper($cidade[$i]);
                        $data['cliente_endereco'] = strtoupper($logradouro[$i]);
                        $data['cliente_bairro'] = strtoupper($bairro[$i]);
                        $data['cliente_tipo_endereco'] = strtoupper($tipoEndereco[$i]);
                        $data['cliente_endereco_compl'] = strtoupper($complemento[$i]);
                        $data['cliente_endereco_referencia'] = strtoupper($referencia[$i]);
                    }
                }

                
            }

            

            $this->core_model->insert('clientes', $data);


            if($uf != ''){
            
                // Grava na tabela endrecos do cliente
                for ($i = 0; $i < count($tipoEndereco); $i++) {
    
                    $aEndereco = array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_id' => $id,
                        'tipo_endereco' => $tipoEndereco[$i],
                        'cep' => $cep[$i],
                        'uf' => strtoupper($uf[$i]),
                        'ibge' => $ibge[$i],
                        'cidade' => $cidade[$i],
                        'logradouro' => $logradouro[$i],
                        'bairro' => $bairro[$i],
                        'complemento' => $complemento[$i],
                        'referencia' => $referencia[$i]
                    );
    
                    $aEndereco = html_escape($aEndereco);
                    $this->core_model->insert('clientes_enderecos', $aEndereco);
                }

            
            }

            


            redirect('clientes');
        } else {

            // Erro de Validação      
            
            if($this->usuario_permissoes->clientes_add != '1'){
                redirect('alertas/permissaoacesso/0/0');
            }

            $data = array(
                'titulo' => 'Clientes Cadastrados',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'vendor/sweetalert2/sweetalert2.js',
                    'js/demo/datatables-demo.js',
                    'js/clientes.js',
                    'js/endereco.js',

                )
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('clientes/add');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function add_ajax()
    {

   

            try {

                $data = elements(
                    array(
                        
                        'cliente_email',
                        'cliente_fone',
                        'cliente_fone2',
                        'cliente_uf',
                        'cliente_cep',
                        'cliente_cmunicipio',
                        'cliente_xmunicipio',
                        'cliente_endereco',
                        'cliente_bairro',
                        'cliente_ativo',
                        'cliente_motivo_credito',
                        'cliente_est_civil',
                        'cliente_tabela_preco',
                        'cliente_endereco_compl',
                        'cliente_endereco_referencia'
                    ),
                    $this->input->post()
                );

                $data['cliente_nome'] = strtoupper(tirarAcentos($this->input->post('cliente_nome')));
                $data['cliente_apelido'] = strtoupper(tirarAcentos($this->input->post('cliente_apelido')));
                $data['cliente_pai'] = strtoupper(tirarAcentos($this->input->post('cliente_pai')));
                $data['cliente_mae'] = strtoupper(tirarAcentos($this->input->post('cliente_mae')));

                $cliente_tipo = $this->input->post('cliente_tipo');
                $dt_nascimento = $this->input->post('cliente_dt_nascimento');

                if ($dt_nascimento) {
                    $data['cliente_dt_nascimento'] = $dt_nascimento;
                }

                $dt_credito = $this->input->post('cliente_dt_credito');

                if ($dt_credito) {
                    $data['cliente_dt_credito'] = $dt_credito;
                }

                if ($this->input->post('cliente_credito_liberado') == '') {
                    $data['cliente_credito_liberado'] = 0;
                } else {
                    $data['cliente_credito_liberado'] = str_replace(',', '', $this->input->post('cliente_credito_liberado'));
                }

                $data['cliente_cpf_cnpj'] = preg_replace('/\D/', '', $this->input->post('cliente_cpf')); 
                $data['cliente_rg_ie'] = strtoupper( $this->input->post('cliente_rg')); 
                $data['cliente_motivo_ativo'] = $this->input->post('cliente_motivo_credito');

                $qtd_digitos = strlen($data['cliente_cpf_cnpj']);


                if($qtd_digitos < 13){
                  $data['cliente_tipo'] = 1 ; // Pessoa Fisica  
                } else {
                  $data['cliente_tipo'] = 2 ; // Pessoa Juridica 
                }

                $data['cliente_uf'] = strtoupper($this->input->post('cliente_uf'));

                $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'clientes', array('franquia' => $_SESSION['franquia']));

                $id = 0;
                if ($ult_reg) {
                    $id = $ult_reg->cliente_id + 1;
                } else {
                    $id = 1;
                }

                $data['cliente_id'] = $id;
                $data['filial_id'] = $_SESSION['idFilial']; 
                $data['franquia'] = $_SESSION['franquia'];
                $data['cliente_dt_cadastro'] = date('y/m/d H:i:s');
                $data['cliente_user_id_cad'] = $this->session->userdata('user_id');

                $data = html_escape($data);

                $this->core_model->insert('clientes', $data);

                $saida = [
                    'status' => 'CADASTRADO',
                    'cliente_id' => $id,
                ];
                    

                echo json_encode($saida);
            } catch (Exception $e) {
                echo json_encode($e->getMessage());
            }
        
    }

    public function editAjax()
    {

   

            try {

                $data = elements(
                    array(
                       
                        'cliente_email',
                        'cliente_fone',
                        'cliente_fone2',
                        'cliente_uf',
                        'cliente_cep',
                        'cliente_cmunicipio',
                        'cliente_xmunicipio',
                        'cliente_endereco',
                        'cliente_bairro',
                        'cliente_ativo',
                        'cliente_motivo_credito',
                        'cliente_est_civil',
                        'cliente_tabela_preco',
                        'cliente_endereco_compl',
                        'cliente_endereco_referencia'
                    ),
                    $this->input->post()
                );

                $data['cliente_nome'] = strtoupper(tirarAcentos($this->input->post('cliente_nome')));
                $data['cliente_apelido'] = strtoupper(tirarAcentos($this->input->post('cliente_apelido')));
                $data['cliente_pai'] = strtoupper(tirarAcentos($this->input->post('cliente_pai')));
                $data['cliente_mae'] = strtoupper(tirarAcentos($this->input->post('cliente_mae')));

                $cliente_tipo = $this->input->post('cliente_tipo');
                $dt_nascimento = $this->input->post('cliente_dt_nascimento');

                if ($dt_nascimento) {
                    $data['cliente_dt_nascimento'] = $dt_nascimento;
                }

                $dt_credito = $this->input->post('cliente_dt_credito');

                if ($dt_credito) {
                    $data['cliente_dt_credito'] = $dt_credito;
                }

                if ($this->input->post('cliente_credito_liberado') == '') {
                    $data['cliente_credito_liberado'] = 0;
                } else {
                    $data['cliente_credito_liberado'] = str_replace(',', '', $this->input->post('cliente_credito_liberado'));
                }

                $data['cliente_cpf_cnpj'] = preg_replace('/\D/', '', $this->input->post('cliente_cpf')); 
                $data['cliente_rg_ie'] = strtoupper( $this->input->post('cliente_rg')); 
                $data['cliente_motivo_ativo'] = $this->input->post('cliente_motivo_credito');

                $qtd_digitos = strlen($data['cliente_cpf_cnpj']);


                if($qtd_digitos < 13){
                  $data['cliente_tipo'] = 1 ; // Pessoa Fisica  
                } else {
                  $data['cliente_tipo'] = 2 ; // Pessoa Juridica 
                }

                $data['cliente_uf'] = strtoupper($this->input->post('cliente_uf'));

                $data = html_escape($data);

                $this->core_model->update('clientes', 
                                   $data, 
                                   array(
                                    'franquia'   => $_SESSION['franquia'], 
                                    'filial_id'  => $_SESSION['idFilial'],
                                    'cliente_id' => $this->input->post('cliente_id')
                                    )
                );


                
                $saida = [
                    'status' => 'ATUALIZADO',
                    'cliente_id' => $this->input->post('cliente_id'),
                ];
                    

                echo json_encode($saida);
            } catch (Exception $e) {
                echo json_encode($e->getMessage());
            }
        
    }

  

    public function edit($cliente_id = NULL)
    {
        if (!$cliente_id || !$this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id))) {
            $this->session->set_flashdata('error', 'Cliente não localizado');

            redirect('clientes');
        } else {

            $this->form_validation->set_rules('cliente_nome', '', 'required|max_length[100]');
            $this->form_validation->set_rules('cliente_apelido', '', 'required|max_length[50]');

            $cliente_tipo = $this->input->post('cliente_tipo');

            if (!empty($this->input->post('cliente_fone'))) {
                $this->form_validation->set_rules('cliente_fone', '', 'trim|max_length[15]');
            }

            if (!empty($this->input->post('cliente_fone2'))) {
                $this->form_validation->set_rules('cliente_fone2', '', 'trim|max_length[15]');
            }


            $this->form_validation->set_rules('cliente_email', '', 'trim|valid_email|max_length[50]');

            if ($this->form_validation->run()) {

                $data = elements(
                    array(
                        'cliente_email',
                        'cliente_fone',
                        'cliente_fone2',
                        'cliente_ativo',
                        'cliente_motivo_ativo',
                        'cliente_est_civil',
                        'cliente_tipo',
                        'cliente_tabela_preco'
                    ),
                    $this->input->post()
                );

                $data['cliente_nome'] = strtoupper(tirarAcentos($this->input->post('cliente_nome')));
                $data['cliente_apelido'] = strtoupper(tirarAcentos($this->input->post('cliente_apelido')));
                $data['cliente_pai'] = strtoupper(tirarAcentos($this->input->post('cliente_pai')));
                $data['cliente_mae'] = strtoupper(tirarAcentos($this->input->post('cliente_mae')));
            

                $cliente_tipo = $this->input->post('cliente_tipo');
                $dt_nascimento = $this->input->post('cliente_dt_nascimento');

                if ($dt_nascimento) {
                    $data['cliente_dt_nascimento'] = $dt_nascimento;
                }

                $dt_credito = $this->input->post('cliente_dt_credito');

                if ($dt_credito) {
                    $data['cliente_dt_credito'] = $dt_credito;
                }

                if ($this->input->post('cliente_credito_liberado') == '') {
                    $data['cliente_credito_liberado'] = 0;
                } else {
                    $data['cliente_credito_liberado'] = str_replace(',', '', $this->input->post('cliente_credito_liberado'));
                }

                if ($cliente_tipo == 1) {
                    $data['cliente_cpf_cnpj'] = $this->input->post('cliente_cpf');
                    $data['cliente_rg_ie'] = $this->input->post('cliente_rg');

                } else {
                    $data['cliente_cpf_cnpj'] = $this->input->post('cliente_cnpj');
                    $data['cliente_rg_ie'] = $this->input->post('cliente_ie');
                }


                // Enderecos
                $cep = $this->input->post('cep');
                $uf = $this->input->post('uf');
                $ibge = $this->input->post('ibge');
                $cidade = $this->input->post('cidade');
                $bairro = $this->input->post('bairro');
                $logradouro = $this->input->post('logradouro');
                $complemento = $this->input->post('complemento');
                $referencia = $this->input->post('referencia');
                $tipoEndereco = $this->input->post('tipoEndereco');

                $data = html_escape($data);

                for ($i = 0; $i < count($tipoEndereco); $i++) {
                    if ($tipoEndereco[$i] == 'Residencia') {
                        $data['cliente_uf'] = strtoupper($uf[$i]);
                        $data['cliente_cep'] = strtoupper($cep[$i]);
                        $data['cliente_cmunicipio'] = strtoupper($ibge[$i]);
                        $data['cliente_xmunicipio'] = strtoupper($cidade[$i]);
                        $data['cliente_endereco'] = strtoupper($logradouro[$i]);
                        $data['cliente_bairro'] = strtoupper($bairro[$i]);
                        $data['cliente_tipo_endereco'] = strtoupper($tipoEndereco[$i]);
                        if($complemento != '')
                        $data['cliente_endereco_compl'] = strtoupper($complemento[$i]);

                        if($referencia != '')
                        $data['cliente_endereco_referencia'] = strtoupper($referencia[$i]);
                    }
                }


                $data = html_escape($data);

                $this->core_model->update('clientes', $data, array('franquia' => $_SESSION['franquia'], 'cliente_id'=>$cliente_id));

                // Grava na tabela endrecos do cliente
                $this->core_model->delete('clientes_enderecos', array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$cliente_id));

                for ($i = 0; $i < count($tipoEndereco); $i++) {

                    $aEndereco = array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_id' => $cliente_id,
                        'tipo_endereco' => $tipoEndereco[$i],
                        'cep' => $cep[$i],
                        'uf' => strtoupper($uf[$i]),
                        'ibge' => $ibge[$i],
                        'cidade' => $cidade[$i],
                        'logradouro' => $logradouro[$i],
                        'bairro' => $bairro[$i],
                        'complemento' => $complemento[$i],
                        'referencia' => $referencia[$i]
                    );

                    $aEndereco = html_escape($aEndereco);
                    $this->core_model->insert('clientes_enderecos', $aEndereco);
                }

                redirect('clientes');
            } else {

                if($this->usuario_permissoes->clientes_edit != '1'){
                    redirect('alertas/permissaoacesso/0/0');
                }

                $data = array(
                    'titulo' => 'Editar Clientes Cadastrados',
                    'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                    'styles' => array(
                        'vendor/datatables/dataTables.bootstrap4.min.css',
                        'vendor/datatables/dataTables.bootstrap4.css'
                    ),
                    'scripts' => array(
                        'vendor/datatables/jquery.dataTables.min.js',
                        'vendor/datatables/dataTables.bootstrap4.min.js',
                        'vendor/datatables/app.js',
                        'vendor/mask/jquery.mask.min.js',
                        'vendor/mask/app.js',
                        'vendor/sweetalert2/sweetalert2.js',
                        'js/demo/datatables-demo.js',
                        'js/clientes.js',
                        'js/endereco.js',
    
                    ),
                    'cliente' => $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'], 'cliente_id'=>$cliente_id)),
                    'cliente_id' =>$cliente_id
                );

               
                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('clientes/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function del($cliente_id = NULL)
    {
        if (!$cliente_id || !$this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id))) {
            $this->session->set_flashdata('error', 'Cliente não localizado');
            redirect('clientes');
        } else {

            if($this->usuario_permissoes->clientes_del != '1'){
                redirect('alertas/permissaoacesso/0/0');
            }

            $this->core_model->delete('clientes_enderecos',array('franquia'=>$_SESSION['franquia'], 'clientes_id'=>$cliente_id));

            $this->core_model->delete('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id));
            redirect('clientes');
        }
    }

    public function delAjax($cliente_id = NULL)
    {

        if (!$cliente_id || !$this->core_model->get_by_id('clientes', array(
            'franquia' => $_SESSION['franquia'], 
            'cliente_id' => $cliente_id,
            'filial_id'  => $_SESSION['idFilial']
            ))) {
            

                $aRetorno = [
                    'tem_erro' => true,
                    'permissao'=> '0',
                    'temVendas'=> '1'
                ];


        } else {

            $permissao = '1';
            if($this->usuario_permissoes->clientes_del != '1'){
                $permissao = '0';
            }

            $vendas = $this->core_model->get_by_id('vendas',array(
                'franquia' =>$_SESSION['franquia'], 
                'filial_id'=>$_SESSION['idFilial'], 
                'cliente_id'=>$cliente_id));
            
            $temVendas = '0';
            if($vendas){
                $temVendas = '1';
            };

            if($permissao == '0' || $temVendas == '1'){
                $aRetorno = [
                    'tem_erro' => true,
                    'permissao'=> $permissao,
                    'temVendas'=> $temVendas
                ];
            } else {

                $this->core_model->delete('clientes', array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id'=> $_SESSION['idFilial'], 
                    'cliente_id' => $cliente_id));
                
                $aRetorno = [
                    'tem_erro' => false,
                    'permissao'=> $permissao,
                    'temVendas'=> $temVendas
                ];

            }

            
            
        }

        echo json_encode($aRetorno);

    }


    public function pdf_rel_clientes()
    {

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia']));

        //buscar dados dos clientes por estado
        if ($this->input->post('tipo_rel') == 'uf') {
            if ($this->input->post('ordenar') == '1') {
                $clientes = $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_uf' => strtoupper($this->input->post('uf'))), 'cliente_id');
            }
            if ($this->input->post('ordenar') == '2') {
                $clientes = $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_uf' => strtoupper($this->input->post('uf'))), 'cliente_nome');
            }
        }

        // buscar dados dos clientes por estado e cidade
        if ($this->input->post('tipo_rel') == 'municipio') {
            if ($this->input->post('ordenar') == '1') {
                $clientes = $this->core_model->get_all_order(
                    'clientes',
                    array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_uf' => strtoupper($this->input->post('uf')),
                        'cliente_cmunicipio' => $this->input->post('municipio')
                    ),
                    'cliente_id'
                );
            }
            if ($this->input->post('ordenar') == '2') {
                $clientes = $this->core_model->get_all_order(
                    'clientes',
                    array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_uf' => strtoupper($this->input->post('uf')),
                        'cliente_cmunicipio' => $this->input->post('municipio')
                    ),
                    'cliente_nome'
                );
            }
        }

        // buscar dados dos clientes por aniversário
        if ($this->input->post('tipo_rel') == 'nascimento') {
            if ($this->input->post('ordenar') == '1') {
                $clientes = $this->core_model->get_all_order(
                    'clientes',
                    array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_uf' => strtoupper($this->input->post('uf')),
                        'MONTH(cliente_dt_nascimento)' => date('m')
                    ),
                    'cliente_id'
                );
            }
            if ($this->input->post('ordenar') == '2') {
                $clientes = $this->core_model->get_all_order(
                    'clientes',
                    array(
                        'franquia' => $_SESSION['franquia'],
                        'cliente_uf' => strtoupper($this->input->post('uf')),
                        'MONTH(cliente_dt_nascimento)' => date('m')
                    ),
                    'cliente_nome'
                );
            }
        }

        $file_name = 'Rel_Cliente&nbsp;_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Relatorio Clientes</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .=        '<table width="100%"> ';
        $html .=           '<tr>';
        $html .=              '<td style="width:70%; font-size:14px" colspan="5">'
            . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
            . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
            . '</td>';

        $html .=            '</tr>';

        $html .=            '<tr>';
        $html .=                '<td colspan="5" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
            . '<strong> RELATÓRIO DE CLIENTES</strong><br/>'
            . '</td>';

        $html .=            '</tr>';
        $html .=         '</table>';


        // cabeçalho da vendas
        $html .=  '<table width="100%"> ';
        $html .=    '<tr>';
        $html .=       '<td width="35%" style=" border-bottom:1px solid; font-size:11px">Nome Razão</td>';
        $html .=       '<td width="12%" style=" border-bottom:1px solid; font-size:11px">CPF/CNPJ</td>';
        $html .=       '<td width="17%" style=" border-bottom:1px solid; font-size:11px">Apelido</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:11px">Cidade</td>';
        $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px;">Estado</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:11px;">Fone</td>';
        $html .=    '</tr>';

        foreach ($clientes as $row) {

            // dados do relatório
            $html .=    '<tr>';
            $html .=       '<td width="40%" style="font-size:11px">' . $row->cliente_nome . '</td>';
            $html .=       '<td width="5%" style=" font-size:11px;">' . $row->cliente_cpf_cnpj . '</td>';
            $html .=       '<td width="10%" style=" font-size:11px">' .  $row->cliente_apelido . '</td>';
            $html .=       '<td width="5%" style=" font-size:11px">' .  $row->cliente_xmunicipio . '</td>';
            $html .=       '<td width="2%" style=" font-size:11px; width:2% !important">' .  $row->cliente_uf . '</td>';
            $html .=       '<td width="10%" style=" font-size:11px">' . $row->cliente_fone . '</td>';
            $html .=    '</tr>';
        }

        $html .= '</table>';

        $html .= '</body>';
        $html .= '</html>';

        $this->pdf->createPDF($html, $file_name, false);
    }

    public function view_enderecos($cliente_id = NULL){
        
         if($cliente_id){
             $dados = $this->core_model->get_all_order('clientes_enderecos',array('franquia'=>$_SESSION['franquia'], 'cliente_id'=>$cliente_id));

            if($dados){
                 $a = array(
                     'status' => '200',
                     'dados' => $dados
                 );

            } else {
                 $a = array(
                     'status' => '500'
                 );
            }

            echo json_encode($a);
        } else {
            $a = array(
                'status' => '500'
            );  

            echo json_encode($a);
        }

    }

    /* Verificando se o email EXITE */
    /* Verificando se o email EXITE */

    public function check_email($cliente_email)
    {

        $cliente_id = $this->input->post('cliente_id');

        if ($this->core_model->get_by_id('clientes', array('cliente_id' => $cliente_id))) {
            $this->form_validation->set_message('check_email', 'Esse Email ja existe!');
            return FALSE;
        } else {
            return TRUE;
        }
    }


    /* Verificando se o RG JA EXITE */

    public function check_rg_ie($cliente_rg_ie)
    {

        $cliente_id = $this->input->post('cliente_id');
        $franquia = $this->input->post('franquia');


        if ($this->core_model->get_by_id('clientes', array('cliente_rg_ie' => $cliente_rg_ie, 'cliente_id !=' => $cliente_id, 'franquia' => $franquia))) {
            $this->form_validation->set_message('check_rg_ie', 'Esse Documento ja existe!');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function valida_cnpj($cnpj)
    {

        $franquia = $this->input->post('franquia');

        // Verifica se um número foi informado
        if (empty($cnpj)) {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;
        }

        if ($this->input->post('cliente_id')) {

            $cliente_id = $this->input->post('cliente_id');

            if ($this->core_model->get_by_id('clientes', array('cliente_id !=' => $cliente_id, 'cliente_cpf_cnpj' => $cnpj, 'franquia' => $franquia))) {
                $this->form_validation->set_message('valida_cnpj', 'Esse CNPJ já existe');
                return FALSE;
            }
        }

        // Elimina possivel mascara
        $cnpj = preg_replace("/[^0-9]/", "", $cnpj);
        $cnpj = str_pad($cnpj, 14, '0', STR_PAD_LEFT);


        // Verifica se o numero de digitos informados é igual a 11 
        if (strlen($cnpj) != 14) {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;
        }

        // Verifica se nenhuma das sequências invalidas abaixo 
        // foi digitada. Caso afirmativo, retorna falso
        else if (
            $cnpj == '00000000000000' ||
            $cnpj == '11111111111111' ||
            $cnpj == '22222222222222' ||
            $cnpj == '33333333333333' ||
            $cnpj == '44444444444444' ||
            $cnpj == '55555555555555' ||
            $cnpj == '66666666666666' ||
            $cnpj == '77777777777777' ||
            $cnpj == '88888888888888' ||
            $cnpj == '99999999999999'
        ) {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;

            // Calcula os digitos verificadores para verificar se o
            // CPF é válido
        } else {

            $j = 5;
            $k = 6;
            $soma1 = "";
            $soma2 = "";

            for ($i = 0; $i < 13; $i++) {

                $j = $j == 1 ? 9 : $j;
                $k = $k == 1 ? 9 : $k;

                //$soma2 += ($cnpj{$i} * $k);
                //$soma2 = intval($soma2) + ($cnpj{$i} * $k); //Para PHP com versão < 7.4
                $soma2 = intval($soma2) + ($cnpj[$i] * $k); //Para PHP com versão > 7.4

                if ($i < 12) {
                    //$soma1 = intval($soma1) + ($cnpj{$i} * $j); //Para PHP com versão < 7.4
                    $soma1 = intval($soma1) + ($cnpj[$i] * $j); //Para PHP com versão > 7.4
                }

                $k--;
                $j--;
            }

            $digito1 = $soma1 % 11 < 2 ? 0 : 11 - $soma1 % 11;
            $digito2 = $soma2 % 11 < 2 ? 0 : 11 - $soma2 % 11;

            if (!($cnpj[12] == $digito1) and ($cnpj[13] == $digito2)) {
                $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
                return false;
            } else {
                return true;
            }
        }
    }

    public function valida_cpf($cpf)
    {

        if ($this->input->post('cliente_id')) {
            $franquia = $this->input->post('franquia');

            $cliente_id = $this->input->post('cliente_id');

            if ($this->core_model->get_by_id('clientes', array('cliente_id !=' => $cliente_id, 'cliente_cpf_cnpj' => $cpf, 'franquia' => $franquia))) {
                $this->form_validation->set_message('valida_cpf', 'Este CPF já existe');
                return FALSE;
            }
        }

        $cpf = str_pad(preg_replace('/[^0-9]/', '', $cpf), 11, '0', STR_PAD_LEFT);
        // Verifica se nenhuma das sequências abaixo foi digitada, caso seja, retorna falso
        if (strlen($cpf) != 11 || $cpf == '00000000000' || $cpf == '11111111111' || $cpf == '22222222222' || $cpf == '33333333333' || $cpf == '44444444444' || $cpf == '55555555555' || $cpf == '66666666666' || $cpf == '77777777777' || $cpf == '88888888888' || $cpf == '99999999999') {

            $this->form_validation->set_message('valida_cpf', 'Por favor digite um CPF válido');
            return FALSE;
        } else {
            // Calcula os números para verificar se o CPF é verdadeiro
            for ($t = 9; $t < 11; $t++) {
                for ($d = 0, $c = 0; $c < $t; $c++) {
                    //$d += $cpf{$c} * (($t + 1) - $c); // Para PHP com versão < 7.4
                    $d += $cpf[$c] * (($t + 1) - $c); // Para PHP com versão < 7.4
                }
                $d = ((10 * $d) % 11) % 10;
                if ($cpf[$c] != $d) {
                    $this->form_validation->set_message('valida_cpf', 'Por favor digite um CPF válido');
                    return FALSE;
                }
            }
            return TRUE;
        }
    }

    public function buscar_cliente_cpf($cpf = NULL){

         $dados = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'], 'cliente_cpf_cnpj'=>preg_replace('/[^0-9]/', '', $cpf)));
         $enderecos = $this->core_model->get_all('clientes_enderecos',array('franquia'=>$_SESSION['franquia'], 'cliente_id'=>$dados->cliente_id));

         $qtde = count($enderecos) -1;
         

         if($dados){
            $retorno = [
                'tem_erro' => false,
                'dados'    => $dados,
                'endereco' =>  $enderecos[$qtde],
            ];
         } else {
            $retorno = [
                'tem_erro' => true,
                'dados'    => $dados,
                'endereco' => $enderecos[$qtde]
            ];
         }

         
         echo json_encode($retorno);

    }

    public function buscar_cliente_id(){
        $cliente_id = $this->input->get('cliente_id');

        $dados = $this->core_model->get_by_id('clientes', array(
            'franquia'  => $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial'],
            'cliente_id'=> $cliente_id
        ));


        echo json_encode($dados);
    }
 
    public function buscar_cliente_Ajax(){

        $tipo = $this->input->get('tipo');
        $valor = $this->input->get('txtpesquisa');

        if($tipo == ''){
             $dados = $this->core_model->get_all_order('clientes', array(
            'franquia'  => $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial']
             , 'cliente_nome'));
        }
        if($tipo == 'codigo'){
             $dados = $this->core_model->get_all_order('clientes', array(
            'franquia'  => $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial'],
            'cliente_id'=> $valor
             ,'cliente_nome'));
        }
        if($tipo == 'email'){
             $dados = $this->core_model->get_all_order('clientes', array(
            'franquia'     => $_SESSION['franquia'],
            'filial_id'    => $_SESSION['idFilial'],
            'cliente_email'=> $valor
             , 'cliente_nome'));
        }

        if($tipo == 'cpf' || $tipo == 'cnpj'){
             $dados = $this->core_model->get_all_order('clientes', array(
            'franquia'     => $_SESSION['franquia'],
            'filial_id'    => $_SESSION['idFilial'],
            'cliente_cpf_cnpj'=> $valor
             ,
             'cliente_nome'
             ));
        }
        if($tipo == 'nome'){
                $dados = $this->core_model->get_all_like(
                    'clientes',
                    array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id'    => $_SESSION['idFilial'],
                    ),
                    'cliente_nome', strtoupper($valor)
                );
        }


        if($dados){

            $aRetorno = [
                'data' => $dados
            ];
        } else {
            $aRetorno = [
                'data' => []
            ];
        }


        echo json_encode($aRetorno);
    }

    public function compras(){

        $cliente_id = $this->input->get('cliente');

        if($this->usuario_permissoes->clientes_index != '1'){
                    redirect('alertas/permissaoacesso/0/0');
                }

                $data = array(
                    'titulo' => 'Compras Clientes Cadastrados',
                    'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                    'styles' => array(
                        'css/clientes.css',
                        'css/menu-iMobile.css',
                        'css/clientes/compras.css'
                    ),
                    'scripts' => array(
                        'vendor/datatables/jquery.dataTables.min.js',
                        'vendor/datatables/dataTables.bootstrap4.min.js',
                        'vendor/datatables/app.js',
                        'vendor/mask/jquery.mask.min',
                        'vendor/mask/app.js',
                        'js/demo/datatables-demo.js',
                        'vendor/sweetalert2/sweetalert2.js',
                        'js/clientes/compras.js',
                        'js/buscacnpjMobile.js',
                        'js/endereco.js',
                        'js/busca-cidade.js'
                    ),
                    'clientes' => $this->core_model->get_by_id('clientes', array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' =>$_SESSION['idFilial'],
                        'cliente_id' => $cliente_id 
                    )),
                    
                );



                $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
                $data['idFilial'] = $this->input->post('idFilial');

                        if (!is_null($data['idFilial'])) {


                            $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                            $_SESSION['idFilial'] = $this->input->post('idFilial');
                            $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
                        }
                

                $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

                



                $this->load->view('layout/cadastros/header-iMobile', $data);
                $this->load->view('clientes/compras');
                $this->load->view('layout/cadastros/footer-iMobile');


    }
    
    public function comprasAjax(){

        $cliente_id = $this->input->get('cliente');
        $dataInicial = $this->input->get('data_inicial');
        $dataFinal   = $this->input->get('data_final');


        if($this->usuario_permissoes->clientes_index != '1'){
                    redirect('alertas/permissaoacesso/0/0');
        }

                
                $paramCompras = [
                    'franquia'   => $_SESSION['franquia'],
                    'filial_id'  => $_SESSION['idFilial'],
                    'cliente_id' => $cliente_id
                ];

                if($dataInicial != '')
                    $paramCompras['dt_venda >'] = $dataInicial;

                if($dataFinal != '')
                    $paramCompras['dt_venda <'] = $dataFinal;
        
                $compras = $this->core_model->get_all('vendas', $paramCompras);

                $qtde = 0;
                $qtdeAberto   = 0;
                $qtdeQuitado  = 0;
                $totalCompras = 0;
                $totalAberto  = 0;

                if($compras){
                    foreach($compras as $LnCompras){
                       $qtde += 1;
                       $totalCompras += $LnCompras->total_pagar;

                    }
                }



                $paramCtaReceber = [
                    'controle_receber.franquia'   => $_SESSION['franquia'],
                    'controle_receber.filial_id'  => $_SESSION['idFilial'],
                    'controle_receber.cliente_id' => $cliente_id
                ];

                if($dataInicial != '')
                    $paramCtaReceber['controle_receber.dt_mov >'] = $dataInicial;

                if($dataFinal != '')
                    $paramCtaReceber['controle_receber.dt_mov <'] = $dataFinal;
        

                $contratos = $this->Receber_model->resumo_receber_num_fat($paramCtaReceber);


                        if($contratos){

                            foreach($contratos as $ln){

                                $faturaVencidas = $this->Receber_model->resumo_receber_num_fat(array(
                                    'controle_receber.franquia'   => $_SESSION['franquia'], 
                                    'controle_receber.cliente_id' => $cliente_id,
                                    'controle_receber.num_fat'    => $ln->num_fat,
                                    'controle_receber.dt_vcto <'  => date('Y-m-d')
                                ));

                                if($faturaVencidas){
                                    $vlrVencidas = $faturaVencidas[0]->aberto;
                                } else {
                                    $vlrVencidas = 0;
                                }

                                
                                $faturas[] = [
                                'num_fat' => $ln->num_fat,
                                'dt_mov'  => $ln->dt_mov,
                                'cliente_id' => $ln->cliente_id,
                                'valor' => $ln->valor,
                                'aberto'=> $ln->aberto,
                                'vencido'=> $vlrVencidas,
                                'pago'  => $ln->pago,
                                'cliente_nome' =>$ln->cliente_nome
                                ];

                            }


                        } else {
                        
                            $faturas[] = [];
                        }
                
                        $aRetorno = [
                            'faturas'      =>$faturas,
                            'qtdeCompras'  => $qtde,
                            'totalCompras' => $totalCompras
                        ];

                        echo json_encode($aRetorno);

                

    }


}
