

<div class="container" style="border: solid 2px #008080">


    <div style=" width: 100%; margin-top: 1%; margin-left: 0%; ">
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
            
            
            <?php if($usuario_permissoes->acessa_filial === '1') :?>

                        <div class="form-group row col-md-12">

                            <div class="mt-5 col-md-6" style="border: solid 1px #8cacbb; text-align: center">
                                <input type="text" name="cab_tot_contrato" id="cab_tot_contrato" class="ml-3" style="border: none; color: #0073ea; font-weight: bold ;text-align: center; font-stretch: extra-expanded;font-size: xx-large "> 
                            </div>
                            
                            <div class="col-md-6 mt-5">
                                <button type="button" title="Lista os Produtos ja incluidos no pedido" class="btn btn-lg btn-dark" id="btn-listar_produtos" value="Listar-Produtos"  data-toggle="modal" data-target="#modal-prod-adicionados"><strong>Lista de Desejos</strong>
                                <button type="button" title="Manutenção do PDV" class="btn btn-lg btn-danger ml-4" data-toggle="modal" data-target="#config-PDV"><strong><i class="fas fa-tasks 3x"></i></strong>
                                <button type="button" title="Finaliza o Pedido" class="btn btn-lg btn-success col-md-4 ml-3" id="btn-finalizar-pedido" value="Finalizar"  data-toggle="modal" data-target="#modal-finalizar"><strong>Finalizar</strong>
                            </div>

                        </div>    

                        <div class="form-group row col-md-12  mt-0">

                            
                            <div class="col-md-12" >

                                <form class="user frm-pedido" method="POST"  enctype="multipart/form-data"  accept-charset="utf-8">

                                    <!-- itens do Faturamento-->
                                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                
                                                <div class="form-group row">
                                                                                                        
                                                    <div class="col-md-12">
                                                        <fieldset class="p-2 col-md-12">

                                                            <div class="form-group row">
                                                                <div class="row col-md-12 centered">
                                                                    
                                                                    <?php foreach ($grupos as $grupo) :?>
                                                                        &nbsp;
                                                                        <button type="button" class="grupo btn btn-primary centered mt-2" style="text-align:center; width: 87px !important" nome="grupo_prod" id="grupo_prod-<?php echo $grupo->grupo_prod_id;?>"  value="<?php echo $grupo->grupo_prod_id?>"><?php echo $grupo->grupo_prod_nome ;?></button>
                                                                    <?php endforeach; ?>
                                                                        
                                                                </div>    
                                                            </div>  
                                                        </fieldset>
                                                    </div>
                                                    
                                                    <div class="row col-md-12">
                                                           
                                                                <div class="row col-md-12"> 
                                                                    <fieldset class="border p-2 col-md-12">
                                                                       
                                                                        <div class="row col-md-12" id="subgrupo">
                                                                        
                                                                            
                                                                            <table align="center" style="border: none" style="width: 800px !important" id="prod-grupo">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th style="width:   1px; background-color: #008080; color: #fff"></th>
                                                                                            <th style="width: 350px; background-color: #008080; color: #fff">Produto</th>
                                                                                            <th style="width:  50px; background-color: #008080; color: #fff">Valor</th>
                                                                                            <th style="width:  80px; background-color: #008080; color: #fff">Ação</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        
                                                                                    </tbody>
                                                                                </table>

 
                                                                            
                                                                        </div>
                                                                       
                                                                    </fieldset>
                                                                    
                                                                </div>    
                                                    </div>    

                                                </div>                                

                                            </div>


                                        <!-- tabela para inserção de dados -->
                                        <div id="dadosfinaliza"></div>
                                        <div id="produtos"></div>
                                        

                                        <!-- tabela para inserção de dados contas a receber -->
                                        <div id="cta_receber"></div>

                                </form>
                                    

                                                                
                                <!-- Modal formulario de itens selecionados -->
                                                <div class="modal fade centered" id="modal-adicionar-prod" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                      <div class="modal-content">
                                                        <div class="modal-header" style="text-align: center">
                                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                          </button>
                                                        </div>
                                                        <div class="modal-body">

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                            
                                                                    
                                                                        <div class="row">

                                                                            <div class="col-md-12">
                                                                                <label for="Produto-selecionado"><strong>Produto Selecionado</strong></label>
                                                                                <input id="prod-select" name="prod-select" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0">
                                                                            </div>

                                                                        </div>    

                                                                        <div class="row mt-2" id="select-sabor">

                                                                             <div class="col-md-12">
                                                                                <label><strong>Sabores</strong></label>
                                                                                <select class="custom-select" name="sabores" id="sabores"></select>
                                                                            </div>

                                                                        </div>   

                                                                        <div class="row mt-5">

                                                                            <div class="col-md-4">
                                                                                <label for="Produto-selecionado"><strong>Vlr Unitário</strong></label>
                                                                                <input id="prod-vlr" name="prod-vlr" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0 money2">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="Produto-selecionado"><strong>Quantidade</strong></label>
                                                                                <input id="prod-qtde" name="prod-qtde" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="Produto-selecionado"><strong>Total</strong></label>
                                                                                <input id="prod-total" name="prod-total" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0 money2">
                                                                            </div>

                                                                            <input id="prod-id" name="prod-id" type="hidden">

                                                                        </div>    

                                                                    
                                                                </div>

                                                                <!-- Adicionais-->                                                                
                                                                <div class="col-md-6">
    
                                                                        <div class="row" id="area-adicionais">

                                                                             <div class="col-md-10">
                                                                                <label><strong>Adicionais</strong></label>
                                                                                <select class="custom-select" name="select-adicionais" id="select-adicionais"></select>
                                                                             </div>
                                                                             <div class="col-md-1 mt-3">
                                                                                <button type="button" class="btn btn-success btn-circle" id="btn-adicionar-adicionais" ><i class="fas fa-plus-circle"></i></button>
                                                                             </div>

                                                                        </div>   
                                                                    
                                                                        <div class="row" id="area-adicionais">

                                                                            <table id="adicionais-adicionados" class="mt-2 ml-">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th style="background-color: #2653d4; color: #fff; width: 5px;"></th>
                                                                                            <th style="background-color: #2653d4; color: #fff; width: 5px;"></th>
                                                                                            <th style="background-color: #2653d4; color: #fff; width: 600px;"><strong>Adicional</strong></th>
                                                                                            <th style="background-color: #2653d4; color: #fff; width: 100px; text-align: right"><strong>Preco</strong></th>
                                                                                            <th style="background-color: #2653d4; color: #fff; width: 100px; text-align: right"></th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody id="adicionais_tabela">

                                                                                    </tbody>
                                                                                    <tfoot>

                                                                                    </tfoot>
                                                                            </table>


                                                                        </div>

                                                                    
                                                                    
                                                                </div>
                                                                
                                                            </div>    
                                                            
                                                            <!-- Totalizadores -->
                                                            <div class="row mt-2">
                                                                
                                                                           <div class="col-md-4">
                                                                                <label for="Produto-total-prod"><strong>Produto</strong></label>
                                                                                <input id="prod-vlr-produto" name="prod-vlr" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0 money2">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="Produto-total-adicionados"><strong>Adicionais</strong></label>
                                                                                <input id="prod-vlr-adicionais" name="prod-qtde" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="Produto-total-pagar"><strong>Total a Pagar</strong></label>
                                                                                <input id="prod-total-pagar" name="prod-total" style="font-weight: bold; text-align: center" type="text" class="form-control form-control-user mt-0 money2">
                                                                            </div>

                                                                
                                                            </div>
                                                                
                                                            <div class="row mt-3">

                                                                <div class="col-md-12">
                                                                   <button type="button" class="btn btn-success col-md-12" id="btn-adicionar-prod" data-dismiss="modal">Adicionar Produto</button>
                                                                </div>

                                                            </div>    
                                                            
                                                                
                                                        </div>
                                                        <div class="modal-footer">
                                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>
                                                <!-- Fim Adicionar Modal-->


                                                <!-- Modal formulario de itens selecionados -->
                                                <div class="modal fade centered" id="modal-prod-adicionados" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                      <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><center>Desejos Listados</center></h5>
                                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                          </button>
                                                        </div>
                                                        <div class="modal-body">

                                                                <table id="produtos-adicionados">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="background-color: brown; color: #fff; width: 50px;"><strong>nº</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 100px;"><strong>Código</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 600px;"><strong>Descrição</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 100px; text-align: right"><strong>Preco</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 50px; text-align: right"><strong>Qtde.</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 50px; text-align: right"><strong>Adicionais</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 100px; text-align: right"><strong>Total</strong></th>
                                                                            <th style="background-color: brown; color: #fff; width: 50px; text-align: center"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="produtos_tabela">

                                                                    </tbody>
                                                                    <tfoot>

                                                                    </tfoot>
                                                                </table>


                                                        </div>
                                                        <div class="modal-footer">
                                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>

                                                <!-- Fim -->            
                                                
                                                
                                                
                                                <!-- Modal Finalizar Pedido -->
                                                <div class="modal fade centered" id="modal-finalizar" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                      <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><center>Finalizar Pedido</center></h5>
                                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                          </button>
                                                        </div>
                                                        <div class="modal-body">

                                                            <div class="row">
                                                                
                                                                <div class="col-md-8">
                                                                    
                                                                        
                                                                        <fieldset class="border p-2 col-12">
                                                                          <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong>Dados do Cliente</strong></i></legend>


                                                                                   <!-- Totalizadores-->
                                                                                   <div class="row">

                                                                                       <div class="col-md-12">

                                                                                            <strong>CPF/CNPJ:</strong>
                                                                                            <input id="cpf-cliente" name="cpf_cliente" style="font-weight: bold; text-align: center; width: 130px" type="text">

                                                                                            <strong>Nome:</strong>
                                                                                            <input id="nome-cliente"  name="nome_cliente" style="font-weight: bold; width: 240px" type="text">
                                                                                       </div>

                                                                                   </div>
                                                                        </fieldset>           
                                                                        
                                                                       <!-- Totalizadores-->
                                                                       <div class="row p-3">
                                                                           <div class="col-md-4">
                                                                               <strong>Produtos</strong>
                                                                               <input id="pgto-prod-total" name="pgto-prod-total" style="font-weight: bold; text-align: center; height: 25px" type="text" class="form-control form-control-user  mt-0">
                                                                           </div>

                                                                           <div class="col-md-4">
                                                                               <strong>Adicionais</strong>
                                                                               <input id="pgto-adicional-total" name="pgto-adicional-total" style="font-weight: bold; text-align: center; height: 25px" type="text" class="form-control form-control-user  mt-0">
                                                                           </div>

                                                                           <div class="col-md-4">
                                                                               <strong>Total a Pagar</strong>
                                                                               <input id="pgto-total-pagar" name="pgto-total-pagar" style="font-weight: bold; text-align: center; color: #900; height: 25px;" type="text" class="form-control money2 form-control-user mt-0">
                                                                           </div>

                                                                       </div>
                                                                    
                                                                </div>
                                                                
                                                                <div class="col-md-4">
                                                            
                                                                
                                                                            <fieldset class="p-2 col-12">
                                                                                   <!-- Totalizadores-->
                                                                                   <div class="row">

                                                                                       <div class="col-md-12" style="height: 150px ">

                                                                                           <p align="center">
                                                                                               
                                                                                               <img src="<?php echo base_url('public/img/index/versus_200x100.fw.png') ?>"><br><br>
                                                                                               <label><strong>(94) 99175-3342</strong></label>
                                                                                               
                                                                                           </p>
                                                                                           
                                                                                       </div>

                                                                                   </div>
                                                                        </fieldset>           

                                                                
                                                                
                                                                </div>
                                                                
                                                                
                                                            </div>   
                                                            
                                                            <!-- Meios de Pagamento-->
                                                            <div class="row">
                                                                
                                                                <fieldset class="border p-3 col-md-8 mt-2 l-3">
                                                                
                                                                    <div class="row">

                                                                        <div class="col-md-3">
                                                                            <strong>Dinheiro</strong>
                                                                            <input type="text" id="dinheiro_recebido" class="money3 form-control form-control-user form-control-sm" name="dinheiro_recebido" />
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <strong>Cartão Credito</strong>
                                                                            <input type="text" id="cartao" class="money3 form-control form-control-user form-control-sm"  name="cartao" />
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <strong>Cartão Debito</strong>
                                                                            <input type="text" id="cartao_debito" class="money3 form-control form-control-user form-control-sm"  name="cartao_debito" />
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <strong>Pix</strong>
                                                                            <input type="text" id="pix" class="money3 form-control form-control-user form-control-sm" name="pix" />
                                                                        </div>
                                                                        
                                                                        
                                                                    </div>

                                                                    <div class="row">

                                                                        <div class="col-md-12">
                                                                            <strong>Troco</strong>
                                                                            <input type="text" id="troco" class="money3 form-control form-control-user form-control-sm" style="color: #93c54b; background-color:#000; font-weight: bold; text-align: center; font-size: xx-large " name="troco" />
                                                                        </div>

                                                                    </div>

                                                                </fieldset>    

                                                                <fieldset class="col-4">
                                                                
                                                                    <div class="row">
                                                                    
                                                                            <div class="col-md-5 mt-2 ml-2">
                                                                                <strong>Canal Vendas</strong>
                                                                                <select class="custom-select" name="origem_fatura" id="origem_fatura" style="font-weight: bold">
                                                                                        <?php foreach ($canalvendas as $canal): ?>
                                                                                            <option style="font-weight: bold" value="<?php echo $canal->canal_id ;?>" <?php echo ($canal->canal_id == '1' ? 'selected' : ''); ?>><?php echo $canal->descr_canal ;?> </option>
                                                                                        <?php endforeach;?>
                                                                                </select>
                                                                            </div>

                                                                            <div class="col-md-6 mt-2">
                                                                                <strong>Taxa</strong>
                                                                                <input type="text" name="tx_delivery" id="tx_delivery" class="money3 form-control form-control-user form-control-sm" style="font-weight: bold; text-align: center; height: 25px">
                                                                            </div>           

                                                                    </div>    
                                                                    
                                                                    <div class="col-md-5 mt-2 ml-5">
                                                                        <input type="hidden" name="vendedor_id" id="vendedor_id" value="<?php echo $usuario_logado->vendedor_id ;?>">
                                                                        <p align="center">
                                                                           <button type="button" class="btn btn-lg btn-danger mt-4" id="btn-gravar-pedido"><strong>Finalizar Pedido</strong></button>
                                                                        </p>
                                                                    </div>

                                                                </fieldset>    

                                                                        
                                                            </div>

                                                                    
                                                            </div>
                                                                
                                                                
                                                            </div>
                                                            


                                                        </div>
                                                        <div class="modal-footer">
                                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>

                                                <!-- Fim do modal de itens selecionados -->            

                                                
                                                <!-- Modal Manutenção do PDV -->
                                                <div class="modal fade centered" id="config-PDV" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                      <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><center>Manutenção do PDV</center></h5>
                                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                          </button>
                                                        </div>
                                                        <div class="modal-body">

                                                            
                                                            <div class="card-header py-1" style="border-bottom: 2px solid #009999;">
                                                                <button type="button" title='Despesas do Caixa' data-toggle="modal" data-target="#modal-despesas" target="_blank" class="btn btn-lg btn-danger float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i><br>&nbsp<strong>Despesas</strong></button>
                                                                <a title='Controle de Sangrias' href="<?php echo base_url('sangrias') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Sangrias</strong></a>
                                                                <button type="button" title='Relatório Faturas' data-toggle="modal" data-target="#tipo-rel-vendas" target="_blank" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></button>
                                                            </div>


                                                        </div>
                                                        <div class="modal-footer">
                                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>

                                                <!-- Fim -->
                                                
                                                
                                                    <!-- modal tipo relatorio de Vendas   -->
                                                     <div class="modal fade" id="tipo-rel-vendas" tabindex="-1" style="background-color: darkgray" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                                                         <div class="modal-dialog modal-dialog-centered">
                                                             <div class="modal-content" style="text-align: center; overflow-x: hidden;">
                                                                 <BR>
                                                                 <h5><strong>Parametros Relatório de Vendas</strong>
                                                                     <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                                                         <form method="POST" name="form_rel_venda" id="form_rel_venda" target="_blank" action="<?php echo base_url('fatura/pdf_rel_venda'); ?>"  style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                                                             <div class="form-group row" style="text-align: center">

                                                                                 <div class="col-md-4">
                                                                                     <label><strong>Tipo Periodo</strong></label>
                                                                                     <select class="custom-select" name="periodo">
                                                                                         <option value="dt_venda">Venda</option>
                                                                                         <option value="dt_cancela">Cancelamento</option>
                                                                                     </select>                                               

                                                                                 </div>

                                                                                 <div class="col-md-4">
                                                                                     <label><strong>Situação</strong></label>
                                                                                     <select class="custom-select" name="situacao">
                                                                                         <option value="1">Faturado</option>
                                                                                         <option value="2">Em Espera</option>
                                                                                         <option value="3">Cancelado</option>
                                                                                     </select>                                               
                                                                                 </div>

                                                                                 <div class="col-md-4">
                                                                                     <label><strong>Tipo Relatorio</strong></label>
                                                                                     <select class="custom-select" name="tipo_rel">
                                                                                         <option value="1">Faturas</option>
                                                                                         <option value="2">Produtos</option>
                                                                                     </select>                                               
                                                                                 </div>

                                                                             </div>

                                                                             <div class="form-group row" style="text-align: center">

                                                                                 <div class="col-md-12">
                                                                                     <label ><strong>Vendedor</strong></label>
                                                                                     <select class="custom-select" name="vendedor_id">
                                                                                         <option value="0"></option>
                                                                                         <?php foreach ($vendedores as $vendedor) :?> 
                                                                                         <option value="<?php echo $vendedor->id ;?>"><?php echo $vendedor->nome ;?></option>
                                                                                         <?php endforeach;?>
                                                                                     </select>                                               

                                                                                 </div>

                                                                             </div>


                                                                             <div class="form-group row mt-3">

                                                                                 <div class="col-md-6">
                                                                                     <label><strong>Data Inicial</strong></label>
                                                                                     <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_inicial">
                                                                                     <?php echo form_error('dt_inicial', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                                 </div>

                                                                                 <div class="col-md-6">
                                                                                     <label><strong>Data Final</strong></label>
                                                                                     <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_final">
                                                                                     <?php echo form_error('dt_final', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                                 </div>

                                                                             </div>

                                                                             <p align="center"> 
                                                                                 <button type="submit" class="btn btn-success btn-sm" target="_blank">Buscar Dados</button>
                                                                             </p>

                                                                         </form>
                                                                     </div>

                                                                     <div class="modal-footer">
                                                                         <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                                                     </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                    
                              
                                                    
                                                    <!-- modal lancamento de Despesas-->                                                                           <!-- modal sangrias   -->
                                                    <div class="modal fade centered" id="modal-despesas" style="background-color: darkgray" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                                                <form class="user frm-despesas" method="POST" name="frm-despesas" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                                    <fieldset class="mt-4 border p-2 col-12">
                                                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Despesa</strong></i></legend>

                                                                        <div class="form-group row">

                                                                            <div class="col-md-3">
                                                                                <label style="color: white"><strong>Valor</strong></label>
                                                                                <input type="text" class="form-control form-control-user mt-0 money2" style="text-align: right" name="vlr-despesas"  id="vlr-despesas">
                                                                            </div>

                                                                        </div>  

                                                                        <div class="form-group row">

                                                                            <div class="col-md-12">
                                                                                <label style="color: white"><strong>Centro de Custo</strong></label>
                                                                                <select class="custom-select" name="custo_id" id="custo_id">
                                                                                    <?php foreach ($custos_pai as $pai) :?>
                                                                                    <option value="<?php echo $pai->cod_reduzido;?>">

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
                                                                        <div class="form-group row">

                                                                            <div class="col-md-12">
                                                                                <label style="color: white"><strong>Observação</strong></label>
                                                                                <input type="text" class="form-control form-control-user mt-0" name="obs"  id="obs">

                                                                            </div>

                                                                        </div>

                                                                    </fieldset>


                                                                    <br> 
                                                                    <button type="button" id="btn-lanca-despesas" class="btn btn-success btn-sm">Salvar</button>
                                                                    <p>

                                                                </form>

                                                                <div class="modal-footer">

                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('ccxDespesas'); ?>">Fechar</button>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    

                            </div>  

                        </div>    


    
            <?php endif ;?>
                
            <?php if($usuario_permissoes->acessa_filial === '0') :?>
                
                    <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                        <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                    </div>
                
            <?php endif ;?>
            
            
            
        </div>     

                       

