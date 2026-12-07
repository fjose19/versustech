<div class="container"  style="margin-top:10%">
    
     <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
         <strong style="text-align: center; font-size: x-large">COMPRAS & ENTRADAS</strong><br>
         <strong style="text-align: center; font-size: 15px">Entradas Manuais</strong><br>
         <a title="Voltar Menu Anterior" href="<?php echo base_url('entradas'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
         <button type="button" id="open-modal-cad-grupos-produtos" title="Cadastar Grupos de Produtos" class="btn btn-sm btn-primary"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Grupos Produtos</button>&nbsp;<br>
                    
     </div>

    
   

        <form class="user" method="POST" name="form_add" id="form-add-entrada" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

            <div id="cabecalho-nota">
              
                <div class="form-group row">
    

              
                    
                    <fieldset height: 250px" class="col-md-7">
                    <br>              

                            <div class="form-group row">

                                <label class="mt-1 ml-4"><strong>Fornecedor</strong></label>
                                <div class="col-md-9 ml-2">
                                    <select class="custom-select" name="fornecedor_id" id="fornecedor_id">
                                    
                                    <?php 
                                    
                                    usort($fornecedores, function($a, $b) {
                                        return strcmp($a->fornecedor_razao, $b->fornecedor_razao);
                                    });
                                    
                                    ;?>
                                    
                                        <?php foreach ($fornecedores as $fornecedor) :?>
                                            <option style="font-weight: bold" value="<?php echo $fornecedor->fornecedor_id ;?>"><?php echo $fornecedor->fornecedor_cnpj;?>&nbsp; - &nbsp;<?php echo $fornecedor->fornecedor_razao ;?></option>
                                        <?php endforeach ;?>    
                                    </select>
                                </div> 

                            </div>

                            <div class="form-group row">

                                <label class="mt-1 ml-4"><strong>Tp. Entrada</strong></label>
                                <div class="col-md-3 ml-2">
                                    <select class="custom-select" name="tipo_entrada" id="tipo_entrada">
                                            <option style="font-weight: bold" value="NFe">NFe</option>
                                            <option style="font-weight: bold" value="Pedido">Pedido</option>
                                            <option style="font-weight: bold" value="Balanco">Balanco</option>
                                            <option style="font-weight: bold" value="Transferencia">Transferência</option>
                                    </select>
                                </div> 

                                <label class="mt-1"><strong>Emissão</strong></label>
                                <div class="col-md-5">
                                    <input type="date" class="form-control form-control-user-date" name="dt_emissao" id="dt_emissao"/>
                                </div> 

                            </div>

                            <div class="form-group row">

                                <label class="mt-1 ml-4"><strong>Num. Dcto.</strong></label>
                                <div class="col-md-3 ml-2">
                                    <input type="text" class="form-control form-control-sm" name="id" id="id" style="font-weight: bold" />
                                </div> 

                                <label class="mt-1"><strong>Valor.....:</strong></label>
                                <div class="col-md-5">
                                    <input type="text" class="form-control form-control-sm money2" name="valor" id="valor" style="font-weight: bold; text-align: right"/>
                                </div> 

                            </div>

                            <div class="form-group row">

                                <label class="mt-1 ml-4"><strong>Ch. Acesso</strong></label>
                                <div class="col-md-9 ml-2">
                                    <input type="text" class="form-control form-control-sm" name="chave" id="chave" style="font-weight: bold" />
                                </div> 

                            </div>
                            
                         
                            
                        
                    </fieldset>
                    
               
                    
                    <fieldset height: 250px" class="col-md-5">
                    <br>              

                            <div class="form-group row">


                                <div class="col-md-12 mt-5">
                                    <button type="button" class="btn btn-success btn-user col-md-12" name="btn-gravar-entrada" id="btn-gravar-entrada">
                                        <i class="fas fa-thumbs-up"></i>&nbsp;<strong>Gravar Entrada e Prosseguir...</strong>
                                    </button>    
                                </div> 


                            </div>
                            
                    </fieldset>
                    
                </div>
            
            </div>

        </form>    


        <form class="user" method="POST" name="form_add" id="form-add-prod-entrada" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

            <input type="hidden" name="controle_entrada_nfe" id="controle_entrada_nfe"/>


            <div id="produtos-nota">
                <div class="form-group row">
                    <div class="col-lg-12" id="div-dados-nfe" style="background-color:#4682b4; color:#fff">
                        

                    </div>
                </div>    

                <div class="col-md-12">
                    
                    <fieldset style=" height: 275px" class="mt-2">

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
                                    <input id="buscar_produtos" class="search form-control col-md-12" style="text-align:center" name="pesq" placeholder="Qual produto você está buscando?">
                                </div>
                                <div class="ui-widget col-md-1">
                                    <button type="button" class="btn btn-primary" name="btn-buscar-prod" id="btn-buscar-prod"><i class="fas fa-search"></i></button>
                                </div>

                        </div>  

                        
                        <div id="legenda" class="container col-lg-4" style="text-align:center">

                            
                            <p align="center">
                            <fieldset style="background-color:#F08080; border:2px solid; width:350px; color:#fff; font-size:14px">

                                <p>
                                Inicialmente Localize o produto acima, ao localizar preencha os dados do formulário. 
                                Caso o Produto não estiver cadastrado Clique no botão <i>Cadastrar Produto</i>

                                </p>

                            </fieldset>
                            
                            </p>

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
                    
                        <div class="form-group row">
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-facebook btn-user col-md-12" name="btn-cadastrar-produto" id="btn-cadastrar-produtos">
                                        <i class="far fa-edit"></i>&nbsp;<strong>Cadastrar Produto</strong>
                                    </button>    
                                </div> 

                                <div class="col-md-3">
                                    <button type="button" class="btn btn-google btn-user col-md-12" name="btn-incluir-produtos" id="btn-incluir-produtos">
                                        <strong>Incluir Produto</strong>&nbsp;<i class="fas fa-plus"></i>
                                    </button>    
                                </div> 

                                <div class="col-md-3">
                                    <button type="button" class="btn btn-primary btn-user col-md-12" name="etq" id="etq">
                                        <strong>Imprimir Etiqueta</strong>&nbsp;<i class="fas fa-print"></i>
                                    </button>    
                                </div> 

                                <div class="col-md-3">
                                    <button type="button" class="btn btn-dark btn-user col-md-12" name="btn-listar-produtos" id="btn-listar-produtos">
                                        <strong>Listar Produto</strong>&nbsp;<i class="fas fa-search"></i>
                                    </button>    
                                </div> 

                        </div>

                    </fieldset>
                    
                </div>
                

            </div>

        </form>
        
   
        <!-- Modal Etiquetas -->
    <div class="modal fade" id="modal-etiquetas" tabindex="-1" aria-labelledby="modalEtiquetas" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                     <div class="modal-content border-0 shadow-lg">
                                                    
                                                    <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                                                        <h5 class="modal-title d-flex align-items-center" id="modalEtiquetas">
                                                            <i class="bi bi-printer me-2 text-primary"></i> 
                                                            <span class="fw-bold text-dark">Configuração de Impressão</span>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body px-4 pb-4">
                                                        <div class="container-fluid p-0">
                                                            
                                                            <div class="row mb-4">
                                                                <div class="col-12">
                                                                    <label for="select-tpEtiqueta" class="form-label fw-semibold text-secondary small uppercase">Tipo da Etiqueta</label>
                                                                    <select id="select-tpEtiqueta" class="form-select form-select-lg shadow-sm border-primary-subtle">
                                                                        <option value="0" selected disabled>Escolha o layout...</option>
                                                                        <option value="1">📦 Varejo e Atacado</option>
                                                                        <option value="2">🏷️ Varejo</option>
                                                                        <option value="3">📄 Ean</option>
                                                                        <option value="4">📄 Promoção</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <hr class="my-4 opacity-50">

                                                            <div id="config-panel">
                                                                <h6 class="text-uppercase fw-bold text-primary mb-3" style="font-size: 0.85rem; letter-spacing: 1px;">
                                                                    Detalhes do Produto & Dimensões
                                                                </h6>
                                                                
                                                                <div class="row g-3">
                                                              
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Quantidade</label>
                                                                        <input type="number" id="etq-qtde" class="form-control" value="12">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Colunas</label>
                                                                        <input type="number" id="etq-cols" class="form-control" value="3">
                                                                    </div>

                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Largura (mm)</label>
                                                                        <div class="input-group">
                                                                            <input type="number" id="etq-w" class="form-control" value="65">
                                                                            <span class="input-group-text small">W</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Altura (mm)</label>
                                                                        <div class="input-group">
                                                                            <input type="number" id="etq-h" class="form-control" value="35">
                                                                            <span class="input-group-text small">H</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer border-top-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-link text-decoration-none text-secondary fw-semibold me-auto" data-bs-dismiss="modal">Cancelar</button>
                                                        
                                                        <button type="button" class="btn btn-primary px-5 fw-bold shadow-sm" id="btn-imprimir-etiqueta">
                                                            <i class="bi bi-printer-fill me-2"></i> Gerar Etiquetas
                                                        </button>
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
                                            
                                            <div class="col-md-2">
                                                    <label style="color: white"><strong>Ativo</strong></label>
                                                    <select class="custom-select" name="prod_ativo" id="prod_ativo">
                                                        <option value="N">Não</option>
                                                        <option value="S" selected >Sim</option>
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
                                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>
                                </div>
                                                    
                               

                </div>
            </div>

      </div>
     
     <!-- Fim Modal Cadastrar Produtos -->

     
     
     
    <!-- Modal formulario de itens selecionados -->
    <div class="modal fade centered" id="modal-prod-adicionados" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><center>Produtos Listados</center></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                        <table  width="100%" cellspacing="0"id="produtos_adicionados" class="dataTable">
                            <thead>
                                <tr>
                                    <th style="background-color: #003399; color: #fff;">Código</th>
                                    <th style="background-color: #003399; color: #fff;">Nome do Produto</th>
                                    <th style="background-color: #003399; color: #fff;">Estoque</th>
                                    <th style="background-color: #003399; color: #fff;">P. Compra</th>
                                    <th style="background-color: #003399; color: #fff;">P. Vista</th>
                                    <th style="background-color: #003399; color: #fff;">P. Prazo</th>
                                    <th style="background-color: #003399; color: #fff;">P. Atacado</th>
                                    <th style="background-color: #003399; color: #fff;">Lucro</th>
                                    <th style="background-color: #003399; color: #fff;"></th>
                                </tr>
                            </thead>
                            <tbody id="produtos_tabela">

                            </tbody>
                            <tfoot>

                            </tfoot>
                        </table>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Fim do modal de itens selecionados -->            



   <!-- Modal Cadastro de Grupos -->
    <div class="modal fade centered" id="modal-cad-grupos-produtos" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                </div>
                <div class="modal-body">

                      <form class="user" method="POST" id="form-grupo-add" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 100%">

                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                    <strong style="text-align: center; font-size: 15px">Cadastrando Grupo de Produtos</strong><br>
                    
                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                </div>



                <div class="form-group row">

                    <div class="col-md-6">

                        <div class="row">
                            <div class="col-md-7">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

               

    
</div>
