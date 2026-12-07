

<div class="container">


    <div style=" width: 100%; margin-top: 20%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

     
            <!-- DataTales Example -->
            
            
            <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">TRANSFERENCIA REALIZADA COM SUCESSO!</strong><br>
                    <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">

                    <div class="form-group row">

                   
                                       
                        <div class="col-md-6">
                            <button type="button" class="btn btn-primary btn-icon-split btn-lg col-md-12">
                                <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                <span class="text">Imprimir <br> A4</span>
                            </button>
                        </div>


                        <div class="col-md-6">
                         
                                <button 
                                  type="button" 
                                  class="btn btn-dark btn-icon-split btn-lg col-md-12 btn-printTransferencia-cupom" 
                                  id="btn-printTransferencia-cupom" 
                                  data-pagina="<?php echo base_url('transferencias/printTransferencia/'.$num_fat) ;?>" target="_blank" 
                                  style="width: 100%;"
                                  >
                                    <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                    <span class="text">Imprimir Termica</span>
                                </button>


                        </div>
                       

                    </div>
                    
                </div>
                    
                <div class="col-md-12">
                    <a href="<?php echo BASE_URL('transferencias/indexTransferencia');?>" class="btn btn-google btn-icon-split btn-lg col-md-12" id="btn_nova_venda">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Nova Transferência&nbsp;&nbsp;[F2]</span>
                    </a>
                    
                </div>

                <br>
                    
            </div>
               

        </div>
            
            

            
</div>     

                       

