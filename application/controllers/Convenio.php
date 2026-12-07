<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class convenio extends CI_Controller {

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
            'titulo' => 'Controle convenios',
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

        $data['tab_convenio'] = $this->core_model->get_all('convenio', array('franquia' => $_SESSION['franquia']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/convenio/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('convenio', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'convenio não localizado');
            redirect('convenio');
        } else {

            $this->core_model->delete('convenio', array('controle' => $controle));
            redirect('convenio');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('convenio', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'convenio não localizado');
            redirect('convenio');
        } else {

            $data = array(
                'titulo' => 'Editando Cadastro convenios',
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


            $this->form_validation->set_rules('convenio_descr', '', 'required|max_length[50]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'convenio_status',
                            'convenio_descr',
                        ), $this->input->post()
                );

                $data['convenio_descr'] = strtoupper($this->input->post('convenio_descr'));
                $data = html_escape($data);

                $this->core_model->update('convenio', $data, array('controle' => $controle));

                redirect('convenio');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Cadastro convenio',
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
                    'tab_convenio' => $this->core_model->get_by_id('convenio', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/convenio/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando convenio',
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


        $this->form_validation->set_rules('convenio_descr', '', 'required|max_length[50]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'convenio_descr',
                    ), $this->input->post()
            );

            $data['convenio_descr'] = strtoupper($this->input->post('convenio_descr'));
            $data['franquia'] = $_SESSION['franquia'];
                                    
            $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'convenio',array('franquia'=>$_SESSION['franquia']));
            
            if($ult_reg){
                $data['convenio_id'] = $ult_reg->convenio_id + 1;
            } else {
                $data['convenio_id'] = 1;
            }

            $data = html_escape($data);

            $this->core_model->insert('convenio', $data);

            redirect('convenio');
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
                    'js/demo/datatables-demo.js'
                )
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/convenio/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
     public function pdf_rel_convenio(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $tab_convenio = $this->core_model->get_all_order('convenio',array('franquia'=>$_SESSION['franquia']),'convenio_descr');
            
            $file_name = 'Rel_convenio&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de convenios</title>';  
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
                                       .'<strong> RELATÓRIO CADASTROS DE convenioS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="50%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="48%" style=" border-bottom:1px solid; font-size:11px">Situacao</td>';
            $html .=    '</tr>';
            
            foreach ($tab_convenio as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->convenio_id.'</td>';
                        $html .=       '<td width="50%" style="font-size:11px">'. $row->convenio_descr .'</td>';
                        $html .=       '<td width="48%" style="font-size:11px">'. ($row->convenio_status == "1" ? 'Ativo' : 'Inativo') .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

}
