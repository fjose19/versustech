<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Receber extends CI_Controller
{

    private $usuario_permissoes;

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('Receber_model');

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']));


    }


    public function listagem()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'titulo' => 'Controle Financeiro',
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'js/clientes.js',
                    'js/endereco.js',
                    'js/busca-cidade.js',
                ),
                
                'filiais' => $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id'=> $_SESSION['idFilial'])),
                'usuario_permissoes' => $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']))
            );

           
                $data['clientes'] = $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_nome'));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/receber/index');
                $this->load->view('layout/cadastros/footer');

            
        } else {
            redirect('login');
        }
    }

    public function index()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'titulo' => 'Controle Financeiro',
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'

                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'js/clientes.js',
                    'js/endereco.js',
                    'js/busca-cidade.js',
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



            if($this->usuario_permissoes->receber_index != '1'){
                
                redirect('alertas/permissaoacesso/0/0');
               
            }
         

            if($this->usuario_permissoes->receber_dashboard == '1'){

                $data['scripts'][9] = 'js/dashboard-receber.js';
              
                $data['totais'] = $this->dashboard_receber(); 
                $data['cta_vencidas'] = $this->resumo_devedor_periodo(1);
              //  $data['clientes'] = $this->cliente_devedor_all();

                $this->load->view('layout/header', $data);
                $this->load->view('financeiro/receber/dashboard');
                $this->load->view('layout/footer');
            } else {

                $data['clientes'] = $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_nome'));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/receber/index');
                $this->load->view('layout/cadastros/footer');
            }

            
        } else {
            redirect('login');
        }
    }

    public function acoes()
    {

        if ($this->ion_auth->logged_in()) {


            $cliente_id = $this->input->get('cliente_id');

            $data = array(
                'titulo' => 'Detalhes Conta a Receber',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                    'css/zebra-contratos.css',
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'vendor/sweetalert2/sweetalert2.js', 
                    'js/controle_receber.js',
                    'js/dashboard-receber-cliente.js',
                    'js/lctopgtocliente.js',
                    'js/clientes.js',
                    'js/cpr.js'
                ), 
                'clientes' => $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id)),
                'filiais' => $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'])),
                'usuario_permissoes' => $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial'])),

            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }



            $cliente = $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id));


            // ultima compra
            $data['ult_compra'] = $this->core_model->get_by_ultimoregistro('5', 'vendas', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente->cliente_id));
            $data['ult_pgto'] = $this->core_model->get_by_ultimoregistro('6', 'controle_receber_haver', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente->cliente_id));

            $data['totais'] = $this->dashboard_cliente_dados($cliente_id); 
            $data['cta_vencidas'] = $this->resumo_devedor_periodo_cliente(1,$cliente_id);


            $contratos = $this->Receber_model->resumo_receber_num_fat(array('controle_receber.franquia' => $_SESSION['franquia'], 'controle_receber.cliente_id' => $data['clientes']->cliente_id));


            if($contratos){

                foreach($contratos as $ln){

                    $faturaVencidas = $this->Receber_model->resumo_receber_num_fat(array(
                        'controle_receber.franquia'   => $_SESSION['franquia'], 
                        'controle_receber.cliente_id' => $cliente_id,
                        'controle_receber.num_fat'    => $ln->num_fat,
                        'controle_receber.dt_vcto <'  => date('Y-m-d')
                    ));

                    if($faturaVencidas){
                        $vlrVencidas = $faturaVencidas[0]->aberto;
                    } else {
                        $vlrVencidas = 0;
                    }

                    
                    $faturas[] = [
                       'num_fat' => $ln->num_fat,
                       'dt_mov'  => $ln->dt_mov,
                       'cliente_id' => $ln->cliente_id,
                       'valor' => $ln->valor,
                       'aberto'=> $ln->aberto,
                       'vencido'=> $vlrVencidas,
                       'pago'  => $ln->pago,
                       'cliente_nome' =>$ln->cliente_nome
                    ];

                }


            } else {
              
                $faturas[] = [];
            }

            
            // $data['contratos'] = $this->Receber_model->resumo_receber_num_fat(array('controle_receber.franquia' => $_SESSION['franquia'], 'controle_receber.cliente_id' => $data['clientes']->cliente_id));
            $data['contratos'] = $faturas;

       

            $this->load->view('layout/header', $data);
            $this->load->view('financeiro/receber/acoes');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }

    public function add()
    {

        $num_parcela = $this->input->post('num_parcela');
        $cpf = $this->input->post('cliente_cpf_cnpj');


        $data = array(
            'titulo' => 'Lançando contas a Receber',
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

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $this->form_validation->set_rules('franquia', '', 'required|max_length[30]');
        $this->form_validation->set_rules('filial_id', '', 'required');
        $this->form_validation->set_rules('dt_vcto', '', 'required');
        $this->form_validation->set_rules('cliente_id', '', 'required');
        $this->form_validation->set_rules('num_fat', '', 'required');
        $this->form_validation->set_rules('vlr_fat', '', 'required');
        $this->form_validation->set_rules('dt_mov', '', 'required');
        $this->form_validation->set_rules('vlr_parcela', '', 'required');
        $this->form_validation->set_rules('qtde_parcelas', '', 'required');
        $this->form_validation->set_rules('custo_id', '', 'required');


        if ($this->form_validation->run()) {


            $data = elements(
                array(
                    'franquia',
                    'filial_id',
                    'dt_vcto',
                    'dt_mov',
                    'cliente_id',
                    'num_fat',
                    'vlr_fat',
                    'vlr_parcela',
                    'qtde_parcelas',
                    'custo_id'
                ),
                $this->input->post()
            );


            $data['situacao'] = 1;
            $data['vlr_aberto'] = $this->input->post('vlr_parcela');
            $data['dias_atraso'] = 0;
            $data['parcela'] = $num_parcela;

            $data = html_escape($data);

            $this->core_model->insert('controle_receber', $data);

            if ($num_parcela < $this->input->post('qtde_parcelas')) {

                $data['num_parcela'] = $num_parcela + 1;

                $data = array(
                    'titulo' => 'Lançando Contas a Receber',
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

                $data['custos_pai'] = $this->core_model->get_all_order('centro_custo', array('franquia' => $data['usuario_logado']->franquia), 'codigo');
                $data['dados_cliente'] = $this->core_model->get_by_id('clientes', array('franquia' => $this->input->post('franquia'), 'cliente_cpf_cnpj' => $cpf));

                $data['dt_vcto'] = date('Y-m-d', strtotime($this->input->post('dt_vcto') . ' + 30 days'));
                $data['dt_mov'] = $this->input->post('dt_mov');
                $data['num_fat'] = $this->input->post('num_fat');
                $data['vlr_fat'] = $this->input->post('vlr_fat');
                $data['vlr_parcela'] = $this->input->post('vlr_parcela');
                $data['qtde_parcelas'] = $this->input->post('qtde_parcelas');
                $data['custo_id'] = $this->input->post('custo_id');
                $data['num_parcela'] = $num_parcela + 1;

                $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/receber/add');
                $this->load->view('layout/cadastros/footer');
            } else {
                redirect('Receber');
            }
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Lançando Contas a Receber',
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

            $data['custos_pai'] = $this->core_model->get_all_order('centro_custo', array('franquia' => $data['usuario_logado']->franquia), 'codigo');
            $data['num_parcela'] =  1;

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));


            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/receber/add');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function dados_baixar()
    {


        $quitar_varias = $this->input->post('vquitar');
        $cliente_id    = $this->input->post('cliente_id');

        // acessar formulario para baixar Prestação
        if ($quitar_varias == '') {


            $data = array(
                'titulo' => 'Quitar Contas a Receber',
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
                    'js/modaladd.js',
                    'vendor/mask/app.js',
                    'vendor/mask/jquery.mask.min.js'
                )
            );

            $data['filial'] = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $_SESSION['idFilial']));
            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/receber/dados_baixar');
            $this->load->view('layout/cadastros/footer');
        } else {

            //formulário para baixar várias contas
            $data = array(
                'titulo' => 'Quitar Varias Contas a Receber',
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
                    'js/modaladd.js',
                    'vendor/mask/app.js',
                    'vendor/mask/jquery.mask.min.js'
                )
            );

            $data['filial'] = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $_SESSION['idFilial']));
            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

            $contas = $this->core_model->get_all('controle_receber', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'situacao' => 1));

            $data['parcelas'] = array();

            $vlr_incluido1 = 0;
            $vlr_receb = 0;
            $vlr_excedente = 0;

            foreach ($contas as $contas_baixar) {


                $vlr_incluido1 += $contas_baixar['vlr_aberto'];

                if ($vlr_incluido1 < 10) {
                    echo '<pre>';
                    print_r($vlr_incluido1);
                    exit;
                } else {
                    echo '<pre>';
                    print_r($vlr_incluido1);
                    exit;
                }




                //                                if( $vlr_incluido1 < $quitar_varias ) {
                //                                    $vlr_incluido1 = $vlr_incluido1 + $contas_baixar->vlr_aberto;
                //                                    $vlr_receb =  $quitar_varias - $contas_baixar->vlr_aberto - $vlr_incluido1 ;
                //                                    
                //                                    
                ////                                    echo '<pre>';
                ////                                    print_r($vlr_receb);
                ////                                    exit();
                ////                            
                ////                                    
                //                                    array_push($data['parcelas'],['vlr_digitado'=>$quitar_varias,'controle'=>$contas_baixar->controle,'vlr_parcela'=>$contas_baixar->vlr_parcela, 'vlr_aberto'=>$contas_baixar->vlr_aberto,'vlr_quitado'=>$contas_baixar->vlr_quitado,'vlr_pago'=>$contas_baixar->vlr_aberto,]);    
                //                                    
                //                                } else {
                //                                    
                //                                    $vlr_receb = $vlr_incluido1 - $quitar_varias - $contas_baixar->vlr_aberto ;
                //                                    $vlr_excedente = $vlr_incluido1 - $quitar_varias;
                //                                    
                //                                    
                //                                    $vlr_receb = abs($vlr_receb);
                //                                    $vlr_incluido1 = ( $vlr_incluido1 + $vlr_receb );                                    
                //                                    array_push($data['parcelas'],['vlr_digitado'=>$quitar_varias,'controle'=>$contas_baixar->controle,'vlr_parcela'=>$contas_baixar->vlr_parcela, 'vlr_aberto'=>$contas_baixar->vlr_aberto,'vlr_quitado'=>$contas_baixar->vlr_quitado,'vlr_pago'=>$vlr_receb,'vlr_restante'=>$vlr_excedente]);    
                //                                }                               

            };

            exit;

            //                            
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/receber/baixar_varias_parcelas');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function baixar_parcela($controle = null)
    {




        if ($this->usuario_permissoes->receber_baixar == 0) {

            $a[] = array(
                'status' => '401' // acesso negado
            );

            echo json_encode($a);
            exit();
        }


        if (!$controle || !$this->core_model->get_by_id('controle_receber', array('controle' => $controle))) {

            $a[] = array(
                'status' => '500'
            );

            echo json_encode($a);
        } else {


            $parcela = $this->core_model->get_by_id('controle_receber', array('controle' => $controle));

            if ($parcela->situacao == 1) {

                // proibir intercalações
                
                /*
                $parcela_anterior = $this->core_model->get_by_id('controle_receber', array(
                    'franquia' => $parcela->franquia,
                    'filial_id' => $parcela->filial_id,
                    'num_fat' => $parcela->num_fat,
                    'parcela' => $parcela->parcela - 1
                ));

                if ($parcela_anterior) {

                    if ($parcela_anterior->situacao == 1) {
                        $a[] = array(
                            'status' => '501' // proibido intercalações
                        );

                        echo json_encode($a);

                        exit();
                    }
                }
                
                */

                $this->form_validation->set_rules('controle-baixa', '', 'required');

                if ($this->form_validation->run()) {

                    $vlr_original      = str_replace(',','', $this->input->post('baixa_vlr_parcela'));
                    $vlr_aberto        = str_replace(',','', $this->input->post('baixa_total_aberto'));
                    $vlr_juros_cobrado = str_replace(',','', $this->input->post('baixa_juros'));
                    $vlr_recebido      = str_replace(',','',$this->input->post('baixa_total_receb'));
                    $v_pagar       = str_replace(',','', $this->input->post('baixa_vlr_pagar'));
                    $v_quitado     = str_replace(',','', $this->input->post('baixa_total_quit'));
                    $vlr_juros_rec = str_replace(',','', $this->input->post('vlr_juros_rec'));

                    $data = elements(
                        array(
                            'dt_pgto',
                        ),
                        $this->input->post()
                    );

                    if($this->input->post('opcao') !== null){
                        
                        $opcao = $this->input->post('opcao');
                        
                        if($opcao == 1){
        
        
                                $data['situacao'] = 2;
                                $data['vlr_aberto'] = 0;
                                $data['vlr_juros_rec'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                                $data['vlr_juros'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                            
        
                                $data['vlr_quitado'] = str_replace(',','',  $parcela->vlr_quitado ) + str_replace(',','',  $v_quitado);
            
                                $data['operador_id_quit'] = $this->session->userdata('user_id');
            
                                $data = html_escape($data);
            
                                $this->core_model->update('controle_receber', $data, array('controle' => $controle));
        
                            
                        } else {
                            
                           if (str_replace(',','',$v_quitado) < str_replace(',','',$v_pagar)) {
                            // dispensa de juros
                            if ($vlr_juros_rec == 0) {
    
                                if ($this->usuario_permissoes->receber_disp_juros == 0) {
                                    $a[] = array(
                                        'status' => '401' // acesso negado
                                    );
    
                                    echo json_encode($a);
                                    exit();
                                }
    
    
                                if (str_replace(',','', $v_quitado) == str_replace(',','',$vlr_aberto)) {
                                    $data['situacao'] = 2;
                                    $data['vlr_aberto'] = (str_replace(',','', $vlr_original) - str_replace(',','', $vlr_recebido)) - str_replace(',','', $v_quitado);
                                    $data['vlr_juros_rec'] = 0;
                                } else {
                                    $data['situacao'] = 1;
                                    $data['vlr_aberto'] = (str_replace(',','', $vlr_original) - str_replace(',','', $vlr_recebido)) - str_replace(',','', $v_quitado);
                                    $data['vlr_juros_rec'] = 0;
                                }
                            } else {
    
                                if ($this->session->userdata('user_id') == 16 || $this->session->userdata('user_id') == 51  ) { // apagar depois JOSAFA
                                    if ($this->input->post('opcao') == 1) { // quitar a parcela
                                        $data['situacao'] = 2;
                                        $data['vlr_aberto'] = 0;
                                        $data['vlr_juros_rec'] = str_replace(',','', $parcela->vlr_juros_rec ) + str_replace(',','', $vlr_juros_rec);
                                        $data['vlr_juros'] = str_replace(',','', $parcela->vlr_juros_rec ) + str_replace(',','',$vlr_juros_rec);
                                    } else {
                                        $data['situacao'] = 1;
                                        $data['vlr_aberto'] = (str_replace(',','', $vlr_original ) - str_replace(',','',  $vlr_recebido)) - str_replace(',','',  $v_quitado);
                                        $data['vlr_juros_rec'] = 0;
                                    }
                                } else {
                                    $data['situacao'] = 1;
                                    $data['vlr_aberto'] = str_replace(',','',  $v_pagar ) - str_replace(',','',  $v_quitado);
                                    $data['vlr_juros_rec'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                                }
                            }
                            } else {
                                $data['situacao'] = 2;
                                $data['vlr_aberto'] = 0;
                                $data['vlr_juros_rec'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                                $data['vlr_juros'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                            }
        
                            $data['vlr_quitado'] = str_replace(',','',  $parcela->vlr_quitado ) + str_replace(',','',  $v_quitado);
        
                            $data['operador_id_quit'] = $this->session->userdata('user_id');
        
                            $data = html_escape($data);
        
                            $this->core_model->update('controle_receber', $data, array('controle' => $controle));
         
                            
                            
                        }
                        
                    
                        
                    } else {
                    
                       // se não existir a opção QUITAR OU HAVER
                           
                           if (str_replace(',','',$v_quitado) < str_replace(',','',$v_pagar)) {
                            // dispensa de juros
                            if ($vlr_juros_rec == 0) {
    
                                if ($this->usuario_permissoes->receber_disp_juros == 0) {
                                    $a[] = array(
                                        'status' => '401' // acesso negado
                                    );
    
                                    echo json_encode($a);
                                    exit();
                                }
    
    
                                if (str_replace(',','', $v_quitado) == str_replace(',','',$vlr_aberto)) {
                                    $data['situacao'] = 2;
                                    $data['vlr_aberto'] = (str_replace(',','', $vlr_original) - str_replace(',','', $vlr_recebido)) - str_replace(',','', $v_quitado);
                                    $data['vlr_juros_rec'] = 0;
                                } else {
                                    $data['situacao'] = 1;
                                    $data['vlr_aberto'] = (str_replace(',','', $vlr_original) - str_replace(',','', $vlr_recebido)) - str_replace(',','', $v_quitado);
                                    $data['vlr_juros_rec'] = 0;
                                }
                            } else {
    
                                if ($this->session->userdata('user_id') == 16 || $this->session->userdata('user_id') == 51  ) { // apagar depois JOSAFA
                                    if ($this->input->post('opcao') == 1) { // quitar a parcela
                                        $data['situacao'] = 2;
                                        $data['vlr_aberto'] = 0;
                                        $data['vlr_juros_rec'] = str_replace(',','', $parcela->vlr_juros_rec ) + str_replace(',','', $vlr_juros_rec);
                                        $data['vlr_juros'] = str_replace(',','', $parcela->vlr_juros_rec ) + str_replace(',','',$vlr_juros_rec);
                                    } else {
                                        $data['situacao'] = 1;
                                        $data['vlr_aberto'] = (str_replace(',','', $vlr_original ) - str_replace(',','',  $vlr_recebido)) - str_replace(',','',  $v_quitado);
                                        $data['vlr_juros_rec'] = 0;
                                    }
                                } else {
                                    $data['situacao'] = 1;
                                    $data['vlr_aberto'] = str_replace(',','',  $v_pagar ) - str_replace(',','',  $v_quitado);
                                    $data['vlr_juros_rec'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                                }
                            }
                            } else {
                                $data['situacao'] = 2;
                                $data['vlr_aberto'] = 0;
                                $data['vlr_juros_rec'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                                $data['vlr_juros'] = str_replace(',','',  $parcela->vlr_juros_rec ) + str_replace(',','',  $vlr_juros_rec);
                            }
        
                            $data['vlr_quitado'] = str_replace(',','',  $parcela->vlr_quitado ) + str_replace(',','',  $v_quitado);
        
                            $data['operador_id_quit'] = $this->session->userdata('user_id');
        
                            $data = html_escape($data);
        
                            $this->core_model->update('controle_receber', $data, array('controle' => $controle));
        
    
                    }


                    // Lanca o pagamento da parcela na tabela contas_receber_haver
                    $data_haver = elements(
                        array(
                            'dt_pgto'
                            
                        ),
                        $this->input->post()
                    );
                    $data_haver['franquia'] = $parcela->franquia;
                    $data_haver['filial_id'] = $parcela->filial_id;
                    $data_haver['dt_mov'] = $parcela->dt_mov;
                    $data_haver['dt_vcto'] = $parcela->dt_vcto;
                    $data_haver['cliente_id'] = $parcela->cliente_id;
                    $data_haver['num_fat'] = $parcela->num_fat;
                    $data_haver['vlr_fat'] = $parcela->vlr_fat;
                    $data_haver['vlr_parcela'] = $parcela->vlr_parcela;
                    $data_haver['vlr_aberto'] = $parcela->vlr_aberto;
                    $data_haver['vlr_juros'] = str_replace(',','',$this->input->post('baixa_juros'));
                    $data_haver['vlr_juros_rec'] = 0; 
                    $data_haver['vlr_quitado'] = $v_quitado; 
                    $data_haver['situacao'] = 2;
                    $data_haver['qtde_parcelas'] = $parcela->qtde_parcelas;
                    $data_haver['parcela'] = $parcela->parcela;
                    $data_haver['dias_atraso'] = $parcela->dias_atraso;
                    $data_haver['operador_id_lcto'] = $parcela->operador_id_lcto;
                    $data_haver['operador_id_quit'] = $this->session->userdata('user_id');
                    $data_haver['operador_id_vinculado'] = $parcela->operador_id_vinculado;
                    $data_haver['nome_comprador'] = $parcela->nome_comprador;
                    $data_haver['custo_id'] = $parcela->custo_id;
                    $data_haver['tipo_parcela'] = $parcela->tipo_parcela;
                    $data_haver['plano'] = $parcela->plano;


                    $tipo_pgto =  $this->input->post('tipo_pgto');
                    $complemento_pgto = $this->input->post('complemento_pgto');
                    $vlr_pgto = $this->input->post('vlr_pgto');
                    $qtde_pgto = count($tipo_pgto);


                    for ($i = 0; $i < $qtde_pgto; $i++) {

                        if ($tipo_pgto[$i] == 'Dinheiro') {
                            $data_haver['dinheiro'] = str_replace(',', '', $vlr_pgto[$i]);
                            $data_haver['dinheiro_compl'] = $complemento_pgto[$i];
                        }
                        if ($tipo_pgto[$i] == 'Cartao') {
                            $data_haver['cartao'] = str_replace(',', '', $vlr_pgto[$i]);
                            $data['cartao_compl'] = $complemento_pgto[$i];
                        }
                        if ($tipo_pgto[$i] == 'Transferencia') {
                            $data_haver['transferencia'] = str_replace(',', '', $vlr_pgto[$i]);
                            $data_haver['transferencia_compl'] = $complemento_pgto[$i];
                        }
                        if ($tipo_pgto[$i] == 'Deposito') {
                            $data_haver['deposito'] = str_replace(',', '', $vlr_pgto[$i]);
                            $data_haver['deposito_compl'] = $complemento_pgto[$i];
                        }
                        if ($tipo_pgto[$i] == 'Pix') {
                            $data_haver['pix'] = str_replace(',', '', $vlr_pgto[$i]);
                            $data_haver['pix_compl'] = $complemento_pgto[$i];
                        }
                    }

                    $data_ccx = html_escape($data_haver);

                    $this->core_model->insert('controle_receber_haver', $data_haver);


                    
                    // lanca no caixa
                    $nomeCliente = $this->core_model->get_by_id('clientes', array(
                        'franquia'  => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'cliente_id' => $parcela->cliente_id
                    ));

                    $parametros = [
                        'franquia'  => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'operador_id' => $this->session->userdata('user_id'),
                        'custo_id'    => $parcela->custo_id,
                        'dt_mov'      => date('Y-m-d'),
                        'tipo_mov'    => 'Receitas',
                        'cliente_id'  => $parcela->cliente_id,
                        'nome'        => $nomeCliente->cliente_nome,
                        'referente'   => 'Receb. Contas ' .  strtoupper($nomeCliente->cliente_nome)
                    ];

                    $tipo_pgtoCCx        = $this->input->post('tipo_pgto');
                    $complemento_pgtoCCx = $this->input->post('complemento_pgto');
                    $vlr_pgtoCCx         = $this->input->post('vlr_pgto');
                    $qtde_pgtoCCX        = count($tipo_pgtoCCx);
                    $vlr_totalCCx        = 0;

                    for ($i = 0; $i < $qtde_pgtoCCX; $i++) {

                        $vlr_totalCCx +=  str_replace(',', '', $vlr_pgtoCCx[$i]);

                        if ($tipo_pgtoCCx[$i] == 'Dinheiro') {
                            $parametros['dinheiro'] = str_replace(',', '', $vlr_pgtoCCx[$i]);
                            $parametros['dinheiro_compl'] = $complemento_pgtoCCx[$i];
                        }
                        if ($tipo_pgtoCCx[$i] == 'Cartao') {
                            $parametros['cartao'] = str_replace(',', '', $vlr_pgtoCCx[$i]);
                            $parametros['cartao_compl'] = $complemento_pgtoCCx[$i];
                        }
                        if ($tipo_pgtoCCx[$i] == 'Transferencia') {
                            $parametros['transferencia'] = str_replace(',', '', $vlr_pgtoCCx[$i]);
                            $parametros['transferencia_compl'] = $complemento_pgtoCCx[$i];
                        }
                        if ($tipo_pgtoCCx[$i] == 'Deposito') {
                            $parametros['deposito'] = str_replace(',', '', $vlr_pgtoCCx[$i]);
                            $parametros['deposito_compl'] = $complemento_pgtoCCx[$i];
                        }
                        if ($tipo_pgtoCCx[$i] == 'Pix') {
                            $parametros['pix'] = str_replace(',', '', $vlr_pgtoCCx[$i]);
                            $parametros['pix_compl'] = $complemento_pgtoCCx[$i];
                        }
                    }

                    $parametros['valor'] = $vlr_totalCCx;

                    $parametros = html_escape($parametros);

                    $id_caixa = $this->core_model->insertID('caixa', $parametros, TRUE);

                    if ($id_caixa) {
                        // $id_caixa contém a chave primária inserida

                        $dataIDCaixa = [
                            'controle_ccx' => $id_caixa
                        ]; 
            
                        $this->core_model->update('controle_receber', $dataIDCaixa, array('controle' => $controle));
        
                    }
                    
                    $a[] = array(
                        'status' => '200',
                        'controle' => $id_caixa
                    );

                };
            } else {

                $a[] = array(
                    'status' => '201', // ja quitado
                    'controle' => 0
                );
            }


            echo json_encode($a);
        }
    }

    public function desliquidar_parcela()
    {


        if ($this->usuario_permissoes->receber_desliq == 0) {

            $a[] = array(
                'status' => '401' // acesso negado
            );

            echo json_encode($a);
            exit();
        }


        $controle = $this->input->post('controle');

        $parcelaDesliquida = $this->core_model->get_by_id('controle_receber_haver', array('controle' => $controle));
        
        $parcela = $this->core_model->get_by_id('controle_receber', array(
            'franquia' => $parcelaDesliquida->franquia,
            'filial_id' => $parcelaDesliquida->filial_id,
            'num_fat' => $parcelaDesliquida->num_fat,
            'parcela' => $parcelaDesliquida->parcela
        ));

        $vlr_aberto =  $parcela->vlr_aberto + $parcelaDesliquida->vlr_quitado;
        $vlr_aberto = $vlr_aberto - $parcelaDesliquida->vlr_juros_rec;

        $deslquida['situacao'] = '1';
        $deslquida['operador_id_quit'] = '0';
        $deslquida['vlr_juros'] = '0';
        $deslquida['vlr_aberto'] = $vlr_aberto;
        $deslquida['vlr_quitado'] = $parcela->vlr_quitado - $parcelaDesliquida->vlr_quitado;

        $this->core_model->update('controle_receber', $deslquida, array(
            'franquia' => $parcelaDesliquida->franquia,
            'filial_id' => $parcelaDesliquida->filial_id,
            'num_fat' => $parcelaDesliquida->num_fat,
            'parcela' => $parcelaDesliquida->parcela
        ));

        $this->core_model->delete('controle_receber_haver', array('controle' => $parcelaDesliquida->controle));

        $controle_ccx = $parcela->controle_ccx;

        if($controle_ccx > 0){

        
            $this->core_model->delete('caixa', array(
                'controle' => $controle_ccx 
            ));

        
        }

        $a[] = array(
            'status' => '200' // Desliquidado
        );

        echo json_encode($a);
    }

    public function baixar_varias($cliente_id = NULL)
    {



        if (!$cliente_id || $cliente_id = 0 || !$this->core_model->get_by_id('controle_receber', array('cliente_id' => $cliente_id, 'situacao' => 1))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('receber');
        }

        $data = array(
            'titulo' => 'Quitar Contas a Receber',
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
                'js/modaladd.js',
                'vendor/mask/app.js',
                'vendor/mask/jquery.mask.min.js'

            )
        );

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $this->form_validation->set_rules('franquia', '', 'required');
        $this->form_validation->set_rules('teste', '', 'required');

        if ($this->form_validation->run()) {

            $v_aberto  = $this->input->post('aberto');
            $v_quitado = $this->input->post('vlr_quitado');


            $data = elements(
                array(
                    'dt_pgto',
                    'vlr_juros_rec',

                ),
                $this->input->post()
            );

            if ($v_quitado < $v_aberto) {
                $data['situacao'] = 1;
                $data['vlr_aberto'] = $v_aberto - $v_quitado;
            } else {
                $data['situacao'] = 2;
                $data['vlr_aberto'] = 0;
            }

            $data['vlr_quitado'] = $this->input->post('quitado') + $v_quitado;

            if (!$this->core_model->get_by_id('operador', array('pws' => $this->input->post('pws_operador')))) {
                $this->session->set_flashdata('error', 'Operador não Localizado tente outra vez');
                redirect('Receber');
            } else {

                $operador = $this->core_model->get_by_id('operador', array('pws' => $this->input->post('pws_operador')));

                $data['operador_id_quit'] = $operador->controle;

                $data = html_escape($data);

                //                              $this->core_model->update('controle_receber', $data, array('controle' => $controle));


                // Lancar movimento no caixa

                $data_ccx = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'custo_id',
                        'num_fat',
                    ),
                    $this->input->post()
                );

                $data_ccx['dt_mov'] = $this->input->post('dt_pgto');
                $data_ccx['valor'] = $v_quitado;
                $data_ccx['obs'] = 'Pgto Parcela ' . $this->input->post('parcela') . ' Fatura nº ' . $this->input->post('num_fat');
                $data_ccx['operador_id'] = $operador->controle;

                $data_ccx = html_escape($data_ccx);

                $this->core_model->insert('ccx_receitas', $data_ccx);

                redirect('Receber');
            }
        } else {

            $data = array(
                'titulo' => 'Quitar varias Contas a Receber',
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
                    'js/modaladd.js',
                    'vendor/mask/app.js',
                    'vendor/mask/jquery.mask.min.js'

                ),

                'cliente_id' => $cliente_id
            );

            $data['filial'] = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $_SESSION['idFilial']));

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/receber/baixar_varias_parcela');
            $this->load->view('layout/cadastros/footer');
        }
    }

    public function del_parcela()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $controle = $this->input->post('controle');

            if ($controle || $this->core_model->get_by_id('controle_receber', array('controle' => $controle))) {

                $permicao_acesso = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));

                if ($permicao_acesso->receber_apaga == 0) {
                    $a[] = array(
                        'status' => '401' // Acesso Negado
                    );
                } else {

                    $conta = $this->core_model->get_by_id('controle_receber', array('controle' => $controle));

                    $contas_recebidas = $this->core_model->get_by_id(
                        'controle_receber_haver',
                        array(
                            'franquia' => $conta->franquia,
                            'filial_id' => $conta->filial_id,
                            'num_fat' => $conta->num_fat,
                            'parcela' => $conta->parcela
                        )
                    );

                    if ($contas_recebidas) {
                        $a[] = array(
                            'status' => '402' // Removido com Sucesso
                        );
                    } else {

                        $this->core_model->delete('controle_receber', array('controle' => $controle));

                        $a[] = array(
                            'status' => '200' // Removido com Sucesso
                        );

                        echo json_encode($a);
                    }
                }
            } else {

                $a[] = array(
                    'status' => '401' // acesso negado
                );

                echo json_encode($a);
            }
        }
    }

    public function altera_parcela_contrato()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $controle = $this->input->post('controle-parcela-alterar');
            $parcela =  $this->core_model->get_by_id('controle_receber', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'controle' => $controle));

            if ($this->usuario_permissoes->receber_altera == 0) {
                $a[] = array(
                    'status' => '403' // acesso negado, sem permissão para alteracao
                );

                echo json_encode($a);
                exit();
            }


            if ($parcela) {

                $parcela_baixada =  $this->core_model->get_by_id('controle_receber_haver', array(
                    'franquia' => $parcela->franquia,
                    'filial_id' => $parcela->filial_id,
                    'num_fat' => $parcela->num_fat,
                    'parcela' => $parcela->parcela
                ));

                if ($parcela_baixada) {
                    $a[] = array(
                        'status' => '202' // Não é possivel alterar parcela com registro de baixa
                    );

                    echo json_encode($a);
                } else {

                    $data = str_replace("/", "-", $this->input->post('altera_vcto'));
                    $data = date('Y-m-d', strtotime($data));

                    $aAlterar['dt_vcto'] =  $data;
                    $aAlterar['parcela'] = $this->input->post('altera_parcela');
                    $aAlterar['vlr_parcela'] = str_replace(',', '', $this->input->post('altera_vlr_parcela'));
                    $aAlterar['vlr_aberto'] =  str_replace(',', '', $this->input->post('altera_vlr_parcela'));

                    $this->core_model->update('controle_receber', $aAlterar, array('controle' => $controle));

                    $a[] = array(
                        'status' => '200' // Alterado com sucesso
                    );

                    echo json_encode($a);
                }
            } else {

                $a[] = array(
                    'status' => '400' // parcela nao localizada
                );

                echo json_encode($a);
            }
        };
    }

    public function busca_parcelas_contrato()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $contrato  = $this->input->post('contrato');
            $cliente_id = $this->input->post('cliente_id');
            $prestacao = $this->input->post('prestacao');

            if ($prestacao == 0) {
                $parcelas = $this->core_model->get_all_order('controle_receber', array(
                    'franquia' => $_SESSION['franquia'], 
                    'filial_id' => $_SESSION['idFilial'], 
                    'cliente_id' => $cliente_id, 
                    'num_fat' => $contrato
                ));
            } else {
                $parcelas = $this->core_model->get_all_order('controle_receber', array(
                    'franquia' => $_SESSION['franquia'], 
                    'filial_id' => $_SESSION['idFilial'], 
                    'cliente_id' => $cliente_id, 
                    'num_fat' => $contrato, 
                    'parcela' => $prestacao
                ));
            }



            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
            $carencia_juros = $filial->filial_juros_carencia;


            foreach ($parcelas as $parcela) {



                // calcula dias atraso

                if ($parcela->situacao == 2) {

                    if ($parcela->vlr_juros_rec > 0) {
                        $atraso = diasDatas($parcela->dt_vcto, $parcela->dt_pgto);
                    } else {
                        $atraso = 0;
                    }

                    $juros = 0;
                    $status = 'pago';
                    $corlinha = 'green';
                } else {

                    $status = 'aberto';

                    if ($parcela->dt_vcto > date('Y-m-d')) {
                        $atraso = 0;
                        $juros = 0;
                        $corlinha = '';
                    } else {

                        // calculo de juros
                        if ( str_replace(',','',$parcela->vlr_quitado) > 0) {
                            $atraso = diasDatas($parcela->dt_vcto, date('Y-m-d'));
                        } else {
                            $atraso = diasDatas($parcela->dt_vcto,date('Y-m-d'));
                            
                        }


                        if ($atraso > $carencia_juros) {
                            $juros  = $filial->filial_juros_rec * $atraso;
                            $corlinha = 'red';
                        } else {
                            $juros = 0;
                            $corlinha = '';
                        }
                    }
                }

                $vlr_aberto = $parcela->vlr_aberto;
                $vlr_aberto = $vlr_aberto + $juros;


                $dataparcela[] = array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id' => $_SESSION['idFilial'],
                    'controle' => $parcela->controle,
                    'num_fat' => $parcela->num_fat,
                    'cliente_id'   => $parcela->cliente_id,
                    'parcela'  => $parcela->parcela,
                    'dt_vcto' =>  formata_data_banco_sem_hora($parcela->dt_vcto),
                    'vlr_parcela' => number_format($parcela->vlr_parcela, 2),
                    'vlr_aberto' => number_format($parcela->vlr_aberto, 2),
                    'vlr_quitado' => number_format($parcela->vlr_quitado, 2),
                    'dias_atraso' => $atraso,
                    'vlr_juros' => number_format($juros, 2),
                    'vlr_pagar' => number_format($vlr_aberto, 2),
                    'status' => $status,
                    'corlinha' => $corlinha
                );
            }

            echo json_encode($dataparcela);
        };
    }

    public function busca_parcelas_contrato_baixados()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $contrato  = $this->input->post('contrato');
            $cliente_id = $this->input->post('cliente_id');
            $prestacao = $this->input->post('prestacao');

            if ($prestacao == 0) {
                $parcelas = $this->core_model->get_all_order('controle_receber_haver', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'num_fat' => $contrato));
            } else {
                $parcelas = $this->core_model->get_all_order('controle_receber_haver', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'num_fat' => $contrato, 'parcela' => $prestacao));
            }


            foreach ($parcelas as $parcela) {

                $operador_quit = $this->core_model->get_by_id('users', array('users.id' => $parcela->operador_id_quit));

                $dataparcela[] = array(
                    'franquia'    => $_SESSION['franquia'],
                    'filial_id'   => $_SESSION['idFilial'],
                    'controle'    => $parcela->controle,
                    'num_fat'     => $parcela->num_fat,
                    'cliente_id'  => $parcela->cliente_id,
                    'parcela'     => $parcela->parcela,
                    'dias_atraso' => $parcela->dias_atraso,
                    'dt_vcto'     => formata_data_banco_sem_hora($parcela->dt_vcto),
                    'dt_pgto'     => formata_data_banco_sem_hora($parcela->dt_pgto),
                    'vlr_parcela' => number_format($parcela->vlr_parcela, 2),
                    'juros_rec'   => number_format($parcela->vlr_juros_rec, 2),
                    'vlr_quitado' => number_format($parcela->vlr_quitado, 2),
                    'operador'    => $operador_quit->first_name . ' ' . $operador_quit->last_name
                );
            }

            echo json_encode($dataparcela);
        };
    }

    public function imprimir_carne()
    {

       $num_fat = $this->input->get('num_fat');   
       $parcela = $this->input->get('parcela');   
       $tipo = $this->input->get('tipo');   

      
        if ($num_fat) {

            if ($parcela) {
                $carne = $this->core_model->get_all_order('controle_receber', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'num_fat' => $num_fat, 'parcela' => $parcela), 'parcela');
            } else {
                $carne = $this->core_model->get_all_order('controle_receber', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'num_fat' => $num_fat), 'parcela');
            }

            if ($carne) {

                $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

                $cliente = $this->core_model->get_fields('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $carne[0]->cliente_id), array('cliente_nome'));
                $operador = $this->core_model->get_by_id('users', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id')));

                $file_name = 'carne_prestacao&nbsp;_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

                $pathlogo = base_url('/public/img/empresa/' . strtolower($_SESSION['franquia']) . '.jpeg');
         

                if ($_SESSION['franquia'] == 'LSOUZA') {

                    if ($tipo == 'impresso') {
                        $html = '<html>';
                        $html .=   '<head>';
                        $html .=       '<title>Imprmindo Carne de Prestacao</title>';
                        $html .=   '</head>';
                        $html .=   '<body>';


                        for ($i = 0; $i < count($carne); $i++) {

                            $html .=        '<table width="100%"> ';
                            $html .=           '<tr>';

                            $html .=              '<td style="width:50%;">';


                            // Lado Esquerdo do carnê
                            $html .=    '<fieldset id="esquerdo" style="border: 1px solid; width:100%;  height:235px;">';

                            $html .=        '<table width="100%"> ';
                            $html .=           '<tr>';

                            $html .=              '<td style="width:30%;">'
                                .                  '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:1%;"/>'
                                .               '</td>';

                            $html .=              '<td style="width:70%; font-size:12px;">'
                                .                    ' <strong style="font-size:100%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                                .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                                .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                .                    ' <input type="text" id="contrato" style="border:1px solid; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                                .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                .                    ' <span for="parcela">Vendedor</span>'
                                .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                                .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                                .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                                .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                                .                    ' <input type="text" id="vcto" style="border:1px solid; width:65px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                .                    ' <input type="text" id="parcela" style="border:1px solid; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                .                    ' <input type="text" id="valor" style="border:1px solid; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                            $html .=              '<strong>Atenção!</strong><br>';
                            $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                            $html .=               '</td>';


                            $html .=              '<td style="font-size:12px;" colspan="2">'
                                .                    ' <span>Desconto</span>'
                                .                    ' <input type="text" id="desconto" style="border:1px solid; width:100px; height:15px; margin-left:12%"><br>'
                                .                    ' <span>Juros</span>'
                                .                    ' <input type="text" id="juros" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                                .                    ' <span>Total</span>'
                                .                    ' <input type="text" id="total" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                                .               '</td>';


                            $html .=            '</tr>';


                            $html .=         '</table>';


                            $html .=     '</fieldset>';

                            $html .=              '</td>';
                            $html .=              '<td style="width:50%;">';

                            // Lado direito do carnê
                            $html .=    '<fieldset id="direito" style="border: 1px solid; width:100%; height:235px;">';

                            $html .=        '<table width="100%"> ';
                            $html .=           '<tr>';

                            $html .=              '<td style="width:30%;">'
                                .                   '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:1%;"/>'
                                .               '</td>';

                            $html .=              '<td style="width:70%; font-size:12px;">'
                                .                    ' <strong style="font-size:100%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                                .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                                .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                .                    ' <input type="text" id="contrato" style="border:1px solid; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                                .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                .                    ' <span for="parcela">Vendedor</span>'
                                .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                                .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                                .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                                .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                                .                    ' <input type="text" id="vcto" style="border:1px solid; width:65px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                .                    ' <input type="text" id="parcela" style="border:1px solid; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                .                    ' <input type="text" id="valor" style="border:1px solid; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                .               '</td>';

                            $html .=            '</tr>';

                            $html .=           '<tr>';

                            $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                            $html .=              '<strong>Atenção!</strong><br>';
                            $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                            $html .=               '</td>';


                            $html .=              '<td style="font-size:12px;" colspan="2">'
                                .                    ' <span>Desconto</span>'
                                .                    ' <input type="text" id="desconto" style="border:1px solid; width:100px; height:15px; margin-left:12%"><br>'
                                .                    ' <span>Juros</span>'
                                .                    ' <input type="text" id="juros" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                                .                    ' <span>Total</span>'
                                .                    ' <input type="text" id="total" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                                .               '</td>';


                            $html .=            '</tr>';


                            $html .=         '</table>';



                            $html .=     '</fieldset>';

                            $html .=              '</td>';
                            $html .=              '</tr>';
                            $html .=              '</table>';
                        }


                        $html .=   '</body>';
                        $html .= '</html>';

                        //  echo $html;
                        $this->pdf->createPDF($html, $file_name, false);
                    };
                    if ($tipo == 'PreImpresso') {
                        $html = '<html>';
                        $html .=   '<head>';
                        $html .=       '<style>html {margin:0mm}</style>';
                        $html .=       '<style>body {margin:0mm}</style>';
                        $html .=   '</head>';
                        $html .=   '<body>';
                        $html .= '<div style="margin-top:1%">&nbsp;</div>';




                        for ($i = 0; $i < count($carne); $i++) {
                            
                                if($carne[$i]->parcela == 1){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border:none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 2){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 3){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 4){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:150px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:150px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 5){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px; margin-top:3.5%">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:3%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:3%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border:none; width:100%; height:240px;margin-top:3.5%">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:15%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 6){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:8%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border:none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:15%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:12%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:20% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:10% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }

                                if($carne[$i]->parcela == 7){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:10%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; margin-top:1%; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:8%; margin-top:0.3%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; margin-top:0.3%; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; margin-top:0.3%; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border:none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:15%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%; margin-top:1%" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:12%; margin-top:0.3%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:20%; margin-top:0.3% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:10% text-align:center; margin-top:0.3%" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 8){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:150px; margin-top:2%">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:150px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 9){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px; margin-top:3.5%">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:-15%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border:none; width:100%; height:240px; margin-top:3.5%">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 10){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 11){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:240px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                                
                                if($carne[$i]->parcela == 12){
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:50%;">';
        
        
                                    // Lado Esquerdo do carnê
                                    $html .=    '<fieldset id="esquerdo" style="border: none; width:100%;  height:150px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                  '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:1px none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; margin-left:25%; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; margin-left:10%; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
        
                                    $html .=         '</table>';
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '<td style="width:50%;">';
        
                                    // Lado direito do carnê
                                    $html .=    '<fieldset id="direito" style="border: none; width:100%; height:150px;">';
        
                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:30%;">'
                                        .                   '&nbsp;'
                                        .               '</td>';
        
                                    $html .=              '<td style="width:70%; font-size:12px;">'
                                        .                    ' <input type="text" id="cliente_id" style="border:none; margin-left:5%; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                                        .                    ' <input type="text" id="contrato" style="border:none; margin-left:5%; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        
                                        .                    ' <input type="text" id="cliente_nome" style="border:none; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    $html .=           '<tr>';
        
                                    $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                                        .                    ' <input type="text" id="vcto" style="border:none; width:65px; margin-left:5%" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                                        .                    ' <input type="text" id="parcela" style="border:none; width:30px; margin-left:28% text-align:center" value="' . $carne[$i]->parcela . '">'
                                        .                    ' <input type="text" id="valor" style="border:none; width:85px; margin-left:15% text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                                        .               '</td>';
        
                                    $html .=            '</tr>';
        
                                    
                                    $html .=         '</table>';
        
        
        
                                    $html .=     '</fieldset>';
        
                                    $html .=              '</td>';
                                    $html .=              '</tr>';
                                    $html .=              '</table>';
                                }
                               
                        }



                        $html .=   '</body>';
                        $html .= '</html>';

                    //      echo $html;
                        $this->pdf->carneLSouza($html, $file_name, false);
                    };
                }
                if ($_SESSION['franquia'] == 'DAMIAO') {
                    $html = '<html>';
                    $html .=   '<head>';
                    $html .=       '<title>Imprmindo Carne de Prestacao</title>';
                    $html .=   '</head>';
                    $html .=   '<body>';


                    for ($i = 0; $i < count($carne); $i++) {

                        $html .=        '<table width="85%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:50%;">';


                        // Lado Esquerdo do carnê
                        $html .=    '<fieldset id="esquerdo" style="border: 1px solid; width:100%;  height:235px;">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                  '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:-1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:10px; ">'
                            .                    ' <strong style="font-size:100%; margin-top:-1%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:50px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:80px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span  for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:54px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:25px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:54px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:90px; height:15px; margin-left:13%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';


                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '<td style="width:50%;">';

                        // Lado direito do carnê
                        $html .=    '<fieldset id="direito" style="border: 1px solid; width:100%; height:235px; margin-left:9%">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                   '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:-1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:10px;">'
                            .                    ' <strong style="font-size:100%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:50px; text-align:center; margin-left:-3%" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:80px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:54px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:25px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:54px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:10px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:90px; height:15px; margin-left:13%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';



                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '</tr>';
                        $html .=              '</table>';
                    }


                    $html .=   '</body>';
                    $html .= '</html>';

                    //  echo $html;
                     $this->pdf->createPDF($html, $file_name, false);
                }

                if ($_SESSION['franquia'] == 'ELETROMOVEIS') {
                    $html = '<html>';
                    $html .=   '<head>';
                    $html .=       '<title>Imprmindo Carne de Prestacao</title>';
                    $html .=   '</head>';
                    $html .=   '<body>';


                    for ($i = 0; $i < count($carne); $i++) {

                        $html .=        '<table width="85%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:50%;">';


                        // Lado Esquerdo do carnê
                        $html .=    '<fieldset id="esquerdo" style="border: 1px solid; width:100%;  height:235px;">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                  '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:-1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:10px; ">'
                            .                    ' <strong style="font-size:100%; margin-top:-1%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:50px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:80px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span  for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:54px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:25px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:54px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:90px; height:15px; margin-left:13%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';


                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '<td style="width:50%;">';

                        // Lado direito do carnê
                        $html .=    '<fieldset id="direito" style="border: 1px solid; width:100%; height:235px; margin-left:9%">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                   '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:-1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:10px;">'
                            .                    ' <strong style="font-size:100%; margin-left:5px; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id" style="margin-left:5px">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:50px; text-align:center; margin-left:5px" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:80px; text-align:center; margin-left:5px" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:10px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:54px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:25px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:54px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:10px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:90px; height:15px; margin-left:13%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:90px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';



                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '</tr>';
                        $html .=              '</table>';
                    }


                    $html .=   '</body>';
                    $html .= '</html>';

                    //  echo $html;
                     $this->pdf->createPDF($html, $file_name, false);
                }
                if ($_SESSION['franquia'] == 'REGIANE') {
                    $html = '<html>';
                    $html .=   '<head>';
                    $html .=       '<title>Imprmindo Carne de Prestacao</title>';
                    $html .=   '</head>';
                    $html .=   '<body>';


                    for ($i = 0; $i < count($carne); $i++) {

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:50%;">';


                        // Lado Esquerdo do carnê
                        $html .=    '<fieldset id="esquerdo" style="border: 1px solid; width:100%;  height:235px;">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                  '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:12px;">'
                            .                    ' <strong style="font-size:100%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                            .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:65px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:100px; height:15px; margin-left:12%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';


                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '<td style="width:50%;">';

                        // Lado direito do carnê
                        $html .=    '<fieldset id="direito" style="border: 1px solid; width:100%; height:235px;">';

                        $html .=        '<table width="100%"> ';
                        $html .=           '<tr>';

                        $html .=              '<td style="width:30%;">'
                            .                   '<img src="' . $pathlogo . '"  style="width:80px; height: 75px; margin-top:1%;"/>'
                            .               '</td>';

                        $html .=              '<td style="width:70%; font-size:12px;">'
                            .                    ' <strong style="font-size:100%; !important"> ' . $filial->filial_nome_fantasia . '</strong><br/>'
                            .                    ' <span for="cliente_id">Cod. Cliente</span> <span for="cliente_id" style="margin-left:10%">Contrato</span><br>'
                            .                    ' <input type="text" id="cliente_id" style="border:1px solid; width:55px; text-align:center" value="' . $carne[$i]->cliente_id . '"> '
                            .                    ' <input type="text" id="contrato" style="border:1px solid; width:100px; text-align:center" value="' . $carne[$i]->num_fat . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                            .                    ' <span for="cliente_nome">Nome do Cliente</span><br>'
                            .                    ' <input type="text" id="cliente_nome" style="border:1px solid; width:100%;" value="' . $cliente[0]->cliente_nome . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="width:100%; font-size:12px;" colspan="2">'
                            .                    ' <span for="parcela">Vendedor</span>'
                            .                    ' <span for="vcto" style="margin-left: 15%">Vencimento</span>'
                            .                    ' <span for="parcela" style="margin-left: 5%">Parcela</span>'

                            .                    ' <span for="valor" style="margin-left: 10%">Valor</span> <br>'
                            .                    ' <input type="text" id="vendedor" style="border:1px solid; width:80px; text-align:center" value="' . $operador->first_name . '">'
                            .                    ' <input type="text" id="vcto" style="border:1px solid; width:65px;" value="' . formata_data_banco_sem_hora($carne[$i]->dt_vcto) . '">'
                            .                    ' <input type="text" id="parcela" style="border:1px solid; width:30px; text-align:center" value="' . $carne[$i]->parcela . '">'
                            .                    ' <input type="text" id="valor" style="border:1px solid; width:85px; text-align:center" value="' . number_format($carne[$i]->vlr_parcela, 2) . '">'
                            .               '</td>';

                        $html .=            '</tr>';

                        $html .=           '<tr>';

                        $html .=              '<td style="font-size:12px; border: 1px solid; text-align:center; background-color:#DCDCDC">';

                        $html .=              '<strong>Atenção!</strong><br>';
                        $html .=              'Após a data de Vencimento será cobrado uma Juros 0.33 ao dia.';


                        $html .=               '</td>';


                        $html .=              '<td style="font-size:12px;" colspan="2">'
                            .                    ' <span>Desconto</span>'
                            .                    ' <input type="text" id="desconto" style="border:1px solid; width:100px; height:15px; margin-left:12%"><br>'
                            .                    ' <span>Juros</span>'
                            .                    ' <input type="text" id="juros" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                            .                    ' <span>Total</span>'
                            .                    ' <input type="text" id="total" style="border:1px solid; width:100px; height:15px; margin-left:23%"><br>'
                            .               '</td>';


                        $html .=            '</tr>';


                        $html .=         '</table>';



                        $html .=     '</fieldset>';

                        $html .=              '</td>';
                        $html .=              '</tr>';
                        $html .=              '</table>';
                    }


                    $html .=   '</body>';
                    $html .= '</html>';

                    //  echo $html;
                    $this->pdf->createPDF($html, $file_name, false);
                }
            }
        }
    }

    public function imprimir_extrato_pgto_parcela()
    {

        $contrato  = $this->input->get('contrato');
        $cliente_id = $this->input->get('cliente_id');
        $prestacao = $this->input->get('parcela');

        if ($prestacao == 0) {
            $parcelas = $this->core_model->get_all_order('controle_receber_haver', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'num_fat' => $contrato));
        } else {
            $parcelas = $this->core_model->get_all_order('controle_receber_haver', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'num_fat' => $contrato, 'parcela' => $prestacao));
        }

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        $cliente = $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $parcelas[0]->cliente_id));

        $file_name = 'Extrato_pgto_parcela_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Extrato Pgto Parcela</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .=        '<p align="center"> ';
        $html .=   '<strong>' . $filial->filial_razao_social . '</strong><br/>'
            .      '<strong>' . strtoupper($filial->filial_nome_fantasia) . ' </strong><br/>'
            .      'CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            .      'End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>';

        $html .=   '<strong>Extrato de Pagamentos da Parcela:</strong><br><br>';


        $html .=   '<div style="background-color: #D3D3D3; text-align:center">';
        $html .=   '<span style="margin-top:5%"><strong style="font-size: 12px;">Cliente</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $cliente->cliente_nome . '</strong></span><br>';



        $html .=   '<strong style="font-size: 12px;">Contrato:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $parcelas[0]->num_fat . '</strong> &nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Parcela:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $parcelas[0]->parcela . '</strong>&nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Vencimento:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . formata_data_banco_sem_hora($parcelas[0]->dt_vcto) . '</strong>&nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Vlr Parcela:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . number_format($parcelas[0]->vlr_parcela, 2) . '</strong>&nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Vlr Quitado:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . number_format($parcelas[0]->vlr_quitado, 2) . '</strong>';
        $html .=   '<br>';
        $html .=   '<br>';

        $html .=   '</div>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        // cabeçalho da vendas
        $html .=    '<tr>';
        $html .=       '<td width="20%" style=" border-bottom:1px solid; font-size:12px">Dt. Pagamento</td>';
        $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:12px">Atraso</td>';
        $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:12px">Juros Receb.</td>';
        $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:12px">Total Recebido</td>';
        $html .=       '<td width="30%" style=" border-bottom:1px solid; font-size:12px">Recebido por:</td>';
        $html .=    '</tr>';


        foreach ($parcelas as $row) {

            $operador_quit = $this->core_model->get_by_id('users', array('users.id' => $row->operador_id_quit));

            // dados do relatório
            $html .=    '<tr>';
            $html .=       '<td width="20%" style="font-size:12px">' . formata_data_banco_sem_hora($row->dt_pgto) . '</td>';
            $html .=       '<td width="5%" style="font-size:12px">' . $row->dias_atraso . '</td>';
            $html .=       '<td width="10%" style=" font-size:12px; text-align:right">' . number_format($row->vlr_juros_rec, 2) . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="10%" style=" font-size:12px; text-align:right">' .  number_format($row->vlr_quitado, 2) . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="30%" style=" font-size:12px">' .  $operador_quit->first_name . '&nbsp;' . $operador_quit->last_name . '</td>';
            $html .=    '</tr>';
        }



        $html .=    '</table>';




        $html .=   '</body>';
        $html .=   '</html>';


        $this->pdf->createPDF($html, $file_name, false);
    }

    public function imprimir_extrato_parcelas()
    {

        $contrato  = $this->input->get('contrato');
        $cliente_id = $this->input->get('cliente_id');

        $parcela = $this->core_model->get_all_order('controle_receber', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'cliente_id' => $cliente_id, 'num_fat' => $contrato), 'parcela');

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        $cliente = $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $parcela[0]->cliente_id));
        $carencia_juros = $filial->filial_juros_carencia;


        foreach ($parcela as $parcelas) {
            // calcula dias atraso

            if ($parcelas->situacao == 2) {

                if ($parcelas->vlr_juros_rec > 0) {
                    $atraso = diasDatas($parcelas->dt_vcto, $parcelas->dt_pgto);
                } else {
                    $atraso = 0;
                }

                $juros = 0;
                $status = 'pago';
                $corlinha = 'green';
            } else {

                $status = 'aberto';

                if ($parcelas->dt_vcto > date('Y-m-d')) {
                    $atraso = 0;
                    $juros = 0;
                    $corlinha = '';
                } else {

                    // calculo de juros
                    if ($parcelas->vlr_quitado > 0) {
                        $atraso = diasDatas($parcelas->dt_pgto, date('Y-m-d'));
                    } else {
                        $atraso = diasDatas($parcelas->dt_vcto, date('Y-m-d'));
                    }


                    if ($atraso > $carencia_juros) {
                        $juros  = $filial->filial_juros_rec * $atraso;
                        $corlinha = 'red';
                    } else {
                        $juros = 0;
                        $corlinha = '';
                    }
                }
            }


            $dataparcela[] = array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'controle' => $parcelas->controle,
                'num_fat' => $parcelas->num_fat,
                'cliente_id'   => $parcelas->cliente_id,
                'parcela'  => $parcelas->parcela,
                'dt_vcto' =>  formata_data_banco_sem_hora($parcelas->dt_vcto),
                'vlr_parcela' => number_format($parcelas->vlr_parcela, 2),
                'vlr_quitado' => number_format($parcelas->vlr_quitado, 2),
                'dias_atraso' => $atraso,
                'vlr_juros' => number_format($juros, 2),
                'vlr_pagar' => ($parcelas->vlr_aberto + $juros),
                'status' => $status,
                'corlinha' => $corlinha
            );
        };



        $file_name = 'Extrato_pgto_parcela_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Extrato Pgto Parcela</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .=        '<p align="center"> ';
        $html .=   '<strong>' . $filial->filial_razao_social . '</strong><br/>'
            .      '<strong>' . strtoupper($filial->filial_nome_fantasia) . ' </strong><br/>'
            .      'CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            .      'End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>';

        $html .=   '<strong>Extrato Parcelas do Contrato:</strong><br><br>';


        $html .=   '<div style="background-color: #D3D3D3; text-align:center">';
        $html .=   '<span style="margin-top:5%"><strong style="font-size: 12px;">Cliente</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $cliente->cliente_nome . '</strong></span><br>';



        $html .=   '<strong style="font-size: 12px;">Contrato:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $parcela[0]->num_fat . '</strong> &nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Qtde Parc.:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . $parcela[0]->qtde_parcelas . '</strong>&nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Dt. Venda:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . formata_data_banco_sem_hora($parcela[0]->dt_mov) . '</strong>&nbsp;&nbsp;'
            .   '<strong style="font-size: 12px;">Vlr Fatura:</strong>&nbsp;<strong style="font-size: 12px; color: blue">' . number_format($parcela[0]->vlr_fat, 2) . '</strong>&nbsp;&nbsp;';

        $html .=   '<br>';
        $html .=   '<br>';

        $html .=   '</div>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        // cabeçalho da vendas
        $html .=    '<tr>';
        $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:12px">Parcela</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Vcto.</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Vlr<br>Parcela</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Vlr<br>Recebido</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Dias<br>Atraso</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Vlr<br>Juros</td>';
        $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:12px">Vlr<br>Pagar</td>';
        $html .=    '</tr>';




        for ($i = 0; $i < count($dataparcela); $i++) {

            // dados do relatório
            $html .=    '<tr>';
            $html .=       '<td width="5%" style="font-size:12px">' . $dataparcela[$i]['parcela'] . '</td>';
            $html .=       '<td width="15%" style="font-size:12px">' . $dataparcela[$i]['dt_vcto'] . '</td>';
            $html .=       '<td width="15%" style=" font-size:12px; text-align:right">' . number_format($dataparcela[$i]['vlr_parcela'], 2) . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="15%" style=" font-size:12px; text-align:right">' . number_format($dataparcela[$i]['vlr_quitado'], 2) . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="15%" style=" font-size:12px; text-align:right">' . $dataparcela[$i]['dias_atraso'] . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="10%" style=" font-size:12px; text-align:right">' .  number_format($dataparcela[$i]['vlr_juros'], 2) . '&nbsp;&nbsp;</td>';
            $html .=       '<td width="10%" style=" font-size:12px; text-align:right">' .  number_format($dataparcela[$i]['vlr_pagar'], 2) . '&nbsp;&nbsp;</td>';
            $html .=    '</tr>';
        }



        $html .=    '</table>';

        $html .=   '</body>';
        $html .=   '</html>';


        $this->pdf->createPDF($html, $file_name, false);
    }

    public function dashboard_receber(){

         $resumo = $this->Receber_model->resumo_geral_receber(array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
         $vencidas = $this->Receber_model->resumo_geral_receber_vencidas(array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'dt_vcto <'=>date('Y-m-d')));

         if($vencidas != '' && $resumo != ''){

            $inadimplencia = round( ($vencidas->vlr_vencidas / $resumo->vlr_aberto)  * 100 );

            $a = array (
                'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
                'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
                'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
                'vlr_vencidas' => number_format($vencidas->vlr_vencidas,2,",","."),
                'inadimplencia' => $inadimplencia . ' %'
            );

            return $a;


         } else {

          
         
            if($resumo){
               
   
               $a = array (
                   'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
                   'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
                   'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
                   'vlr_vencidas' => number_format(0,2,",","."),
                   'inadimplencia' => 0 . ' %'
               );
   
            } else {
               $a = array (
                   'vlr_parcela' => 0,
                   'vlr_aberto'  => 0,
                   'vlr_quitado' => 0,
                   'vlr_vencidas' =>0,
                   'inadimplencia' => '0%'
               );
   
           
            }
   
             return $a;
   


         }
         
      
          

    }
    
    public function dashboard_cliente_dados($cliente_id = NULL){

         $resumo = $this->Receber_model->resumo_geral_receber(array('franquia'=>$_SESSION['franquia'], 
                                                                    'filial_id'=>$_SESSION['idFilial'],
                                                                    'cliente_id'=>$cliente_id));
                                                                    
         $vencidas = $this->Receber_model->resumo_geral_receber_vencidas(array('franquia'=>$_SESSION['franquia'], 
                                                                               'filial_id'=>$_SESSION['idFilial'],
                                                                               'cliente_id'=>$cliente_id, 
                                        'situacao' => 1,                                      
                                                                               'dt_vcto <'=>date('Y-m-d')));

         if($vencidas != '' && $resumo != ''){

            if($vencidas->vlr_vencidas > 0 && $resumo->vlr_aberto > 0){
   
               $inadimplencia = round( ($vencidas->vlr_vencidas / $resumo->vlr_aberto)  * 100 );
    
            } else {
                $inadimplencia = '0';
            }
            
            $a = array (
                'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
                'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
                'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
                'vlr_vencidas' => number_format($vencidas->vlr_vencidas,2,",","."),
                'inadimplencia' => $inadimplencia . ' %'
            );

            return $a;


         } else {

          
         
            if($resumo){
               
   
               $a = array (
                   'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
                   'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
                   'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
                   'vlr_vencidas' => number_format(0,2,",","."),
                   'inadimplencia' => 0 . ' %'
               );
   
            } else {
               $a = array (
                   'vlr_parcela' => 0,
                   'vlr_aberto'  => 0,
                   'vlr_quitado' => 0,
                   'vlr_vencidas' =>0,
                   'inadimplencia' => '0%'
               );
   
           
            }
   
             return $a;
   


         }
         
      
          

    }

    public function dashboardcliente()
    {

        if ($this->ion_auth->logged_in()) {

            $cliente_id = $this->input->get('cliente_id');

            $data = array(
                'titulo' => 'Controle Financeiro',
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'

                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/demo/datatables-demo.js',
                    'vendor/sweetalert2/sweetalert2.js',
                    'js/controle_receber.js',
                    'js/clientes.js',
                    'js/cpr.js',
                    'js/dashboard-receber-cliente.js',
                    'js/lctopgtocliente.js',
                ),
                
                'filiais' => $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id'=> $_SESSION['idFilial'])),
                'usuario_permissoes' => $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 
                                                                                               'id' => $this->session->userdata('user_id'), 
                                                                                               'filial' => $_SESSION['idFilial'])),
                'cliente' => $this->core_model->get_by_id('clientes', array('franquia'   => $_SESSION['franquia'], 
                                                                            'filial_id'  => $_SESSION['idFilial'], 
                                                                            'cliente_id' => $cliente_id)),
                
                'custos_pai'  => $this->core_model->get_all_order('centro_custo', array('franquia' => $_SESSION['franquia']), 
                                                                                        'codigo'),
            

            );

            $data['totais'] = $this->dashboard_cliente_dados($cliente_id); 
            $data['cta_vencidas'] = $this->resumo_devedor_periodo_cliente(1,$cliente_id);
            $data['contratos'] = $this->Receber_model->resumo_receber_num_fat(array('controle_receber.franquia' => $_SESSION['franquia'], 
                                                                                    'controle_receber.cliente_id' => $cliente_id));



            $this->load->view('layout/header', $data);
            $this->load->view('financeiro/receber/dashboardcliente');
            $this->load->view('layout/footer');

            
        } else {
            redirect('login');
        }
    }

    public function cliente_devedor_all(){

        $array = $this->Receber_model->cliente_devedor(array('controle_receber.franquia'=>$_SESSION['franquia'], 'controle_receber.filial_id'=>$_SESSION['idFilial'], 'controle_receber.vlr_aberto >' => 0));
        
        return $array;

    }

    public function resumo_devedor_periodo($tipo = NULL){

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual))) ));
                break;
            
            case 2:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;
            case 3:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto <=' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;

        endswitch;

        if($array){
            

            $a = array (
                'qtde' => $array->qtde,
                'vlr_vencidas' => number_format($array->vlr_vencidas,2,",","."),
            );

         } else {
            $a = array (
                'qtde' => 0,
                'vlr_vencidas' =>0,
            );

        
         }
       
        
        return $a;


    }

    public function resumo_devedor_periodo_cliente($tipo = NULL,$cliente_id = NULL){

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual))) ));
                break;
            
            case 2:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;
            case 3:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto <=' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;

        endswitch;

        if($array){
            

            $a = array (
                'qtde' => $array->qtde,
                'vlr_vencidas' => number_format($array->vlr_vencidas,2,",","."),
            );

         } else {
            $a = array (
                'qtde' => 0,
                'vlr_vencidas' =>0,
            );

        
         }
       
        
        return $a;


    }

    public function resumo_devedor_periodo_ajax($tipo = NULL){

     

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual))) ));
                break;
            
            case 2:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;
            case 3:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 5:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual))) ));
                break;

        endswitch;

        if($array){
            

            $a = array (
                'qtde' => $array->qtde,
                'vlr_vencidas' => number_format($array->vlr_vencidas,2,",","."),
            );

         } else {
            $a = array (
                'qtde' => 0,
                'vlr_vencidas' =>0,
            );

        
         }
       
        
        echo json_encode($a);


    }

    public function resumo_devedor_periodo_ajax_cliente($tipo = NULL, $cliente_id = NULL){

     

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual))) ));
                break;
            
            case 2:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual))) ));
                break;
            case 3:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 4:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                         'controle_receber.dt_vcto <=' => date('Y-m-d') ));
                break;
            case 5:
                $array = $this->Receber_model->resumo_geral_receber_vencidas_periodo(array('controle_receber.franquia'=>$_SESSION['franquia'], 
                         'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                         'controle_receber.vlr_aberto >' => 0,
                         'controle_receber.cliente_id' => $cliente_id,
                         'controle_receber.dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual))) ));
                break;

        endswitch;

        if($array){
            

            $a = array (
                'qtde' => $array->qtde,
                'vlr_vencidas' => number_format($array->vlr_vencidas,2,",","."),
            );

         } else {
            $a = array (
                'qtde' => 0,
                'vlr_vencidas' =>0,
            );

        
         }
       
        
        echo json_encode($a);


    }

    public function contas_devedor_ajax(){
        
        $tipo = $this->input->get('tipo');


        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:

                $where = [ // vencendo hoje
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual)))
                ];

                break;
            
            case 2:

                $where = [ // Vencendo amanha
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual)))
                ];

                break;
            case 3:

                $where = [ // Vencendo a uma semana
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                    'controle_receber.dt_vcto <=' => date('Y-m-d') 
                ];

                break;
            case 4:

                $where = [ // vencendo a um mes
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                    'controle_receber.dt_vcto <=' => date('Y-m-d') 
                ];

                break;
            case 5:

                $where = [ // Vencidas a mais de um
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'], 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual)))
                ];

                break;

        endswitch;

        $array = $this->Receber_model->cliente_devedor_ctaReceber($where);

        $data = []; 

        foreach($array as $ln){

           $data[] = [
              'nome'     => $ln->cliente_nome,
              'valor'     => number_format($ln->vlr_aberto,2,",","."),
              'acoes'    => 
                 "<a title='Outros Opções' href='receber/acoes?cliente_id=".$ln->cliente_id. "'  class='btn btn-sm btn-dark'><i class='fas fa-keyboard'></i>&nbsp;</a>"
           ];
        }

        $retorno = [
            'data' => $data
        ];


        echo  json_encode($retorno);    


    }
  
    public function contas_devedor_ajax_cliente(){

        $tipo = $this->input->get('tipo');
        $cliente_id = $this->input->get('cliente_id');

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1:
                $array = $this->Receber_model->cliente_devedor(array(
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'],
                    'controle_receber.cliente_id'=>$cliente_id, 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+2 days",strtotime($dataAtual)))
                ));

                break;
            
            case 2:
                $array = $this->Receber_model->cliente_devedor(array(
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'],
                    'controle_receber.cliente_id'=>$cliente_id, 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto =' => date('Y-m-d', strtotime("+1 days",strtotime($dataAtual)))
                ));
                break;
            case 3:

                $array = $this->Receber_model->cliente_devedor(array(
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'],
                    'controle_receber.cliente_id'=>$cliente_id, 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-8 days",strtotime($dataAtual))),
                    'controle_receber.dt_vcto <=' => date('Y-m-d') 
                ));
                break;
            case 4:
                $array = $this->Receber_model->cliente_devedor(array(
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'],
                    'controle_receber.cliente_id'=>$cliente_id, 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto >=' => date('Y-m-d', strtotime("-30 days",strtotime($dataAtual))),
                    'controle_receber.dt_vcto <=' => date('Y-m-d') 
                ));
                break;
            case 5:
                $array = $this->Receber_model->cliente_devedor(array(
                    'controle_receber.franquia'=>$_SESSION['franquia'], 
                    'controle_receber.filial_id'=>$_SESSION['idFilial'],
                    'controle_receber.cliente_id'=>$cliente_id, 
                    'controle_receber.vlr_aberto >' => 0,
                    'controle_receber.dt_vcto >' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual)))
                ));
                break;

        endswitch;
        
        $data = []; 

        foreach($array as $ln){
           $data[] = [
              'nome'     => $ln->cliente_nome,
              'valor'     => number_format($ln->vlr_aberto,2,",","."),
              'acoes'    => 
                 "<a title='Outros Opções' href='receber/acoes?cliente_id=".$ln->cliente_id. "'  class='btn btn-sm btn-dark'><i class='fas fa-keyboard'></i>&nbsp;</a>"
           ];
        }

        $retorno = [
            'data' => $data
        ];


        echo  json_encode($retorno);    


    }

    public function busca_parcelas_cliente()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        };

          
            $cliente_id = $this->input->get('cliente_id');
            $vtipo       = $this->input->get('tipo');
            $dataAtual = date('Y-m-d'); 

            if($vtipo == 1){ // Abertas
                $parcelas = $this->core_model->get_all_order('controle_receber', array(
                    'franquia'    => $_SESSION['franquia'], 
                    'filial_id'   => $_SESSION['idFilial'], 
                    'cliente_id'  => $cliente_id,
                    'round(vlr_aberto,2) >'=> 0,
                    'situacao ' => 1
                ));
            }
            if($vtipo == 2){ //vencidas
                $parcelas = $this->core_model->get_all_order('controle_receber', array(
                    'franquia'   => $_SESSION['franquia'], 
                    'filial_id'  => $_SESSION['idFilial'], 
                    'cliente_id' => $cliente_id,
                    'round(vlr_aberto,2) >'=> 0, 
                    'dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual)))

                ));
            }
            if($vtipo == 3){ // Quitadas
                $parcelas = $this->core_model->get_all_order('controle_receber', array(
                    'franquia' => $_SESSION['franquia'], 
                    'filial_id' => $_SESSION['idFilial'], 
                    'cliente_id' => $cliente_id,
                    'round(vlr_aberto,2) <='=> 0
                ));
            }
           

            $filial = $this->core_model->get_by_id('filial', array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial']
            ));

            $carencia_juros = $filial->filial_juros_carencia;

         if ($parcelas) {

                foreach ($parcelas as $parcela) {

                    // calcula dias de atraso
                    if ($parcela->vlr_aberto > 0) {

                        if ($parcela->dt_vcto > date('Y-m-d')) {
                            $atraso = 0;
                            $juros = 0;
                        } else {

                            // calcular dias de atraso
                            if (str_replace(',', '', $parcela->vlr_quitado) > 0) {
                                $atraso = diasDatas($parcela->dt_vcto, date('Y-m-d'));
                            } else {
                                $atraso = diasDatas($parcela->dt_vcto, date('Y-m-d'));
                            }

                            // cálculo de juros se passou da carência
                            if ($atraso > $carencia_juros) {

                                // CORREÇÃO DA TAXA DE JUROS
                                $taxa = str_replace(',', '.', $filial->filial_juros_rec); // exemplo: "0,27" vira "0.27"
                                $taxaDecimal = floatval($taxa) / 100; // converte 0.27% para 0.0027

                                $juros = $parcela->vlr_aberto * $taxaDecimal * $atraso;

                            } else {
                                $juros = 0;
                            }
                        }

                    } else {

                        // já está quitado, apenas computa o atraso (se necessário)
                        if ($parcela->vlr_juros_rec > 0) {
                            $atraso = diasDatas($parcela->dt_vcto, $parcela->dt_pgto);
                        } else {
                            $atraso = 0;
                        }

                        $juros = 0;
                    }

                    // valor final da parcela com juros
                    $vlr_aberto = $parcela->vlr_aberto + $juros;

                    $url = 'printRecibo';

                    $dataparcela[] = array(
                        'num_fat'     => $parcela->num_fat,
                        'parcela'     => $parcela->parcela,
                        'dt_vcto'     => formata_data_banco_sem_hora($parcela->dt_vcto),
                        'vlr_parcela' => number_format($parcela->vlr_parcela, 2, ',', '.'),
                        'vlr_quitado' => number_format($parcela->vlr_quitado, 2, ',', '.'),
                        'vlr_aberto'  => number_format($parcela->vlr_aberto, 2, ',', '.'),
                        'dias_atraso' => $atraso,
                        'vlr_juros'   => number_format(floatval($juros), 2, ',', '.'),
                        'vlr_pagar'   => number_format($vlr_aberto, 2, ',', '.'),
                        'acoes'       => "
                            <button type='button' value='$parcela->controle' title='Baixar Parcela' class='btn-baixar-parcela btn btn-sm btn-success'><i class='fas fa-cloud-download-alt'></i></button>
                            <button type='button' value='$parcela->controle' title='Imprimir Recibo Parcela' class='btn-imprimir-cupom btn btn-sm btn-dark' data-pagina='$url')'><i class='fas fa-print'></i></button>
                            <button type='button' value='$parcela->controle' title='Dados Pagamentos da Parcela' class='btn-desliquida-parcela btn btn-sm btn-warning'><i class='fas fa-undo'></i></button>
                            <button type='button' value='$parcela->controle' title='Alterar Dados da Parcela' class='btn-altera-parcela btn btn-sm btn-primary'><i class='fas fa-edit'></i></button>
                            <button type='button' value='$parcela->controle' title='Remover o parcela' class='btn-remove-parcela btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>
                        "
                    );
                }

                $aRetorno = [
                    'data' => $dataparcela
                ];

            } else {

                $aRetorno = [
                    'data' => []
                ];
            }


           

            echo json_encode($aRetorno);
        
    }

    public function contas_pgto_ajax_cliente(){

        $tipo = $this->input->get('tipo');
        $cliente_id = $this->input->get('cliente_id');
        $contrato   = $this->input->get('contrato');

        $dataAtual = date('Y-m-d'); 
        switch ($tipo):
            case 1: // contrato
                $array = $this->core_model->get_fields('controle_receber',
                    array(
                        'franquia'=>$_SESSION['franquia'], 
                        'filial_id'=>$_SESSION['idFilial'],
                        'cliente_id'=>$cliente_id,
                        'num_fat_filial' =>$contrato, 
                        'round(vlr_aberto,2) >' => 0
                    ),
                    array(
                        'num_fat_filial', 
                        'parcela',
                        'vlr_parcela',
                        'vlr_aberto'
                    ),
                    
                       'parcela'    
                                       
                );

                break;
            
            case 2: // abertas
                $array = $this->core_model->get_fields('controle_receber',
                    array(
                        'franquia'=>$_SESSION['franquia'], 
                        'filial_id'=>$_SESSION['idFilial'],
                        'cliente_id'=>$cliente_id,
                        'round(vlr_aberto,2) >' => 0
                    ),
                    array(
                        'num_fat_filial', 
                        'parcela',
                        'vlr_parcela',
                        'vlr_aberto'
                    ),
                   
                    'num_fat',
                                       
                );

                break;
            case 3:
                $array = $this->core_model->get_fields('controle_receber',
                array(
                    'franquia'=>$_SESSION['franquia'], 
                    'filial_id'=>$_SESSION['idFilial'],
                    'cliente_id'=>$cliente_id,
                    'round(vlr_aberto,2) >' => 0,
                    'dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual)))

                ),
                array(
                    'num_fat_filial', 
                    'parcela',
                    'vlr_parcela',
                    'vlr_aberto'
                ),
                
                
                'dt_mov',
            );

            break;

        endswitch;
        
        $data = []; 
        $vlrAberto =0;

        foreach($array as $ln){
           $data[] = [
              'num_fat_filial'  => $ln->num_fat_filial,
              'parcela'         => $ln->parcela,
              'vlr_parcela'     => number_format($ln->vlr_parcela,2),
              'vlr_aberto'     => number_format($ln->vlr_aberto,2),
           ];
           $vlrAberto += $ln->vlr_aberto;

        }

        $retorno = [
            'data' => $data,
            'totalAberto' => number_format($vlrAberto,2)
        ];

        echo  json_encode($retorno);    


    }

    public function busca_parcelas_controle()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        };

            $controle  = $this->input->post('controle');

            $parcela = $this->core_model->get_by_id('controle_receber', array(
                'controle' => $controle, 
            ));

            $filial   = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
            $carencia_juros = $filial->filial_juros_carencia;

            // calcula dias atraso

                if ($parcela->situacao == 2) {

                    if ($parcela->vlr_juros_rec > 0) {
                        $atraso = diasDatas($parcela->dt_vcto, $parcela->dt_pgto);
                    } else {
                        $atraso = 0;
                    }

                    $juros = 0;
                    $status = 'pago';
                    $corlinha = 'green';
                } else {

                    $status = 'aberto';

                    if ($parcela->dt_vcto > date('Y-m-d')) {
                        $atraso = 0;
                        $juros = 0;
                        $corlinha = '';
                    } else {

                       // calculo de juros
                        if ( str_replace(',','',$parcela->vlr_quitado) > 0) {
                            $atraso = diasDatas($parcela->dt_vcto, date('Y-m-d'));
                        } else {
                            $atraso = diasDatas($parcela->dt_vcto,date('Y-m-d'));
                        }

                        if ($atraso > $carencia_juros) {
                               // CORREÇÃO DA TAXA DE JUROS
                            $taxa = str_replace(',', '.', $filial->filial_juros_rec); // exemplo: "0,27" vira "0.27"
                            $taxaDecimal = floatval($taxa) / 100; // converte 0.27% para 0.0027

                            $juros = $parcela->vlr_aberto * $taxaDecimal * $atraso;


                            $corlinha = 'red';
                        } else {
                            $juros = 0;
                            $corlinha = '';
                        }
                    }
                }

                $vlr_aberto = $parcela->vlr_aberto;
                $vlr_aberto = $vlr_aberto + $juros;


                $dataparcela = array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id' => $_SESSION['idFilial'],
                    'controle' => $parcela->controle,
                    'num_fat' => $parcela->num_fat,
                    'cliente_id'   => $parcela->cliente_id,
                    'parcela'  => $parcela->parcela,
                    'dt_vcto' =>  formata_data_banco_sem_hora($parcela->dt_vcto),
                    'vlr_parcela' => number_format($parcela->vlr_parcela, 2),
                    'vlr_aberto' => number_format($parcela->vlr_aberto, 2),
                    'vlr_quitado' => number_format($parcela->vlr_quitado, 2),
                    'dias_atraso' => $atraso,
                    'vlr_juros' => number_format($juros, 2),
                    'vlr_pagar' => number_format($vlr_aberto, 2),
                    'status' => $status,
                    'corlinha' => $corlinha
                );
            

            echo json_encode($dataparcela);
     
    }

    public function busca_parcelas_baixados_controle()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        };

            $controle  = $this->input->post('controle');



            $pOriginal = $this->core_model->get_by_id('controle_receber', array(
                'controle' => $controle
            ));
            $pRecebidas = $this->core_model->get_all_order('controle_receber_haver', array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial'], 
                'cliente_id' => $pOriginal->cliente_id, 
                'num_fat' => $pOriginal->num_fat, 
                'parcela' => $pOriginal->parcela
            ));


            foreach ($pRecebidas as $parcela) {

                $operador_quit = $this->core_model->get_by_id('users', array('users.id' => $parcela->operador_id_quit));

                $dataparcela[] = array(
                    'franquia'    => $_SESSION['franquia'],
                    'filial_id'   => $_SESSION['idFilial'],
                    'controle'    => $parcela->controle,
                    'num_fat'     => $parcela->num_fat,
                    'cliente_id'  => $parcela->cliente_id,
                    'parcela'     => $parcela->parcela,
                    'dias_atraso' => $parcela->dias_atraso,
                    'dt_vcto'     => formata_data_banco_sem_hora($parcela->dt_vcto),
                    'dt_pgto'     => formata_data_banco_sem_hora($parcela->dt_pgto),
                    'vlr_parcela' => number_format($parcela->vlr_parcela, 2),
                    'juros_rec'   => number_format($parcela->vlr_juros_rec, 2),
                    'vlr_quitado' => number_format($parcela->vlr_quitado, 2),
                    'operador'    => $operador_quit->first_name . ' ' . $operador_quit->last_name
                );
            }

            echo json_encode($dataparcela);
       
    }


    public function printRecibo($controle = NULL){

        if(!$controle || !$this->core_model->get_by_id('caixa',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'controle'=>$controle))){
            $this->session->set_flashdata('error','Recebimento Não Encontrado!');
            redirect('Caixa');
        } else {
        
            
            $movCCx = $this->core_model->get_by_id('caixa',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'controle'=>$controle));

            $filial = $this->core_model->get_by_id('filial',
               array(
                'franquia'=>$_SESSION['franquia'],
                'filial_id'=>$_SESSION['idFilial'])
            );
            
            $cliente = $this->core_model->get_by_id('clientes',
               array(
                'franquia'=>$_SESSION['franquia'],
                'cliente_id'=>$movCCx->cliente_id)
            ); 
            $duplicatas = $this->core_model->get_all_order('controle_receber_haver',
               array(
                'franquia'=>$_SESSION['franquia'],
                'filial_id'=>$_SESSION['idFilial'],
                'controle_ccx'=>$controle, 'dt_vcto')
            );

            $usuario_logado = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));

            $data = array(
                'filial'   => $filial,
                'cliente'  => $cliente,
                'duplicatas'  => $duplicatas,
                'movCCx'       => $movCCx,
                'usuario'     => $usuario_logado->first_name . ' '.$usuario_logado->last_name
            );

            $this->load->view('financeiro/receber/printRecibo', $data);

            

        }
    }

    public function printCtaCliente(){
            
            $tipo = $this->input->get('tipo');
            $cliente_id = $this->input->get('cliente_id');
            $contrato   = $this->input->get('contrato');
    
            $dataAtual = date('Y-m-d'); 
            switch ($tipo):
                case 1: // contrato
                    $array = $this->core_model->get_fields('controle_receber',
                        array(
                            'franquia'=>$_SESSION['franquia'], 
                            'filial_id'=>$_SESSION['idFilial'],
                            'cliente_id'=>$cliente_id,
                            'num_fat_filial' =>$contrato, 
                            'vlr_aberto >' => 0
                        ),
                        array(
                            'num_fat_filial', 
                            'dt_mov',
                            'parcela',
                            'vlr_parcela',
                            'vlr_aberto'
                        ),
                        
                           'parcela'    
                                           
                    );
    
                    break;
                
                case 2: // abertas
                    $array = $this->core_model->get_fields('controle_receber',
                        array(
                            'franquia'=>$_SESSION['franquia'], 
                            'filial_id'=>$_SESSION['idFilial'],
                            'cliente_id'=>$cliente_id,
                            'vlr_aberto >' => 0
                        ),
                        array(
                            'num_fat_filial', 
                            'dt_mov',
                            'parcela',
                            'vlr_parcela',
                            'vlr_aberto'
                        ),
                       
                        'num_fat',
                                           
                    );
    
                    break;
                case 3:
                    $array = $this->core_model->get_fields('controle_receber',
                    array(
                        'franquia'=>$_SESSION['franquia'], 
                        'filial_id'=>$_SESSION['idFilial'],
                        'cliente_id'=>$cliente_id,
                        'vlr_aberto >' => 0,
                        'dt_vcto <' => date('Y-m-d', strtotime("0 days",strtotime($dataAtual)))
    
                    ),
                    array(
                        'num_fat_filial', 
                        'dt_mov',
                        'parcela',
                        'vlr_parcela',
                        'vlr_aberto'
                    ),
                    
                    
                    'dt_mov',
                );
    
                break;
    
            endswitch;
            
            $data = []; 
            $vlrAberto =0;
    
            foreach($array as $ln){
               $data[] = [
                  'num_fat_filial'  => $ln->num_fat_filial,
                  'emissao'         => formata_data_banco_sem_hora($ln->dt_mov),
                  'vlr_parcela'     => number_format($ln->vlr_parcela,2),
                  'vlr_pago'        => number_format( $ln->vlr_parcela - $ln->vlr_aberto,2 ),
                  'vlr_aberto'     => number_format($ln->vlr_aberto,2),
               ];
               $vlrAberto += $ln->vlr_aberto;
    
            }

            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            $cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$cliente_id)); 
 
            $data = array(
                'data' => $data,
                'totalAberto' => number_format($vlrAberto,2),
                'filial'   => $filial,
                'cliente'  => $cliente,
            );
                
            
            $this->load->view('financeiro/receber/printCtaAbertas', $data);
         
            
    }

    public function lctopgto(){

      

            if ($this->usuario_permissoes->receber_baixar == 0) {
    
                $a[] = array(
                    'status' => '401' // acesso negado
                );
    
                echo json_encode($a);
                exit();
            }

      

            $qtde           =  count($this->input->post('num_fat_filial')); 
            $num_fat_filial = $this->input->post('num_fat_filial');
           
           
            $parcela        = $this->input->post('parcela');
            $vlr_parcela    = $this->input->post('vlr_parcela');
            $vlr_quitado    = $this->input->post('vlr_quitado');
            $vlr_aberto     = $this->input->post('vlr_aberto');

            $tipo_pgto =  $this->input->post('tipo_pgto');
            $complemento_pgto = $this->input->post('complemento_pgto');
            $vlr_pgto = $this->input->post('vlr_pgto');
            $qtde_pgto = count($tipo_pgto);

            $vlr_total = 0;


            // lanca recebimento no caixa
            $parametros = [
                'franquia'  => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'operador_id' => $this->session->userdata('user_id'),
                'custo_id'    => '0',
                'dt_mov'      => date('Y-m-d'),
                'tipo_mov'    => 'Receitas',
                'cliente_id'  => $this->input->post('cliente_id_pgto'),
                'nome'        => $this->input->post('cliente_nome_pgto'),
                'referente'   => 'Receb. Contas ' .  strtoupper($this->input->post('cliente_nome_pgto'))
            ];

            for ($i = 0; $i < $qtde_pgto; $i++) {

                $vlr_total +=  str_replace(',', '', $vlr_pgto[$i]);

                if ($tipo_pgto[$i] == 'Dinheiro') {
                    $parametros['dinheiro'] = str_replace(',', '', $vlr_pgto[$i]);
                    $parametros['dinheiro_compl'] = $complemento_pgto[$i];
                }
                if ($tipo_pgto[$i] == 'Cartao') {
                    $parametros['cartao'] = str_replace(',', '', $vlr_pgto[$i]);
                    $parametros['cartao_compl'] = $complemento_pgto[$i];
                }
                if ($tipo_pgto[$i] == 'Transferencia') {
                    $parametros['transferencia'] = str_replace(',', '', $vlr_pgto[$i]);
                    $parametros['transferencia_compl'] = $complemento_pgto[$i];
                }
                if ($tipo_pgto[$i] == 'Deposito') {
                    $parametros['deposito'] = str_replace(',', '', $vlr_pgto[$i]);
                    $parametros['deposito_compl'] = $complemento_pgto[$i];
                }
                if ($tipo_pgto[$i] == 'Pix') {
                    $parametros['pix'] = str_replace(',', '', $vlr_pgto[$i]);
                    $parametros['pix_compl'] = $complemento_pgto[$i];
                }
            }

            $parametros['valor'] = $vlr_total;

            $parametros = html_escape($parametros);
            $this->core_model->insert('caixa', $parametros);


            // Atualiza o contas a Receber
            for($i=0; $i < $qtde; $i++){

                $paramNum_fat_filial =  $num_fat_filial[$i];
                $paramParcela = $parcela[$i];


                $param_Vlr_aberto  = str_replace(',','', $vlr_aberto[$i]);
                $param_Vlr_parcela = str_replace(',','', $vlr_parcela[$i]);
                $param_vlr_quitado = str_replace(',','', $vlr_quitado[$i]);

                $aWhere = [
                     'franquia' => $_SESSION['franquia'],
                     'filial_id'=> $_SESSION['idFilial'],
                     'num_fat_filial' => $paramNum_fat_filial,
                     'parcela'=> $paramParcela
                ];

                $data = [
                    'vlr_aberto' =>  $param_Vlr_aberto,
                    'dt_pgto'     => date('Y-m-d'),
                    'operador_id_quit' => $this->session->userdata('user_id'),
                ];

                if($param_Vlr_aberto == 0){
                    $data['situacao'] = 2;
                    $vquitado = $param_Vlr_parcela;
                } else {
                    $vquitado = $param_vlr_quitado;
                }

                $data['vlr_quitado'] = $vquitado;
    
                $data = html_escape($data);

                $this->core_model->update('controle_receber', $data, $aWhere);

                
                //lancar conta paga no contas_receber_haver
                $ctaReceber = $this->core_model->get_by_id('controle_receber', array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id'=> $_SESSION['idFilial'],
                    'num_fat_filial' => $paramNum_fat_filial,
                    'parcela'=> $paramParcela
                ));
                
                $data_haver['franquia']  = $ctaReceber->franquia;
                $data_haver['filial_id'] = $ctaReceber->filial_id;
                $data_haver['dt_mov']    = $ctaReceber->dt_mov;
                $data_haver['dt_vcto']   = $ctaReceber->dt_vcto;
                $data_haver['dt_pgto']   = date('Y-m-d');
                $data_haver['cliente_id']= $ctaReceber->cliente_id;
                $data_haver['num_fat']   = $ctaReceber->num_fat;
                $data_haver['vlr_fat']   = $ctaReceber->vlr_fat;
                $data_haver['vlr_parcela'] = $ctaReceber->vlr_parcela;
                $data_haver['vlr_aberto']  = $ctaReceber->vlr_aberto;
                $data_haver['vlr_juros']   = '0';
                $data_haver['vlr_juros_rec'] = '0';
                $data_haver['vlr_quitado']   = $vquitado;
                $data_haver['situacao']      = 2;
                $data_haver['qtde_parcelas'] = $ctaReceber->qtde_parcelas;
                $data_haver['parcela']       = $ctaReceber->parcela;
                $data_haver['dias_atraso']   = $ctaReceber->dias_atraso;
                $data_haver['operador_id_lcto'] = $ctaReceber->operador_id_lcto;
                $data_haver['operador_id_quit'] = $this->session->userdata('user_id');
                $data_haver['operador_id_vinculado'] = $ctaReceber->operador_id_vinculado;
                $data_haver['nome_comprador'] = $ctaReceber->nome_comprador;
                $data_haver['custo_id']       = $ctaReceber->custo_id;
                $data_haver['tipo_parcela']   = $ctaReceber->tipo_parcela;
                $data_haver['plano']          = $ctaReceber->plano;
                $data_haver['controle_ccx']   = $_SESSION['last_id'];

                if (isset($parametros->dinheiro)){
                    $data_haver['dinheiro'] = $parametros['dinheiro'];
                    $data_haver['dinheiro_compl'] = $parametros['dinheiro_compl'];
                }
                if (isset($parametros['cartao'])) {
                    $data_haver['cartao']   = $parametros['cartao'];
                    $data_haver['cartao_compl'] =  $parametros['cartao_compl'];
                }
                if (isset($parametros['transferencia'])) {
                    $data_haver['transferencia'] = $parametros['transferencia'];
                    $data_haver['transferencia_compl'] = $parametros['transferencia_compl'];
                }
                if (isset($parametros['deposito'])) {
                    $data_haver['deposito'] = $parametros['deposito'];
                    $data_haver['deposito_compl'] = $parametros['deposito_compl'];
                }
                if (isset($parametros['pix'])) {
                    $data_haver['pix'] = $parametros['pix'];
                    $data_haver['pix_compl'] = $parametros['pix_compl'];
                }

                $data_ccx = html_escape($data_haver);



                $this->core_model->insert('controle_receber_haver', $data_ccx);

            }

            
            if($this->input->post('tela')){
                if($this->input->post('tela') == 'confirmapdv'){

                    redirect('BalcaoV2/confirmapdv');

                }
            }

            redirect('receber/dashboardcliente?cliente_id='.$this->input->post('cliente_id_pgto'));
    }

  
}