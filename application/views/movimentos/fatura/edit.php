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
            
            
            <?php if($usuario_permissoes->acessa_filial === '1') :?>
                <div style="height: 400px; border: 4px #003399; border-style: double" >

                        <div class="form-group row col-md-12">

 

                            <div class="mt-2 col-md-2 ml-3" style="border: solid 1px #8cacbb">
                                <label><strong>Total Contrato:</strong></label><br>
                                <input type="text" name="cab_tot_contrato" id="cab_tot_contrato" style="border: none; color: #0073ea; font-weight: bold ;text-align: center"> 
                            </div>
                            <div class="mt-2 col-md-2 ml-1" style="border: solid 1px #8cacbb">
                                <label><strong>Saldo CashBack:</strong></label><br>
                                <input type="text" name="cab_tot_recebido" id="cab_tot_recebido" style="border: none; color: #008080; font-weight: bold; text-align: center "> 
                            </div>

                            <div class="mt-2 col-md-2 ml-1" style="border: solid 1px #8cacbb">
                                <label><strong>CashBack Aplicado:</strong></label><br>
                                <input type="text" name="cab_tot_duplicata" id="cab_tot_duplicata" style="border: none; color: #900; font-weight: bold; text-align: center "> 
                            </div>
                            
                            <!-- div botões -->
                            <div class="col-md-5 mt-2" style="height: 65px; float: right">

                                
                                    <button type="button" id='btn-grava-venda' class="ml-5 btn btn-success btn-icon-split btn-sm col-md-5" style="height: 60px ">
                                        <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                        <span class="text" style="font-size: 17px"><strong>Gravar Pedido</strong></span>
                                    </button>
                           
                                    <button type="button" id='btn-gravar-orcamento' class="btn btn-primary btn-icon-split btn-sm col-md-5" style="height: 60px">
                                        <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                        <span class="text" style="font-size: 17px"><strong>Gerar Orçamento</strong></span>
                                    </button>
                                    
                            </div>


                        </div>    

                        <div class="form-group row col-md-12  mt-1 ml-2">

                           <div class="form-group row col-md-12  mt-1">

                            <div class="col-md-2  nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="height: 250px">
                                <a title="Dados Associados" class="nav-link btn active btn-info" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false" aria-label="center" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-shopping-basket"></i><br>Associados</strong></a> <br>
                                <a title="Dados Procedimentos " class="nav-link btn btn-info" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-user-friends"></i><br>Procedimentos</strong></a> <br>
                                <a title="Finalização do Pedido" class="nav-link btn btn-info" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false" style="height: 70px; width: 100%; text-align: center "><strong style="text-align: center"><i class="fas fa-business-time"></i><br>Finalização</strong></a>
                            </div>

                            <div class="col-md-10 ml-0" >

                                <form class="user" method="POST" action="<?php echo base_url('Fatura/edit_venda_balcao/'.$pedido->pedido_id)  ;?>" id="form-venda" name="form_add" enctype="multipart/form-data"  accept-charset="utf-8">

                                    <input type="hidden" id="tipo_form" value="edit">
                                    <input type="hidden" id="pedido_id" value="<?php echo $pedido->pedido_id ;?>">
                                    
                                        <div class="tab-content" id="v-pills-tabContent">

                                            <!-- tela dados do Cliente -->
                                            <div class="tab-pane fade  show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">

                                                <div class="form-group row">

                                                    <div class="col-md-11">


                                                                <fieldset class="border p-2 col-md-12">
                                                                    <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Pedido:</strong></i></legend>

                                                                    <div class="form-group row">
                                                                        <div class="col-md-6">
                                                                            <label><strong>Associado:</strong></label>
                                                                            <input type="text" id="cliente_nome" name="cliente_nome" class="form-control form-control-user" style="font-weight: bold; text-align: center" value="<?php echo $associado->cliente_nome ;?>"/>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label><strong>Pano Assistencial:</strong></label>
                                                                            <select class="custom-select plano" name="plano_id" id="plano_id" style="font-weight: bold">
                                                                                <?php foreach ($planos as $plano): ?>
                                                                                    <option style="font-weight: bold" value="<?php echo $plano->plano_id ;?>" <?php echo ($plano->plano_id == $pedido->plano_id ? 'selected' : ''); ?>><?php echo $plano->plano_descr ;?> </option>
                                                                                <?php endforeach; ;?>
                                                                            </select>                                               
                                                                        </div>

                                                                        
                                                                        
                                                                        
                                                                        <div class="col-md-3 mt-3">
                                                                            <button type="button" id="btn-pesq-add-cliente" title='Pesquisar Associado Cadastrados ao Pedido' class='btn btn-success'><i class="fas fa-search"></i></button>
                                                                            <button type="button" id="btn-pesq-remove-cliente" title='Remove Associado Cadastrado ao Pedido' class='btn btn-google'><i class="fas fa-search-minus"></i></button>
                                                                            <button type="button" id="btn-pesq-novo-cliente" title='Cadastrar Associado' class='btn btn-primary'><i class="fas fa-user-plus"></i></button>
                                                                        </div>


                                                                    </div>  

                                                                    <div class="form-group row">


                                                                        <div class="col-md-4">
                                                                            <label><strong>Data Emissão</strong></label>
                                                                            <input style="font-weight: bold" type="date" class="form-control form-control-user date mt-0" name="dt_emissao" id="dt_emissao" value="<?php echo $pedido->dt_emissao ;?>" required readonly="true">
                                                                            <?php echo form_error('dt_emissao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                        </div>

                                                                        

                                                                          <div class="col-md-5">
                                                                            <label><strong>Canal Vendas:</strong></label>
                                                                            <select class="custom-select" name="canal_id" id="origem_fatura" style="font-weight: bold">
                                                                                <?php foreach ($canalvendas as $canal): ?>
                                                                                    <option style="font-weight: bold" value="<?php echo $canal->canal_id ;?>" <?php echo ($canal->canal_id == $pedido->canal_id ? 'selected' : ''); ?>><?php echo $canal->descr_canal ;?> </option>
                                                                                <?php endforeach; ;?>
                                                                            </select>                                               
                                                                        </div>


                                                                    </div>


                                                                    <div class="form-group row">

                                                                        <div class="col-md-4">
                                                                            <label><strong>Vendedor:</strong></label>
                                                                            <select class="custom-select" id="vendedor_id" name="vendedor_id" style="font-weight: bold">
                                                                                <?php foreach ($vendedores as $vendedor): ?>
                                                                                    <option style="font-weight: bold" value="<?php echo $vendedor->id ;?>"<?php echo ($vendedor->id == $pedido->vendedor_id ? 'selected' : ''); ?>><?php echo $vendedor->nome ;?> </option>
                                                                                <?php endforeach; ;?>

                                                                            </select>                                               
                                                                        </div>

                                                                      
                                                                        <div class="col-md-5">
                                                                            <label><strong>Status do Pedido:</strong></label>
                                                                            <select class="custom-select" id="controle_status" name="controle_status" style="font-weight: bold">
                                                                                <?php foreach ($status as $stat): ?>
                                                                                    <option style="font-weight: bold" value="<?php echo $stat->controle ;?>" <?php echo ($stat->controle == $pedido->controle_status ? 'selected' : ''); ?>><?php echo $stat->status_descr ;?> </option>
                                                                                <?php endforeach ;?>
                                                                            </select>                                               
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label><strong>Tipo Operação:</strong></label>
                                                                            <select class="custom-select" id="controle_tp_operacao" name="controle_tp_operacao" style="font-weight: bold">
                                                                                <?php foreach ($operacao as $op): ?>
                                                                                    <option style="font-weight: bold" value="<?php echo $op->controle ;?>" <?php echo ($op->controle == $pedido->controle_tp_operacao ? 'selected' : ''); ?>><?php echo $op->operacao_descr ;?> </option>
                                                                                <?php endforeach ;?>
                                                                            </select>                                               
                                                                        </div>

                                                                    </div>

                                                                </fieldset>

                                                    </div>    
                                                    
                                                    

                                                </div>    

                                            </div>
                                            
                                            <!-- itens do Faturamento-->
                                            <div class="tab-pane fade" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">

                                                <div class="form-group row">

                                
                                                    <div class="row col-md-12">


                                                                <fieldset class="border col-md-12">
                                                                    <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Parametros Pesquisa Procedimentos:</strong></i></legend>

                                                                    <div class="form-group row">
                                                             
                                                                        <div class="col-md-3">
                                                                            <button type="button" class="btn btn-primary btn-sm " name="btn-buscar-prod" id="btn-buscar-prod"><strong>Adicionar Procedimentos</strong></button>
                                                                        </div>
                                                                        
                                                                        <label class="mt-1"><strong>Total:</strong></label>
                                                                        <div class="col-md-2">
                                                                            <input type="text" name="total_prod"  id="total_prod" class="form-control form-control-user money2" data-decimal="." style="font-weight: bold; color: #990000; text-align: right;" readonly="true"/>   
                                                                        </div>     
                                                                        
                                                                        <label class="mt-1"><strong>Desc.:</strong></label>                                                                            
                                                                        <div class="col-md-2"> 
                                                                            <input type="text" name="total_desconto" id="total_desconto" class="form-control form-control-user money2" data-decimal="." style="font-weight: bold; color: #000; text-align: right" readonly="true"/>   
                                                                        </div>
                                                                        
                                                                        <label class="mt-1"><strong>Total a Pagar.:</strong></label>                                                                            
                                                                        <div class="col-md-2"> 
                                                                            <input type="text" name="total_pagar" id="total_pagar"  class="form-control form-control-user money2" data-decimal="." style="font-weight: bold; color: #00c; text-align: right" readonly="true"/>   
                                                                        </div>

                                                                        
                                                                    </div>  
                                                                    
                                                                    <!-- Totais dos procedimentos -->
                                                                    <div class="table-responsive table-striped" style="height: 190px; overflow: auto">
                                                                        <table width="100%" cellspacing="0" id="procedimentos-pedido">
                                                                            <thead style="background-color: #009999; color: #fffafa;">
                                                                                <tr>
                                                                                    <th style="display: none">#</th>
                                                                                    <th style="display: none">#</th>
                                                                                    <th>Procedimento</th>
                                                                                    <th>Valor</th>
                                                                                    <th>Desconto</th>
                                                                                    <th>Total</th>
                                                                                    <th>Rede Médica</th>
                                                                                    <th class='text-sm-right, text-center'>Ações</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody id="dados-procedimentos-pedido">


                                                                            </tbody>
                                                                        </table>
                                                                        
                                                                        
                                                                    </div>

                                                                    
                                                                </fieldset>
                                                                
                                                    </div>    

                                                </div>                                

                                            </div>

                                            <!-- Tela de Finalização -->
                                            <div class="tab-pane fade finalizacao" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">

                                                    <div class="col-md-12">


                                                                <fieldset class="border col-md-12" style="height: 280px;">
                                                                    <legend class="font-small"><i class="fas fa-business-time"></i>&nbsp;<strong> Dados de Encerramento da Venda:</strong></legend>

                                                                    <div class="form-group row" style="height: 245px; border: none">
                                                                        
                                                                        <div class="col-md-12  nav flex-column nav-pills" id="v-pills-tab-finaliza" role="tablist" aria-orientation="horizontal" style="height: 30px">
                                                                            <a title="Agendamentos de " class="nav-link active centered  btn-sm" id="v-pills-agendamentos-tab" data-toggle="pill" href="#v-pills-agendamentos" role="tab" aria-controls="v-pills-agendamentos" aria-selected="true" style="height: 20px;"><strong style="text-align: center">Agendamentos</strong></a> <br>
                                                                            <a title="Meios Pagamentos " class="nav-link centered  btn-sm" id="v-pills-pgto-tab" data-toggle="pill" href="#v-pills-pgto" role="tab" aria-controls="v-pills-pgto" aria-selected="false" style="height: 20px;"><strong style="text-align: center">Meios Pgto</strong></a> <br>
                                                                            <a title="Contas a Receber" class="nav-link centered btn-sm" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-receber" role="tab" aria-controls="v-pills-receber" aria-selected="false" aria-label="center" style="height: 20px;"><strong style="text-align: center">Contas a Receber</strong></a> <br>
                                                                            <a title="Observações" class="nav-link centered btn-sm" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-obs" role="tab" aria-controls="v-pills-obs" aria-selected="false" style="height: 20px; text-align: center "><strong style="text-align: center">Observações</strong></a>
                                                                        </div>



                                                                                     <div class="tab-content" id="v-pills-tabContent">

                                                                                            <!-- Agendamentos Rede Médica-->
                                                                                            <div class="tab-pane fade show active col-md-12" id="v-pills-agendamentos" role="tabpanel" aria-labelledby="v-pills-agendamentos">
                                                                                                
                                                                                                
                                                                                                <div class="form-group row">
                                                                                                    
                                                                                                    <div class="col-md-3 ml-2">
                                                                                                        <button type="button" id="agendar-rede-medica" class="btn btn-sm btn-facebook"><i class="fas fa-search"></i>&nbsp;Rede Médica do Pedido</button>
                                                                                                    </div>
                                                                                                    <label class="mt-1"><strong>Agendar para:</strong></label>                                                                                                    
                                                                                                    <div class="col-md-3">
                                                                                                        <input style="font-weight: bold" type="datetime-local" class="form-control form-control-user date mt-0" name="dt_agenda-geral" id="dt_agenda-geral" required>
                                                                                                        <?php echo form_error('teste', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                                                                    </div>
                                                                                                    <div class="col-md-3">
                                                                                                        <button type="button" id="aplicar-agendamento-geral" class="btn btn-sm btn-facebook"><i class="fas fa-list-ol"></i>&nbsp;Aplicar em todos</button>
                                                                                                    </div>
                                            
                                                                                                    
                                                                                                </div>    
                                                                                                
                                                                                                
                                                                                                <div class="form-group row">
                                                                                                
                                                                                                    <div class="col-md-12">
                                                                                                        <div class="table-responsive table-striped col-md-12" style="height: 190px; width: 800px; overflow: auto">
                                                                                                            <table width="100%" cellspacing="0" id="tabela-agendamentos">
                                                                                                        <thead style="background-color: #009999; color: #fffafa;">
                                                                                                            <tr>
                                                                                                                <th style="display: none">#</th>
                                                                                                                <th>Id</th>
                                                                                                                <th>Rede Médica</th>
                                                                                                                <th>Agendamento</th>
                                                                                                                <th class='text-sm-right, text-center'>Ações</th>
                                                                                                            </tr>
                                                                                                        </thead>

                                                                                                        <tbody id="dados-tabela-agendamentos">


                                                                                                        </tbody>
                                                                                                    </table>

                                                                                                        </div>
                                                                                                    </div>   
                                                                                                    
                                                                                                </div> 
                                                                                                
                                                                                            </div>
                                                                                            
                                                                                            
                                                                                            <!-- Meios de Pagamento-->
                                                                                            <div class="tab-pane fade" id="v-pills-pgto" role="tabpanel" aria-labelledby="v-pills-pgto-tab">

                                                                                                <div class="form-group row">

                                                                                                    <div class="col-md-12">
                                                                                                        <label><strong>Conta Custo:</strong></label>
                                                                                                        <select class="custom-select" id="centro_custo" name="controle_custo" style="font-weight: bold">
                                                                                                            <?php foreach ($custos as $custo ): ?>
                                                                                                            <option style="font-weight: bold" value="<?php echo $custo->controle ;?>"><?php echo $custo->codigo . ' | '.$custo->descricao ;?></option>
                                                                                                            <?php endforeach ;?>
                                                                                                        </select>                                               
                                                                                                    </div>

                                                                                                </div>

                                                                                                <div class="form-group row">

                                                                                                    
                                                                                                    
                                                                                                    <div class="col-md-2">
                                                                                                        <label for="dinheiro_receb"><strong>Dinheiro</strong></label>
                                                                                                        <input type="text" id="dinheiro_receb" class=" form-control form-control-user money3" name="dinheiro_receb" />
                                                                                                    </div>
                                                                                                    
                                                                                                    

                                                                                                    <div class="col-md-2">
                                                                                                        <label for="cartao"><strong>Cartão</strong></label>
                                                                                                        <input type="text" id="cartao" class=" form-control form-control-user money3"  name="cartao" value='<?php echo $pedido->cartao;?>'/>
                                                                                                    </div>

                                                                                                    <div class="col-md-2">
                                                                                                        <label for="boleto"><strong>Boleto</strong></label>
                                                                                                        <input type="text" id="boleto" class=" form-control form-control-user small money3" name="boleto" value='<?php echo $pedido->boleto;?>'/>
                                                                                                    </div>

                                                                                                    <div class="col-md-2">
                                                                                                        <label for="transferencia"><strong>Transf.</strong></label>
                                                                                                        <input type="text" id="transferencia" class=" form-control form-control-user small money3" name="transferencia" value='<?php echo $pedido->transferencia;?>'/>
                                                                                                    </div>

                                                                                                    <div class="col-md-2">
                                                                                                        <label for="pix"><strong>Pix</strong></label>
                                                                                                        <input type="text" id="pix" class=" form-control form-control-user small money3" name="pix" value='<?php echo $pedido->pix?>'/>
                                                                                                    </div>

                                                                                                    <div class="col-md-2">
                                                                                                        <label for="cortesia"><strong>Cortesia</strong></label>
                                                                                                        <input type="text" id="cortesia" class=" form-control form-control-user small money3" name="cortesia" value='<?php echo $pedido->cortesia;?>' />
                                                                                                    </div>

                                                                                                </div>

                                                                                                <div class="form-group row">

                                                                                                    
                                                                                                    <div class="col-md-12">
                                                                                                        
                                                                                                        <input type="text" id="troco" name="troco" style="font-size: 30px;  height: 50px; background-color: #0f6848; color: #fff; font-weight: bold; text-align: center" class="form-control money3">
                                                                                                    </div>
                                                                                                    
                                                                                                </div>

                                                                                            </div>

                                                                                            <!-- Vendas a Prazo LANCAR NO CONTAS A RECEBER -->
                                                                                            <div class="tab-pane fade p-2" id="v-pills-receber" role="tabpanel" aria-labelledby="v-pills-profile-tab">

                                                                                                <fieldset class="border col-md-12 p-2" style="height: 200px;">
                                                                                                    <legend class="font-small"><i class="fas fa-business-time"></i>&nbsp;<strong> Dados para Geração de Boletos:</strong></legend>
                                
                                                                                                
                                                                                                     <div class="form-group row">

                                                                                                    
                                                                                                    <div class="col-md-7">
                                                                                                        
                                                                                                        <div class="form-group row">
                                                                                                            
                                                                                                               <!-- Valor -->                                                                                               
                                                                                                                <div class="col-md-5">
                                                                                                                    <label for="vlr-receber"><strong>Valor</strong></label>
                                                                                                                    <input type="text" id="vlr-receber" name="vlr-receber" class=" form-control form-control-user small money2" value=""  />
                                                                                                                </div>


                                                                                                                <!-- Vencimento -->
                                                                                                                <div class="col-md-7">
                                                                                                                    <label for="dt-vcto"><strong>Vencimento</strong></label>
                                                                                                                    <input id="dt-vcto" name="dt_vcto" style="font-weight: bold" type="date" class="form-control form-control-user date mt-0">
                                                                                                                </div>

                                                                                                            
                                                                                                        </div> 
                                                                                                        
                                                                                                        <div class="form-group row">

                                                                                                            
                                                                                                             <div class="form-group col-md-12">

                                                                                                                 <div class="col-md-12">
                                                                                                                    <button type="button" id='btn-lancar-contas' class="btn btn-primary btn-lg col-md-12"><i class="fas fa-plus-circle"></i>&nbsp;Lançar</button>
                                                                                                                 </div>
                                                                                                        
                                                                                                              </div>


                                                                                                    <!-- botoes contas a receber-->




                                                                                                </div>
                                                                                                        
                                                                                                    </div>
                                                                                                    
                                                                                                    <div class="col-md-5">
                                                                                                        
                                                                                                        
                                                                                                                    <table id="receber-adicionados" style=' width: 100%; border: #00c 1px solid'>
                                                                                                                        <thead>
                                                                                                                            <tr>
                                                                                                                               <th style="background-color: #003399; color: #fff; width: 30px;">Nº</th>
                                                                                                                               <th style="background-color: #003399; color: #fff; width: 70px;">Valor</th>
                                                                                                                               <th style="background-color: #003399; color: #fff; width: 100px;">Vencimento</th>
                                                                                                                               <th style="background-color: #003399; color: #fff; width: 30px; text-align: right">Ações</th>

                                                                                                                            </tr>
                                                                                                                        </thead>
                                                                                                                        <tbody id="receber_tabela">

                                                                                                                        </tbody>
                                                                                                                        <tfoot>

                                                                                                                        </tfoot>
                                                                                                                    </table>

                                                                                                        
                                                                                                        
                                                                                                    </div>
                                                                                                    

                                                                                                </div>    
                                                                                                    
                                                                                                </fieldset>

                                                                                            </div>

                                                                                            <!-- Observação -->
                                                                                            <div class="tab-pane fade" id="v-pills-obs" role="tabpanel" aria-labelledby="v-pills-messages-tab">

                                                                                                <p align="center">
                                                                                                     <textarea name="obs" class="col-md-12" style="height: 180px; width: 700px "><?php echo $pedido->obs;?></textarea>
                                                                                                </p>

                                                                                            </div>


                                                                                     </div>

                                                                        
                                                                    </div>  

                                                                </fieldset>

                                                    </div>    

                                            </div>
                                            <!-- Fim da Tela de Finalização --> 

                                        </div>

                                        <!-- tabela para inserção de dados -->
                                        <div id="produtos"></div>

                                        <!-- tabela para inserção de dados contas a receber -->
                                        <div id="cta_receber"></div>
                                        
                                        <div id="agendamentos"></div>
                                        
                                        <input type="hidden" id="cliente_id" name="associado_id" value='<?php echo $associado->cliente_id; ?>'>
                                        <input type="hidden" name="dinheiro" id="dinheiro" value="<?php echo $pedido->dinheiro;?>"/>
                                        <input type="hidden" name="qtde_procedimentos" id="qtde_procedimentos">
                                        <input type="hidden" name="qtde_boletos" id="qtde_boletos">
                                        <input type="hidden" name="qtde_agendamentos" id="qtde_agendamentos">
                                        

                                </form>
                                
                                
                    <!-- modal pesquisa procedimentos   -->
                    <div class="modal fade centered" id="modal-adicionar-procedimentos" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">

                                <form id="form1" class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    
                                    <!-- Cabeçalho -->
                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados de Pesquisa de Procedimentos</strong></i></legend>

                                        <div class="form-group row">

                                            <div class="col-md-5">
 
                                                
                                                <div class="custom-control custom-radio custom-control-inline mt-2">
                                                    <input type="radio" id="pesq-id-procedimento" name="pesq" class="custom-control-input" value="1">
                                                    <label class="custom-control-label pt-1" for="pesq-id-procedimento"><strong>Código</strong></label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline mt-2">
                                                    <input type="radio" id="pesq-sigla-procedimento" name="pesq" class="custom-control-input" value="2">
                                                    <label class="custom-control-label pt-1" for="pesq-sigla-procedimento"><strong>Sigla</strong></label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="pesq-descr-procedimento" name="pesq" class="custom-control-input" value="3">
                                                    <label class="custom-control-label pt-1" for="pesq-descr-procedimento"> <strong>Descrição</strong></label>
                                                </div>
                                                
                                                <input type="text" class="form-control  form-control-user mt-0" style="text-align: center; font-weight: bold" name="text_pesquisa" id="text-pesquisa" autocomplete="off">
                                            
                                            </div>
                                            
                                            <div class="col-md-7">
                                                
                                                <div class="form-group row">

                                                <div class="mt-2 col-md-10">
                                                        <label for="clinica_id"><strong>Clinica</strong></label>
                                                        <select class="custom-select" name="clinica_id" id="clinica_id">
                                                            <option value="0" selected=""></option> 
                                                           <?php foreach ($clinicas as $clinica) :?>
                                                            <option value="<?php echo $clinica->clinica_id?>"><?php echo $clinica->clinica_fantasia ;?></option>
                                                           <?php endforeach; ?> 
                                                        </select>
                                                </div>
                                                <div class="mt-4 col-md-1">
                                                    <button type="button" id="buscar-procedimentos-clinica" class="btn btn-success "><i class="fas fa-search"></i></button>
                                                </div>    
                                                    
                                                </div>    
                                            
                                            </div>
                                            
                                            
                                         </div>
                                        
                                    </fieldset>
                                </form>    
                  
                                    <div id="dados_pesquisados_geral">    
                                
                                        <!-- pesq. procedimentos -->                                
                                         <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                             <table width="100%" cellspacing="0" id="tabela_procedimentos">
                                                 <thead style="background-color: #009999; color: #fffafa">
                                                     <tr>
                                                         <th></th>
                                                         <th>#</th>
                                                         <th>Procedimento</th>
                                                         <th>Sigla</th>
                                                         <th>Grupo</th>
                                                         <th>Ativo</th>
                                                     </tr>
                                                 </thead>



                                                 <tbody id="dados_procedimentos">

                                                 </tbody>



                                             </table>
                                        </div>   

                                        <!-- dados das Clinicas que executam o Procedimento -->                                
                                         <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                             <table width="100%" cellspacing="0" id="tabela_procedimentos_clinicas">
                                                 <thead style="background-color: #009999; color: #fffafa">
                                                     <tr>
                                                         <th></th>
                                                         <th>#</th>
                                                         <th>Clinica</th>
                                                         <th>Fones</th>
                                                         <th>Preço</th>
                                                         <th></th>
                                                     </tr>
                                                 </thead>

                                                 <tbody id="dados_procedimentos_clinicas">

                                                 </tbody>

                                             </table>
                                         </div>   
                                    </div>
                                    
                                
                                    <div id="dados_pesquisados_clinica">    
                                

                                        <!-- dados das Clinicas que executam o Procedimento -->                                
                                         <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                             <table width="100%" cellspacing="0" id="tab_procedimentos_clinicas">
                                                 <thead style="background-color: #009999; color: #fffafa">
                                                     <tr>
                                                         <th></th>
                                                         <th>#</th>
                                                         <th>Procedimento</th>
                                                         <th>Clinica</th>
                                                         <th>Preço</th>
                                                         <th></th>
                                                     </tr>
                                                 </thead>

                                                 <tbody id="tab_dados_procedimentos_clinicas">

                                                 </tbody>

                                             </table>
                                         </div>   
                                    </div>
                                
                                
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('produtos'); ?>">Fechar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                                
                                
                                


                            
                                                <!-- Fim do modal de itens selecionados -->            

                                              
                                                <!-- modal Pesquisar Clientes Cadastrados   -->
                                                 <div class="modal fade" id="modal-buscar-clientes" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                                                           <div class="modal-dialog modal-lg modal-dialog-centered" >
                                                               <div class="modal-content" >
                                                                   <p align="Center"><strong style="font-size: x-large">Pesquisar Associados Cadastrados</strong></p>                            
                                                                       <div class="col-md-5">
                                                                           <strong>Nome do Cliente</strong>
                                                                           <input type="text" class="form-control form-control-user form-control-sm mt-0" name="cliente_nome" id="modal-cliente-nome" autocomplete="off">
                                                                       </div>

                                                                       <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                                                           <table width="100%" cellspacing="0" id="tabela-modal-clientes-encontrados">
                                                                               <thead style="background-color: #009999; color: #fffafa">
                                                                                   <tr>
                                                                                       <th>#</th>
                                                                                       <th>Nome do Cliente</th>
                                                                                       <th>CPF ou CNPJ</th>
                                                                                       <th>Cidade</th>
                                                                                       <th>Fone</th>
                                                                                       <th class='text-sm-right, text-center'>Ações</th>
                                                                                   </tr>
                                                                               </thead>

                                                                               <tbody id="dados-tabela-modal-clientes-encontrados">

                                                                               </tbody>
                                                                           </table>
                                                                       </div>   

                                                                   <div class="modal-footer">
                                                                       <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                
                                                
                                                 <!-- modal Cadastrar cliente   -->
                                                 <div class="modal fade" id="modal-cad-cliente" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                                    <div class="modal-dialog modal-xl">
                        <div class="modal-content" style="background-color: #0086b3">


                            <form class="user" method="POST" name="form_add" id="form-add-associado" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                    
                                <fieldset class="mt-4 border p-2">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Associado</strong></i></legend>

                                    <div class="form-group row" >
                                        <div class="col-md-2">
                                                <label style="color: white"><strong>CPF Associado(a)</strong></label>
                                                <input type="text" class="form-control form-control-user cpf" name="cliente_cpf_cnpj" id="cliente_cpf_cnpj" value="<?php echo set_value('cliente_cpf_cnpj'); ?>" >
                                                <?php echo form_error('cliente_cpf', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label style="color: white"><strong>Nome Associado(a)</strong></label>
                                            <input type="text" class="form-control form-control-user mt-0" name="cliente_nome" id="cliente_nome" value="<?php echo set_value('cliente_nome'); ?>">
                                            <?php echo form_error('cliente_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        <div class="col-md-2">
                                            <label style="color: white"><strong>Data Nascimento</strong></label>
                                            <input type="date" class="form-control form-control-user-date" name="cliente_dt_nascimento" id="cliente_dt_nascimento" value="<?php echo set_value('cliente_dt_nascimento'); ?>">
                                            <?php echo form_error('cliente_dt_nascimento', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                        <div class="col-md-2">
                                            <label style="color: white"><strong>Celular</strong></label>
                                            <input type="text" class="form-control form-control-user phone_with_ddd" name="cliente_fone" id="cliente_fone" value="<?php echo set_value('cliente_fone'); ?>">
                                            <?php echo form_error('cliente_fone', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        <div class="col-md-2">
                                            <label style="color: white"><strong>Fone Fixo</strong></label>
                                            <input type="text" class="form-control form-control-user phone_with_ddd" name="cliente_fone2" id="cliente_fone2" value="<?php echo set_value('cliente_fone2'); ?>">
                                            <?php echo form_error('cliente_fone2', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                    </div>

                                    <div class="form-group row">

                                        
                                        <div class="col-md-2">
                                            <label class="" style="color: white"><strong>RG Associado(a)</strong></label>
                                            <input type="text" class="form-control form-control-user" name="cliente_rg_ie" id="cliente_rg_ie" value="<?php echo set_value('cliente_rg_ie'); ?>">
                                            <?php echo form_error('cliente_rg_ie', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <label style="color: white"><strong>Nome do Pai</strong></label>
                                            <input type="text" class="form-control form-control-user" name="cliente_pai" id="cliente_pai"  value="<?php echo set_value('cliente_pai'); ?>">
                                            <?php echo form_error('cliente_pai', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                        <div class="col-md-3">
                                            <label style="color: white"><strong>Nome da Mãe</strong></label>
                                            <input type="text" class="form-control form-control-user" name="cliente_mae" id="cliente_mae" value="<?php echo set_value('cliente_mae'); ?>">
                                            <?php echo form_error('cliente_mae', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label style="color: white"><strong>Email</strong></label>
                                            <input type="email" class="form-control form-control-user" name="cliente_email" id="cliente_email" value="<?php echo set_value('cliente_email'); ?>">
                                            <?php echo form_error('cliente_email', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>


                                    </div>

                                </fieldset> 

                                <fieldset class="mt-4 border p-2">

                                    <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Associado</strong></i></legend>
                                    <div class="form-group row">

                                        <div class="col-md-2">
                                            <label style="color: white">Cep</label>
                                            <input type="text" class="form-control form-control-user cep" id="cep" name="cliente_cep"  value="<?php echo set_value('cliente_cep'); ?>">
                                            <?php echo form_error('cliente_cep', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                        <div class="col-md-1">
                                            <label style="color: white"><strong>Estado</strong></label>
                                            <input type="text" class="form-control form-control-user uf" id="uf" name="cliente_uf" value="<?php echo set_value('cliente_uf'); ?>">
                                            <?php echo form_error('cliente_uf', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                        <div class="col-md-3">
                                            <label style="color: white"><strong>Cidade</strong></label>
                                            <input type="text" class="form-control form-control-user cidade" id="cidade" name="cliente_xmunicipio"  value="<?php echo set_value('cliente_xmunicipio'); ?>">
                                            <?php echo form_error('cliente_xmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        <div class="col-md-2">
                                            <label style="color: white"><strong>Bairro</strong></label>
                                            <input type="text" class="form-control form-control-user" id="bairro" name="cliente_bairro"  value="<?php echo set_value('cliente_bairro'); ?>">
                                            <?php echo form_error('cliente_bairro', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                        <div class="col-md-3">
                                            <label style="color: white"><strong>Endereço</strong></label>
                                            <input type="text" class="form-control form-control-user rua" id="rua" name="cliente_endereco"  value="<?php echo set_value('cliente_endereco'); ?>">
                                            <?php echo form_error('cliente_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                        <div class="col-md-1">
                                            <label style="color: white"><strong>IBGE</strong></label>
                                            <input type="text" class="form-control form-control-user rua" id="ibge" name="cliente_cmunicipio"  value="<?php echo set_value('cliente_cmunicipio'); ?>">
                                            <?php echo form_error('cliente_cmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                    </div>

                                </fieldset>

                                <fieldset class="mt-4 border p-2">

                                    <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Configurações</strong></i></legend>

                                    <div class="form-group row">

                                        <div class="col-md-1">
                                            <label style="color: white"><strong>Ativo</strong></label>
                                            <select class="custom-select" name="cliente_ativo">
                                                <option value="0" >Não</option>
                                                <option value="1" selected="" >Sim</option>
                                            </select>

                                        </div>

                                        <div class="col-md-3">
                                            <label style="color: white"><strong>(Motivo) - Ativo</strong></label>
                                            <input type="text" class="form-control form-control-user" name="cliente_motivo_ativo"  value="<?php echo set_value('cliente_motivo_ativo'); ?>">
                                            <?php echo form_error('cliente_motivo_ativo', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                          
                                        <div class="col-md-3">
                                            <label style="color:white"><strong>Pano Assistencial:</strong></label>
                                            <select class="custom-select" name="plano_id" id="plano_id">
                                                <?php foreach ($planos as $plano): ?>
                                                    <option value="<?php echo $plano->plano_id ;?>" <?php echo ($plano->plano_id == '1' ? 'selected' : ''); ?>><?php echo $plano->plano_descr ;?> </option>
                                                <?php endforeach; ;?>
                                            </select>                                               
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <label style="color: white"><strong>Como nos Conheceu?</strong></label>
                                            <select class="custom-select" name="prospeccao">
                                                <option value="Loja" >Loja</option>
                                                <option value="Indicacao Amigo" >Indicação Amigo</option>
                                                <option value="Google" >Google</option>
                                                <option value="Youtube" >Youtube</option>
                                                <option value="Facebook" >Facebook</option>
                                                <option value="Instagram" >Instagram</option>
                                                <option value="Linkdin" >Linkdin</option>
                                                <option value="Outros" >Outros</option>
                                            </select>

                                        </div>

                                        
                                        
                                        <div class="col-md-1">
                                            <label style="color: white"><strong>Matricula</strong></label>
                                            <input type="text" class="form-control form-control-user" name="cliente_id" id="cliente_id" disabled="true">
                                            <?php echo form_error('cliente_motivo_ativo', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>
                                
                                        
                                           
                                        
                                    </div>
                                    
                                    <p align='center'>
                                            
                                                <button type="submit" title="Salva Cadastro do Associado" id='btn-add-associado' class="btn btn-success">Salvar Cadastro</button>
                                                <button type="button" title="Cadastra Dependentes ao Associado" id='btn-add-dependentes' class="btn btn-dark">Dependentes</button>
                                                <button type="button" title="Cadastra Contatos ao Associado" id='btn-add-contatos' class="btn btn-info">Contatos</button>
                                                <button type="button" id='btn-add-procedimentos' class="btn btn-warning">Procedimentos</button>
                                                <button type="button" id='btn-add-cash' class="btn btn-danger">Cash</button>
                                    </p>


                                </fieldset>
                                

                            </form>

                            <div class="modal-footer">

                                <button type="button" class="btn btn-secondary" data-dismiss="modal"> <a href="<?php base_url('clientes'); ?>">Fechar</a></button>

                            </div>
                            
                            
                            <!-- Modals dos botoes -->
                         
                            <!-- modal  Dependentes-->
                                <div class="modal fade" id="dependente"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><strong style='color: #0073ea'>Cadastro de Dependentes</strong></h5>
                                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                        <form class="user" method="POST" name="form_add" id="form-add-dependentes" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                            
                                                            
                                                            
                                                            <fieldset class="border p-2">

                                                                <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;<strong>Dados do Dependente</strong></i></legend>
                                                                <div class="form-group row">

                                                                    <div class="col-md-6">
                                                                        <label>Nome Completo</label>
                                                                        <input type="text" class="form-control form-control-user" id="nome_dependente" name="nome_dependente" style="background-color: #E8F0FE">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label>CPF</label>
                                                                        <input type="text" class="form-control form-control-user cpf" id="cpfdependente" name="cpfdependente" style="background-color: #E8F0FE">
                                                                    </div>

                                                        
                                                                    <div class="col-md-3">
                                                                        <label><strong>Dt. Nasc.</strong></label>
                                                                        <input type="date" class="form-control form-control-user" id="nascimento_dependente" name="nascimento_dependente" style="background-color: #E8F0FE">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label ><strong>Parentesco</strong></label>
                                                                        <input type="text" class="form-control form-control-user" id="parentesco_dependente" name="parentesco_dependente" style="background-color: #E8F0FE">
                                                                    </div>

                                                                    <div class="col-md-3">
                                                                        <label ><strong>Fone</strong></label>
                                                                        <input type="text" class="form-control form-control-user phone_with_ddd" id="celular_dependente" name="celular_dependente" style="background-color: #E8F0FE">
                                                                    </div>
                                                                    
                                                                </div>

                                                            </fieldset>
                                                                                                                                                                             
                                                                                                                                                                             
                                                            <div class="mt-1" style="text-align: center"> 
                                                                
                                                                <input type="hidden" id="associado_id" name="associado_id">
                                                                
                                                                <button type="submit" id="btn-gravar-dependente" class="btn btn-info btn-sm">Gravar Dados</button>
                                                                <br>
                                                            </div>

                                                        </form>  
                                                    
                                                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                                            <table width="100%" cellspacing="0" id="dados-dependentes">
                                                                <thead style="background-color: #009999; color: #fffafa">
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Dependente</th>
                                                                        <th>CPF</th>
                                                                        <th>Nascimento</th>
                                                                        <th>Parentesco</th>
                                                                        <th>Fone</th>
                                                                        <th class='text-sm-right, text-center'>Ações</th>
                                                                    </tr>
                                                                </thead>

                                                                <tbody id="dependentes_tabela">

                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                                                
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                </div>
                                            </div>
                                       </div>
                                
                                </div>
                            
                            
                            <!-- modal  Contatos-->
                                <div class="modal fade" id="contatos"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><strong style='color: #0073ea'>Cadastro de Contatos</strong></h5>
                                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                        <form class="user" method="POST" name="form_add" id="form-add-contatos" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                            <fieldset class="border p-2">

                                                                <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;<strong>Dados do Contato</strong></i></legend>
                                                                <div class="form-group row">

                                                                    <div class="col-md-5">
                                                                        <label>Nome Completo</label>
                                                                        <input type="text" class="form-control form-control-user" id="nome_contato" name="nome_contato" style="background-color: #E8F0FE">
                                                                    </div>

                                                                    <div class="col-md-3">
                                                                        <label ><strong>Fone</strong></label>
                                                                        <input type="text" class="form-control form-control-user phone_with_ddd" id="fone_contato" name="fone_contato" style="background-color: #E8F0FE">
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <label ><strong>Email</strong></label>
                                                                        <input type="text" class="form-control form-control-user" id="email_contato" name="email_contato" style="background-color: #E8F0FE">
                                                                    </div>
                                                                    
                                                                </div>

                                                            </fieldset>
                                                                                                                                                                             
                                                                                                                                                                             
                                                            <div class="mt-1" style="text-align: center"> 
                                                                
                                                                <input type="hidden" id="associado_id_contato" name="associado_id_contato">
                                                                
                                                                <button type="submit" id="btn-gravar-contato" class="btn btn-info btn-sm">Gravar Dados</button>
                                                                <br>
                                                            </div>

                                                        </form>  
                                                    
                                                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                                            <table width="100%" cellspacing="0" id="dados-contatos">
                                                                <thead style="background-color: #009999; color: #fffafa">
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Nome do Contato</th>
                                                                        <th>Fone</th>
                                                                        <th>Email</th>
                                                                        <th class='text-sm-right, text-center'>Ações</th>
                                                                    </tr>
                                                                </thead>

                                                                <tbody id="contatos_tabela">

                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                </div>
                                            </div>
                                       </div>
                                
                                </div>

                            
                            
                            
                            
                            
                            
                        </div>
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

                       

