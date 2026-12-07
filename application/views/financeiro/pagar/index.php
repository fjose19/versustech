
<div  class="container mt-5" style="margin-top: -90px">


<div style=" width: 100%; margin-top: 20%; margin-left: 0%; ">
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
        <p style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important">
        <div id="m-cadastros" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
            <div class="div-titulo-page">
                <strong style=" font-size: x-large">CONTROLE DE FINANCEIRO</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('home'); ?>" class="btn btn-sm btn-warning mb-2"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
            </div>
            
            <div class="py-3" style="margin-left: 10%">
                    <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Fonte Pagadora</strong></a>
                    <a title='Lancar Conta a Pagar' href="<?php echo base_url('Pagar/add'); ?>" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Lancar Conta</strong></a>
                    <a title='Pesquisar Contas a Pagar' href="<?php echo base_url('Pagar/dados_baixar') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Conta</strong></a>
                    <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
            </div>

        </div>
        </p>

    </div>     


        