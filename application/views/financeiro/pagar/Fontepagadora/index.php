    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; text-align:center">

            <?php if ($message = $this->session->flashdata('sucesso')) : ?>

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


            <?php if ($message = $this->session->flashdata('error')) : ?>

                <div class="row">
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
            <div id="m-cadastros" class="container" style="text-align:center;">
                <div>
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - Contas a Pagar</strong><br>
                    <strong style="text-align: center; font-size: 15px">Fonte Pagadora</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>
                </div>
              
                <br>
                <div class="py-3" style="text-align:center; margin-left:15%;">
                    <a title='Cadastrar Fonte Pagadora' href="<?php echo base_url('fontepagadora/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Fonte Pagadora' href="<?php echo base_url('fontepagadora/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Classificação' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>
                

            </div>
    </div>