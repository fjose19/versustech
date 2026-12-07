<?php

defined('BASEPATH') OR exit ('Ação não Permitida');

class Login extends CI_Controller {
    
    public function index (){


        $data = array(
            'titulo' => 'Login de Acesso',
            'scripts' => array(
                'js/app.js',
            )
        );
  
        
        
            $this->load->view('layout/header',$data);
            $this->load->view('login/index');
            $this->load->view('layout/footer');
        
    }
    
    public function auth (){
        
        
        $identity = $this->security->xss_clean($this->input->post('email'));
	$password = $this->security->xss_clean($this->input->post('password'));
	$remember = FALSE; // remember the user
	
        if($this->ion_auth->login($identity, $password, $remember)){
            
            redirect('home');
            
        } else {
            
            $this->session->set_flashdata('error','Verefique seu Email e Senha');
            redirect('login');
            
        }
       
        
    }
    
    public function logout(){
        
         if($_SESSION['perfilUser'] == 1){

            if($_SESSION['dispositivo'] == 'mobile'){
                
                $this->ion_auth->logout();
                session_destroy();
                redirect('https://superlideronline.com.br');

            } else {
                redirect('movimentos/fatura');
            }

         } else {

                $this->ion_auth->logout();
                session_destroy();
                redirect('https://superlideronline.com.br');

         }
    
    
    }
    
}