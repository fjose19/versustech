<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Cobranca extends CI_Controller
{


    private  $usuario_permissoes;


    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('Caixa_model');
        $this->load->model('Receber_model');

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

        if($this->usuario_permissoes->receber_index != '1'){
                
            redirect('alertas/permissaoacesso/0/0');
               
        }
     
 
    }

    
    public function index()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'titulo' => 'Controle Cobranca',
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css',
                    'css/cobranca.css'

                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'js/cobranca.js'
                    
                ),
                
                'filiais' => $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id'=> $_SESSION['idFilial'])),
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
        
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }


            $this->load->view('layout/header', $data);
            $this->load->view('financeiro/receber/cobranca');
            $this->load->view('layout/footer');
     
            
        } else {
            redirect('login');
        }
    }

}