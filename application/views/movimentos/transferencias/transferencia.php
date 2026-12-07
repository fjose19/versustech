<div class="container">

<input type="hidden" id="usuario" name="usuario" value="<?php echo $this->session->userdata('user_id'); ?>">

    <?php if ($usuario_permissoes->acessa_filial === '1') : ?>

        <!-- Cabeçalho da pagina -->
        <div class="card-header shadow">
            
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-3">
                    
                    <div class="topo">
        
                        <img 
                           src="<?php echo $logo ?>" 
                           style="width:80%"
                           alt="Logo da Loja"
                        >
                        <br>
                         
                    </div>
                            
                    
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-6" style="text-align:center">
            
                            <input type="hidden" id="titulo" value="<?php echo $_SESSION['franquia'] ;?>"

                   
                            <h4>Transferência entre Filiais</h4>
                            
                            <h3 style="font-weight:bold; color:#7b68ee"><?php echo $filial->filial_nome_fantasia;?></h3><br>
                        
                    
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-2">
                    
                     <div class="float-right">
        
                        <a type="button" class="btn form-control-user btn-danger mr-2 mt-2" href="<?php echo base_url('transferencias'); ?>">Sair</a>
        
                    </div>

                    
                </div>
                
            </div>
            
            
        </div>

        <!-- Painel incluir Produtos na venda -->
        <div class="card-header shadow" style="text-align: center">


            <div class="row">

                <div class="col-md-1">
                    <span for="txt_cod_interno">Código
                        <input class="col-md-12 txt-produto" type="text" id="txt_cod_interno" name="txt_cod_interno" style="text-align: center;" />
                    </span>
                </div>
                <div class="col-md-2" style="margin-left: -1%;">
                    <span for="txt_ean">Cod.Barras
                        <input class="col-md-12 txt-produto" type="text" id="txt_ean" name="txt_ean" />
                    </span>
                </div>
                <div class="col-md-4" style="margin-left: -1%;">
                    <span for="txt_descr">Descrição do Produto
                        <input class="col-md-12 txt-produto" style="text-transform: uppercase;" type="text" id="txt_descr_prod" name="txt_descr_prod" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -1%;">
                    <span for="txt_und">Unidade
                        <input class="col-md-12 txt-produto" style="text-align: center; text-transform: uppercase;" type="text" id="txt_und" name="txt_und" title="UN = Unitário, MT = Metro, CX = Caixa etc..." autocomplete="off" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -1%;">
                    <span for="txt_qtde">Quant.
                        <input class="col-md-12" style="text-align: center;" type="text" id="txt_qtde" name="txt_qtde" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -3%;">
                    <span for="txt_tipo_preco">Preço<br>
                        <input style="text-align: center; text-transform: uppercase; width: 50%; " type="text" id="txt_tipo_preco" name="txt_tipo_preco" title="V-Avista P-APrazo A-Atacado" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -3%;">
                    <span for="txt_preco">P.Unitario
                        <input class="txt-produto money2" style="width: 100%; text-align: right;" type="text" id="txt_preco" name="txt_preco" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -1%;">
                    <span for="txt_desconto">Desconto
                        <input class="txt-produto money2" style="width: 100%; text-align: right;" type="text" id="txt_desconto" name="txt_desconto" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -1%;">
                    <span for="txt_total">Total
                        <input class="txt-produto money2" style="width: 150%; text-align: right;" type="text" id="txt_total" name="txt_total" />
                    </span>
                </div>

            </div>


        </div>

        <!-- tabela de produtos Adicionados -->
        <div class="card-header shadow">
            <div class="table-responsive divprod" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%;  overflow: auto; ">
                <table width="100%" cellspacing="0" id="produtos-adicionados" class="produtos-adicionados">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>#</th>
                            <th>Ean</th>
                            <th>Descrição</th>
                            <th style="text-align: center;">Und</th>
                            <th style="text-align: center;">Qtde.</th>
                            <th style="text-align: center;">tipo</th>
                            <th style="text-align: right;">Preço</th>
                            <th style="text-align: right;">Desc.</th>
                            <th style="text-align: right;">Total</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="produtos_tabela">

                    </tbody>
                </table>
            </div>
        </div>

        <br>

        <form name="frm-envia-venda" id="frm-envia-venda" method="POST" action="<?php echo base_url('transferencias/add_transferencia'); ?>">


            <!-- Resumo tela de vendas -->
            <div class="card-header shadow mt-1">

                <div class="row">

                    <div class="col-md-4">

                        <fieldset style="width: 100%; border:#009999 solid 1px" class="p-2">

                            <div class="row" id="divObservacao">
                                <div class="col-md-12">
                                    <span id="lblObs">Observação</span>
                                    <textarea rows="3" id="txt_obs" name="txt_obs" style="width: 100%; height:80px"></textarea>
                                </div>
                            </div>

                        </fieldset>



                    </div>
                    <div class="col-md-8">

                        <fieldset style="width: 100%;" class="p-3">



                            <div class="row" style="margin-top: -5%;">

                                    <div class="input-group  input-group-sm mt-3">
                                        <span class="input-group-text" id="basic-addon1">Motorista</span>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-sm" 
                                           name="motorista"
                                           id="motorista"
                                           aria-describedby="basic-addon1"
                                        >
                                    </div>

                                    <div class="input-group   input-group-sm mt-3 mb-2">
                                    <span class="input-group-text" id="basic-addon1">Destino</span>
                                        <select class="custom-select custom-select-sm mt-2" id="filial_destino" name="filial_destino" style="font-weight: bold">
                                            <?php foreach ($destino as $ln) : ?>
                                                <option style="font-weight: bold" value="<?php echo $ln->filial_id; ?>"><?php echo $ln->filial_nome_fantasia; ?> </option>
                                            <?php endforeach;; ?>
                                        </select>
                                    </div>

                                    <button 
                                       type="button" 
                                       id="btn-vender" 
                                       class="btn form-control btn-success"
                                    >
                                    <i class="fas fa-check-circle"></i>
                                    &nbsp;Gravar [F2]
                                </button>
                                <br>
                                
                            </div>


                        </fieldset>


                    </div>


                </div>

                
            </div>

            <div class="card-header shadow m-t1">

                <div class="row">

                             <center>
                                <span for="dinheiro" style="font-size:16px">Total Transferência</span>
                             </center>
                            
                             <input 
                                 type="text" 
                                 style="width: 100%; 
                                        font-weight: bold; 
                                        text-align:center; 
                                        background-color:black; 
                                        color:yellow;
                                        font-size:25px
                                        " 
                                 class="money2" 
                                 id="total_compra" 
                                 name="total_compra"
                             />
                    

                </div>

            </div>

            <!-- tabela para inserção de dados -->
            <div id="produtos"></div>



        </form>



            <!-- modal Edit Produto -->
            <div class="modal fade centered" id="modalEdit-Produto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p align="center" style="font-size: larger;">Alterando Produto da Venda</p><br>

                            
                            <div class="p-3 shadow">
                                
                                    
                                <div class="row">
                                    <div class="col-md-12">
                                        <input 
                                            type="text" 
                                            name="edit_produto_descr" 
                                            id="edit_produto_descr" 
                                            style="text-align: center; font-size: large; width: 100%; color: red; border:none;" 
                                            readonly="true" 
                                        />
                                    </div>
                                </div>
                                <div style="text-align:center">
                                    
                                        <label>Codigo
                                        <input 
                                            type="text" 
                                            name="edit_prod_id" 
                                            id="edit_prod_id" 
                                            style="text-align: center; font-size: large; color: red;"
                                            class="col-lg-6 from-control form-control-user"
                                            readonly="true" 
                                        />
                                        </label>
                                        <label>Ean
                                        <input 
                                            type="text" 
                                            name="edit_prod_ean" 
                                            id="edit_prod_ean" 
                                            style="text-align: center; font-size: large; color: red;"
                                            class="col-lg-8 from-control form-control-user"
                                            readonly="true" 
                                        />
                                        </label>
                                    
                                </div>
                                    
                                    
                            </div>
                            
                    
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <span for="edit_preco" style="font-weight: bold;">Preço</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_preco" c
                                        lass="money2" 
                                        autocomplete="off" 
                                    />
                                </div>
                                <div class="col-md-3">
                                    <span style="font-weight: bold;">Qtde.</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_qtde"
                                        name="edit_qtde"
                                        class="money2" 
                                        autocomplete="off" 
                                    />
                                </div>
                                <div class="col-md-3">
                                    <span for="edit_desconto" style="font-weight: bold;">Desconto</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_desconto" 
                                        class="money2" 
                                        autocomplete="off" 
                                    />
                                </div>
                                <div class="col-md-3">
                                    <span for="edit_vlr_total" style="font-weight: bold;">Total</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_vlr_total" 
                                        class="money2" 
                                        autocomplete="off" 
                                        readonly="true" />
                                </div>

                                <input type="hidden" id="edit_chave" name="edit_chave" />

                            </div>



                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success" type="button" id="btn-edit-success">Gravar Produto</button>
                            <button class="btn btn-danger" type="button" id="btn-edit-cancela">Desistir do Produto</button>
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
            </div>
           
    <?php endif; ?>
    <?php if ($usuario_permissoes->acessa_filial == '0') : ?>

        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
            <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
        </div>


    <?php endif; ?>


    <!-- modal Pesquisar Produtos para Adicionar a Venda   -->
    <div class="modal fade" id="buscar-prod-descr" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <p align="Center"><strong style="font-size: x-large">Pesquisar Produtos por Descrição</strong></p>
                <div class="col-md-5">
                    <strong>Nome do Produto</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="pesq_prod_descr" id="pesq_prod_descr" autocomplete="off">
                </div>

                <div  style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                    <table width="100%" cellspacing="0" id="tabela_pesq_prod" class="display table-striped">
                        <thead style="background-color: #009999; color: #fffafa">
                            <tr>
                                <th>#</th>
                                <th>Ean</th>
                                <th>Produto</th>
                                <th>Und</th>
                                <th>Est.</th>
                                <th>Sessão.</th>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>