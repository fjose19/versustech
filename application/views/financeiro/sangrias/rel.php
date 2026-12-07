vv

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
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%" >
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTROLE CAIXA</strong><br>
                    <strong style="text-align: center; font-size: 15px">Sangrias</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

                <?php if($usuario_permissoes->acessa_filial === '1') :?>

                
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                            <a title='Lançar Sangrias' href="<?php echo base_url('sangrias/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Lançar</strong></a>
                            <a title='Pesquisar Sangrias' href="<?php echo base_url('sangrias/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                            <a title='Relatório Sangrias' href="<?php echo base_url('sangrias/rel_sangria');?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                        </div>
                <?php endif;?>
                <?php if($usuario_permissoes->acessa_filial === '0') :?>
                     <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                        <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                    </div>
                <?php endif; ?>
                
            </div

            <div class="card-body">

                <?php if($usuario_permissoes->acessa_filial === '1') :?>

                
                   <!-- modal pesquisa cliente   -->
                   <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center">
                            <BR>
                            <h3><strong>Sangrias Autorizadas</strong></h3>
                            <h5><strong>Informe os Parametros</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                    <form class="user" method="POST" action="<?php echo base_url('sangrias/pdf_rel_sangria'); ?>" target="_blank" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                        <div class="form-group row mt-3">

                                            <div class="col-md-6">
                                                <label><strong>Data Inicial</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_final">
                                                <?php echo form_error('operador_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                            </div>

                                            <div class="col-md-6">
                                                <label><strong>Data Final</strong></label>
                                                <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_inicial">
                                                <?php echo form_error('operador_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                            </div>

                                        </div>


                                        <div class="form-group row mt-3">

                                            <div class="col-md-6">
                                                <label><strong>Operador</strong></label>
                                                <select class="custom-select" name="operador">
                                                    <option value="0"></option>>
                                                    <?php foreach ($operadores as $row): ?>
                                                        <option value="<?php echo $row->operador_id ?>"> <?php echo $row->operador_nome ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label><strong>Supervisor</strong></label>
                                                <select class="custom-select" name="supervisor">
                                                    <option value="0"></option>>
                                                    <?php foreach ($operadores as $row): ?>
                                                        <option value="<?php echo $row->operador_id ?>"> <?php echo $row->operador_nome ?></option>
                                                    <?php endforeach; ?>
                                                </select>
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
                
                <?php endif;?>
                <?php if($usuario_permissoes->acessa_filial === '0') :?>
                     <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                        <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                    </div>
                <?php endif; ?>



            </div>
        </div

    </div>     

