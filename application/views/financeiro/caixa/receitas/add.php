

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
                    <strong style="text-align: center; font-size: 15px">Receitas</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>
                <?php if($usuario_permissoes->acessa_filial === '1') :?>
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                            <a title='Lançar Receitas' href="<?php echo base_url('ccxreceitas/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Lançar</strong></a>
                            <a title='Receitas do Caixa' href="<?php echo base_url('ccxreceitas/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                            <a title='Relatório Sangrias' href="<?php echo base_url('ccxreceitas/rel'); ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                        </div>
                        <div class="card-body">

                            <!-- modal sangrias   -->
                            <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                        <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                            <fieldset class="mt-4 border p-2 col-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Receita</strong></i></legend>

                                                <div class="form-group row">

                                                    <div class="col-md-3">
                                                        <label style="color: white"><strong>Valor</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="valor"  value="<?php echo set_value('valor'); ?>">
                                                        <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label style="color: white"><strong>Data</strong></label>
                                                        <input type="date" class="form-control date form-control-user mt-0" name="dt_mov"  value="<?php echo set_value('dt_mov'); ?>">
                                                        <?php echo form_error('dt_mov', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label style="color: white"><strong>nº DOC</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" name="num_fat"  value="<?php echo set_value('num_fat'); ?>">
                                                        <?php echo form_error('num_fat', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>


                                                </div>  

                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label style="color: white"><strong>Centro de Custo</strong></label>
                                                        <select class="custom-select" name="custo_id">
                                                            <?php foreach ($custos_pai as $pai) :?>
                                                            <option value="<?php echo $pai->cod_reduzido;?>">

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
                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label style="color: white"><strong>Observação</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" name="obs"  id="obs">
                                                        <?php echo form_error('obs', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                    </div>

                                                </div>
                                                <div class="form-group row">

                                                    <div class="col-md-7">
                                                        <label style="color: white"><strong>Operador</strong></label>
                                                        <input type="password" class="form-control form-control-user mt-0 pws" name="operador_pws"  id="operador_pws">
                                                        <?php echo form_error('operador_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                    </div>

                                                </div>

                                            </fieldset>

                                            <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                            <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 

                                            <br> 
                                            <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                                            <p>

                                        </form>

                                        <div class="modal-footer">

                                            <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('ccxreceitas'); ?>">Fechar</button>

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

