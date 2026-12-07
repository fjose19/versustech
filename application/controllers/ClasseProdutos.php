<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class ClasseProdutos extends CI_Controller {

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
            'titulo' => 'Classes de Produtos Cadastrados',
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

       $data['tab_classe'] = $this->core_model->get_all('classes_produtos', array('franquia'=> $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
       
        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('produtos/classeProdutos/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('classes_produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Classe não localizado');
            redirect('classeProdutos');
        } else {

            $this->core_model->delete('classes_produtos', array('controle' => $controle));
            redirect('classeProdutos');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('classes_produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Classe não localizado');
            redirect('classeProdutos');
        } else {

            $data = array(
                'titulo' => 'Alterando Classe do Protudo',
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


            $this->form_validation->set_rules('classe_nome', '', 'required|max_length[30]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'classe_nome',
                        ), $this->input->post()
                );

                $data['classe_nome'] = strtoupper($this->input->post('classe_nome'));
                $data = html_escape($data);

                $this->core_model->update('classes_produtos', $data, array('controle' => $controle));

                redirect('classeProdutos');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Classes de Produtos',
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
                    'tab_classe' => $this->core_model->get_by_id('classes_produtos', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('produtos/classeProdutos/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {

        $this->form_validation->set_rules('classe_nome', '', 'required|max_length[30]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'classe_nome',
                    ), $this->input->post()
            );

            $data['classe_nome'] = strtoupper($this->input->post('classe_nome'));
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['classe_dt_cad'] = date('Y/m/d H:m:s');
            $data['classe_dt_altera'] = date('Y/m/d H:m:s');


            $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'classes_produtos',array('franquia'=>$_SESSION['franquia']));

            if($ult_reg){
                $data['classe_id'] = $ult_reg->classe_id + 1;    
            } else {
                $data['classe_id'] = 1;
            }

            $data = html_escape($data);

            $this->core_model->insert('classes_produtos', $data);

            redirect('classeProdutos');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Classes de Produtos',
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

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('produtos/classeProdutos/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
     public function pdf_rel_classe(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $Classe = $this->core_model->get_all_order('classes_produtos',array('franquia'=>$_SESSION['franquia']),'classe_nome');
            
            $file_name = 'Rel_Classe&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de Classes</title>';  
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
                                       .'<strong> RELATÓRIO DE CLASSES - PRODUTOS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="88%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=    '</tr>';
            
            foreach ($Classe as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->classe_id.'</td>';
                        $html .=       '<td width="88%" style="font-size:11px">'. $row->classe_nome .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

}
