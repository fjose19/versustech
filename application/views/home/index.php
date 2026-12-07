
<div class="container-lg centered">

    <!-- Outer Row -->
    <div class="row justify-content-center">
        <div class="col-12">
                <div class="card o-hidden border-0  my-2" id="blocofrm">
                <div class="card-body">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
            
                            <div class="col-lg-12">
                                    
                                <div class="p-2">
                                    <div class="text-center">
                                        <span id="bemvindo"> Bem vindo ao Sistema</span><br>
                            
                                    </div>

                                    <div class="row justify-content-center ">
                                      <div class="col-12 tab_menu p-2">

                                      <table width="100%">
                                            <tr>
                                                <td>
                                                    <center>
                                                        <table style="width: 95%" class="p-2">
                                                            <tr style="background-color: #136497; width: 100%">
                                                                <td 
                                                                   style="color: #fff; font-size: large; text-align: center"
                                                                >
                                                                Menu de Opções do Sistema
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <form 
                                                            class="p-3" 
                                                            name="form_add" 
                                                            action="<?php echo base_url('home/selecionaFilial'); ?>" 
                                                            method="POST"
                                                        >
                                                            <div class="row">
                                                                <div class="col-sm-12 col-md-12 col-lg-9">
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
                                                                    <div class="row justify-content-center">
                                                                    <button type="submit" class="btn btn-sm btn-success col-6">Entrar</button>
                                                                        <a class="btn btn-sm btn-danger col-6" type="button" href="<?php echo base_url('login/logout') ?>">Sair</a>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </form>

                                                        <?php if (isset($_SESSION['idFilial'])) : ?>
                                                            <?php if ($_SESSION['idFilial'] > 0) : ?>
                                                            
                                                                <div class="row justify-content-center" id="botoes_menu">
                                                                    <div class="col-sm-6 col-md-4 col-lg-2 celula_tab_menu">
                                                                        <center>
                                                                            <a href="<?php echo base_url('/home/index_cadastros') ?>">
                                                                            <img class="efeito_btn" 
                                                                                src="<?php echo base_url('public/img/botoes/Cadastro.fw.png'); ?>" 
                                                                            ><br>Cadastros
                                                                        </a>
                                                                        </center>
                                                                       
                                                                    </div>
                                                                    <div class="col-sm-6 col-md-4 col-lg-2 celula_tab_menu">
                                                                        <center>
                                                                        <a href="<?php echo base_url('/movimentos'); ?>">
                                                                         <img class="efeito_btn" 
                                                                              src="<?php echo base_url('public/img/botoes/Movimento.fw.png'); ?>" 
                                                                         ><br>Movimentos
                                                                        </a>
                                                                        </center>
                                                                    </div>
                                                                    <div class="col-sm-6 col-md-4 col-lg-2 celula_tab_menu">
                                                                        <center>
                                                                        <a href="<?php echo base_url('/cpr'); ?>">
                                                                         <img class="efeito_btn" 
                                                                              src="<?php echo base_url('public/img/botoes/financeiros.fw.png'); ?>" 
                                                                         ><br>Financeiro
                                                                        </a>
                                                                        </center>
                                                                    </div>
                                                                    <div class="col-sm-6 col-md-4 col-lg-2 celula_tab_menu">
                                                                        <center>
                                                                        <a href="<?php echo base_url('/fiscal')?>">
                                                                          <img class="efeito_btn" 
                                                                               src="<?php echo base_url('public/img/botoes/fiscais.fw.png'); ?>" 
                                                                          ><br>Fiscal
                                                                        </a>
                                                                        </center>
                                                                    </div>
                                                                    <div class="col-sm-6 col-md-4 col-lg-2 celula_tab_menu">
                                                                        <center>
                                                                        <a href="<?php echo base_url('/home/index_auxiliares') ?>">
                                                                          <img class="efeito_btn" 
                                                                               src="<?php echo base_url('public/img/botoes/auxiliar.fw.png'); ?>" 
                                                                          ><br>Auxiliares
                                                                        </a>
                                                                        </center>
                                                                    </div>
                                                                </div>

                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </center>
                                                </td>
                                            </tr>
                                        </table>
  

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





    <?php if($pendencias == true) :?>
    
         
    
         <!-- modal  Visualizar Pendencias-->
         <div class="modal fade" id="modalPendencias" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                         <span style="font-size:16px">Ao Clicar no botão <strong style="color:red"> VER</strong> logo abaixo você poderá Solucionar o Problema/Imprimir</span>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                           
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        
                        
                        
                            <div class="row">
                                
                                <div class="col-lg-4">
                                    <center>
                                    <img 
                                       src="<?php echo base_url('/public/img/garoto.png');?>"
                                       style="height:12rem"
                                    
                                    />
                                    </center>
                                    
                                    <div style="text-align: center; font-size: 3rem;">Atenção</div>
                                    
                                </div>
                                <div class="col-lg-8">
                                    
                                    <table id='tblPendencias' style="width:100%">
                                        <thead>
                                            <tr style="font-size:16px; color: #fff; background-image:linear-gradient(to right, #6a5acd, #add8e6)">
                                                <td >Ocorrencia</td>
                                                <td style="text-align:center; ">Qtde</td>
                                                <td>Motivo</td>
                                                <td>Ação</td>
                                            </tr>
                                        </thead>
                                        <tbody id='dt-tblPendencias'>
                                            <?php foreach($tblPendencias as $lnP):?>
                                            <tr style="color:red; font-size:15px">
                                                <td><?php echo $lnP['ocorrencia'] ;?></td>
                                                <td style="text-align:center"><?php echo $lnP['qtde']['ncmvencidos'] ;?></td>
                                                <td><?php echo $lnP['motivo'] ;?></td>
                                                <td style="text-align:center"><?php echo $lnP['acao'] ;?></td>
                                                
                                            </tr>
                                            <?php endforeach ;?>
                                        </tbody>
                                        
                                        
                                    </table>
                                    <div id="divINFO">
                                        <div id="dadosINFO"></div>
                                        <button type='button' class='btn btn-sm btn-warning' id='btn-voltar-pendencias' value="">Voltar</button>

                                    </div>
                                    
                                   
                                </div>
                                
                            </div>
                         
                            <div id="d-btnVER">
                                
                                <table class="table" id='tblNCMVencidos' style="width:100%">
                                <thead>
                                    <tr style="font-size:16px; color: #fff; background-image:linear-gradient(to right, #6a5acd, #add8e6)">
                                        <td >Codigo</td>
                                        <td >Cod. Barra</td>
                                        <td>Descricao</td>
                                        <td>Motivo</td>
                                    </tr>
                                </thead>
                                <tbody id='d-tblNCMVencidos'></tbody>
                                </table>
                                
                                
                            </div>    
                       
                                           
                                                               
                                           

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success btn-sm" id="btnSolucaoPendencia" value="" type="button">Como Solucionar?</button>
                        <button class="btn btn-primary btn-sm" id="btnPDFPendencias" value="" type="button">Imprimir</button>
                        <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
         </div>
                            
          
    <?php endif ;?>
    
  