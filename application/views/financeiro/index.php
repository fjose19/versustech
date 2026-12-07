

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
            <p style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important">
            <div class="card shadow mb-4" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE CAIXA</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">
                    <a title='Cadastro de Meios de Pagamento' href="<?php echo base_url('meiospgto') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Meios Pgto</strong></a>
                    <a title='Cadastro de Bandeiras de Cartão' href="<?php echo base_url('cartaobandeira') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>B. Cartão</strong></a>
                    <a title='Cadastro de Operadores' href="<?php echo base_url('operador') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Operadores</strong></a>
                    <a title='Vendas Balcao' href="#" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Balcão</strong></a>
                    <a title='Recibo Avulso' href="javascript(void)" data-toggle="modal" data-target="#modalRecibo" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Recibo Avulso</strong></a>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Receitas do Caixa' href="<?php echo base_url('ccxreceitas'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Receitas</strong></a>
                    <a title='Despesas do Caixa' href="<?php echo base_url('ccxdespesas'); ?>" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i></i><br>&nbsp<strong>Despesas</strong></a>
                    <a title='Controle de Sangrias' href="<?php echo base_url('sangrias') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Sangrias</strong></a>
                    <a title='Relatório Produtos' href="javasccript(void)" data-toggle="modal" data-target="#relCCX" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>


            </div>
            </p>
            
            <!-- impressão Recibo Avulso -->
            <div class="modal fade centered" id="modalRecibo"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><strong style="color: #FFF">Recibo Avulso</strong></h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                       
                        <div class="modal-body">
                            
                            <form class="user" method="POST" name="form_add" action="<?php echo base_url('cpr/reciboavulsoA4') ;?>" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                                                
                                  <div class="form-group row">
                                   
                                      <div class='col-md-9'>      
                                          <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white;"><i class="fas fa-user-tie">&nbsp;<strong> Dados Sacado/Cliente:</strong></i></legend>

                                                <div class="row">
                                                    <div class="col-md-2">
                                                       <label><strong style="color: #FFF">Doc.</strong></label>
                                                       <select class="custom-select" name="tipo_doc">
                                                          <option value=""></option>
                                                          <option value="RG">RG</option>
                                                          <option value="CNH">CNH</option>
                                                          <option value="CPF">CPF</option>
                                                          <option value="CNPJ">CNPJ</option>
                                                       </select>                                               

                                                    </div>
                                                   <div class="col-md-4">
                                                       <label><strong style="color: #FFF">Numero Doc.</strong></label>
                                                       <input type='text' class="form-control form-control-user" style="text-align: center" name="doc">
                                                   </div>    
                                                   <div class="col-md-6">
                                                       <label><strong style="color: #FFF">Nome do Cliente</strong></label>
                                                       <input type='text' class="form-control form-control-user" style="text-align: center" name="nome_cliente">
                                                   </div>    
                                                </div>    
                                                <div><br></div>
                                                
                                            </fieldset>     
                                      </div>
                                     
                                      <div class='col-md-3'>
                                  
                                          <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="far fa-money-bill-alt"></i>&nbsp;<strong> Valor </strong></i></legend>
                                                <label><strong style="color: #FFF">Valor a Pagar.</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0 " style="color: red; font-weight: bold; text-align: right" name="vlr"><br> 
                                          </fieldset>     
                                      
                                      </div>    
                                  </div>
                                  <!-- Meios de Pagamento -->
                                  
                                  <div class="form-group row">
                                   
                                      <div class='col-md-12'>      
                                          <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>

                                                <div class="row">
                                                    <div class="col-md-2">
                                                       <label><strong style="color: #FFF">Doc.</strong></label>
                                                       <select class="custom-select" name="tipo_pgto">
                                                          <option value="Dinheiro">Dinheiro</option>
                                                          <option value="Cartao">Cartão</option>
                                                          <option value="Transferência">Transferência</option>
                                                          <option value="Deposito">Deposito</option>
                                                          <option value="Pix">Pix</option>
                                                       </select>                                               

                                                    </div>
                                                   <div class="col-md-7">
                                                       <label><strong style="color: #FFF">Complemento.</strong></label>
                                                       <input type='text' class="form-control form-control-user" name="complemento_pgto">
                                                   </div>    
                                                   <div class="col-md-3">
                                                       <label><strong style="color: #FFF">Tipo Recibo</strong></label>
                                                       <select class="custom-select" name="tipo_recibo">
                                                          <option value="Receitas">Receitas</option>
                                                          <option value="Despesas">Despesas</option>
                                                       </select>                                               

                                                   </div>    
                                                </div>    
                                                <div><br></div>
                                                
                                                
                                                
                                          </fieldset>
                                      </div>
                                      
                                  </div>    
                                  
                                  
                                  <!-- Histórico -->
                                  <div class="form-group row">
                                   
                                      <div class='col-md-12'>      
                                          <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>

                                                <div class="row">
                                                  
                                                   <div class="col-md-12">
                                                       <label><strong style="color: #FFF">Referênte a:</strong></label>
                                                       <textarea class="form-control" style="height: 55px" name="referente"></textarea>
                                                   </div>    
                                                </div>    
                                                
                                                <div><br></div>
                                                
                                            </fieldset>     
                                      </div>
                                     
                                          
                                  </div>     
                                  
                                <div class="custom-control custom-radio custom-control-inline mt-2">
                                    <input type="radio" id="a4" name="tipoimpressao" class="custom-control-input" value="A4" checked="">
                                    <label class="custom-control-label pt-1" for="a4" style="color: white"><strong>Imprimir em: A4</strong></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="termico" name="tipoimpressao" class="custom-control-input" value="termica" >
                                    <label class="custom-control-label pt-1" for="termico" style="color: white"><strong>Imprimir em: Térmica</strong></label>
                                </div>
                                  
                                <button type="submit" class="btn btn-success btn-sm">Imprimir</button>  
                                  
                                  
                              </form>     
                        </div>
                       
                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                            
                        </div>
                    </div>
                </div>
            </div>

            <!-- Relatório do Caixa -->
            <div class="modal fade centered" id="relCCX"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content" >
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><strong>Relatório do Caixa</strong></h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                       
                        <div class="modal-body">
                                       
                            <form class="user" method="POST" action="<?php echo base_url('ccxdespesas/relPDF'); ?>" target="_blank" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                <?php 
                                      $operadores = $this->core_model->get_all('operador',array('franquia'=>$usuario_logado->franquia));                        
                                      $custos_pai = $this->core_model->get_all_order('centro_custo',array('franquia'=>$usuario_logado->franquia),'codigo');
                                ;?>
                                
                                            <div class="form-group row mt-3">

                                                <div class="col-md-12">
                                                    <label><strong>Operador:</strong></label>
                                                    <select class="custom-select" name="operador_id">
                                                        <option value="" ></option>

                                                        <?php foreach ($operadores as $operador) :?>
                                                        <option value="<?php echo $operador->controle ;?>" > <?php echo $operador->operador_nome?> </option>
                                                        <?php endforeach;?>
                                                    </select>

                                                </div>

                                            </div>    

                                            <div class="form-group row mt-3">

                                                <div class="col-md-6">
                                                    <label><strong>Data Inicial</strong></label>
                                                    <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_final">
                                                    <?php echo form_error('operador_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                </div>

                                                <div class="col-md-6">
                                                    <label><strong>Data Final</strong></label>
                                                    <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_inicial">
                                                    <?php echo form_error('operador_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                                </div>

                                            </div>
                                            <div class="form-group row">

                                                    <div class="col-md-12">
                                                        <label><strong>Centro de Custos</strong></label>
                                                        <select class="custom-select" name="custo_controle">
                                                            <option value="0"></option>
                                                            <?php foreach ($custos_pai as $pai) :?>
                                                            <option value="<?php echo $pai->controle;?>">

                                                                <?php 
                                                                         if( intval(substr($pai->codigo, 0,2), 10)  < 1){echo  $pai->codigo . ' - ' .$pai->descricao ;}                                                        
                                                                         elseif(intval(substr($pai->codigo, 3,4), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) .$pai->descricao ;}                                                        
                                                                         elseif(intval(substr($pai->codigo, 6,7), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) .$pai->descricao ;}                                                        
                                                                         elseif(intval(substr($pai->codigo, 9,10), 10) < 1){echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) .$pai->descricao ;}                                                        

                                                                 ;?>

                                                            </option>
                                                            <?php endforeach;?>
                                                        </select>                                               

                                                    </div>

                                        </div>



                                            <p align="center"> 
                                                <button type="submit" class="btn btn-success btn-sm">Buscar Dados</button>
                                            </p>

                            </form>
                            
                        </div>
                       
                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                            
                        </div>
                    </div>
                </div>
            </div>
   

        </div>     

