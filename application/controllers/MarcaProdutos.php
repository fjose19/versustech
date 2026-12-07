<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class MarcaProdutos extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

    }

    public function index() {

        $data = array(
            'titulo' => 'Marcas de Produtos Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
            ),
        );

        $data['tab_marca'] = $this->core_model->get_all('marca_produtos', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('produtos/marcaProdutos/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('marca_produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Marca não localizado');
            redirect('marcaProdutos');
        } else {

            $this->core_model->delete('marca_produtos', array('controle' => $controle));
            redirect('marcaProdutos');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('marca_produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Marca não localizado');
            redirect('marcaprodutos');
        } else {

            $data = array(
                'titulo' => 'Marca Classe do Protudo',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js'
                )
            );


            $this->form_validation->set_rules('marca_nome', '', 'required|max_length[30]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'marca_nome',
                        ), $this->input->post()
                );

                $data['marca_nome'] = strtoupper($this->input->post('marca_nome'));
                $data = html_escape($data);

                $this->core_model->update('marca_produtos', $data, array('controle' => $controle));

                redirect('marcaProdutos');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Marca de Produtos',
                    'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                    'styles' => array(
                        'vendor/datatables/dataTables.bootstrap4.min.css',
                        'vendor/datatables/dataTables.bootstrap4.css'
                    ),
                    'scripts' => array(
                        'vendor/datatables/jquery.dataTables.min.js',
                        'vendor/datatables/dataTables.bootstrap4.min.js',
                        'vendor/datatables/app.js',
                        'js/demo/datatables-demo.js',
                        'js/modaladd.js'
                    ),
                    'tab_marca' => $this->core_model->get_by_id('marca_produtos', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('produtos/marcaProdutos/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Marca do Protudo',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );


        $this->form_validation->set_rules('marca_nome', '', 'required|max_length[30]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'marca_nome',
                    ), $this->input->post()
            );

            $data['marca_nome'] = strtoupper($this->input->post('marca_nome'));
            $data['marca_dt_cad'] = date('yy/m/d');
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
                                    
            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'marca_produtos',array('franquia'=>$_SESSION['franquia']));
            
            if($ult_reg){
                $data['marca_id'] = $ult_reg->marca_id + 1;
            } else {
                $data['marca_id'] = 1;
            }

            $data = html_escape($data);

            $this->core_model->insert('marca_produtos', $data);

            redirect('marcaProdutos');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Marca de Produtos',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js'
                )
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('produtos/marcaProdutos/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
     public function pdf_rel_marcas(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $marcas = $this->core_model->get_all_order('marca_produtos',array('franquia'=>$_SESSION['franquia']),'marca_nome');
            
            $file_name = 'Rel_Marcas&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de Marcas</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="9">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</td>';
            
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="9" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                       .'<strong> RELATÓRIO DE MARCAS - PRODUTOS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="88%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=    '</tr>';
            
            foreach ($marcas as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->marca_id.'</td>';
                        $html .=       '<td width="88%" style="font-size:11px">'. $row->marca_nome .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

}
