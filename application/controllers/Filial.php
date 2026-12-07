<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Filial extends CI_Controller {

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

        $data = array(
            'titulo' => 'Filiais Relacionadas a Franquia',
            'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/menu.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js'
            ),
        );
        
       
        $data['filial']= $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
        $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/header', $data);
        $this->load->view('layout/header-menu');
        $this->load->view('filial/index');
        $this->load->view('layout/footer');
    }


    public function add() {

        
        $this->form_validation->set_rules('franquia', '', 'trim|required|max_length[30]');

        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'filial_razao_social',
                        'filial_nome_fantasia',
                        'filial_cnpj',
                        'filial_ie',
                        'filial_email',
                        'filial_telefone_fixo',
                        'filial_telefone_movel',
                        'filial_site_url',
                        'filial_cep',
                        'filial_endereco',
                        'filial_ibge',
                        'filial_bairro',
                        'filial_cidade',
                        'filial_regime',
                        'token',
                        'sequencia_nfce',
                        'sequencia_nfe',
                        'segmento'
                    ), $this->input->post()
            );

            $data['filial_razao_social'] = strtoupper($this->input->post('filial_razao_social'));
            $data['filial_nome_fantasia'] = strtoupper($this->input->post('filial_nome_fantasia'));
            $data['filial_estado'] = strtoupper($this->input->post('filial_estado'));
            $data['csc_nfce_producao'] = strtoupper($this->input->post('csc_nfce_producao'));
            $data['csc_nfce_homologacao'] = strtoupper($this->input->post('csc_nfce_homologacao'));
            $data['franquia'] = strtoupper($this->input->post('franquia'));

            $data = html_escape($data);


            $ult_reg = $this->core_model->get_by_ultimoregistro('2', 'filial', array('franquia' => strtoupper($this->input->post('franquia'))));


            if($ult_reg){
                $data['filial_id'] = $ult_reg->filial_id + 1;
            } else {
                $data['filial_id'] = 1;
            }

        

            $this->core_model->insert('filial', $data);

            redirect('filial');
        } else {

            $data = array(
                'titulo' => 'Cadastrando Filial',
                'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                    'css/menu.css',
                ),
                'scripts' => array(
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/buscacnpj.js',

                ),
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));


            $this->load->view('layout/header', $data);
            $this->load->view('layout/header-menu');
            $this->load->view('filial/add');
            $this->load->view('layout/footer');
        }
    }
    
    public function edit($filial_id = NULL) {
        if (!$filial_id || !$this->core_model->get_by_id('filial', array('filial_id' => $filial_id))) {
            $this->session->set_flashdata('error', 'Filial não localizado');
            redirect('filial');
        } else {

            $this->form_validation->set_rules('filial_razao_social', '', 'required|max_length[145]');
            $this->form_validation->set_rules('filial_nome_fantasia', '', 'required|max_length[145]');
            $this->form_validation->set_rules('filial_cnpj', '', 'trim|required|exact_length[18]');
            $this->form_validation->set_rules('filial_ie', '', 'trim|required|max_length[20]');
            $this->form_validation->set_rules('filial_email', '', 'trim|max_length[100]');
            $this->form_validation->set_rules('filial_telefone_fixo', '', 'trim|max_length[25]');
            $this->form_validation->set_rules('filial_telefone_celular', '', 'trim|max_length[25]');
            $this->form_validation->set_rules('filial_site_url', '', 'trim|max_length[100]');
            $this->form_validation->set_rules('filial_cep', '', 'trim|required|exact_length[9]');
            $this->form_validation->set_rules('filial_endereco', '', 'trim|required|max_length[145]');
            $this->form_validation->set_rules('filial_numero', '', 'trim|max_length[25]');
            $this->form_validation->set_rules('filial_bairro', '', 'trim|required|max_length[30]');
            $this->form_validation->set_rules('filial_cidade', '', 'trim|required|max_length[45]');
            $this->form_validation->set_rules('filial_estado', '', 'trim|required|exact_length[2]');
            $this->form_validation->set_rules('filial_obs', '', 'trim|max_length[500]');
            $this->form_validation->set_rules('franquia', '', 'trim|required|max_length[30]');

            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'filial_razao_social',
                            'filial_nome_fantasia',
                            'filial_cnpj',
                            'filial_ie',
                            'filial_email',
                            'filial_telefone_fixo',
                            'filial_telefone_movel',
                            'filial_site_url',
                            'filial_cep',
                            'filial_endereco',
                            'filial_numero',
                            'filial_bairro',
                            'filial_cidade',
                            'filial_txt_ordem_servico',
                            'franquia',
                            'filial_regime',
                        ), $this->input->post()
                );

                $data['filial_estado'] = strtoupper($this->input->post('filial_estado'));

                $data = html_escape($data);

                $this->core_model->update('filial', $data, array('filial_id' => $filial_id));

                redirect('filial');
            } else {




                // Erro de Validação               

                $data = array(
                    'titulo' => 'Atualizando Filial',
                    'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
                    'scripts' => array(
                        'vendor/mask/jquery.mask.min.js',
                        'vendor/mask/app.js',
                    ),
                    'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $filial_id)),
                );

                $this->load->view('layout/header', $data);
                $this->load->view('filial/edit');
                $this->load->view('layout/footer');
            }
        }
    }

    public function del($filial_id = NULL) {

        if (!$filial_id || !$this->core_model->get_by_id('filial', array('filial_id' => $filial_id))) {
            $this->session->set_flashdata('error', 'Filial não localizado');
            redirect('filial');
        } else {
           
            $this->core_model->delete('filial', array('filial_id'=>$filial_id));
              redirect('filial');
            
        }
    }
    
    
}