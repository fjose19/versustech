

<div class="container">


    <div style=" width: 100%; margin-top: 10%; margin-left: 0%; ">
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
            <div class="card shadow mb-4" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE VENDAS</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('fatura'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                    <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                        <a title='Faturamento' href="<?php echo base_url('fatura'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Vender</strong></a>
                        <a title='Canal de Vendas' href="<?php echo base_url('vendascanal'); ?>" class="btn btn-lg btn-info float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-project-diagram"></i><br>&nbsp<strong>Canal Vendas</strong></a>
                        <a title='Pesquisar Faturas' href="<?php echo base_url('fatura/pesq_venda_balcao') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Pesquisar</strong></a>
                        <a title='Relatório Faturas' href="<?php echo base_url('fatura/rel_venda_balcao') ;?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                    </div>


            </div>
            
            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Parametros Relatório de Vendas</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                    <form class="user" method="POST" action="<?php echo base_url('fatura/pdf_rel_venda'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-4">
                                                <label><strong>Tipo Periodo</strong></label>
                                                <select class="custom-select" name="periodo">
                                                    <option value="dt_venda">Venda</option>
                                                    <option value="dt_cancela">Cancelamento</option>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Situação</strong></label>
                                                <select class="custom-select" name="situacao">
                                                    <option value="1">Faturado</option>
                                                    <option value="2">Em Espera</option>
                                                    <option value="3">Cancelado</option>
                                                </select>                                               
                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Tipo Relatorio</strong></label>
                                                <select class="custom-select" name="tipo_rel">
                                                    <option value="1">Faturas</option>
                                                    <option value="2">Produtos - Grupos</option>
                                                </select>                                               
                                            </div>
                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-12">
                                                <label ><strong>Vendedor</strong></label>
                                                <select class="custom-select" name="vendedor_id">
                                                    <option value="0"></option>
                                                    <?php foreach ($vendedores as $vendedor) :?> 
                                                    <option value="<?php echo $vendedor->id ;?>"><?php echo $vendedor->nome ;?></option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                            </div>
                                            
                                        </div>

                                        
                                        <div class="form-group row mt-3">

                                            <div class="col-md-6">
                                                <label><strong>Data Inicial</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_inicial">
                                                <?php echo form_error('dt_inicial', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-6">
                                                <label><strong>Data Final</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_final">
                                                <?php echo form_error('dt_final', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>
                                        
                                        <p align="center"> 
                                            <button type="submit" class="btn btn-success btn-sm" target="_blank">Buscar Dados</button>
                                        </p>

                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                </div>
                        </div>
                    </div>
                </div>


            </div>
        </div

    </div>     

