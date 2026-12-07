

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
                    
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A PAGAR</strong><br>
                    <strong style="text-align: center; font-size: 15px">Lançamento de Contas a Pagar</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

                <?php if($usuario_permissoes->acessa_filial === '1') :?>
                
                    <div class="card-header py-3" style="border-bottom: 2px solid #009999;">

                        <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Fonte Pagadora</strong></a>
                        <a title='Lancar Conta a Pagar' href="<?php echo base_url('Pagar/Add'); ?>" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Lancar Conta</strong></a>
                        <a title='Pesquisar Contas a Pagar' href="<?php echo base_url('Pagar/dados_baixar') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Contas</strong></a>
                        <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>

                    </div>

                    <div class="card-body">

                        <!-- modal sangrias   -->
                        <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                    <form class="user" method="POST"  name="form_add" action="<?php echo base_url('pagar/quitar_doc') ;?>" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                        <!-- Cabeçalho -->
                                        <fieldset class="mt-4 border p-2 col-12">
                                            <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da conta a ser Baixada</strong></i></legend>

                                            <div class="form-group row">

                                                <div class="col-md-4">
                                                    <label style="color: white"><strong>Numero Doc.</strong></label>
                                                    <input type="text" class="form-control  form-control-user mt-0" style="background-color: #F1C40F" name="numero_conta"  value="<?php echo $dados_conta->numero_conta?>">
                                                    <?php echo form_error('numero_conta', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                </div>
                                                <div class="centered" style="text-align: center">

                                                    <button type="submit" class="btn btn-success btn-sm mt-4 centered" href="<?php echo base_url('pagar/dados_baixar');?>"><i class="fas fa-search"></i></button>

                                                </div>


                                                <div class="col-md-4">
                                                    <label style="color: white"><strong>Dt. Pgto.</strong></label>
                                                    <input type="date" class="form-control date form-control-user mt-0" name="dt_quit">
                                                    <?php echo form_error('dt_quit', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>


                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Valor Pago</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="valor" id="valor" >
                                                    <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>

                                        </fieldset>

                                        <div class="form-group row col-md-12 ml-0">

                                            <fieldset class="mt-4 border p-2 col-md-6">
                                                 <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Doc. Selecionado</strong></i></legend>

                                                    <div class="form-group row">

                                                        <div class="col-md-12">
                                                            <label style="color: white"><strong>Fonte Pagadora</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="color: red; font-weight: bold" name="fonte_pagadora"  value="<?php echo $fonte_pagadora->nome_fonte ?>">
                                                            <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <label style="color: white"><strong>Fornecedor</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="color: red; font-weight: bold" name="fornecedor_razao"  value="<?php echo $fornecedor->fornecedor_razao?>">
                                                            <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                        </div>

                                                    </div>  

                                                    <div class="form-group row">

                                                        <div class="col-md-4">
                                                            <label style="color: white"><strong>Tipo Doc.</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="color: red; font-weight: bold" name="tipo_conta"  value="<?php echo $dados_conta->tipo_conta ?>">
                                                            <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label style="color: white"><strong>Vencimento</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="color: red; font-weight: bold" name="valor"  value="<?php echo $dados_conta->dt_vcto ?>">
                                                            <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <label style="color: white"><strong>Valor</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="text-align: right; color:red; font-weight: bold" name="valor"  value="<?php echo  number_format($dados_conta->valor,2,",",".")  ?>">
                                                            <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                        </div>

                                                    </div>  

                                                    <div class="form-group row">

                                                        <div class="col-md-12">
                                                            <label style="color: white"><strong>Observação</strong></label>
                                                            <input type="text" class="form-control form-control-user mt-0" style="color:red; font-weight: bold" name="observacao"  id="obs" value="<?php $dados_conta->observacao ;?>">
                                                            <?php echo form_error('observacao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                        </div>

                                                    </div>

                                            </fieldset>

                                            <fieldset class="mt-4 border p-2 col-md-6">
                                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Destino Compensação</strong></i></legend>

                                                    <div class="form-group row">

                                                        <div class="col-md-12">
                                                            <label ><strong style="color: white">Debitar na Conta Corrente</strong></label>
                                                           <select class="custom-select" name="c_corrente">
                                                               <option value="0"></option>
                                                               <?php foreach ($conta_corrente as $conta) :?> 
                                                               <option value="<?php echo $conta->controle ;?>"><?php echo 'Ag.: ' .$conta->banco_agencia . ' Cc : '. $conta->banco_conta . ' - ' . $conta->banco_nome ;?></option>
                                                               <?php endforeach;?>
                                                           </select>                                               
                                                        </div>

                                                    </div>  

                                             </fieldset>                                        

                                        </div>

                                        <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                        <input type="hidden" id="user_baixa" name="user_baixa" value="<?php echo $usuario_logado->id; ?>"> 
                                        <input type="hidden" id="dt_baixa" name="dt_baixa" value="<?php echo date('y/m/d'); ?>"> 
                                        <input type="hidden" id="situacao" name="situacao" value="2"> 
                                        <input type="hidden" id="controle" name="controle" value="<?php echo $dados_conta->controle;?>"> 
                                        <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 

                                        <?php $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array('franquia'=>$usuario_logado->franquia, 'filial_id'=>$_SESSION['idFilial']));?>

                                        <?php if(!empty($ult_reg)) : ?>
                                              <input type="hidden" id="id_movimento" name="id_movimento" value="<?php echo $ult_reg->id_movimento + 1 ?>"> 
                                        <?php endif;?>      


                                        <br> 
                                        <button class="btn btn-success col-md-12" href="<?php echo base_url('pagar/quitar_doc/' . $dados_conta->controle ) ;?>">Baixar Conta</button>
                                        <p>

                                    </form>



                                    <div class="modal-footer">

                                        <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('pagar'); ?>">Fechar</button>

                                    </div>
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

                
            </div

        </div>     

