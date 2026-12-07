<?php

defined('BASEPATH') or exit('Ação Não Permitida');

class Produtos extends CI_Controller
{

    private $usuario_permissoes;

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');
            redirect('login');
        };

        $this->load->model('Produtos_model');

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']));

    }
    
    public function index()
    {


        if($this->usuario_permissoes->produtos_index != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $data = array(
            'titulo' => 'Produtos Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/menu.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/app.js',
                'vendor/mask/jquery.mask.min.js'
            ),


        );

        $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
        $data['idFilial'] = $this->input->post('idFilial');


        $data['grupos'] = $this->core_model->get_all_order('grupos_produtos', array('franquia' => $data['usuario_logado']->franquia), 'grupo_prod_nome');
        $data['sub_grupos'] = $this->core_model->get_all_order('subgrupo_produtos', array('franquia' => $data['usuario_logado']->franquia), 'subgrupo_descr');
        $data['marcas'] = $this->core_model->get_all_order('marca_produtos', array('franquia' => $data['usuario_logado']->franquia), 'marca_nome');
        $data['classificacoes'] = $this->core_model->get_all_order('classes_produtos', array('franquia' => $data['usuario_logado']->franquia), 'classe_nome');


        $_SESSION['temp_prod_id'] = 12;

        $this->load->view('layout/header', $data);
        $this->load->view('layout/header-menu');
        $this->load->view('produtos/index');
        $this->load->view('layout/footer');
    }

    public function pesq()
    {
        $data = array(
            'titulo' => 'Pesquisa de Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/menu.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/produtos.js'

            ),

        );

        $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
        $data['idFilial'] = $this->input->post('idFilial');

        $this->load->view('layout/header', $data);
        $this->load->view('layout/header-menu');
        $this->load->view('produtos/pesq');
        $this->load->view('layout/cadastros/footer');
    }

    public function detalhes()
    {

        $codprod = $this->input->get('produto');

        $script  = array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/produtos.js',
        );
        $styles = array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/menu.css',
        );

        $data = array(
            'titulo' => 'Pesquisa de Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => $styles,
            'usuario_permissoes' => $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial'])),
            'filiais' => $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia'])),
            'idFilial' => $this->input->post('idFilial')
        );



        if ($codprod) {

            $dados = $this->core_model->get_all('produtos', array('franquia' => $_SESSION['franquia'] , 'filial_id' => $_SESSION['idFilial'], 'prod_id' => $codprod));

            if ($dados) {
                $data['produtos'] = $this->core_model->get_all('produtos', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'prod_id' => $codprod));
                $data['tab_precos_all'] = $this->Produtos_model->tabPrecos(array('produtos_precos.prod_id' => $codprod, 'produtos_precos.filial_id'=>$_SESSION['idFilial'], 'produtos_precos.franquia' => $_SESSION['franquia']));

                
                // gerar URL da imagem do produto
                 $filial = $this->core_model->get_by_id('filial', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial']
                 ));
            
                 $filial_cnpj = preg_replace('/[^0-9]/', '', $filial->filial_cnpj); 
             
                 $pathArq = $_SERVER['DOCUMENT_ROOT'].'/public/arquivos/produtos/'.$filial_cnpj.'/'. $codprod.'.png';
                
                 if (file_exists($pathArq)) {
                    $data['urlImgProd']      = 'https://versustech.com.br/public/arquivos/produtos/' . $filial_cnpj . '/'.$codprod.'.png';
                 } else {
                    $data['urlImgProd']      = 'https://versustech.com.br/public/img/semImagem.png'; 
                 }
                

            }
            
        
        } else {
          // $data['urlImgProd']      = 'https://versustech.com.br/public/img/semImagem.png';  
        };


        $data['grupos_produtos'] = $this->core_model->get_all_order('grupos_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']), 'grupo_prod_nome');
        $data['marcas_produtos'] = $this->core_model->get_fields('marca_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']), array('marca_id', 'marca_nome'));
        $data['classificacao']   = $this->core_model->get_fields('classes_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']), array('classe_id', 'classe_nome'));
        $data['tab_subgrupo']    = $this->core_model->get_fields('subgrupo_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']), array('subgrupo_id', 'subgrupo_descr'));
        

        if ($_SESSION['segmento'] != 'FOOD' || $codprod != ''){
            $data['scripts'] = $script;        
            $this->load->view('layout/header', $data);
            $this->load->view('layout/header-menu');
            $this->load->view('produtos/detalhes');
        } else {


           $script[] = 'js/modaladd.js';
           $data['scripts'] = $script;
           $data['segmento'] = $_SESSION['segmento'];

           $this->load->view('layout/header', $data);
           $this->load->view('layout/header-menu');
           $this->load->view('produtos/add');
        }
        
        $this->load->view('layout/footer');
    }

    public function edit($controle)
    {

        if (!$controle || !$this->core_model->get_by_id('produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Produto Não Localizado');
            redirect('Produtos/pesq');
        } else {

            $this->form_validation->set_rules('prod_descr', '', 'required|max_length[100]');
            $this->form_validation->set_rules('prod_und_varejo', '', 'required|max_length[3]');
            $this->form_validation->set_rules('prod_sessao', '', 'max_length[15]');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'prod_sessao',
                        'prod_grupo_id',
                        'prod_subgrupo_id',
                        'prod_marca_id',
                        'prod_classe_id',
                        'prod_ativo',
                        'prod_tipo_cad',
                        'prod_usa_serial',
                        'vende_sem_estoque'
                    ),
                    $this->input->post()
                );

                $data['prod_referencia'] = strtoupper($this->input->post('prod_referencia'));
                $data['prod_fornecedor'] = strtoupper($this->input->post('prod_fornecedor'));
                $data['franquia'] = $_SESSION['franquia'];
                $data['prod_user_altera'] = $this->session->userdata('user_id');
                $data['prod_und_varejo'] = strtoupper($this->input->post('prod_und_varejo'));
                $data['prod_descr'] = strtoupper($this->input->post('prod_descr'));

                $data = html_escape($data);

                $this->core_model->update('produtos', $data, array('controle' => $controle));

                $codigo = $this->core_model->get_by_id('produtos',array('franquia'=>$_SESSION['franquia'],'controle'=>$controle));

                redirect('Produtos/detalhes/?produto='.$codigo->prod_id);
            } else {

                redirect('Produtos/detalhes');
            }
        }
    }

    public function add()
    {

        
        if($this->usuario_permissoes->produtos_add != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $this->form_validation->set_rules('prod_descr', '', 'required|max_length[100]');
        $this->form_validation->set_rules('prod_und_varejo', '', 'required|max_length[3]');
        $this->form_validation->set_rules('prod_sessao', '', 'max_length[15]');

        if ($this->form_validation->run()) {
            $data = elements(
                array(
                    'prod_sessao',
                    'prod_grupo_id',
                    'prod_subgrupo_id',
                    'prod_marca_id',
                    'prod_classe_id',
                    'prod_ativo',
                    'prod_tipo_cad',
                    'prod_usa_serial',
                    'vende_sem_estoque',
                    'prod_usa_balanca'
                ),
                $this->input->post()
            );

            $data['prod_referencia'] = strtoupper($this->input->post('prod_referencia'));
            $data['prod_fornecedor'] = strtoupper($this->input->post('prod_fornecedor'));
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['prod_dt_cadastro'] = date('Y-m-d');
            $data['prod_user_cad'] = $this->session->userdata('user_id');
            $data['prod_descr'] = strtoupper($this->input->post('prod_descr'));
            $data['prod_und_varejo'] = strtoupper($this->input->post('prod_und_varejo'));

            $prod_cod_barra = $this->input->post('prod_cod_barra');

            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'produtos', array('franquia' => $_SESSION['franquia']));
            $dadosfilial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $codigo = 0;

             


            if ($ult_reg) {

                $data['prod_id'] = $ult_reg->prod_id + 1;
                $codigo = $ult_reg->prod_id + 1;
                $ean = '';

                if (empty($prod_cod_barra) || $prod_cod_barra == '') {

                    if ($dadosfilial->ean_13 == 'S') {
                        $qtde_string = strlen($codigo);

                        switch ($qtde_string):
                            case 12:$ean = '7';break;
                            case 11:$ean = '70';break;
                            case 10:$ean = '700';break;
                            case  9:$ean = '7000';break;
                            case  8:$ean = '70000';break;
                            case  7:$ean = '700000';break;
                            case  6:$ean = '7000000';break;
                            case  5:$ean = '70000000';break;
                            case  4:$ean = '700000000';break;
                            case  3:$ean = '7000000000';break;
                            case  2:$ean = '70000000000';break;
                            case  1:$ean = '700000000000';break;
                        endswitch;

                        $ean = $ean . $codigo;
                    } else {
                        $ean = $codigo;
                    }

                    $data['prod_cod_barra'] = $ean;
                }
            } else {
                $data['prod_id'] = 1;
                $codigo = 1;

                if (empty($prod_cod_barra) || ($prod_cod_barra == '')) {

                    if ($dadosfilial->ean_13 == 'S') {
                        $ean = '7000000000001';
                    } else {
                        $ean = $codigo;
                    }

                    $data['prod_cod_barra'] = $ean;
                }
            }

            if (!empty($prod_cod_barra)) {
                $data['prod_cod_barra'] = $this->input->post('prod_cod_barra');
            }

            $data = html_escape($data);

            $this->core_model->insert('produtos', $data);

            redirect('produtos/detalhes/?produto=' . $codigo);

        } else {
            
               redirect('produtos/detalhes');
            
        }
    }

    public function add_ajax()
    {

       
        $this->form_validation->set_rules('prod_descr', '', 'required|max_length[100]');
        $this->form_validation->set_rules('prod_und_varejo', '', 'required|max_length[3]');
        $this->form_validation->set_rules('prod_sessao', '', 'max_length[15]');

        if ($this->form_validation->run()) {
            $data = elements(
                array(
                    
                    'prod_sessao',
                    'prod_marca_id',
                    'prod_classe_id',
                    'prod_ativo',
                    'prod_tipo_cad',
                    'prod_usa_serial',
                    'prod_cfop',
                    'prod_ncm',
                    'prod_cst_icms',
                    'prod_aliq_icms',
                    'prod_cst_pis',
                    'prod_aliq_pis',
                    'prod_cst_cofins',
                    'prod_aliq_cofins',
                    'prod_cst_ipi',
                    'prod_aliq_ipi',
                    'vende_sem_estoque'
                   
                ),
                $this->input->post()
            );

            $data['prod_fornecedor'] = strtoupper($this->input->post('prod_fornecedor'));
            $data['prod_referencia'] = strtoupper($this->input->post('prod_referencia'));
            $data['prod_usa_balanca'] = 'N';
            $data['prod_grupo_id'] = $this->input->post('prod_grupo_id_add');
            $data['prod_subgrupo_id'] = $this->input->post('prod_subgrupo_id_add');
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['prod_dt_cadastro'] = date('Y-m-d');
            $data['prod_user_cad'] = $this->session->userdata('user_id');
            $data['prod_descr'] = strtoupper($this->input->post('prod_descr'));
            $data['prod_und_varejo'] = strtoupper($this->input->post('prod_und_varejo'));

            $prod_cod_barra = $this->input->post('prod_cod_barra');

            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'produtos', array('franquia' => $_SESSION['franquia']));
            $dadosfilial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $codigo = 0;

            if ($ult_reg) {

                $data['prod_id'] = $ult_reg->prod_id + 1;
                $codigo = $ult_reg->prod_id + 1;
                $ean = '';

                if (empty($prod_cod_barra) || $prod_cod_barra == '') {

                    if ($dadosfilial->ean_13 == 'S') {
                        $qtde_string = strlen($codigo);

                        switch ($qtde_string):
                            case 12:$ean = '7';break;
                            case 11:$ean = '70';break;
                            case 10:$ean = '700';break;
                            case  9:$ean = '7000';break;
                            case  8:$ean = '70000';break;
                            case  7:$ean = '700000';break;
                            case  6:$ean = '7000000';break;
                            case  5:$ean = '70000000';break;
                            case  4:$ean = '700000000';break;
                            case  3:$ean = '7000000000';break;
                            case  2:$ean = '70000000000';break;
                            case  1:$ean = '700000000000';break;
                        endswitch;

                        $ean = $ean . $codigo;
                    } else {
                        $ean = $codigo;
                    }

                    $data['prod_cod_barra'] = $ean;
                }
            } else {
                
                $data['prod_id'] = 1;
                $codigo = 1;

                if (empty($prod_cod_barra) || ($prod_cod_barra == '')) {

                    if ($dadosfilial->ean_13 == 'S') {
                        $ean = '7000000000001';
                    } else {
                        $ean = $codigo;
                    }

                    $data['prod_cod_barra'] = $ean;
                }
            }

            if (!empty($prod_cod_barra)) {
                $data['prod_cod_barra'] = $this->input->post('prod_cod_barra');
            }

            $data = html_escape($data);


            // caso o produto ja exista para este codigo de barras, o sistema deverá atualizar apenas o cadastro
            $existeProduto = $this->core_model->get_by_id('produtos',array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'prod_cod_barra' => $data['prod_cod_barra']
            ));
            
            // caso o produto ja exista para este codigo de barras, o sistema deverá atualizar apenas o cadastro
            
            if($data['prod_fornecedor'] != ''){
                $existeProdutoFornecedor = $this->core_model->get_by_id('produtos',array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id' => $_SESSION['idFilial'],
                    'prod_fornecedor' => $data['prod_fornecedor']
                ));
                
            } else {
                $existeProdutoFornecedor = [];
            }
            
            

            if($existeProduto){
 
                unset($data['prod_id']);
                unset($data['prod_cod_barra']);

                
                $this->core_model->update('produtos', $data, array('controle' => $existeProduto->controle));
          
                $a = [
                    'prod_id' => $existeProduto->prod_id,
                    'prod_cod_barra' => $existeProduto->prod_cod_barra,
                    'msg'     => 'Nao foi possivel cadastrar este produto. Motivo: Ja Cadastrado'
                ];

               echo json_encode($a);


            } 
            
            if($existeProdutoFornecedor){
                
                 $a = [
                    'prod_id' => $existeProdutoFornecedor->prod_id,
                    'msg'     => 'Nao foi possivel cadastrar este produto. Motivo: Ja Cadastrado',
                    'teste'   => 'estou usando esta funcao'
                  ];
                  
                  echo json_encode($a);

                  
            } 
            
            
            
            if(!$existeProduto && !$existeProdutoFornecedor){

                $this->core_model->insert('produtos', $data);

                $a = [
                    'prod_id' => $codigo,
                    'prod_cod_barra' => $data['prod_cod_barra']     
                ];
            
                echo json_encode($a);

            }
                
            
            
        } else {
            $a = [
                'prod_id' => 0,
                'msg'     => 'Nao foi possivel cadastrar este produto. Motivo: Erro na Validacao do cadatro'
            ];
            
            echo json_encode($a);
        }
    }



    public function del($controle = NULL)
    {
        if (!$controle || !$this->core_model->get_by_id('produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Produto não localizado');
            redirect('Produtos');
        } else {


            if($this->usuario_permissoes->produtos_del != '1'){
                redirect('alertas/permissaoacesso/0/0');
            }

            $produto = $this->core_model->get_by_id('produtos', array('controle' => $controle));


            //Verifica se o produto tem Vendas
            $temVenda = $this->core_model->get_by_id('vendas_produtos',
               array(
                'franquia'  => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'prod_ean'   => $produto->prod_cod_barra
               )
            );

            if($temVenda){
               
                redirect('alertas/permissaoacesso/7/12');    

            }
          
            
            

            $this->core_model->delete('produtos', array('controle' => $controle));
            $this->core_model->delete('estoque',  array('franquia' => $_SESSION['franquia'], 'prod_id' => $produto->prod_id));
            $this->core_model->delete('produtos_precos',  array('franquia' => $_SESSION['franquia'], 'prod_id' => $produto->prod_id));

            redirect('Produtos/pesq');
        }
    }

    public function precoadd($prod_id = null)
    {

        if($this->usuario_permissoes->preco_altera != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }


        $franquia = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));

        if (!$prod_id || $this->core_model->get_by_id('produtos_precos', array('prod_id' => $prod_id, 'franquia' => $franquia->franquia, 'filial_id' => $_SESSION['idFilial']))) {
            $this->session->set_flashdata('error', 'Nenhum parametro informado ou Produto ja Existente');
            redirect('Produtos');
        } else {

            $data = array(
                'titulo' => 'Adicionar Preço do Produto na Filial',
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

            $this->form_validation->set_rules('prod_id', '', 'required');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'prod_id',
                        'prod_cod_barra',
                        'qtde_atacado'
                    ),
                    $this->input->post()
                );

                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];

                $data['preco_c']  = str_replace(',', '', $this->input->post('preco_c'));
                $data['preco_vv'] = str_replace(',', '', $this->input->post('preco_vv'));
                $data['preco_vp'] = str_replace(',', '', $this->input->post('preco_vp'));
                $data['preco_va'] = str_replace(',', '', $this->input->post('preco_va'));
                $data['lucro_margem'] = str_replace(',', '', $this->input->post('lucro_margem'));
                $data['lucro_unit'] = str_replace(',', '', $this->input->post('lucro_unit'));

                $data = html_escape($data);

                $this->core_model->insert('produtos_precos', $data);

                redirect('produtos/detalhes/?produto='. $this->input->post('prod_id'));
            } else {

                $data = array(
                    'titulo' => 'Adicionar Preço do Produto na Filial',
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
                        'vendor/mask/jquery.mask.min.js',
                        'js/produtos.js'
                    ),


                );
                $data['filial'] = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $_SESSION['idFilial']));
                $data['tab_produto'] = $this->core_model->get_by_id('produtos', array('prod_id' => $prod_id, 'franquia' => $data['usuario_logado']->franquia));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('produtos/precoadd');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function precoadd_ajax()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $prod_id = $this->input->post('prod_id');
            $franquia = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));

            $this->form_validation->set_rules('prod_id', '', 'required');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'prod_id',
                        'prod_cod_barra',
                        'qtde_atacado'
                    ),
                    $this->input->post()
                );


                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];

                $data['preco_c']  = str_replace(',', '', number_format($this->input->post('preco_c'), 2));
                $data['preco_vv'] = str_replace(',', '', number_format($this->input->post('preco_vv'), 2));
                $data['preco_vp'] = str_replace(',', '', number_format($this->input->post('preco_vp'), 2));
                $data['preco_va'] = str_replace(',', '', number_format($this->input->post('preco_va'), 2));
                $data['lucro_margem'] = str_replace(',', '', number_format($this->input->post('lucro_margem'), 2));
                $data['lucro_unit'] = str_replace(',', '', number_format($this->input->post('lucro_unit'), 2));

                $data = html_escape($data);

                $this->core_model->insert('produtos_precos', $data);

                $query = $this->core_model->get_by_id('produtos_precos', array('franquia' => $_SESSION['franquia'], 'prod_id' => $prod_id, 'filial_id' => $_SESSION['idFilial']));

                $saida[] = array(
                    'prod_id' => $query->prod_id,
                    'prod_cod_barra' => $query->prod_cod_barra,
                );

                echo json_encode($saida);
            };
        }
    }

    public function precoedit()
    {

        if($this->usuario_permissoes->preco_altera != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }
        

        $controle = $this->input->post('controle');

        if (!$controle || !$this->core_model->get_by_id('produtos_precos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Produto Não Localizado');
            redirect('Produtos');
        } else {

            $this->form_validation->set_rules('franquia', '', 'required');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'qtde_atacado',
                    ),
                    $this->input->post()
                );


                $data['preco_c']  = str_replace(',', '', $this->input->post('preco_c'));
                $data['preco_vv'] = str_replace(',', '', $this->input->post('preco_vv'));
                $data['preco_vp'] = str_replace(',', '', $this->input->post('preco_vp'));
                $data['preco_va'] = str_replace(',', '', $this->input->post('preco_va'));
                $data['lucro_margem'] = str_replace(',', '', $this->input->post('lucro_margem'));
                $data['lucro_unit'] = str_replace(',', '', $this->input->post('lucro_unit'));

                $data = html_escape($data);

                $this->core_model->update('produtos_precos', $data, array('controle' => $controle));
                
                $produto = $this->core_model->get_by_id('produtos_precos', array('controle' => $controle));
                redirect('produtos/detalhes/?produto='. $produto->prod_id);
            };
        };
    }

    public function estadd($prod_id = null)
    {

        if($this->usuario_permissoes->produto_est_add != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        if (!$prod_id || $this->core_model->get_by_id('estoque', array('prod_id' => $prod_id, 'franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']))) {
            $this->session->set_flashdata('error', 'Nenhum parametro informado ou Produto ja Existente');
            redirect('Produtos');
        } else {

            $this->form_validation->set_rules('prod_id', '', 'required');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'prod_id',
                        'prod_cod_barra',
                        'qtde'
                    ),
                    $this->input->post()
                );

                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];

                $data = html_escape($data);

                $this->core_model->insert('estoque', $data);

                $query = $this->core_model->get_by_id('estoque', array('franquia' => $_SESSION['franquia'], 'prod_id' => $prod_id, 'filial_id' => $_SESSION['idFilial']));

                $saida[] = array(
                    'prod_id' => $query->prod_id,
                    'prod_cod_barra' => $query->prod_cod_barra,
                );

                redirect('produtos/detalhes/?produto='.$prod_id);
            } else {



                $data = array(
                    'titulo' => 'Adicionar Preço do Produto na Filial',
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

                );
                $data['filial'] = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
                $data['tab_produto'] = $this->core_model->get_by_id('produtos', array('prod_id' => $prod_id, 'franquia' => $_SESSION['franquia']));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('produtos/estadd');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function estedit()
    {

        if($this->usuario_permissoes->produto_est_edit != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $controle = $this->input->post('controle');

        if (!$controle || !$this->core_model->get_by_id('estoque', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Produto Não Localizado');
            redirect('Produtos');
        } else {

            $this->form_validation->set_rules('controle', '', 'required');

            if ($this->form_validation->run()) {
                $data = elements(
                    array(
                        'qtde'
                    ),
                    $this->input->post()
                );

                $data['user_saldo'] = $this->session->userdata('user_id');
                $data['dt_saldo'] = date("Y-m-d H:i:s", time());
                $data = html_escape($data);

                $this->core_model->update('estoque', $data, array('controle' => $controle));

                $produtoEstoque = $this->core_model->get_by_id('estoque', array('controle' => $controle));


                $buscaProduto = $this->core_model->get_by_id('produtos',array('prod_id' => $produtoEstoque->prod_id));
                
                if ($buscaProduto->vende_sem_estoque == ''){

                    $prodVendeSemEstoque = [
                        'vende_sem_estoque' => 'N'  
                    ];

                    $this->core_model->update('produtos', $prodVendeSemEstoque, array('controle' => $buscaProduto->controle));


                }
                
              


                redirect('produtos/detalhes/?produto='. $produtoEstoque->prod_id);
            };
        };
    }

    public function dados_rel_produtos()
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
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $parametros = elements(
            array(
                'tipo_rel',
                'ordenar',
                'estoque',
                'grupo',
                'subgrupo',
                'marcas',
                'classe',
            ),
            $this->input->post()
        );


       
        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia']));

        // tabela de Precos vendedor
        if ($parametros['tipo_rel'] == 'listagem') {

            $param = array(
                'produtos.franquia' => $_SESSION['franquia']
            );

            if ($parametros['grupo'] != 0) {
                $param['produtos.prod_grupo_id'] = $parametros['grupo'];
            }

            if ($parametros['subgrupo'] != 0) {
                $param['produtos.prod_subgrupo_id'] = $parametros['subgrupo'];
            }

            if ($parametros['marcas'] != 0) {
                $param['produtos.prod_marca_id'] = $parametros['marcas'];
            }
            if ($parametros['classe'] != 0) {
                $param['produtos.prod_classe_id'] = $parametros['classe'];
            }

            if ($parametros['ordenar'] == 1) {
                $dados_produtos = $this->Produtos_model->get_all_order($param, 'prod_id');
            }
            if ($parametros['ordenar'] == 2) {
                $dados_produtos = $this->Produtos_model->get_all_order($param, 'prod_descr');
            }

            $file_name = 'Rel_Grupos&nbsp;_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Relatorio Listagem de Produtos</title>';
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
            $html .=                '<td colspan="7" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                . '<strong> RELATÓRIO LISTAGEM - PRODUTOS</strong><br/>'
                . '</td>';

            $html .=            '</tr>';



            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="1%" style=" border-bottom:1px solid; font-size:11px">ID</td>';
            $html .=       '<td width="45%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">NCM</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">CFOP</td>';
            $html .=       '<td width="15%" style=" border-bottom:1px solid; font-size:11px">GRUPO</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">MARCA</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">CLASSE</td>';
            $html .=    '</tr>';

            foreach ($dados_produtos as $row) {

                // dados do relatório
                $html .=    '<tr>';
                $html .=       '<td width="2%" style="font-size:11px">' . $row->prod_id . '</td>';
                $html .=       '<td width="40%" style="font-size:11px">' . $row->prod_descr . '</td>';
                $html .=       '<td width="2%" style=" font-size:11px;">' . $row->prod_ncm . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px">' . $row->prod_cfop . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px">' .  $row->produto_grupo . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px">' .  $row->produto_marca . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px">' .  $row->produto_classe . '</td>';
                $html .=    '</tr>';
            }

            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
        }

        // tabela de preços de Produtos
        if ($parametros['tipo_rel'] == 'precos') {

            $param = array(
                'produtos.franquia' => $_SESSION['franquia'],
                'produtos.filial_id' => $_SESSION['idFilial'],
                'produtos_precos.preco_vv >' => 0 
                
            );

            $param['produtos_precos.filial_id'] = $_SESSION['idFilial'];
           


            if ($parametros['grupo'] != 0) {
                $param['produtos.prod_grupo_id'] = $parametros['grupo'];
            }

            if ($parametros['subgrupo'] != 0) {
                $param['produtos.prod_subgrupo_id'] = $parametros['subgrupo'];
            }

            if ($parametros['marcas'] != 0) {
                $param['produtos.prod_marca_id'] = $parametros['marcas'];
            }
            if ($parametros['classe'] != 0) {
                $param['produtos.prod_classe_id'] = $parametros['classe'];
            }

            if ($parametros['estoque'] == 1) {
                $param['estoque.qtde > '] = '0';
                $param['estoque.filial_id'] = $_SESSION['idFilial'];
            }

            if ($parametros['estoque'] == 2) {
                $param['estoque.qtde < '] = '0';
                $param['estoque.filial_id'] = $_SESSION['idFilial'];
            }


             

            if ($parametros['ordenar'] == 1) {
                $dados_produtos = $this->Produtos_model->ReltabPrecos_order($param, 'produtos.prod_id');
            }
            if ($parametros['ordenar'] == 2) {
                $dados_produtos = $this->Produtos_model->ReltabPrecos_order($param, 'produtos.prod_descr');
            }


            

            $file_name = 'Rel_Tabela_Precos_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Relatorio Tabela de Preços de Produtos</title>';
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
            $html .=                '<td colspan="7" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                . '<strong> RELATÓRIO TABELA DE PRECOS - PRODUTOS</strong><br/>'
                . '</td>';

            $html .=            '</tr>';



            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">ID</td>';
            $html .=       '<td width="45%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">P. Avista</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">P. Prazo</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">P. Atacado</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px; text-align:center">Qtde. Atac.</td>';
            $html .=       '<td width="30%" style=" border-bottom:1px solid; font-size:11px">GRUPO</td>';
            $html .=    '</tr>';

            foreach ($dados_produtos as $row) {

                // dados do relatório
                $html .=    '<tr>';
                $html .=       '<td width="2%" style="font-size:11px">' . $row->prod_id . '</td>';
                $html .=       '<td width="50%" style="font-size:11px">' . $row->prod_descr . '</td>';
                $html .=       '<td width="2%" style=" font-size:11px; text-align:right">' .  number_format($row->preco_vv, 2) . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . number_format($row->preco_vp, 2) . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . number_format($row->preco_va, 2) . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . number_format($row->qtde_atacado, 2) . '</td>';
                $html .=       '<td width="5%" style=" font-size:11px">' . $row->produto_grupo . '</td>';
                $html .=    '</tr>';
            }

            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
        }

        // tabela de Estoque de Produtos
        if ($parametros['tipo_rel'] == 'estFilial') {

            $param = array(
                'produtos.franquia' => $_SESSION['franquia']
            );

            $param['estoque.filial_id'] = $_SESSION['idFilial'];

            if ($parametros['grupo'] != 0) {
                $param['produtos.prod_grupo_id'] = $parametros['grupo'];
            }

            if ($parametros['subgrupo'] != 0) {
                $param['produtos.prod_subgrupo_id'] = $parametros['subgrupo'];
            }

            if ($parametros['marcas'] != 0) {
                $param['produtos.prod_marca_id'] = $parametros['marcas'];
            }
            if ($parametros['classe'] != 0) {
                $param['produtos.prod_classe_id'] = $parametros['classe'];
            }

            if ($parametros['estoque'] == 0) {
                $param['estoque.filial_id'] = $_SESSION['idFilial'];
                $param['estoque.franquia'] = $_SESSION['franquia'];
            }

            if ($parametros['estoque'] == 1) {
                // $param['estoque.qtde'] = ' > 1 ';                
                $param['estoque.filial_id'] = $_SESSION['idFilial'];
                $param['estoque.franquia'] = $_SESSION['franquia'];
            }

            if ($parametros['estoque'] == 2) {
                // $param['estoque.qtde'] = ' < -1 ';                
                $param['estoque.filial_id'] = $_SESSION['idFilial'];
                $param['estoque.franquia'] = $_SESSION['franquia'];
            }

            if ($parametros['ordenar'] == 1) {
                $dados_produtos = $this->Produtos_model->RelEstoque_order($param, 'produtos.prod_id');
            }
            if ($parametros['ordenar'] == 2) {
                $dados_produtos = $this->Produtos_model->RelEstoque_order($param, 'produtos.prod_descr');
            }

            $file_name = 'Rel_EstoqueFilial&nbsp;_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Relatorio Estoque de Produtos</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="6">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                . '<strong> RELATÓRIO ESTOQUE - PRODUTOS</strong><br/>'
                . '</td>';

            $html .=            '</tr>';



            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">ID</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Cod. Barras</td>';
            $html .=       '<td width="60%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Est.Atual</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Und</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Custo</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Total</td>';
            $html .=    '</tr>';
            
            $total_custo = 0;

            foreach ($dados_produtos as $row) {
                
                
                
                
                if ($parametros['estoque'] == 0) {

                    $custo = $row->preco_c * $row->estoque;
                
                    $total_custo += $custo;

                    // dados do relatório
                    $html .=    '<tr>';
                    $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_id . '</td>';
                    $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_cod_barra . '</td>';
                    $html .=       '<td width="60%" style="font-size:11px">' . $row->prod_descr . '</td>';
                    $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . $row->estoque . '</td>';
                    $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_und_varejo . '</td>';
                    $html .=       '<td width="10%" style=" font-size:11px; text-align:right">' . number_format($row->preco_c,2) . '</td>';
                    $html .=       '<td width="10%" style=" font-size:11px; text-align:right">' . number_format($custo,2) . '</td>';
                    $html .=    '</tr>';
                };

                if ($parametros['estoque'] == 1) {

                    if ($row->estoque > '0') {
                        
                        $custo = $row->preco_c * $row->estoque;
                
                        $total_custo += $custo;


                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_id . '</td>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_cod_barra . '</td>';
                        $html .=       '<td width="60%" style="font-size:11px">' . $row->prod_descr . '</td>';
                        $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . $row->estoque . '</td>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_und_varejo . '</td>';
                        $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">' . number_format($row->preco_c,2) . '</td>';
                        $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">' . number_format($custo,2) . '</td>';
                        $html .=    '</tr>';
                    };
                };

                if ($parametros['estoque'] == 2) {

                    if ($row->estoque < '1') {
                        
                        $custo = $row->preco_c * $row->estoque;
                
                        $total_custo += $custo;


                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_id . '</td>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_cod_barra . '</td>';
                        $html .=       '<td width="60%" style="font-size:11px">' . $row->prod_descr . '</td>';
                        $html .=       '<td width="5%" style=" font-size:11px; text-align:right">' . $row->estoque . '</td>';
                        $html .=       '<td width="5%" style="font-size:11px">' . $row->prod_und_varejo . '</td>';
                        $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">' . number_format($row->preco_c,2) . '</td>';
                        $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">' . number_format($custo,2) . '</td>';
                        $html .=    '</tr>';
                    };
                };
            }

                    $html .=    '<tr>';
                    $html .=       '<td width="5%" style="font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="5%" style="font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="60%" style="font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="5%" style=" font-size:11px; text-align:right">&nbsp;</td>';
                    $html .=       '<td width="5%" style="font-size:11px">&nbsp;</td>';
                    $html .=       '<td width="20%" colspan="2" style=" font-size:11px; text-align:right; border-top:1px solid"><strong>' . number_format($total_custo,2) . '</strong></td>';
                   
                    $html .=    '</tr>';

            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
        }
    }

    /* ajax */

    public function estpesq()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $prod_id = $this->input->post('produto');

            $query = $this->Produtos_model->estoque_filial(array('estoque.franquia' => $_SESSION['franquia'], 'estoque.prod_id' => $prod_id));

            if ($query) {

                echo json_encode($query);
            } else {

                $saida[] = array(
                    'filial_id' => '0',
                    'filial_nome_fantasia' => 'Filial Não Localizada',
                    'qtde' => '0',
                );

                echo json_encode($saida);
            }
        }
    }

    public function precos_find()
    {

        $prod_id = $this->input->get('prod_id');

        $tabPrecos = $this->Produtos_model->tabPrecos(array('produtos_precos.franquia' => $_SESSION['franquia'], 'produtos_precos.prod_id' => $prod_id));

        echo json_encode($tabPrecos);
    }
   
    public function etiquetas()
    {

        $prod_id = $this->input->get('produto');

        $tabPrecos = $this->Produtos_model->tabPrecos(array(
            'produtos_precos.franquia' => $_SESSION['franquia'], 
            'produtos_precos.prod_id'  => $prod_id,
            'produtos_precos.filial_id' => $_SESSION['idFilial'],
            'produtos.filial_id' => $_SESSION['idFilial']
        ));

        
        if( strlen($tabPrecos[0]->prod_cod_barra) < 6){
            $qtde_string = strlen($tabPrecos[0]->prod_cod_barra);
            switch ($qtde_string):
                case  6:$ean = '2';break;
                case  5:$ean = '20';break;
                case  4:$ean = '200';break;
                case  3:$ean = '2000';break;
                case  2:$ean = '20000';break;
                case  1:$ean = '200000';break;
            endswitch;

            $ean = $ean . $tabPrecos[0]->prod_cod_barra.'00000';

        } else {
            $ean = $tabPrecos[0]->prod_cod_barra;
        }

        $aRetorno = [
            'prod_id' => $tabPrecos[0]->prod_id,
            'prod_cod_barra' => $ean,
            'prod_descr'     => $tabPrecos[0]->prod_descr,
            'qtde_atacado'   => $tabPrecos[0]->qtde_atacado,
            'preco_va'       => $tabPrecos[0]->preco_va,
            'preco_vp'       => $tabPrecos[0]->preco_vp,
            'preco_vv'       => $tabPrecos[0]->preco_vv,
        ];

        echo json_encode($aRetorno);
    }

    public function etiquetasprint(){


        $prod_id = $this->input->get('produto');
        $tpEtiqueta = $this->input->get('etiqueta');

        
        $tabPrecos = $this->Produtos_model->tabPrecos(array(
            'produtos_precos.franquia' => $_SESSION['franquia'], 
            'produtos_precos.prod_id'  => $prod_id,
            'produtos_precos.filial_id' => $_SESSION['idFilial'],
            'produtos.filial_id' => $_SESSION['idFilial']
        ));


        if( strlen($tabPrecos[0]->prod_cod_barra) < 6){
            $qtde_string = strlen($tabPrecos[0]->prod_cod_barra);
            switch ($qtde_string):
                case  6:$ean = '2';break;
                case  5:$ean = '20';break;
                case  4:$ean = '200';break;
                case  3:$ean = '2000';break;
                case  2:$ean = '20000';break;
                case  1:$ean = '200000';break;
            endswitch;

            $ean = $ean . $tabPrecos[0]->prod_cod_barra.'00000';

        } else {
            $ean = $tabPrecos[0]->prod_cod_barra;
        }


        $vlrParcelamento = number_format($tabPrecos[0]->preco_va / 10, 2);
        $pathlogo = base_url('/public/img/logos/' . strtolower($_SESSION['franquia']) . '.jpeg');
         


        $a = [
            'prod_id' => $tabPrecos[0]->prod_id,
            'prod_cod_barra' => $ean,
            'prod_descr'     => $tabPrecos[0]->prod_descr,
            'qtde_atacado'   => $tabPrecos[0]->qtde_atacado,
            'preco_va'       => $tabPrecos[0]->preco_va,
            'preco_vp'       => $tabPrecos[0]->preco_vp,
            'preco_vv'       => $tabPrecos[0]->preco_vv,
            
                   ];

        $aRetorno =[
            'tabPrecos' => $a,
            'vlrParcelamento'=> $vlrParcelamento,
            'pathlogo'       => $pathlogo,
            'ean'            => $tabPrecos[0]->prod_cod_barra
        ];

        if($tpEtiqueta == 1)
        $this->load->view('produtos/etqatacadovarejo', $aRetorno);

        if($tpEtiqueta == 2){

             if($_SESSION['franquia'] != 'DAMIAO'){
    
                $this->load->view('produtos/etqvarejo', $aRetorno);

             } else {
    
                $this->load->view('produtos/etqdamiao10050', $aRetorno);

             }
             

        }
        
        if($tpEtiqueta == 3){

             $aRetorno['qtde'] = $this->input->get('qtde');
             $aRetorno['colunas'] = $this->input->get('colunas');
             $aRetorno['largura'] = $this->input->get('largura');
             $aRetorno['altura'] = $this->input->get('altura');
             
             $this->load->view('produtos/etqean', $aRetorno); 
        }

        if($tpEtiqueta == 4) // promoção
        $this->load->view('produtos/etqpromocao', $aRetorno);

        
    }

    public function atualizancm(){


        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $grupo_id = $this->input->post('grupo_id');

            $query = $this->core_model->get_all('produtos', array('franquia' => $_SESSION['franquia'], 'prod_grupo_id' => $grupo_id));
            $grupo = $this->core_model->get_by_id('grupos_produtos',array('franquia'=> $_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'grupo_prod_id'=>$grupo_id));

            if ($query) {

                foreach($query as $ln){

                    $data = [
                        'prod_ncm' => $grupo->grupo_prod_ncm,
                        'prod_cfop' => $grupo->grupo_prod_cfop,
                        'prod_cst_icms' => $grupo->grupo_prod_icms,
                        'prod_aliq_icms' => $grupo->grupo_prod_aliq_icms,
                    ];
                    $this->core_model->update('produtos', $data, array('controle' => $ln->controle));

                }  

                $saida[] = array(
                    'tem_erro' => 'false',
                );
                echo json_encode($saida);

            } else {

                $saida[] = array(
                    'tem_erro' => 'true',
                );

                echo json_encode($saida);
            }
        }


    }
    
    public function buscarprodutosajax(){
        
          $a = [
          
             'tudo_certo' => 'Sim'    
              
          ];
          
          echo json_encode($a);
        
        
    }
    
    
    public function uploadimg() {
        $img = $_FILES['imgprod'];
        
        if (!empty($img['name'])) {
            // Realiza o upload do arquivo
            
            $filial = $this->core_model->get_by_id('filial', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial']
            ));
            
            $filial_cnpj = preg_replace('/[^0-9]/', '', $filial->filial_cnpj); 
            
            $produto = $this->core_model->get_by_id('produtos', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'prod_id' => $this->input->post('prod_id')
            ));
            
            $config['upload_path']    = $_SERVER['DOCUMENT_ROOT'].'/public/arquivos/produtos/'.$filial_cnpj.'/';
            $config['allowed_types']  = 'gif|jpg|png';
            $config['max_size']       = 1000; // Em kilobytes
            $this->load->library('upload', $config);
            
            // Define um novo nome para o arquivo
            $new_name = $produto->prod_id . '.png'; // Substitua '.jpg' pela extensão desejada
            
            // Configura o novo nome antes de fazer o upload
            $config['file_name'] = $new_name;
            
            $pathXml = $_SERVER['DOCUMENT_ROOT'].'/public/arquivos/produtos/'.$filial_cnpj.'/'. $new_name;
            
            unlink($pathXml); //  Deleta Arquivo XML sem Assinatura

            
            $this->upload->initialize($config);
            
            // Realiza o upload do arquivo
            if ($this->upload->do_upload('imgprod')) {
                $data = $this->upload->data();
                $response = array(
                    'upload_data' => $data,
                    'file_details' => $img,
                    'produto' => $this->input->post('prod_id')
                );
                echo json_encode($response);
            } else {
                // Houve um erro no upload do arquivo
                echo json_encode($this->upload->display_errors());
            }
        } else {
            echo json_encode("Nenhum arquivo enviado.");
        }
    }

  
    public function limparduplicados() {
     
        $this->load->model('Produtos_model');

        // 1. Buscar códigos duplicados
        $duplicados = $this->Produtos_model->get_produtos_duplicados();

        foreach ($duplicados as $dup) {

            // 2. Buscar registros do código (ordenado pelo mais recente)
            $registros = $this->Produtos_model
                              ->get_produtos_por_barra($dup->prod_cod_barra);

            // 3. Mantém o primeiro (mais recente) e remove o resto
            $manter = true;
            foreach ($registros as $produto) {

                if ($manter) {
                    $manter = false;
                    continue;
                }

                $this->Produtos_model
                     ->deletar_produto($produto->controle);
            }
        }

        echo "Duplicados da tabela PRODUTOS removidos com sucesso.";
    }    
}

