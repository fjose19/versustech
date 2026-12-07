

<div class="container">

    <div style=" width: 100%; margin-top: 10%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')): ?>      

                <div class="row">
                    <div class="col-md-12">

                        <div class="alert alert-sucess alert-dismissible fade show" role="alert">
                            <strong><i class="far fa-smile-wink"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      


            <?php if ($message = $this->session->flashdata('error')): ?>      

                <div class="row" >
                    <div class="col-md-12">

                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      

            <!-- DataTales Example -->
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%" >
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    
                    <strong style="text-align: center; font-size: x-large">FINANCEIRO - CONTAS A RECEBER</strong><br>
                    <strong style="text-align: center; font-size: 15px">Lançamento de Contas a Receber</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('Receber'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>

                </div>

            <?php if($usuario_permissoes->acessa_filial === '1') :?>                
                
                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
    
                    <a title='Lancar Conta a Receber' href="<?php echo base_url('Receber/add'); ?>" class="btn btn-lg btn-facebook float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-minus-square"></i><br>&nbsp<strong>Lancar Conta</strong></a>
                    <a title='Baixar Conta a Receber' href="<?php echo base_url('Receber/baixar') ?>"  class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Conta</strong></a>
                    <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-warning float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Desliquidar</strong></a>
                    <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>
                
            <?php endif;?>
            <?php if($usuario_permissoes->acessa_filial === '0') :?>
                     <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                        <h3><strong>Usuário sem Permisão para Lancamentos nesta Filial</strong></h3>
                    </div>
            <?php endif; ?>
                
                
            </div>
            
           <?php if($usuario_permissoes->acessa_filial === '1') :?>
            
                <div class="card-body">

                    <!-- modal sangrias   -->
                    <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados selecione dados do cliente</strong></i></legend>

                                        
                                        <?php  
                                             if(isset($_POST['cliente_cpf_cnpj'])){
                                                 
                                                 if($usuario_logado->receber_lancar ==0){
                                                          $this->session->set_flashdata('error', 'Usuário sem permissão para Lancar Registro');
                                                          redirect('Receber');
                                                 } else {
                                                 
                                                    $cpf = $_POST['cliente_cpf_cnpj']; 

                                                    if($cpf != ''){

                                                        $dados_cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$usuario_logado->franquia,'cliente_cpf_cnpj'=>$cpf));

                                                        if($dados_cliente){                                                        
                                                           $nome = $dados_cliente->cliente_nome;
                                                           $id = $dados_cliente->cliente_id;
                                                        } else {
                                                            exit('Cliente Não Localizado');
                                                        }
                                                    } 
                                                 };    

                                             };
                                             if (isset($_POST['cliente_id'])){
                                              
                                                 if($usuario_logado->receber_lancar ==0){
                                                          $this->session->set_flashdata('error', 'Usuário sem permissão para Lancar Registro');
                                                          redirect('Receber');
                                                 } else {
                                                 
                                                    $cliente_id = $_POST['cliente_id'];

                                                    if($cliente_id != ''){
                                                       $dados_cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$usuario_logado->franquia,'cliente_id'=>$cliente_id));                                                     
                                                    }

                                                 } 
                                                
                                             };
                                        ;?>

                                        <div class="centered form-group row">

                                            <?php if(isset($dados_cliente)) :?>
                                            
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Código</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_id" id="cliente_id"  value="<?php echo $dados_cliente->cliente_id ;?>">
                                            </div>
                                            <div class="col-md-3">
                                            
                                                <label style="color: white"><strong>CPF ou CNPJ</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_cpf_cnpj" id="cliente_cpf_cnpj" value="<?php echo $dados_cliente->cliente_cpf_cnpj ;?>">
                                            </div>
                                            <div class="col-md-7">
                                            
                                                <label style="color: white"><strong>Nome do Cliente</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_nome"  id="cliente_nome" value="<?php echo $dados_cliente->cliente_nome ;?>">
                                            </div>
                                            
                                            <?php elseif (!isset($dados_cliente)) :?>
                                           
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Código</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_id" id="cliente_id"  value="">
                                            </div>
                                            <div class="col-md-3">
                                            
                                                <label style="color: white"><strong>CPF ou CNPJ</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_cpf_cnpj" id="cliente_cpf_cnpj" value="">
                                            </div>
                                            <div class="col-md-7">
                                            
                                                <label style="color: white"><strong>Nome do Cliente</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="cliente_nome"  id="cliente_nome" value="">
                                            </div>


                                            <?php endif; ?>
                                            
                                            
                                        </div>
                                        
                                        <div class="form-group row">
                                            
                                            <div class="col-md-12">
                                                <button type="submit" style="width: 100%" class="btn btn-info centered" value="pronto" ><i class="fas fa-search"></i> Buscar Cliente</button>
                                            </div>
                                        </div>
                                    </fieldset>
                                    
                                    <div class="form-group row">
                                    
                                        <div class="col-md-7">
                                        
                                             <fieldset class="mt-4 border p-2 col-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-layer-group">&nbsp;<strong> Dados da Conta a Receber</strong></i></legend>

                                                <div class="centered form-group row">

                                                    <div class="col-md-3">

                                                        <label style="color: white"><strong>Valor Total</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="vlr_fat"  value="<?php echo set_value('vlr_fat') ;?>">
                                                    </div>
                                                    <div class="col-md-3">

                                                        <label style="color: white"><strong>Fatura</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" style="text-align: left" name="num_fat"  value="<?php echo set_value('num_fat');?>">
                                                    </div>
                                                    <div class="col-md-2">

                                                        <label style="color: white"><strong>Parcelas</strong></label>
                                                        <input type="text" class="form-control form-control-user mt-0" style="text-align: left " name="qtde_parcelas"  value="<?php echo set_value('qtde_parcelas') ;?>">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label style="color: white"><strong>Dt. Venda</strong></label>

                                                        <?php if($num_parcela > 1):?>
                                                            <input type="date" class="form-control form-control-user mt-0" style="text-align: left" name="dt_mov"  value="<?php echo $dt_mov;?>">
                                                        <?php else :?>
                                                            <input type="date" class="form-control form-control-user mt-0" style="text-align: left" name="dt_mov"  value="<?php echo date('Y-m-d') ;?>">
                                                        <?php endif;?>
                                                    </div>


                                                </div>

                                                <div class="form-group row">

                                                    <div class="col-md-12">
                                                         
                                                         <label style="color: white"><strong>Centro de Custo</strong></label>
                                                    
                                                         <?php if($num_parcela > 1):?>
                                                    
                                                         
                                                         <select class="custom-select" name="controle_custo">
                                                             <?php foreach ($custos_pai as $pai) :?>
                                                
                                                             
                                                                    <option value="<?php echo $pai->controle ;?>" <?php echo ($pai->controle == 8 ? 'selected' : '');?> >

                                                                        <?php 
                                                                                 if( intval(substr($pai->codigo, 0,2), 10)  < 1){echo  $pai->codigo . ' - ' .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 3,4), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 6,7), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 9,10), 10) < 1){echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) .$pai->descricao ;}                                                        

                                                                         ;?>

                                                                    </option>
                                                                    
                                                                    
                                                             <?php endforeach;?>
                                                         </select>                                               
                                                         
                                                         <?php else :?>
                                                         
                                                         <select class="custom-select" name="controle_custo">
                                                             <?php foreach ($custos_pai as $pai) :?>
                                                
                                                             
                                                                    <option value="<?php echo $pai->controle ;?>">

                                                                        <?php 
                                                                                 if( intval(substr($pai->codigo, 0,2), 10)  < 1){echo  $pai->codigo . ' - ' .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 3,4), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 4) .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 6,7), 10) < 1){echo    $pai->codigo . ' - ' . str_repeat('&nbsp;', 8) .$pai->descricao ;}                                                        
                                                                                 elseif(intval(substr($pai->codigo, 9,10), 10) < 1){echo   $pai->codigo . ' - ' . str_repeat('&nbsp;', 16) .$pai->descricao ;}                                                        

                                                                         ;?>

                                                                    </option>
                                                                    
                                                                    
                                                             <?php endforeach;?>
                                                         </select>                                               
                                                         
                                                         
                                                         <?php endif ;?>

                                                     </div>

                                                </div>
                                    </fieldset>
                                            
                                        </div>    
                                        
                                        
                                        <div class="col-md-5 ml-0">
                                        
                                             <fieldset class="mt-4 border p-2 col-12">
                                                 <legend class="font-small" style="color: white"><i class="fas fa-layer-group">&nbsp;<strong> Dados da Parcela</strong></i> &nbsp;&nbsp; <?php echo $num_parcela ;?> &nbsp; </legend>

                                                 <?php if($num_parcela > 1):?>
                                                 
                                                            <div class="centered form-group row">

                                                                <div class="col-md-7">

                                                                    <label style="color: white"><strong>Vencimento</strong></label>
                                                                    <input type="date" class="form-control form-control-user-date mt-0" style="text-align: right" name="dt_vcto"  value="<?php echo $dt_vcto ;?>">
                                                                </div>

                                                                <div class="col-md-5">

                                                                    <label style="color: white"><strong>Vlr Parcela</strong></label>
                                                                    <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="vlr_parcela"  value="<?php echo $vlr_parcela ;?>">
                                                                </div>
                                                            </div>
                                                 <?php else : ?>                                                             
                                                            
                                                            <div class="centered form-group row">

                                                                <div class="col-md-7">

                                                                    <label style="color: white"><strong>Vencimento</strong></label>
                                                                    <input type="date" class="form-control form-control-user-date mt-0" style="text-align: right" name="dt_vcto"  value="<?php echo set_value('dt_vcto')?>">
                                                                </div>

                                                                <div class="col-md-5">

                                                                    <label style="color: white"><strong>Vlr Parcela</strong></label>
                                                                    <input type="text" class="form-control form-control-user mt-0" style="text-align: right" name="vlr_parcela"  value="<?php echo set_value('vlr_parcela')?>">
                                                                </div>
                                                            </div>
                                                 <?php endif;?>
                                                <div class="centered form-group row">

                                                        <div class="col-md-12">
                                                            
                                                            <input type="hidden" id="num_parcela" name="num_parcela" value="<?php echo $num_parcela ;?>">
                                                            <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia ;?>">
                                                            <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>">  
                                                            
                                                            <button type="submit" style="width: 100%; height: 54px" class="btn btn-success centered"><i class="fas fa-plus-circle"></i>&nbsp;&nbsp; Gravar Parcela</button>
                                                        </div>

                                                </div>

                                                
                                            </fieldset>
                                            
                                        </div>    

                                    </div>
                                    
                                </form>

                                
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

            </div

        </div>     

