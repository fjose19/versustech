

<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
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
                    <strong style=" font-size: x-large">CONTROLE DE CONTA CORRENTE</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">
                    <a title='Cadastro da Conta Corrente' href="<?php echo base_url('contacorrente/add') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Cad. Conta</strong></a>
                    <a title='Pesquisar Conta Corrente' href="<?php echo base_url('contacorrente/pesq') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Pesquisar</strong></a>
                    <a title='Cadastro de Operadores' href="<?php echo base_url('operador') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Relatorio</strong></a>
                </div>



                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Lançar Movimentos na conta corrente' href="<?php echo base_url('contacorrente/controle_add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Lançamentos</strong></a>
                    <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Transferencias</strong></a>
                    <a title='Relatório Produtos' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Extratos</strong></a>
                </div>


                </p>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog centered">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Conta Corrente</strong></i></legend>

                                        <div class="form-group row" >
                    
                                            
                                            <div class="col-md-5">
                                                <label style="color: white"><strong>Data Lcto</strong></label>
                                                <input type="date" class="form-control date form-control-user mt-0" name="dt_mov"  value="<?php echo set_value('dt_mov'); ?>">
                                                <?php echo form_error('dt_mov', '<small id="dt_mov" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            
                                            <div class="col-md-3">

                                                <label style="color: white"><strong>Tipo Mov.</strong></label>
                                                <select class="custom-select" name="tipo_mov">
                                                    <option value="1" >Credito</option>
                                                    <option value="2" >Debito</option>
                                                </select>

                                            </div>
                                            
                                            
                                            <div class="col-md-4">
                                                <label style="color: white"><strong>Valor</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="valor"  value="<?php echo set_value('valor'); ?>">
                                                <?php echo form_error('valor', '<small id="valor" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            
                                        </div>    
                                        
                                      
                                        <div class="form-group row" >
                                            
                                            <div class="col-md-12">
                                                <label style="color: white"><strong>Histórico</strong></label>
                                                <textarea type="text" class="form-control form-control-user mt-0" name="historico"><?php echo set_value('historico'); ?></textarea>
                                                <?php echo form_error('historico', '<small id="hostorico" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            
                                        </div>
                                    </fieldset> 

                                    <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                    <input type="hidden" id="controle_conta" name="controle_conta" value="<?php echo $dados_conta->controle; ?>"> 
                                    <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ?>"> 
                                    <input type="hidden" id="operador_lcto" name="operador_lcto" value="<?php echo $usuario_logado->id ?>"> 
                                    <input type="hidden" id="tipo_origem" name="tipo_origem" value="L"> 
                                    <input type="hidden" id="origem_controle" name="origem_controle" value="0"> 
                                    <input type="hidden" id="destino_controle" name="destino_controle" value="0"> 
                                    
                                    <?php $ult_reg = $this->core_model->get_by_ultimoregistro('5', 'controle_conta', array('franquia'=>$usuario_logado->franquia, 'filial_id'=>$_SESSION['idFilial']));?>
                                    
                                    <?php if(!empty($ult_reg)) : ?>
                                          <input type="hidden" id="id_movimento" name="id_movimento" value="<?php echo $ult_reg->id_movimento + 1 ?>"> 
                                    <?php endif;?>      
                                          
                                    <?php if(empty($ult_reg)) : ?>
                                          <input type="hidden" id="id_movimento" name="id_movimento" value="1"> 
                                    <?php endif;?>

                                    <br> 
                                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                                    <p>

                                </form>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('meiospgto'); ?>">Fechar</button>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div

        </div>     

