<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class Saborespfood extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }
    }

    public function index() {

        $data = array(
            'titulo' => 'Sabores de Produtos Cadastrados',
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
            )
        );

        $this->load->view('layout/header', $data);
        $this->load->view('produtos/saborespfood/index');
        $this->load->view('layout/footer');
    }

    public function pesq() {

        $data = array(
            'titulo' => 'Sabores de Produtos Cadastrados',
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
        );

        $data['tab_sabores'] = $this->core_model->get_all_order('produtos_sabores_food',array('franquia'=>$_SESSION['franquia']),'sabor_descr');

        $this->load->view('layout/header', $data);
        $this->load->view('produtos/saborespfood/pesq');
        $this->load->view('layout/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('produtos_sabores_food', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Sabor não localizado');
            redirect('saborespfood');
        } else {

            $this->core_model->delete('produtos_sabores_food', array('controle' => $controle));
            redirect('saborespfood');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('produtos_sabores_food', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Sabores não localizado');
            redirect('marcaprodutos');
        } else {

            $data = array(
                'titulo' => 'Sabores do Produto',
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


            $this->form_validation->set_rules('sabor_descr', '', 'required|max_length[100]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'sabor_descr',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('produtos_sabores_food', $data, array('controle' => $controle));

                redirect('saborespfood');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Sabores de Produtos',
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
                    'grupo' => $this->core_model->get_all_order('grupos_produtos',array('franquia'=>$_SESSION['franquia']),'grupo_prod_nome'),
                    'tab_sabores' => $this->core_model->get_by_id('produtos_sabores_food', array('controle' => $controle)),
                );

                $this->load->view('layout/header', $data);
                $this->load->view('produtos/saborespfood/edit');
                $this->load->view('layout/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Sabores do Produto',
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


        $this->form_validation->set_rules('sabor_descr', '', 'required|max_length[100]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'grupo_id',
                        'sabor_descr',
                    ), $this->input->post()
            );

            $data['franquia'] = $_SESSION['franquia'];
                                    
            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'produtos_sabores_food',array('franquia'=>$_SESSION['franquia']));
            
            if($ult_reg){
                $data['sabor_id'] = $ult_reg->sabor_id + 1;
            } else {
                $data['sabor_id'] = 1;
            }

            $data = html_escape($data);

            $this->core_model->insert('produtos_sabores_food', $data);

            redirect('saborespfood');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Sabores de Produtos',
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
                'grupo' => $this->core_model->get_all_order('grupos_produtos',array('franquia'=>$_SESSION['franquia']),'grupo_prod_nome'),
            );
            
            

            $this->load->view('layout/header', $data);
            $this->load->view('produtos/saborespfood/add');
            $this->load->view('layout/footer');
        }
    }
    
     public function pdf_rel_sabores(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $marcas = $this->core_model->get_all_order('produtos_sabores_food',array('franquia'=>$_SESSION['franquia']),'sabor_descr');
            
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
