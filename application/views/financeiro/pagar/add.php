

<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">


            <!-- DataTales Example -->
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%" >
                <div class="card-header py-3 col-lg-12" style="border-bottom: 2px solid #009999; text-align: center">
                    
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A PAGAR</strong><br>
                    <strong style="text-align: center; font-size: 15px">Lançamento de Contas a Pagar</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

                <?php if($usuario_permissoes->acessa_filial === '1') :?>
                
                   <div class="card-body">


                    <form 
                        class="user" 
                        method="POST"
                        action="<?php echo base_url('pagar/grava_boleto')?>" 
                        name="frm-grava-boletos" 
                        style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%"
                    >

                         <div class="row">
                            <div class="col-lg-6">

                                <div class="row">

                                      <div class="col-lg-12">

                                        <fieldset class="border p-2 col-12">
                                        <legend class="font-small"  ><i class="fas fa-user-tie">&nbsp;<strong> Dados da NFe</strong></i></legend>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label  ><strong>Chave</strong></label>
                                                    <input 
                                                        type="text" 
                                                        class="form-control form-control-sm enter" 
                                                        name="chave" 
                                                        value="<?php echo set_value('chave'); ?>"
                                                    />
                                                </div>

                                            </div>
                                            <div class="row">

                                                <div class="col-md-6">
                                                    <label  ><strong>Numero</strong></label>
                                                    <input 
                                                        type="text" 
                                                        class="form-control form-control-sm enter" 
                                                        name="num_nfe"  
                                                        value="<?php echo set_value('num_nfe'); ?>"
                                                    />
                                                </div>
                                                <div class="col-md-6">
                                                    <label  ><strong>Dt_Emissao</strong></label>
                                                    <input 
                                                        type="date" 
                                                        class="form-control date form-control-sm enter" 
                                                        name="dt_emissao_nfe"  
                                                        value="<?php echo set_value('dt_emissao_nfe'); ?>"
                                                    />
                                                </div>


                                            </div>
                                            


                                        </fieldset>

                                      </div>


                                 </div>


                            </div>
                            <div class="col-lg-6">
                                <fieldset class="border p-2 col-12">
                                    <legend class="font-small"  ><i class="fas fa-user-tie">&nbsp;<strong> Dados do Boleto</strong></i></legend>
                            
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label><strong>Fonte Pagadora</strong></label>
                                            <select class="custom-select custom-select-sm enter" name="fonte_pagadora_id" style="width:450px">
                                                <?php foreach ($fonte_pagadora as $pagador) :?>
                                                <option value="<?php echo $pagador->controle;?>"><?php echo $pagador->cpf_cnpj .' - '.$pagador->nome_fonte ;?></option>
                                                <?php endforeach;?>
                                            </select>                                               
                                        </div>

                                    </div>
                                    <div class="form-group row">

                                        <div class="col-md-12">
                                            <label><strong>Fornecedor</strong></label>
                                            <select class="custom-select custom-select-sm enter" name="fornecedor_controle" style="width:450px">
                                          
                                                   <?php 
                                    
                                                        usort($fornecedores, function($a, $b) {
                                                            return strcmp($a->fornecedor_razao, $b->fornecedor_razao);
                                                        });
            
                                                    ?>                   
                                          
                                                <?php foreach ($fornecedores as $fornecedor) :?>
                                                <option value="<?php echo $fornecedor->controle;?>"><?php echo $fornecedor->fornecedor_cnpj;?>&nbsp; - &nbsp;<?php echo $fornecedor->fornecedor_razao ;?></option>
                                                <?php endforeach;?>
                                            </select>                                               

                                        </div>

                                    </div>
                                


                                </fieldset>

                            </div>


                         </div>


                         <div class="row">

                            <div class="col-lg-6">
                            
                                <fieldset class="mt-4 border p-2 col-12">
                                <legend class="font-small"  ><i class="fas fa-user-tie">&nbsp;<strong> Dados Lançamento de Contas a Pagar</strong></i></legend>

                                
                                    <div class="form-group row">

                                        <div class="col-lg-12">
                                            <label><strong>EAN - Cod. Barras</strong></label>
                                            <input 
                                              type="text" 
                                              class="form-control form-control-sm enter" 
                                              id="ean"  
                                              name="ean"  
                                              value="<?php echo set_value('ean'); ?>"
                                            />
                                        </div>

                                    </div>  
                                    
                                    <div class="form-group row">

                                        <div class="col-lg-3">
                                            <label><strong>Valor</strong></label>
                                            <input 
                                                type="text" 
                                                class="form-control form-control-sm money2 enter" 
                                                style="text-align: right" 
                                                name="valor"  
                                                id="valor"  
                                                value="<?php echo set_value('valor'); ?>"
                                            />
                                        </div>
                                        
                                        <div class="col-lg-6">
                                            <label><strong>Numero Doc.</strong></label>
                                            <input 
                                                type="text" 
                                                class="form-control  form-control-sm enter" 
                                                name="numero_conta"  
                                                id="numero_conta"  
                                                value="<?php echo set_value('numero_conta'); ?>"
                                            />
                                        </div>
                                        
                                        <div class="col-lg-3">
                                            <label><strong>Tipo Doc.</strong></label>
                                            <select class="custom-select custom-select-sm" name="tipo_conta" id="tipo_conta">
                                                <option value="Boleto">Boleto</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Deposito">Deposito</option>
                                                <option value="Transf.">Transf.</option>
                                                <option value="Transf.">Pix</option>
                                            </select>                                               

                                        </div>
                                    </div>
                                      <div class="row">
                                        <div class="col-lg-6">
                                            <label><strong>Vencimento</strong></label>
                                            <input 
                                            type="date" 
                                            class="form-control date form-control-sm enter" 
                                            name="dt_vcto"  
                                            id="dt_vcto"  
                                            value="<?php echo set_value('dt_vcto'); ?>"
                                            />
                                        </div>
                                        <div class="col-lg-6">
                                            <label><strong>Centro de Custo</strong></label>
                                            <select class="custom-select custom-select-sm enter" name="custo_controle" style="width:200px">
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
                                    <div class="row">
                                        <div class="col-lg-12 justify-content-center">
                                            <button 
                                               type="button"
                                               class="btn btn-sm btn-primary mt-3 col-lg-12"
                                               id="btn-lancar-boleto"
                                            >
                                            Lançar Boleto
                                            </button>
                                        </div>

                                    </div> 

                                    
                                    
                                </fieldset>



                            </div>
                            <div class="col-lg-6">

                                <div class="row">
                                <div class="col-lg-12">
                                    <div class="card-header py-3 col-lg-12" style="border-bottom: 2px solid #009999; text-align: center">
                                        
                                        <strong style="text-align: center; font-size: x-large">Boletos a Lançar</strong><br>
                                        <strong style="text-align: center; font-size: 15px">Boletos Relacionados ao Lançamentos</strong><br>
                                        <button type="submit" id="btn-gravar-boletos" class="btn btn-success btn-sm">Gravar Boletos</button>
                        
                                        <div class="table-responsive table-striped mt-2">
                                                <table width="100%" cellspacing="0" id="tblBoletos">
                                                    <thead style="background-color: #808080; color: #fffafa; font-size: 14px;">
                                                        <tr>
                                                            <th style="display: none;">Chave Pgto</th>
                                                            <th style="display: none;">ean</th>
                                                            <th>Tipo</th>
                                                            <th>Numero</th>
                                                            <th>Vencimento</th>
                                                            <th style="text-align:right">Valor</th>
                                                            <th style="text-align:right">Ações</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="d-tblBoletos" name="d-tblBoletos">

                                                    </tbody>
                                                </table>
                                        </div>

                                    </div>
                    
                                </div>
                            </div>
                        


                            </div>


                         </div>

                        
                        <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>"> 
                        <input type="hidden" id="user_lcto" name="user_lcto" value="<?php echo $usuario_logado->id; ?>"> 
                        <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 

                        <div id="boletos"></div> 
                        

                    </form>



                    <!-- modal sangrias   -->
                    <div class="modal fade centered" id="" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

 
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

                
                </div>

        </div>     

