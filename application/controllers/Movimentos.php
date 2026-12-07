<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Movimentos extends CI_Controller {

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


        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );


    }

    public function index() {

        

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'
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
           

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
                
            $this->load->view('layout/header', $data);
            $this->load->view('movimentos/pg_movimentos');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }
   
    public function fatura() {


        if($this->usuario_permissoes->venda_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'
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
           

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
                
            $this->load->view('layout/header', $data);
            $this->load->view('movimentos/index');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }
    
    public function romaneio() {

        if($this->usuario_permissoes->venda_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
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
           

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
                
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('movimentos/romaneio');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }
    


}
