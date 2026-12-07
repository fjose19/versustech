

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
 <!-- DataTales Example -->
            <p style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important">
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CENTRO DE CUSTOS</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Conta Corrente' href="<?php echo base_url('custos/add') ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar</strong></a>
                    <a title='Pesquisar Conta Corrente' href="<?php echo base_url('contacorrente/pesq') ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatórios</strong></a>
                </div>


            </p>

            </div

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center">
                            <h3><strong>Conta Corrente Cadastradas</strong></h3>
                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                <fieldset class="mt-2 border t-1" style="background-color: #dde2f1">
                                        <div style="text-align: center">
                                            <h5><strong>Centro de Custos</strong></h5>
                                        </div>
                                </fieldset>    
                                
                                


                                <fieldset class="mt-2 border p-1" style="background-color: #dde2f1">

                                    <?php foreach ($centro_custos as $custos): ?>

                                    
                                        <div style="text-align: center">

                                            <legend class="font-small"><i class="fas fa-layer-group"></i>&nbsp;<strong> <?php echo 'Agencia: '. $contas->banco_agencia . ' &nbsp;&nbsp; Conta ' . $contas->banco_conta ?></strong></i></legend>
                                            
                                                <?php 
                                                
                                                   if($contas->tipo_conta == 1){
                                                       echo '<strong>Tipo :</strong>' . 'Particular';
                                                   } else {
                                                       echo '<strong>Tipo :</strong>' . 'Bancária';
                                                   }
                                                
                                                ?>
                                                
                                            <?php echo '&nbsp;&nbsp;<strong>Banco :&nbsp;</strong>' . $contas->banco_nome . '&nbsp;&nbsp;<strong> Titular:&nbsp; </strong>' . $contas->titular ;?> 
                                            <br>
                                            
                                            <?php 
                                            
                                                 $credito = $this->core_model->soma('controle_conta','valor', array('controle_conta'=>$contas->controle, 'tipo_mov'=>1)); 
                                                 $debito = $this->core_model->soma('controle_conta','valor', array('controle_conta'=>$contas->controle, 'tipo_mov'=>2)); 
                                                 
                                                 $saldo = $credito[0]->total - $debito[0]->total;

                                                 if($saldo < 0) {
                                                    echo '<strong style="color: red">Saldo : R$ &nbsp;&nbsp; '. number_format($saldo,2,",",".") .'</strong>' ;
                                                 } elseif($saldo > 0) {
                                                     echo '<strong style="color: blue">Saldo : R$ &nbsp;&nbsp;'.number_format($saldo,2,",",".").'</strong>' ;
                                                 } elseif($saldo = 0) {
                                                     echo '<strong style="color: black">Saldo : R$ &nbsp;&nbsp;'.number_format($saldo,2,",",".").'</strong>' ;
                                                 }
                                            ;?>
                                            
                                            
                                            
                                            <br>
                                            <a title="Alterar Registro" href="<?php echo base_url('contacorrente/edit/' . $contas->controle); ?>" class="btn btn-sm btn-primary"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Editar</a>&nbsp;
                                            <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $contas->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar</a>&nbsp;
                                            
                                            <a title="Alterar Registro" href="<?php echo base_url('contacorrente/controle_add/' . $contas->controle); ?>" class="btn btn-sm btn-success"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Lançar Mov.</a>&nbsp;
                                            <a title="Alterar Registro" href="<?php echo base_url('contacorrente/controle_transferencia/' . $contas->controle); ?>" class="btn btn-sm btn-warning"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Transferir</a>&nbsp;
                                            <a title="Alterar Registro" href="<?php echo base_url('contacorrente/controle_add'); ?>" class="btn btn-sm btn-secondary"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Extrato</a>&nbsp;
                                             
                                            


                                        </div>


                                        <!-- modal  Apagar cliente-->
                                        <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $contas->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('contacorrente/del/' . $contas->controle); ?>">Sim</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                <?php endforeach; ?>
                                        
                               </fieldset>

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

