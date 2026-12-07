<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class VendasCanal extends CI_Controller {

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
            'titulo' => 'Canal de Vendas',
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

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/vendacanal/index');
        $this->load->view('layout/movimentos/footer');        
        
    }

    public function pesq() {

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
                'js/modaladd.js'
            ),
        );

       $data['vendascanal'] = $this->core_model->get_all_order('vendas_canal', array('franquia'=>$_SESSION['franquia'] ),'descr_canal');
       
        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/vendacanal/pesq');
        $this->load->view('layout/movimentos/footer');        
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('vendas_canal', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Canal de vendas não localizado');
            redirect('vendascanal');
        } else {

            $this->core_model->delete('vendas_canal', array('controle' => $controle));
            redirect('vendascanal');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('vendas_canal', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Canal de Vendas não localizado');
            redirect('vendascanal');
        } else {

            $data = array(
                'titulo' => 'Alterando Canal de Vendas',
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


            $this->form_validation->set_rules('descr_canal', '', 'required|max_length[50]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'descr_canal',
                            'comissao',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('vendas_canal', $data, array('controle' => $controle));

                redirect('vendascanal');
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
                    'vendascanal' => $this->core_model->get_by_id('vendas_canal', array('controle' => $controle)),
                );

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/vendacanal/edit');
        $this->load->view('layout/movimentos/footer');        
       
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Canal de Vendas',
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


        $this->form_validation->set_rules('descr_canal', '', 'required|max_length[50]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'descr_canal',
                        'comissao',
                    ), $this->input->post()
            );

            $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'vendas_canal', array('franquia'=>$_SESSION['franquia']));
 
            if(!empty($ult_reg)){
                $data['canal_id'] = $ult_reg->canal_id + 1; 
            } else {
                $data['canal_id'] = 1;
            }
                
            $data['franquia'] = $_SESSION['franquia'];
            
            $data = html_escape($data);

            $this->core_model->insert('vendas_canal', $data);

            redirect('vendascanal');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Canal de Vendas',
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

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/vendacanal/add');
        $this->load->view('layout/movimentos/footer');        
    
        }
    }
    
    public function pdf_rel_vendascanal(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $canalvendas = $this->core_model->get_all_order('vendas_canal',array('franquia'=>$_SESSION['franquia']),'descr_canal');
            
            $file_name = 'Rel_CanalVendas&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio Canal de Vendas</title>';  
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
                                       .'<strong> RELATÓRIO CANAL DE VENDAS - FATURAMENTO</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Código</td>';
            $html .=       '<td width="78%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="20%" style=" border-bottom:1px solid; font-size:11px">Comissão</td>';
            $html .=    '</tr>';
            
            foreach ($canalvendas as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->canal_id.'</td>';
                        $html .=       '<td width="78%" style="font-size:11px">'. $row->descr_canal .'</td>';
                        $html .=       '<td width="20%" style="font-size:11px">'. $row->comissao .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

}
