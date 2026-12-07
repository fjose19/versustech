<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Vendedores extends CI_Controller {

    public function __construct() {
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



            $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );

        if($this->usuario_permissoes->vendedores_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


    }

    public function index() {

        $data = array(
            'titulo' => 'Vendedores Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js'
            ),

        );

        $data['tab_vendedor'] = $this->core_model->get_all_order('vendedores', array('franquia'=>$data['usuario_logado']->franquia, 'filial_id'=>$_SESSION['idFilial']), 'nome');
      


        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('vendedores/index');
        $this->load->view('layout/cadastros/footer');
    }

public function add() {

        $this->form_validation->set_rules('nome', 'Nome', 'required|max_length[100]');
        $this->form_validation->set_rules('pws', 'Senha', 'required|max_length[100]');
        $this->form_validation->set_rules('venda_desc_varejo', 'Desconto Varejo', 'numeric');
        $this->form_validation->set_rules('venda_desc_atacado', 'Desconto Atacado', 'numeric');

        if ($this->form_validation->run()) {
            
            // Incluídos todos os novos campos no elements
            $data = elements(
                array(
                    'nome', 'pws', 'supervisor', 'apaga_item_pdv', 'apaga_pdv', 
                    'acessa_ccx_rel', 'BAIXACTARECEBER', 'ACESSA_CTA_RECEBER', 
                    'ativo', 'venda_desc_varejo', 'venda_desc_atacado',
                    'altera_fatura','envia_notificacao'
                ), $this->input->post()
            );

            // TRATAMENTO DE CHECKBOXES (Se não marcados, assume o valor padrão negativo)
            $data['supervisor']         = $this->input->post('supervisor') ? 'S' : 'N';
            $data['apaga_item_pdv']     = $this->input->post('apaga_item_pdv') ? 'S' : 'N';
            $data['apaga_pdv']          = $this->input->post('apaga_pdv') ? 'S' : 'N';
            $data['acessa_ccx_rel']     = $this->input->post('acessa_ccx_rel') ? 'S' : 'N';
            $data['BAIXACTARECEBER']    = $this->input->post('BAIXACTARECEBER') ? 'S' : 'N';
            $data['ACESSA_CTA_RECEBER'] = $this->input->post('ACESSA_CTA_RECEBER') ? 'S' : 'N';
            $data['ativo']              = $this->input->post('ativo') ? 1 : 0;

            $data['altera_fatura']      = $this->input->post('altera_fatura') ? 'S' : 'N';
            $data['envia_notificacao']  = $this->input->post('envia_notificacao') ? 'S' : 'N';



            // TRATAMENTO DE FLOATS (Evita erros caso venham em branco)
            $data['venda_desc_varejo']  = $this->input->post('venda_desc_varejo') ? (float)$this->input->post('venda_desc_varejo') : 0.00;
            $data['venda_desc_atacado'] = $this->input->post('venda_desc_atacado') ? (float)$this->input->post('venda_desc_atacado') : 0.00;

            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'vendedores', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
 
            if(!empty($ult_reg)){
                $data['id'] = $ult_reg->id + 1; 
            } else {
                $data['id'] = 1;                
            }

            $data['nome'] = strtoupper($this->input->post('nome'));
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data = html_escape($data);

            $this->core_model->insert('vendedores', $data);
            redirect('vendedores');

        } else {
            // Erro de Validação              
            $data = array(
                'titulo' => 'Vendedores Cadastrados',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js',
                    'js/geradorSenha.js'
                )
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('vendedores/add');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function edit($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('vendedores', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Vendedor não localizado');
            redirect('vendedores');
        } else {

            $this->form_validation->set_rules('nome', 'Nome', 'required|max_length[100]');
            $this->form_validation->set_rules('pws', 'Senha', 'required|max_length[100]');
            $this->form_validation->set_rules('venda_desc_varejo', 'Desconto Varejo', 'numeric');
            $this->form_validation->set_rules('venda_desc_atacado', 'Desconto Atacado', 'numeric');
            
            if ($this->form_validation->run()) {

                $data = elements(
                    array(
                        'nome', 'pws', 'supervisor', 'apaga_item_pdv', 'apaga_pdv', 
                        'acessa_ccx_rel', 'BAIXACTARECEBER', 'ACESSA_CTA_RECEBER', 
                        'ativo', 'venda_desc_varejo', 'venda_desc_atacado', 
                        'altera_fatura','envia_notificacao'
                    ), $this->input->post()
                );

                // TRATAMENTO DE CHECKBOXES PARA O EDIT
                $data['supervisor']         = $this->input->post('supervisor') ? 'S' : 'N';
                $data['apaga_item_pdv']     = $this->input->post('apaga_item_pdv') ? 'S' : 'N';
                $data['apaga_pdv']          = $this->input->post('apaga_pdv') ? 'S' : 'N';
                $data['acessa_ccx_rel']     = $this->input->post('acessa_ccx_rel') ? 'S' : 'N';
                $data['BAIXACTARECEBER']    = $this->input->post('BAIXACTARECEBER') ? 'S' : 'N';
                $data['ACESSA_CTA_RECEBER'] = $this->input->post('ACESSA_CTA_RECEBER') ? 'S' : 'N';
                $data['ativo']              = $this->input->post('ativo') ? 1 : 0;
                $data['altera_fatura']      = $this->input->post('altera_fatura') ? 'S' : 'N';
                $data['envia_notificacao']  = $this->input->post('envia_notificacao') ? 'S' : 'N';

                // TRATAMENTO DE FLOATS PARA O EDIT
                $data['venda_desc_varejo']  = $this->input->post('venda_desc_varejo') ? (float)$this->input->post('venda_desc_varejo') : 0.00;
                $data['venda_desc_atacado'] = $this->input->post('venda_desc_atacado') ? (float)$this->input->post('venda_desc_atacado') : 0.00;

                $data = html_escape($data);
                $data['nome'] = strtoupper($this->input->post('nome'));
                
                $this->core_model->update('vendedores', $data, array('controle' => $controle));
                redirect('vendedores');

            } else {
                // Erro de validação
                $data = array(
                    'titulo' => 'Alterando Vendedores',
                    'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                    'styles' => array(
                        'vendor/datatables/dataTables.bootstrap4.min.css',
                        'vendor/datatables/dataTables.bootstrap4.css'
                    ),
                    'scripts' => array(
                        'vendor/datatables/jquery.dataTables.min.js',
                        'vendor/datatables/dataTables.bootstrap4.min.js',
                        'vendor/datatables/app.js',
                        'vendor/mask/app.js',
                        'js/demo/datatables-demo.js',
                        'js/modaladd.js',
                        'js/geradorSenha.js'
                    ),
                    'tab_vendedor' => $this->core_model->get_by_id('vendedores', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('vendedores/edit', $data);
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function del($vendedor_controle = NULL) {
        if (!$vendedor_controle || !$this->core_model->get_by_id('vendedores', array('controle' => $vendedor_controle))) {
            $this->session->set_flashdata('error', 'Vendedor não localizado');
            redirect('vendedores');
        } else {

            $this->core_model->delete('vendedores', array('controle' => $vendedor_controle));
            redirect('vendedores');
        }
    }
    
    public function pdf_rel_vendedores(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $vendedores = $this->core_model->get_all_order('vendedores',array('franquia'=>$_SESSION['franquia']),'nome');
            
            $file_name = 'Rel_Vendedores&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio Vendedores</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="6">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</td>';
            
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                       .'<strong> RELATÓRIO DE VENDEDORES </strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Id</td>';
            $html .=       '<td width="70%" style=" border-bottom:1px solid; font-size:11px">Vendedor</td>';
            $html .=    '</tr>';
            
            foreach ($vendedores as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="5%" style="font-size:11px">'. $row->id.'</td>';
                        $html .=       '<td width="70%" style=" font-size:11px;">'. $row->nome.'</td>';
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }
    
    public function buscarVendedor(){
        
        $vendedor_pws = $this->input->get('pws');
        
        $dVendedor = $this->core_model->get_by_id('vendedores', array(
            'franquia'=> $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial'],
            'pws' => $vendedor_pws
        ));


        if($dVendedor){
        
            $retorno = [
              'tem_erro' => false,
              'vendedor_id' => $dVendedor->id,
              'vendedor_nome' => $dVendedor->nome
            ];

            
        } else {
            
            $retorno = [
                'tem_erro' => true    
            ];
            
        }
        
        echo json_encode($retorno);
        
        
    }

    public function printOperador() {
        // 1. Captura o ID vindo da requisição GET
        $id = $this->input->get('id');

        if (!$id) {
            $this->session->set_flashdata('error', 'ID do vendedor não fornecido.');
            redirect('vendedores');
        }

        // 2. Busca o vendedor específico utilizando o ID recebido
        $vendedor = $this->core_model->get_by_id('vendedores', array(
            'id'        => $id,
            'franquia'  => $_SESSION['franquia'], 
            'filial_id' => $_SESSION['idFilial']
        ));

        // 3. Busca os dados da filial
        $filial = $this->core_model->get_by_id('filial', array(
            'franquia'  => $_SESSION['franquia'], 
            'filial_id'        => $_SESSION['idFilial']
        ));

        if (!$vendedor || !$filial) {
            $this->session->set_flashdata('error', 'Vendedor ou Filial não localizados.');
            redirect('vendedores');
        }

        // 4. LÓGICA DE GERAÇÃO DOS 13 DÍGITOS PARA O EAN
        // Filtra apenas os números da senha original para garantir compatibilidade numérica
        $pws_numerica = preg_replace('/\D/', '', $vendedor->pws);
        
        // Se a senha ficou vazia por não ter números, inicia com um número padrão (ex: 2)
        if (empty($pws_numerica)) {
            $pws_numerica = '2';
        }

        $tamanho_atual = strlen($pws_numerica);

        if ($tamanho_atual < 13) {
            // Calcula quantos dígitos faltam para completar 13
            $faltam = 13 - $tamanho_atual;
            
            // Gera dígitos aleatórios para preencher o espaço restante
            $digitos_aleatorios = '';
            for ($i = 0; $i < $faltam; $i++) {
                $digitos_aleatorios .= rand(0, 9);
            }
            
            // Concatena a senha numérica com os dígitos aleatórios gerados
            $pws_final = $pws_numerica . $digitos_aleatorios;
        } else {
            // Se já tiver 13 ou mais dígitos, corta exatamente nos 13 primeiros
            $pws_final = substr($pws_numerica, 0, 13);
        }

        // 5. Injeta a nova senha de 13 dígitos gerada de volta no objeto para a View ler
        $vendedor->pws = $pws_final;

        // 6. Prepara o retorno mantendo a estrutura de objetos ($vendedor e $filial)
        $aRetorno = [
            'vendedor' => $vendedor,
            'filial'   => $filial,
        ];

        // 7. Carrega a view
        $this->load->view('vendedores/printOperador', $aRetorno);
    }
    
    
}
