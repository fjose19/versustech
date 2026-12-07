<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Entradas extends CI_Controller
{

    private $usuario_permissoes;


    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('entradas_model');

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }
        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']));


    }


   
    public function index()
    {

        
        if($this->usuario_permissoes->entrada_index != '1'){
            redirect('alertas/permissaoacesso/0/0');
        }

        $data = array(
            'titulo' => 'Entradas',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),

            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/cadastros/m-cadastros.css',
                
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/entradas.js',
                'js/prod-grupos.js',
                'vendor/js/enter.js',
              
            ),
            'entradas' => $this->entradas_model->get_all_entradas(array('estoque_entradas.franquia' => $_SESSION['franquia'], 'estoque_entradas.filial_id' => $_SESSION['idFilial'])),
            'fornecedores' => $this->core_model->get_all_order('fornecedores', array('franquia' => $_SESSION['franquia']), 'fornecedor_razao')
        );

        $data['grupos_produtos'] = $this->core_model->get_all('grupos_produtos', array('franquia' => $data['usuario_logado']->franquia));
        $data['marcas'] = $this->core_model->get_fields('marca_produtos', array('franquia' => $data['usuario_logado']->franquia), array('marca_id', 'marca_nome'));
        $data['classificacao'] = $this->core_model->get_fields('classes_produtos', array('franquia' => $data['usuario_logado']->franquia), array('classe_id', 'classe_nome'));
        $data['tab_subgrupo'] = $this->core_model->get_fields('subgrupo_produtos', array('franquia' => $data['usuario_logado']->franquia), array('subgrupo_id', 'subgrupo_descr'));

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $data['segmento'] = $filial->segmento;
        $data['filiais']  = $filial;


        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('movimentos/entradas/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function entradamanual()
    {

        $data = array(
            'titulo' => 'Entradas',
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
                'js/entradas.js',
                'js/prod-grupos.js',
                'vendor/js/enter.js',
                'vendor/jsbarcode/jsbarcode.all.min.js'
            )

        );

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));
        $data['fornecedores'] = $this->core_model->get_fields('fornecedores', 
                              array('franquia' => $_SESSION['franquia']), 
                              array(
                                  'fornecedor_id',
                                  'fornecedor_cnpj',
                                  'fornecedor_razao'
                                  ),
                               'fornecedor_nome_fantasia');
        $data['grupos_produtos'] = $this->core_model->get_all('grupos_produtos', array('franquia' => $data['usuario_logado']->franquia));
        $data['marcas'] = $this->core_model->get_fields('marca_produtos', array('franquia' => $data['usuario_logado']->franquia), array('marca_id', 'marca_nome'));
        $data['classificacao'] = $this->core_model->get_fields('classes_produtos', array('franquia' => $data['usuario_logado']->franquia), array('classe_id', 'classe_nome'));
        $data['tab_subgrupo'] = $this->core_model->get_fields('subgrupo_produtos', array('franquia' => $data['usuario_logado']->franquia), array('subgrupo_id', 'subgrupo_descr'));

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $data['segmento'] = $filial->segmento;

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('movimentos/entradas/entradamanual');
        $this->load->view('layout/cadastros/footer');
    }

    public function entradaadd()
    {


        $data = elements(
            array(
                'fornecedor_id',
                'tipo_entrada',
                'dt_emissao',
                'id',
                'chave',
            ),
            $this->input->post()
        );

        $data['valor'] = str_replace(',', '', $this->input->post('valor'));
        $data['franquia'] = $_SESSION['franquia'];
        $data['filial_id'] = $_SESSION['idFilial'];
        $data['dt_lcto'] = date('Y/m/d H:i:s');
        $data['operador_id'] = $this->session->userdata('user_id');

        $data = html_escape($data);

        // verefica se a NFe ja existe no sistema caso existir permitir inclusao de produtos

        $existe_entrada = $this->core_model->get_by_id(
            'estoque_entradas',
            array(
                'franquia'  =>$_SESSION['franquia'],
                'filial_id' =>$_SESSION['idFilial'],
                'fornecedor_id' => $data['fornecedor_id'],
                'id' => $data['id']
            )
        );


        if($existe_entrada){
           
            $saida[] = array(
                'status' => 'EXISTE',
                'auto_incremento' => $existe_entrada->controle,
            ); 
            
            echo json_encode($saida);
            exit();
        } 

        $this->core_model->insert('estoque_entradas', $data, true);

        $saida[] = array(
            'status' => 'CADASTRADO',
            'auto_incremento' => $_SESSION['last_id'],
            
        );

        echo json_encode($saida);
    }

    public function entrada_add_prod(){


            $entrada = $this->core_model->get_by_id('estoque_entradas',array('controle'=>$this->input->post('controle_entrada_nfe')));

            if($entrada){



                    // Cadastrando Produtos da entrada
                    $qtde_itens = 1;

                    //verifica e retora se o produto ja tiver cadastrado na nfe
                    $existe_produto = $this->core_model->get_by_id(
                      'estoque_ent_itens',
                      array(
                        'franquia' => $entrada->franquia,
                        'filial_id' => $entrada->filial_id,
                        'prod_id'   => $this->input->post('prod_id_add'), 
                        'fornecedor_id' => $entrada->fornecedor_id,
                        'id_entrada'    => $entrada->id
                      )

                    );

                    if($existe_produto){
                        $a = [
                            'tem_erro' => true,
                            'msg' => 'Este Produto ja está vinculado a esta NFe',
                            'produto' => $this->input->post('prod_id_add')
                        ];
                        echo json_encode($a);
                        exit();
                     };

                    $prod_id = $this->input->post('prod_id_add');
                    $prod_ean = $this->input->post('prod_ean_add');
                    $prod_descr = $this->input->post('prod_descr');
                    $preco_vv = $this->input->post('preco_vv');
                    $preco_vp = $this->input->post('preco_vp');
                    $preco_va = $this->input->post('preco_va');
                    $qtde_atacado = $this->input->post('qtde_atacado');
                    $preco_c = $this->input->post('preco_c');
                    $preco_compras = $this->input->post('preco_compras');
                    $lucro_margem = $this->input->post('lucro_margem');
                    $lucro_unit = $this->input->post('lucro_unit');
                    $qtde = $this->input->post('est');
                 //   $prod_grupo_id = $this->input->post('prod_grupo_id');
                 //   $prod_marca_id = $this->input->post('prod_marca_id');


                        $data_prod = array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'id_entrada' => $entrada->id,
                            'prod_id' => $prod_id,
                            'prod_descr' => $prod_descr,
                            'preco_vv' => str_replace(',', '', $preco_vv),
                            'preco_vp' => str_replace(',', '', $preco_vp), 
                            'preco_va' => str_replace(',', '', $preco_va),
                            'preco_c' => str_replace(',', '', $preco_c),
                            'preco_compras' => str_replace(',', '', $preco_compras),
                            'lucro_margem' => str_replace(',', '', $lucro_margem),
                            'lucro_unit' => str_replace(',', '', $lucro_unit),
                            'qtde' => str_replace(',', '', $qtde), 
                      //      'prod_grupo_id' => $prod_grupo_id,
                    //        'prod_marca_id' => $prod_marca_id,

                        );

                        $data_prod['dt_emissao'] = $entrada->dt_emissao;
                        $data_prod['dt_lcto'] =  $entrada->dt_lcto;
                        $data_prod['fornecedor_id'] = $entrada->fornecedor_id;
                        $data_prod['operador_id'] = $this->session->userdata('user_id');

                        $data_prod = html_escape($data_prod);

                        $this->core_model->insert('estoque_ent_itens', $data_prod);

                        // Atualiza o estoque
                        $tem_estoque = $this->core_model->get_by_id('estoque', array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'prod_id' => $prod_id
                        ));

                        if ($tem_estoque) {


                            $this->entradas_model->acrescenta_estoque(
                                'estoque',
                                str_replace(',', '', $tem_estoque->qtde),
                                str_replace(',', '', $qtde),
                                array(
                                    'franquia' => $_SESSION['franquia'],
                                    'filial_id' => $_SESSION['idFilial'],
                                    'prod_id' => $prod_id
                                )
                            );
                        } else {

                            $data_prod_est = array(
                                'franquia' => $_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'prod_id' => $prod_id,
                                'prod_cod_barra' => $prod_ean,
                                'qtde' => str_replace(',', '', $qtde),
                            );

                            $data_prod_est = html_escape($data_prod_est);

                            $this->core_model->insert('estoque', $data_prod_est);
                        }

                        // Atualiza Preco

                        $data_prod_preco = array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'prod_id' => $prod_id,
                            'prod_cod_barra' => $prod_ean,
                            'preco_compras'  => str_replace(',', '', $preco_compras), 
                            'preco_c'  => str_replace(',', '', $preco_c),
                            'preco_vv' => str_replace(',', '', $preco_vv),
                            'preco_vp' => str_replace(',', '', $preco_vp),
                            'preco_va' => str_replace(',', '', $preco_va),
                            'qtde_atacado' => str_replace(',', '', $qtde_atacado),
                            'lucro_margem' => str_replace(',', '', $lucro_margem),
                            'lucro_unit'   => str_replace(',', '', $lucro_unit)
                        );

                        $data_prod_preco = html_escape($data_prod_preco);


                        $tem_preco = $this->core_model->get_by_id('produtos_precos', array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'prod_id' => $prod_id
                        ));

                        if ($tem_preco) {

                            $this->core_model->update(
                                'produtos_precos',
                                $data_prod_preco,
                                array(
                                    'franquia' => $_SESSION['franquia'],
                                    'filial_id' => $_SESSION['idFilial'],
                                    'prod_id' => $prod_id
                                )
                            );
                        } else {


                            $this->core_model->insert('produtos_precos', $data_prod_preco);
                        }
                    

                    $a = [
                        'tem_erro' => false,
                        'prod_id'  => $prod_id,
                        'msg' => 'Produto Registrado com sucesso na NFe'
                    ];

                    echo json_encode($a);

 

            } else {
                $a = [
                    'tem_erro' => true,
                    'msg' => 'Não foi possivel Gravar o Produto na Nota Fiscal, Registro de Compra não Localizado!'
                ];

                echo json_encode($a);
            }

    }

    public function entradaadd_pesq()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            try {


                echo json_encode($this->input->post());

                $fornecedor_id = $this->input->post('forn_id');
                $id_entrada = $this->input->post('id_ent');
                $dt_emissao = $this->input->post('dt_emi');

                // Cadastrando Produtos da entrada
                $qtde_itens = count($this->input->post('prod_id'));

                $prod_id  = $this->input->post('prod_id');
                $prod_ean = $this->input->post('prod_ean');
                $prod_descr = $this->input->post('prod_descr');
                $preco_vv = $this->input->post('preco_vv');
                $preco_vp = $this->input->post('preco_vp');
                $preco_va = $this->input->post('preco_va');
                $qtde_atacado = $this->input->post('qtde_atacado');
                $preco_compras = $this->input->post('preco_compras');
                $preco_c = $this->input->post('preco_c');
                $lucro_margem = $this->input->post('lucro_margem');
                $lucro_unit = $this->input->post('lucro_unit');
                $qtde = $this->input->post('est');


                if($preco_vv == ''){
                    $preco_vv = 0;
                }
                if($preco_vv == ''){
                    $preco_vv = 0;
                }
                if($preco_va == ''){
                    $preco_va = 0;
                }
                if($qtde_atacado == ''){
                    $qtde_atacado = 99;
                }
                if($preco_compras == ''){
                    $preco_compras = 99;
                }
                if($preco_c == ''){
                    $preco_c = 0;
                }
                if($lucro_margem == ''){
                    $lucro_margem = 0;
                }
                if($lucro_unit == ''){
                    $lucro_unit = 0;
                }
                if($qtde == ''){
                    $qtde = 0;
                }

                $prod_grupo_id = $this->input->post('prod_grupo_id');
                $prod_marca_id = $this->input->post('prod_marca_id');

                for ($i = 0; $i < $qtde_itens; $i++) {

                    $data_prod = array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'id_entrada' => $id_entrada[0],
                        'prod_id' => $prod_id[$i],
                        'prod_descr' => $prod_descr[$i],
                        'preco_vv' => str_replace(',', '', $preco_vv[$i]),
                        'preco_vp' => str_replace(',', '', $preco_vp[$i]),
                        'preco_va' => str_replace(',', '', $preco_va[$i]),
                        'preco_compras' => str_replace(',', '', $preco_compras[$i]),
                        'preco_c' => str_replace(',', '', $preco_c[$i]),
                        'lucro_margem' => str_replace(',', '', $lucro_margem[$i]),
                        'lucro_unit' => str_replace(',', '', $lucro_unit[$i]),
                        'qtde' => $qtde[$i],
                        'prod_grupo_id' => $prod_grupo_id[$i],
                        'prod_marca_id' => $prod_marca_id[$i],

                    );

                    $data_prod['dt_emissao'] = $dt_emissao[0];
                    $data_prod['dt_lcto'] =  date('y/m/d H:i:s');
                    $data_prod['fornecedor_id'] = $fornecedor_id[0];
                    $data_prod['operador_id'] = $this->session->userdata('user_id');

                    $data_prod = html_escape($data_prod);

                    $this->core_model->insert('estoque_ent_itens', $data_prod);

                    // Atualiza o estoque
                    $tem_estoque = $this->core_model->get_by_id('estoque', array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'prod_id' => $prod_id[$i]
                    ));

                    if ($tem_estoque) {


                        $this->entradas_model->acrescenta_estoque(
                            'estoque',
                            $tem_estoque->qtde,
                            $qtde[$i],
                            array(
                                'franquia' => $_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'prod_id' => $prod_id[$i]
                            )
                        );
                    } else {

                        $data_prod_est = array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'prod_id' => $prod_id[$i],
                            'prod_cod_barra' => $prod_ean[$i],
                            'qtde' => $qtde[$i],
                        );

                        $data_prod_est = html_escape($data_prod_est);

                        $this->core_model->insert('estoque', $data_prod_est);
                    }

                    // Atualiza Preco

                    $data_prod_preco = array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'prod_id' => $prod_id[$i],
                        'prod_cod_barra' => $prod_ean[$i],
                        'preco_compras' => str_replace(',', '', $preco_compras[$i]),
                        'preco_c' => str_replace(',', '', $preco_c[$i]),
                        'preco_vv' => str_replace(',', '', $preco_vv[$i]),
                        'preco_vp' => str_replace(',', '', $preco_vp[$i]),
                        'preco_va' => str_replace(',', '', $preco_va[$i]),
                        'qtde_atacado' => $qtde_atacado[$i],
                        'lucro_margem' => str_replace(',', '', $lucro_margem[$i]),
                        'lucro_unit' => str_replace(',', '', $lucro_unit[$i]) 
                    );

                    $data_prod_preco = html_escape($data_prod_preco);


                    $tem_preco = $this->core_model->get_by_id('produtos_precos', array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'prod_id' => $prod_id[$i]
                    ));

                    if ($tem_preco) {

                        $this->core_model->update(
                            'produtos_precos',
                            $data_prod_preco,
                            array(
                                'franquia' => $_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'prod_id' => $prod_id[$i]
                            )
                        );
                    } else {


                        $this->core_model->insert('produtos_precos', $data_prod_preco);
                    }
                }


                $saida[] = array(
                    'status' => 'CADASTRADO'
                );

                echo json_encode($saida);
            } catch (Exception $e) {
                echo json_encode($e->getMessage());
            }
        }
    }

    public function get_entrada_id(){

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {
       

               $param = $this->input->get();

               $entradas = $this->entradas_model->get_all_entradas(array(
                    'estoque_entradas.controle'=>$param['controle']
                    ));
                }
         
                echo json_encode($entradas);
           

    }

    public function entradapesq()
    {


        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {
       

            $param = $this->input->get();

            $paramGetAllEntradas = [];


            if($param['dtInicial'] == '' || $param['dtFinal']== ''){
             
                if($param['fornecedor_id'] == 0){ // Todos os fornecedores


                    $paramGetAllEntradas = [
                        'estoque_entradas.franquia' => $_SESSION['franquia'],
                        'estoque_entradas.filial_id' => $_SESSION['idFilial'],
                    ];


                } else { // fornecedor selecionado

                    $paramGetAllEntradas = [
                        'estoque_entradas.franquia' => $_SESSION['franquia'],
                        'estoque_entradas.filial_id' => $_SESSION['idFilial'],
                        'estoque_entradas.fornecedor_id'=>$param['fornecedor_id'],
                    ];

                }
            } else {

                if($param['fornecedor_id'] == 0){ // todos os fornecedores

                    $paramGetAllEntradas = [
                        'estoque_entradas.franquia'  => $_SESSION['franquia'],
                        'estoque_entradas.filial_id' => $_SESSION['idFilial'],
                        'SUBSTR(estoque_entradas.dt_emissao,1,10) >= '=>$param['dtInicial'],
                        'SUBSTR(estoque_entradas.dt_emissao,1,10) <= '=>$param['dtFinal'],
                    ];


                } else { //fornecedor selecionado


                    $paramGetAllEntradas = [
                        'estoque_entradas.franquia'  => $_SESSION['franquia'],
                        'estoque_entradas.filial_id' => $_SESSION['idFilial'],
                        'estoque_entradas.fornecedor_id'=>$param['fornecedor_id'],
                        'SUBSTR(estoque_entradas.dt_emissao,1,10) >= '=>$param['dtInicial'],
                        'SUBSTR(estoque_entradas.dt_emissao,1,10) <= '=>$param['dtFinal'],
                    ];

                }
               
            }


           $entradas = $this->entradas_model->get_all_entradas($paramGetAllEntradas);


           $ultCompra = '';
           $count = 0;
           $vlrTotal = 0;

           if($entradas){

                

                foreach($entradas as $ln){

                    $ultCompra = formata_data_banco_sem_hora($ln->dt_emissao);
                    $vlrTotal += $ln->valor; 
                    

                    $data[] = [
                    'num_nfe'        => $ln->id,
                    'tipo_entrada'   => $ln->tipo_entrada,
                    'dt_emissao'     => formata_data_banco_sem_hora($ln->dt_emissao),
                    'dt_lcto'        => formata_data_banco_sem_hora($ln->dt_lcto),
                    'razao'          => $ln->fornecedor_razao,
                    'valor'  => number_format($ln->valor,2),
                    'acoes'          => 
                        "<button title='Visualizar Produtos da Entrada' class='btn-pesq-produtos-entradas btn btn-sm btn-success' value='$ln->controle'><i class='far fa-clipboard'></i></button>
                         <button title='Adicionar Produtos da Entrada' class='btn-pesq-add-prod-nfe btn btn-sm btn-warning' value='$ln->controle'><i class='fas fa-folder-plus'></i></button>
                         <button title='Remover Entrada' class='btn-del-entrada btn btn-sm btn-danger' value='$ln->controle'><i class='fas fa-trash-alt'></i></button>
                         <button title='Chave de Acesso' class='btn-chave btn btn-sm btn-dark' value='$ln->chave'><i class='fas fa-key'></i></button>"
                    ];
                }

                $count = count($entradas);


            } else {

                $data[] = [
                    'num_nfe'        => '',
                    'tipo_entrada'   => '',
                    'dt_emissao'     => '',
                    'dt_lcto'        => '',
                    'razao'          => '',
                    'valor'          => '',
                    'acoes'          => ''
                       
                ]; 
            }

     
             $retorno = [
                 'data' => $data,
                 'qtdeCompras' => $count,
                 'ultCompra'   => $ultCompra,
                 'totalCompras' => number_format($vlrTotal,2),
                 'script'       => $paramGetAllEntradas 

             ];

            echo json_encode($retorno);
        }    
        
     
        
     
    }

    public function buscar_prod_entrada()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

                $controle = $this->input->get('controle');


                $entrada = $this->core_model->get_by_id('estoque_entradas',array('controle'=>$controle));


                $query = $this->core_model->get_all_order('estoque_ent_itens', array(
                    'franquia' => $entrada->franquia,
                    'filial_id' => $entrada->filial_id,
                    'id_entrada' => $entrada->id,
                    'fornecedor_id' => $entrada->fornecedor_id
                ), 'controle');

                if ($query) {


                    foreach($query as $ln){
    
                        $data[] = [
                            'prod_id'         => $ln->prod_id,
                            'prod_descr'      => $ln->prod_descr,
                            'preco_compras'        => number_format($ln->preco_c,2),
                            'preco_vv'        => number_format($ln->preco_vv,2),
                            'preco_vp'        => number_format($ln->preco_vp,2),
                            'preco_va'        => number_format($ln->preco_va,2),
                            'qtde'            => number_format($ln->qtde,0),
                            'lucro'            => number_format($ln->lucro_unit,2),
                            'acoes'          => 
                                "<button title='Remover Produto Entrada' class='btn-remove btn btn-sm btn-danger' value='$ln->controle'><i class='fas fa-trash-alt'></i></button>
                                 <button title='Imprimir Etiqueta' class='btn-etiqueta btn btn-sm btn-dark' value='$ln->prod_id'><i class='fas fa-print'></i></button>",
                        ];    

                    }

                    $dados = [
                        'data' => $data
                    ];

                    echo json_encode($dados);
                } else {

                    $dados = [
                        'data' =>  ''
                    ];

                    echo json_encode($dados);
                }
            
        }
    }

    public function del_prod_entrada($controle = NULL)
    {

        if ($controle != '') {

            //retira o produto do estoque
            $prod_entrada = $this->core_model->get_by_id('estoque_ent_itens', array('controle' => $controle));

            $est_atual = $this->core_model->get_by_id('estoque', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'prod_id' => $prod_entrada->prod_id));

            if ($est_atual) {

                $est_novo = $est_atual->qtde - $prod_entrada->qtde;

                $data['qtde'] = $est_novo;

                $data = html_escape($data);

                $this->core_model->update('estoque', $data, array('controle' => $est_atual->controle));
            };

            $this->core_model->delete('estoque_ent_itens', array('controle' => $controle));
        }
    }

    public function del_entrada()
    {
      
        $controle = $this->input->POST('controle');

        if ($controle) {

            $entrada = $this->core_model->get_by_id('estoque_entradas', array('controle' => $controle));

            $entrada_itens = $this->core_model->get_all('estoque_ent_itens', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'fornecedor_id' => $entrada->fornecedor_id,
                'id_entrada' => $entrada->id
            ));

            if ($entrada_itens) {

                foreach ($entrada_itens as $item) {

                    $this->del_prod_entrada($item->controle, $item->qtde);
                }
            }

            $this->core_model->delete('estoque_entradas', array('controle' => $controle));
        }

        $a = [
            'tem_erro' => false
        ];
        echo json_encode($a);
    }
}
