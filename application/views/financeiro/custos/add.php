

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
                    <strong style=" font-size: x-large">CENTRO DE CUSTOS</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Conta Corrente' href="<?php echo base_url('custos/add') ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar</strong></a>
                    <a title='Pesquisar Conta Corrente' href="<?php echo base_url('contacorrente/pesq') ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatórios</strong></a>
                </div>


                </p>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog centered">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Centro de Custo</strong></i></legend>

                                        <div class="form-group row" >
                    
                                            <div class="col-md-12">

                                                <label style="color: white"><strong>Conta Pai</strong></label>
                                                <select class="custom-select" name="custo_pai">
                                                    <?php foreach ($custos_pai as $pai) :?>
                                                    <option value="<?php echo $pai->codigo;?>">
                                                        
                                                        <?php 
                                                                 if( intval(substr($pai->codigo, 0,2), 10)  < 1){echo  $pai->codigo . ' - ' .$pai->descricao ;}                                                        
                                                                 elseif(intval(substr($pai->codigo, 3,4), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) .$pai->descricao ;}                                                        
                                                                 elseif(intval(substr($pai->codigo, 6,7), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) .$pai->descricao ;}                                                        
                                                                 elseif(intval(substr($pai->codigo, 9,10), 10) < 1){echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) .$pai->descricao ;}                                                        
                                                        
                                                         ;?>
                                                        
                                                    </option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                            </div>
                                            
                                            
                                        </div>
                                            
                                        <div class="form-group row" >    
                                            
                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Código</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="codigo"  value="<?php echo set_value('codigo'); ?>">
                                                <?php echo form_error('codigo', '<small id="descricao" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            
                                            
                                            <div class="col-md-9">
                                                <label style="color: white"><strong>Descrição</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="descricao"  value="<?php echo set_value('descricao'); ?>">
                                                <?php echo form_error('descricao', '<small id="descricao" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            
                                        </div>    
                                        
                                      
                                        <div class="custom-control custom-radio custom-control-inline mt-2"> 
                                            <input type="radio" id="analitico" name="categoria" class="custom-control-input" value="A" <?php echo set_checkbox('categoria', 'A') ?> checked="">
                                            <label class="custom-control-label pt-1" for="analitico" style="color: white"><strong>Analitico</strong></label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="sintetico" name="categoria" class="custom-control-input" value="S" <?php echo set_checkbox('categoria', 'S') ?> >
                                            <label class="custom-control-label pt-1" for="sintetico" style="color: white"><strong>Sintético</strong></label>
                                        </div>                                        

                                    </fieldset> 

                                    
                                    <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                    <input type="hidden" id="ativo" name="ativo" value="S"> 
                                    
                                    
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

