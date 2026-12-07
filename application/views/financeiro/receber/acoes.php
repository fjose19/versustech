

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



<div class="container" style="margin-top:32%">

    <div id="m-cadastros">
        <!-- Main Content -->
        


            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <div style="text-align: center; border-bottom: 2px solid #009999; margin-bottom: 2%">
                    <strong style=" font-size: x-large">CONTROLE CONTAS A RECEBER</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('receber'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <a type="button" href="javascript(void)" data-toggle="modal" data-target="#rel-cliente" class="btn btn-sm btn-outline-dark mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Relatório</a>&nbsp;
                    <button
                       type="button" 
                       data-bs-toggle="modal" 
                       data-bs-target="#modalLctoPgto" 
                       class="btn btn-sm btn-primary mb-3"><i class="fas fa-plus-circle"></i>&nbsp;&nbsp;Lancar Pagamento</button>&nbsp;

                </div>
            </div>

            <!-- Editar Cadastro de Produtos-->
            <?php if (isset($clientes)) : ?>

                <div class="form-group row">


                    <div class="col-md-1">
                        <label><strong>Código</strong></label>
                        <input type="text" class="form-control form-control-user form-control-sm" name="cliente_id" id="cliente_id" style="font-weight: bold; height: auto;" value="<?php echo $clientes->cliente_id; ?>" readonly="true">
                    </div>

                    <div class="col-md-2">
                        <label><strong>CPF/CNPJ</strong></label>
                        <input type="text" class="form-control form-control-user form-control-sm" name="cliente_cpf_cnpj" id="cliente_cpf_cnpj" style="font-weight: bold; height: auto;" value="<?php echo $clientes->cliente_cpf_cnpj; ?>" readonly="true">
                    </div>
                    <div class="col-md-5">
                        <label><strong>Nome do Cliente</strong></label>
                        <input type="text" class="form-control form-control-user form-control-sm" name="cliente_nome" id="cliente_nome" style="font-weight: bold; height: auto;" value="<?php echo $clientes->cliente_nome; ?>" readonly="true">
                    </div>
                    <div class="col-md-3">
                        <label><strong>Apelido</strong></label>
                        <input type="text" class="form-control form-control-user form-control-sm mt-0" name="cliente_apelido" id="cliente_apelido" style="font-weight: bold; height: auto;" value="<?php echo $clientes->cliente_apelido; ?>" readonly="true">
                    </div>

                    <div class="col-md-1">
                        <label><strong>Filial</strong></label>
                        <input type="text" class="form-control form-control-user form-control-sm" name="filial_id" style="font-weight: bold; height: auto;" value="<?php echo $clientes->filial_id; ?>" readonly="true">
                    </div>


                </div>
                <div class="form-group row">

                    <div class="col-md-3">

                        <div class="row">

                            <div class="col-md-12">
                                <label><strong>Contato:</strong></label>
                                <input type="text" class="form-control form-control-user form-control-sm" name="cliente_fone" style="font-weight: bold; height: auto;" value="<?php echo $clientes->cliente_fone . ' / ' . $clientes->cliente_fone2; ?>" readonly="true">
                            </div>

                            <?php if (isset($ult_compra)) : ?>
                                <div class="col-md-12">
                                    <label><strong>Ultima Compra</strong></label>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="ult_compra" style="font-weight: bold; height: auto;" value="<?php echo formata_data_banco_sem_hora($ult_compra->dt_venda); ?>" readonly="true">
                                </div>
                            <?php else : ?>
                                <div class="col-md-12">
                                    <label><strong>Ultima Compra</strong></label>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="ult_compra" style="font-weight: bold; height: auto;" readonly="true">
                                </div>
                            <?php endif ?>

                            <?php if (isset($ult_pgto)) : ?>
                                <div class="col-md-12">
                                    <label><strong>Ultimo Pagamento</strong></label>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="ult_pgto" style="font-weight: bold; height: auto;" value="<?php echo formata_data_banco_sem_hora($ult_pgto->dt_pgto); ?>" readonly="true">
                                </div>
                            <?php else : ?>
                                <div class="col-md-12">
                                    <label><strong>Ultimo Pagamento</strong></label>
                                    <input type="text" class="form-control form-control-user form-control-sm" name="ult_pgto" style="font-weight: bold; height: auto;" readonly="true">
                                </div>
                            <?php endif; ?>

                            <div class="col-md-12">
                                <label><strong>Ultima Cobrança</strong></label>
                                <input type="text" class="form-control form-control-user form-control-sm" name="ult_cobranca" style="font-weight: bold; height: auto;" readonly="true">
                            </div>

                        </div>

                    </div>

                    <div class="col-md-9" id="comprasCliente">

                        <div class="row justify-content-center">


                            <button 
                              title="Voltar Menu Anterior"
                              class="btn btn-sm btn-warning btnVoltarDashCliente"
                            >
                            <i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Dashboard
                            </button>

                            <div class="col-md-12">
                                <div class="table-responsive" style="width: 100%; ">
                                    <span>Contratos</span>
                                    <table width="100%" cellspacing="0" id="tabela-fatura" class="dataTable">
                                        <thead style="background-color: #009999; color: #fffafa">
                                            <tr>
                                                <th style="display:none"></th>
                                                <th style=" width: 5%; height: 20px !important">Contrato</th>
                                                <th style=" width: 10%; height: 20px !important">Faturado em:</th>
                                                <th style=" width: 10%; height: 20px !important">Original:</th>
                                                <th style=" width: 10%; height: 20px !important">Pago:</th>
                                                <th style=" width: 10%; height: 20px !important">Aberto:</th>
                                                <th style=" width: 10%; height: 20px !important">Vencido:</th>
                                                <th class='text-sm-right, text-center' style="height: 20% !important;">Ações</th>
                                            </tr>
                                        </thead>

                                        <tbody id="dados-tabela-fatura">

 
                                            <?php foreach ($contratos as $cont) : ?>
                                                <tr>
                                                    <td style=" display:none"><?php echo $_SESSION['franquia'] ?></td>
                                                        <?php if(round( $cont['aberto'],2) > 0) : ?>
                                                    
                                                    
                                                            <?php if($cont['vencido'] > 0) : ?>
                                                                <td style=" width: 5%; color:red; height: 2%"><?php echo $cont['num_fat']; ?></td>
                                                                <td style=" width: 10%; color:red; height: 2%"><?php echo formata_data_banco_sem_hora($cont['dt_mov']); ?></td>
                                                                <td style=" width: 10%; color:red; height: 2%; text-align:right"><?php echo number_format($cont['valor'],2); ?></td>
                                                                <td style=" width: 10%; color:red; height: 2%; text-align:right"><?php echo number_format($cont['pago'],2); ?></td>
                                                                <td style=" width: 10%; color:red; height: 2%; text-align:right"><?php echo number_format($cont['aberto'],2); ?></td>
                                                                <td style=" width: 10%; color:red; height: 2%; text-align:right"><?php echo number_format($cont['vencido'],2); ?></td>
                                                            <?php else: ?>
                                                                <td style=" width: 5%; height: 2%"><?php echo $cont['num_fat']; ?></td>
                                                                <td style=" width: 10%; height: 2%"><?php echo formata_data_banco_sem_hora($cont['dt_mov']); ?></td>
                                                                <td style=" width: 10%; height: 2%; text-align:right"><?php echo number_format($cont['valor'],2); ?></td>
                                                                <td style=" width: 10%; height: 2%; text-align:right"><?php echo number_format($cont['pago'],2); ?></td>
                                                                <td style=" width: 10%; height: 2%; text-align:right"><?php echo number_format($cont['aberto'],2); ?></td>
                                                                <td style=" width: 10%; height: 2%; text-align:right"><?php echo number_format($cont['vencido'],2); ?></td>
                                                            <?php endif; ?>

                                                        <?php else: ?>
                                                        <td style=" width: 5%; height: 2%; color:green"><?php echo $cont['num_fat']; ?></td>
                                                        <td style=" width: 10%; height: 2%; color:green"><?php echo formata_data_banco_sem_hora($cont['dt_mov']); ?></td>
                                                        <td style=" width: 10%; height: 2%; color:green; text-align:right"><?php echo number_format($cont['valor'],2); ?></td>
                                                        <td style=" width: 10%; height: 2%; color:green; text-align:right"><?php echo number_format($cont['pago'],2); ?></td>
                                                        <td style=" width: 10%; height: 2%; color:green; text-align:right"><?php echo number_format($cont['aberto'],2); ?></td>    
                                                        <td style=" width: 10%; height: 2%; color:green; text-align:right"><?php echo number_format($cont['vencido'],2); ?></td>    
                                                        <?php endif;?>    
                                                    <td class='text-sm-right' style=" width: 85%">
                                                        <a title="Dados do Faturamento" href="<?php echo base_url('fatura/pdf_venda/' . $cont['num_fat']) ?>" target="_blank" class="btn btn-sm btn-dark"><i class="fas fa-search"></i></a>
                                                        <button type="button" title="Parcelas do Contrato" class="btn btn-sm btn-primary btn-pgto-fatura" value="<?php echo $cont['num_fat']; ?>"><i class="fas fa-dollar-sign"></i></button>
                                                        <button type="button" title="Imprimir Carnê de Pagamento" class="btn btn-sm btn-info btn-imprimir-carne"><i class="fas fa-print"></i></button>
                                                    </td>
                                                </tr>

                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9" id="ctaCliente">

                        <div class="row justify-content-center">

                            <button 
                              title="Voltar Menu Anterior"
                              class="btn btn-sm btn-warning mb-1 btnVoltarDashCliente"
                            >
                            <i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Dashboard
                            </button>

                            <div class="col-md-12">

                                <div class="table-responsive" style="width: 100%; ">

  
                                    <table id="tbl_parcelasReceberDashboarda" class="display" width="100%" cellspacing="0">
                                        <thead style="background-color: #009999; color: #fffafa;">
                                            <tr>
                                                <th style="width: 5%; text-align:center">Fatura</th>
                                                <th style="width: 2%; text-align:center">#</th>
                                                <th style="width: 10%; text-align:center">Vencimento</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>parcela</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Recebido</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Aberto</th>
                                                <th style="width: 5%; text-align:center">Dias<br>Atrazo</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Juros</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br> Pagar</th>
                                                <th style="width: 30%; text-align:center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="d_tbl_parcelasReceberDashboarda"></tbody>
                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-9" id="DashCliente">

                            <div class="row" >

                                <div class="col-xl-7">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center; height:140px">
                                                <div class="card-header p-0" style="border-bottom: 4px solid blue; text-align: center">
                                                    <strong style="text-align: center; font-size:large;">Total Aberto</strong><br>
                                                    <button
                                                      id="btnCtaAbertas"
                                                      value="1"
                                                    >
                                                    <i class="fas fa-search"></i>
                                                    </button>
                                                    <br>
                                                    <input type="text" id="lbl-totalAbertos" name="lbltotalAbertos" style="font-size: large; color: blue; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="<?php echo $totais['vlr_aberto']?>" />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center;">
                                                <div class="card-header p-0" style="border-bottom: 4px solid red; text-align: center">
                                                    <strong style="text-align: center; font-size: large;">Total Vencido</strong><br>
                                                    <button
                                                     id="btnCtaVencidas"
                                                      value="2"
                                                    >
                                                    <i class="fas fa-search"></i>
                                                    </button>
                                                    <br>

                                                    
                                                    <input 
                                                        type="text" 
                                                        id="lbl-totalVencidos" 
                                                        name="lbltotalVencidos" 
                                                        style="font-size: large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" 
                                                        readonly="true" 
                                                        value="<?php echo $totais['vlr_vencidas'];?>" 
                                                    />
                                                
                                                    
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card shadow mb-2" style="align-items: center; justify-content: center; align-content: center;">
                                                <div class="card-header p-0" style="border-bottom: 4px solid green; text-align: center">
                                                    <strong style="text-align: center; font-size: large;">Total Quitado</strong><br>
                                                    <button
                                                      id="btnCtaQuitadas"
                                                      value="3"
                                                    >
                                                    <i class="fas fa-search"></i>
                                                    </button>
                                                    <br>
                                                    <input type="text" id="lbl-totalQuitados" style="font-size: large; color: green; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="<?php echo $totais['vlr_quitado'];?>" />
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                </div>

                       
                                <div class="col-xl-3">

                                            <div class="card shadow">

                                                <div class="card-header p-0" style="text-align: center; height:230px">
                                                    <strong style="text-align: center; font-size:large;">Indice de Inadimplência</strong><br>
                                                    <span style="text-align:enter; font-size:50px;"><?php echo $totais['inadimplencia']?></span>                                        
                                                    
                                                    <canvas id="chart_resumo_receber" style="height:100px"></canvas> 
                                                </div>
                                                
                                            </div>

                                </div>

                                <div class="col-xl-2">

                                            <div class="card shadow">

                                                <div class="card-header p-2" style="height:230px; text-align:center">
                                                    <strong style="text-align: center; font-size:large;">Outras Ações</strong><br><br>
                                                   
                                                      
                                                        <div class="mb-1">
                                                            <button 
                                                               id="btnViewComprasCliente" 
                                                               style="text-align: center;" 
                                                               class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-layer-group"></i><br>
                                                            <strong>Compras</strong>
                                                            </button>
                                                        </div>

                                                        <div class=" mb-1">
                                                            <a href="<?php echo base_url('cobranca/?cliente=' . $clientes->cliente_id) ?>" style="text-align: center;" class="btn btn-formcontrole btn-formcontrol-user"><i class="fas fa-2x fa-clipboard"></i><br><strong>Cobrança</strong></a>
                                                        </div>



                                                
                                                </div>

                                </div>

                            </div>  

                    </div>

                 
                </div>


            <?php endif; ?>


        
    </div>


    <!-- modal Baixar Parcelas   -->
    <div class="modal fade centered" id="modal_baixar_parcela" style="background-color: darkgray" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <p align="center"><span style="color:#fffafa; font-size: large;">Baixar Parcela</span></p>

                <form method="POST" name="frm-baixar" id="frm-baixar">

                    <input type="hidden" name="controle-baixa" id="controle-baixa" />

                    <div class="form-group row">

                        <div class="col-md-8">
                            <fieldset class="mt-2 ml-2" style="border-top: 1px solid #fffafa; border-right: 1px solid #fffafa ;">
                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Fatura </strong></i></legend>


                                <div class="row">

                                    <div class="col-md-2">
                                        <span for="baixa_fat_numero" style="color: #fffafa; font-weight: bold;">Fatura nº</span>
                                        <input type="text" class="col-md-12" id="baixa_fat_numero" name="baixa_fat_numero" style="text-align: center; font-weight: bold;  background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-2">
                                        <span for="baixa_parcela" style="color: #fffafa; font-weight: bold;">Parcela</span>
                                        <input type="text" class="col-md-12" id="baixa_parcela" name="baixa_parcela" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-4">
                                        <span for="baixa_vcto" style="color: #fffafa; font-weight: bold;">Vencimento</span>
                                        <input type="text" class="col-md-12" id="baixa_vcto" name="baixa_vcto" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-4">
                                        <span for="baixa_vlr_parcela" style="color: #fffafa; font-weight: bold;">Vlr Original</span>
                                        <input type="currency" class="col-md-12" id="baixa_vlr_parcela" name="baixa_vlr_parcela" style="text-align: right; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-4">
                                        <span for="baixa_total_receb" style="color: #fffafa; font-weight: bold;">Total Receb.</span>
                                        <input type="text" class="col-md-12" id="baixa_total_receb" name="baixa_total_receb" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-4">
                                        <span for="baixa_total_aberto" style="color: #fffafa; font-weight: bold;">Total Aberto.</span>
                                        <input type="text" class="col-md-12" id="baixa_total_aberto" name="baixa_total_aberto" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-2">
                                        <span for="baixa_atrazo" style="color: #fffafa; font-weight: bold;">Atraso</span>
                                        <input type="text" class="col-md-12" id="baixa_atrazo" name="baixa_atrazo" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-2">
                                        <span for="baixa_juros" style="color: #fffafa; font-weight: bold;">Juros</span>
                                        <input type="text" class="col-md-12" id="baixa_juros" name="baixa_juros" style="text-align: center; font-weight: bold; background: transparent;" readonly="true" />
                                    </div>

                                </div>
                                <div class="row">



                                    <div class="col-md-12">
                                        <span for="baixa_total_pagar" style="color: #fffafa; font-weight: bold;">Vlr Pagar</span>
                                        <input type="text" class="col-md-12" id="baixa_vlr_pagar" name="baixa_vlr_pagar" style="text-align: center; font-weight: bold; background: #000080; color:white; font-size:xx-large" readonly="true" />
                                    </div>


                                </div>
                                <?php if /*Josafa */ ($this->session->userdata('user_id') == 16 || /*Ivete */ $this->session->userdata('user_id') == 51 || /* Regiane */ $this->session->userdata('user_id') == 13 ) : ?>
                                    <div class="row">



                                        <div class="col-md-6">
                                            <br>
                                            <input type="radio" name="opcao" id="opcao1" VALUE="1" style="height: 2em; width: 10%;">
                                            <label for="opcao1" style="color: #fffafa; font-weight: bold; font-size: large;">Quitar Parcela</label>
                                        </div>
                                        <div class="col-md-6">
                                            <br>
                                            <input type="radio" name="opcao" id="opcao2" VALUE="2" style="height: 2em; width: 10%;">
                                            <label for="opcao2" style="color: #fffafa; font-weight: bold; font-size: large;">Haver Parcela</label>
                                        </div>


                                    </div>

                                <?php endif; ?>


                            </fieldset>

                        </div>

                        <div class="col-md-4">
                            <fieldset class="mt-2 border p-2 mr-2">
                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Baixa </strong></i></legend>

                                <div class="row">

                                    <div class="col-md-12">
                                        <span for="baixa_data_baixa" style="color: #fffafa; font-weight: bold;">Dt. Baixa</span>
                                        <input type="date" class="col-md-12" id="baixa_data_baixa" name="dt_pgto" style="text-align: center; font-weight: bold;" value="<?php echo date('Y-m-d') ?>" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span for="baixa_juros_cobrar" style="color: #fffafa; font-weight: bold;">Juros Rec.</span>
                                        <input type="text" class="col-md-12 money4" id="baixa_juros_cobrar" name="vlr_juros_rec" style="text-align: center; font-weight: bold;" />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <span for="baixa_total_quit" style="color: #fffafa; font-weight: bold;">Vlr Baixa</span>
                                        <input type="text" class="col-md-12 money4" id="baixa_total_quit" name="baixa_total_quit" style="text-align: center; font-weight: bold;" />
                                    </div>
                                </div>

                            </fieldset>

                        </div>

                    </div>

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
                                        <input type='text' class="form-control form-control-sm form-control-user" name="complemento_pgto" id="complemento_pgto">
                                    </div>
                                    <div class="col-md-2">
                                        <label><strong style="color: #FFF">Valor</strong></label>
                                        <input type='text' class="form-control form-control-sm form-control-user money2" name="vlr_pgto" id="vlr_pgto" style="text-align:right">
                                    </div>
                                    <div class="col-md-3">

                                        <button type="button" id="add_pgto_ctaReceber" class="btn btn-form-control-user btn-dark mt-3">Adicionar Pgto</button>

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


                    <br>
                    <div class="row">

                        <div class="col-md-12">
                            <button type="button" class="btn btn-success btn-large col-md-12" name="enviar_frm_baixa_parcela" id="enviar_frm_baixa_parcela" value="parcial">Baixar Parcela</button>

                        </div>

                    </div>


                    <div id="dados_pgto"></div>

                </form>




                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('pagar'); ?>">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- modal Desliquida Parcelas   -->
    <div class="modal fade centered" id="modal_desliquida_parcela" style="background-color: darkgray" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <p align="center"><span style="color:#fffafa; font-size: large;">Dados Pagamentos da Parcela</span></p><br>

                <div class="row">
                    <div class="col-md-12">

                        <fieldset class="ml-1 border p-2" style="width:98%">
                            <legend>Dados da Parcela</legend>

                            <div class="row">
                                <div class="col-md-2">
                                    <span>Contrato</span>
                                    <input type="text" id="desliq-contrato" name="desliq-contrato" class="form-control form-control-sm" style="color:blue; font-weight: bold; text-align:center">
                                </div>
                                <div class="col-md-1">
                                    <span>Parcela</span>
                                    <input type="text" id="desliq-parcela" name="desliq-parcela" class="form-control form-control-sm" style="color:blue; font-weight: bold; text-align:center">
                                </div>
                                <div class="col-md-3">
                                    <span>Vencimento</span>
                                    <input type="text" id="desliq-dt_vcto" name="desliq-dt_vcto" class="form-control form-control-sm" style="color:blue; font-weight: bold; text-align:center">
                                </div>
                                <div class="col-md-2">
                                    <span>Vlr. Parcela</span>
                                    <input type="text" id="desliq-vlr_parcela" name="desliq-vlr_parcela" class="form-control form-control-sm" style="color:blue; font-weight: bold; text-align:center">
                                </div>
                                <div class="col-md-2">
                                    <span>Total Receb.</span>
                                    <input type="text" id="desliq-total_recebido" name="desliq-total_recebido" class="form-control form-control-sm" style="color:blue; font-weight: bold; text-align:center">
                                </div>


                            </div>

                            <input type="hidden" name="desliq_cliente_id" id="desliq_cliente_id" />

                        </fieldset>

                        <br>

                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 1%; width: 95%; ">
                            <span>Parcelas do Contrato</span>
                            <table width="100%" cellspacing="0" id="tbl_parcelas_desliq">
                                <thead style="background-color: #009999; color: #fffafa; text-align:center">
                                    <tr>
                                        <th style=" display:none">num_fat</th>
                                        <th style=" display:none">Controle</th>
                                        <th style=" width: 20%;">Dt.Pgto</th>
                                        <th style=" width: 10%;">Dias<br>Atrazo</th>
                                        <th style=" width: 10%;">Juros<br>Receb.</th>
                                        <th style=" width: 10%;">Vlr.<br> Receb.</th>
                                        <th style=" width: 10%;">Op.<br> Receb.</th>
                                        <th class='text-sm-right, text-center'>Ações</th>
                                    </tr>
                                </thead>

                                <tbody id="dados_tbl_parcelas_desliq">

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-success" id="imprimir_extrato_baixas_parcelas">Imprimir</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('pagar'); ?>">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- modal alterar Parcelas   -->
    <div class="modal fade centered" id="modal_alterar_parcela" style="background-color: darkgray" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-open modal-dialog-centered">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <p align="center"><span style="color:#fffafa; font-size: large;">Alterar Dados da Parcela</span></p>

                <form method="POST" name="frm-alterar-parcela" id="frm-alterar-parcela">

                    <input type="hidden" name="controle-parcela-alterar" id="controle-parcela-alterar" />

                    <div class="form-group row">

                        <div class="col-md-12">
                            <fieldset class="mt-2 ml-2" style="border-top: 1px solid #fffafa; border-right: 1px solid #fffafa ;">
                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Parcela </strong></i></legend>

                                <div class="row">

                                    <div class="col-md-2">
                                        <span for="altera_fat_numero" style="color: #fffafa; font-weight: bold;">Fatura nº</span>
                                        <input type="text" class="col-md-12" id="altera_fat_numero" name="altera_fat_numero" style="text-align: center; font-weight: bold;  background: transparent;" readonly="true" />
                                    </div>

                                    <div class="col-md-2">
                                        <span for="altera_parcela" style="color: #fffafa; font-weight: bold;">Parcela</span>
                                        <input type="text" class="col-md-12" id="altera_parcela" name="altera_parcela" style="text-align: center; font-weight: bold; background: transparent;" />
                                    </div>

                                    <div class="col-md-4">
                                        <span for="altera_vcto" style="color: #fffafa; font-weight: bold;">Vencimento</span>
                                        <input type="text" class="col-md-12" id="altera_vcto" name="altera_vcto" style="text-align: center; font-weight: bold; background: transparent;" />
                                    </div>

                                    <div class="col-md-4">
                                        <span for="altera_vlr_parcela" style="color: #fffafa; font-weight: bold;">Vlr Original</span>
                                        <input type="currency" class="col-md-12 money2" id="altera_vlr_parcela" name="altera_vlr_parcela" style="text-align: right; font-weight: bold; background: transparent; width: 88%;" />
                                    </div>

                                </div>


                            </fieldset>

                        </div>

                    </div>


                    <br>
                    <div class="row">

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success btn-large col-md-12" name="enviar_frm_altera_parcela" id="enviar_frm_altera_parcela" value="parcial">Atualizar Parcela</button>

                        </div>

                    </div>

                </form>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('pagar'); ?>">Fechar</button>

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

                                <input type="hidden" name="cliente_id_pgto" id="cliente_id_pgto" value="<?php echo $clientes->cliente_id;?>">
                                <input type="hidden" name="cliente_nome_pgto" id="cliente_nome_pgto" value="<?php echo $clientes->cliente_nome;?>">
                                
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
                                                                       value="<?php echo $clientes->cliente_cpf_cnpj;?>" 
                                                                       disabled/>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <label><strong style="color: #FFF">Cliente</strong></label>
                                                                <input type='text' 
                                                                       class="form-control form-control-user" 
                                                                       style="text-align: center; text-transform: uppercase;" 
                                                                       id="cliente_nome" 
                                                                       name="cliente_nome"
                                                                       value="<?php echo $clientes->cliente_nome?>" 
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

                                                    <div class="col-md-12">
                                                        <button type="submit" id="btn-gravar-ctaRecebida" class="btn btn-success btn-sm col-md-12">Gravar Pagamento</button>

                                                    </div>

                                        </div>


                                    </div>

                                </div>

              

                      
                            </div>


                            <div id="dados_pgto1"></div>
                            <div id="contratos_pgto"></div>

                        </form>

                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
    </div>

    <!-- Modal Parcelas do Contrato -->
    <div class="modal fade centered" id="modalParcelasContrato" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form class="user" method="POST" action="<?php echo base_url('receber/lctopgto'); ?>" name="frmlctopgto" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                            <div class="modal-header">
                                <div>  
                                    <h2><strong>Parcelamento do Contrato </strong></h2>
                                </div>

                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>

                            <div class="modal-body">

                            <div class="table-responsive" style="width: 100%; ">

  
                                    <table id="tbl_parcelas" class="display" width="100%" cellspacing="0">
                                        <thead style="background-color: #009999; color: #fffafa;">
                                            <tr>
                                                <th style="width: 5%; text-align:center">Fatura</th>
                                                <th style="width: 2%; text-align:center">#</th>
                                                <th style="width: 10%; text-align:center">Vencimento</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>parcela</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Recebido</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Aberto</th>
                                                <th style="width: 5%; text-align:center">Dias<br>Atrazo</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br>Juros</th>
                                                <th style="width: 10%; text-align:center">Vlr.<br> Pagar</th>
                                                <th style="width: 30%; text-align:center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="d_tbl_parcelas"></tbody>
                                    </table>

                                    </div>


                      
                            </div>


                        </form>

                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                        </div>
                    </div>
                </div>
    </div>
        

</div>