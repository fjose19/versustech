<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class Financeira extends CI_Controller {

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
            'titulo' => 'Controle Financeiras',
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

        $data['tab_financeira'] = $this->core_model->get_all('financeira', array('franquia' => $_SESSION['franquia']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/financeira/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('financeira', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Financeira não localizado');
            redirect('Financeira');
        } else {

            $this->core_model->delete('financeira', array('controle' => $controle));
            redirect('Financeira');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('financeira', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Financeira não localizado');
            redirect('Financeira');
        } else {

            $data = array(
                'titulo' => 'Editando Cadastro Financeiras',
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


            $this->form_validation->set_rules('financeira_descr', '', 'required|max_length[50]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'financeira_status',
                            'financeira_descr',
                        ), $this->input->post()
                );

                $data['financeira_descr'] = strtoupper($this->input->post('financeira_descr'));
                $data = html_escape($data);

                $this->core_model->update('financeira', $data, array('controle' => $controle));

                redirect('Financeira');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Cadastro Financeira',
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
                    'tab_financeira' => $this->core_model->get_by_id('financeira', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/financeira/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Financeira',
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


        $this->form_validation->set_rules('financeira_descr', '', 'required|max_length[50]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'financeira_descr',
                    ), $this->input->post()
            );

            $data['financeira_descr'] = strtoupper($this->input->post('financeira_descr'));
            $data['franquia'] = $_SESSION['franquia'];
                                    
            $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'financeira',array('franquia'=>$_SESSION['franquia']));
            
            if($ult_reg){
                $data['financeira_id'] = $ult_reg->financeira_id + 1;
            } else {
                $data['financeira_id'] = 1;
            }

            $data = html_escape($data);

            $this->core_model->insert('financeira', $data);

            redirect('financeira');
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
            $this->load->view('financeiro/financeira/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
     public function pdf_rel_financeira(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $tab_financeira = $this->core_model->get_all_order('financeira',array('franquia'=>$_SESSION['franquia']),'financeira_descr');
            
            $file_name = 'Rel_Financeira&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de Financeiras</title>';  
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
                                       .'<strong> RELATÓRIO CADASTROS DE FINANCEIRAS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="50%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="48%" style=" border-bottom:1px solid; font-size:11px">Situacao</td>';
            $html .=    '</tr>';
            
            foreach ($tab_financeira as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->financeira_id.'</td>';
                        $html .=       '<td width="50%" style="font-size:11px">'. $row->financeira_descr .'</td>';
                        $html .=       '<td width="48%" style="font-size:11px">'. ($row->financeira_status == "1" ? 'Ativo' : 'Inativo') .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

}
