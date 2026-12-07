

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

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Lançar Sangrias' href="<?php echo base_url('sangrias/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Lançar</strong></a>
                    <a title='Pesquisar Sangrias' href="<?php echo base_url('sangrias/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Sangrias' href="<?php echo base_url('sangrias/rel_sangria');?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>
            </div

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center">
                            <h3><strong>Sangrias Autorizadas</strong></h3>
                            <h5><strong><?php echo formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final); ?> </strong></h5>
                            <h5><strong><?php echo $usuario->operador_nome; ?> </strong></h5>

                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                <?php $total = 0;
                                foreach ($dados as $sangrias): ?>

                                    <fieldset class="mt-2 border p-1" style="background-color: #dde2f1">

                                        <div style="text-align: center">

                                            <legend class="font-small"><i class="fas fa-layer-group"></i>&nbsp;<strong> <?php echo 'R$ ' . number_format($sangrias->valor, 2, ",", ".") ?></strong></i></legend>

                                            <label><strong style="color: #990000">Autorizado por:</strong>&nbsp;<strong style="color: #000"> <?php echo $sangrias->supervisor_nome ?></strong></label>
                                            <br>

                                            <?php if ($sangrias->obs <> ""): ?>
                                                <label><strong>obs:</strong>&nbsp; <?php echo $sangrias->obs ?></label>
                                            <?php endif; ?>

                                            <br>

                                            <a title="Alterar Registro" href="<?php echo base_url('sangrias/edit/'.$sangrias->controle)?>" class="btn btn-sm btn-primary"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Editar</a>&nbsp;
                                            <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $sangrias->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar</a>
                                            <a title="Imprimir Registro" href="<?php echo base_url('sangrias/recibo_sangria/'.$sangrias->controle)?>" target="_blank" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i>&nbsp;&nbsp;Imprimir</a>&nbsp;



                                        </div>

                                    </fieldset>


                                    <?php $total += $sangrias->valor; ?> 


                                    <!-- modal  Apagar cliente-->
                                    <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $sangrias->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Apagando Registro</h5>
                                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                                    <a class="btn btn-danger btn-sm" href="<?php echo base_url('sangrias/del/' . $sangrias->controle); ?>">Sim</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <?php endforeach; ?>
                                    
                            </div>

                            <div class="modal-footer">
                                <strong> Total Sangrias &nbsp;<?php echo 'R$  ' . number_format($total, 2, ",", "."); ?></strong>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div

    </div>     

