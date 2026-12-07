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
                        <select class="form-select form-select-sm" name="idFilial" id="idFilial" style="width:98%;">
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


 <div class="container-lg menu">

       <div id="m-cadastros">
           

                
            <?php if($usuario_permissoes->acessa_filial === '1'): ?>
                
                <!-- DataTales Example -->
                <div class="container-lg menu">
                    <div id="m-cadastros">
                        <div class="div-titulo-page">
                            <strong style=" font-size: large">CONTROLE VENDAS</strong><br>
                            <a title="Voltar Menu Anterior" href="<?php echo base_url('home'); ?>" class="btn btn-sm btn-warning mb-2"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                        </div>
                        
                        <div class="card-header centered">
                            <div class="row justify-content-center">
                               <a 
                                   title='Faturamento' 
                                   href="<?php echo base_url('fatura'); ?>" 
                                   class="btn btn-lg btn-success btn-menu" 
                                   style="height:100px"
                                ><i class="far fa-plus-square"></i><br>&nbsp<strong>Vender</strong></a>
                               <a 
                                   title='Faturamento' 
                                   href="<?php echo base_url('BalcaoV2/imobile'); ?>" 
                                   class="btn btn-lg btn-info btn-menu" 
                                   style="height:100px"
                                ><i class="far fa-plus-square"></i><br>&nbsp<strong>Mobile</strong></a>
                               <a 
                                   title='Pesquisar Faturas' 
                                   href="<?php echo base_url('fatura/pesq_venda_balcao') ?>"  
                                   class="btn btn-lg btn-primary btn-menu" 
                                    style="height:100px"
                                ><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Pesquisar</strong></a>
                               <a 
                                   title='Relatório Faturas' 
                                   href="<?php echo base_url('fatura/rel_venda_balcao') ;?>" 
                                   class="btn btn-dark btn-lg btn-menu"
                                    style="height:100px" 
                                ><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                            </div>
                        </div>
                    </div>
                </div>


         
                <?php endif ;?>
                
                <?php if($usuario_permissoes->acessa_filial === '0') :?>
                
                    <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                        
                        <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                        
                    </div>

                
                <?php endif ;?>
                
                
                
                </div>
        
          

                </div>
                </div>