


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
                    <a type="button" href="javascript(void)"  data-toggle="modal" data-target="#rel-cliente" class="btn btn-sm btn-outline-dark mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Relatório</a>&nbsp;
                    <a type="button" href="<?= base_url('receber/listagem')?>"  class="btn btn-sm btn-info mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Listagem</a>
                   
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
                                            <button type="button" id="btn-ver-ctaReceber"style="width: 100%;" class="btn btn-success">Ver</button><br>
                                        </div>
                                    
                                </div>

                    </div>
      
            </div>    

            <div class="row ml-2" id="tabReceber">
                <div class="col-lg-12">
                    
                        <div class="card shadow mb-2 col-lg-12">
                            <div class="card-header py-2 col-lg-12" style="border-bottom: 4px solid blue; text-align: center">
                                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; ">
                                    <table id="tblCtaReceber" class="dataTable" width="100%" cellspacing="0">
                                                        <thead style="background-color: #009999; color: #fffafa">
                                                            <tr>
                                                                <th style=" width: 65%;">Nome do Cliente</th>
                                                                <th style=" width: 20%; text-align:center">Devedor</th>
                                                                <th class=' text-sm-right, text-center' style="height: 10% !important">Ações</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    
                </div>
            </div>
          
        </div>
        
    </div>

        <!-- modal relatório   -->
        <div class="modal fade" id="rel-cliente" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Relatório de Clientes Cadastrados</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left; overflow: hidden; ">

                                    <form class="user" method="POST" action="<?php echo base_url('clientes/pdf_rel_clientes'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-3">
                                                <label><strong>Filtro</strong></label>
                                                <select class="custom-select" name="tipo_rel" style="font-weight: bold">
                                                    <option value="uf"><strong>UF</strong></option>
                                                <option value="municipio"><strong>Cidade</strong></option>
                                                    <option value="nascimento"><strong>Aniversário</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label><strong>UF</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="uf" id="uf">
                                            </div>
                                            <div class="col-md-0">
                                                
                                                <br>
                                                <button type="button" class="btn btn-sm btn-primary mt-2" name="btn-buscar" id="btn-buscar">...</button>
                                            </div>

                                            
                                            <div class="col-md-6">
                                                <label ><strong>Cidade</strong></label>
                                                <select class="custom-select" id="municipio" name="municipio" style="font-weight: bold">
                                                    
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            <div class="col-md-5">
                                                <label><strong>Ordenar</strong></label>
                                                <select class="custom-select" name="ordenar" style="font-weight: bold">
                                                    <option value="1"><strong>Código</strong></option>
                                                    <option value="2"><strong>Alfabetico</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-7">
                                                <p align="center"> 
                                                    <button type="submit" class="btn btn-success btn-lg">&nbsp;&nbsp;Buscar Dados&nbsp;&nbsp;</button>
                                                </p>
        
                                            </div>    
                                        </div>
                                        
                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                </div>
                        </div>
                    </div>
        </div>


