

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
                    <strong style="text-align: center; font-size: 15px">Despesas do Caixa</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Lançar Despesas' href="<?php echo base_url('ccxdespesas/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Lançar</strong></a>
                    <a title='Pesquisar Despesas' href="<?php echo base_url('ccxdespesas/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Despesas' href="<?php echo base_url('ccxdespesas/rel'); ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>
            </div

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center">
                            <h3><strong style="color: red">Despesas do Caixa</strong></h3>
                            <h5><strong style="color: red"><?php echo formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final); ?> </strong></h5>

                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">
                                
                               
                                
                                <?php foreach ($resumo_op as $resumo):?>
                                
                                
                                    <fieldset class="mt-2 border p-1" style="background-color: #dddde2; overflow-x: hidden;">

                                        <div class="col-md-12" style="background-color: #278c9b; color: #f8f9fc"><i class="fas fa-layer-group"></i>&nbsp;<strong> <?php echo $resumo->operador ;?></strong></div>
                                            <?php 
                                            
                                                        $resultado  = $this->Caixa_model->Despesas_ccx(array('ccx_despesas.franquia'=>$usuario_logado->franquia,
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=> $resumo->operador_id,
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$dt_inicial,
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$dt_final
                                                        ));

                                            ;?>
                                            <?php foreach ($resultado as $despesas) :?>

                                            <div class="row mt-2 ml-5">
                                                <div class="col-7" style="background-color: #dddde2; color: red"><?php echo '<strong>'. $despesas->centro_custo .'</strong>' ;?></div>
                                                <div class="col-3" style="background-color: #dddde2; text-align: right; color: red"><?php echo '<strong> R$ '. number_format($despesas->total,2,",",".") .'</strong>' ;?></div>
                                            </div> 
                                            <?php endforeach; ?>
                                    </fieldset>
                                <?php endforeach; ?>
                            </div>

                            <div class="modal-footer">
                                
                                <div class="row col-md-12" >
                                    <div class="row col-md-10" >

                                            <?php foreach ($resumo_ccusto as $r_custo):?>
                                                <div class="row col-md-12 mt-2" style="background-color: #009999; color: #f8f9fc">
                                                    <div class="col-7" style="text-align: left"><?php echo '<strong>'. $r_custo->centro_custo .'</strong>' ;?></div>
                                                    <div class="col-4" style="text-align: right"><?php echo '<strong> R$ '. number_format($r_custo->valor,2,",",".") .'</strong>' ;?></div>
                                               </div> 
                                            <?php endforeach; ?>    

                                    </div>    
                                    <div class="row col-md-2 ml-2 mt-2" style="align-items: center" >
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                                    </div>
                                    
                                </div>
                                
                                <br>
                                    
                                    
                                

                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div

    </div>     

