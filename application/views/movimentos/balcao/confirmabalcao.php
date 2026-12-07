<div class="container">


<input type="hidden" id="usuario" name="usuario" value="<?php echo $this->session->userdata('user_id'); ?>">

    <?php if ($usuario_permissoes->acessa_filial === '1') : ?>

        <!-- Cabeçalho da pagina -->
        <div class="card-header shadow">
            
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-3">
                    
                    <div class="topo">
        
                        <img 
                           src="<?php echo $logo ;?>" 
                           style="width:80%"
                           alt="Logo da Loja"
                        >
                        <br>
                         
                    </div>
                            
                    
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-6" style="text-align:center">
                    <h4>Vendas Balcão</h4>
                    <h3 style="font-weight:bold; color:#7b68ee"><?php echo $filial->filial_nome_fantasia;?></h3>
                </div>
                 <div class="col-sm-12 col-md-4 col-lg-2">
                    <div class="float-right">
                        <a type="button" class="btn form-control-user btn-danger mr-2 mt-2" href="<?php echo base_url('movimentos/fatura'); ?>">Sair</a>
                    </div>
                </div>
            </div>
            
           
        </div>

        <!-- Painel Vendas -->
        <div class="card-header shadow" style="text-align: center">

                <div class="row">
                    <center>
                        
                        <button 
                           type="button"
                           id="btn-pendentes"
                        >Pendentes</button>
                        <button 
                           type="button"
                           id="btn-confirmadas"
                        >Confirmadas</button>
                        Usuário:
                        <input 
                           type="text"
                           value="<?php echo $_SESSION['userName'] ;?>"/>
                        
                    </center>
                </div>
                
                <div id="pnl-vendas" class="mt-3">
                    
                    <div class="row">
                        <div class="col-lg-12 p-2"><input type="text" id="lbl-tipo" style="border:none; background-color:#A9A9A9; color:white; font-weight:bold; width:100%;  text-transform: uppercase; text-align:center"/></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <table id="tblVendas" class="display compact" width="100%" cellspacing="0">
                                <thead style="background-color: #6495ED; color: #fffafa">
                                    <tr>
                                        <td>#</td>
                                        <td>Emissão</td>
                                        <td>Fatura</td>
                                        <td>Cliente</td>
                                        <td>Valor</td>
                                        <td>Dinheiro</td>
                                        <td>Cartao</td>
                                        <td>Pix</td>
                                        <td>Duplicata</td>
                                        <td>Vendedor</td>
                                    </tr>
                                </thead>
                                <tbody id="d-tblVendas"></tbody>
                                
                            </table>
                        </div>
                        
                    </div>
                    
                    
                </div>
                
                <div id="resumos" class="mt-3">
                    
                    <div class="row">
                        
                        <div class="col-lg-4 shadow">
                            
                            <center><span style="font-size:25px">Vendas Recebidas</span></center><br>
                            
                            <table id="tblResumo" class="display" width="100%" cellspacing="0" style="font-size:14px">
                                <thead style="background-color: #6495ED; color: #fffafa">
                                    <tr>
                                      <td>#</td>
                                      <td>Entradas</td>
                                      <td>Saidas</td>
                                      <td>Saldo</td>
                                    </tr>
                                </thead>
                                <tbody id="d-tblResumo"></tbody>
                            </table>
                            
                                                       
                            
                        </div>
                        
                        <div class="col-lg-2 shadow">
                            
                            <center><span style="font-size:25px">Fretes</span></center><br>
                            
                            <div class="row">
                                
                                
                                <div class="col-lg-12">
                                    <button 
                                        type="button" 
                                        class="btn btn-primary col-lg-12"
                                        id="btn-view-frete"
                                        data-toggle="modal" 
                                        data-target="#modalFretes" 
                                        data-whatever="@getbootstrap"
                                    ><i class="fas fa-eye"></i><br>
                                    Ver
                                        
                                    </button>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mt-2">
                         
                                    <center>
                                        
                                        <input 
                                           type="text"
                                           id="lbl-fretes"
                                           class="col-lg-12"
                                           style="font-color:red;
                                                  font-size:30px;
                                                  font-weight:bold;
                                                  text-align:center"
                                           value="0"
                                        />
                                    </center>
                                 
                                            
                                    
                                </div>
                                
                                
                            </div>
                            
                            
                            
                        </div>
                    
                        <div class="col-lg-2 shadow">
                            
                            <center><span style="font-size:25px">Dupl. Rec.</span></center><br>
                            
                            <div class="row">
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-success col-lg-12"
                                        id="btn-lcto-duplicata-recebidas"
                                        data-toggle="modal" 
                                        data-target="#modalLctoPgto" 
                                        data-whatever="@getbootstrap"
                                    ><i class="fas fa-edit"></i>
                                    Lancar
                                    </button>
                                </div>
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-dark col-lg-12"
                                        id="btn-view-duplicata-recebidas"
                                        data-toggle="modal" 
                                        data-target="#modalDuplRecebidas-detalhes" 
                                        data-whatever="@getbootstrap"
                                    ><i class="fas fa-eye"></i>
                                    Ver
                                        
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mt-2">
                                    <center>
                                        <input 
                                           type="text"
                                           id="lbl-Duplicatas-Recebidas"
                                           class="col-lg-12"
                                           style="font-color:red;
                                                  font-size:30px;
                                                  font-weight:bold;
                                                  text-align:center"
                                           value="0.00"
                                        />
                                    </center>
                                </div>
                            </div>
                            
                            
                            
                        </div>
                        
                        <div class="col-lg-2 shadow">
                            
                            <center><span style="font-size:25px">Despesas</span></center><br>
                            
                            <div class="row">
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-danger col-lg-12"
                                        id="btn-lancar-despesa"
                                        data-toggle="modal" 
                                        data-target="#modalRecibo"
                                    ><i class="fas fa-edit"></i>
                                    Lançar
                                        
                                    </button>
                                </div>
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-dark col-lg-12"
                                        id="btn-view-despesa"
                                        data-toggle="modal" 
                                        data-target="#modalDespesas-detalhes" 
                                        data-whatever="@getbootstrap"
                                    ><i class="fas fa-eye"></i>
                                    Ver
                                        
                                    </button>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mt-2">
                         
                                    <center>
                                        
                                        <input 
                                           type="text"
                                           id="lbl-Despesas"
                                           class="col-lg-12"
                                           style="font-color:red;
                                                  font-size:30px;
                                                  font-weight:bold;
                                                  text-align:center"
                                           value="0"
                                        />
                                    </center>
                                 
                                            
                                    
                                </div>
                                
                                
                            </div>
                            
                            
                            
                        </div>
                        
                        <div class="col-lg-2 shadow">
                            
                            <center><span style="font-size:25px">Sangrias</span></center><br>
                            
                            <div class="row">
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-success col-lg-12"
                                        data-toggle="modal" 
                                        data-target="#modalLctoSangria"
                                        id="btn-lancar-sangria"
                                    ><i class="fas fa-edit"></i>
                                    Lançar
                                        
                                    </button>
                                </div>
                                
                                <div class="col-lg-6">
                                    <button 
                                        type="button" 
                                        class="btn btn-dark col-lg-12"
                                        id="btn-view-sangras"
                                        data-toggle="modal" 
                                        data-target="#modalSangrias-detalhes"
                                    ><i class="fas fa-eye"></i>
                                    Ver
                                        
                                    </button>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-12 mt-2">
                         
                                    <center>
                                        
                                        <input 
                                           type="text"
                                           id="lbl-Sangrias"
                                           class="col-lg-12"
                                           style="font-color:red;
                                                  font-size:30px;
                                                  font-weight:bold;
                                                  text-align:center"
                                           
                                        />
                                    </center>
                                 
                                            
                                    
                                </div>
                                
                                
                            </div>
                            
                            
                            
                        </div>
                        
                    </div>
                    
                </div>



        </div>

       

        <!-- modal Meio de pagamento Pagamento -->
        <div class="modal fade centered" id="modalEntrada-Venda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <form method="POST" id="frm-confirma" name="frm_confirma" action="<?php echo BASE_URL('/BalcaoV2/baixarConfirma') ;?>">
                            
                              <div class="modal-body">

        
                                    <div class="row">
                                        <div class="col-md-3">
                                            <span for="total_venda_finaliza" style="color: #FFF; font-weight: bold;">Total Venda</span>
                                            <input type="text" style="width: 100%; color: green; font-weight: bold; text-align: center; font-size: large;" id="total_venda_finaliza" name="total_venda_finaliza" class="money2" readonly="true" />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_desconto_finaliza" style="color: #FFF; font-weight: bold;">Desconto</span>
                                            <input type="text" style="width: 100%; color: blue; font-weight: bold; text-align: center; font-size: large;" id="total_desconto_finaliza" name="total_desconto_finaliza" class="money2" readonly="true" />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_frete" style="color: #FFF; font-weight: bold;">Frete</span>
                                            <input type="text" style="width: 100%; color: blue; font-weight: bold; text-align: center; font-size: large;" id="total_frete" name="total_frete" class="money2" readonly="true" />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_liquido_finaliza" style="color: #FFF; font-weight: bold;">Total a Pagar</span>
                                            <input type="text" style="width: 100%; color: #009999; font-weight: bold; text-align: center; font-size: large;" id="total_liquido_finaliza" name="total_liquido_finaliza" class="money2" readonly="true" />
                                        </div>
                                    </div>
        
        
                                    <p align="center"><span style="font-size:xx-large; color:#FFF">Finalizar Venda</span></p>
        
                                    <!-- Meios de Pagamento -->
        
                                    <div class="form-group row">
        
                                        <div class='col-md-12'>
        
                                            <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>
        
        
                                                <div class="row">
        
                                                    <br>
                                                    <div class="col-md-6">
        
                                                        <fieldset class="col-md-12 mt-2 mb-2" style="border-top: solid 1px #fff">
                                                            <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Moedas:</strong></i></legend>
        
                                                            <div class="row">
        
                                                                <div class="col-md-6">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="dinheiro" style="color: #FFF; font-weight: bold;">Dinheiro</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: green; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="dinheiro" 
                                                                                name="dinheiro" 
                                                                                class="money2 limpaedit" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="pix" style="color: #FFF; font-weight: bold;">Pix</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: blue; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="pix" 
                                                                                name="pix" 
                                                                                class="money2 limpaedit" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="cartao" style="color: #FFF; font-weight: bold;">Cartão</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: #009999; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="cartao" 
                                                                                name="cartao" 
                                                                                class="money2 limpaedit" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="duplicata" style="color: #FFF; font-weight: bold;">Duplicata</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: red; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="duplicata" 
                                                                                name="duplicata" 
                                                                                class="money2 limpaeditduplicata" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <button type="button" style="width: 100%;" class="btn btn-sm btn-primary" id="btn-listar-contas" data-toggle="modal" data-target="#modal-contas-receber"><i class="fas fa-plus-circle"></i>&nbsp;Parcelar Duplicata</button>
                                                                        </div>
                                                                    </div>
        
                                                                </div>
                                                                <div class="col-md-6">
                                                                     &nbsp;
                                                                </div>
        
                                                            </div>
        
                                                        </fieldset>


        
        
                                                    </div>
        
                                                    <div class="col-md-6">
        
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TOTAL RECEBIDO" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" name="total_recebido" id="total_recebido" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:#FFF; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
        
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TROCO" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" id="troco" name="troco" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:black; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
        
                                                    </div>
        
                                                </div>
        
                                            </fieldset>
                                        </div>
        
                                    </div>
                                    <div class="form-group row" id="ClientePrazo">
        
                                        <div class='col-md-12'>
        
                                            <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Buscar Cliente:</strong></i></legend>
                                                <div class="row justify-content-center p-2">
                                                <input 
                                                   type="text"
                                                   class="form-control form-control-sm col-1 ml-1"
                                                   name="cliente_id"
                                                   id="cliente_id"
                                                />
                                                <input 
                                                   type="text"
                                                   class="form-control form-control-sm col-8 ml-1"
                                                   name="cliente_nome"
                                                   id="cliente_nome"
                                                />

                                                <button 
                                                   type="button"
                                                   class="btn btn-sm btn-dark col-1 ml-1"
                                                   id="btn-pesq-add-cliente"
                                                >
                                                <i class="fas fa-search"></i>
                                                </button>


                                                </div>
                                                
                                            </fieldset>
                                        </div>
                                    </div>        
        
                                </div>
        
                                <div class="modal-footer">
                                    
                                    <input type="hidden" name="controlePDV" id="controlePDV" />
                                    
                                    <button class="btn btn-success" type="button" id="btn-finalizar-venda" name="btn_finalizar_venda">Finalizar Venda [ F4 ]</button>
                                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>
        
                                </div>
                            
                            
                        </form>

                    </div>
                </div>
            </div>


     
        <!-- modal Produtos da Venda -->
        <div class="modal fade centered" id="modalProdutos-Venda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content p-2">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        
                        <center style="font-size:25px">Registros da Venda</center>

                        <br/>  

                        <div class="row">
                        <div class="col-lg-12">
                            <table id="tbl-itensPDV" class="display compact" width="100%" cellspacing="0">
                                <thead style="background-color: #6495ED; color: #fffafa">
                                    <tr>
                                        <td>Codigo</td>
                                        <td>Ean</td>
                                        <td>Descricao</td>
                                        <td>Un</td>
                                        <td>Preco</td>
                                        <td>Qtde</td>
                                        <td>Total</td>
                                        <td>Desc</td>
                                        <td>Total Pagar</td>
                                    </tr>
                                </thead>
                                <tbody id="d-tbl-itensPDV"></tbody>
                                
                            </table>
                        </div>
                        </div>
                    
                
                      
                        
                        
                        
                        
                        
                    </div>
                </div>
            </div>


        <!-- Modal formulario contas a receber -->
        <div class="modal fade centered" id="modal-contas-receber" tabindex="-1" role="dialog" style="background-color: #003399;">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                    <div class="modal-header">
    
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
    
                        <p align="center"><span style="color:#FFF; font-size: x-large;">Duplicatas ( Contas a Receber )</span></p>
                        <P align="center"><input type="text" id="total_duplicata" name="total_duplicata" style="background-color: transparent; font-size: xx-large; font-weight: bold; color: #FFF; border: none; text-align: center;" readonly="true" /></P>
    
                        <div class="row">
    
                            <div class="col-md-6">
                                <div class="form-group row">
    
                                    <div class="col-md-12">
                                        <span for="centro_custo_receber" style="color: #FFF; font-weight: bold;">Conta Custo:</span>
                                        <select class="custom-select" id="centro_custo_receber" name="centro_custo_receber" style="font-weight: bold">
                                            <?php foreach ($custos as $custo) : ?>
                                                <option style="font-weight: bold" value="<?php echo $custo->cod_reduzido; ?>"><?php echo $custo->codigo . ' | ' . $custo->descricao; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
    
                                </div>
    
                                <div class="form-group row">
    
                                    <!-- Valor -->
                                    <div class="col-md-3">
                                        <span style="font-weight:bold ; color:#FFF" for="vlr-receber">Valor</span>
                                        <input type="text" id="vlr-receber" name="vlr-receber" class="money4 col-md-12" style="height: 30px;" />
                                    </div>
    
                                    <!-- Tipo -->
                                    <div class="col-md-4">
                                        <span style="font-weight:bold ; color:#FFF">Tp. Dupl.:</span>
                                        <select id="tp-crediario" name="tp-crediario" style="font-weight: bold; height: 30px;" class="col-md-12">
                                            <option style="font-weight: bold" value="Boleto">Boleto</option>
                                            <option style="font-weight: bold" value="Crediario" selected>Crediario</option>
                                            <option style="font-weight: bold" value="Pix">Pix</option>
                                            <option style="font-weight: bold" value="Transf">Transf.</option>
                                            <option style="font-weight: bold" value="Deposito">Deposito</option>
                                            <option style="font-weight: bold" value="Cheque">Cheque</option>
    
                                        </select>
                                    </div>
    
                                    <!-- Vencimento -->
                                    <div class="col-md-5">
                                        <span for="dt-vcto" style="font-weight:bold ; color:#FFF">Vencimento</span>
                                        <input id="dt-vcto" name="dt_vcto" style="font-weight: bold; height: 30px;" type="date" class="col-md-12">
                                    </div>
    
                                </div>
    
                                <div class="form-group row">
    
                                    <div class="col-md-12">
                                        <button type="button" id='btn-lancar-contas' class="btn btn-primary btn-lg col-md-12"><i class="fas fa-plus-circle"></i>&nbsp;Lançar</button>
    
                                    </div>
    
                                    <!-- botoes contas a receber-->
    
                                </div>
    
    
    
    
                            </div>
                            <div class="col-md-6">
                                <table id="receber-adicionados" style=' width: 100%; border: #00c 1px solid'>
                                    <thead>
                                        <tr>
                                            <th style="background-color: #003399; color: #fff; width: 30px;"><strong>Nº</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Valor</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Tipo</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 100px;"><strong>Vencimento</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 30px; text-align: right"></th>
    
                                        </tr>
                                    </thead>
                                    <tbody id="receber_tabela">
    
                                    </tbody>
                                    <tfoot>
    
                                    </tfoot>
                                </table>
    
                            </div>
    
                        </div>
    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        
        
        
        <!-- impressão Recibo Avulso e Despesas -->
        <div class="modal fade centered" id="modalRecibo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <form class="user" method="POST" name="reciboAvulso" id="reciboAvulso" action="<?php echo base_url('cpr/reciboavulsoA4'); ?>" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                    <div class="modal-header">

                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="lcto_ccx" name="tipomov" class="custom-control-input" value="lcto_ccx" checked="">
                            <label class="custom-control-label pt-1" for="lcto_ccx" style="color: white"><strong>Lancar no Caixa</strong></label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="rec_avulso" name="tipomov" class="custom-control-input" value="rec_avulso">
                            <label class="custom-control-label pt-1" for="rec_avulso" style="color: white"><strong>Recibo Avulso</strong></label>
                        </div>

                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body">



                        <div class="form-group row">

                            <div class='col-md-3'>

                                <fieldset class="border col-md-12" style="height: 100px;">
                                    <legend class="font-small" style="color: white"><i class="far fa-money-bill-alt"></i>&nbsp;<strong> Tipo Recibo </strong></i></legend>
                                    <select class="custom-select mt-4" name="tipo_recibo">
                                        <option value="Receitas">Receitas</option>
                                        <option value="Despesas" selected="">Despesas</option>
                                    </select>

                                </fieldset>

                            </div>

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
                                            <label><strong style="color: #FFF">Nome</strong></label>
                                            <input type='text' class="form-control form-control-user" style="text-align: center; text-transform: uppercase;" name="nome_cliente">
                                        </div>
                                    </div>
                                    <div><br></div>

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
                                            <select class="custom-select" name="tipo_pgto" id="tipo_pgto">
                                                <option value="Dinheiro">Dinheiro</option>
                                                <option value="Cartao">Cartão</option>
                                                <option value="Transferencia">Transferência</option>
                                                <option value="Deposito">Deposito</option>
                                                <option value="Pix">Pix</option>
                                            </select>

                                        </div>
                                        <div class="col-md-5">
                                            <label><strong style="color: #FFF">Complemento.</strong></label>
                                            <input type='text' class="form-control form-control-user" name="complemento_pgto" id="complemento_pgto">
                                        </div>
                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Valor</strong></label>
                                            <input type='text' class="form-control form-control-user money2" name="vlr_pgto" id="vlr_pgto" style="text-align:right">
                                        </div>
                                        <div class="col-md-3">

                                            <button type="button" id="add_pgto_recibo" class="btn btn-form-control-user btn-dark mt-3">Adicionar Pgto</button>

                                        </div>
                                    </div>

                                    <div class="row" id="div_pgto">

                                        <div class="col-md-12">
                                            <br>
                                            <div class="table-responsive table-striped">
                                                <table width="100%" cellspacing="0" id="tabela_recibo_pgto">
                                                    <thead style="background-color: #808080; color: #fffafa; font-size: 14px;">
                                                        <tr>
                                                            <th style="display: none;">Chave Pgto</th>
                                                            <th>Meio Pgto</th>
                                                            <th>Complemento</th>
                                                            <th style="text-align:right">Valor</th>
                                                            <th style="text-align:right">Ações</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="dados-recibo_pgto">

                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                    </div>

                                    <div><br></div>



                                </fieldset>
                            </div>

                        </div>


                        <!-- Histórico -->
                        <div class="form-group row">

                            <div class='col-md-6'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-md-12">
                                            <label><strong style="color: #FFF">Referênte a:</strong></label>
                                            <textarea class="form-control" style="height: 80px" name="referente"></textarea>
                                        </div>
                                    </div>

                                    <div><br></div>

                                </fieldset>
                            </div>

                            <div class='col-md-6'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-md-6">
                                            <label><strong style="color: #FFF">Data</strong></label>
                                            <input type="date" class="form-control date form-control-user mt-0" name="dt_mov">
                                        </div>



                                    </div>

                                    <div class="row">

                                        <div class="col-md-12">
                                            <label><strong style="color: #FFF">Centro de Custo</strong></label>
                                            <select class="custom-select" name="custo_id">
                                                <?php foreach ($custos_pai as $pai) : ?>
                                                    <option value="<?php echo $pai->cod_reduzido; ?>">

                                                        <?php
                                                        if (intval(substr($pai->codigo, 0, 2), 10)  < 1) {
                                                            echo  $pai->codigo . ' - ' . $pai->descricao;
                                                        } elseif (intval(substr($pai->codigo, 3, 4), 10) < 1) {
                                                            echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) . $pai->descricao;
                                                        } elseif (intval(substr($pai->codigo, 6, 7), 10) < 1) {
                                                            echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) . $pai->descricao;
                                                        } elseif (intval(substr($pai->codigo, 9, 10), 10) < 1) {
                                                            echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) . $pai->descricao;
                                                        }; ?>

                                                    </option>
                                                <?php endforeach; ?>
                                            </select>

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
                            <input type="radio" id="termico" name="tipoimpressao" class="custom-control-input" value="termica">
                            <label class="custom-control-label pt-1" for="termico" style="color: white"><strong>Imprimir em: Térmica</strong></label>
                        </div>

                        <button type="submit" id="btn-gravar-recibo" class="btn btn-success btn-sm">Imprimir</button>



                    </div>

                    <div id="dados_pgto"></div>

                </form>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

        <!-- detalhes Despesas -->
        <div class="modal fade centered" id="modalDuplRecebidas-detalhes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
    
                    <div class="modal-body">
                        <p align="center">
    
                            <strong style="font-size: 18px;">Detalhamento de Duplicatas Recebidas</strong><br>
                            <input type="text" readonly="true" id="lbl-despesa" style="font-size: 14px; font-weight: bold; border: none; text-align: center; width: 300px;">
    
                        </p>
    
    
                        <div class="table-responsive table-striped">
                            <table width="100%" cellspacing="0" id="tbl-DuplRecebidas">
                                <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                    <tr>
                                        <th>#</th>
                                        <th>Cliente</th>
                                        <th>Valor</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Dinheiro</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Pix</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Cartao</th>
                                    </tr>
                                </thead>
    
                                <tbody id="d-tbl-DuplRecebidas">
    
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
        
        <!-- detalhes Despesas -->
        <div class="modal fade centered" id="modalDespesas-detalhes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
    
                    <div class="modal-body">
                        <p align="center">
    
                            <strong style="font-size: 18px;">Detalhamento de Despesas</strong><br>
                            <input type="text" readonly="true" id="lbl-despesa" style="font-size: 14px; font-weight: bold; border: none; text-align: center; width: 300px;">
    
                        </p>
    
    
                        <div class="table-responsive table-striped">
                            <table width="100%" cellspacing="0" id="tbl-Despesas">
                                <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                    <tr>
                                        <th>Favorecido</th>
                                        <th>Referencia</th>
                                        <th>Valor</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Dinheiro</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Pix</th>
                                        <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Cartao</th>
                                        <th style="background-color: #D2691E; color: #fff;"></th>
                                    </tr>
                                </thead>
    
                                <tbody id="d-tbl-Despesas">
    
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
        
        
        <!-- Lancamento de Sangrias -->
        <div class="modal fade centered" id="modalLctoSangria" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <form class="user" method="POST" name="form_add" id="frmAddSangria" action="<?php echo base_url('BalcaoV2/add_sangria'); ?>" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                    <div class="modal-header">

                        <h3 style="color:#FFF">Sangrias de Caixa</h3>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body">

                               


                        <!-- Meios de Pagamento -->

                        <div class="form-group row">

                            <div class='col-md-12'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Doc.</strong></label>
                                            <select class="custom-select" name="tipo_pgto_sangria" id="tipo_pgto_sangria">
                                                <option value="Dinheiro">Dinheiro</option>
                                                <option value="Cartao">Cartão</option>
                                                <option value="Transferencia">Transferência</option>
                                                <option value="Deposito">Deposito</option>
                                                <option value="Pix">Pix</option>
                                            </select>

                                        </div>
                                        <div class="col-md-5">
                                            <label><strong style="color: #FFF">Complemento.</strong></label>
                                            <input type='text' class="form-control form-control-user" name="complemento_sangria" id="complemento_sangria">
                                        </div>
                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Valor</strong></label>
                                            <input type='text' class="form-control form-control-user money2" name="vlr_pgto_sangria" id="vlr_pgto_sangria" style="text-align:right">
                                        </div>
                                        <div class="col-md-3">

                                            <button type="button" id="add_pgto_sangria" class="btn btn-form-control-user btn-dark mt-3">Adicionar Valor</button>

                                        </div>
                                    </div>

                                    <div class="row" id="div_sangria">

                                        <div class="col-md-12">
                                            <br>
                                            <div class="table-responsive table-striped">
                                                <table width="100%" cellspacing="0" id="tabela_sangria">
                                                    <thead style="background-color: #808080; color: #fffafa; font-size: 14px;">
                                                        <tr>
                                                            <th style="display: none;">Chave Pgto</th>
                                                            <th>Meio Pgto</th>
                                                            <th>Complemento</th>
                                                            <th style="text-align:right">Valor</th>
                                                            <th style="text-align:right">Ações</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="dados-tabela-sangria">

                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                    </div>

                                    <div><br></div>



                                </fieldset>
                            </div>

                        </div>


                        <!-- Histórico -->
                        <div class="form-group row">

                            <div class='col-md-6'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-md-12">
                                            <label><strong style="color: #FFF">Referênte a:</strong></label>
                                            <textarea class="form-control txt-form-sangria" style="height: 80px" name="referente" id="referente_sangria"></textarea>
                                        </div>
                                    </div>

                                    <div><br></div>

                                </fieldset>
                            </div>

                            <div class='col-md-6'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>
                                    <div class="row">
                                         <div class="col-md-12">
                                            <label><strong style="color: #FFF">Supervisor</strong></label>
                                            <input type='text' class="form-control form-control-user txt-form-sangria" style="text-align: center;" name="sangria_supervisor" id="sangria_supervisor">
                                            <input type='hidden' name="pws_sangria_supervisor" id="pws_sangria_supervisor">
                                        </div>
                                        
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6">
                                            <label><strong style="color: #FFF">Data</strong></label>
                                            <input type="date" class="form-control date form-control-user mt-0" name="dt_mov">
                                        </div>

                                        <div class="col-md-6">
                                            <br>
                                        <button type="submit" id="btn-gravar-sangria" class="btn btn-success btn-sm mt-2">Gravar Sangria</button>
                                        </div>



                                    </div>
                                    

                                 
                                    <div><br><br><br></div>

                                </fieldset>
                            </div>


                        </div>

                    </div>

                    <div id="dados_pgto_sangria"></div>

                </form>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

        <!-- detalhes Sangrias -->
        <div class="modal fade centered" id="modalSangrias-detalhes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p align="center">

                        <strong style="font-size: 18px;">Detalhamento de Sangrias do Caixa Geral</strong><br>
                        <input type="text" readonly="true" id="lbl-despesa" style="font-size: 14px; font-weight: bold; border: none; text-align: center; width: 300px;">

                    </p>


                    <div class="table-responsive table-striped">
                        <table width="100%" cellspacing="0" id="tbl-sangriasCCx">
                            <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                <tr>
                                    <th style="background-color: #D2691E; color: #fff;"></th>
                                    <th>Operador</th>
                                    <th>Recebido por:</th>
                                    <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Dinheiro</th>
                                    <th style="text-align: right;">Horario</th>
                                    <th>Referencia</th>
                                    
                                </tr>
                            </thead>

                            <tbody id="d-tbl-sangriasCCx">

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

        
        <!-- detalhes Fretes -->
        <div class="modal fade centered" id="modalFretes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p align="center">

                        <strong style="font-size: 18px;">Listagem de Fretes</strong><br>
                    
                    </p>


                    <div class="table-responsive table-striped">
                        <table width="100%" cellspacing="0" id="tbl-Fretes">
                            <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                <tr>
                                    <th>Cliente</th>
                                    <th>Valor</th>
                                    <th>Obs</th>
                                </tr>
                            </thead>
                            <tbody id="d-tbl-Fretes"></tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>


     <!-- modal Pesquisar Clientes Cadastrados   -->
     <div class="modal fade" id="modal-buscar-clientes"  style="background-color: #D3D3D3;" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <p align="Center"><strong style="font-size: x-large">Pesquisar Clientes Cadastrados</strong></p>
                <div class="col-md-5">
                    <strong>Nome do Cliente</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="cliente_nome" id="modal-cliente-nome" autocomplete="off">
                </div>

                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                    <table width="100%" cellspacing="0" id="tbl-clientes">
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

                        <tbody id="d-tbl-clientes">

                        </tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>


        <!-- Receber Contas Receber -->
        <div class="modal fade centered" id="modalLctoPgto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo site_url('public/img/fundo-degrade.png') ?> )">
                        <form class="user" method="POST" action="<?php echo base_url('receber/lctopgto'); ?>" name="frmlctopgto" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                            <div class="modal-header">
                                <div style="color:#fff">  
                                    <h2><strong>Lancar Pagamento Cliente</strong></h2>
                                </div>

                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>

                                <input type="hidden" name="cliente_id_pgto" id="cliente_id_pgto">
                                <input type="hidden" name="cliente_nome_pgto" id="cliente_nome_pgto">
                                <input type="hidden" name="tela" value="confirmapdv">
                                
                            </div>

                            <div class="modal-body">

                               <div class="form-group row">

                                    <div class="col-lg-12" style="border 1px solid">

                                        <div class="form-group row">

                                                <div class='col-md-3'>

                                                    <fieldset class="border col-md-12 p-2" style="height: 100px;">
                                                        <legend style="color: white; font-size:12px"><i class="far fa-money-bill-alt"></i>&nbsp;<strong> Tipo Pagamento </strong></i></legend>
                                                        <div><br></div>
                                                        <select class="custom-select custom-select-sm" name="tipo_recibo">
                                                            <option value="Adiantamento">Adiantamento</option>
                                                            <option value="Acerto">Acerto</option>
                                                        </select>

                                                    </fieldset>

                                                </div>

                                                <div class='col-md-9'>
                                                    <fieldset class="border col-md-12 p-2">
                                                        <legend style="color: white; font-size:12px"><i class="fas fa-user-tie"></i>&nbsp;<strong> Dados Fatura:</strong></legend>

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <label><strong style="color: #FFF">CPF/CNPJ.</strong></label>
                                                                <input type='text' 
                                                                       class="form-control form-control-user" 
                                                                       style="text-align: center" 
                                                                       name="cliente_cpf_cnpj" 
                                                                       id="cliente_cpf_cnpj"
                                                                       disabled
                                                                />
                                                            </div>
                                                            <div class="col-md-8">
                                                                <label><strong style="color: #FFF">Cliente</strong></label>
                                                                <input type='text' 
                                                                       class="form-control form-control-user" 
                                                                       style="text-align: center; text-transform: uppercase;" 
                                                                       id="cliente_nome_pgto_receber" 
                                                                       name="cliente_nome"
                                                                />
                                                            </div>
                                                        </div>
                                                        

                                                    </fieldset>
                                                </div>


                                        </div>

                                        <div id="buscar_clientes">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                <table width="100%" cellspacing="0" id="tbl-clientes-pagar" class="dataTable">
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

                                                    <tbody id="d-tbl-clientes-pagar" style="color:#fff">

                                                    </tbody>
                                                </table>
                                                </div>
                                            </div>
                                        </div>


                                        
                                        <div id="param_pgto">


                                            <!-- Selecionar Procedimentos -->
                                            <div class="form-group row">

                                                <div class='col-md-12'>
                                                    <fieldset class="border col-md-12 mt-2 p-2">
                                                        <legend style="color: white; font-size:12px"><i class="fas fa-user-tie"></i>&nbsp;<strong> Selacionar Procedimentos para pagamento:</strong></legend>
                                                        <div class="form-group row">
                                                    
                                                                <div class="col-md-4">

                                                                        <fieldset class="border col-md-12 mt-2 p-2">
                                                                            <legend style="color: white; font-size:12px"><strong>Contrato</strong></legend>
                                                                            
                                                                    
                                                                                <input type="number" 
                                                                                    class="form-control form-control-user custom-control-inline " 
                                                                                    name="contrato_pgto" 
                                                                                    id="contrato_pgto"
                                                                                    style="width:60%">

                                                                                <button type="button" 
                                                                                        id="buscar_contrato_pagar" 
                                                                                        class="btn btn-form-control-user custom-control-inline btn-dark"><strong><i class="fas fa-search"></i></strong></button>
                                                                        </fieldset>

                                                                </div>

                                                                <div class="col-md-4">
                                                                        <fieldset class="border col-md-12 mt-2 p-2" style="text-align:center">
                                                                            <legend style="color: white; font-size:12px"><strong>Abertos</strong></legend>
                                                                            <button type="button" 
                                                                                    id="buscar_contratos_abertos_pagar" 
                                                                                    class="btn btn-form-control-user btn-dark">Buscar
                                                                            </button>
                                                                            <button type="button" 
                                                                                    id="print_contratos_abertos_pagar" 
                                                                                    class="btn btn-form-control-user btn-warning"><i class="fas fa-print"></i>
                                                                            </button>
                                                                        </fieldset>

                                                                </div>
                                                                <div class="col-md-4">
                                                                        <fieldset class="border col-md-12 mt-2 p-2" style="text-align:center">
                                                                            <legend style="color: white; font-size:12px"><strong>Vencidos</strong></legend>
                                                                            <button type="button" 
                                                                                    id="buscar_contratos_venciadas_pagar" 
                                                                                    class="btn btn-form-control-user btn-dark ">Buscar
                                                                            </button>
                                                                            <button type="button" 
                                                                                    id="print_contratos_vencidas_pagar" 
                                                                                    class="btn btn-form-control-user btn-warning"><i class="fas fa-print"></i>
                                                                            </button>
                                                                        </fieldset>

                                                                </div>
                                                        </div>

                                                        <div class="form-group row" id="totais_pagar">


                                                            <div class="col-md-5 shadow p-2" style="font-size:12px">
                                                                <label><strong style="color: #FFF">Total Aberto</strong></label>
                                                                <input type="text" class="form-control form-control-user mt-0" style="text-align:center; font-weight:bold" name="vlr_total_aberto" id="vlr_total_aberto" readonly="true">
                                                            </div>
                                                            <div class="col-md-5 shadow p-2" style="font-size:12px">
                                                                <label><strong style="color: #FFF">Digite o Valor a Pagar</strong></label>
                                                                <input type="text" class="form-control form-control-user money mt-0" style="text-align:center" name="vlr_total_pagar" id="vlr_total_pagar" autocomplete="off">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" id="select_procedimentos_pagar" class="btn btn-form-control-user btn-dark mt-4">Selecionar</button>
                                                            </div>

                                                        </div>

                                                        <div class="form-group row">

                                                        <div class="col-lg-12 table-responsive table-striped mt-2">
                                                                <table width="100%" cellspacing="0" style="font-size:12px" id="tblProcFaturas-aberta-pagar" class="display table-striped mt-2">
                                                                    <thead style="background-color: #009999; color: #fffafa; font-size: 12px;">
                                                                        <tr>
                                                                            <th>Contrato</th>
                                                                            <th>Parcela</th>
                                                                            <th style="text-align:right">Original</th>
                                                                            <th style="text-align:right">Aberto</th>
                                                                            <th style="text-align:right">Pago</th>
                                                                            <th style="text-align:right">Restante</th>
                                                                        
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody id="d-tblProcFaturas-aberta-pagar" style="font-size: 12px; color:#fff">

                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                </div>

                                            </div>

                                            <!-- Meios de Pagamento -->

                                            <div class="form-group row">

                                                <div class='col-md-12'>
                                                    <fieldset class="border col-md-12 mt-2 p-2">
                                                        <legend style="color: white; font-size:14px"><i class="fas fa-user-tie"></i>&nbsp;<strong> Meio de Pagamento:</strong></legend>

                                                        <div class="row">

                                                            <div class="col-md-2">
                                                                <label><strong style="color: #FFF">Doc.</strong></label>
                                                                <select class="custom-select custom-select-sm" name="tipo_pgto" id="tipo_pgto_ctaReceber">
                                                                    <option value="Dinheiro">Dinheiro</option>
                                                                    <option value="Credito">Cartão Credito</option>
                                                                    <option value="Debito">Cartão Debito</option>
                                                                    <option value="Transferencia">Transferência</option>
                                                                    <option value="Pix">Pix</option>
                                                                    <option value="Boleto">Boleto</option>
                                                                </select>

                                                            </div>
                                                            <div class="col-md-5">
                                                                <label><strong style="color: #FFF">Complemento.</strong></label>
                                                                <input type='text' class="form-control form-control-sm" name="complemento_pgto" id="complemento_pgto_ctaReceber">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label><strong style="color: #FFF">Valor</strong></label>
                                                                <input type='text' class="form-control form-control-sm money2" name="vlr_pgto_receber" id="vlr_pgto_receber_ctaReceber" style="text-align:right">
                                                            </div>
                                                            <div class="col-md-3">

                                                                <button type="button" id="add_pgto_recibo_ctaReceber" class="btn btn-form-control-user btn-dark mt-3">Adicionar Pgto</button>

                                                            </div>
                                                        </div>

                                                        <div class="row" id="div_pgto">

                                                            <div class="col-md-12">
                                                                <br>
                                                                <div class="table-responsive table-striped">
                                                                    <table width="100%" cellspacing="0" id="tabela_recibo_pgto_ctaReceber">
                                                                        <thead style="background-color: #808080; color: #fffafa; font-size: 14px;">
                                                                            <tr>
                                                                                <th style="display: none;">Chave Pgto</th>
                                                                                <th>Meio Pgto</th>
                                                                                <th>Complemento</th>
                                                                                <th style="text-align:right">Valor</th>
                                                                                <th style="text-align:right">Ações</th>
                                                                            </tr>
                                                                        </thead>

                                                                        <tbody id="dados-recibo_pgto_ctaReceber">

                                                                        </tbody>
                                                                    </table>


                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div><br></div>



                                                    </fieldset>
                                                </div>

                                            </div>


                                            <div class="form-group row">

                                            <div class="col-lg-12">


                                                <!-- Histórico -->
                                                <div class="form-group row">

                                                    <div class='col-md-12'>
                                                        <fieldset class="border col-md-12 p-2">
                                                            <legend style="color: white; font-size:14px"><i class="fas fa-user-tie"></i>&nbsp;<strong> Histórico:</strong></legend>

                                                            <div class="row">

                                                                <div class="col-md-12">
                                                                    <label><strong style="color: #FFF">Observacao:</strong></label>
                                                                    <textarea class="form-control" style="height: 80px" name="referente"></textarea>
                                                                </div>
                                                            </div>

                                                            <div><br></div>

                                                        </fieldset>
                                                    </div>

                                                </div>
                                            
                                            
                                                <!-- Histórico -->
                                                <div class="form-group row">

                                                

                                                    <div class='col-md-12'>
                                                        <fieldset class="border col-md-12 p-2 mt-2">
                                                            <legend style="color: white; font-size:14px"><i class="fas fa-user-tie"></i>&nbsp;<strong> Detalhes:</strong></legend>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                        <label><strong style="color: #FFF">Centro de Custo</strong></label>
                                                                        <select class="custom-select" name="custo_id">
                                                                            <?php foreach ($custos_pai as $pai) : ?>
                                                                                <option value="<?php echo $pai->cod_reduzido; ?>">

                                                                                    <?php
                                                                                    if (intval(substr($pai->codigo, 0, 2), 10)  < 1) {
                                                                                        echo  $pai->codigo . ' - ' . $pai->descricao;
                                                                                    } elseif (intval(substr($pai->codigo, 3, 4), 10) < 1) {
                                                                                        echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) . $pai->descricao;
                                                                                    } elseif (intval(substr($pai->codigo, 6, 7), 10) < 1) {
                                                                                        echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) . $pai->descricao;
                                                                                    } elseif (intval(substr($pai->codigo, 9, 10), 10) < 1) {
                                                                                        echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) . $pai->descricao;
                                                                                    }; ?>

                                                                                </option>
                                                                            <?php endforeach; ?>
                                                                        </select>

                                                                </div>

                                                            </div>
                                                            <br>
                                                            <div class="row">

                                                            <div class="col-md-12">
                                                                <button type="submit" id="btn-gravar-recibo-duplicata" class="btn btn-success btn-sm col-md-12">Gravar Pagamento</button>
                                                                </div>

                                                            </div>



                                                        </fieldset>
                                                    </div>


                                                </div>


                                            </div>

                                        </div>
                      


                                    </div>


                                        

                                    </div>
                                </div>    
                                
                               
                            </div>

                            <div id="dados_pgto_duplicata"></div>
                            <div id="contratos_pgto_duplicata"></div>

                        </form>

                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
        </div>
      
     <!-- Lancamento de Sangrias -->
     <div class="modal fade centered" id="modalPrintBalcao" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                    

                    <div class="modal-body">

                        <div class="card shadow mb-4" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                                <strong style=" font-size: x-large">IMPRIMIR DOCUMENTOS DO CAIXA!</strong><br>
                            </div>

                            <div class="card-header centered py-3" style="text-align:center" id="imprimeDOC">

                                <div class="form-group row justify-content-center">
                                                
                                    <div class="col-md-3">
                                    <?php 
                                    
                                        $doc = '';
            
                                        if($_SESSION['franquia'] == 'MAREROXA'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        }
                                        if($_SESSION['franquia'] == 'CPAD'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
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
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'KBCA'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'RODNEY'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'NOSSOLAR'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'LIDER'){
                                            $doc = 'BalcaoV2/pdf_cupom/';
                                        };
                                        if($_SESSION['franquia'] == 'XAVIER'){
                                            $doc = 'BalcaoV2/pdf_cupom/';
                                        };

                                        ?> 
                                    
                                        <button 
                                            type="button" 
                                            class="btn btn-success btn-icon-split btn-lg btn-imprimir-venda" 
                                            id="btn-imprimir-venda"
                                            style="width:100%"
                                            value="<?php echo $doc?>"
                                        >
                                            <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                            <span class="text">Imprimir <br>Venda</span>
                                        </button>

                                        
                                    </div>

                                    <div class="col-md-3">
                                        <button 
                                            type="button" 
                                            class="btn btn-primary btn-icon-split btn-lg"
                                            style="width:100%"
                                            id="btn-imprimir-venda-a4"
                                        >
                                            <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                            <span class="text">Imprimir <br> Entrega</span>
                                        </button>
                                    </div>


                                    <div class="col-md-3">
                                    
                                            <button 
                                                type="button" 
                                                class="btn btn-dark btn-icon-split btn-lg btn-imprimir-cupom" 
                                                id="btn-imprimir-cupom" 
                                                style="width: 100%;">
                                                <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                                <span class="text">Imprimir Cupom</span>
                                            </button>


                                    </div>
                                
                                    <div class="col-md-3">
                                            <button  
                                                type="button" 
                                                class="btn btn-info btn-icon-split btn-lg"
                                                style="width:100%"
                                            >
                                                <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                                <span class="text">Imprimir <br> Duplicatas</span>
                                            </button>
                                    </div>

                                </div>
                                
                            </div>
                                
                            <div class="card-header centered py-3" style="text-align:center" id="tipoImpressora">

                                <div class="form-group row justify-content-center">
                                                
                                    <div class="col-md-4">
                                    <?php 
                                    
                                        $doc = '';
            
                                        if($_SESSION['franquia'] == 'MAREROXA'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        }
                                        if($_SESSION['franquia'] == 'CPAD'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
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
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'KBCA'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'RODNEY'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'NOSSOLAR'){
                                            $doc = 'nfce/gerarNfceTemp?venda_id=';
                                        };
                                        if($_SESSION['franquia'] == 'LIDER'){
                                            $doc = 'BalcaoV2/pdf_cupom/';
                                        };
                                        if($_SESSION['franquia'] == 'XAVIER'){
                                            $doc = 'BalcaoV2/pdf_cupom/';
                                        };

                                        ?> 
                                    
                                        <button 
                                            type="button" 
                                            class="btn btn-success btn-icon-split btn-lg btn-imprimir-matricial" 
                                            id="btn-imprimir-matricial"
                                            style="width:100%"
                                            value="BalcaoV2/printVenda_matricial/"
                                        >
                                            <span class="icon text-white-50"><i class="fas fa-check-double"></i></span>
                                            <span class="text">Impressora<br>Matricial</span>
                                        </button>

                                        
                                    </div>

                                    <div class="col-md-4">
                                        <button 
                                            type="button" 
                                            class="btn btn-primary btn-icon-split btn-lg"
                                            style="width:100%"
                                            id="btn-imprimir-termica"
                                            value="<?= $doc ;?>"
                                        >
                                            <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                            <span class="text">Impressora<br>Termica</span>
                                        </button>
                                    </div>


                                    <div class="col-md-4">
                                    
                                            <button 
                                                type="button" 
                                                class="btn btn-dark btn-icon-split btn-lg btn-imprimir-tinta" 
                                                style="width: 100%;"
                                                value="<?php echo $doc?>"
                                            >
                                                <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                                <span class="text">Impressora Tinta</span>
                                            </button>


                                    </div>
                                
                                    
                                </div>
                                <div class="row">
                                            <button 
                                                type="button" 
                                                class="btn btn-warning btn-icon-split btn-lg btn-voltar-tipoImpressora" 
                                                style="width: 100%;">
                                                <span class="text">Voltar ao menu anterior</span>
                                            </button>
                                </div>
                                
                            </div>
                                
                                                            
                        </div>
                        
                    </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>
      
    


    <?php endif; ?>
    <?php if ($usuario_permissoes->acessa_filial == '0') : ?>

        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
            <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
        </div>


    <?php endif; ?>





  