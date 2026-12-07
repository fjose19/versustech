<div class="row justify-content-center">
        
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
                            <select class="form-select form-select-sm-sm" name="idFilial" id="idFilial" style="width:98%;">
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

</div>

<div class="row justify-content-center">
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 
                        <!-- DataTales Example -->

            <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                                <strong style=" font-size: x-large">CONTROLE DE CAIXA</strong><br>
                                <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    </div>
                </div>   
            </div>
            <div class="row">    
                <div class="col-12">
                    <div class="row">
                        <!-- Parametros-->
                        <div class="col-lg-5">
                            <div class="row">
                                <!-- Parametros de Datas-->
                                <div class="col-lg-3">
                                    <div class="col-12">
                                        <strong>Dt. Inicial:</strong>
                                        <input 
                                            type="date" 
                                            class="form-control  form-control-user form-control-sm mb-2" 
                                            style="text-align: center; font-weight: bold; width:100%" 
                                            name="dt_inicial" 
                                            id="dt_inicial" 
                                            autocomplete="off"
                                        >
                                    </div>
                                    <div class="col-12">
                                        <strong>Dt. Final:</strong>
                                        <input 
                                            type="date" 
                                            class="form-control  form-control-user form-control-sm mb-1" 
                                            style="text-align: center; font-weight: bold; width:100%" 
                                            name="dt_final" 
                                            id="dt_final" 
                                            autocomplete="off"
                                      >
                                    </div>
                                </div>
                                <!-- Botoes de Controle do Caixa-->
                                <div class="col-lg-8">
        
                                    <!-- botoes do Caixa-->
                                    <div class="row justify-content-center">
                                            <button 
                                            type="button" 
                                            class="btn btn-success col-2 mt-1 menu-ccx" 
                                            id="btn-buscar"
                                            >
                                            <i class="fas fa-search"></i>
                                            <br>
                                            <span style="margin-left:-15%">Buscar</span>
                                            </button>

                                            <button
                                            type="button" 
                                            title='Recibo Avulso' 
                                            id="btn-reciboAvulso" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalRecibo" 
                                            class="btn btn-primary col-2 mt-1 menu-ccx" 
                                            style=" text-align: center; margin-left:1%"
                                            >
                                            <i class="fas fa-folder-minus"></i><br>
                                            <span style="margin-left:-5%">Lançar</span>
                                            </button>

                                            <button
                                            type="button" 
                                            title='Laçar Sangria de Movimento' 
                                            id="btn-modalSangria" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalLctoSangria" 
                                            class="btn btn-info col-2 mt-1 menu-ccx" 
                                            style=" text-align: center; margin-left:1%"
                                            >
                                            <i class="fas fa-folder-minus"></i><br>
                                            <span style="margin-left:-15%">Sangrias</span>
                                            </button>
                                        
                                            <button 
                                            type="button" 
                                            title='Relatório Caixa' 
                                            id="btn-rel-ccx" 
                                            class="btn btn-dark col-2 mt-1 ml-1 menu-ccx" 
                                            style="text-align: center; margin-left:1%"
                                            >
                                            <i class="fas fa-print"></i><br>
                                            <span style="margin-left:-18%">Relatório</span>
                                            </button>
                                        
                                            <a 
                                            title='Buscar Vendas Balcao' 
                                            href="<?php echo BASE_URL('BalcaoV2/confirmapdv')?>" 
                                            class="btn btn-danger col-2 mt-1 menu-ccx" 
                                            style=" text-align: center; margin-left:1%"
                                            >
                                            <i class="fas fa-shopping-bag"></i><br>
                                            <span style="margin-left:-10%">Balcão</span>
                                            </a>
                                    </div>

                                </div>
                            </div>
                        
                        </div>

                        <!-- Painel de contas recebidas e canceladas -->
                        <div class="col-lg-7">
                            <div class="row">
                                <!-- bloco Total Caixa -->
                                <div class="col-lg-3 card-header shadow p-2">
                                    <table style="width:100%">
                                        <tr>
                                            <td style="text-align:center; font-size:25px; font-weight: bold;">
                                                <span>CAIXA</span><br>
                                                <input type="text" id="ccxGeral" name="ccxGeral" class="form-control" style="color:blue; text-align:center; font-size:25px; font-weight: bold;" readonly />    
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">
                                            <span style="font-size:10px; color:Red!important;">(Sangrias dos Caixa + Contas Recebidas)</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <!-- Bloco Despesas--> 
                                <div class="col-lg-3 card-header shadow p-2">
                                    <table style="width:100%">
                                        <tr>
                                            <td style="text-align:center; font-size:25px; font-weight: bold; color:red">
                                                <span>DESPESAS</span><br>
                                                <input type="text" id="despesaGeral" name="despesaGeral" class="form-control" style="color:red; text-align:center; font-size:25px; font-weight: bold;" readonly />
                                                <button type="button" 
                                                        style="text-align:center; border:none; background-color:transparent"
                                                        title='Visualizar Despesas do Caixa'
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalDespesas-detalhes" 
                                                ><i class="fas fa-search"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">
                                            <span style="font-size:10px; color:Red!important; text-align:center">(Despesas e Pagamentos do Caixa)</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-lg-3 card-header shadow p-2">
                                    <table style="width:100%">
                                        <tr>
                                            <td style="text-align:center; font-size:25px; font-weight: bold; color:blue">
                                                <span>SANGRIAS</span><br>
                                                <input type="text" id="sangriaGeral" name="sangriaGeral" class="form-control" style="color:blue; text-align:center; font-size:25px; font-weight: bold;" readonly />    
                                                <button type="button" 
                                                        style="border:none; background-color:transparent"
                                                        title='Visualizar Sangrias do Caixa'
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalSangrias-detalhes" 
                                                ><i class="fas fa-search"></i></button>
                                                <br>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">
                                            <span style="font-size:10px; color:Red!important;">(Retiradas do Caixa Geral p/Tesouraria)</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-lg-3 card-header shadow p-2">
                                    <table style="width:100%">
                                        <tr>
                                            <td style="text-align:center; font-size:25px; font-weight: bold; color:green">
                                                <span>SALDO</span><br>
                                                <input type="text" id="saldoCCx" name="saldoCCx" class="form-control" style="color:blue; text-align:center; font-size:25px; font-weight: bold;" readonly />    
                                                
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">
                                            <span style="font-size:10px; color:Red!important;">(Despesas + Sangria) -  Caixa</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
            </div>

            <!-- Resumo do Caixa Geral -->

            <div class="row mt-2">
                <br>

                <div class="col-lg-5">

                    <div class="row p-2" >

                                                <div class="col-lg-6 card-header">
                                                        <div 
                                                        id="pnl-total-duplicatas-recebidas" 
                                                        style="text-align:center; font-size:18px; font-weight: bold;"
                                                        >
                                                            <span>Duplicatas Recebidas</span><br>
                                                            <button type="button" id="btn-ver-duplicatas" class="btn-sm btn-primary"><i class="fas fa-eye"></i></button><br>
                                                            <input 
                                                            type="text" 
                                                            id="iTotalDplRec"  
                                                            style="text-align:center; font-weight:bold; color:blue; margin-top:1%" 
                                                            readonly="true" />
                                                        </div>

                                                    
                                                </div>


                                                    <div class="col-lg-6 card-header">
                                                        <div id="pnl-total-cancelada " style="text-align:center; font-size:18px; font-weight: bold;">
                                                        
                                                                        <span>Vendas Canceladas</span><br>
                                                                        <button type="button" id="btn-ver-cta-cancelada" class="btn-sm btn-primary"><i class="fas fa-eye"></i></button><br>
                                                                        <input type="text" id="iTotalCanceladas"  style="text-align:center; font-weight:bold; color:red; margin-top:1%" readonly="true" />
                                                        
                                                        </div>

                                                    
                                                    </div>
                    </div>
                    
                </div>


                <div class="col-lg-7">

                   
                    <div class="card-header py-3" style="text-align: center;">
                        <strong style=" font-size: x-large">Resumo Vendas</strong><br>

                        <!-- Resumo Moedas do Caixa-->
                        <div class="row p-1">
                          
                            <div class="col-4">
                                <div 
                                class="p-1"     
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Qtde Vendas</center>
                                    <input 
                                        type="text"
                                        id="edtTotalQtde"
                                        name="edtTotalQtde"
                                        class="lblresumovenda col-12"
                                        style="text-align:center; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  
                                </div>
                            </div>
                            <div class="col-4">
                                <div 
                                    id="lbl-totalVendas"
                                    class="p-1" 
                                    style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Total Vendas</center>
                                    <input 
                                        type="text"
                                        id="edtTotalVendas"
                                        name="edtTotalVendas"
                                        class="lblresumovenda col-12"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div> 

                            <div class="col-4">
                                <div 
                                id="lbl-dinheiro"
                                class="p-1" 
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Dinheiro</center>
                                    <input 
                                        type="text"
                                        id="edtTotalDinheiro"
                                        name="edtTotalDinheiro"
                                        class="col-12 lblresumovenda"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div>    
                            <div class="col-4 mt-1">
                                <div 
                                id="lbl-pix"
                                class="p-1" 
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Pix</center>
                                    <input 
                                        type="text"
                                        id="edtTotalPix"
                                        name="edtTotalPix"
                                        class="col-12 lblresumovenda"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div>    
                            <div class="col-4 mt-1">
                                <div 
                                id="lbl-cartao"
                                class="p-1" 
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Cartao</center>
                                    <input 
                                        type="text"
                                        id="edtTotalCartao"
                                        name="edtTotalCartao"
                                        class="col-12 lblresumovenda"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div>    
                            <div class="col-4 mt-1">
                                <div 
                                id="lbl-duplicata"
                                class="p-1" 
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Duplicata</center>
                                    <input 
                                        type="text"
                                        id="edtTotalDuplicata"
                                        name="edtTotalDuplicata "
                                        class="col-12 lblresumovenda"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div>    
                            <div class="col-4 mt-1">
                                <div 
                                class="p-1" 
                                style="border: 1px solid #C0C0C0; background-color:#C0C0C0;  border-radius: 10px;"
                                >
                                    <center>Sangrias</center>
                                    <input 
                                        type="text"
                                        id="edtTotalSangrias"
                                        name="edtTotalSangrias"
                                        class="col-12 lblresumovenda"
                                        style="text-align:right; font-weight:bold; border:none; background-color:#C0C0C0"
                                        />  

                                </div>
                            </div>

                        </div>

                    </div>


                </div>
                
                
               

            </div>

            <div class="row">


                <!-- Tags para os operadores de caixa preencido dinamicamente via Jquery-->
                <div class="col-lg-5">
                <br>
                &nbsp;        
                </div>
                <div class="col-lg-7">
                <br>
                        <div class="accordion col-12" id="operadoresCaixa">

                        </div>
                </div>




            </div>








        </div>


    </div>
</div>

         













     <!-- impressão Recibo Avulso -->
     <div class="modal fade centered" id="modalRecibo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <form class="user" method="POST" name="reciboAvulso" id="reciboAvulso" action="<?php echo base_url('cpr/reciboavulsoA4'); ?>" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                    <div class="modal-header">

                        <div class="form-check form-check-inline">
                            <input type="radio" id="lcto_ccx" name="tipomov" class="form-check-input" value="lcto_ccx" checked="">
                            <label class="form-check-label pt-1" for="lcto_ccx" style="color: white"><strong>Lancar no Caixa</strong></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input type="radio" id="rec_avulso" name="tipomov" class="form-check-input" value="rec_avulso">
                            <label class="form-check-label pt-1" for="rec_avulso" style="color: white"><strong>Recibo Avulso</strong></label>
                        </div>
                       
                    </div>

                    <div class="modal-body">

                        <div class="form-group row">

                            <div class='col-lg-3 p-2'>

                                <fieldset class="border col-lg-12 p-2" style="height: 96px;">
                                    <legend class="font-small" style="color: white"><i class="far fa-money-bill-alt"></i>&nbsp;<strong> Tipo Recibo </strong></i></legend>
                                    <select class="form-select form-select-sm mt-5" name="tipo_recibo">
                                        <option value="Receitas">Receitas</option>
                                        <option value="Despesas" selected>Despesas</option>
                                    </select>

                                </fieldset>

                            </div>

                            <div class='col-lg-9 p-2'>
                                <fieldset class="border col-lg-12 p-2">
                                    <legend class="font-small" style="color: white;"><i class="fas fa-user-tie">&nbsp;<strong> Dados Sacado/Cliente:</strong></i></legend>

                                    <div class="row">
                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Doc.</strong></label>
                                            <select class="form-select form-select-sm" name="tipo_doc">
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
                                    

                                </fieldset>
                            </div>


                        </div>
                        <!-- Meios de Pagamento -->

                        <div class="form-group row">

                            <div class='col-lg-12 p-2'>
                                <fieldset class="border col-lg-12 p-2">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Doc.</strong></label>
                                            <select class="form-select form-select-sm" name="tipo_pgto" id="tipo_pgto">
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

                            <div class='col-lg-6 p-2'>
                                <fieldset class="border col-lg-12 p-2">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Histórico:</strong></i></legend>

                                    <div class="row">

                                        <div class="col-lg-12 p-2">
                                            <label><strong style="color: #FFF">Referênte a:</strong></label>
                                            <textarea class="form-control" style="height: 80px" name="referente"></textarea>
                                        </div>
                                    </div>

                                </fieldset>
                            </div>

                            <div class='col-lg-6 p-2'>
                                <fieldset class="border col-lg-12 p-2">
                                
                                    <div class="row">

                                        <div class="col-md-12">
                                            <label><strong style="color: #FFF">Centro de Custo</strong></label>
                                            <select class="form-select form-select-sm" name="custo_id">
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

                                    <div class="row p-2">

                                        <div class="form-check">
                                            <input type="radio" id="a4" name="tipoimpressao" class="form-check-input" value="A4" checked="">
                                            <label class="form-check-label pt-1" for="a4" style="color: white"><strong>Imprimir em: A4</strong></label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" id="termico" name="tipoimpressao" class="form-check-input" value="termica">
                                            <label class="form-check-label pt-1" for="termico" style="color: white"><strong>Imprimir em: Térmica</strong></label>
                                        </div>
                                        <br><br>

                                    </div>

                                </fieldset>
                            </div>
                        </div>
                    </div>

                    <div id="dados_pgto"></div>

                    <div class="modal-footer">

                        <button type="submit" id="btn-gravar-recibo" class="btn btn-primary">Gerar</button>
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Fechar</button>

                    </div>
                </form>
            </div>
        </div>
    </div>


      <!-- modal contas recebidas -->
      <div class="modal fade centered" id="modalListagemCtaRecebidas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                    <div class="modal-header">
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div id="pnl-tabela-duplicatas-recebidas">
                            <div class="table-responsive table-striped">
                                <table style="width:100%">
                                    <tr>
                                        <td style="text-align:center; font-size:25px; font-weight: bold;">
                                            <span>Duplicatas Recebidas</span><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                        <table width="100%" id="tblDuplicatasRecebidas" class="display stripe compact table-striped">
                                            <thead>  
                                            <tr style="background-color:#DCDCDC; font-weight:bold">
                                                
                                                <td>Cliente</td>
                                                <td style="text-align:right">Total</td>
                                                <td style="text-align:right">Dinheiro</td>
                                                <td style="text-align:right">Cartao</td>
                                                <td style="text-align:right">Pix</td>
                                                <td style="text-align:right">Operador</td>
                                                
                                            </tr>
                                            </thead>  
                                            <tbody id="d-tblDuplicatasRecebidas">
                                                
                                            </tbody>  
                                        </table>
                                            
                                        </td>
                                        
                                    </tr>
                                </table>
                            </div> 
                        </div>

                    </div>
                   
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
     </div>

      <!-- modal vendas Canceladas -->
      <div class="modal fade centered" id="modalVendasCanceladas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                    <div class="modal-header">
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="table-responsive table-striped">
                            <table style="width:100%">
                                <tr>
                                    <td style="text-align:center; font-size:25px; font-weight: bold;">
                                        <span>Vendas Canceladas</span><br>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table width="100%" id="tblVendasCanceladas" style="display stripe compact table-striped">
                                            <thead>  
                                            <tr style="background-color:#DCDCDC; font-weight:bold">
                                                <td>Vendedor</td>
                                                <td style="text-align:center">Qtde</td>
                                                <td style="text-align:right">Total</td>
                                                <td style="text-align:right">Dinheiro</td>
                                                <td style="text-align:right">Pix</td>
                                                <td style="text-align:right">Cartao</td>
                                                <td style="text-align:right">Duplicata</td>
                                            </tr>
                                            </thead>  
                                            <tbody id="d-tblVendasCanceladas">
                                                
                                            </tbody>  
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                   
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
     </div>

      <!-- Lancamento de Sangrias -->
    <div class="modal fade centered" id="modalLctoSangria" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                <form class="user" method="POST" name="form_add" id="frmAddSangria" action="<?php echo base_url('cpr/add_sangria'); ?>" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                    <div class="modal-header justify-content-center">
                       
                        <h3 style="color:#FFF">Sangrias de Movimentos</h3>
                       
                    </div>

                    <div class="modal-body">
                        <div class="form-group row">

                            <div class='col-md-3 p-2'>

                                <fieldset class="border col-md-12 p-2" style="height: 95px;">
                                    <legend class="font-small" style="color: white"><i class="far fa-money-bill-alt"></i>&nbsp;<strong> Tipo Sangria </strong></i></legend>
                                    <select class="form-select form-select-sm mt-4" name="tipo_operador" id="tipo_operador">
                                        <option value="Vendas">Vendas</option>
                                        <option value="Caixa">Caixa</option>
                                    </select>

                                </fieldset>

                            </div>

                            <div class='col-md-9 p-2'>
                                <fieldset class="border col-md-12">
                                    <legend class="font-small" style="color: white;"><i class="fas fa-user-tie">&nbsp;<strong> Dados Operador/Supervisor:</strong></i></legend>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <label><strong style="color: #FFF">Operador</strong></label>
                                            <input type='text' class="form-control form-control-user" style="text-align: center" name="sangria_operador" id="sangria-operador" autocomplete="off">
                                            <input type='hidden' name="pws_sangria_operador" id="pws_sangria_operador">
                                            <input type='hidden' name="operador_id_sangria" id="operador_id_sangria">
                                        </div>
                                        <div class="col-md-6">
                                            <label><strong style="color: #FFF">Supervisor</strong></label>
                                            <input type='text' class="form-control form-control-user" style="text-align: center;" name="sangria_supervisor" id="sangria_supervisor">
                                            <input type='hidden' name="pws_sangria_supervisor" id="pws_sangria_supervisor">
                                        </div>
                                    </div>
                                    <div><br></div>

                                </fieldset>
                            </div>


                        </div>
                        <!-- Meios de Pagamento -->

                        <div class="form-group row">

                            <div class='col-md-12 p-2'>
                                <fieldset class="border col-lg-12 p-2">
                                    <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>

                                    <div class="row p-2">

                                        <div class="col-md-2">
                                            <label><strong style="color: #FFF">Doc.</strong></label>
                                            <select class="form-select form-select-sm" name="tipo_pgto_sangria" id="tipo_pgto_sangria">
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

                            <div class='col-lg-12 p-2'>
                                <fieldset class="border col-md-12 p-2">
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

                        </div>
                    </div>

                    <div id="dados_pgto_sangria"></div>
               

                    <div class="modal-footer">
                        

                        <button type="submit" id="btn-gravar-sangria" class="btn btn-primary mt-2">Gravar Sangria</button>
                        <button class="btn btn-secondary mt-2" type="button" data-bs-dismiss="modal">Fechar</button>


                        
                    </div>
                </form>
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
                                    <th>Supervisor</th>
                                    <th>Recebido por:</th>
                                    <th>Data</th>
                                    <th>Horario</th>
                                    <th>Referencia</th>
                                    <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Dinheiro</th>
                                    <th style="background-color: #D2691E; color: #fff;"></th>
                                </tr>
                            </thead>

                            <tbody id="d-tbl-sangriasCCx">

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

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
                        <table width="100%" cellspacing="0" id="tabela_centro_custo-detalhes">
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

                            <tbody id="dados-tabela-centro-custo-detalhes">

                            </tbody>
                        </table>


                    </div>




                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- Listagem Despesas Despesas -->
    <div class="modal fade centered" id="modalDespesas-listagem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p align="center">

                        <strong style="font-size: 18px;">Listagem de Despesas</strong><br>
                        <input type="text" readonly="true" id="lbl-despesa-listagem" style="font-size: 14px; font-weight: bold; border: none; text-align: center; width: 300px;">

                    </p>


                    <div class="table-responsive table-striped">
                        <table width="100%" cellspacing="0" id="tabela_centro_custo-listagem">
                            <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                <tr>
                                    <th style="display: none">#</th>
                                    <th>Referencia</th>
                                    <th>Valor</th>
                                    <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Dinheiro</th>
                                    <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Pix</th>
                                    <th style="background-color: #D2691E; color: #fffafa;  font-size: 14px; text-align: right;">Cartão</th>
                                    <th style="background-color: #D2691E; color: #fff;"></th>
                                </tr>
                            </thead>

                            <tbody id="dados-tabela-centro-custo-listagem">

                            </tbody>
                        </table>

                        <table width="100%" cellspacing="0" id="total-despesas-listagem">
                            <tbody id="dados-total-despesas-listagem">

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



    <!-- detalhes Operador -->
    <div class="modal fade centered" id="modalVendas-Vendedor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
              
                <div class="modal-body">

                    <div class="table-responsive table-striped">
                        <table width="100%" cellspacing="0" id="tabela_vendas">
                            <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                <tr>
                                    <th style="text-align:center">Listagem de Vendas </th>
                                </tr>
                            </thead>

                            <tbody id="d-tbl-vendasVendedor">

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- detalhes Operador -->
    <div class="modal fade centered" id="modalSangrias-Vendedor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
              
                <div class="modal-body">

                    <div class="table-responsive table-striped">
                        <table width="100%" cellspacing="0" id="tbl-sangriasVendedor">
                            <thead style="background-color: #009999; color: #fffafa;  font-size: 14px;">
                                <tr>
                                    <th style="text-align:center">Detalhamento de Sangrias do Operador</th>
                                </tr>
                            </thead>

                            <tbody id="d-tbl-sangriasVendedor">

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>



    
   
