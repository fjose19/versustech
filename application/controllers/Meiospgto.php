<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class MeiosPgto extends CI_Controller {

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
            'titulo' => 'Meios de Pagamentos Cadastrados',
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

        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/Meiospgto/index');
        $this->load->view('layout/financeiro/footer');
    }

    public function pesq() {

        $data = array(
            'titulo' => 'Pesquisa Meios de Pagamentos Cadastrados',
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

        $data['meios_pgto'] = $this->core_model->get_all('meios_pgto', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/Meiospgto/pesq');
        $this->load->view('layout/financeiro/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('meios_pgto', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('meiospgto');
        } else {

            $this->core_model->delete('meios_pgto', array('controle' => $controle));
            redirect('meiospgto');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('meios_pgto', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('meiospgto');
        } else {

            $data = array(
                'titulo' => 'Alterando Meios de Pagamento',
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


            $this->form_validation->set_rules('descr_pgto', '', 'required|max_length[30]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'descr_pgto',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('meios_pgto', $data, array('controle' => $controle));

                redirect('meiospgto');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Meios de Pagamento',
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
                    'meios_pgto' => $this->core_model->get_by_id('meios_pgto', array('controle' => $controle)),
                );

                $this->load->view('layout/financeiro/header', $data);
                $this->load->view('financeiro/Meiospgto/edit');
                $this->load->view('layout/financeiro/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Meio de Pagamento',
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


        $this->form_validation->set_rules('descr_pgto', '', 'required|max_length[30]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'franquia',
                        'id_pgto',
                        'descr_pgto',
                    ), $this->input->post()
            );

            $data = html_escape($data);

            $this->core_model->insert('meios_pgto', $data);

            redirect('meiospgto');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Meios de Pagamento',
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

            $this->load->view('layout/financeiro/header', $data);
            $this->load->view('financeiro/Meiospgto/add');
            $this->load->view('layout/financeiro/footer');
        }
    }
    
    public function dados_rel_meiospgto(){
        
        $data = array(
            'titulo' => 'Relatorio bandeira Cartao',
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

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));            
        $dados_meiospgto = $this->core_model->get_all_order('meios_pgto', array('franquia' => $data['usuario_logado']->franquia),'descr_pgto');
             
                $file_name = 'Rel_MeiosPgto&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
                $html = '<html>';
                $html .=   '<head>';  
                $html .=       '<title>Relatorio Meios Pagamento</title>';  
                $html .=   '</head>';  
                $html .=   '<body>';  

                $html .=        '<table width="100%"> ';
                $html .=           '<tr>';
                $html .=              '<td style="width:70%; font-size:14px" colspan="7">'
                                      .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                      .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                      .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                      .'</td>';

                $html .=            '</tr>';

                $html .=            '<tr>';
                $html .=                '<td colspan="7" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                           .'<strong> RELATÓRIO MEIOS PAGAMENTO</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';



                // cabeçalho da vendas
                $html .=    '<tr>';
                $html .=       '<td width="1%" style=" border-bottom:1px solid; font-size:11px">ID</td>';
                $html .=       '<td width="45%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
                $html .=    '</tr>';

                foreach ($dados_meiospgto as $row){

                            // dados do relatório
                            $html .=    '<tr>';
                            $html .=       '<td width="2%" style="font-size:11px">'. $row->id_pgto .'</td>';
                            $html .=       '<td width="40%" style="font-size:11px">'. $row->descr_pgto .'</td>';
                            $html .=    '</tr>';

                }

                $html .= '</table>';

                $html .= '</body>';
                $html .= '</html>';

                $this->pdf->createPDF($html, $file_name, false);
                    
    }    

}
