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

                   
                            <h4>Vendas Balcão</h4>
                            
                            <h3 style="font-weight:bold; color:#7b68ee"><?php echo $filial->filial_nome_fantasia;?></h3><br>
                            
                            <?php if( isset($_SESSION['orca_id'] ) ) :?>
                            
                            <input 
                               type="text" 
                               id="lblTipoMov"
                               style="border:none; color:red; font-weight:bold; text-align:center; width:100%"
                               value="Faturando Orçamento nº <?php echo $_SESSION['orca_id'] ;?>"
                            />
                            
                            <?php endif ;?>
                            
                          
                            
                            
                    
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-2">
                    
                     <div class="float-right">
        
                        <a type="button" class="btn form-control-user btn-danger mr-2 mt-2" href="<?php echo base_url('movimentos/fatura'); ?>">Sair</a>
        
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
                        <input style="text-align: center; text-transform: uppercase; width: 50%; " type="text" id="txt_tipo_preco" name="txt_tipo_preco" title="V-Varejo P-APrazo A-Atacado" />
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
                            <th style="text-align: center;">Tipo</th>
                            <th style="text-align: center;">T.Preco</th>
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

        <form name="frm-envia-venda" id="frm-envia-venda" method="POST" action="<?php echo base_url('balcaoV2/add_venda_balcao'); ?>">

            <input type="hidden" name="tipo_balcao" id="tipo_balcao">
            <input type="hidden" name="vendedor_id" id="vendedor_id">
         

            <!-- Resumo tela de vendas -->
            <div class="card-header shadow mt-1">

                <div class="row">

                    <div class="col-md-4">

                        <fieldset class="p-3" style="width: 100%; border:#009999 solid 1px">

                            <div class="row">

                                <div class="col-md-3">

                                    <span for="txt_id_cliente">Cod.</span>
                                    <input type="text" id="txt_id_cliente" name="txt_id_cliente" style="width:100% ;" />


                                </div>
                                <div class="col-md-6">

                                    <span for="txt_cpf">CPF ou CNPJ</span>
                                    <input type="text" id="txt_cpf" name="txt_cpf" style="width:100% ;" />


                                </div>
                                <div class="col-md-3 ">

                                    <button title="Buscar Cliente" type="button" id="btn-pesq-add-cliente" class="btn form-control btn-sm btn-primary mt-3" style="width: 55%; margin-left: -10px"><i class="fas fa-search"></i></button>
                                    
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <span for="txt_nome_cliente">Nome do Cliente</span>
                                    <input type="text" style="width: 100%;" id="txt_nome_cliente" name="txt_nome_cliente" />
                                </div>
                            </div>

                        </fieldset>
                    </div>



                    <div class="col-md-4">

                        <fieldset style="width: 100%; border:#009999 solid 1px" class="p-2">

                            <?php if($_SESSION['franquia'] == 'KBCA' || $_SESSION['franquia'] == 'RODNEY') :?>
                            
                            <div class="row">
                                <div class="col-md-6"><button type="button" id="btn-observacao" style="width: 100%;" class="btn btn-sm btn-primary">Observação</button></div>
                                <div class="col-md-6"><button type="button" id="btn-vendedor" style="width: 100%;" class="btn btn-sm btn-primary">Meios de Pagamento</button></div>
                            </div>

                            <div class="row" id="divVendedor" style="height: 80px ;">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <span for="dinheiro">Dinheiro</span>
                                                <input 
                                                    type="text" 
                                                    style="width: 100%; font-weight: bold; text-align:center" 
                                                    class="money2" 
                                                    id="dinheiro" 
                                                    name="dinheiro"
                                                />
                                            </div>
                                            <div class="col-lg-12">
                                                <span for="pix">Pix</span>
                                                <input 
                                                    type="text" 
                                                    style="width: 100%; font-weight: bold; text-align:center" 
                                                    class="money2" 
                                                    id="pix" 
                                                    name="pix"
                                                />
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                                <div class="col-lg-12">
                                                    <span for="cartao">Cartao</span>
                                                    <input 
                                                        type="text" 
                                                        style="width: 100%; font-weight: bold; text-align:center" 
                                                        class="money2" 
                                                        id="cartao" 
                                                        name="cartao"
                                                    />
                                                </div>
                                                <div class="col-lg-12">
                                                    <span for="duplicata">Duplicata</span>
                                                    <input 
                                                        type="text" 
                                                        style="width: 100%; font-weight: bold; text-align:center" 
                                                        class="money2" 
                                                        id="duplicata" 
                                                        name="duplicata"
                                                    />
                                                </div>
                                        </div>
                                        
                                    </div>
                            </div>

                            <?php endif ;?>

                            <div class="row" id="divObservacao">
                                <div class="col-md-12">
                                    <span id="lblObs">Observação</span>
                                    <textarea rows="3" id="txt_obs" name="txt_obs" style="width: 100%; height:80px"></textarea>
                                </div>
                            </div>

                        </fieldset>



                    </div>
                    <div class="col-md-4">

                        <fieldset style="width: 100%; border:#009999 solid 1px" class="p-3">



                            <div class="row" style="margin-top: -5%;">

                                <div class="col-md-12">
                                   <span>Total Venda</span>
                                   <input 
                                      type="txt" 
                                      id="total_venda"
                                      name="total_venda"
                                      value=""
                                      style="width: 100%;  text-align: center; font-size:large; color: red;" 
                                      class="money2" 
                                      />
                                </div>
                                
                            </div>

                            <div class="row">

                                <div class="col-md-12">
                                    <div class="row">
                                    
                                        <div class="col-md-6">
                                        <span>Desconto</span>
                                        <input 
                                            type="txt"
                                            id="total_desconto" 
                                            name="total_desconto"
                                            value=""
                                            style="width: 100%; text-align: center; font-size:large; color: blue;" 
                                            class="money2" />
                                        </div>


                                        <div class="col-md-6">
                                           <span>Frete</span>
                                           <input 
                                              type="txt"
                                              id="total_frete" 
                                              name="total_frete"
                                              value=""
                                              style="width: 100%; text-align: center; font-size:large; color: blue;" 
                                              class="money2" />
                                        </div>

                                        
                                    </div>
                                </div>

                            </div>


                        </fieldset>


                    </div>


                </div>

                
            </div>

            <div class="card-header shadow m-t1">

                <div class="row">
                     <?php if($_SESSION['franquia'] == 'KBCA' || $_SESSION['franquia'] == 'RODNEY') : ?>
                        <div class="col-lg-4">
                     <?php else :?>   
                        <div class="col-lg-12">
                     <?php endif ;?>   
                     

                             <center>
                                <span for="dinheiro" style="font-size:16px">Total a Pagar</span>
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
                     
                     <?php if($_SESSION['franquia'] == 'KBCA' || $_SESSION['franquia'] == 'RODNEY') : ?>

                     <div class="col-lg-4">
                             <center>
                                <span for="total_recebido" style="font-size:16px">Total Recebido</span>
                             </center>
                            
                             <input 
                                 type="text" 
                                 style="width: 100%; 
                                        font-weight: bold; 
                                        text-align:center; 
                                        background-color:black; 
                                        color:#fff;
                                        font-size:25px
                                        " 
                                 class="money2" 
                                 id="total_recebido" 
                                 name="total_recebido"
                             />
                     </div>                    
                     <div class="col-lg-4">
                             <center>
                                <span for="troco" style="font-size:16px">Troco</span>
                             </center>
                            
                             <input 
                                 type="text" 
                                 style="width: 100%; 
                                        font-weight: bold; 
                                        text-align:center; 
                                        background-color:black; 
                                        color:#fff;
                                        font-size:25px
                                        " 
                                 class="money2" 
                                 id="troco" 
                                 name="troco"
                             />
                     </div>                    

                     <?php endif ;?>
                </div>

            </div>

            <!-- Botoes Venda && Orçamento-->
            <div class="card-header shadow mt-1">

                <div class="row">
                    <div class="col-md-6">
                        <button type="button" id="btn-vender" class="btn form-control btn-success"><i class="fas fa-check-circle"></i>&nbsp;Vender [F2]</button><br>
                    </div>
                    <div class="col-md-6">
                        <button type="button" id="btn-orcamento" class="btn form-control btn-primary">Orçamento</button>
                    </div>
                </div>

            </div>



            <!-- tabela para inserção de dados -->
            <div id="produtos"></div>

            <!-- tabela para inserção de dados contas a receber -->
            <div id="cta_receber"></div>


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
                                <div class="col-lg-3 col-md-3">
                                    <span for="edit_preco" style="font-weight: bold;">Preço</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_preco"
                                        name="edit_preco" 
                                        class="money2" 
                                        autocomplete="off" 
                                    />
                                </div>
                                <div class="col-lg-2 col-md-2">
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
                                <div class="col-lg-2 col-md-2">
                                    <span for="edit_desconto" style="font-weight: bold;">Desconto</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_desconto" 
                                        class="money2" 
                                        autocomplete="off" 
                                    />
                                </div>
                                <div class="col-lg-3 col-md-3">
                                    <span for="edit_vlr_total" style="font-weight: bold;">Total</span>
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="edit_vlr_total" 
                                        class="money2" 
                                        autocomplete="off" 
                                        readonly="true" />
                                </div>
                                <div class="col-lg-1 col-md-1" style="text-align:center">
                                    <span for="edit_retirada" style="font-weight: bold;">P/Entrega</span>

                                   
                                    <input 
                                        type="checkbox" 
                                        class="form-control"
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large; height:30px" 
                                        id="retirada"
                                        name="retirada" />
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
           
            <!-- modal Edit Produto -->
            <div class="modal fade centered" id="modalVendedor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-open modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p align="center" style="font-size: 25px;"><span class="titulomodalVendedor">Finalizar Venda</span></p><br>

                            <div class="row mt-2">
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    
                                    <center>
                                    
                                    <img 
                                       src="<?php echo base_url('/public/img/garoto.png');?>"
                                       style="height:12rem"
                                    
                                    />
                                   
                                        
                                    </center>
                                    
                                    
                                    
                                </div>
                                <div class="col-sm-12 col-md-9 col-lg-9 p-3">
                                    
                                    
                                    <div style="width:100%;" class="shadow p-2">
                                        <center>
                                           <span style="font-weight: bold;color:red; font-size:16px">Importante:</span><br>  
                                          
                                        </center>

                                        <span>Confira os produtos</span><br>                                        
                                        <span>Encaminhe o Cliente ao Caixa</span>                                        
                                        
                                    </div>
                                    
                                    <br/>
                                    
                                 
                                    <span style="font-weight: bold;font-size:16px">Finalize digitando sua senha!</span><br>
                                    <input 
                                        type="password" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="pws-vendedor"
                                        name="pws-vendedor"
                                        autocomplete="off" 
                                    />
                                    
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large; border:none; color:red" 
                                        id="pws-status"
                                        name="pws-status"
                                        autocomplete="off" 
                                        readonly="true"
                                    />
                                    
                                    <center>
                                        
                                        <button
                                           type="button"
                                           class="btn btn-control-user btn-dark mt-2"
                                           id="btn-pws"
                                        >
                                        Localizar Vendedor    
                                        </button>
                                    
                                    </center>
                                    
                                </div>
                    
                            </div>



                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success" type="button" id="btn-pdv-success">Finalizar</button>
                            <button class="btn btn-danger" type="button" data-dismiss="modal">Voltar e Incluir outros Produtos</button>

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


       <div class="modal fade centered" id="modalParabens" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-open modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body" id="imprimirRecibo">
                            
                            <p align="center" style="font-size: 36px; color:green">Parabens!!</p><br>

                            <div class="row mt-2">
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    
                                    <center>
                                    
                                    <img 
                                       src="<?php echo base_url('/public/img/garoto.png');?>"
                                       style="height:12rem"
                                    
                                    />
                                        
                                    </center>
                                    
                                </div>
                                <div class="col-sm-12 col-md-9 col-lg-9 p-3">
                                    
                                    
                                    <div style="width:100%;" class="shadow p-2" id="resultado">
                                        <center>
                                          
                                          
                                            
                                           <?php if($this->input->get('numfat') ) : ?>
                                             <span style="font-weight: bold;color:blue; font-size:16px">Venda Finalizada com sucesso!</span><br>  
                                             <span>Nº PréVenda</span><br>  
                                             <fieldset style="border:solid 2px; width:220px; height:60px; color: blue; font-size:3rem">
                                                <span><?php echo $this->input->get('numfat')?></span>    
                                             </fieldset>
                                           <?php endif ?>
                                           
                                           <?php if($this->input->get('orcamento')  ) : ?>
                                            <span style="font-weight: bold;color:blue; font-size:16px">Orcamento Finalizado com sucesso!</span><br>  
                                             <span>Nº Orcamento</span><br>
                                             <fieldset style="border:solid 2px; width:220px; height:60px; color: blue; font-size:3rem">
                                               <span><?php echo $this->input->get('orcamento')?></span>    
                                             </fieldset>
                                           <?php endif ?>
                                           
                                      
                                        <br>
                                        <span style="font-size:2rem;color:green;font-weight:bold"><?php echo number_format($this->input->get('vlr'),2);?></span>
                                                                                
                                        
                                    </div>
                                    
                                    <br/>
                                    
                                 
                                    
                                </div>
                    
                            </div>



                        </div>

                        <div class="modal-footer">
                            
                            <?php if($this->input->get('numfat') ) : ?>
                            
                                <button class="btn btn-dark"   type="button" id="imprimirResultado" value="<?php echo $this->input->get('numfat') ;?>">Imprimir</button>
                            
                            <?php endif ?>
                                           
                            <?php if($this->input->get('orcamento')  ) : ?>
                            
                                <button class="btn btn-dark"   type="button"  id="imprimirOrcamento" value="<?php echo $this->input->get('orcamento') ;?>">Imprimir</button>
                            
                            <?php endif ?>
                                           
                            
                            
                            <button class="btn btn-danger" type="button" id="btn-fecha-parabens" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
        </div>



    <!-- modal Pesquisar Produtos para Adicionar a Venda   -->
    <div class="modal fade" id="buscar-prod-descr" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content p-2">
                <p align="Center"><strong style="font-size: x-large">Pesquisar Produtos por Descrição</strong></p>
                <div class="row">
                    
                    <div class="col-md-5 ml-2">
                        <strong>Nome do Produto</strong>
                        <input type="text" class="form-control form-control-user form-control-sm mt-0" name="pesq_prod_descr" id="pesq_prod_descr" autocomplete="off">
                    </div>
                    <div class="col-md-2">
                        <strong>Cod. Fornecedor</strong>
                        <input type="text" class="form-control form-control-user form-control-sm mt-0" name="pesq_prod_fornecedor" id="pesq_prod_fornecedor" autocomplete="off">
                    </div>

                
                    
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
                                <th>Verejo</th>
                                <th>Atacado</th>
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

    <!-- modal Pesquisar Clientes Cadastrados   -->
    <div class="modal fade" id="modal-buscar-clientes" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <p align="Center"><strong style="font-size: x-large">Pesquisar Clientes Cadastrados</strong></p>
                <div class="col-md-5">
                    <strong>Nome do Cliente</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="cliente_nome" id="modal-cliente-nome" autocomplete="off">
                </div>

                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                    <table width="100%" cellspacing="0" id="tabela-modal-clientes-encontrados">
                        <thead style="background-color: #009999; color: #fffafa">
                            <tr>
                                <th>#</th>
                                <th>Nome do Cliente</th>
                                <th>CPF ou CNPJ</th>
                                <th>Cidade</th>
                                <th>Fone</th>
                                <th class='text-sm-right, text-center'>Ações</th>
                            </tr>
                        </thead>

                        <tbody id="dados-tabela-modal-clientes-encontrados">

                        </tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal formulario contas a receber -->
    <div class="modal fade centered" id="modal-contas-receber" tabindex="-1" role="dialog" style="background-color: #003399;">


        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <p align="center"><span style="color:#FFF; font-size: x-large;">Duplicatas ( Contas a Receber )</span></p>
                    <P align="center"><input type="text" id="total_duplicata" name="total_duplicata" style="background-color: transparent; font-size: xx-large; font-weight: bold; color: #FFF; border: none; text-align: center;" readonly="true" /></P>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group row">

                                <div class="col-md-12">
                                    <span for="centro_custo_receber" style="color: #FFF; font-weight: bold;">Conta Custo:</span>
                                    <select class="custom-select" id="centro_custo_receber" name="centro_custo_receber" style="font-weight: bold">
                                        <?php foreach ($custos as $custo) : ?>
                                            <option style="font-weight: bold" value="<?php echo $custo->cod_reduzido; ?>"><?php echo $custo->codigo . ' | ' . $custo->descricao; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                            </div>

                            <div class="form-group row">

                                <!-- Valor -->
                                <div class="col-md-3">
                                    <span style="font-weight:bold ; color:#FFF" for="vlr-receber">Valor</span>
                                    <input type="text" id="vlr-receber" name="vlr-receber" class="money4 col-md-12" style="height: 30px;" />
                                </div>

                                <!-- Tipo -->
                                <div class="col-md-4">
                                    <span style="font-weight:bold ; color:#FFF">Tp. Dupl.:</span>
                                    <select id="tp-crediario" name="tp-crediario" style="font-weight: bold; height: 30px;" class="col-md-12">
                                        <option style="font-weight: bold" value="Boleto">Boleto</option>
                                        <option style="font-weight: bold" value="Crediario" selected>Crediario</option>
                                        <option style="font-weight: bold" value="Pix">Pix</option>
                                        <option style="font-weight: bold" value="Transf">Transf.</option>
                                        <option style="font-weight: bold" value="Deposito">Deposito</option>
                                        <option style="font-weight: bold" value="Cheque">Cheque</option>

                                    </select>
                                </div>

                                <!-- Vencimento -->
                                <div class="col-md-5">
                                    <span for="dt-vcto" style="font-weight:bold ; color:#FFF">Vencimento</span>
                                    <input id="dt-vcto" name="dt_vcto" style="font-weight: bold; height: 30px;" type="date" class="col-md-12">
                                </div>

                            </div>

                            <div class="form-group row">

                                <div class="col-md-12">
                                    <button type="button" id='btn-lancar-contas' class="btn btn-primary btn-lg col-md-12"><i class="fas fa-plus-circle"></i>&nbsp;Lançar</button>

                                </div>

                                <!-- botoes contas a receber-->

                            </div>




                        </div>
                        <div class="col-md-6">
                            <table id="receber-adicionados" style=' width: 100%; border: #00c 1px solid'>
                                <thead>
                                    <tr>
                                        <th style="background-color: #003399; color: #fff; width: 30px;"><strong>Nº</strong></th>
                                        <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Valor</strong></th>
                                        <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Tipo</strong></th>
                                        <th style="background-color: #003399; color: #fff; width: 100px;"><strong>Vencimento</strong></th>
                                        <th style="background-color: #003399; color: #fff; width: 30px; text-align: right"></th>

                                    </tr>
                                </thead>
                                <tbody id="receber_tabela">

                                </tbody>
                                <tfoot>

                                </tfoot>
                            </table>

                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal buscar Orcamentos -->
    <div class="modal fade centered" id="modal-orcamentos" tabindex="-1" role="dialog" style="background-color: #003399;">


        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <p align="center"><span style="color:#FFF; font-size: x-large;">Orçamentos em Espera</span></p>


                    <div class="row">


                        <div class="table-responsive divprod" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%;  overflow: auto; ">
                            <table width="100%" cellspacing="0" id="tbl_orcamento" class="produtos-adicionados">
                                <thead style="background-color: #009999; color: #fffafa">
                                    <tr>
                                        <th>#</th>
                                        <th>Data</th>
                                        <th>Vendedor</th>
                                        <th>Cliente</th>
                                        <th style="text-align: right;">Total</th>
                                        <th class='text-sm-right, text-center'>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="produtos_tbl_orcamento">

                                </tbody>
                            </table>
                        </div>



                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>