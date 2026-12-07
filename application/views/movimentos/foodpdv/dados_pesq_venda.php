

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
                        <div class="modal-content" style="text-align: center">
                            <h3><strong style="color: blue">Dados Pesquisa Vendas</strong></h3>
                            <h5><strong style="color: blue"><?php echo formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final); ?> </strong></h5>
                           
                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">
                                
                                <?php foreach ($total_vendedor as $vendedor_total):?>
                                
                                    <fieldset class="mt-2 border p-1" style="background-color: #dddde2; overflow-x: hidden;">
                                        
                                        <div class="row" style="background-color: #278c9b; color: #f8f9fc">
                                           <div class="col-md-8" style="background-color: #278c9b; color: #f8f9fc"><i class="fas fa-layer-group"></i>&nbsp;<strong> <?php echo $vendedor_total->nome ;?></strong></div>
                                           <div class="col-md-4" style="background-color: #278c9b; color: #f8f9fc; text-align: right">&nbsp;<strong> <?php echo  'R$ ' . $vendedor_total->venda_total ;?></strong></div>
                                        </div> 
                                        
                                            
                                        
                                                   <?php 
                                                   
                                                     // Vendas Geral de todos os vendedores
                                                     if((!$num_fat) and (!$vendedor_id) and (!$dt_inicial) and (!$dt_final)){

                                                         $vendas = $this->core_model->get_all('vendas', array(
                                                                                                'vendas.franquia'=>$usuario_logado->franquia,
                                                                                                'vendas.filial_id'=>$_SESSION['idFilial']
                                                                                              ));
                                                         
                                                     }
                                                     
                                                     // Vendas Geral do vendedor
                                                     if((!$num_fat) and ($vendedor_id) and (!$dt_inicial) and (!$dt_final)){

                                                         $vendas = $this->core_model->get_all('vendas', array(
                                                                                                'vendas.franquia'=>$usuario_logado->franquia,
                                                                                                'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                                'vendas.vendedor_id'=> $vendedor_id,
                                                                                              ));
                                                         
                                                     }
                                                   
                                                     // Vendas Geral do vendedor por periodo
                                                     if((!$num_fat) and ($vendedor_id) and ($dt_inicial) and ($dt_final)){
                                                         
                                                         $vendas = $this->core_model->get_all('vendas', array(
                                                                                                'vendas.franquia'=>$usuario_logado->franquia,
                                                                                                'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                                'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                                                                                'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                                                                                ));
                                                         
                                                     }
                                                   
                                                     // Vendas Geral por periodo
                                                     if((!$num_fat) and (!$vendedor_id) and ($dt_inicial) and ($dt_final)){
                                                         
                                                         $vendas = $this->core_model->get_all('vendas', array(
                                                                                                'vendas.franquia'=>$usuario_logado->franquia,
                                                                                                'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                                'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                                                                                'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                                                                                ));
                                                         
                                                     }
                                                   
                                                     // Vendas unica 
                                                     if(($num_fat) and (!$vendedor_id) and (!$dt_inicial) and (!$dt_final)){
                                                   
                                                         $vendas = $this->core_model->get_all('vendas', array(
                                                                                                'vendas.franquia'=>$usuario_logado->franquia,
                                                                                                'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                                'vendas.num_fat'=> $num_fat
                                                                                                ));
                                                         
                                                     }
                                                   
                                                    foreach ($vendas as $venda) :?>

                                                        <div class="row mt-2 ml-0">
                                                            <div class="col-md-12" style="background-color: #dddde2; text-align: left; color: #224abe; font-size: x-small">

                                                                <Strong style="color: #000">Cliente.......:</Strong>  <?php echo '<strong>'. $venda->cliente_nome .'</strong>' ;?><br>
                                                                <Strong style="color: #000">Num. Fatura...:</Strong>  <?php echo '<strong>'. $venda->num_fat .'</strong>' ;?><br>
                                                                <Strong style="color: #000">Data Venda...:</Strong>  <?php echo '<strong>'. formata_data_banco_sem_hora($venda->dt_venda)  .'</strong>' ;?><br>
                                                                <Strong style="color: #000">Total Venda..:</Strong>  <?php echo '<strong style="color:red"> R$ '. $venda->total_pagar .'</strong>' ;?><br>

                                                                <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $venda->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar Fatura</a>            
                                                                <a title="Imprimir Fatura" href="<?php echo base_url('fatura/pdf_venda/'.$venda->num_fat); ?>" target="_blank" class="btn btn-sm btn-success"><i class="fas fa-print"></i>&nbsp;&nbsp;Imprimir Fatura</a>&nbsp;

                                                            </div>

                                                        </div> 

                                        
                                                        <!-- modal  Apagar venda-->
                                                        <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $venda->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('fatura/del_venda/' . $venda->controle); ?>">Sim</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                        
                                                    <?php endforeach;?>
                                        
                                        
                                    </fieldset>
                                <?php endforeach; ?>
                            </div>

                            <div class="modal-footer">
                                
                                <div class="row col-md-12" >
                                    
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

