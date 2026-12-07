<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class FontePagadora extends CI_Controller {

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
            'titulo' => 'Fonte Pagadora Contas a Pagar',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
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
            )
        );

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/pagar/fonte_pagadora/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function pesq() {

        $data = array(
            'titulo' => 'Pesquisa Fonte Pagadora',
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

        $data['fonte'] = $this->core_model->get_all('fonte_pagadora', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/pagar/fonte_pagadora/pesq');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('fonte_pagadora', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('Fontepagadora');
        } else {

            $this->core_model->delete('fonte_pagadora', array('controle' => $controle));
            redirect('fontepagadora');
        }
    }

    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('fonte_pagadora', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('fontepagadora');
        } else {

            $data = array(
                'titulo' => 'Alterando Fonte Pagadora',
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


            $this->form_validation->set_rules('cpf_cnpj', '', 'required|max_length[20]');
            $this->form_validation->set_rules('nome_fonte', '', 'required|max_length[100]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'cpf_cnpj',
                            'nome_fonte',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('fonte_pagadora', $data, array('controle' => $controle));

                redirect('fontepagadora');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Fonte Pagadora',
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
                    'fonte' => $this->core_model->get_by_id('fonte_pagadora', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/pagar/fonte_pagadora/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Fonte Pagadora',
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


        $this->form_validation->set_rules('cpf_cnpj', '', 'required|max_length[20]');
        $this->form_validation->set_rules('nome_fonte', '', 'required|max_length[100]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'franquia',
                        'cpf_cnpj',
                        'nome_fonte',
                    ), $this->input->post()
            );

            $data = html_escape($data);

            $this->core_model->insert('fonte_pagadora', $data);

            redirect('fontepagadora');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Fonte Pagadora',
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

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pagar/fonte_pagadora/add');
            $this->load->view('layout/cadastros/footer');
        }
    }

}
