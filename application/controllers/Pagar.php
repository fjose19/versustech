<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Pagar extends CI_Controller
{


    private $usuario_permissoes;

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('Pagar_model');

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

        if($this->usuario_permissoes->pagar_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }

    }

    public function index()
    {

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

            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));


            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pagar/index');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function add()
    {

            //erro de validacao
            $data = array(
                'titulo' => 'Lançando Contas a Pagar',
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
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/mask/app.js',
                    'js/ctapagar/add.js',
                    'js/enter.js',
                )
            );
            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

            $data['custos_pai'] = $this->core_model->get_all_order('centro_custo', array('franquia' => $data['usuario_logado']->franquia), 'codigo');
            $data['fonte_pagadora'] = $this->core_model->get_all('fonte_pagadora', array('franquia' => $data['usuario_logado']->franquia));
            $data['fornecedores'] = $this->core_model->get_fields('fornecedores', 
                              array('franquia' => $_SESSION['franquia']), 
                              array(
                                  'controle',
                                  'fornecedor_cnpj',
                                  'fornecedor_razao'
                                  ),
                               'fornecedor_nome_fantasia');
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pagar/add');
            $this->load->view('layout/cadastros/footer');
    }
    
    
   

    public function grava_Boleto(){


        $qtde = count($this->input->post('numero_conta_pagar'));

        $tipo_conta    = $this->input->post('tipo_conta_pagar');
        $ean           = $this->input->post('ean_pagar');
        $numero_conta  = $this->input->post('numero_conta_pagar');
        $dt_vcto       = $this->input->post('dt_vcto_pagar');
        $valor         = $this->input->post('valor_pagar');


        for($i = 0; $i < $qtde; $i++ ){

            $data = elements(
                array(
                    'chave',
                    'num_nfe',
                    'dt_emissao_nfe',
                    'user_lcto',
                    'fonte_pagadora_id',
                    'fornecedor_controle',
                    'custo_controle',
                ),
                $this->input->post()
            );
    
            $data['dt_cadastro'] = date('Y-m-d');
            $data['situacao'] = 1;
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['valor'] = str_replace(',', '', $valor[$i]);

            $data['tipo_conta'] = $tipo_conta[$i]; 
            $data['ean'] = $ean[$i]; 
            $data['numero_conta'] = $numero_conta[$i]; 
            $data['dt_vcto'] = $dt_vcto[$i]; 

            $data = html_escape($data);
    
            $this->core_model->insert('controle_pagar', $data);

        }


        
        redirect('Pagar');

    }

    public function edit($controle = NULL)
    {

        if (!$controle || !$this->core_model->get_by_id('controle_pagar', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('pagar');
        } else {



            $data = array(
                'titulo' => 'Alterando contas a Pagar',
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

        
            $this->form_validation->set_rules('dt_vcto', '', 'required');
            $this->form_validation->set_rules('fonte_pagadora_id', '', 'required');
            $this->form_validation->set_rules('fornecedor_controle', '', 'required');
            $this->form_validation->set_rules('valor', '', 'required');
            $this->form_validation->set_rules('custo_controle', '', 'required');
            $this->form_validation->set_rules('tipo_conta', '', 'required');
            $this->form_validation->set_rules('numero_conta', '', 'required|max_length[30]');
            $this->form_validation->set_rules('ean', '', 'max_length[60]');
            $this->form_validation->set_rules('observacao', '', 'max_length[400]');



            if ($this->form_validation->run()) {

                $data = elements(
                    array(
                        'dt_vcto',
                        'fonte_pagadora_id',
                        'fornecedor_controle',
                        'valor',
                        'custo_controle',
                        'tipo_conta',
                        'numero_conta',
                        'ean',
                        'observacao'
                    ),
                    $this->input->post()
                );


                $data['situacao'] = 1;
                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];

                $data = html_escape($data);

                $this->core_model->update('controle_pagar', $data, array('controle' => $controle));

                redirect('Pagar');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Lançando Contas a Pagar',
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
                $data['fonte_pagadora'] = $this->core_model->get_all('fonte_pagadora', array('franquia' => $data['usuario_logado']->franquia));
                $data['fornecedores'] = $this->core_model->get_all_order('fornecedores', array('franquia' => $data['usuario_logado']->franquia), 'fornecedor_razao');

                $data['conta'] = $this->core_model->get_by_id('controle_pagar', array('controle' => $controle));

                $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('financeiro/pagar/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function dados_baixar()
    {

        $data = array(
            'titulo' => 'Baixando Contas a Pagar',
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

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/pagar/dados_baixar');
        $this->load->view('layout/cadastros/footer');
    }

    public function baixar($boleto = NULL)
    {

        if ($this->input->post('numero_conta')) {

            $boleto = $this->input->post('numero_conta');
        }


        if (!$boleto || !$this->core_model->get_by_id('controle_pagar', array('numero_conta' => $boleto))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('dados_baixar');
        }
        //erro de validacao
        $data = array(
            'titulo' => 'Baixando Contas a Pagar',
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

        $data['dados_conta'] = $this->core_model->get_by_id('controle_pagar', array('franquia' => $data['usuario_logado']->franquia, 'numero_conta' => $boleto));
        $data['fornecedor'] = $this->core_model->get_by_id('fornecedores', array('franquia' => $data['usuario_logado']->franquia, 'controle' => $data['dados_conta']->fornecedor_controle));
        $data['fonte_pagadora'] = $this->core_model->get_by_id('fonte_pagadora', array('franquia' => $data['usuario_logado']->franquia, 'controle' => $data['dados_conta']->fonte_pagadora_id));
        $data['conta_corrente'] = $this->core_model->get_all('conta_corrente', array('franquia' => $data['usuario_logado']->franquia));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('financeiro/pagar/baixar');
        $this->load->view('layout/cadastros/footer');
    }

    public function quitar_doc()
    {

        if (!$this->core_model->get_by_id('controle_pagar', array('controle' => $this->input->post('controle')))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('pagar');
        }

        $this->form_validation->set_rules('dt_quit', '', 'required');
        $this->form_validation->set_rules('valor', '', 'required');

        if ($this->form_validation->run()) {

            $data = elements(
                array(
                    'dt_quit',
                    'dt_baixa',
                    'user_baixa',
                    'situacao',
                ),
                $this->input->post()
            );

            $data = html_escape($data);

            $this->core_model->update('controle_pagar', $data, array('controle' => $this->input->post('controle')));



            // Lancar no conta corrente caso informado
            $data_cc = elements(
                array(
                   'id_movimento',
                ),
                $this->input->post()
            );

            $data_cc['franquia'] = $_SESSION['franquia'];
            $data_cc['filial_id'] = $_SESSION['idFilial'];
            $data_cc['valor'] = str_replace(',', '', $this->input->post('valor'));
            $data_cc['operador_lcto'] = $this->input->post('user_baixa');
            $data_cc['dt_mov'] = $this->input->post('dt_quit');
            $data_cc['tipo_mov'] = 2; // despesa
            $data_cc['controle_conta'] = $this->input->post('c_corrente'); // despesa
            $data_cc['tipo_origem'] = 'L';
            $data_cc['historico'] = 'Pgto Contas A Pagar ' . $this->input->post('tipo_conta') . ' - ' . $this->input->post('numero_conta');

            $data_cc = html_escape($data_cc);

            $this->core_model->insert('controle_conta', $data_cc);

            redirect('pagar');
        }
    }

    public function rel_pagar()
    {

        if ($this->ion_auth->logged_in()) {


            $data = array(
                'titulo' => 'Relatorio Contas a Pagar',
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

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {

                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }

            $data['fonte_pagadora'] = $this->core_model->get_all('fonte_pagadora', array('franquia' => $data['usuario_logado']->franquia));
            $data['fornecedores'] = $this->core_model->get_all_order('fornecedores', array('franquia' => $data['usuario_logado']->franquia), 'fornecedor_razao');


            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pagar/rel_contas_pagar');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function dados_rel_pagar()
    {


        $data = array(
            'titulo' => 'Relatorio Contas a Pagar',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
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
                'vendor/sweetalert2/sweetalert2.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js',
                'js/ctapagar/rel-pagar.js'
            )
        );
        $data['conta_corrente'] = $this->core_model->get_all('conta_corrente', array('franquia' => $_SESSION['franquia']));
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));
       
        $exibir = $this->input->post('exibir');

        $situacao   = $this->input->post('situacao');
        $pagador    = $this->input->post('pagador');
        $fornecedor = $this->input->post('fornecedor');
        $dtInicial  = $this->input->post('dt_inicial');
        $dtFinal    = $this->input->post('dt_final');
        $periodo    = $this->input->post('periodo');

        $aCondicao = [
            'controle_pagar.franquia' => $_SESSION['franquia'],
            'controle_pagar.filial_id' => $_SESSION['idFilial'],
        ];
 
        if($pagador > '0')
        $aCondicao['controle_pagar.fonte_pagadora_id'] = $pagador;
        
        if($fornecedor > '0')
        $aCondicao['controle_pagar.fornecedor_controle'] = $fornecedor;

        if($situacao == '1')
        $aCondicao['situacao'] = '1';
        
        if($situacao == '2')
        $aCondicao['situacao'] = '2';

        if($dtInicial != '')
        $aCondicao['SUBSTR(controle_pagar.'.$periodo.',1,10) >='] = $dtInicial; 
            
        if($dtFinal != '')
        $aCondicao['SUBSTR(controle_pagar.'.$periodo.',1,10) <='] = $dtFinal; 

        $data['resumo_pagador'] = $this->Pagar_model->resumo_pagar_pagador($aCondicao);
        $data['total'] = $this->Pagar_model->Rel_resumo_pagar($aCondicao);

        $data['dt_inicial'] = $dtInicial;
        $data['dt_final']   = $dtFinal;
        $data['situacao']   = $situacao;
        $data['fornecedor'] = $fornecedor;
        $data['tipo_data']  = $periodo;


    

        if ($exibir == 1) {
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pagar/dados_rel_pagar');
            $this->load->view('layout/cadastros/footer');
        } else {

            
            $totalAberto = 0;
            $totalPago = 0;


            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $file_name = 'Rel_cta_pagar&nbsp;_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Relatorio Contas a Pagar</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="7">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                . '<strong> RELATÓRIO DE CONTAS A PAGAR</strong><br/>'
                . '</td>';

            $html .=            '</tr>';

         
            foreach ($data['resumo_pagador'] as $pagador) {

                $html .=    '<tr>';
                $html .=       '<td colspan="7" width="100%" style=" font-size:12px">Pagador: <strong>' . $pagador->fonte_pagador . '</strong></td>';
                $html .=    '</tr>';

                // cabeçalho da vendas
                $html .=    '<tr>';
                $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Documento</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Tipo Doc.</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Vencimento</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Valor</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Situacao</td>';
                $html .=       '<td width="45%" style=" border-bottom:1px solid; font-size:11px">Fornecedor</td>';
                $html .=       '<td width="30%" style=" border-bottom:1px solid; font-size:11px">Código de Barras</td>';
                $html .=    '</tr>';

                $aCondicao['fonte_pagadora_id'] = $pagador->fonte_pagadora_id;

                $contas = $this->Pagar_model->rel_cta_pagar($aCondicao);
              
                if ($contas) {

                    foreach ($contas as $row) {

                        // dados do relatório
                        $html .=    '<tr>';

                        $html .=       '<td width="10%" style=" font-size:11px; text-align:right">' . $row->numero_conta . '</td>';
                        $html .=       '<td width="2%" style=" font-size:11px; text-align:left">' . $row->tipo_conta . '</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">' . formata_data_banco_sem_hora($row->dt_vcto) . '</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">' . number_format($row->valor, 2) . '</td>';
                        if($row->situacao == 1){
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:left">Aberto</td>';
                            $totalAberto += floatval($row->valor);
                        }
                        
                        if($row->situacao == 2){
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:left">Pago</td>';
                            $totalPago += floatval($row->valor);
                        }
                        
                        $html .=       '<td width="40%" style="font-size:11px">' . $row->fornecedor_razao . '</td>';
                        $html .=       '<td width="30%" style="font-size:11px">' . $row->fornecedor_nome_fantasia . '</td>';
                        $html .=    '</tr>';
                    }


                    $html .=    '<tr>';
                    $html .=       '<td width="10%" style="font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="2%" style=" font-size:11px; text-align:right">&nbsp;</td>';
                    $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="5%" style=" border-top:1px solid; font-size:11px;  text-align:right"><strong>' . number_format($pagador->valor, 2) . '</strong></td>';
                    $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                    $html .=       '<td width="40%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                    $html .=       '<td width="30%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                    $html .=    '</tr>';
                }
            }

            $html .= '<br>';
            $html .= '';

            $html .=  '<table width="51%"> ';
            $html .=    '<tr>';
            $html .=       '<td style=" font-size:11px;" width=50%><strong>Total Geral:</strong></td>';
            $html .=       '<td style=" font-size:11px; color:red; text-align:rigth" width=50%><strong>' . number_format($data['total'][0]->valor, 2) . '<strong></td>';
            $html .=    '</tr>';
            $html .=    '<tr>';
            $html .=       '<td style=" font-size:11px;" width=50%><strong>Total Aberto:</strong></td>';
            $html .=       '<td style=" font-size:11px; color:red; text-align:rigth" width=50%><strong>' . number_format($totalAberto, 2) . '<strong></td>';
            $html .=    '</tr>';
            $html .=    '<tr>';
            $html .=       '<td style=" font-size:11px;" width=50%><strong>Total Pago:</strong></td>';
            $html .=       '<td style=" font-size:11px; color:red; text-align:rigth" width=50%><strong>' . number_format($totalPago, 2) . '<strong></td>';
            $html .=    '</tr>';
            $html .=    '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
        }
    }

    public function del($controle = NULL)
    {
        if (!$controle || !$this->core_model->get_by_id('controle_pagar', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('pagar');
        } else {

            $this->core_model->delete('controle_pagar', array('controle' => $controle));
            redirect('pagar');
        }
    }


    // Ajax

    public function ajax_buscar_conta()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $controle = $this->input->post('controle');

            $query = $this->core_model->get_by_id('controle_pagar', array('controle' => $controle));


            if($query){

                $fornecedor = $this->core_model->get_by_id('fornecedores',array(
                    'franquia'=>$_SESSION['franquia'],
                    'controle'=>$query->fornecedor_controle
                ));

                $fontePagadora = $this->core_model->get_by_id('fonte_pagadora',array(
                    'franquia'=>$_SESSION['franquia'],
                    'controle'=>$query->fonte_pagadora_id
                ));

                $aRetorno = [
                    'controle' => $query->controle,
                    'numero_conta' => $query->numero_conta,
                    'fonte_pagadora' => $fontePagadora->nome_fonte,
                    'fornecedor_razao' => $fornecedor->fornecedor_razao,
                    'tipo_conta' => $query->tipo_conta,
                    'dt_vcto' => formata_data_banco_sem_hora($query->dt_vcto),
                    'valor' => number_format($query->valor,2),
                    'obs' => $query->observacao
                ];

                echo json_encode($aRetorno);
            }

           
        }
    }

    public function ajax_quitar_doc()
    {

        $controle = $this->input->post('controle');

        $this->form_validation->set_rules('dt_quit', '', 'required');
        $this->form_validation->set_rules('valor', '', 'required');

        if ($this->form_validation->run()) {

            $data = elements(
                array(
                    'dt_quit',
                    'situacao',
                ),
                $this->input->post()
            );

            $data['vlr_quit'] = str_replace(',', '', $this->input->post('valor'));
            $data['user_baixa'] = $this->session->userdata('user_id');
            $data['dt_baixa'] = date('y/m/d');
            $data = html_escape($data);

            $this->core_model->update('controle_pagar', $data, array('controle' => $this->input->post('controle')));


            $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            if (!empty($ult_reg)) {
                $id_movimento = $ult_reg->id_movimento + 1;
            } else {
                $id_movimento = 1;
            }


            $data_cc = elements(
                array(
                    'filial_id'
                ),
                $this->input->post()
            );


            // Lancar no conta corrente caso informado
            $data_cc['franquia'] = $_SESSION['franquia'];
            $data_cc['filial_id'] = $_SESSION['idFilial'];
            $data_cc['id_movimento'] = $id_movimento;
            $data_cc['valor'] = str_replace(',', '', $this->input->post('valor'));
            $data_cc['operador_lcto'] = $this->session->userdata('user_id');
            $data_cc['dt_mov'] = $this->input->post('dt_quit');
            $data_cc['tipo_mov'] = 2;
            $data_cc['controle_conta'] = $this->input->post('c_corrente');
            $data_cc['tipo_origem'] = 'L';
            $data_cc['historico'] = 'Pgto Contas A Pagar ' . $this->input->post('tipo_conta') . ' - ' . $this->input->post('numero_conta');

            $data_cc = html_escape($data_cc);

            $this->core_model->insert('controle_conta', $data_cc);

            $saida[] = array(
                'controle' => $controle
            );

            echo json_encode($saida);
        }
    }

    public function ajax_autoquitar_doc()
    {
        $controle = $this->input->post('controle');

        // CORRIGIDO: Agora seguindo estritamente a estrutura do seu get_by_id
        $boleto = $this->core_model->get_by_id('controle_pagar', array(
            'franquia'  => $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial'],
            'controle'  => $controle
        ));

        // Mantido o return para evitar que o PHP tente ler um boleto que não existe
        if (!$boleto) {
            $aRetorno = [
                'temErro' => true, 
                'msg'     => 'Nenhum Registro Encontrado'
            ];
            echo json_encode($aRetorno);
            return; 
        }
        
        $dataUpdate = [
            'situacao'   => 2,
            'vlr_quit'   => $boleto->valor,
            'user_baixa' => $this->session->userdata('user_id'),
            'dt_baixa'   => date('Y-m-d H:i:s'), // Padrão recomendado para o banco (ANO-MES-DIA)
            'dt_quit'    => $boleto->dt_vcto
        ];

        $this->core_model->update('controle_pagar', $dataUpdate, array('controle' => $controle));

        
        $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array(
            'franquia'  => $_SESSION['franquia'], 
            'filial_id' => $_SESSION['idFilial']
        ));

        if (!empty($ult_reg)) {
            $id_movimento = $ult_reg->id_movimento + 1;
        } else {
            $id_movimento = 1;
        }

        $data_cc = [
            'franquia'       => $_SESSION['franquia'],
            'filial_id'      => $_SESSION['idFilial'],
            'id_movimento'   => $id_movimento,
            'valor'          => $boleto->valor,
            'operador_lcto'  => $this->session->userdata('user_id'),
            'dt_mov'         => $boleto->dt_vcto,
            'tipo_mov'       => 2,
            'controle_conta' => 0,
            'tipo_origem'    => 'L',
            'historico'      => 'Pgto Contas A Pagar ' . $boleto->tipo_conta . ' n. ' . $boleto->numero_conta 
        ];

        $this->core_model->insert('controle_conta', $data_cc);

        $saida = [
            'temErro'  => false,
            'controle' => $controle
        ];

        echo json_encode($saida);
    }
}
