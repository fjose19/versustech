
    <div class="tab_menu p-2">
        <div style="background-color: #136497; width: 100%; margin-top:5%" class="hide">
            <span  style="color: #fff; font-size: large; text-align: center">Menu de Opções do Sistema</span>
        </div>
        
            <form 
                class="p-3" 
                name="form_add" 
                action="<?php echo base_url('home'); ?>" 
                method="POST"
            >
                <div class="row">
                    <div class="col sm-12 col-md-12 col-lg-9">
                        <select class="custom-select" name="idFilial" id="idFilial" style="width:98%;">
                            <?php foreach ($filiais as $filial) :  ?>
                                <?php if (isset($_SESSION['idFilial'])) : ?>
                                    <option value="<?php echo $filial->filial_id; ?>" <?php echo ($filial->filial_id == $_SESSION['idFilial'] ? 'selected' : ''); ?>> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                <?php else : ?>
                                    <option value="<?php echo $filial->filial_id; ?>"> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                <?php endif;  ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-3" style="text-align:left">
                        <div class="row justify-content-center btn-acessos">
                            <button type="submit" class="btn btn-sm btn-success col-6">Entrar</button>
                            <a class="btn btn-sm btn-danger col-6" type="button" href="<?php echo base_url('login/logout') ?>">Sair</a>
                        </div>
                    </div>
                 </div>
            </form>
        
        
                <?php if (isset($_SESSION['idFilial'])) : ?>
                    <?php if ($_SESSION['idFilial'] > 0) : ?>
                    
                           
                    
                        <table style="width: 100%"> 
                            <tr>
                                <td class="celula_tab_menu">
                                    <a href="<?php echo base_url('/home/index_cadastros') ?>">
                                      <img 
                                         class="efeito_btn" 
                                         src="<?php echo base_url('public/img/botoes/Cadastro.fw.png'); ?>"> 
                                         <br>
                                         Cadastros
                                    </a>
                                </td>
                                <td class="celula_tab_menu">
                                    <a href="<?php echo base_url('/movimentos'); ?>">
                                      <img 
                                         class="efeito_btn" 
                                         src="<?php echo base_url('public/img/botoes/Movimento.fw.png'); ?>"> 
                                         <br>
                                         Movimentos
                                    </a>
                                </td>
                                <td class="celula_tab_menu">
                                    <a href="<?php echo base_url('/cpr'); ?>">
                                      <img 
                                         class="efeito_btn" 
                                         src="<?php echo base_url('public/img/botoes/financeiros.fw.png'); ?>">
                                         <br>
                                         Financeiro
                                    </a>
                                </td>
                                <td class="celula_tab_menu">
                                    <a href="<?php echo base_url('/fiscal')?>">
                                      <img 
                                         class="efeito_btn" 
                                         src="<?php echo base_url('public/img/botoes/fiscais.fw.png'); ?>">
                                         <br>
                                         Fiscal
                                    </a>
                                </td>
                                <td class="celula_tab_menu">
                                    <a href="<?php echo base_url('/home/index_auxiliares') ?>">
                                      <img 
                                         class="efeito_btn" 
                                         src="<?php echo base_url('public/img/botoes/auxiliar.fw.png'); ?>"> 
                                         <br>
                                         Auxiliares
                                    </a>
                                </td>
                            </tr>
                        </table>
                    <?php endif; ?>
                <?php endif; ?>
        
    </div>

    <div class="container-lg menu" style="margin-top:32%">
        <div id="m-cadastros">

        
            <!-- DataTales Example -->
            <div style="align-items: center; justify-content: center; align-content: center;">
                <div style="text-align: center; border-bottom: 2px solid #009999; margin-bottom: 2%">
                    <strong style=" font-size: x-large">CONTROLE CONTAS A RECEBER</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <a 
                       type="button" 
                       href="javascript(void)"  
                       data-toggle="modal" 
                       data-target="#modalLctoPgto" 
                       class="btn btn-sm btn-primary mb-3"><i class="fas fa-plus-circle"></i>&nbsp;&nbsp;Lancar Pagamento</a>&nbsp;

                    <a href="javascript(void)" 
                      type="button"
                      data-toggle="modal" 
                      data-target="#pagamentos-<?php echo $cliente->cliente_id; ?>" 
                      class="btn btn-sm btn-dark mb-3"><strong>Visualizar Contratos</strong>
                    </a>
                    
                    
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                   <input type="text" 
                          name="input_cliente_name" 
                          id="input_cliente_name" 
                          value="<?php echo $cliente->cliente_nome;?>" 
                          class="form-control-sm col-lg-12" 
                          readonly="true" 
                          style="text-align:center;background-color:#808080; color:#FFF; font-weight:bold"/>

                   <input type="hidden" name="input_cliente_id" id="input_cliente_id" value="<?php echo $cliente->cliente_id;?>" readonly="true">    
                </div>
            </div>


            <div class="row">

                    <div class="col-xl-2">

                        <div class="col-md-12">
                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center;">
                                <div class="card-header p-0" style="border-bottom: 4px solid blue; text-align: center">
                                    <strong style="text-align: center; font-size:large;">Total Aberto</strong><br>
                                    <input type="text" id="lbl-totalAbertos" name="lbltotalAbertos" style="font-size: large; color: blue; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="<?php echo $totais['vlr_aberto']?>" />
                                </div>

                           
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center;">
                                <div class="card-header p-0" style="border-bottom: 4px solid red; text-align: center">
                                    <strong style="text-align: center; font-size: large;">Total Vencido</strong><br>
                                    <input type="text" id="lbl-totalVencidos" name="lbltotalVencidos" style="font-size: large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="<?php echo $totais['vlr_vencidas'];?>" />
                                </div>

                           
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center;">
                            <div class="card-header p-0" style="border-bottom: 4px solid green; text-align: center">
                                    <strong style="text-align: center; font-size: large;">Total Quitado</strong><br>
                                    <input type="text" id="lbl-totalQuitados" style="font-size: large; color: green; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="<?php echo $totais['vlr_quitado'];?>" />
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">

                                <div class="card shadow">

                                    <div class="card-header p-0" style="text-align: center">
                                        <strong style="text-align: center; font-size:large;">Gráfico Contas Abertas</strong><br>
                                    </div>

                                    <canvas id="chart_resumo_receber" style="height:175px"></canvas>  
                                </div>

                    </div>
                   
                    <div class="col-xl-3">

                                <div class="card shadow">

                                    <div class="card-header p-0" style="text-align: center; height:202px">
                                        <strong style="text-align: center; font-size:large;">Indice de Inadimplência</strong><br><br>
                                        <span style="text-align:enter; font-size:80px;"><?php echo $totais['inadimplencia']?></span>                                        
                                    </div>
                                    
                                </div>

                    </div>

                    <div class="col-xl-4">

                                <div class="card shadow">

                                    <div class="card-header p-2" style="height:202px">
                                    <strong style="text-align: center; font-size:large;">Inadimplência</strong><br><br>
                                       <div class="container">
                                            <select class="custom-select" name="inadimplencia" id="Select-Inadimplencia">
                                                <option value="1">Vencendo hoje:</option>
                                                <option value="2">Vencendo Amanhã</option>
                                                <option value="3">Vencidas a uma Semana</option>
                                                <option value="4">Vencidas a um Mês</option>
                                                <option value="5">Vencidas a mais de um Mês</option>
                                            </select><br>
                                            <div style="text-align:left; margin-top:2%; font-size:large">
                                              <span>Qtde:</span><span  id="spanQtdeVencidas"><strong style="margin-left:3%"><?php echo $cta_vencidas['qtde']?></strong></span><br>
                                            </div>
                                            <div style="margin-top:2%; text-align:center; font-size:25px">
                                              <span id="spanVencidas"><strong><?php echo  $cta_vencidas['vlr_vencidas']?></strong></span><br>
                                            </div>
                                            <button 
                                                  type="button" 
                                                  id="btn-ver-ctaReceber"
                                                  style="width: 100%;" 
                                                  class="btn btn-success"
                                                  value="<?php echo $cliente->cliente_id?>">Ver</button><br>
                                        </div>
                                    
                                </div>

                    </div>
      
            </div>  


        </div>          
        
    </div>

    
        
        <!-- Lancar Pagamento da Fatura do Parceiro -->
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

                                <input type="hidden" name="cliente_id_pgto" id="cliente_id_pgto" value="<?php echo $cliente->cliente_id;?>">
                                <input type="hidden" name="cliente_nome_pgto" id="cliente_nome_pgto" value="<?php echo $cliente->cliente_nome;?>">
                                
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
                                                                       value="<?php echo $cliente->cliente_cpf_cnpj;?>" 
                                                                       disabled/>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <label><strong style="color: #FFF">Cliente</strong></label>
                                                                <input type='text' 
                                                                       class="form-control form-control-user" 
                                                                       style="text-align: center; text-transform: uppercase;" 
                                                                       id="cliente_nome" 
                                                                       name="cliente_nome"
                                                                       value="<?php echo $cliente->cliente_nome?>" 
                                                                       disabled/>
                                                            </div>
                                                        </div>
                                                        

                                                    </fieldset>
                                                </div>


                                        </div>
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
                                                                <select class="custom-select custom-select-sm" name="tipo_pgto" id="tipo_pgto-cliente">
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
                                                                <input type='text' class="form-control form-control-sm" name="complemento_pgto" id="complemento_pgto-cliente">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label><strong style="color: #FFF">Valor</strong></label>
                                                                <input type='text' class="form-control form-control-sm money2" name="vlr_pgto_receber" id="vlr_pgto_receber-cliente" style="text-align:right">
                                                            </div>
                                                            <div class="col-md-3">

                                                                <button type="button" id="btn-gravar-recibo-cliente" class="btn btn-form-control-user btn-dark mt-3">Adicionar Pgto</button>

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

                                                        <div class="col-md-6">
                                                            <label><strong style="color: #FFF">Data</strong></label>
                                                            <input type="date" class="form-control date form-control-user mt-0" name="dt_mov">
                                                        </div>

                                                       
                                                    </div>
                                                    <br>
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
                                                        <button type="submit" id="btn-gravar-ctaRecebida" class="btn btn-success btn-sm col-md-12">Gravar Pagamento</button>
                                                        </div>

                                                    </div>



                                                </fieldset>
                                            </div>


                                        </div>


                                    </div>

                                </div>

              

                      
                            </div>


                            <div id="dados_pgto"></div>
                            <div id="contratos_pgto"></div>

                        </form>

                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
        </div>
        
        
                <!-- modal  Pagamentos -->
                <div class="modal fade" id="pagamentos-<?php echo $cliente->cliente_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel"><?php echo 'Pagamentos - ' . $cliente->cliente_nome; ?></h5>
                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="row">

                                                <div class="col-md-4">
                                                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 100%; ">
                                                        <span>Contratos</span>
                                                        <table width="100%" cellspacing="0" id="tabela-fatura">
                                                            <thead style="background-color: #009999; color: #fffafa">
                                                                <tr>
                                                                    <th style="display:none"></th>
                                                                    <th style=" width: 5%; height: 20px !important">Contrato</th>
                                                                    <th style=" width: 10%; height: 20px !important">Faturado em:</th>
                                                                    <th class='text-sm-right, text-center' style="height: 20% !important;">Ações</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody id="dados-tabela-fatura">

                                                                <?php foreach ($contratos as $cont) : ?>
                                                                    <tr>
                                                                        <td style=" display:none"><?php echo $_SESSION['franquia'] ?></td>
                                                                        <td style=" width: 5%; height: 2%"><?php echo $cont->num_fat; ?></td>
                                                                        <td style=" width: 10%; height: 2%"><?php echo formata_data_banco_sem_hora($cont->dt_mov); ?></td>
                                                                        <td class='text-sm-right' style=" width: 20%">
                                                                            <a title="Dados do Faturamento" href="<?php echo base_url('fatura/pdf_venda/' . $cont->num_fat) ?>" target="_blank" class="btn btn-sm btn-dark"><i class="fas fa-search"></i></a>
                                                                            <button type="button" title="Parcelas do Contrato" class="btn btn-sm btn-primary btn-pgto-fatura" value="<?php echo $cont->num_fat; ?>" ><i class="fas fa-dollar-sign"></i></button>
                                                                            <button type="button" title="Imprimir Carnê de Pagamento" class="btn btn-sm btn-info btn-imprimir-carne"><i class="fas fa-print"></i></button>
                                                                        </td>
                                                                    </tr>

                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>


                                                </div>
                                                <div class="col-md-8">


                                                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 1%; width: 100%; ">
                                                        <span>Parcelas do Contrato</span>
                                                        <table width="100%" cellspacing="0" id="tbl_parcelas">
                                                            <thead style="background-color: #009999; color: #fffafa; text-align:center">
                                                                <tr>
                                                                    <th style=" display:none">num_fat</th>
                                                                    <th style=" display:none">Controle</th>
                                                                    <th style=" width: 5%;">Parcela</th>
                                                                    <th style=" width: 15%;">Vencimento</th>
                                                                    <th style=" width: 10%;">Vlr.<br>parcela</th>
                                                                    <th style=" width: 10%;">Vlr.<br>Recebido</th>
                                                                    <th style=" width: 10%;">Dias<br>Atrazo</th>
                                                                    <th style=" width: 10%;">Vlr.<br>Juros</th>
                                                                    <th style=" width: 10%;">Vlr.<br> Pagar</th>
                                                                    <th class='text-sm-right, text-center'>Ações</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody id="dados_tbl_parcelas">

                                                            </tbody>
                                                        </table>
                                                    </div>


                                                </div>


                                            </div>




                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-success btn-sm" id="btn-imprimir-extrato-parcelas" type="button">Imprimir</button>
                                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                        </div>
                                    </div>
                                </div>
                </div>



