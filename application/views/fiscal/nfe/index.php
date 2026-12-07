<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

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
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Gerenciamento de NFe</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                <a title="Digitar Nota Fiscal" href="<?php echo base_url('fiscal/add'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Gerar NFe</a>&nbsp;
                <a title="Inutilizar Numeracao da NFe" href="<?php echo base_url('fiscal/indexinutilizanfe'); ?>" class="btn btn-sm btn-danger"><i class="fas fa-backspace"></i>&nbsp;&nbsp;Inutilizar Numeração</a>&nbsp;
                <a title="Relatório Nota Fiscal" href="<?php echo base_url('fiscal/add'); ?>" class="btn btn-sm btn-primary"><i class="fas fa-laptop-code"></i>&nbsp;&nbsp;Relatório</a>&nbsp;
                <a title="Mensagens para Nota Fiscal" href="<?php echo base_url('fiscal/mensagemnfe'); ?>" class="btn btn-sm btn-dark"><i class="fas fa-laptop-code"></i>&nbsp;&nbsp;Mensagens</a>&nbsp;<br>
             
            </div>

            <div class="form-group row">

                <div class="col-md-4">
                    <h3>Pesquisar Nota Fiscal&nbsp;&nbsp;<i class="fas fa-arrow-right"></i></h3>

                </div>
                <div class="col-md-8" style="margin-left: -6">

                    <div class="row">
                        <div class="col-md-3">
                            <input type="date" class="form-control mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dt_inicial_nfe" id="dt_inicial_nfe">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dt_final_nfe" id="dt_final_nfe">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control  form-control-user mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dados_pesquisa_nfe" id="dados_pesquisa_nfe">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success centered mt-1" value="pronto" id="btn-buscar-nfe"><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar</button>
                        </div>

                    </div>

                </div>


            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaNFe">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>Numero</th>
                            <th>Destinatario</th>
                            <th>Emissao</th>
                            <th>Chave</th>
                            <th>Situacao</th>
                            <th>Valor</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadosTabelaNFe">
                       
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Autorizadas</strong><br>
                            <button type="button" title="Visualizar NFe Autorizadas" class="btn btn-link" id="btn-view-autorizadas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download NFe Autorizadas" class="btn btn-link" id="btn-download-autorizadas"><i class="fas fa-download"></i></button>
                        </div>

                        <input type="text" id="lbl-total-autorizadas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>


                </div>

                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Canceladas</strong><br>
                            <button type="button" title="Visualizar NFe Canceladas" class="btn btn-link" id="btn-view-canceladas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download NFe Canceladas" class="btn btn-link" id="btn-download-canceladas"><i class="fas fa-download"></i></button>

                        </div>

                        <input type="text" id="lbl-totalCanceladas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>

                </div>

                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Carta Correção</strong><br>
                            <button type="button" title="Visualizar Cartas Correção" class="btn btn-link" id="btn-view-cartacorrecao"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download Cartas Correção" class="btn btn-link" id="btn-download-cartacorrecao"><i class="fas fa-download"></i></button>

                        </div>

                        <input type="text" id="lbl-totalDespesas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Inutilizadas</strong><br>
                            <button type="button" title="Visualizar Numeração Inutilizadas" class="btn btn-link" id="btn-view-numeracaoinutilizadas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download Numeração Inutilizadas" class="btn btn-link" id="btn-download-numeracaoinutilizadas"><i class="fas fa-download"></i></button>
                        </div>

                        <input type="text" id="lbl-totalDespesas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>
                </div>
            </div>


            
        </div>
    </div>

</div>