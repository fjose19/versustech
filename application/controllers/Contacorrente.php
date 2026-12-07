<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class ContaCorrente extends CI_Controller {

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
            $this->load->view('financeiro/conta_corrente/index');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function add() {


        $data = array(
            'titulo' => 'Cadastrando Conta Corrente',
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


        $this->form_validation->set_rules('banco_nome', '', 'required|max_length[30]');
        $this->form_validation->set_rules('banco_agencia', '', 'max_length[10]');
        $this->form_validation->set_rules('banco_conta', '', 'max_length[20]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'franquia',
                        'tipo_conta',
                        'banco_numero',
                        'banco_nome',
                        'banco_agencia',
                        'banco_conta',
                        'banco_cta_dv',
                        'titular'
                    ), $this->input->post()
            );

            $data = html_escape($data);

            $this->core_model->insert('conta_corrente', $data);

            redirect('contacorrente');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Conta Corrente',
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
            $this->load->view('financeiro/conta_corrente/add');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('conta_corrente', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('contacorrente');
        } else {

            $this->core_model->delete('conta_corrente', array('controle' => $controle));
            redirect('contacorrente');
        }
    }
    
    public function edit($controle = NULL) {

        if (!$controle || !$this->core_model->get_by_id('conta_corrente', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('contacorrente');
        } else {

            $data = array(
                'titulo' => 'Alterando Meios de Pagamento',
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
                    'js/modaladd.js'
                )
            );


            $this->form_validation->set_rules('banco_nome', '', 'required|max_length[30]');
            $this->form_validation->set_rules('banco_agencia', '', 'max_length[10]');
            $this->form_validation->set_rules('banco_conta', '', 'max_length[20]');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'franquia',
                            'tipo_conta',
                            'banco_numero',
                            'banco_nome',
                            'banco_agencia',
                            'banco_conta',
                            'banco_cta_dv',
                            'titular',
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('conta_corrente', $data, array('controle' => $controle));

                redirect('contacorrente');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Conta Corrente',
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
                    'conta' => $this->core_model->get_by_id('conta_corrente', array('controle' => $controle)),
                );

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/conta_corrente/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }
    
    public function pesq() {

        $data = array(
            'titulo' => 'Pesquisa Conta Corrente Cadastrados',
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
                'js/modaladd.js'
            ),
        );

        $data['conta'] = $this->core_model->get_all('conta_corrente', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/conta_corrente/pesq');
        $this->load->view('layout/cadastros/footer');
    }
    
    
    public function controle_add($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('conta_corrente', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('contacorrente');
        };

        $data = array(
            'titulo' => 'Lancando dados controle Conta Corrente',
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
                'js/modaladd.js'
            ),
            'dados_conta'=> $this->core_model->get_by_id('conta_corrente', array('controle'=>$controle))
        );


        $this->form_validation->set_rules('tipo_mov', '', 'required');
        $this->form_validation->set_rules('historico', '', 'max_length[400]');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'dt_mov',
                        'id_movimento',
                        'tipo_mov',
                        'controle_conta',
                        'historico',
                        'operador_lcto',
                        'valor',
                        'tipo_origem',
                    ), $this->input->post()
            );

            $data = html_escape($data);

            $this->core_model->insert('controle_conta', $data);

            redirect('contacorrente');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Movimentos na Conta Corrente',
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
                    'js/modaladd.js'
                ),
                'dados_conta'=> $this->core_model->get_by_id('conta_corrente', array('controle'=>$controle))
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/conta_corrente/controle_add');
            $this->load->view('layout/cadastros/footer');
        }
    }
    
    public function controle_transferencia($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('conta_corrente', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('contacorrente');
        };

        $data = array(
            'titulo' => 'Transferencia entre Conta Corrente',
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
                'js/modaladd.js'
            ),
            'conta_origem'=> $this->core_model->get_by_id('conta_corrente', array('controle'=>$controle)),
            
        );
        
        $data['conta_destino'] = $this->core_model->get_all('conta_corrente', array('franquia'=> $this->input->post('franquia'), 'controle <>' => $controle ));


        $this->form_validation->set_rules('historico', '', 'max_length[400]');


        if ($this->form_validation->run()) {

            // Lançamento Débito Transferencia para conta Origem
            
            $data = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'dt_mov',
                        'controle_conta',
                        'historico',
                        'operador_lcto',
                        'valor',
                        'tipo_origem',
                        'origem_controle',
                        'destino_controle'
                    ), $this->input->post()
            );
            
            $data['tipo_mov'] = 2;
            $data['controle_conta'] = $this->input->post('controle_conta');
            
            
            $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array('franquia'=>$data['usuario_logado']->franquia, 'filial_id'=>$_SESSION['idFilial']));
 
            if(!empty($ult_reg)){
                $data['id_movimento'] = $ult_reg->id_movimento + 1; 
            } else {
                $data['id_movimento'] = 1;                
            }
            

            $data = html_escape($data);

            $this->core_model->insert('controle_conta', $data);

            
            // Lançamento Crédito Transferencia para conta destino
            
            $data = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'dt_mov',
                        'controle_conta',
                        'historico',
                        'operador_lcto',
                        'valor',
                        'tipo_origem',
                        'origem_controle',
                        'destino_controle'
                    ), $this->input->post()
            );
            
            $data['tipo_mov'] = 1;
            $data['controle_conta'] = $this->input->post('destino_controle');
            
            $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array('franquia'=>$data['usuario_logado']->franquia, 'filial_id'=>$_SESSION['idFilial']));
 
            if(!empty($ult_reg)){
                $data['id_movimento'] = $ult_reg->id_movimento + 1; 
            } else {
                $data['id_movimento'] = 1;                
            }
        

            $data = html_escape($data);

            $this->core_model->insert('controle_conta', $data);

            
            
            redirect('contacorrente');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Transferencia entre conta corrente',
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
                    'js/modaladd.js'
                ),
                'conta_origem'=> $this->core_model->get_by_id('conta_corrente', array('controle'=>$controle))
            );
            
            $data['conta_destino'] = $this->core_model->get_all('conta_corrente', array('franquia'=>$data['usuario_logado']->franquia, 'controle <>' => $controle ));

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/conta_corrente/controle_transf');
            $this->load->view('layout/cadastros/footer');
        }
    }


}
