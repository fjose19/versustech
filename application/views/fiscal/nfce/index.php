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

        <!-- Main Content -->
        <div id="m-cadastros">

            <!-- DataTales Example -->
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Gerenciamento de NFCe</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                <a title="Relatório Nota Fiscal" href="<?php echo base_url('fiscal/add'); ?>" class="btn btn-sm btn-primary"><i class="fas fa-laptop-code"></i>&nbsp;&nbsp;Relatório</a>&nbsp;<br>
            </div>


         
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Parametros</strong><br>
                            <div class="form-group row">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <input 
                                                type="date" 
                                                class="form-control-sm" 
                                                style="color: #000; text-align: center; font-weight: bold;" 
                                                name="dt_inicial_nfce" 
                                                id="dt_inicial_nfce">
                                        </div>
                                        <div class="col-md-6">
                                            <input 
                                                type="date" 
                                                class="form-control-sm" 
                                                style="color: #000; text-align: center; font-weight: bold;"
                                                name="dt_final_nfce" 
                                                id="dt_final_nfce">
                                        </div>
                                    </div>
                                    <div class="row"> 
                                        <div class="col">
                                            <button 
                                                type="button" 
                                                class="btn btn-sm btn-success centered mt-1" 
                                                value="pronto" id="btn-buscar-nfce"
                                            ><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar</button>
                                        </div>

                                    </div>
                            </div>

                        </div>

                    </div>
                </div>
               
                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Autorizadas</strong><br>
                            <button type="button" title="Visualizar NFe Autorizadas" class="btn btn-link" id="btn-view-autorizadas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download NFe Autorizadas" class="btn btn-link" id="btn-download-autorizadas"><i class="fas fa-download"></i></button>
                        </div>

                        <input type="text" id="lbl-total-autorizadas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>


                </div>

                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Canceladas</strong><br>
                            <button type="button" title="Visualizar NFe Canceladas" class="btn btn-link" id="btn-view-canceladas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download NFe Canceladas" class="btn btn-link" id="btn-download-canceladas"><i class="fas fa-download"></i></button>

                        </div>

                        <input type="text" id="lbl-totalCanceladas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>

                </div>

              
                <div class="col-md-3">
                    <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%">
                        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                            <strong style="text-align: center; font-size: x-large;">Inutilizadas</strong><br>
                            <button type="button" title="Visualizar Numeração Inutilizadas" class="btn btn-link" id="btn-view-numeracaoinutilizadas"><i class="fas fa-search"></i></button>
                            <button type="button" title="Download Numeração Inutilizadas" class="btn btn-link" id="btn-download-numeracaoinutilizadas"><i class="fas fa-download"></i></button>
                        </div>

                        <input type="text" id="lbl-totalDespesas" style="font-size: x-large; color: red; font-weight: bold; text-align: center; width: 80%; border: none;" readonly="true" value="0,00" />
                    </div>
                </div>
            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaNFe">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>Numero</th>
                            <th>Destinatario</th>
                            <th>Emissao</th>
                            <th>Chave</th>
                            <th>Situacao</th>
                            <th>Valor</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadosTabelaNFe">
                       
                    </tbody>
                </table>
            </div>

            
        </div>
   