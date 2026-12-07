<div class="container">


    <div style=" width: 100%; margin-top: 10%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            

            <!-- DataTales Example -->
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%" >
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A PAGAR</strong><br>
                    <strong style="text-align: center; font-size: 15px">Relatório de Contas a Pagar</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

                   <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
    
                    <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Fonte Pagadora</strong></a>
                    <a title='Lancar Conta a Pagar' href="<?php echo base_url('Pagar/Add'); ?>" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Lancar Conta</strong></a>
                    <a title='Pesquisar Contas a Pagar' href="<?php echo base_url('Pagar/dados_baixar') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Contas</strong></a>
                    <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>

                    </div>

            </div>

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Relatório de Contas a Pagar</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                    <form class="user" method="POST" action="<?php echo base_url('pagar/dados_rel_pagar'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-4">
                                                <label><strong>Tipo Periodo</strong></label>
                                                <select class="custom-select" name="periodo">
                                                    <option value="dt_vcto">Vencimento</option>
                                                    <option value="dt_quit">Dt. Pgto</option>
                                                    <option value="dt_baixa">Dt. Baixa</option>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Situação</strong></label>
                                                <select class="custom-select" name="situacao">
                                                    <option value="0"></option>
                                                    <option value="1">Aberto</option>
                                                    <option value="2">Baixadas</option>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Exibir</strong></label>
                                                <select class="custom-select" name="exibir">
                                                    <option value="1">Tela</option>
                                                    <option value="2">PDF</option>
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-12">
                                                <label ><strong>Fonte Pagadora</strong></label>
                                                <select class="custom-select" name="pagador">
                                                    <option value="0"></option>
                                                    <?php foreach ($fonte_pagadora as $pagador) :?> 
                                                    <option value="<?php echo $pagador->controle ;?>"><?php echo $pagador->cpf_cnpj . ' - '. $pagador->nome_fonte ;?></option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-12">
                                                <label><strong>Fornecedor</strong></label>
                                                <select class="custom-select" name="fornecedor">
                                                    <option value="0"></option>
                                                    <?php foreach ($fornecedores as $fornecedor) :?>
                                                    <option value="<?php echo $fornecedor->controle;?>"> <?php echo $fornecedor->fornecedor_cnpj .' - '.$fornecedor->fornecedor_razao ;?></option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        
                                        <div class="form-group row mt-3">

                                            <div class="col-md-6">
                                                <label><strong>Data Inicial</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_final">
                                                <?php echo form_error('dt_inicial', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                            </div>

                                            <div class="col-md-6">
                                                <label><strong>Data Final</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_inicial">
                                                <?php echo form_error('dt_final', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                            </div>

                                        </div>


                                        
                                        <p align="center"> 
                                            <button type="submit" class="btn btn-success btn-sm">Buscar Dados</button>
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
        </div>

    </div>   
</div>