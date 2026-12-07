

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
                            <a title='Baixar Contas a Pagar' href="<?php echo base_url('Pagar/dados_baixar') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Conta</strong></a>
                            <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>

                        </div>

                        <div class="card-body">

                            <!-- modal sangrias   -->
                            <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                        <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                            <fieldset class="mt-4 border p-2 col-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados Lançamento de Contas a Pagar</strong></i></legend>

                                                
                                                <div class="form-group row">
                                                     <div class="col-md-12">
                                                        <label style="color: white"><strong>EAN - Cod. Barras</strong></label>
                                                        <input type="text" class="form-control date form-control-user mt-0" name="ean"  value="<?php echo set_value('ean'); ?>">
                                                        <?php echo form_error('ean', '<small id="ean" class="form-text text-danger">', '</small>') ?>
                                                     </div>
                                                </div>  

                                                
                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label style="color: white"><strong>Fonte Pagadora</strong></label>
                                                        <select class="custom-select" name="fonte_pagadora_id">
                                                            <?php foreach ($fonte_pagadora as $pagador) :?>
                                                            <option value="<?php echo $pagador->controle;?>" <?php echo ($pagador->controle == $conta->fonte_pagadora_id ? 'selected' : ''); ?>  ><?php echo $pagador->cpf_cnpj .' - '.$pagador->nome_fonte ;?></option>
                                                            <?php endforeach;?>



                                                        </select>                                               

                                                    </div>

                                                </div>

                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label style="color: white"><strong>Fornecedor</strong></label>
                                                        <select class="custom-select" name="fornecedor_controle">

                                                            <?php foreach ($fornecedores as $fornecedor) :?>
                                                                <option value="<?php echo $fornecedor->controle;?>" <?php echo ($fornecedor->controle == $conta->fornecedor_controle ? 'selected' : ''); ?>><?php echo $fornecedor->fornecedor_razao ;?></option>
                                                            <?php endforeach;?>

                                                        </select>                                               

                                                    </div>

                                                </div>


                                                <div class="form-group row">

                                                    <div class="col-md-3">
                                                        <label style="color: white"><strong>Valor</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="valor"  value="<?php echo $conta->valor;?>">
                                                        <?php echo form_error('valor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-5">
                                                        <label style="color: white"><strong>Numero Doc.</strong></label>
                                                        <input type="text" class="form-control  form-control-user mt-0" name="numero_conta"  value="<?php echo $conta->numero_conta ; ?>">
                                                        <?php echo form_error('numero_conta', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label style="color: white"><strong>Tipo Doc.</strong></label>
                                                        <select class="custom-select" name="tipo_conta">
                                                            <option value="Boleto"  <?php echo ($conta->tipo_conta == "Boleto" ? 'selected' : ''); ?> >Boleto</option>
                                                            <option value="Cheque" <?php echo ($conta->tipo_conta == "Cheque" ? 'selected' : ''); ?> >Cheque</option>
                                                            <option value="Deposito" <?php echo ($conta->tipo_conta == "Deposito" ? 'selected' : ''); ?> >Deposito</option>
                                                            <option value="Transf." <?php echo ($conta->tipo_conta == "Transf." ? 'selected' : ''); ?> >Transf.</option>
                                                            <option value="Pix" <?php echo ($conta->tipo_conta == "Pix" ? 'selected' : ''); ?> >Pix</option>
                                                        </select>                                               

                                                    </div>


                                                </div>  

                                                <div class="form-group row">
                                                    <div class="col-md-5">
                                                        <label style="color: white"><strong>Vencimento</strong></label>
                                                        <input type="date" class="form-control date form-control-user mt-0" name="dt_vcto"  value="<?php echo $conta->dt_vcto ;?>">
                                                        <?php echo form_error('dt_vcto', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                </div>  
                                                


                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label style="color: white"><strong>Centro de Custo</strong></label>
                                                        <select class="custom-select" name="custo_controle">
                                                            <?php foreach ($custos_pai as $pai) :?>
                                                            <option value="<?php echo $pai->controle;?>" <?php echo ($pai->controle == $conta->custo_controle ? 'selected' : ''); ?> >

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
                                                        <input type="text" class="form-control form-control-user mt-0" name="observacao"  id="obs" value="<?php echo $conta->observacao ;?>">
                                                        <?php echo form_error('observacao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                    </div>

                                                </div>



                                            </fieldset>

                                            <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                            <input type="hidden" id="user_lcto" name="user_lcto" value="<?php echo $usuario_logado->id; ?>"> 
                                            <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 

                                            <br> 
                                            <button type="submit" class="btn btn-success btn-sm">Salvar</button>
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

