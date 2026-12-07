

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
                        <strong style="text-align: center; font-size: x-large">CANAL DE VENDAS</strong><br>
                        <strong style="text-align: center; font-size: 15px">Faturamento</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                    </div>

                    <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                        <a title='Cadastrar Canal de Vendas' href="<?php echo base_url('vendascanal/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Cadastrar Nova</strong></a>
                        <a title='Pesquisar Canal de Vendas' href="<?php echo base_url('vendascanal/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                        <a title='Relatório Canal de Vendas' href="<?php echo base_url('vendascanal/pdf_rel_vendascanal'); ?>" target="_blank" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                    </div>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-open">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Canal</strong></i></legend>

                                        <div class="form-group row">
                                        
                                            <div class="col-md-10">
                                                <label style="color: white"><strong>Descrição do Canal</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="descr_canal"  value="<?php echo set_value('descr_canal') ; ?>">
                                                <?php echo form_error('classe_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Comissão</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="comissao" id="comissao"  value="<?php echo set_value('comissao') ; ?>">
                                                <?php echo form_error('classe_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>    
                                    </fieldset> 

                                    <br> 
                                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                                    <p>

                                </form>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('vendascanal'); ?>">Fechar</button>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div

        </div>     

