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


  

        <!-- DataTales Example -->
    <div class="container-lg menu">
        <div id="m-cadastros">
            <div class="div-titulo-page">
                <strong style=" font-size: x-large">CONTROLE DE FINANCEIRO</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('home'); ?>" class="btn btn-sm btn-warning mb-2"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
            </div>
            
            <div class="card-header centered">
                <div class="row justify-content-center">
                    <a title='Controle de Caixa' href="<?php echo base_url('cpr/ccx') ?>" class="btn btn-light btn-menu"><br> <i class="fas fa-2x fa-dollar-sign"></i> <br><strong style="margin-top: 5%">Controle Caixa</strong><br></a>
                    <a title='Controle Contas a Receber' href="<?php echo base_url('receber') ?>" class="btn btn-light btn-menu" ><br><i class="fas fa-2x fa-user-friends"></i><br><strong style="margin-top: 5%">Contas Receber</strong><br></a>
                    <a title='Controle Contas a Pagar' href="<?php echo base_url('pagar') ?>" class="btn btn-light btn-menu" ><br><i class="fas fa-2x fa-address-card"></i><br><strong style="margin-top: 5%">Contas Pagar</strong><br></a>
                    <a title='Controle Contas Corrente' href="<?php echo base_url('contacorrente') ?>" class="btn btn-light btn-menu" ><br><i class="fas fa-2x fa-align-justify"></i><br><strong style="margin-top: 5%">Conta Corrente</strong><br></a>
                    <a title='Controle Centro de Custos' href="<?php echo base_url('cpr/auxiliares')  ;?>" class="btn btn-light btn-menu" ><br><i class="fas fa-2x fa-sitemap"></i><br><strong style="margin-top: 5%">Auxiliares</strong><br></a>
                </div>
            </div>
        </div>
    </div>

   


        