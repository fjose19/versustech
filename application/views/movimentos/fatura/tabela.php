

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

 
                    <table border="1" width="100%">
                            <tr>
                                <td style="width:75%" colspan="5">
                                    <strong>Razão: SUPERMERCADO LIDER</strong><br/>
                                    CNPJ : 36.559.573/0001-95 IE: 123456789 Fone: 94 99175-3342<br/>
                                    End: Rua Teste de Manutencao, Bairro: Vila Sororo, Cidade: Marabá/PA<br/>
                                </td>
                                
                                <td style="width: 25%">
                                    <strong>Fat. nº 123456789</strong><br/>
                                    Data : 16/04/2021<br/>
                                    Vend.: Flávio José
                                </td>
                            </tr>
                        
                            <tr>
                                <td colspan="6">
                                   
                                    <strong>Cliente: FLAVIO JOSE DA COSTA SOUZA</strong><br/>
                                    CPF: 002.470.693-02   RG: 84496397-6 FONES: 94 99175-3342 / 94 98256-6587<br/>
                                    end: Rua Fulano de Tal n. 36 Bairro: Vila Sororo, Cidade: Marabá/PA
                                    
                                    
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    
                                    Total Fautra: R$ 1000.00  Entrada: 250.00 Restante: 750.00 <br/>
                                    Forma Pgto: 1+3 Dinheiro: 250.00 Cartao: 0.00 Bancario: 0.00
                                    
                                </td>
                                
                            </tr>
                            <tr>
                                <td>Codigo</td>                                    
                                <td>Descrição</td>                                    
                                <td>Und</td>                                    
                                <td>P.Unit.</td>                                    
                                <td>Qtde</td>                                    
                                <td>Total</td>                                    
                                
                                    
                            </tr>
                        
                    </table>

                    
                </div>
                    
                <div class="col-md-12">
                    <a class="btn btn-google btn-icon-split btn-lg col-md-12" href="<?php echo base_url('Fatura')?>">
                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                        <span class="text">Nova Venda</span>
                    </a>
                    
                </div>

                <br>
                    
            </div>
               

        </div>
            
            

            
</div>     

                       

