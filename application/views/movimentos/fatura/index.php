<div class="container" style="margin-top: 10%">


    <div style=" width: 100%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">Vendas & Faturamento</strong><br>
                    <strong style="text-align: center; font-size: 15px">Balcão</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos/fatura'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    
                </div>

            <?php if ($message = $this->session->flashdata('sucesso')) : ?>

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


            <?php if ($message = $this->session->flashdata('error')) : ?>

                <div class="row">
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


            <?php if ($usuario_permissoes->acessa_filial === '1') : ?>




                <div class="form-group row col-md-12  mt-3">

                    <div class="col-md-2  nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="height: 250px">
                        <a title="Dados Produtos " class="nav-link active btn btn-info" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-user-friends"></i><br>Produtos</strong></a> <br>
                        <a title="Dados Clientes" class="nav-link btn btn-info" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false" aria-label="center" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-shopping-basket"></i><br>Clientes</strong></a> <br>
                        <a title="Finalização da Venda" class="nav-link btn btn-info" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false" style="height: 70px; width: 100%; text-align: center "><strong style="text-align: center"><i class="fas fa-business-time"></i><br>Finalização</strong></a>
                    </div>

                    <div class="col-md-10 ml-0">

                        <form class="user" method="POST" action="<?php echo base_url('Fatura/add_venda_crediario'); ?>" id="form-venda" name="form_add" enctype="multipart/form-data" accept-charset="utf-8">


                            <div class="tab-content" id="v-pills-tabContent">

                                <!-- itens do Faturamento-->
                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">

                                    <div class="form-group row">

                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/produtos1.fw.png') ?>" style="height: 100%">
                                        </div>

                                        <div class="row col-md-11">


                                            <fieldset class="border p-2 col-md-12">
                                                <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Parametros Pesquisa Produtos:</strong></i></legend>

                                                <div class="form-group row">

                                                    <!-- Campo tipo de pesquisa de dados -->
                                                    <div class="col-md-5">
                                                        <div class="custom-control custom-radio custom-control-inline mt-2">
                                                            <input type="radio" id="prod_cod" name="tipo_pesq" class="custom-control-input" value="1" <?php echo set_checkbox('tipo_pesq', '1') ?>>
                                                            <label class="custom-control-label pt-1" for="prod_cod"><strong>Código</strong></label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="prod_ean" name="tipo_pesq" class="custom-control-input" value="2" <?php echo set_checkbox('tipo_pesq', '2') ?> checked="">
                                                            <label class="custom-control-label pt-1" for="prod_ean"><strong>EAN</strong></label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="prod_d" name="tipo_pesq" class="custom-control-input" value="3" <?php echo set_checkbox('tipo_pesq', '3') ?>>
                                                            <label class="custom-control-label pt-1" for="prod_d"><strong>Nome</strong></label>
                                                        </div>
                                                    </div>

                                                    <!-- campo Buscar dados-->
                                                    <div class="ui-widget col-md-5 mt-2">
                                                        <input id="buscar_produtos" class="search form-control form-control-user" name="pesq" placeholder="Qual produto você está buscando?">
                                                    </div>
                                                    <div class="ui-widget col-md-2">
                                                        <button type="button" class="btn btn-primary" name="btn-buscar-prod" id="btn-buscar-prod"><strong>Buscar</strong></button>
                                                    </div>

                                                </div>
                                            </fieldset>
                                            <div class="row col-md-12">
                                                <fieldset class="border p-2 col-md-6">
                                                    <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong>Dados do Produto Selecionado:</strong></i></legend>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input type="text" id="prod_descr" name="prod_descr" class="form-control form-control-user" style="font-weight: bold; color: #900; text-align: center" />
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-md-3">
                                                            <label id="lbl-preco"><strong>Tipo Preço</strong></label>
                                                            <select class="custom-select" id="tipo_preco" name="tipo_preco" style="font-weight: bold; color: #900; text-align: center">
                                                                <option value="avista" selected>Avista</option>
                                                                <option value="aprazo">Aprazo</option>
                                                                <option value="atacado">Atacado</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-md-3">
                                                            <label><strong>P.Unitário</strong></label>
                                                            <input type="text" id="prod_preco" name="prod_preco" class="form-control form-control-user money4" style="font-weight: bold; color: #900; text-align: center" />
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label><strong>Desconto</strong></label>
                                                            <input type="text" id="prod_desconto" name="prod_desconto" class="form-control form-control-user money4" style="font-weight: bold; color: #900; text-align: center" />
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label><strong>Quant.</strong></label>
                                                            <input type="text" id="prod_qtde" name="prod_qtde" class="form-control form-control-user" style="font-weight: bold; color: #900; text-align: center" />
                                                        </div>

                                                    </div>
                                                    <div class="row mt-1">

                                                        <div class="col-md-6">
                                                            <label><strong>Total do Produto:</strong></label>
                                                            <input type="text" id="prod_vlr_total" class="form-control form-control-user" style="font-weight: bold; color: #900; text-align: center" />
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label id="lbl-retirada"><strong>Retirada</strong></label>
                                                            <select class="custom-select" id="retirada" name="retirada" style="font-weight: bold; color: #900;">
                                                                <option value="entregue" selected>1=Entregue</option>
                                                                <option value="entrega">2=Entrega</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-md-3">
                                                            <button type="button" id="btn-incluir-produtos" class="btn btn-success btn-sm mt-2 col-md-12" value="Incluir-produtos"><strong>Incluir Produto</strong></button>
                                                        </div>

                                                    </div>
                                                </fieldset>
                                                <fieldset class="border p-2 col-md-6">
                                                    <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong>Resumo Produtos Adicionados:</strong></i></legend>

                                                    <div class="form-group row col-12">
                                                        <div class="col-md-7 ml-1">
                                                            <strong>Total Produtos:</strong>
                                                            <input type="text" name="total_prod" id="total_prod" class="form-control form-control-user money" style="font-weight: bold; color: #990000; text-align: right" />

                                                            <strong>Desc.:</strong>
                                                            <input type="text" name="total_desconto" id="total_desconto" class="form-control form-control-user money" style="font-weight: bold; color: #000; text-align: right" />

                                                            <strong>Total a Pagar:</strong>
                                                            <input type="text" name="total_pagar" id="total_pagar" class="form-control form-control-user money" style="font-weight: bold; color: #00c; text-align: right" />
                                                        </div>
                                                        <div class="col-md-3 mt-5 ml-4">
                                                            <button type="button" class="btn btn-dark" id="btn-listar_produtos" value="Listar-Produtos" data-toggle="modal" data-target="#modal-prod-adicionados"><strong>Listar Produtos</strong>

                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <!-- tela dados do Cliente -->
                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">

                                    <div class="form-group row">

                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/cabecalho1.fw.png') ?>" style="height: 100%">
                                        </div>

                                        <div class="col-md-11">

                                            <fieldset class="border p-2 col-md-12">
                                                <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Venda:</strong></i></legend>

                                                <div class="form-group row">
                                                    <div class="col-md-6">
                                                        <label><strong>Cliente:</strong></label>
                                                        <input type="text" id="cliente_nome" name="cliente_nome" class="form-control form-control-user" style="font-weight: bold; color: #900; text-align: center" />
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label><strong>CPF ou CNPJ</strong></label>
                                                        <input type="text" id="cliente_cpf_cnpj" name="cliente_cpf_cnpj" class="form-control form-control-user cpf" style="font-weight: bold; color: #900; text-align: center" />
                                                    </div>

                                                    <input type="hidden" id="cliente_id" name="cliente_id">

                                                    <div class="col-md-3 mt-3">
                                                        <button type="button" id="btn-pesq-add-cliente" title='Adicionar Clientes Cadastrados a Venda' class='btn btn-success'><i class="fas fa-search"></i></button>
                                                        <button type="button" id="btn-pesq-remove-cliente" title='Remove Cliente Cadastrado da Venda' class='btn btn-google'><i class="fas fa-search-minus"></i></button>
                                                        <button type="button" id="btn-pesq-novo-cliente" title='Remove Cliente Cadastrado da Venda' class='btn btn-primary'><i class="fas fa-user-plus"></i></button>
                                                    </div>


                                                </div>

                                                <div class="form-group row">

                                                    <div class="col-md-6">
                                                        <label><strong>Vendedor:</strong></label>
                                                        <select class="custom-select" id="vendedor_id" name="vendedor_id" style="font-weight: bold">
                                                            <?php foreach ($vendedores as $vendedor) : ?>
                                                                <option style="font-weight: bold" value="<?php echo $vendedor->id; ?>"><?php echo $vendedor->nome; ?> </option>
                                                            <?php endforeach;; ?>

                                                        </select>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label><strong>Data</strong></label>
                                                        <input style="font-weight: bold" type="date" class="form-control form-control-user date mt-0" name="dt_venda" id="dt_venda" value="<?php echo date('Y-m-d'); ?>" required>
                                                        <?php echo form_error('teste', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>


                                                </div>


                                                <div class="form-group row">


                                                    <div class="col-md-4">
                                                        <label><strong>Canal Vendas:</strong></label>
                                                        <select class="custom-select" name="origem_fatura" id="origem_fatura" style="font-weight: bold">
                                                            <?php foreach ($canalvendas as $canal) : ?>
                                                                <option style="font-weight: bold" value="<?php echo $canal->canal_id; ?>" <?php echo ($canal->canal_id == '1' ? 'selected' : ''); ?>><?php echo $canal->descr_canal; ?> </option>
                                                            <?php endforeach;; ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-5">
                                                        <label><strong>Tipo Crediário:</strong></label>
                                                        <select class="custom-select" id="tipo_crediario" name="tipo_crediario" style="font-weight: bold">
                                                            <option style="font-weight: bold" value="Proprio">Próprio</option>
                                                            <option style="font-weight: bold" value="Financeira">Financeira</option>
                                                        </select>
                                                    </div>

                                                </div>




                                            </fieldset>

                                        </div>

                                    </div>

                                </div>

                                <!-- Tela de Finalização -->
                                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">


                                    <div class="form-group row">

                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/finalizacao1.fw.png') ?>" style="height: 100%">
                                        </div>

                                        <div class="col-md-11">


                                            <fieldset class="border col-md-12" style="height: 280px;">
                                                <legend class="font-small"><i class="fas fa-business-time"></i>&nbsp;<strong> Dados de Encerramento da Venda:</strong></legend>



                                                <div class="form-group row" style="height: 245px; border: none">

                                                    <fieldset class="ml-3 col-md-6">
                                                        <legend class="font-small"><i class="far fa-clipboard"></i>&nbsp;<strong> Forma de pagamentos:</strong></legend>

                                                        <div class="col-md-4  nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="horizontal" style="height: 30px">
                                                            <a title="Meios Pagamentos " class="nav-link active centered  btn-sm" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-pgto" role="tab" aria-controls="v-pills-pgto" aria-selected="true" style="height: 20px; width: 100%;"><strong style="text-align: center">Meios Pgto</strong></a> <br>
                                                            <a title="Observações" class="nav-link centered btn-sm" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-obs" role="tab" aria-controls="v-pills-obs" aria-selected="false" style="height: 20px; width: 100%; text-align: center "><strong style="text-align: center">Observações</strong></a>
                                                        </div>



                                                        <div class="tab-content" id="v-pills-tabContent">

                                                            <!-- Meios de Pagamento-->
                                                            <div class="tab-pane fade show active" id="v-pills-pgto" role="tabpanel" aria-labelledby="v-pills-home-tab">



                                                                <div class="form-group row">

                                                                    <div class="col-md-6">
                                                                        <fieldset class="col-md-12" style="border:#0f6848 1px solid; height: 60px;">
                                                                            <legend class="font-small"><i class="fas fa-comments-dollar"></i>&nbsp;<strong>Dados Entrada:</strong></legend>

                                                                            <div class="row">
                                                                                <div class="col-md-3">
                                                                                    <button type="button" class="btn btn-sm btn-success" id="lanca-entrada-venda"><i class="fas fa-plus-circle"></i></button>
                                                                                </div>
                                                                                <div class="col-md-8 ml-1">
                                                                                    <input type="text" id="total_entrada" name="total_entrada" class="form-control form-control-user money2" style="text-align:right" readonly="true" />
                                                                                </div>
                                                                            </div>


                                                                        </fieldset>

                                                                        <fieldset class="col-md-12" style="border:#0f6848 1px solid;  height: 60px;">
                                                                            <legend class="font-small"><i class="fas fa-comments-dollar"></i>&nbsp;<strong>Dados Duplicatas</strong></legend>
                                                                            <div class="row">
                                                                                <div class="col-md-3">
                                                                                    <button type="button" class="btn btn-sm btn-success" id="btn-listar-contas" data-toggle="modal" data-target="#modal-contas-receber"><i class="fas fa-plus-circle"></i></button>
                                                                                </div>
                                                                                <div class="col-md-8 ml-1">
                                                                                    <input type="text" id="total_receber" name="total_receber" class="form-control form-control-user money2" style="text-align:right" readonly="true" />
                                                                                </div>
                                                                            </div>

                                                                        </fieldset>

                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <fieldset class="col-md-10 ml-2" style="border:#0f6848 1px solid;  height: 120px;">
                                                                            <legend class="font-small"><i class="fas fa-comments-dollar"></i>&nbsp;<strong>Plano:</strong></legend>
                                                                            <div class="col-md-12 mt-3" style="text-align: center">

                                                                                <input type="text" id="plano" name="plano_duplicata" style="color: #900; width: 100px; text-align: center; border: none; font-weight: 900; font-size: x-large">

                                                                            </div>
                                                                        </fieldset>
                                                                    </div>



                                                                </div>


                                                            </div>

                                                            <!-- Observação -->
                                                            <div class="tab-pane fade" id="v-pills-obs" role="tabpanel" aria-labelledby="v-pills-messages-tab">


                                                                <textarea name="obs" class="col-md-12" style="height: 180px"></textarea>



                                                            </div>


                                                        </div>


                                                    </fieldset>

                                                    <fieldset class=" ml-3 col-md-5">
                                                        <legend class="font-small"><i class="fas fa-comments-dollar"></i>&nbsp;<strong> Finalizar Venda:</strong></legend>



                                                        <div class="col-md-12">
                                                            <button type="submit" id='btn-grava-venda' class="btn btn-success btn-icon-split btn-lg col-md-12">
                                                                <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                                                <span class="text">Gravar Venda</span>

                                                            </button>
                                                        </div>

                                                        <hr>


                                                        <div class="col-md-12">
                                                            <button type="button" id='btn-gravar-orcamento' class="btn btn-primary btn-icon-split btn-lg col-md-12">
                                                                <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                                                <span class="text">Gerar Orçamento</span>

                                                            </button>
                                                        </div>

                                                        <hr>




                                                    </fieldset>

                                                </div>

                                            </fieldset>

                                        </div>

                                    </div>

                                </div>
                                <!-- Fim da Tela de Finalização -->

                            </div>


                            <!-- tabela para inserção de dados -->
                            <div id="produtos"></div>

                            <!-- tabela para inserção de dados contas a receber -->
                            <div id="cta_receber"></div>

                            <!-- tabela para inserção de dados pgto entrada -->
                            <div id="dados_pgto_entrada"></div>


                        </form>


                        <!-- Modal formulario de itens selecionados -->
                        <div class="modal fade centered" id="modal-prod-adicionados" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <center>Produtos Listados</center>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        <table id="produtos-adicionados">
                                            <thead>
                                                <tr>
                                                    <th style="background-color: brown; color: #fff; width: 50px;"><strong>nº</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 100px;"><strong>Código</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 600px;"><strong>Descrição</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 100px; text-align: right"><strong>Preco</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 100px; text-align: right"><strong>Desconto</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 50px; text-align: right"><strong>Qtde.</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 100px; text-align: right"><strong>Total</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 150px; text-align: right"><strong>T. Entrega</strong></th>
                                                    <th style="background-color: brown; color: #fff; width: 50px; text-align: center"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="produtos_tabela">

                                            </tbody>
                                            <tfoot>

                                            </tfoot>
                                        </table>


                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fim do modal de itens selecionados -->

                        <!-- Modal formulario contas a receber -->
                        <div class="modal fade centered" id="modal-contas-receber" tabindex="-1" role="dialog">


                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                                    <div class="modal-header">

                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        <p align="center"><span style="color:#FFF; font-size: x-large;">Duplicatas ( Contas a Receber )</span></p>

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

                        <!-- Fim do modal de itens selecionados -->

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


                        <!-- modal Cadastrar cliente   -->
                        <div class="modal fade" id="modal-cad-cliente" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">


                                    <form class="user" method="POST" name="form_add" id='form-novo-cliente' style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                        <div class="custom-control custom-radio custom-control-inline mt-2">
                                            <input type="radio" id="pessoa_fisica" name="cliente_tipo" class="custom-control-input" value="1" <?php echo set_checkbox('cliente_tipo', '1') ?> checked="">
                                            <label class="custom-control-label pt-1" for="pessoa_fisica" style="color: white"><strong>Pessoa física</strong></label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="pessoa_juridica" name="cliente_tipo" class="custom-control-input" value="2" <?php echo set_checkbox('cliente_tipo', '2') ?>>
                                            <label class="custom-control-label pt-1" for="pessoa_juridica" style="color: white"><strong>Pessoa jurídica</strong></label>
                                        </div>


                                        <fieldset class="mt-4 border p-2">
                                            <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Cliente</strong></i></legend>

                                            <div class="form-group row">
                                                <div class="col-md-4">
                                                    <label class='pessoa_fisica' style="color: white"><strong>Nome do Cliente *</strong></label>
                                                    <label class='pessoa_juridica' style="color: white">Razão Social *</label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="cliente_nome" value="<?php echo set_value('cliente_nome'); ?>">
                                                    <?php echo form_error('cliente_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class='pessoa_fisica' style="color: white"><strong>Apelido do Cliente *</strong></label>
                                                    <label class='pessoa_juridica' style="color: white"><strong>Nome Fantasia * </strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_apelido" value="<?php echo set_value('cliente_apelido'); ?>">
                                                    <?php echo form_error('cliente_apelido', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="pessoa_fisica" style="color: white"><strong>Data Nascimento</strong></label>
                                                    <label class="pessoa_juridica" style="color: white"><strong>Data Constituição</strong></label>
                                                    <input type="date" class="form-control form-control-user-date" name="cliente_dt_nascimento" value="<?php echo set_value('cliente_dt_nascimento'); ?>">
                                                    <?php echo form_error('cliente_dt_nascimento', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Celular</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_fone" value="<?php echo set_value('cliente_fone'); ?>">
                                                    <?php echo form_error('cliente_fone', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>

                                            <div class="form-group row">

                                                <div class="col-md-2">

                                                    <div class="pessoa_fisica">

                                                        <label style="color: white"><strong>CPF do Cliente *</strong></label>
                                                        <input type="text" class="form-control form-control-user cpf" name="cliente_cpf" value="<?php echo set_value('cliente_cpf'); ?>">
                                                        <?php echo form_error('cliente_cpf', '<small class="form-text text-danger">', '</small>') ?>

                                                    </div>

                                                    <div class="pessoa_juridica">

                                                        <label style="color: white"><strong>CNPJ do Cliente *</strong></label>
                                                        <input type="text" class="form-control form-control-user cnpj" name="cliente_cnpj" value="<?php echo set_value('cliente_cnpj'); ?>">
                                                        <?php echo form_error('cliente_cnpj', '<small class="form-text text-danger">', '</small>') ?>


                                                    </div>

                                                </div>
                                                <div class="col-md-2">

                                                    <div class="pessoa_juridica">
                                                        <label class="pessoa_juridica" style="color: white"><strong>IE do Cliente</strong></label>
                                                    </div>

                                                    <div class="pessoa_fisica">
                                                        <label class="pessoa_fisica" style="color: white"><strong>RG do Cliente</strong></label>
                                                    </div>

                                                    <input type="text" class="form-control form-control-user" name="cliente_rg_ie" value="<?php echo set_value('cliente_rg_ie'); ?>">
                                                    <?php echo form_error('cliente_rg_ie', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label style="color: white"><strong>Email</strong></label>
                                                    <input type="email" class="form-control form-control-user" name="cliente_email" value="<?php echo set_value('cliente_email'); ?>">
                                                    <?php echo form_error('cliente_email', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Fone Fixo</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_fone2" value="<?php echo set_value('cliente_fone2'); ?>">
                                                    <?php echo form_error('cliente_fone2', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>
                                            <div class="form-group row pessoa_fisica">

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Estado Civil</strong></label>
                                                    <select class="custom-select" name="cliente_est_civil">
                                                        <option value="Casado">Casado</option>
                                                        <option value="Solteiro">Solteiro</option>
                                                        <option value="União Estável">União Estável</option>
                                                        <option value="Outros">Outros</option>
                                                    </select>

                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Nome do Pai</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_pai" value="<?php echo set_value('cliente_pai'); ?>">
                                                    <?php echo form_error('cliente_pai', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Nome da Mãe</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_mae" value="<?php echo set_value('cliente_mae'); ?>">
                                                    <?php echo form_error('cliente_mae', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>



                                            </div>
                                        </fieldset>

                                        <fieldset class="mt-4 border p-2">

                                            <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Cliente</strong></i></legend>
                                            <div class="form-group row">

                                                <div class="col-md-2">
                                                    <label style="color: white">Cep *</label>
                                                    <input type="text" class="form-control form-control-user cep" id="cep" name="cliente_cep" value="<?php echo set_value('cliente_cep'); ?>">
                                                    <?php echo form_error('cliente_cep', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Estado *</strong></label>
                                                    <input type="text" class="form-control form-control-user uf" id="uf" name="cliente_uf" value="<?php echo set_value('cliente_uf'); ?>">
                                                    <?php echo form_error('cliente_uf', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Cidade *</strong></label>
                                                    <input type="text" class="form-control form-control-user cidade" id="cidade" name="cliente_xmunicipio" value="<?php echo set_value('cliente_xmunicipio'); ?>">
                                                    <?php echo form_error('cliente_xmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Bairro *</strong></label>
                                                    <input type="text" class="form-control form-control-user" id="bairro" name="cliente_bairro" value="<?php echo set_value('cliente_bairro'); ?>">
                                                    <?php echo form_error('cliente_bairro', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Endereço *</strong></label>
                                                    <input type="text" class="form-control form-control-user rua" id="rua" name="cliente_endereco" value="<?php echo set_value('cliente_endereco'); ?>">
                                                    <?php echo form_error('cliente_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>IBGE *</strong></label>
                                                    <input type="text" class="form-control form-control-user rua" id="ibge" name="cliente_cmunicipio" value="<?php echo set_value('cliente_cmunicipio'); ?>">
                                                    <?php echo form_error('cliente_cmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>

                                        </fieldset>

                                        <fieldset class="mt-4 border p-2">

                                            <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Configurações</strong></i></legend>

                                            <div class="form-group row">

                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Ativo * </strong></label>
                                                    <select class="custom-select" name="cliente_ativo">
                                                        <option value="0">Não</option>
                                                        <option value="1">Sim</option>
                                                    </select>

                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>(Motivo) - Ativo *</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_motivo_ativo" value="<?php echo set_value('cliente_motivo_ativo'); ?>">
                                                    <?php echo form_error('cliente_motivo_ativo', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Crédito (Compra) *</strong></label>
                                                    <input type="text" class="form-control form-control-user" name="cliente_credito_liberado" value="<?php echo set_value('cliente_credito_liberado'); ?>">
                                                    <?php echo form_error('cliente_credito_liberado', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Dt. Credito *</strong></label>
                                                    <input type="date" class="form-control form-control-user-date" name="cliente_dt_credito" value="<?php echo set_value('cliente_dt_credito'); ?>">
                                                    <?php echo form_error('cliente_dt_credito', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>

                                        </fieldset>




                                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                                    </form>

                                    <div class="modal-footer">

                                        <button type="button" class="btn btn-secondary" data-dismiss="modal"> <a href="<?php base_url('clientes'); ?>">Fechar</a></button>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- modal Pesquisar Estoque   -->
                        <div class="modal fade" id="modal-pesq-est-prod" tabindex="-1" style="background-color: darkgray" aria-width aria-labelledby="addmodal" aria-hidden="true">
                            <div class="modal-dialog modal-open modal-dialog-centered">
                                <div class="modal-content">
                                    <p align="Center"><strong style="font-size: x-large">Pesquisar Estoque de Filiais</strong>
                                        <br>
                                        <input type="text" style="border: none; text-align: center; color: #003399; font-weight: bold" id="nome_do_produto_pesq_est">

                                    </p>

                                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                        <table width="100%" cellspacing="0" id="tabela-modal-pesq-est-prod">
                                            <thead style="background-color: #009999; color: #fffafa">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Filial</th>
                                                    <th>Qtde</th>
                                                </tr>
                                            </thead>

                                            <tbody id="dados-tabela-modal-pesq-est-prod">

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- modal Meio de pagamento (entrada) -->
                        <div class="modal fade centered" id="modalEntrada-Venda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                                    <div class="modal-header">
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">


                                        <p align="center"><span style="font-size:xx-large; color:#FFF">Lancaçento Entrada</span></p>

                                        <!-- Meios de Pagamento -->

                                        <div class="form-group row">

                                            <div class='col-md-12'>

                                                <fieldset class="border col-md-12">
                                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>
                                                    <div class="row">

                                                        <div class="col-md-12">
                                                            <label><strong style="color: #FFF">Centro de Custo</strong></label>
                                                            <select class="custom-select" name="ccusto_pgto_entrada" id="ccusto_pgto_entrada">
                                                                <?php foreach ($custos as $pai) : ?>
                                                                    <option value="<?php echo $pai->cod_reduzido; ?>">

                                                                        <?php
                                                                        if (intval(substr($pai->codigo, 0, 2), 10)  < 1) {
                                                                            echo  $pai->codigo . ' - ' . $pai->descricao;
                                                                        } elseif (intval(substr($pai->codigo, 3, 4), 10) < 1) {
                                                                            echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) . $pai->descricao;
                                                                        } elseif (intval(substr($pai->codigo, 6, 7), 10) < 1) {
                                                                            echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) . $pai->descricao;
                                                                        } elseif (intval(substr($pai->codigo, 9, 10), 10) < 1) {
                                                                            echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) . $pai->descricao;
                                                                        }; ?>

                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div class="row">

                                                        <div class="col-md-2">
                                                            <label><strong style="color: #FFF">Doc.</strong></label>
                                                            <select class="custom-select" name="tipo_pgto" id="tipo_pgto">
                                                                <option value="Dinheiro">Dinheiro</option>
                                                                <option value="Cartao">Cartão</option>
                                                                <option value="Transferencia">Transferência</option>
                                                                <option value="Deposito">Deposito</option>
                                                                <option value="Pix">Pix</option>
                                                            </select>

                                                        </div>
                                                        <div class="col-md-5">
                                                            <label><strong style="color: #FFF">Complemento.</strong></label>
                                                            <input type='text' class="form-control form-control-user form-control-sm" name="complemento_pgto" id="complemento_pgto">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label><strong style="color: #FFF">Valor</strong></label>
                                                            <input type='text' class="form-control form-control-user form-control-sm money2" name="vlr_pgto" id="vlr_pgto" style="text-align:right">
                                                        </div>
                                                        <div class="col-md-3">

                                                            <button type="button" id="add_pgto_recibo" class="btn btn-form-control-user btn-dark mt-3">Adicionar Pgto</button>

                                                        </div>
                                                    </div>

                                                    <div class="row" id="div_pgto">

                                                        <div class="col-md-12">
                                                            <br>
                                                            <div class="table-responsive table-striped">
                                                                <table width="100%" cellspacing="0" id="tabela_recibo_pgto">
                                                                    <thead style="background-color: #808080; color: #fffafa; font-size: 14px;">
                                                                        <tr>
                                                                            <th style="display: none;">Chave Pgto</th>
                                                                            <th>Meio Pgto</th>
                                                                            <th>Complemento</th>
                                                                            <th style="text-align:right">Valor</th>
                                                                            <th style="text-align:right">Ações</th>
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody id="dados-recibo_pgto">

                                                                    </tbody>
                                                                </table>


                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div><br></div>



                                                </fieldset>
                                            </div>

                                        </div>


                                        <!-- Histórico -->
                                        <div class="form-group row">


                                            <div class='col-md-6'>

                                            </div>

                                            <div class='col-md-6'>
                                                <fieldset class="border col-md-12" style="height: 100px;">
                                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Total Entrada</strong></i></legend>

                                                    <div class="row">

                                                        <div class="col-md-12">

                                                            <input type="text" id="temp_total_entrada" name="temp_total_entrada" class="money2" style="font-size: xx-large; text-align:center;height: 70px; width: 330px; border:none; background-color: transparent;" />


                                                        </div>

                                                    </div>

                                                    <div><br></div>

                                                </fieldset>
                                            </div>


                                        </div>

                                    </div>

                                    <div id="dados_pgto"></div>



                                    <div class="modal-footer">
                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


            <?php endif; ?>

            <?php if ($usuario_permissoes->acessa_filial === '0') : ?>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                </div>


            <?php endif; ?>



        </div>