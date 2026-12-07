

<div class="container">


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
            
            
            <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">FATURA REALIZADA COM SUCESSO!</strong><br>
                    <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">

                    <div class="form-group row">
                                       
                        <div class="col-md-3">
                           <?php 
                         
                              $doc = '';
 
                              if($_SESSION['franquia'] == 'MAREROXA'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              }
                              if($_SESSION['franquia'] == 'CPAD'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              }
                              if($_SESSION['franquia'] == 'CLEONE'){
                                $doc = 'BalcaoV2/pdf_cupom/';
                            
                              }
                              if($_SESSION['franquia'] == 'IVETE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'LANE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'LIDER'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'EDENILSON'){
                              
                                $doc = 'BalcaoV2/pdf_cupom/';
                            
                              
                            //    $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'KBCA'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'RODNEY'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };

                             
                           ?>    
                             
                               <button 
                                   type="button" 
                                   class="btn btn-success btn-icon-split btn-lg col-md-12" 
                                   data-toggle="modal" 
                                   data-target="#modalTipoDoc" 
                                >
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda</span>
                               </button>

                        </div>

                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary btn-icon-split btn-lg col-md-12">
                                <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                <span class="text">Imprimir <br> Orçamento</span>
                            </button>
                        </div>


                        <div class="col-md-3">
                         
                                <button type="button" class="btn btn-dark btn-icon-split btn-lg col-md-12 btn-imprimir-cupom" id="btn-imprimir-cupom" data-pagina="<?php echo base_url('nfce/gerarNfce?venda_id='.$venda_id) ;?>" style="width: 100%;">
                                    <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                    <span class="text">Imprimir Cupom [F5]</span>
                                </button>


                        </div>
                       
                        <div class="col-md-3">
                                <a  type="button" href="<?php echo base_url('receber/imprimir_carne/?num_fat='.$venda_id) ;?>" target="_blank" class="btn btn-info btn-icon-split btn-lg col-md-12">
                                    <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                    <span class="text">Imprimir <br> Duplicatas</span>
                                </a>
                        </div>

                    </div>
                    
                </div>
                    
                <div class="col-md-12">
                    <button class="btn btn-google btn-icon-split btn-lg col-md-12" id="btn_nova_venda">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Nova Venda&nbsp;&nbsp;[F2]</span>
            </button>
                    
                </div>

                <br>
                    
            </div>
               

        </div>
            
            

            
</div>     

                       

  <!-- impressão Recibo Avulso -->
     <div class="modal fade centered" id="modalTipoDoc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                    <div class="modal-header">

                       
                    </div>

                    <div class="modal-body">

                       
                        <div class="row">

                           <div class="col-lg-6">
                           <?php 
                         
                              $doc = '';
 
                              if($_SESSION['franquia'] == 'MAREROXA'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              }
                              if($_SESSION['franquia'] == 'CPAD'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              }
                              if($_SESSION['franquia'] == 'CLEONE'){
                                $doc = 'BalcaoV2/pdf_cupom/';
                            
                              }
                              if($_SESSION['franquia'] == 'IVETE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'LANE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                              if($_SESSION['franquia'] == 'LIDER'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=';
                              };
                             

                               if($doc != ''):?>
                               <button type="button" class="btn btn-success btn-icon-split btn-lg col-md-12 btn-imprimir-venda" id="btn-imprimir-venda" data-pagina="<?php echo base_url( $doc.$venda_id) ;?>">
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda - A4</span>
                               </button>
                               <?php endif;?>    
                               <?php if($doc == ''):?>
                               <button type="button" class="btn btn-success btn-icon-split btn-lg col-md-12 btn-imprimir-venda" id="btn-imprimir-venda" data-pagina="<?php echo base_url('fatura/pdf_venda/'.$venda_id) ;?>">
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda - A4</span>
                               </button>
                               <?php endif;?>    

                             
                        </div>

                        <div class="col-lg-6">

                               <button type="button" class="btn btn-dark btn-icon-split btn-lg col-md-12 btn-imprimir-cupom" id="btn-imprimir-recibo" data-pagina="<?php echo base_url('balcaoV2/pdf_cupom/'.$venda_id) ;?>" style="width: 100%;">
                                    <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                    <span class="text">Imprimir Recibo</span>
                                </button>


                        </div>


                        </div>

                        

                    <div class="modal-footer">

                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Fechar</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
