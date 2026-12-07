<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class AdicionaisFood extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }
    }

    public function index() {


        $data = array(
            'titulo' => 'Adicionais de Produtos Cadastrados',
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
        $this->load->view('produtos/adicionaisPFood/index');
        $this->load->view('layout/footer');
    }

    public function pesq() {

        $data = array(
            'titulo' => 'Sub-Grupo de Produtos Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/js/enter.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js',
            ),
        );

        $data['tab_adicional'] = $this->core_model->get_all('produtos_adicionais_food', array('franquia' =>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

        $this->load->view('layout/header', $data);
        $this->load->view('produtos/adicionaisPFood/pesq');
        $this->load->view('layout/footer');
    }

    public function del($controle = NULL) {

        if (!controle || !$this->core_model->get_by_id('produtos_adicionais_food', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não encontrado!');
            redirect('SubGrupos');
        } else {
            $this->core_model->delete('produtos_adicionais_food', array('controle' => $controle));
            redirect('AdicionaisFood');
        }
    }

    public function add() {

        $data = array(
            'titulo' => 'Cadastrando Adicionais de Produtos',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/js/enter.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js',
                'vendor/mask/app.js'
            )
        );


        $this->form_validation->set_rules('adicional_descr', '', 'required|max_length[50]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'grupo_id',
                        'adicional_descr',
                        'adicional_vlr',
                    ), $this->input->post()
            );

            
            
            
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];

            $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'produtos_adicionais_food', array('franquia' => $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'])); 

            if($ult_reg){
                $data['adicional_id'] = $ult_reg->adicional_id + 1;
            } else {
                $data['adicional_id'] = 1;
            }


            $data = html_escape($data);

            $this->core_model->insert('produtos_adicionais_food', $data);

            redirect('AdicionaisFood');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Adicionais de Produtos',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/js/enter.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js',
                    'vendor/mask/app.js'
                ),
                'grupo' => $this->core_model->get_all_order('grupos_produtos',array('franquia'=>$_SESSION['franquia']),'grupo_prod_nome'),
            );
            
            

            $this->load->view('layout/header', $data);
            $this->load->view('produtos/adicionaisPFood/add');
            $this->load->view('layout/footer');
        }
    }
    
    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('produtos_adicionais_food', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Adicional não localizado');
            redirect('adicionaisFood');
        } else {

            $data = array(
                'titulo' => 'Alterando Adicionais do Produto',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/js/enter.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js'
                )
            );


            $this->form_validation->set_rules('adicional_descr', '', 'required|max_length[50]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'adicional_descr',
                            'adicional_vlr',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('produtos_adicionais_food', $data, array('controle' => $controle));

                redirect('AdicionaisFood');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Adicionais de Produtos',
                    'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                    'styles' => array(
                        'vendor/datatables/dataTables.bootstrap4.min.css',
                        'vendor/datatables/dataTables.bootstrap4.css'
                    ),
                    'scripts' => array(
                        'vendor/datatables/jquery.dataTables.min.js',
                        'vendor/datatables/dataTables.bootstrap4.min.js',
                        'vendor/datatables/app.js',
                        'vendor/js/enter.js',
                        'js/demo/datatables-demo.js',
                        'js/modaladd.js'
                    ),
                    'tab_adicional' => $this->core_model->get_by_id('produtos_adicionais_food', array('controle' => $controle)),
                    'grupo' => $this->core_model->get_all_order('grupos_produtos',array('franquia'=>$_SESSION['franquia']),'grupo_prod_nome'),
                );

                $this->load->view('layout/header', $data);
                $this->load->view('produtos/adicionaisPFood/edit');
                $this->load->view('layout/footer');
            }
        }
    }

    public function pdf_rel_subgrupos(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $SubGrupo = $this->core_model->get_all_order('subgrupo_produtos',array('franquia'=>$_SESSION['franquia']),'subgrupo_descr');
            
            $file_name = 'Rel_SubGrupos&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de Sub-Grupos</title>';  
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
                                       .'<strong> RELATÓRIO DE SUB-GRUPOS - PRODUTOS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="88%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=    '</tr>';
            
            foreach ($SubGrupo as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->subgrupo_id.'</td>';
                        $html .=       '<td width="88%" style="font-size:11px">'. $row->subgrupo_descr .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }
}
    