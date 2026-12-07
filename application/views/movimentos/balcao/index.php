<div class="container">

<input type="hidden" id="usuario" name="usuario" value="<?php echo $this->session->userdata('user_id'); ?>">

    <?php if ($usuario_permissoes->acessa_filial === '1') : ?>

        <!-- Cabeçalho da pagina -->
        <div class="card-header shadow">
            
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-3">
                    
                    <div class="topo">
        
                        <img src="<?php echo $logo ?>" style="width:60%; height:70%"><br>
        
                    </div>
                            
                    
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-6" style="text-align:center">
            
            
                   
                            <h4>Vendas Balcão</h4>
                            
                            <h3 style="font-weight:bold; color:#7b68ee"><?php echo $filial->filial_nome_fantasia;?></h3>
                            
                    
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
                        <input class="col-md-12 txt-produto" style="text-align: center; text-transform: uppercase;" type="text" id="txt_und" name="txt_und" title="UN = Unitário, MT = Metro, CX = Caixa etc..." />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -1%;">
                    <span for="txt_und">Quant.
                        <input class="col-md-12" style="text-align: center;" type="text" id="txt_qtde" name="txt_qtde" />
                    </span>
                </div>
                <div class="col-md-1" style="margin-left: -3%;">
                    <span for="txt_und">Preço<br>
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

        <form name="frm-envia-venda" id="frm-envia-venda" method="POST" action="<?php echo base_url('fatura/add_venda_balcao'); ?>">

            <input type="hidden" name="tipo_balcao" id="tipo_balcao">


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
                                    <button title="Cadastrar Cliente" type="button" id="btn-pesq-add-cliente" class="btn form-control btn-sm btn-dark mt-3" style="width: 55%;"><i class="fas fa-user-plus"></i></button>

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

                            <div class="row">

                                <div class="col-md-6"><button type="button" id="btn-vendedor" style="width: 100%;" class="btn btn-sm btn-primary">Vendedor</button></div>
                                <div class="col-md-6"><button type="button" id="btn-observacao" style="width: 100%;" class="btn btn-sm btn-primary">Observação</button></div>

                            </div>


                            <div class="row" id="divVendedor" style="height: 80px ;">
                                <div class="col-md-6"><br>
                                    <label for="vendedor_id"> Escolha o Vendedor:</label>
                                    <select class="custom-select mt-2" id="vendedor_id" name="vendedor_id" style="font-weight: bold">
                                        <?php foreach ($vendedores as $vendedor) : ?>
                                            <option style="font-weight: bold" value="<?php echo $vendedor->id; ?>" <?php echo ($vendedor->id == $usuario_logado->vendedor_id ? 'selected' : ''); ?>><?php echo $vendedor->nome; ?> </option>
                                        <?php endforeach;; ?>
                                    </select>
                                </div>
                                <div class="col-md-6"><br>
                                    <label for="dt_venda"> Dt. Venda</label>
                                    <input type="date" style="width: 100%; font-weight: bold;" class="form-control form-control-user-date mt-2" id="dt_venda" name="dt_venda" value="<?php echo date('Y-m-d');?>" />
                                </div>
                            </div>

                            <div class="row" id="divObservacao">
                                <div class="col-md-12">
                                    <span>Observação</span>
                                    <textarea rows="1" id="txt_obs" name="txt_obs" style="width: 100%;"></textarea>
                                </div>
                            </div>

                        </fieldset>

                    </div>
                    <div class="col-md-4">

                        <fieldset style="width: 100%; border:#009999 solid 1px" class="p-3">



                            <div class="row" style="margin-top: -5%;">

                                <div class="col-md-6">
                                   <span>Total Venda</span>
                                   <input type="txt" id="total_venda" name="total_venda" style="width: 100%;  text-align: center; font-size:large; color: red;" class="money2" readonly="true" />
                                </div>
                                <div class="col-md-6">
                                <span>Desconto</span>
                                   <input type="txt" id="total_desconto" name="total_desconto" style="width: 100%; text-align: center; font-size:large; color: blue;" class="money2" />
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="txt" id="total_compra" name="total_compra" style="width: 100%; height: 50px;  text-align: center; font-size: 50px; color: green; border: none;" class="money2 mt-1" readonly="true" />
                                        </div>
                                    </div>
                                </div>

                            </div>


                        </fieldset>


                    </div>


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

            <!-- modal Meio de pagamento Pagamento -->
            <div class="modal fade centered" id="modalEntrada-Venda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">


                            <div class="row">
                                <div class="col-md-4">
                                    <span for="total_venda_finaliza" style="color: #FFF; font-weight: bold;">Total Venda</span>
                                    <input type="text" style="width: 100%; color: green; font-weight: bold; text-align: center; font-size: large;" id="total_venda_finaliza" name="total_venda_finaliza" class="money2" readonly="true" />
                                </div>
                                <div class="col-md-4">
                                    <span for="total_desconto_finaliza" style="color: #FFF; font-weight: bold;">Desconto</span>
                                    <input type="text" style="width: 100%; color: blue; font-weight: bold; text-align: center; font-size: large;" id="total_desconto_finaliza" name="total_desconto_finaliza" class="money2" readonly="true" />
                                </div>
                                <div class="col-md-4">
                                    <span for="total_liquido_finaliza" style="color: #FFF; font-weight: bold;">Total a Pagar</span>
                                    <input type="text" style="width: 100%; color: #009999; font-weight: bold; text-align: center; font-size: large;" id="total_liquido_finaliza" name="total_liquido_finaliza" class="money2" readonly="true" />
                                </div>
                            </div>


                            <p align="center"><span style="font-size:xx-large; color:#FFF">Finalizar Venda</span></p>

                            <!-- Meios de Pagamento -->

                            <div class="form-group row">

                                <div class='col-md-12'>

                                    <fieldset class="border col-md-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>


                                        <div class="row">

                                            <br>
                                            <div class="col-md-6">

                                                <fieldset class="col-md-12 mt-2 mb-2" style="border-top: solid 1px #fff">
                                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Moedas:</strong></i></legend>

                                                    <div class="row">

                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <span for="dinheiro" style="color: #FFF; font-weight: bold;">Dinheiro</span>
                                                                    <input type="text" style="width: 100%; color: green; font-weight: bold; text-align: right; font-size: large;" id="dinheiro" name="dinheiro" class="money2" autocomplete="off" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <span for="pix" style="color: #FFF; font-weight: bold;">Pix</span>
                                                                    <input type="text" style="width: 100%; color: blue; font-weight: bold; text-align: right; font-size: large;" id="pix" name="pix" class="money2" autocomplete="off" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <span for="cartao" style="color: #FFF; font-weight: bold;">Cartão</span>
                                                                    <input type="text" style="width: 100%; color: #009999; font-weight: bold; text-align: right; font-size: large;" id="cartao" name="cartao" class="money2" autocomplete="off" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <span for="duplicata" style="color: #FFF; font-weight: bold;">Duplicata</span>
                                                                    <input type="text" style="width: 100%; color: red; font-weight: bold; text-align: right; font-size: large;" id="duplicata" name="duplicata" class="money2" autocomplete="off" />
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <button type="button" style="width: 100%;" class="btn btn-sm btn-primary" id="btn-listar-contas" data-toggle="modal" data-target="#modal-contas-receber"><i class="fas fa-plus-circle"></i>&nbsp;Parcelar Duplicata</button>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-6">

                                                        </div>

                                                    </div>

                                                </fieldset>


                                            </div>

                                            <div class="col-md-6">

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TOTAL RECEBIDO" />
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="text" name="total_recebido" id="total_recebido" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:#FFF; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TROCO" />
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="text" id="troco" name="troco" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:black; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </fieldset>
                                </div>

                            </div>


                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success" type="button" id="btn-finalizar-venda">Finalizar Venda [ F4 ]</button>
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
            </div>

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

                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" name="edit_produto_descr" id="edit_produto_descr" style="text-align: center; font-size: large; width: 100%; color: red; border:none" readonly="true" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <span for="edit_preco" style="font-weight: bold;">Preço</span>
                                    <input type="text" style="width: 100%; font-weight: bold; text-align: center; font-size: large;" id="edit_preco" class="money2" autocomplete="off" />
                                </div>
                                <div class="col-md-3">
                                    <span for="edit_qtde" style="font-weight: bold;">Qtde.</span>
                                    <input type="text" style="width: 100%; font-weight: bold; text-align: center; font-size: large;" id="edit_qtde" class="money2" autocomplete="off" />
                                </div>
                                <div class="col-md-3">
                                    <span for="edit_desconto" style="font-weight: bold;">Desconto</span>
                                    <input type="text" style="width: 100%; font-weight: bold; text-align: center; font-size: large;" id="edit_desconto" class="money2" autocomplete="off" />
                                </div>
                                <div class="col-md-3">
                                    <span for="edit_vlr_total" style="font-weight: bold;">Total</span>
                                    <input type="text" style="width: 100%; font-weight: bold; text-align: center; font-size: large;" id="edit_vlr_total" class="money2" autocomplete="off" readonly="true" />
                                </div>

                                <input type="hidden" id="edit_chave" name="edit_chave" />

                            </div>



                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success" type="button" id="btn-edit-success">Gravar Alteração</button>
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
            </div>

            <!-- tabela para inserção de dados -->
            <div id="produtos"></div>

            <!-- tabela para inserção de dados contas a receber -->
            <div id="cta_receber"></div>


        </form>



    <?php endif; ?>
    <?php if ($usuario_permissoes->acessa_filial === '0') : ?>

        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
            <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
        </div>


    <?php endif; ?>




    <!-- modal Pesquisar Produtos para Adicionar a Venda   -->
    <div class="modal fade" id="buscar-prod-descr" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <p align="Center"><strong style="font-size: x-large">Pesquisar Produtos por Descrição</strong></p>
                <div class="col-md-5">
                    <strong>Nome do Produto</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="pesq_prod_descr" id="pesq_prod_descr" autocomplete="off">
                </div>

                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                    <table width="100%" cellspacing="0" id="tabela_pesq_prod">
                        <thead style="background-color: #009999; color: #fffafa">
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