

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
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A PAGAR</strong><br>
                    <strong style="text-align: center; font-size: 15px">Fonte Pagadora</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

                   <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Fonte Pagadora</strong></a>
                    <a title='Lancar Conta a Pagar' href="<?php echo base_url('CcxDespesas'); ?>" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Lancar Desp.</strong></a>
                    <a title='Pesquisar Contas a Pagar' href="<?php echo base_url('sangrias') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Contas a Pagar' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>

                </div>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-layer-group">&nbsp;<strong> Dados da Fonte Pagadora</strong></i></legend>

                                        <div class="row form-group">

                                                <div class="col-md-5">
                                                    <label style="color: white"><strong>CPF ou CNPJ</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="cpf_cnpj"  value="<?php echo $fonte->cpf_cnpj ; ?>">
                                                    <?php echo form_error('cpf_cnpj', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>


                                                <div class="col-md-7">
                                                    <label style="color: white"><strong>Nome da Fonte Pagadora</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="nome_fonte"  value="<?php echo $fonte->nome_fonte ;?>">
                                                    <?php echo form_error('nome_fonte', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>

                                        </div>    

                                    </fieldset> 

                                    <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 

                                    <br> 
                                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                                    <p>

                                </form>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('Fontepagadora'); ?>">Fechar</button>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div

        </div>     

