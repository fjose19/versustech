<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Ajax extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }
        
    }
    
    
    public function index() {

        redirect('/');
    
    }

    public function estadd(){

        // Teste
        /*
            $prod_id  = $this->input->post('prod_id');
            $prod_cod_barra = $this->input->post('prod_cod_barra');
            $qtde = $this->input->post('qtde');
            
            $data = elements(
                        array(
                            'franquia'=>$_SESSION['franquia'],
                            'filial_id'=>$_SESSION['idFilial'],
                            'prod_id' => $prod_id,
                            'prod_cod_barra' =>$prod_cod_barra,
                            'qtde'=>$qtde
                        )
                );

                $data = html_escape($data);

            $this->core_model->insert('estoque', $data);
            
            $query = $this->core_model->get_by_id('estoque',array('franquia'=>$_SESSION['franquia'],'prod_id'=>$prod_id));
                      
                        $saida[] = array(
                            'prod_id' => $query->prod_id,
                            'prod_cod_barra'=> $query->prod_cod_barra,
                        );
                        
                        echo json_encode($saida);

*/
    }    

    public function produtos(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
            $tipo  = $this->input->post('tipo_pesq');
            $busca = $this->input->post('pesq');
            $itens_balanca = $this->input->post('itens_balanca');
            $itens_fornecedor = $this->input->post('itens_fornecedor');
            
                // código do produto
                if($tipo == 1){ 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial'],
                             
                        ));
    
                    } else {
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_id'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial']
                        ));
    
                    }
                    
                    
                    if($query){ 
                        
                         $preco_c = 0;
                         $preco_vv = 0;
                         $preco_vp = 0;
                         $preco_va = 0;
                         $preco_compras = 0;
                         $qtde_atacado = 0;
                         $lucro_unit = 0;
                         $desconto_maximo = 0;
                        
                        if(!is_null($query->preco_c)){$preco_c = $query->preco_c;};
                        if(!is_null($query->preco_compras)){$preco_compras = $query->preco_compras;};
                        if(!is_null($query->preco_vv)){$preco_vv = $query->preco_vv;};
                        if(!is_null($query->preco_vp)){$preco_vp = $query->preco_vp;};
                        if(!is_null($query->preco_va)){$preco_va = $query->preco_va;};
                        if(!is_null($query->qtde_atacado)){$qtde_atacado = $query->qtde_atacado;};
                        if(!is_null($query->lucro_unit)){$lucro_unit = $query->lucro_unit;};
                        if(!is_null($query->desconto_maximo)){$desconto_maximo = $query->desconto_maximo;};
                      
                        $saida[] = array(
                            'prod_id' => $query->prod_id,
                            'prod_cod_barra'=> $query->prod_cod_barra,
                            'prod_und' => $query->prod_und_varejo,
                            'prod_descr' => $query->prod_descr,
                            'prod_grupo_id' => $query->prod_grupo_id,
                            'prod_marca_id' => $query->prod_marca_id,
                            'qtde' => $query->qtde,
                            'preco_c' => $preco_c,
                            'preco_compras' => $preco_compras,
                            'preco_vv' => $preco_vv,
                            'preco_vp' => $preco_vp,
                            'preco_va' => $preco_va,
                            'qtde_atacado' => $qtde_atacado,
                            'lucro_unit' => $lucro_unit,
                            'vende_sem_estoque' =>$query->vende_sem_estoque,
                            'permite_desconto' => $query->permite_desconto,
                            'desconto_maximo'  => $query->desconto_maximo
                        );
                       
                    } else {
                         
                        $saida[] = array(
                            'prod_id' => 0,
                            'prod_cod_barra'=> 0,
                            'prod_descr' => 'Produto não Encontrado',
                            'prod_und' => '',
                            'prod_grupo_id' => 0,
                            'prod_marca_id' => 0,
                            'qtde' => 0,
                            'preco_c' => 0,
                            'preco_compras' => 0,
                            'preco_vv' => 0,
                            'preco_vp' => 0,
                            'preco_va' => 0,
                            'qtde_atacado' => 0,
                            'lucro_unit' => 0,
                            'permite_desconto' => 'N',
                            'desconto_maximo'  => 0

                         );
                        
                    }

                    $aRetorno = [
                        'data' => $saida
                    ];

                    echo json_encode($aRetorno);

                    
                    
                };
                
                // código de barras
                if($tipo == 2){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial'],
                            
                        ));
    
                    } else {
                        if($itens_fornecedor == 1){
                            $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_fornecedor'=>$busca,
                                'produtos.filial_id'=>$_SESSION['idFilial']
                            ));
                        
                        } else {
                            $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_cod_barra'=>$busca,
                                'produtos.filial_id'=>$_SESSION['idFilial']
                            ));
            
                        }
                        
                    }
                    
                    if($query){
                      
                        $saida[] = array(
                            'prod_id' => $query->prod_id,
                            'prod_cod_barra'=> $query->prod_cod_barra,
                            'prod_und' => $query->prod_und_varejo,
                            'prod_descr' => $query->prod_descr,
                            'prod_grupo_id' => $query->prod_grupo_id,
                            'prod_marca_id' => $query->prod_marca_id,
                            'qtde' => $query->qtde,
                            'preco_c' => $query->preco_c,
                            'preco_compras' => $query->preco_compras,
                            'lucro_unit' => $query->lucro_unit,
                            'preco_vv' => $query->preco_vv,
                            'preco_vp' => $query->preco_vp,
                            'preco_va' => $query->preco_va,
                            'qtde_atacado' => $query->qtde_atacado,
                            'vende_sem_estoque' => $query->vende_sem_estoque,
                            'permite_desconto'  => $query->permite_desconto,
                            'desconto_maximo'   => $query->desconto_maximo
                        );
                        
                        
                    } else {
                         
                        $saida[] = array(
                            'prod_id' => 0,
                            'prod_cod_barra'=> 0,
                            'prod_descr' => 'Produto não Encontrado',
                            'prod_und' => '',
                            'prod_grupo_id' => 0,
                            'prod_marca_id' => 0,
                            'qtde' => 0,
                            'preco_c' => 0,
                            'preco_compras' => 0,
                            'preco_vv' => 0,
                            'preco_vp' => 0,
                            'preco_va' => 0,
                            'qtde_atacado' => 0,
                            'lucro_unit' => 0,
                            'vende_sem_estoque' => 'N',
                            'permite_desconto'  => 'N',
                            'desconto_maximo'   => '0'

                         );
                        
                    }

                    $aRetorno = [
                       'data' => $saida    
                    ];

                    echo json_encode($aRetorno);
                    
                };
                
                // Descrição do Produto
                if($tipo == 3){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->ajax_busca_produtos($busca, $itens_balanca);
                    } else {
                        $query = $this->core_model->ajax_busca_produtos($busca);
                    }
                   

                    echo json_encode($query);
                       
                };


                
        }
        
    }
  
    public function produtosV2(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
            $tipo  = $this->input->get('tipo_pesq');
            $busca = $this->input->get('pesq');
            $itens_balanca = 0;
            
                // código do produto
                if($tipo == 1){ 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial'],
                            
                        ));
     
                    } else {
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_id'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial']
                        ));
    
                    }
                    
                    
                    if($query){ 
                        
                         $preco_c = 0;
                         $preco_vv = 0;
                         $preco_vp = 0;
                         $preco_va = 0;
                         $preco_compras = 0;
                         $qtde_atacado = 0;
                         $lucro_unit = 0;
                         $desconto_maximo = 0;
                        
                        if(!is_null($query->preco_c)){$preco_c = $query->preco_c;};
                        if(!is_null($query->preco_compras)){$preco_compras = $query->preco_compras;};
                        if(!is_null($query->preco_vv)){$preco_vv = $query->preco_vv;};
                        if(!is_null($query->preco_vp)){$preco_vp = $query->preco_vp;};
                        if(!is_null($query->preco_va)){$preco_va = $query->preco_va;};
                        if(!is_null($query->qtde_atacado)){$qtde_atacado = $query->qtde_atacado;};
                        if(!is_null($query->lucro_unit)){$lucro_unit = $query->lucro_unit;};
                        if(!is_null($query->desconto_maximo)){$desconto_maximo = $query->desconto_maximo;};
                      
                        $saida[] = [
                                'prod_id' => $query->prod_id,
                                'prod_cod_barra'=> $query->prod_cod_barra,
                                'prod_descr' => $query->prod_descr,
                                'prod_und' => $query->prod_und_varejo,
                                'qtde' => $query->qtde,
                                'prod_sessao' => $query->prod_sessao,
                                'preco_vv' => number_format($preco_vv,2),
                //                'preco_vp' => number_format($preco_vp,2),
                                'preco_va' => number_format($preco_va,2),
                                'permite_desconto' => $query->permite_desconto,
                                'desconto_maximo'  => $query->desconto_maximo,
                                'acoes' => '
                            
                                  <button title="Adicionar Produto a Venda" class="btn-pesq-add-prod btn btn-sm btn-success" value="'.$query->prod_id.'"><i class="fas fa-plus-circle"></i></button>
                                  <button title="Estoque" class="btn-pesq-est-prod btn btn-sm btn-secondary" value="'.$query->prod_id.'"><i class="fas fa-layer-group"></i></button></td>

                                '
            
                        ];
            
                       
                    } else {
                         
                        $saida[] = [];
                    
                    }

                    $aRetorno = [
                        'data' => $saida
                    ];

                    echo json_encode($aRetorno);

                    
                    
                };
                
                // código de barras
                if($tipo == 2){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial'],
                            
                        ));
    
                    } else {
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial']
                        ));
    
                    }
                    
                    if($query){
                      
                        
                            $saida[] = [
                                'prod_id' => $query->prod_id,
                                'prod_cod_barra'=> $query->prod_cod_barra,
                                'prod_descr' => $query->prod_descr,
                                'prod_und' => $query->prod_und_varejo,
                                'qtde' => $query->qtde,
                                'prod_sessao' => $query->prod_sessao,
                                'preco_vv' => number_format($query->preco_vv,2),
                                 // 'preco_vp' => number_format($query->preco_vp,2),
                                 'preco_va' => number_format($query->preco_va,2),
                                 'permite_desconto' => $query->permite_desconto,
                                 'desconto_maximo'  => $query->desconto_maximo,
                                'acoes' => '
                            
                                  <button title="Adicionar Produto a Venda" class="btn-pesq-add-prod btn btn-sm btn-success" value="'.$query->prod_id.'"><i class="fas fa-plus-circle"></i></button>
                                  <button title="Estoque" class="btn-pesq-est-prod btn btn-sm btn-secondary" value="'.$query->prod_id.'"><i class="fas fa-layer-group"></i></button></td>

                            
                                '
            
                            ];
                                        
                        
                    } else {
                         
                        $saida[] = [];
                        
                    }

                    $aRetorno = [
                       'data' => $saida    
                    ];

                    echo json_encode($aRetorno);
                    
                };
                
                // Descrição do Produto
                if($tipo == 3){
                 
                    if($itens_balanca == 1){
                        $aQuery = $this->core_model->ajax_busca_produtos($busca, $itens_balanca);
                        
                        if($aQuery){
                           foreach($aQuery as $query){
                        
                            $saida[] = [
                                'prod_id' => $query->prod_id,
                                'prod_cod_barra'=> $query->prod_cod_barra,
                                'prod_descr' => $query->prod_descr,
                                'prod_und' => $query->prod_und_varejo,
                                'qtde' => $query->qtde,
                                'prod_sessao' => $query->prod_sessao,
                                'preco_vv' => number_format($query->preco_vv,2),
                              //  'preco_vp' => number_format($query->preco_vp,2),
                                'preco_va' => number_format($query->preco_va,2),
                                'permite_desconto' => $query->permite_desconto,
                                'desconto_maximo'  => $query->desconto_maximo,
                                'acoes' => '
                            
                                  <button title="Adicionar Produto a Venda" class="btn-pesq-add-prod btn btn-sm btn-success" value="'.$query->prod_id.'"><i class="fas fa-plus-circle"></i></button>
                                  <button title="Estoque" class="btn-pesq-est-prod btn btn-sm btn-secondary" value="'.$query->prod_id.'"><i class="fas fa-layer-group"></i></button></td>

                                '
                            ];
                            
                           }    
                        } else {
                            
                            $saida[] = [];
                            
                        }
                        
                    } else {
                        
                        if($busca){
                          $aQuery = $this->core_model->ajax_busca_produtos($busca);
                        } else {
                          $aQuery = $this->core_model->ajax_produtos_all();
                         
                        }
                 
                        if($aQuery){
                           foreach($aQuery as $query){
                        
                            $saida[] = [
                                'prod_id' => $query->prod_id,
                                'prod_cod_barra'=> $query->prod_cod_barra,
                                'prod_descr' => $query->prod_descr,
                                'prod_und' => $query->prod_und_varejo,
                                'qtde' => $query->qtde,
                                'prod_sessao' => $query->prod_sessao,
                                'preco_vv' => number_format($query->preco_vv,2),
                                // 'preco_vp' => number_format($query->preco_vp,2),
                                'preco_va' => number_format($query->preco_va,2),
                                'permite_desconto' => $query->permite_desconto,
                                'desconto_maximo'  => $query->desconto_maximo,
                                'acoes' => '
                            
                                  <button title="Adicionar Produto a Venda" class="btn-pesq-add-prod btn btn-sm btn-success" value="'.$query->prod_id.'"><i class="fas fa-plus-circle"></i></button>
                                  <button title="Estoque" class="btn-pesq-est-prod btn btn-sm btn-secondary" value="'.$query->prod_id.'"><i class="fas fa-layer-group"></i></button></td>

                            
                                '
            
                            ];
                            
                           }    
                        } else {
                            
                            $saida[] = [];
                            
                        }
                        
                        
                        
                        
                    }
                   

                    $aRetorno = [
                       'data' => $saida    
                    ];

                    echo json_encode($aRetorno);
                       
                };
                
                  // código de Fornecedor
                if($tipo == 4){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_fornecedor'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial'],
                            
                        ));
    
                    } else {
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_fornecedor'=>$busca,
                            'produtos.filial_id'=>$_SESSION['idFilial']
                        ));
    
                    }
                    
                    if($query){
                      
                        
                            $saida[] = [
                                'prod_id' => $query->prod_id,
                                'prod_cod_barra'=> $query->prod_cod_barra,
                                'prod_descr' => $query->prod_descr,
                                'prod_und' => $query->prod_und_varejo,
                                'qtde' => $query->qtde,
                                'prod_sessao' => $query->prod_sessao,
                                'preco_vv' => number_format($query->preco_vv,2),
                                'preco_va' => number_format($query->preco_va,2),
                               // 'preco_vp' => number_format($query->preco_vp,2),
                                'permite_desconto' => $query->permite_desconto,
                                'desconto_maximo'  => $query->desconto_maximo,
                                'acoes' => '
                            
                                  <button title="Adicionar Produto a Venda" class="btn-pesq-add-prod btn btn-sm btn-success" value="'.$query->prod_id.'"><i class="fas fa-plus-circle"></i></button>
                                  <button title="Estoque" class="btn-pesq-est-prod btn btn-sm btn-secondary" value="'.$query->prod_id.'"><i class="fas fa-layer-group"></i></button></td>

                            
                                '
            
                            ];
                                        
                        
                    } else {
                         
                        $saida[] = [];
                        
                    }

                    $aRetorno = [
                       'data' => $saida    
                    ];

                    echo json_encode($aRetorno);
                    
                };
                


        }        
        
        
    }

    public function pesq_produtos(){
  
                
            $tipo  = $this->input->get('tipo_pesq');
            $busca = $this->input->get('pesq');
            $itens_balanca = $this->input->get('itens_balanca');
            $itens_fornecedor = $this->input->get('itens_fornecedor');
            
                // código do produto
                if($tipo == 1){ 
 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id' => $_SESSION['idFilial'],
                            'produtos.prod_usa_balanca' => 'S'            
                        ));
    
                    } else {
                        
                        
                        if($itens_fornecedor != 1){
                            if($busca != ''){
                            
                               $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_id'=>$busca,
                                'produtos.filial_id' => $_SESSION['idFilial']
                            
                               ));
                                
                            } else {
                                
                                $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.filial_id' => $_SESSION['idFilial']
                            
                                ));
                                
                                
                            }
                            
                        } else {
                            
                            
                            if($busca != ''){
                            
                               $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_fornecedor'=>$busca,
                                'produtos.filial_id' => $_SESSION['idFilial']
                            
                               ));
                                
                            } else {
                                
                                $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.filial_id' => $_SESSION['idFilial']
                            
                                ));
                                
                                
                            }
                            
                            
                        }
                        
                        
    
                    }
                   
                    if($query){

                            $preco_vv = 0;
                            $preco_vp = 0;
                            $preco_va = 0;
                           
                           if(!is_null($query->preco_vv)){$preco_vv = $query->preco_vv;};
                           if(!is_null($query->preco_vp)){$preco_vp = $query->preco_vp;};
                           if(!is_null($query->preco_va)){$preco_va = $query->preco_va;};

                           $saida[] = [
                               $query->prod_id,
                               $query->prod_cod_barra,
                               $query->prod_descr,
                               $query->qtde,
                               number_format($preco_vv,2),
                               number_format($preco_va,2),
                               'btn'
                           ];

                    } else {
                        $saida[] = [];
                    }

                    $dados = [
                        'data' => $saida
                    ];
            
                    echo json_encode($dados);
                   
                };
                
                // código de barras
                if($tipo == 2){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_cod_barra'=>$busca,
                            'produtos.filial_id'=> $_SESSION['idFilial'],
                            'produtos.usa_prod_balanca' => 'S'
                        ));
                    } else {

                        if($itens_fornecedor == 1){
                            $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_fornecedor'=>$busca,
                                'produtos.filial_id'=> $_SESSION['idFilial']
                            ));
                        
                        } else {
                        
                            $query = $this->core_model->prod_id_ajax(array(
                                'produtos.franquia'=>$_SESSION['franquia'],
                                'produtos.prod_cod_barra'=>$busca,
                                'produtos.filial_id'=> $_SESSION['idFilial']
                            ));

                            
                        }
                        
                    }

                  

                    if($query){

                            $preco_vv = 0;
                            $preco_vp = 0;
                            $preco_va = 0;
                           
                           if(!is_null($query->preco_vv)){$preco_vv = $query->preco_vv;};
                           if(!is_null($query->preco_vp)){$preco_vp = $query->preco_vp;};
                           if(!is_null($query->preco_va)){$preco_va = $query->preco_va;};

                           $saida[] = [
                            $query->prod_id,
                            $query->prod_cod_barra,
                            $query->prod_descr,
                            $query->qtde,
                            number_format($preco_vv,2),
                            number_format($preco_va,2),
                            'btn' 
                               
                        ];
                      
                       
                    } else {
                         
                        $saida[] = [];
                    }

                    $dados = [
                        'data' => $saida
                    ];

                    echo json_encode($dados);
                    
                };
                
                // Descrição do Produto
                if($tipo == 3){
                    
                    if($busca){
   
                       $query = $this->core_model->ajax_busca_produtos($busca, $itens_balanca, $itens_fornecedor);
    
                    } else {
   
                       $query = $this->core_model->ajax_produtos_all();
   
                        
                    }
                 
                    
                    if($query){
                      
                        
                        foreach($query as $qry){
                           
                            $preco_vv = 0;
                            $preco_vp = 0;
                            $preco_va = 0;
                           
                           if(!is_null($qry->preco_vv)){$preco_vv = $qry->preco_vv;};
                           if(!is_null($qry->preco_vp)){$preco_vp = $qry->preco_vp;};
                           if(!is_null($qry->preco_va)){$preco_va = $qry->preco_va;};

                           $saida[] = [
                            $qry->prod_id,
                            $qry->prod_cod_barra,
                            $qry->prod_descr,
                            $qry->qtde,
                            number_format($preco_vv,2),
                            number_format($preco_va,2),
                             
                                         "<button type ='button' 
                                                  title='Adicionar Produto' 
                                                  class='btn-pesq-add-prod btn btn-sm btn-success' value=".$qry->prod_id.">
                                                  <i class='fas fa-plus-circle'></i>
                                                  &nbsp;Adicionar&nbsp;
                                         </button>"
                            
                            ];
                        }
                      
                    } else {
                         
                        $saida[] = [];
                    }

                    $dados = [
                        'data' => $saida
                    ];
            
                    echo json_encode($dados);
                    
                };

               // código de Fornecedor
                if($tipo == 4){
                 
                    if($itens_balanca == 1){
                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_fornecedor'=>$busca,
                            'produtos.filial_id'=> $_SESSION['idFilial'],
                            'produtos.usa_prod_balanca' => 'S'
                        ));
                    } else {

                        $query = $this->core_model->prod_id_ajax(array(
                            'produtos.franquia'=>$_SESSION['franquia'],
                            'produtos.prod_fornecedor'=>$busca,
                            'produtos.filial_id'=> $_SESSION['idFilial']
                        ));

                    }

                  

                    if($query){

                            $preco_vv = 0;
                            $preco_vp = 0;
                            $preco_va = 0;
                           
                           if(!is_null($query->preco_vv)){$preco_vv = $query->preco_vv;};
                           if(!is_null($query->preco_vp)){$preco_vp = $query->preco_vp;};
                           if(!is_null($query->preco_va)){$preco_va = $query->preco_va;};

                           $saida[] = [
                            $query->prod_id,
                            $query->prod_cod_barra,
                            $query->prod_descr,
                            $query->qtde,
                            number_format($preco_vv,2),
                            number_format($preco_va,2),
                            'btn' 
                               
                        ];
                      
                       
                    } else {
                         
                        $saida[] = [];
                    }

                    $dados = [
                        'data' => $saida
                    ];

                    echo json_encode($dados);
                    
                };
        
    }
    
    public function segmento(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
           
                    
                    $query = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

                    if($query){
                      
                        $saida[] = array(
                            'segmento' => $query->segmento,
                        );
                        
                        echo json_encode($saida);
                       
                    } else {
                        $saida[] = array(
                            'segmento' => 'ERRO',
                         );
                        
                        echo json_encode($saida);
                    }
           
        }
    }
    
    
    public function produtos_grupo(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
            $busca = $this->input->post('pesq');
                    
                    $query = $this->core_model->get_by_id('grupos_produtos', array('franquia'=>$_SESSION['franquia'],'grupo_prod_id'=>$busca));

                    if($query){
                      
                        $saida[] = array(
                            'grupo_prod_id' => $query->grupo_prod_id,
                            'grupo_prod_nome'=> $query->grupo_prod_nome,
                            'grupo_prod_ncm' => $query->grupo_prod_ncm,
                            'grupo_prod_cfop' => $query->grupo_prod_cfop,
                            'grupo_prod_aliq_cofins' => $query->grupo_prod_aliq_cofins,
                            'grupo_prod_cofins' => $query->grupo_prod_cofins,
                            'grupo_prod_aliq_pis' => $query->grupo_prod_aliq_pis,
                            'grupo_prod_pis' => $query->grupo_prod_pis,
                            'grupo_prod_aliq_ipi' => $query->grupo_prod_aliq_ipi,
                            'grupo_prod_ipi' => $query->grupo_prod_ipi,
                            'grupo_prod_aliq_icms' => $query->grupo_prod_aliq_icms,
                            'grupo_prod_icms' => $query->grupo_prod_icms,
                        );
                        
                        
                        echo json_encode($saida);

                       
                    } else {
                         
                        $saida[] = array(
                            'grupo_prod_id' => 0,
                            'grupo_prod_nome'=> 'Grupo não Encontrado',
                            'grupo_prod_ncm' => '00000000',
                            'grupo_prod_cfop' => '5102',
                            'grupo_prod_aliq_cofins' => 0,
                            'grupo_prod_cofins' => '0',
                            'grupo_prod_aliq_pis' => 0,
                            'grupo_prod_pis' => '0',
                            'grupo_prod_aliq_ipi' => 0,
                            'grupo_prod_ipi' => '0',
                            'grupo_prod_aliq_icms' => 0,
                            'grupo_prod_icms' => '0'

                         );
                        
                        echo json_encode($saida);
                    }
           
        }
        
    }
    
    public function produtos_subgrupo(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
            $busca = $this->input->post('pesq');
                    
                    $query = $this->core_model->get_by_id('subgrupo_produtos', array('franquia'=>$_SESSION['franquia'],'subgrupo_id'=>$busca));

                    if($query){
                      
                        $saida[] = array(
                            'subgrupo_id' => $query->subgrupo_id,
                            'subgrupo_descr'=> $query->subgrupo_descr,
                            'grupo_id' => $query->grupo_id,
                    
                        );
                        
                        echo json_encode($saida);
                       
                    } else {
                         
                        $saida[] = array(
                            'subgrupo_id' => 0,
                            'subgrupo_descr'=> 'Grupo não Encontrado',
                            'grupo_pid' => 0,
                         );
                        
                        echo json_encode($saida);
                    }
           
        }
        
    }
    
    public function produtos_retorno(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
                
            $busca = $this->input->post('pesq');
                    
                    $query = $this->core_model->get_by_id('produtos', array('franquia'=>$_SESSION['franquia'],'prod_descr'=>$busca));

                    if($query){
                      
                        $saida[] = array(
                            'prod_id' => $query->prod_id,
                            'prod_cod_barra'=> $query->prod_cod_barra,
 
                        );
                        
                        
                        echo json_encode($saida);

                       
                    } else {
                         
                        $saida[] = array(
                            'prod_id' => 0,
                            'prod_cod_barra'=> '',
                         );
                        
                        echo json_encode($saida);
                    }
           
        }
        
    }
    
    public function servicos(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
            
            $busca = $this->input->post('term');
            $data['response'] = 'false';
            $query = $this->core_model->auto_complete_servicos($busca);
            
            if($query){
              $data['response'] = 'true';
              $data['message'] = array();
              
              foreach ($query as $row){
                $data['message'][] = array(
                    'id' =>$row->servico_id,
                    'value' =>$row->servico_descricao,
                    'servico_preco' =>$row->servico_preco
                );    
                
                echo json_encode($data);
                
              }                  
              
            } else {
                
              echo json_encode($data);
                
            };
            
        };
        
    }

}   
