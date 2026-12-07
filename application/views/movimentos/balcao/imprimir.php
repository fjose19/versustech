

<div class="container">


    <div style=" width: 100%; margin-top: 20%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

     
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
                             
                             echo 'teste';

                              if($this->input->get('num_fat')){
                                  $venda_id = $this->input->get('num_fat');
                              }      


                              if($_SESSION['franquia'] == 'MAREROXA'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=' . $venda_id;
                              }
                              if($_SESSION['franquia'] == 'CPAD'){
                                $doc = 'BalcaoV2/pdf_cupom/' . $venda_id;
                              }
                              if($_SESSION['franquia'] == 'IVETE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=' . $venda_id;
                              };
                              if($_SESSION['franquia'] == 'LANE'){
                                $doc = 'nfce/gerarNfceTemp?venda_id=' . $venda_id;
                              };
                              if($_SESSION['franquia'] == 'CLEONE'){
                               $doc = 'nfce/gerarNfceTemp?venda_id=' . $venda_id;
                              };
                              if($_SESSION['franquia'] == 'LIDER'){
                                $doc = 'BalcaoV2/pdf_cupom/' . $venda_id;
                              };
                              if($_SESSION['franquia'] == 'EDENILSON'){
                                 $doc = 'BalcaoV2/pdf_cupom/'. $venda_id;
                              };
                              if($_SESSION['franquia'] == 'KBCA'){
                                $doc = 'BalcaoV2/pdf_cupom/'. $venda_id;
                              };
                              
                           ;?>
                             
                            <?php if($doc != ''):?>
                               <button type="button" class="btn btn-success btn-icon-split btn-lg col-md-12 btn-imprimir-venda" id="btn-imprimir-venda" data-pagina="<?php echo base_url( $doc) ;?>">
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda [F4]</span>
                               </button>
                            <?php endif;?>    
                            <?php if($doc == ''):?>
                            
                            
                         
                            
                               <button type="button" class="btn btn-success btn-icon-split btn-lg col-md-12 btn-imprimir-venda" id="btn-imprimir-venda" data-pagina="<?php echo base_url('fatura/pdf_venda/'.$venda_id) ;?>">
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda [F4]</span>
                               </button>
                            <?php endif;?>    

                               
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
                    <?php  if($_SESSION['franquia'] == 'LIDER' ) :?>          
                    <a href="<?php echo BASE_URL('balcaoV2/confirmapdv');?>" class="btn btn-google btn-icon-split btn-lg col-md-12" id="btn_nova_venda">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Vendas Balcao&nbsp;&nbsp;[F2]</span>
                    </a>
                    
                   
                    <?php  else :?>          
                    <a href="<?php echo BASE_URL('balcao');?>" class="btn btn-google btn-icon-split btn-lg col-md-12" id="btn_nova_venda">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Vendas Balcao&nbsp;&nbsp;[F2]</span>
                    </a>
                    
                    <?php endif ;?>
                </div>

                <br>
                    
            </div>
               

        </div>
            
            

            
</div>     

                       

