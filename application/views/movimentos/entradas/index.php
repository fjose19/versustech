

<div class="container">


    <div style=" width: 100%; margin-left: 0%; margin-top:17%">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')): ?>      

                <div class="row">
                    <div class="col-md-12">

                        <div class="alert alert-sucess alert-dismissible fade show" role="alert">
                            <strong><i class="far fa-smile-wink"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      


            <?php if ($message = $this->session->flashdata('error')): ?>      

                <div class="row" >
                    <div class="col-md-12">

                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      

            <!-- DataTales Example -->
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center;" >


                  
                    <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                        <strong style="text-align: center; font-size: x-large">COMPRAS & ENTRADAS</strong><br>
                        <strong style="text-align: center; font-size: 15px">Gerenciamento de Notas Fiscais e Pedidos de Compras</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <a title="Digitar Nota Fiscal de Compras" href="<?php echo base_url('entradas/entradamanual'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Digitar NFe Compras</a>&nbsp;
                        <a title="Receber XML NFe Compras" href="<?php echo base_url('entradas/receberxml'); ?>" class="btn btn-sm btn-primary"><i class="fas fa-align-center"></i>&nbsp;&nbsp;Receber XML NFe Compras</a>&nbsp;
                    </div>

                    <div class="form-group row mt-2 pl-3 pr-3">

                        <div class="col-md-3">
                            <h3>Pesquisar NFe&nbsp;&nbsp;<i class="fas fa-arrow-right"></i></h3>

                        </div>
                        <div class="col-md-9" >

                            <div class="row">
                                <div class="col-md-3">
                                    <input type="date" class="form-control form-control-sm mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dt_inicial_nfe" id="dt_inicial_nfe">
                                </div>
                                <div class="col-md-3">
                                    <input type="date" class="form-control form-control-sm mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dt_final_nfe" id="dt_final_nfe">
                                </div>
                                <div class="col-md-4">
                                    <select class="custom-select mt-1" name="fornecedor_id" id="fornecedor_id" style="font-weight: bold">
                                        <option style="font-weight: bold" value="0"></option>
                                        
                                        <?php foreach ($fornecedores as $fornecedor): ?>
                                            <option style="font-weight: bold" value="<?php echo $fornecedor->fornecedor_id ;?>"><?php echo $fornecedor->fornecedor_cnpj ;?> - <?php echo $fornecedor->fornecedor_razao ;?> </option>
                                        <?php endforeach; ;?>
                                    </select> 
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success btn-sm centered mt-1" value="pronto" id="btn-buscar-nfe"><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar</button>
                                </div>

                            </div>

                        </div>


                    </div>

                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                            <table width="100%" cellspacing="0" id="tabela_entradas_estoque" class="dataTable">
                                <thead style="background-color: #009999; color: #fffafa">
                                    <tr>
                                        <th>Num. Doc</th>
                                        <th>Tipo Entrada</th>
                                        <th>Emissão</th>
                                        <th>Recebimento</th>
                                        <th>Emitente</th>
                                        <th>Valor</th>
                                        <th class='text-sm-right, text-center'>Ações</th>
                                    </tr>
                                </thead>

                                <tbody id="dados_tabela_entrada_estoque">
                                </tbody>
                                        
                            </table>
                        </div> 
                        
                        
                        <div class="row pl-2 pr-2">
                <div class="col-md-4">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Quant. Compras</strong><br>
                        </div>

                        <input type="text" id="lbl-qtdeCompras" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>


                </div>

                <div class="col-md-4">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Total Compras</strong><br>
                        </div>

                        <input type="text" id="lbl-totalCompras" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>

                </div>

                <div class="col-md-4">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Ultima Compra</strong><br>
                        </div>

                        <input type="text" id="lbl-ultCompra" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>
                </div>
               
            </div>



            </div>

        </div>     
    </div>



    <div class="modal fade" id="modal-etiquetas" tabindex="-1" aria-width aria-labelledby="modalEtiquetas" aria-hidden="true">
        <div class="modal-dialog modal-open modal-dialog-centered"  role="document" >
            <div class="modal-content" >
                <p align="Center"><strong style="font-size: x-large">Imprimir Etiquetas do Produto</strong><br                           
               
                    <strong>Selecione o Tipo da Etiqueta</strong>
                    <select id="select-tpEtiqueta" class="custom-select" style="width:70%">
                        <option value="0"></option>
                        <option value="1">Varejo e Atacado</option>
                        <option value="2">Varejo</option>
                        <option value="4">Promoção</option>
                    </select>
                </p>

                <div class="modal-footer">
                   <button type="button" class="btn btn-success" id="btn-imprimir-etiqueta">Imprimir</button>
                   <button type="button" class="btn btn-secondary" id="close-modalEtiquetas">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-chave" tabindex="-1" aria-width aria-labelledby="modal-chave" aria-hidden="true">
        <div class="modal-dialog modal-open modal-dialog-centered"  role="document" >
            <div class="modal-content" >


                <div class="container shadow p-2">
                        <div class="text-center " style="font-size: x-large">
                        
                            <strong >Chave de Acesso da NFe</strong>                          
                            
                        </div>
                        <div class="row">

                            <div class="col-lg-12">
                                <input type="text" id="chave" style="width:100%; font-weight: bold; border:none; text-align:center" readonly="true">
                            </div>

                        </div>


                </div>

                <div class="modal-footer">
                   <button type="button" class="btn btn-secondary" id="closeModal-chave">Fechar</button>
                </div>
            </div>
        </div>
    </div>



</div>    



    <!-- modal  Apagar entrada-->
    <div class="modal fade" style="background-color: darkgray" id="modalApagarEntrada" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Apagando Registro de Entradas</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                    <button type="button" class="btn btn-danger btn-sm" id="btn-remover-entrada">Sim</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pesquisa de Produtos da entrada -->
    <div class="modal fade centered" id="modal-pesq-prod-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                                    
                <p align="center"> <strong style="font-size: x-large">Produtos Lançados na Nota</strong></p>               
                                    
                    <!-- pesq. procedimentos -->                                
                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                        <table  width="100%" cellspacing="0"id="produtos_adicionados" class="dataTable">
                                <thead>
                                    <tr>
                                        <th style="background-color:  #fff; color: #fff;" colspan="3">&nbsp;</th>
                                        <th style="background-color: #003399; color: #fff; text-align:center" colspan="5">Preços</th>
                                        <th style="background-color: #fff; color: #fff;">&nbsp;</th>
                                        
                                    </tr>
                                    <tr>
                                        <th style="background-color: #003399; color: #fff;">Código</th>
                                        <th style="background-color: #003399; color: #fff;">Nome do Produto</th>
                                        <th style="background-color: #003399; color: #fff;">Estoque</th>
                                        <th style="background-color: #003399; color: #fff;">Compra</th>
                                        <th style="background-color: #003399; color: #fff;">Vista</th>
                                        <th style="background-color: #003399; color: #fff;">Prazo</th>
                                        <th style="background-color: #003399; color: #fff;">Atacado</th>
                                        <th style="background-color: #003399; color: #fff;">Lucro</th>
                                        <th style="background-color: #003399; color: #fff;"></th>
                                    </tr>
                                </thead>

                            <tbody id="produtos_tabela">
                                                
                            </tbody>
                        </table>
                    </div>   
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('produtos'); ?>">Fechar</button>
                    </div>
            </div>
        </div>
    </div>


    <!-- Modal para Acrescentar Produtos à Entrada-->
    <div class="modal fade centered" id="modal-add-prod-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-body">                       
                <p align="center"> <strong style="font-size: x-large">Adicionar Produtos na Nota</strong></p>               
            
                
                <div class="col-md-12">
                    <fieldset style="border: solid 2px;" class="mt-2 p-2">
                            <form class="user" method="POST" name="form_add" id="form-add-prod-entrada" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                <input type="hidden" name="controle_entrada_nfe" id="controle_entrada_nfe"/>


                                <div id="produtos-nota-add">
                                    <div class="form-group row">
                                        <div class="col-lg-12" id="div-dados-nfe" style="background-color:#4682b4; color:#fff">
                                            

                                        </div>
                                    </div>    

                                    <div class="col-md-12">
                                        
                                        <fieldset class="mt-2">
                                        
                                            <div class="form-group row">
                                                <div class="col-md-6 text-center" style="font-size:14px; color:blue">
                    
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" id="itensBalanca">
                                                        <label class="form-check-label" for="itensBalanca">Buscar Itens sem EAN ou Balança</label>
                                                    </div>
                                                
                                                   
                                                </div>
                                                
                                                <div class="col-md-6 text-center" style="font-size:14px; color:blue">
                    
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" id="itensFornecedor">
                                                        <label class="form-check-label" for="itensFornecedor">Cod.Fornecedor</label>
                                                    </div>
                    
                                                
                                                   
                                                </div>
                                            </div>
                                        
                                            <div class="form-group row">

                                                <!-- Campo tipo de pesquisa de dados -->
                                                    <!-- campo Buscar dados-->
                                                    <div class="ui-widget col-md-11 ">
                                                        <input id="buscar_produtos" style="text-align:center" class="search form-control  col-md-12" name="pesq" placeholder="Qual produto você está buscando?">
                                                    </div>
                                                    <div class="ui-widget col-md-1">
                                                        <button type="button" class="btn btn-primary" name="btn-buscar-prod" id="btn-buscar-prod"><i class="fas fa-search"></i></button>
                                                    </div>

                                            </div>  
                                                      
                                            <!-- Buscar Produtos -->
                                            <div class="table-responsive" id="exibeTabelaAddProd" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                                <table class="dataTable" width="100%" cellspacing="0" id="tabelaProdutos">
                                                    <thead style="background-color: #009999; color: #fffafa">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Ean</th>
                                                            <th>Descrição</th>
                                                            <th>Qtde</th>
                                                            <th>P.Vista</th>
                                                            <th>P.Prazo</th>
                                                            <th class='text-sm-right, text-center'>Ações</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="dados_prod_encontrados">


                                                    </tbody>
                                                </table>
                                            </div>


                                            <div class="form-group row"> 
                                                <div class="col-md-12 ml-1">
                                                    <input type="text" id="prod_descr" name="prod_descr" class="form-control form-control-user form-control-sm col-md-12" style="font-weight: bold; color: #900; text-align: center" />
                                                    <input type="hidden" id="prod_id_add" name="prod_id_add" />
                                                    <input type="hidden" id="prod_grupo_id" name="prod_grupo_id" />
                                                    <input type="hidden" id="prod_marca_id" name="prod_marca_id" />
                                                    <input type="hidden" id="prod_ean_add" name="prod_ean_add" />
                                                </div>
                                            </div>    
                                            
                                            <div id="div-precos"  class="form-group row ml-1">
                                                        
                                                        <div class="col-md-2">
                                                            <label><strong>Vista</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="preco_vv" name="preco_vv" style="text-align:center">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label ><strong>Prazo</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="preco_vp" name="preco_vp" style="text-align:center">
                                                        </div>

                                                        <fieldset style=" border: solid 2px #48D1CC" class="col-md-4">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <label ><strong>Atacado</strong></label>
                                                                    <input type="text" class="form-control form-control-user form-control-sm money2" id="preco_va" name="preco_va" style="text-align:center">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label ><strong>Qtde Atacado</strong></label>
                                                                    <input type="text" class="form-control form-control-user form-control-sm" id="qtde_atacado" name="qtde_atacado" style="text-align:center">
                                                                </div>
                                                            </div>
                                                           
                                                        </fieldset>

                                                        <div class="col-md-2">
                                                            <label ><strong>Compras</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="preco_compras" name="preco_compras" style="text-align:center">
                                                        </div>
                                                                            
                                                        <div class="col-md-2">
                                                            <label ><strong>Custo</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="preco_c" name="preco_c" style="text-align:center">
                                                        </div>
                                                                            
                                                        <div class="col-md-2">
                                                            <label ><strong>%Lucro</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="lucro_margem" name="lucro_margem" style="text-align:center">
                                                        </div>
                                                                            
                                                        <div class="col-md-2">
                                                            <label ><strong>L.Unit</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="lucro_unit" name="lucro_unit" style="text-align:center">
                                                        </div>
                                                        
                                                        <div class="col-md-2">
                                                            <label ><strong>Estoque</strong></label>
                                                            <input type="text" class="form-control form-control-user form-control-sm money2" id="est" name="est" style="text-align:center">
                                                        </div>

                                            </div>
                                        
        
                                        </fieldset>
                                        
                                    </div>
                                    

                                </div>

                            </form>

                            <div class="form-group row mt-2">
                                                
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-facebook btn-user col-md-12" name="btn-cadastrar-produto" id="btn-cadastrar-produtos">
                                                            <i class="far fa-edit"></i>&nbsp;<strong>Cadastrar Produto</strong>
                                                        </button>    
                                                    </div> 

                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-google btn-user col-md-12" name="btn-incluir-produtos" id="btn-incluir-produtos">
                                                        <i class="fas fa-plus"></i><strong>Incluir Produto</strong>
                                                        </button>    
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-primary btn-user col-md-12" name="etq" id="etq">
                                                            <strong>Imprimir Etiqueta</strong>&nbsp;<i class="fas fa-print"></i>
                                                        </button>    
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-dark btn-user col-md-12" id="open-modal-cad-grupos-produtos" title="Cadastar Grupos de Produtos" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-layer-group"></i>&nbsp; <strong>Grupos de Produtos</strong>
                                                        </button>    
                                                    </div> 

                            </div>

                            <br>
                            <br>
                            
                    </fieldset>
                    
                </div>
                
                    
                <div class="modal-footer ">
                    <br><br>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('produtos'); ?>">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Adicionar Produtos-->
    <div class="modal fade" id="modal-cad-produtos" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">

                <div class="modal-dialog modal-xl">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" id="form-add-prod" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    
                                        <fieldset class=" border p-2 col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-file-alt"></i>&nbsp;<strong> Dados do Produto</strong></legend>

                                            <div class="form-group  row">
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Código</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_id" id="prod_id">
                                                    <?php echo form_error('prod_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Cod.Fornecedor</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_fornecedor" id="prod_fornecedor" value="<?php echo set_value('prod_fornecedor'); ?>">
                                                    <?php echo form_error('prod_fornecedor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Cód. de Barras</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_cod_barra" id="prod_cod_barra">
                                                    <?php echo form_error('prod_cod_barra', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label style="color: white"><strong>Nome do Produto</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_descr" id="prod_descr_cad" ?>">
                                                    <?php echo form_error('prod_descr', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Unidade</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_und_varejo" id="prod_und_varejo" value="<?php echo set_value('prod_und_varejo'); ?>">
                                                    <?php echo form_error('prod_und_varejo', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Sessão</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_sessao" id="prod_sessao" value="<?php echo set_value('prod_sessao'); ?>">
                                                    <?php echo form_error('prod_sessao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                
                                            
                                            </div>
                                        </fieldset> 

                                        <fieldset class="mt-2 border col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-object-group"></i>&nbsp;<strong> Agrupamentos</strong></legend>

                                            <div class="form-group row">

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Grupo</strong></label>
                                                    <select class="custom-select" name="prod_grupo_id_add" id="prod_grupo_id_add">
                                                    </select>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Sub Grupo</strong></label>
                                                    <select class="custom-select" name="prod_subgrupo_id" id="prod_subgrupo_id">
                                                        <?php foreach ($tab_subgrupo as $sb): ?>
                                                            <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>


                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Classificação</strong></label>
                                                    <select class="custom-select" name="prod_classe_id" id="prod_classe_id">
                                                        <?php foreach ($classificacao as $classe): ?>
                                                            <option value="<?php echo $classe->classe_id; ?>" ><?php echo $classe->classe_nome ?></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Marca</strong></label>
                                                    <select class="custom-select" name="prod_marca_id" id="prod_marca_id">

                                                        <?php foreach ($marcas as $marca): ?>

                                                            <option value="<?php echo $marca->marca_id; ?>"  ><?php echo $marca->marca_nome ?></option>

                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>
                                            </div>
                                            <br>
                                        </fieldset>  

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-clipboard-list"></i>&nbsp;<strong> Parametros Fiscais</strong></legend>

                                        <div class=" form-group row">
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>CFOP</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cfop" id="prod_cfop" value="<?php echo set_value('prod_cfop'); ?>">
                                                <?php echo form_error('prod_cfop', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>NCM</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_ncm" id="prod_ncm"  value="<?php echo set_value('prod_ncm'); ?>">
                                                <?php echo form_error('prod_ncm', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Icms</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_icms" id="prod_cst_icms" value="<?php echo set_value('prod_cst_icms'); ?>">
                                                <?php echo form_error('prod_cst_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_icms" id="prod_aliq_icms" value="<?php echo set_value('prod_aliq_icms'); ?>">
                                                <?php echo form_error('prod_aliq_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Pis</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_pis" id="prod_cst_pis" value="<?php echo set_value('prod_cst_pis'); ?>">
                                                <?php echo form_error('prod_cst_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_pis" id="prod_aliq_pis" value="<?php echo set_value('prod_aliq_pis'); ?>">
                                                <?php echo form_error('prod_aliq_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Cofins</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_cofins" id="prod_cst_cofins" value="<?php echo set_value('prod_cst_cofins'); ?>">
                                                <?php echo form_error('prod_cst_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_cofins" id="prod_aliq_cofins" value="<?php echo set_value('prod_aliq_cofins'); ?>">
                                                <?php echo form_error('prod_aliq_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Ipi</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_ipi" id="prod_cst_ipi" value="<?php echo set_value('prod_cst_ipi'); ?>">
                                                <?php echo form_error('prod_cst_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control  form-control-user mt-0" name="prod_aliq_ipi" id="prod_aliq_ipi" value="<?php echo set_value('prod_aliq_ipi'); ?>">
                                                <?php echo form_error('prod_aliq_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>

                                    </fieldset> 

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-tools"></i>&nbsp;<strong> Parametros</strong></legend>

                                        <div class="form-group row">

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Usa Balança?</strong></label>
                                                <select class="custom-select" name="prod_usa_balanca" id="prod_usa_balanca">
                                                    <option value="N" selected=""> Não </option>
                                                    <option value="S">Sim</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Alt. Descrição?</strong></label>
                                                <select class="custom-select" name="prod_altera_descr" id="prod_altera_descr">
                                                    <option value="N">Não</option>
                                                    <option value="S">Sim</option>
                                                </select>

                                            </div>


                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Tipo Cadastro</strong></label>
                                                <select class="custom-select" name="prod_tipo_cad" id="prod_tipo_cad">
                                                    <option value="P" >Produtos</option>
                                                    <option value="S">Serviço</option>
                                                </select>

                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Prod. Kit?</strong></label>
                                                <select class="custom-select" name="prod_kit" id="prod_kit">
                                                    <option value="0" >Não</option>
                                                    <option value="1">Sim</option>
                                                </select>

                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Usa Seriais</strong></label>
                                                <select class="custom-select" name="prod_usa_serial">
                                                    <option value="N" selected><strong>Não</strong></option>
                                                    <option value="S"><strong>Sim</strong></option>
                                                </select>
                    
                                            </div>
                                            <div class="col-md-1">
                                                    <label style="color: white"><strong>Ativo</strong></label>
                                                    <select class="custom-select" name="prod_ativo" id="prod_ativo">
                                                        <option value="N">Não</option>
                                                        <option value="S" selected >Sim</option>
                                                    </select>

                                            </div>
                                            <div class="col-md-2">
                                                    <label style="color: white"><strong>Vende s/Estoque</strong></label>
                                                    <select class="custom-select" name="vende_sem_estoque" id="vende_sem_estoque">
                                                        <option value="N" selected>Não</option>
                                                        <option value="S">Sim</option>
                                                    </select>

                                            </div>

                                        </div>
                                        <br>
                                    </fieldset>          
                                    
                                    <input type="hidden" id="prod_user_cad" name="prod_user_cad" value="<?php echo $usuario_logado->id; ?>"> 
                                    <input type="hidden" id="prod_dt_cadastro" name="prod_dt_cadastro" value="<?php echo date('yy/m/d'); ?>"> 
                                    <br> 
                                    <div style="text-align: center">
                                        <button type="submit" class="btn btn-success" id="prod-btn-salvar">Salvar Cadastro</button>&nbsp;&nbsp;
                                    </div>

                                </form>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" type="button" id="fechar-modal-cad-produtos">Fechar</button>
                                </div>
                                                    
                               

                </div>
    </div>

     
  
     
     <!-- Fim Modal Cadastrar Produtos -->

     <!-- Modal Cadastro de Grupos -->
    <div class="modal fade centered" id="modal-cad-grupos-produtos" style="background-color:#D3D3D3" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg p-2"  role="document">
            <div class="modal-content">
                <div class="modal-header">
                </div>
                <div class="modal-body ">
                    <div class="shadow p-3">
                      <form class="user" method="POST" id="form-grupo-add" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 100%">

                            <div class="py-3 col-md-12" style="border-bottom: 2px solid #009999; text-align: center">
                                <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                                <strong style="text-align: center; font-size: 15px">Cadastrando Grupo de Produtos</strong><br>
                                
                                <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                            </div>



                            <div class="form-group row">

                                <div class="col-md-5">

                                    <div class="row">
                                        <div class="col-md-9">
                                            <label><strong>Nome do Grupo</strong></label>
                                            <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_nome" id="grupo_prod_nome" value="<?php echo set_value('grupo_prod_nome'); ?>">
                                            <?php echo form_error('grupo_prod_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        <div class="col-md-3">
                                            <label><strong>% Lucro</strong></label>
                                            <input type="text" class="form-control  money form-control-user mt-0" name="grupo_prod_lucro" id="grupo_prod_lucro" value="<?php echo set_value('grupo_prod_lucro'); ?>">
                                            <?php echo form_error('grupo_prod_lucro', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                        </div>


                                    </div>


                                </div>

                                <div class="col-md-6">

                                    <fieldset class=" border p-2 col-12">
                                        <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados fiscais</strong></i></legend>

                                        <div class="form-group row">


                                            <div class="col-md-4">
                                                <label><strong>NCM</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_ncm" id="grupo_prod_ncm" value="<?php echo set_value('grupo_prod_ncm'); ?>">
                                                <?php echo form_error('grupo_prod_ncm', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3">
                                                <label><strong>CFOP</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_cfop" id="grupo_prod_cfop" value="<?php echo set_value('grupo_prod_cfop'); ?>">
                                                <?php echo form_error('grupo_prod_cfop', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>
                                        <div class="form-group row">


                                            <div class="col-md-3 mt-3">
                                                <label><strong>CST-Icms</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_icms" id="grupo_prod_icms" value="<?php echo set_value('grupo_prod_icms'); ?>">
                                                <?php echo form_error('grupo_prod_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label><strong>Aliq-Icms</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_icms" id="grupo_prod_aliq_icms" value="<?php echo set_value('grupo_prod_aliq_icms'); ?>">
                                                <?php echo form_error('grupo_prod_aliq_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-3 mt-3">
                                                <label><strong>CST-Cofins</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_cofins" id="grupo_prod_cofins" value="<?php echo set_value('grupo_prod_cofins'); ?>">
                                                <?php echo form_error('grupo_prod_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label><strong>Aliq-Cofins</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_cofins" id="grupo_prod_aliq_cofins" value="<?php echo set_value('grupo_prod_aliq_cofins'); ?>">
                                                <?php echo form_error('grupo_prod_aliq_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>


                                            <div class="col-md-3 mt-3">
                                                <label><strong>CST-Pis</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_pis" id="grupo_prod_pis" value="<?php echo set_value('grupo_prod_pis'); ?>">
                                                <?php echo form_error('grupo_prod_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label><strong>Aliq-Pis</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_pis" id="grupo_prod_aliq_pis" value="<?php echo set_value('grupo_prod_aliq_pis'); ?>">
                                                <?php echo form_error('grupo_prod_aliq_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-3 mt-3">
                                                <label><strong>CST-Ipi</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_ipi" id="grupo_prod_ipi" value="<?php echo set_value('grupo_prod_ipi'); ?>">
                                                <?php echo form_error('grupo_prod_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3 mt-3">
                                                <label><strong>Aliq-Ipi</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_ipi" id="grupo_prod_aliq_ipi" value="<?php echo set_value('grupo_prod_aliq_ipi'); ?>">
                                                <?php echo form_error('grupo_prod_aliq_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>


                                        </div>
                                    </fieldset>



                                </div>

                            </div>


                       </form>

                    </div>


                
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="close-modal-cad-grupos">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Fim Modal Buscar produtos por descricao -->
    <div class="modal fade" id="buscar-prod-descr" style="background-color:#D3D3D3" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" >
            <div class="modal-content" >
                <p align="Center"><strong style="font-size: x-large">Pesquisar Produtos por Descrição</strong></p>                            
                <div class="col-md-5">
                    <strong>Nome do Produto</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="pesq_prod_descr" id="pesq_prod_descr" autocomplete="off">
                </div>

                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                        <table width="100%" cellspacing="0" id="tabela_pesq_prod">
                            <thead style="background-color: #002166; color: #fffafa">
                                <tr>
                                   <th>#</th>
                                   <th>Ean</th>
                                   <th>Produto</th>
                                   <th>Est.</th>
                                   <th>P.Vista</th>
                                   <th>P.Prazo</th>
                                   <th class='text-sm-right, text-center'>Ações</th>
                                </tr>
                            </thead>

                            <tbody id="dados_prod_encontrados">

                            </tbody>
                        </table>
                </div>   

                <div class="modal-footer">
                   <button type="button" class="btn btn-secondary" id="close-modal-buscar-prod-descr">Fechar</button>
                </div>
            </div>
        </div>
    </div>

      
  