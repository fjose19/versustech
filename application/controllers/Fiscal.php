<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Fiscal extends CI_Controller
{


    private $usuario_permissoes;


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

        $aRetornoSefaz = new \stdClass;

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
           redirect('alertas/permissaoacesso/6/0');
        }
      
        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']));


    }

    public function index()
    {

        if ($this->ion_auth->logged_in()) {

            if($this->usuario_permissoes->fiscal_index != '1'){
                redirect('alertas/permissaoacesso/0/0');
            }
    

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


            $this->load->view('layout/header', $data);
            $this->load->view('fiscal/pg_fiscal');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }

    public function nfe()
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
                    'vendor/sweetalert2/sweetalert2.js',
                    'js/demo/datatables-demo.js',
                    'js/nfe.js'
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


            $data['dados_nfe'] = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('fiscal/nfe/index');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function detalhes($chave = null)
    {

        $data = array(
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'css/cadastros/m-cadastros.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/demo/datatables-demo.js',
                'js/nfe.js'
            ),
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'carta_correcao' => $this->core_model->get_all_order('carta_correcao_nfe', array('franquia' => $_SESSION['franquia'], 'chave' => $chave), 'dt_emissao')
        );

        $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
        $data['idFilial'] = $this->input->post('idFilial');

        if (!is_null($data['idFilial'])) {


            $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

            $_SESSION['idFilial'] = $this->input->post('idFilial');
            $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
        }

        $dadosNFe = $this->core_model->get_by_id('nfe_saida', array('franquia' => $_SESSION['franquia'], 'chave' => $chave));

        if ($dadosNFe != '') {
            $data['dadosNFe'] = $dadosNFe;
        } else {
            $data['dadosNFe'] = $_SESSION['aRetornoSefaz'];
        }


        $idCce = $this->core_model->get_by_ultimoregistro('6', 'carta_correcao_nfe', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        if ($idCce)
            $data['idCce'] = $idCce->sequencial + 1;
        else
            $data['idCce'] = 1;


        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('fiscal/nfe/detalhes');
        $this->load->view('layout/cadastros/footer');
    }

    public function add()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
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
                   
                    'js/clientes.js',
                    'js/endereco.js',
                    'js/busca-cidade.js',
                    'js/nfe.js'
                ),
                'clientes' => $this->core_model->get_all_order('clientes', array('franquia' => $_SESSION['franquia']), 'cliente_nome'),
                'msg' => $this->core_model->get_all('nfe_saida_msg', array('franquia' => $_SESSION['franquia']))
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia']));

          

            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }

            /*

            $idNFe = $this->core_model->get_by_ultimoregistro('4', 'nfe_saida', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
            $id = 0;
            if ($idNFe)
                $id = $idNFe->nfe_id + 1;
            else
                $id = 1;


            $data['idNFe'] = $id;

            */
            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('fiscal/nfe/add');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function indexinutilizanfe()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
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
                    'js/nfe.js'
                ),
                'dadosInutiliza' => $this->core_model->get_all_order('inutilizacao_nfe', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']))

            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia']));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('fiscal/nfe/inutilizanfe');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }


    public function transmite_inutilizacao_nfe()
    {

        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $aDadosInutiliza = array(
            "inicial" => $this->input->post('inutiliza-inicial'),
            "final" => $this->input->post('inutiliza-final'),
            "justificativa" => $this->input->post('inutiliza-motivo'),
        );



        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/inutiliza';
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($aDadosInutiliza));

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        $resultado = json_decode($result);

        
        // Gravar retorno da Api Versustechapifiscal ( flavio jose)
        if ($resultado->std->cStat == 102) {

            $data['franquia']    = $_SESSION['franquia'];
            $data['filial_id']   = $_SESSION['idFilial'];
            $data['inicial']     = $this->input->post('inutiliza-inicial');
            $data['final']       = $this->input->post('inutiliza-final');
            $data['justificativa'] = $this->input->post('inutiliza-motivo');
            $data['operador_id'] = $this->session->userdata('user_id');
            $data['dt_emissao']  = date('Y-m-d');
            $data['protocolo']   = $resultado->std->nProt;

            $data = html_escape($data);

            $this->core_model->insert('inutilizacao_nfe', $data);
        
        }

        redirect('fiscal/indexinutilizanfe');
    }

    public function transmite_nfe()
    {


        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $aDadosNFe = array(
            'nfe_tipo' => $this->input->post('nfe_tipo'),
            'nfe_finalidade' => $this->input->post('nfe_finalidade'),
            'nfe_tipo_operacao' => $this->input->post('nfe_tipo_operacao'),
            'refNFe' => $this->input->post('refNFe'),
            'nfe_dados_fiscais' => $this->input->post('nfe_dados_fiscais'),
            'idNFe' => $this->input->post('nfe_resumo_num_nfe'),
            'nfe_natureza_operacao' => tirarAcentos($this->input->post('nfe_natureza_operacao'))
        );

        
        $aDestinatario = array(
            'cpf_cnpj'  => $this->input->post('cliente_cpf_cnpj'),
            'rg_ie'     => $this->input->post('cliente_rg_ie'),
            'name'      =>  strtoupper(tirarAcentos($this->input->post('cliente_nome'))),
            'address'   => [
                'xaddress' => strtoupper(tirarAcentos($this->input->post('cliente_endereco'))),
                'zip_code' => $this->input->post('cliente_cep'),
                'state'    => $this->input->post('cliente_uf'),
                'ibge'     => $this->input->post('cliente_cmunicipio'),
                'city'     => tirarAcentos($this->input->post('cliente_xmunicipio')),
                'district' => tirarAcentos($this->input->post('cliente_bairro')),
                'country'  => 'BR'
            ]
        );

        $aTransportadora = array(
            'type_shipping'          => $this->input->post('nfe_tipo_frete'),
            'cnpj_shipping_company'  => $this->input->post('nfe_transp_cnpj'),
            'ie_shipping_company'    => $this->input->post('nfe_trans_ie'),
            'carrier_name'           => $this->input->post('nfe_transp_nome'),
            'shipping_licence_plate' => $this->input->post('nfe_transp_placa_veiculo'),
            'shipping_antt'          => $this->input->post('nfe_transp_antt'),
            'shipping_uf_car'        => $this->input->post('nfe_transp_uf_veiculo'),
            'carrier_address'    => [
                'carrier_uf'     => $this->input->post('nfe_transp_uf'),
                'carrier_city'   => $this->input->post('nfe_transp_cidade'),
                'carrier_street' => $this->input->post('nfe_transp_endereco'),
            ],
            'volume_quantity' => $this->input->post('nfe_qtde_volumes'),
            'type_species'    => $this->input->post('nfe_especie'),
            'net_weight'      => $this->input->post('nfe_peso_liquido'),
            'gross_weight'    => $this->input->post('nfe_peso_bruto'),
        );

        $moeda = $this->input->post('moeda');
        $moeda_vlr = $this->input->post('moeda_vlr');

        $qtde_pgto = count($moeda);

        for ($i = 0; $i < $qtde_pgto; $i++) {
            $aMoeda[] = array(
                'moeda' => $moeda[$i],
                'vlr' => $moeda_vlr[$i]
            );
        }

        $aPgto = array(
            'total_products' => $this->input->post('nfe_resumo_vlr_produtos'),
            'total discount' => $this->input->post('nfe_resumo_desc_nfe'),
            'total_nfe'      => $this->input->post('nfe_resumo_vlr_nfe'),
            'type_payents'   => $this->input->post('nfe_meio_pgto'),
            'payment'        => $aMoeda
        );


        
        $aProdNFe = []; 
        
        // Decodificar o JSON vindo de $_POST
        $aProdutos = json_decode($_POST['aProdutos'], true);
        
        
        // preparando objeto procedimentos para gravar
        foreach($aProdutos as $aProduto){

                 $aProdNFe[] = array(
                    'prod_id'             => $aProduto['prod_id'],
                    'prod_descr'          => tirarAcentos($aProduto['prod_descr']),
                    'prod_ean'            => $aProduto['prod_ean'],
                    'prod_unidade'        => $aProduto['prod_und'], // Atenção: a chave aqui é 'prod_und'
                    'prod_preco'          => $aProduto['prod_preco'],
                    'prod_qtde'           => $aProduto['prod_qtde'],
                    'prod_total'          => $aProduto['prod_total'],
                    'prod_desconto'       => $aProduto['prod_desc'], // Aqui também: 'prod_desc'
                    'prod_vlr_total'      => $aProduto['prod_total_liquido'],
                    'prod_peso_bruto'     => $aProduto['prod_peso_bruto'],
                    'prod_peso_liquido'   => $aProduto['prod_peso_liquido'],
                    'prod_cfop'           => $aProduto['prod_cfop'],
                    'prod_ncm'            => $aProduto['prod_ncm'],
                    'prod_icms'           => $aProduto['prod_cst_icms'],
                    'prod_ipi'            => $aProduto['prod_cst_ipi'],
                    'prod_pis'            => $aProduto['prod_cst_pis'],
                    'prod_cofins'         => $aProduto['prod_cst_cofins'],
                    'prod_aliq_icms'      => $aProduto['prod_aliq_icms'],
                    'prod_aliq_ipi'       => $aProduto['prod_aliq_ipi'],
                    'prod_aliq_pis'       => $aProduto['prod_aliq_pis'],
                    'prod_aliq_cofins'    => $aProduto['prod_aliq_cofins'],
                    'prod_vlr_icms'       => $aProduto['prod_vlr_icms'],
                    'prod_vlr_ipi'        => $aProduto['prod_vlr_ipi'],
                    'prod_vlr_pis'        => $aProduto['prod_vlr_pis'],
                    'prod_vlr_cofins'     => $aProduto['prod_vlr_cofins'],
                    'prod_bc_icms'        => $aProduto['prod_bc_icms'],
                    'prod_ibptax_municipal' => $aProduto['prod_ibptax_municipal'],
                    'prod_ibptax_estadual'  => $aProduto['prod_ibptax_estadual'],
                    'prod_ibptax_nacional'  => $aProduto['prod_ibptax_nacional'],
                    'prod_info_adicionais'  => $aProduto['prod_info_adicionais'],
                );
            
        }    

        $aNfeSaida = array(
            'dadosNFe' => $aDadosNFe,
            'customer' => $aDestinatario,
            'items'    => $aProdNFe,
            'shipping' => $aTransportadora,
            'payments' => $aPgto,
            'qtde_itens' => count($aProdNFe)
        );


        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/create';
    

        $json_data = json_encode($aNfeSaida);

        // Certifique-se de que é um array simples de strings
        $request_headers = [
            'token: ' . trim($dados_filial->token),
            'franquia: ' . trim($_SESSION['franquia']),
            'cnpj: ' . trim($dados_filial->filial_cnpj),
            'Content-Type: application/json'
        ];

  
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_HEADER, false);

        $result = curl_exec($ch);

     
        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        $resultado = json_decode($result);

        // Gravar retorno da Api Versustechapifiscal ( flavio jose)

        if (isset($resultado->retAutoriza->protocolo)) {
            $protocolo = $resultado->retAutoriza->protocolo;
        } else {
            $protocolo = 0;
        }

        if ($resultado->cstat == 100) {
        
                // cadastra o cliente caso o mesmo não existir
                $cpf_cnpj_cliente = preg_replace('/[^0-9]/', '', $this->input->post('cliente_cpf_cnpj'));

                $cliente = $this->core_model->get_by_id('clientes', array('franquia'=>$_SESSION['franquia'], 'cliente_cpf_cnpj'=>$cpf_cnpj_cliente));
                if($cliente == ''){
    
    
                    $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'clientes', array('franquia' => $_SESSION['franquia']));
    
                    $id = 0;
                    if ($ult_reg) {
                        $id = $ult_reg->cliente_id + 1;
                    } else {
                        $id = 1;
                    }
    
                    $aDadosClientes = array(
                        "franquia"           => $_SESSION['franquia'], 
                        "filial_id"          => $_SESSION['idFilial'],
                        'cliente_id'         => $id,
                        "cliente_cpf_cnpj"   =>  preg_replace('/[^0-9]/', '', $this->input->post('cliente_cpf_cnpj')),
                        "cliente_rg_ie"      =>  strtoupper(tirarAcentos($this->input->post('cliente_rg_ie'))),
                        "cliente_nome"       =>  strtoupper(tirarAcentos($this->input->post('cliente_nome'))),
                        "cliente_apelido"    =>  "",
                        "cliente_ativo"      =>  "1",
                        "cliente_est_civil"  =>  "Outros",
                        "cliente_uf"          => $this->input->post('cliente_uf'),
                        "cliente_cep"         => $this->input->post('cliente_cep'),
                        "cliente_cmunicipio"  => $this->input->post('cliente_cmunicipio'),
                        "cliente_xmunicipio"  => $this->input->post('cliente_xmunicipio'),
                        "cliente_endereco"  => $this->input->post('cliente_endereco'),
                        "cliente_bairro"  => $this->input->post('cliente_bairro'),
                        "cliente_user_id_cad"  => $this->session->userdata('user_id'),
                        "cliente_dt_cadastro"  => date('y/m/d H:i:s'),
                        'cliente_tipo_endereco' => 'RESIDENCIA'
                    );
    
                    if ( strlen( preg_replace('/[^0-9]/', '', $this->input->post('cliente_cpf_cnpj')) ) > 11 )
                    $aDadosClientes["cliente_tipo"] = '2';
                    
                    if ( strlen( preg_replace('/[^0-9]/', '', $this->input->post('cliente_cpf_cnpj')) ) < 12 )
                    $aDadosClientes["cliente_tipo"] = '1';
                    
    
                    $this->core_model->insert('clientes', $aDadosClientes);
    
                    $aDadosEnderecoCliente = array(
                        "franquia"      => $_SESSION['franquia'],
                        "cliente_id"    => $id,
                        "tipo_endereco" => "Residencia",
                        "logradouro"    => strtoupper(tirarAcentos($this->input->post('cliente_endereco'))),
                        "cep"           => $this->input->post('cliente_cep'),
                        "uf"            => $this->input->post('cliente_uf'),
                        "ibge"          => $this->input->post('cliente_cmunicipio'),
                        "cidade"        => $this->input->post('cliente_xmunicipio'),
                        "bairro"        => $this->input->post('cliente_bairro'),
                        "complemento"   => "-",
                        "referencia"    => "-",
                    );
    
                    $this->core_model->insert('clientes_enderecos', $aDadosEnderecoCliente);
    
                
                }

                $cliente = $this->core_model->get_by_id('clientes', array('franquia'=>$_SESSION['franquia'], 'cliente_cpf_cnpj'=>$cpf_cnpj_cliente));

            $data = elements(
                array(
                   
                    'cliente_nome',
                    'cliente_cpf_cnpj',
                    'nfe_finalidade',
                ),
                $this->input->post()
            );

            $data['franquia']    = $_SESSION['franquia'];
            $data['filial_id']   = $_SESSION['idFilial'];
            $data['cliente_id']  = $cliente->cliente_id;
            $data['operador_id'] = $this->session->userdata('user_id');
            $data['dt_emissao']  = date('Y-m-d');
            $data['nfe_valor']   =  str_replace(',', '', $this->input->post('nfe_resumo_vlr_nfe'));
            $data['chave']       =  $resultado->chaveNFe;
            $data['nfe_cstat']   =  $resultado->cstat;
            $data['nfe_id']      =  $resultado->indNFe;
            $data['nfe_tipo']    = $this->input->post('nfe_tipo');
            $data['protocolo']   = $protocolo;

            $data = html_escape($data);

            $this->core_model->insert('nfe_saida', $data);



            $aRetorno = (object)[
                "nfe_finalidade"    => $this->input->post('nfe_finalidade'),
                "nfe_tipo"          => $this->input->post('nfe_tipo'),
                "idNFe"             => $this->input->post('nfe_resumo_num_nfe'),
                "cliente_cpf_cnpj"  => $this->input->post('cliente_cpf_cnpj'),
                "cliente_nome"      => tirarAcentos($this->input->post('cliente_nome')),
                "nfe_valor"         => $this->input->post('nfe_resumo_vlr_nfe'),
                "chave"             => $resultado->chaveNFe,
                "protocolo"         => $protocolo,
                "dt_emissao"        => formata_data_banco_sem_hora(date('Y-m-d')),
                "nfe_cstat"         => $resultado->cstat,
                "RetornoSefaz"      => $resultado
            ];

            $_SESSION['aRetornoSefaz'] = $aRetorno;

            echo json_encode($_SESSION['aRetornoSefaz']);

        } else {

            $aRetorno = (object)[
                "nfe_finalidade"    => $this->input->post('nfe_finalidade'),
                "nfe_tipo"          => $this->input->post('nfe_tipo'),
                "idNFe"             => $this->input->post('nfe_resumo_num_nfe'),
                "cliente_cpf_cnpj"  => $this->input->post('cliente_cpf_cnpj'),
                "cliente_nome"      => tirarAcentos($this->input->post('cliente_nome')),
                "nfe_valor"         => $this->input->post('nfe_resumo_vlr_nfe'),
                "chave"             => $resultado->chaveNFe,
                "protocolo"         => $protocolo,
                "dt_emissao"        => formata_data_banco_sem_hora(date('Y-m-d')),
                "nfe_cstat"         => $resultado->cstat,
                "RetornoSefaz"      => $resultado,
               // "qtde_itens"        => $qtde_prod
            ];

            $_SESSION['aRetornoSefaz'] = $aRetorno;

            echo json_encode($_SESSION['aRetornoSefaz']);
        }

       

    }

    public function danfenfe($chave = null)
    {

        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $dadosNFe = $this->core_model->get_by_id('nfe_saida', array(
            'chave' => $chave
        ));

        $ano = substr($dadosNFe->dt_emissao, 0, 4);
        $mes = substr($dadosNFe->dt_emissao, 5, 2);

        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/danfe/' . $chave. '/'. $ano.'/'.$mes;
        
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        
        // ler retorno da api
        header("Content-type: application/pdf");
        echo $result;
    }

    public function danfeevento()
    {

        $protocolo = $this->input->get('protocolo');
        $evento    = $this->input->get('evento');


        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/danfeevento/' . $protocolo . '/' . $evento;
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        header("Content-type: application/pdf");
        echo $result;
    }

    public function consultanfe($chave = null)
    {

        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/consultanfe/' . $chave;
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        $resultado = json_decode($result);

        $a = [];

        if ($resultado->cStat == 100) {

            $a[] = array(
                'cstat' => $resultado->protNFe->infProt->cStat,
                'dhRecbto' => formata_data_banco_sem_hora($resultado->protNFe->infProt->dhRecbto),
                'nProt' => $resultado->protNFe->infProt->nProt,
                'xMotivo' => $resultado->protNFe->infProt->xMotivo
            );
        }
        if ($resultado->cStat == 101) {

            $a[] = array(
                'cstat' => $resultado->protNFe->infProt->cStat,
                'dhRecbto' => formata_data_banco_sem_hora($resultado->protNFe->infProt->dhRecbto),
                'nProt' => $resultado->protNFe->infProt->nProt,
                'xMotivo' => $resultado->protNFe->infProt->xMotivo
            );
            $a[] = array(
                'cstat' => $resultado->procEventoNFe->retEvento->infEvento->cStat,
                'dhRecbto' => formata_data_banco_sem_hora($resultado->procEventoNFe->retEvento->infEvento->dhRegEvento),
                'nProt' => $resultado->procEventoNFe->retEvento->infEvento->nProt,
                'xMotivo' => 'Autorizado Cancelamento da NFe. Motivo: ' .  $resultado->procEventoNFe->evento->infEvento->detEvento->xJust
            );
        }


        echo json_encode($a);
    }

    public function cancelanfe()
    {

        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));


        $aDados = array(
            "chave" => $this->input->post('cancela_chave'),
            "nProt" => $this->input->post('cancela_nprot'),
            "xMotivo"    => $this->input->post('cancela_motivo'),
        );

        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/cancelanfe';
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($aDados));

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        $resultado = json_decode($result);

        if ($resultado->tem_erro == false) {

            $data_resultado = array(
                'nfe_cstat' => 135
            );

            $this->core_model->update('nfe_saida', $data_resultado, array('franquia' => $_SESSION['franquia'], 'chave' => $this->input->post('cancela_chave')));
        };

        echo $result;
    }

    public function cartacorrecaonfe()
    {

        $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $aDados = array(
            "chave" => $this->input->post('cce_chave'),
            "cceSequencial" => $this->input->post('cce_sequencial'),
            "cceMotivo"    => $this->input->post('cce_motivo'),
        );

        // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
        $host = 'https://apifiscal.versustech.com.br/nfesaida/cartacorrecao';
        $request_headers = array(
            "token:" . $dados_filial->token,
            "franquia:" . $_SESSION['franquia'],
            'cnpj:' . $dados_filial->filial_cnpj,
            "Content-Type:" . 'application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $host);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($aDados));

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            print "Error: " . curl_error($ch);
            exit();
        }

        curl_close($ch);

        // ler retorno da api
        $resultado = json_decode($result);

        if ($resultado->tem_erro == false) {

            $data_resultado = array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'chave' => $this->input->post('cce_chave'),
                'protocolo' => $resultado->xml,
                'sequencial' => $this->input->post('cce_sequencial'),
                'dt_emissao' => date('Y-m-d'),
                'operador_id' => $this->session->userdata('user_id')
            );

            $this->core_model->insert('carta_correcao_nfe', $data_resultado);
        };

        echo $result;
    }

    public function buscar_cliente_ajax()
    {

        $cliente_id = $this->input->post('cliente_id');

        $dados = $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id));
        $dados_Endereco = $this->core_model->get_all('clientes_enderecos', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $cliente_id));

        $qtde_enderecos = count($dados_Endereco);


        $a = array(
            'cliente' => $dados,
            'endereco' => $dados_Endereco,
            'qtde_endereco' => $qtde_enderecos
        );


        echo json_encode($a);
    }

    public function buscar_prod_add_fiscal()
    {

        $prod_id = $this->input->post('prod_id');

        $produto = $this->core_model->ajax_tabela_precos_fiscal((array('produtos.franquia' => $_SESSION['franquia'], 'produtos.filial_id'=>$_SESSION['idFilial'],'produtos.prod_id' => $prod_id)));

        echo json_encode($produto); 
    }

    public function pesq_nfe(){

         $dados = $this->input->get();

         if($dados['dados'] != '0'){

            $somenteNumeros = preg_replace('/[^0-9]/', '', $dados['dados']);

            if($somenteNumeros != ''){ // pesquisar pela chave ou numero da nota fiscal
   
               if(strlen($somenteNumeros) > 20 ){ // Pesquisar pela Chave
                   
                   $data = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                                          'filial_id' => $_SESSION['idFilial'],
                                                                          'chave' =>$somenteNumeros ));
   
               } else { // Pesquisar pelo numero da nota fiscal
                   $data = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                                          'filial_id' => $_SESSION['idFilial'],
                                                                          'nfe_id' =>$somenteNumeros ));
   
               }
      
            } else {
   
                   $data = $this->core_model->get_all_like('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                                              'filial_id' => $_SESSION['idFilial'],
                                                                              ),
                                                                         'cliente_nome', strtoupper($dados['dados']));
   
            }
   
            foreach($data as $ln){
   
               if($ln->nfe_cstat == 100)
                 $status = 'Autorizada';
   
                 if($ln->nfe_cstat == 135)
                 $status = 'Cancelada';
   
               $saida[] = [
                   $ln->nfe_id,
                   $ln->cliente_nome,
                   date('d/m/Y', strtotime($ln->dt_emissao)),
                   $ln->chave,
                   $status,
                   number_format($ln->nfe_valor,2),
                   '<button title="Outros Ações NFe" class="btn-outros-nfe btn btn-sm btn-dark" value="'.$ln->chave.'"><i class="fas fa-keyboard"></i></button>'
               ];
            }
            $retorno = [
             'data' => $saida
            ];
   
            echo json_encode($retorno);

        } else {

            $data = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                                  'filial_id' => $_SESSION['idFilial'],
                                                                  'dt_emissao >=' => $dados['dt_inicial'],
                                                                  'dt_emissao <=' => $dados['dt_final']
            ));


            $tAutorizado =0;
            $tCancelado  =0;
            $qtdeAutorizado =0;
            $qtdeCancelado = 0;

            foreach($data as $ln){
                
                if($ln->nfe_cstat == 100){
                   $qtdeAutorizado += 1;
                   $tAutorizado += $ln->nfe_valor;
                };

                if($ln->nfe_cstat == 135){
                    $qtdeCancelado += 1;
                    $tCancelado += $ln->nfe_valor;
                };
               
            }

            $retorno = [
                'tAutorizado' => number_format($tAutorizado,2),
                'tCancelado'  => number_format($tCancelado,2),
                'qtdeAutorizado' => $qtdeAutorizado,
                'qtdeCancelado'  => $qtdeCancelado    
            ];

            echo json_encode($retorno);


        }
         

    }

    public function pesq_nfe_tipo(){

            $dados = $this->input->get();
        

            $data = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                                  'filial_id' => $_SESSION['idFilial'],
                                                                  'dt_emissao >=' => $dados['dt_inicial'],
                                                                  'dt_emissao <=' => $dados['dt_final'],
                                                                  'nfe_cstat'     => $dados['tipo']
            ));


            foreach($data as $ln){
   
                if($ln->nfe_cstat == 100)
                  $status = 'Autorizada';
    
                  if($ln->nfe_cstat == 135)
                  $status = 'Cancelada';
    
                $saida[] = [
                    $ln->nfe_id,
                    $ln->cliente_nome,
                    date('d/m/Y', strtotime($ln->dt_emissao)),
                    $ln->chave,
                    $status,
                    number_format($ln->nfe_valor,2),
                    '<button title="Outros Ações NFe" class="btn-outros-nfe btn btn-sm btn-dark" value="'.$ln->chave.'"><i class="fas fa-keyboard"></i></button>'
                ];
             }
             $retorno = [
              'data' => $saida
             ];
    
             echo json_encode($retorno);

        
         

    }

public function downloadNFe($chave = null)
{
    if (!$chave) {
        die("Chave de acesso não informada.");
    }

    $dados_filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

    $dadosNFe = $this->core_model->get_by_id('nfe_saida', array(
            'chave' => $chave
    ));

    $ano = substr($dadosNFe->dt_emissao, 0, 4);
    $mes = substr($dadosNFe->dt_emissao, 5, 2);

    // Endpoint da sua API
    $host = "https://apifiscal.versustech.com.br/nfesaida/downloadnfe/{$chave}/{$ano}/{$mes}";
    
    $request_headers = array(
        "token:" . $dados_filial->token,
        "franquia:" . $_SESSION['franquia'],
        'cnpj:' . $dados_filial->filial_cnpj,
        'Content-Type: application/json',
    );

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $host);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Importante se houver redirecionamento

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        print "Error: " . curl_error($ch);
        exit();
    }
    curl_close($ch);

    // Verifica se a API retornou erro (ex: se o resultado for um JSON de erro em vez do XML)
    if ($httpCode !== 200) {
        echo "Erro ao buscar XML na API: " . $result;
        exit();
    }

    // --- AQUI ESTÁ O SEGREDO ---
    // Configura os Headers do navegador para entender que é um download de arquivo
    header('Content-Description: File Transfer');
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="' . $chave . '.xml"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . strlen($result));

    // Limpa qualquer buffer de saída para não corromper o XML
    ob_clean();
    flush();

    // Entrega o conteúdo do XML para o navegador
    echo $result;
    exit();
}


    public function download_xml(){

        $dados = $this->input->get();

        $data = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'],
                                                              'filial_id' => $_SESSION['idFilial'],
                                                              'dt_emissao >=' => $dados['dt_inicial'],
                                                              'dt_emissao <=' => $dados['dt_final'],
                                                              'nfe_cstat'     => $dados['tipo']
        ));

        $origem  = getcwd();

        switch ($dados['tipo']) {
            case 100:
                $arquivo = '/Autorizadas.zip';
                break;
            case 135:
                $arquivo = '/Canceladas.zip';
                break;
        }

        $destino = $origem.$arquivo;

        $zip = new zipArchive();
        if($zip->open($destino, \zipArchive::CREATE) === true){

            foreach($data as $ln){
 
                $zip->addFile($destino, $ln->chave.'.xml');
            }

            $zip->close();

        }
       

        echo json_encode($origem);

    }




}
