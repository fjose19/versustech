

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
                    
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A RECEBER</strong><br>
                    <strong style="text-align: center; font-size: 15px">Lançamento de Contas a Receber</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('Receber'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>
                
                <?php if($usuario_permissoes->acessa_filial === '1') :?>                

                    <div class="card-header py-3" style="border-bottom: 2px solid #009999;">

                        <a title='Lancar Conta a Receber' href="<?php echo base_url('Receber/add'); ?>" class="btn btn-lg btn-facebook float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i><br>&nbsp<strong>Lancar Conta</strong></a>
                        <a title='Baixar Conta a Receber' href="<?php echo base_url('Receber/dados_baixar') ?>"  class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Conta</strong></a>
                        <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-warning float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Desliquidar</strong></a>
                        <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                    </div>

                    <div class="card-body">

                        <!-- modal sangrias   -->
                        <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                            <div class="modal-dialog modal modal-dialog-centered">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                    <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">



                                            <fieldset class="mt-4 border p-2 col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Fatura nº &nbsp;&nbsp; <?php echo $parcela->num_fat ;?> &nbsp;&nbsp; Faturado em:&nbsp;&nbsp; <?php echo formata_data_banco_sem_hora(substr($parcela->dt_mov,0,10),'d-m-Y') ;?> </strong></i></legend>

                                                        <div class="form-group row">

                                                                <div class="col-md-11 ml-1 centered" >
                                                                                    <br>
                                                                                    <label style="color: white"><strong>Vencimento : </strong></label> &nbsp;<strong style="color: #000"> <?php echo formata_data_banco_sem_hora(substr($parcela->dt_vcto,0,10),'d-m-Y') ;?></strong> 
                                                                                        &nbsp;<label style="color: white"><strong>Parcela : </strong></label> &nbsp; <strong style="color: #000"><?php echo $parcela->parcela ;?></strong>
                                                                                        <?php 

                                                                                            $databx = new DateTime();
                                                                                            $datavc = new DateTime($parcela->dt_vcto); //2018-10-30

                                                                                            $diasatraso = ($databx->diff($datavc)->format('%r%a') < 0) ? $databx->diff($datavc)->format('%a') : 0;

                                                                                            if($diasatraso > 0){
                                                                                                $atrazo = $diasatraso;
                                                                                                $juros  = ($filial->filial_juros_rec * $atrazo);
                                                                                            }else{
                                                                                                $atrazo = 0;
                                                                                                $juros = 0;
                                                                                            }

                                                                                        ?>

                                                                                        &nbsp;&nbsp;<label style="color: white"><strong>Atrazo : </strong></label> &nbsp;&nbsp;<strong style="color: #000"> <?php echo $atrazo ;?> </strong> <br>
                                                                                        <label style="color: white"><strong>Vlr Original : </strong></label> &nbsp;&nbsp;  <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_parcela,2,",",".") .'</strong>'  ;?> 
                                                                                        <label class="ml-4" style="color: white"><strong>Vlr Baixado : </strong></label> &nbsp;&nbsp;  <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_quitado,2,",",".") .'</strong>'  ;?> <br>
                                                                                        <label style="color: white"><strong style="color: white">Vlr Aberto.. : </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong  class="ml-0" style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_aberto,2,",",".") .'</strong>' ;?> </strong>
                                                                                        <label class="ml-4" style="color: white"><strong style="color: white">Juros: </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong class="ml-5" style="color:#000; text-align: right"> R$ '. number_format($juros,2,",",".") .'</strong>' ;?> </strong>

                                                                </div>

                                                        </div>  
                                                        <div class="form-group row">

                                                                <div class="col-md-3 mt-3" >
                                                                    <label style="color: white"><strong>Juros</strong></label>
                                                                    <input type="text" class="form-control form-control-user mt-0 money2" style="color: red; font-weight: bold; text-align: right" name="vlr_juros_rec" value="<?php echo $juros ;?>">
                                                                    <?php echo form_error('vlr_juros_rec', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                </div>
                                                                <div class="col-md-3 mt-3" >
                                                                    <label style="color: white"><strong>Total</strong></label>
                                                                    <input type="text" class="form-control form-control-user mt-0 money2" style="color: red; font-weight: bold; text-align: right" name="vlr_quitado" value="<?php echo number_format( $parcela->vlr_aberto + $juros,2,",",".")  ;?>">
                                                                    <?php echo form_error('vlr_quitado', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                </div>                                                        
                                                                <div class="col-md-6 mt-3" >
                                                                    <label style="color: white"><strong>Senha Operador</strong></label>
                                                                    <input type="password" class="form-control form-control-user mt-0" style="color: red; font-weight: bold; text-align: center" name="pws_operador" value="">
                                                                    <?php echo form_error('pws_operador', '<small id="operador_controle_quit" class="form-text text-danger">', '</small>') ?>
                                                                </div>


                                                        </div>  

                                            </fieldset>


                                                                <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                                                                <input type="hidden" id="dt_baixa" name="dt_pgto" value="<?php echo date('Y-m-d'); ?>"> 
                                                                <input type="hidden" id="custo_controle" name="custo_controle" value="<?php echo $parcela->controle_custo ;?>"> 
                                                                <input type="hidden" id="num_fat" name="num_fat" value="<?php echo $parcela->num_fat ;?>"> 
                                                                <input type="hidden" id="parcela" name="parcela" value="<?php echo $parcela->parcela ;?>"> 
                                                                <input type="hidden" id="atrazo" name="atrazo" value="<?php echo $atrazo ;?>"> 
                                                                <input type="hidden" id="aberto" name="aberto" value="<?php echo $parcela->vlr_aberto ;?>"> 
                                                                <input type="hidden" id="quitado" name="quitado" value="<?php echo $parcela->vlr_quitado ;?>"> 
                                                                <input type="hidden" id="controle" name="controle" value="<?php echo $parcela->controle ;?>"> 
                                                                <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 




                                            <div class="form-group row">

                                                                <div class="col-md-12 mt-3">
                                                                    <button title="Baixar Parcela" class="btn btn-success col-md-12" ><i class="fas fa-file-invoice-dollar"></i>&nbsp;&nbsp; Baixar Conta</button><br><br>
                                                                     <?php echo form_error('operador_controle_quit', '<small id="operador_controle_quit" class="form-text text-white" style="text-align: Center">', ' Operador Não Encontrado </small>') ?>
                                                                </div>

                                            </div>                                    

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
    