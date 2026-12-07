

<div class="row justify-content-center" style="margin-top:1%">
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 

           <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                       <strong style=" font-size: x-large">HISTORICO ENTRADA/SAIDA DE PRODUTOS</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos/detalhes/?produto=' . $produto->prod_id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <?php if (isset($produtos)) : ?>
                        <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-sm btn-success" data-whatever="@getbootstrap"><i class="far fa-plus-square"></i>&nbsp;<strong>Cadastrar Novo</strong></a>
                        <?php endif; ?>
                    </div>
                </div>   
            </div>
        </div>    
    </div>
</div>
       

            <div class="form-group row">

                <input type="hidden" id="prod_id" value="<?php echo $produto->prod_id; ?>" />


                <div class="col-md-2">
                    <label><strong>Cód. de Barras</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="prod_cod_barra" id="prod_cod_barra" style="font-weight: bold;" value="<?php echo $produto->prod_cod_barra; ?>">
                </div>
                <div class="col-md-5">
                    <label><strong>Nome do Produto</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="prod_descr" id="prod_descr" style="font-weight: bold;" value="<?php echo $produto->prod_descr; ?>">
                </div>
                <div class="col-md-1">
                    <label><strong>Unidade</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="prod_und_varejo" id="prod_und_varejo" style="font-weight: bold;" value="<?php echo $produto->prod_und_varejo; ?>">
                </div>

                <div class="col-md-2">
                    <label><strong>Periodo Inicial</strong></label>
                    <input type="date" class="form-control form-control-user form-control-sm mt-0" name="periodo_inicial" id="periodo_inicial" style="font-weight: bold; text-align: center;" placeholder="Ex: <?php echo date('m') ?>/<?php echo date('Y') ?>">
                </div>

                <div class="col-md-2">
                    <label><strong>Periodo Final</strong></label>
                    <input type="date" class="form-control form-control-user form-control-sm mt-0" name="periodo_final" id="periodo_final" style="font-weight: bold; text-align: center;" placeholder="Ex: <?php echo date('m') ?>/<?php echo date('Y') ?>">
                </div>


            </div>
            <p align="center">

                <button type="button" class="btn btn-formcontrol btn-primary" id="btn-buscar-historico-produto">Buscar Dados</button>

            </p>

            <div class="row" id="painelResumoHistorico">


                <div class="col-md-6">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center;">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Entradas</strong><br>
                            <button type="button" title="Visualizar Compras/Entradas do Produto" class="btn btn-link" id="btn-view-entradas"><i class="fas fa-search"></i></button>
                        </div>

                        <div class="row">

                            <div class="col-md-4 p-4">
                                <span><strong>Ult. Compra</strong>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="entrada_ult_compra" id="entrada_ult_compra" style="color: blue; font-weight: bold;">
                                </span>
                            </div>
                            <div class="col-md-4 p-4">
                                <span><strong>Compras</strong>
                                    <input type="text" style="text-align: center; color: blue; font-weight: bold;" class="form-control form-control-user form-control-sm" name="entrada_qtde_compras" id="entrada_qtde_compras" style="font-weight: bold;">
                                </span>
                            </div>
                            <div class="col-md-4 p-4">
                                <span><strong>Valor Compras</strong>
                                    <input type="text" style="text-align: right; color: blue; font-weight: bold;" class="form-control form-control-user form-control-sm" name="entrada_custo" id="entrada_custo" style="font-weight: bold;">
                                </span>
                            </div>

                        </div>


                    </div>


                </div>

                <div class="col-md-6">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center;">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Saidas</strong><br>
                            <button type="button" title="Visualizar Saidas do Produto" class="btn btn-link" id="btn-view-saidas"><i class="fas fa-search"></i></button>

                        </div>

                        <div class="row">

                            <div class="col-md-4 p-4">
                                <span><strong>Ult. Saida</strong>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="saidas_ult_saida" id="saidas_ult_saida" style="font-weight: bold; color:green">
                                </span>
                            </div>
                            <div class="col-md-4 p-4">
                                <span><strong>Qtde.Saidas</strong>
                                    <input type="text" style="text-align: center; font-weight: bold; color:green" class="form-control form-control-user form-control-sm" name="saidas_qtde" id="saidas_qtde" style="font-weight: bold;">
                                </span>
                            </div>
                            <div class="col-md-4 p-4">
                                <span><strong>Valor Saidas</strong>
                                    <input type="text" style="text-align: right; font-weight: bold; color:green" class="form-control form-control-user form-control-sm" name="saidas_valor" id="saidas_valor" style="font-weight: bold;">
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>





    <!-- Listagem Compras -->
    <div class="modal fade centered" id="modalEntradas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color: #009999; font-weight: bold; font-weight: bolder;">×</span>
                    </button>
                </div>

                <div class="modal-body" id='vendas-ccx'>
                    <p align="center" style="font-size: large;"><strong>Histórico Entradas de Produtos</strong></p>
                    <div class="form-group row">


                        <div class="col-md-2">
                            <label><strong>Cód. de Barras</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="prod_cod_barra" id="prod_cod_barra" style="font-weight: bold;" value="<?php echo $produto->prod_cod_barra; ?>">
                        </div>
                        <div class="col-md-5">
                            <label><strong>Nome do Produto</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="prod_descr" id="prod_descr" style="font-weight: bold;" value="<?php echo $produto->prod_descr; ?>">
                        </div>
                        <div class="col-md-1">
                            <label><strong>Unidade</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm mt-0" name="prod_und_varejo" id="prod_und_varejo" style="font-weight: bold;" value="<?php echo $produto->prod_und_varejo; ?>">
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-md-12">
                            <div class="table-responsive table-striped">
                                <table width="100%" class="dataTable" cellspacing="0" id="tabela_entradas">
                                    <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                        <tr>
                                            <th style="display:none">#</th>
                                            <th>Num.Doc</th>
                                            <th>Dt. Entrada</th>
                                            <th style="text-align: center;">Emitente ( Nome Fantasia )</th>
                                            <th style="text-align: center;">Preço Compras</th>
                                            <th style="text-align: center;">Preço Custo</th>
                                            <th style="text-align: center;">Preço AVista</th>
                                            <th style="text-align: center;">Preço APrazo</th>
                                            <th style="text-align: center;">Preço Atacado</th>
                                            <th style="text-align: center;">Lucro Real</th>
                                            <th>Qtde</th>
                                        </tr>
                                    </thead>

                                    <tbody id="dados_tabela_entradas">

                                    </tbody>
                                </table>

                            </div>
                        </div>


                    </div>

                </div>


                <div class="modal-footer">

                    <div id="footer-vendedor">
                        <button class="btn btn-dark btn-sm" type="button" id="exportar-vendas-ccx">Exportar Excel</button>
                        <button class="btn btn-success btn-sm" type="button" id="imprimir-vendas-ccx">Imprimir</button>
                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Listagem Vendas -->
    <div class="modal fade centered" id="modalVendas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color: #009999; font-weight: bold; font-weight: bolder;">×</span>
                    </button>
                </div>

                <div class="modal-body" id='vendas-ccx'>
                    <p align="center" style="font-size: large;"><strong>Histórico Saidas de Produtos</strong></p>
                    <div class="form-group row">


                        <div class="col-md-2">
                            <label><strong>Cód. de Barras</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="lbl-ean-saida" id="lbl-ean-saida" style="font-weight: bold;" value="<?php echo $produto->prod_cod_barra; ?>">
                        </div>
                        <div class="col-md-5">
                            <label><strong>Nome do Produto</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="lbl-descr-prod-saida" id="lbl-descr-prod-saida" style="font-weight: bold;" value="<?php echo $produto->prod_descr; ?>">
                        </div>
                        <div class="col-md-1">
                            <label><strong>Unidade</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm mt-0" name="lbl-und-prod-saida" id="lbl-und-prod-saida" style="font-weight: bold;" value="<?php echo $produto->prod_und_varejo; ?>">
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-md-12">
                            <div class="table-responsive table-striped">
                                <table width="100%" class="dataTable" cellspacing="0" id="tabela_saidas">
                                    <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                        <tr>
                                            <th style="display:none">#</th>
                                            <th>Num.Doc</th>
                                            <th>Dt. Saida</th>
                                            <th style="text-align: center;">Destinatário { Cliente }</th>
                                            <th style="text-align: center;">Preço Unitário</th>
                                            <th style="text-align: center;">Qtde</th>
                                            <th style="text-align: center;">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dados_tabela_saidas">
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">

                    <div id="footer-vendedor">
                        <button class="btn btn-dark btn-sm" type="button" id="exportar-vendas-ccx">Exportar Excel</button>
                        <button class="btn btn-success btn-sm" type="button" id="imprimir-vendas-ccx">Imprimir</button>
                        <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>
                    </div>

                </div>
            </div>
        </div>
    </div>


</div>