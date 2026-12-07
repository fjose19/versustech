

<div class="container" style="margin-top: -90px">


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
            
            
            <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">FATURA REALIZADA COM SUCESSO!</strong><br>
                    <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">

                    
                    
                    <div class="form-group row">
                    
                        <div class="col-md-4">
                            <a href="<?php echo base_url('fatura/pdf_venda/'.$venda_id) ;?>" target="_blank"> 
                                <button type="button" class="btn btn-success btn-icon-split btn-lg col-md-12">
                                   <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                   <span class="text">Imprimir <br>Venda</span>
                                </button>
                            </a>    
                        </div>

                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary btn-icon-split btn-lg col-md-12">
                                <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                <span class="text">Imprimir <br> Orçamento</span>
                            </button>
                        </div>


                        <div class="col-md-4">
                            <a href="<?php echo base_url('foodpdv/pdf_cupom/'.$venda_id) ;?>" target="_blank"> 
                                <button type="button" class="btn btn-dark btn-icon-split btn-lg col-md-12" onclick="imprime-CUPOM()">
                                    <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                    <span class="text">Imprimir <br> Cupom</span>
                                </button>
                            </a>    
                        </div>

                    </div>
                    
                </div>
                    
                <div class="col-md-12">
                    <a class="btn btn-google btn-icon-split btn-lg col-md-12" href="<?php echo base_url('foodpdv')?>">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Nova Venda</span>
                    </a>
                    
                </div>

                <br>
                    
            </div>
               

        </div>
            
            

            
</div>     

                       

