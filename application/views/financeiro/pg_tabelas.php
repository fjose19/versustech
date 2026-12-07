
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
                <strong style="text-align: center; font-size: 15px">Tabelas Auxiliares</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning mb-2"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
            </div>
            
            <div class="card-header centered py-3" style="text-align:center">
                <a title='Financeiras' href="<?php echo base_url('financeira') ?>" class="btn btn-light btn-lg float-left ml-3 btn-menu"><br> <i class="fas fa-3x fa-business-time"></i> <br><strong style="margin-top: 5%">Financeiras</strong><br></a>
                <a title='Convênios' href="<?php echo base_url('convenio') ?>" class="btn btn-light btn-lg float-left ml-3 btn-menu" ><br><i class="fas fa-3x fa-user-friends"></i><br><strong style="margin-top: 5%">Convênios</strong><br></a>
                <a title='Naturezas' href="<?php echo base_url('natureza') ?>" class="btn btn-light btn-lg float-left ml-3 btn-menu" ><br><i class="fas fa-3x fa-table"></i><br><strong style="margin-top: 5%">Naturezas</strong><br></a>
                <a title='Controle Centro de Custos' href="<?php echo base_url('custos')  ;?>" class="btn btn-light btn-lg float-left ml-3 btn-menu" ><br><i class="fas fa-3x fa-stream"></i><br><strong style="margin-top: 5%">Centro Custos</strong><br></a>
            </div>

        </div>
        </p>

    </div>     


        