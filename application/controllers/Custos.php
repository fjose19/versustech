<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Custos extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }


    }

    public function index() {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                    'css/cadastros/m-cadastros.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                ),
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

                if (!is_null($data['idFilial'])) {


                    $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                    $_SESSION['idFilial'] = $this->input->post('idFilial');
                    $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
                }
           

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/custos/index');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }
    
    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Centro de Custo',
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


        $this->form_validation->set_rules('codigo', '', 'max_length[30]');
        $this->form_validation->set_rules('descricao', '', 'required|max_length[50]');


        if ($this->form_validation->run()) {

            $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'centro_custo', array('franquia'=>$data['usuario_logado']->franquia));
 
            $data = elements(
                    array(
                        'franquia',
                        'codigo',
                        'ativo',
                        'categoria',
                        'descricao',
                    ), $this->input->post()
            );

            if(!empty($ult_reg)){
                $data['cod_reduzido'] = $ult_reg->cod_reduzido + 1; 
            } else {
                $data['cod_reduzido'] = 1;                
            }
            
            
            $data = html_escape($data);

            $this->core_model->insert('centro_custo', $data);

            redirect('custos');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Centro de Custos',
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
            
            $data['custos_pai'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$data['usuario_logado']->franquia),'codigo');

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/custos/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
    public function pesq() {

            $data = array(
                'titulo' => 'Pesquisa de Centro de Custos',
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
            
            $data['centro_custos'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$data['usuario_logado']->franquia),'codigo');

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/custos/pesq');
            $this->load->view('layout/cadastros/footer');

    }

}
