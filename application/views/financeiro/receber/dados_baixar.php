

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
                        <a title='Baixar Conta a Receber' href="<?php echo base_url('Receber/dados_baixar') ?>"  class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-folder-minus"></i><br>&nbsp<strong>Baixar Conta</strong></a>
                        <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-warning float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Desliquidar</strong></a>
                        <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar')?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                    </div>

                    <div class="card-body">

                        <!-- modal sangrias   -->
                        <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                    <form id="form1" class="user" method="POST"  action="<?php echo base_url('receber/dados_baixar');?>" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                        <!-- Cabeçalho -->
                                        <fieldset class="mt-4 border p-2 col-12">
                                            <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados da conta a ser Baixada</strong></i></legend>

                                                <?php  

                                                            $total_aberto = 0;
                                                            $qtde_aberto  = 0;
                                                            $cliente_id = 0;

                                                            if(isset($_POST['pesquisa'])){
                                                                if($_POST['pesquisa'] == 1){

                                                                    if(isset($_POST['dados_pesquisa'])){
                                                                          $doc = $_POST['dados_pesquisa']; 

                                                                           if($usuario_logado->receber_quit == 0){
                                                                              $this->session->set_flashdata('error', 'Usuário sem permissão para Gerar Contas a Receber');
                                                                              redirect('Receber');
                                                                            } else {

                                                                                if($doc != ''){
                                                                                    $contas = array_filter($this->Receber_model->resumo_receber_num_fat(array('controle_receber.franquia'=>$usuario_logado->franquia,'controle_receber.filial_id'=>$_SESSION['idFilial'],'controle_receber.num_fat'=>$doc, 'controle_receber.situacao'=>1)));

                                                                                         foreach ($contas as $conta_aberta) {
                                                                                         $parcelas_abertas = $this->core_model->get_all('controle_receber',array('franquia'=>$usuario_logado->franquia,'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$conta_aberta->num_fat,'situacao'=>1),'parcela');                                                                
                                                                                         $qtde_aberto = $qtde_aberto + 1;

                                                                                             foreach ($parcelas_abertas as $saldo_devedor){
                                                                                             $total_aberto = $total_aberto + $saldo_devedor->vlr_aberto;
                                                                                             $cliente_id = $saldo_devedor->cliente_id;

                                                                                             };

                                                                                         };



                                                                                    };
                                                                                }; 
                                                                            };    
                                                                     } else {

                                                                              $doc = $_POST['dados_pesquisa']; 

                                                                              if($usuario_logado->receber_quit == 0){
                                                                                  $this->session->set_flashdata('error', 'Usuário sem permissão para Gerar Contas a Receber');
                                                                                  redirect('Receber');
                                                                              } else {

                                                                                   if($doc != ''){
                                                                                        $contas = array_filter($this->Receber_model->resumo_receber_num_fat(array('controle_receber.franquia'=>$usuario_logado->franquia,'controle_receber.filial_id'=>$_SESSION['idFilial'],'clientes.cliente_cpf_cnpj'=>$doc, 'situacao'=>1)));

                                                                                         foreach ($contas as $conta_aberta) {
                                                                                         $parcelas_abertas = $this->core_model->get_all('controle_receber',array('franquia'=>$usuario_logado->franquia,'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$conta_aberta->num_fat,'situacao'=>1),'parcela');                                                                
                                                                                         $qtde_aberto = $qtde_aberto + 1;


                                                                                             foreach ($parcelas_abertas as $saldo_devedor){
                                                                                             $total_aberto = $total_aberto + $saldo_devedor->vlr_aberto;
                                                                                             $cliente_id = $saldo_devedor->cliente_id;
                                                                                             };

                                                                                         };

                                                                                   }; 
                                                                              };
                                                                         }; 

                                                                };

                                                 ;?>

                                            <div class="form-group row">

                                                <div class="col-md-4">


                                                    <div class="custom-control custom-radio custom-control-inline mt-2">
                                                        <input type="radio" id="fatura" name="pesquisa" class="custom-control-input" value="1" >
                                                        <label class="custom-control-label pt-1" for="fatura" style="color: white"><strong>Fatura</strong></label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="cpf" name="pesquisa" class="custom-control-input" value="2" >
                                                        <label class="custom-control-label pt-1" for="cpf" style="color: white"><strong>CPF ou CNPJ</strong></label>
                                                    </div>

                                                    <input type="text" class="form-control  form-control-user mt-0" style="background-color: #009999; color: #000; text-align: center; font-weight: bold" name="dados_pesquisa"><br>

                                                     <?php  if(!empty($contas)) :?>
                                                       <label style="color: white"><strong>Cliente: </strong>    &nbsp; <strong style="color: #f2f2f2">  <?php echo $contas[0]->cliente_nome ;?> </strong>  </label>
                                                     <?php  else :?>
                                                       <label style="color: white"><strong>Cliente: </strong>    &nbsp; <strong style="color: #f2f2f2">  Não há dados para os parametros informados! </strong>  </label>
                                                     <?php  endif ;?>

                                                </div>
                                                <div class="col-md-1">
                                                    <button type="submit" class="btn btn-success btn-sm mt-4 centered" value="pronto"><i class="fas fa-search"></i></button>
                                                </div>

                                                <div class="col-md-4 mt-2">
                                                    <label style="color: white"><strong style="color: white">Saldo Devedor.. : </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($total_aberto,2,",",".") .'</strong>' ;?> </strong><br>
                                                    <label style="color: white"><strong style="color: white">Qtde. Fatura...... : </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong style="color:#000; text-align: right"> '. $qtde_aberto .'</strong>' ;?> </strong><br>
                                                    <label style="color: white"><strong style="color: white">Qtde. Parcelas.. : </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong style="color:#000; text-align: right"> '. $qtde_aberto .'</strong>' ;?> </strong>

                                                </div>
                                                <div class="col-md-3 mt-2">

                                                    <label style="color: white"><strong style="color: white">Valor a Baixar </strong>
                                                    <input type="text" name="vquitar" class="form-control  form-control-user money2 mt-0" style=" text-align: right; font-weight: bold" ><br>

                                                    <input type="hidden" name="cliente_id" value="<?php echo $cliente_id ;?>" >

                                                    <button type="submit" title="Baixar Varias Parcelas" value="quitar_varios" class="btn btn-success col-md-12">Selecionar</button>

                                                </div>

                                            </div>

                                        </fieldset>

                                        <?php  if(isset($contas)): ?>


                                            <div class="form-group row col-md-12 ml-0">


                                                    <?php foreach ($contas as $baixar) : ?>

                                                            <fieldset class="mt-4 border p-2 col-md-12">
                                                                 <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Fatura nº &nbsp;&nbsp; <?php echo $baixar->num_fat ;?> &nbsp;&nbsp; Faturado em:&nbsp;&nbsp; <?php echo formata_data_banco_sem_hora(substr($baixar->dt_mov,0,10),'d-m-Y') ;?> </strong></i></legend>



                                                                 <?php 

                                                                     $parcelas = $this->core_model->get_all_order('controle_receber',array('franquia'=>$usuario_logado->franquia,'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$baixar->num_fat,'situacao'=>1),'parcela');

                                                                 ;?>


                                                                 <?php if(isset($parcelas)) :?>

                                                                     <?php foreach ($parcelas as $parcela) :?>

                                                                            <div class="form-group row">

                                                                                <div class="col-md-8 ml-1" style="background-color: #2e8ece">
                                                                                    <br>
                                                                                    <label style="color: white"><strong>Vencimento : </strong></label> &nbsp;<strong style="color: #000"> <?php echo formata_data_banco_sem_hora(substr($parcela->dt_vcto,0,10),'d-m-Y') ;?></strong> 
                                                                                        &nbsp;<label style="color: white"><strong>Parcela : </strong></label> &nbsp; <strong style="color: #000"><?php echo $parcela->parcela ;?></strong>
                                                                                        <?php 

                                                                                            $total_aberto = $total_aberto + $parcela->vlr_aberto;

                                                                                            $databx = new DateTime();
                                                                                            $datavc = new DateTime($parcela->dt_vcto); //2018-10-30

                                                                                            $diasatraso = ($databx->diff($datavc)->format('%r%a') < 0) ? $databx->diff($datavc)->format('%a') : 0;

                                                                                            if($diasatraso > 0){
                                                                                                $atrazo = $diasatraso;
                                                                                            }else{
                                                                                                $atrazo = 0;
                                                                                            }

                                                                                        ?>
                                                                                        &nbsp;&nbsp;<label style="color: white"><strong>Atrazo : </strong></label> &nbsp;&nbsp;<strong style="color: #000"> <?php echo $atrazo ;?> </strong> <br>
                                                                                        <label style="color: white"><strong>Vlr Original : </strong></label> &nbsp;&nbsp;  <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_parcela,2,",",".") .'</strong>'  ;?> 
                                                                                        <label class="ml-3"  style="color: white"><strong>Vlr Quitado : </strong></label> &nbsp;&nbsp;  <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_quitado,2,",",".") .'</strong>'  ;?> <br>
                                                                                        <label style="color: white"><strong style="color: white">Vlr Aberto.. : </strong></label> &nbsp;&nbsp; <strong style="color: #000; text-align: right"> <?php echo '<strong style="color:#000; text-align: right"> R$ '. number_format($parcela->vlr_aberto,2,",",".") .'</strong>' ;?> </strong>

                                                                                </div>

                                                                                <div class="col-md-3 mt-3">
                                                                                    <a title="Baixar Parcela"  href="<?php echo base_url('receber/baixar_parcela/' . $parcela->controle) ;?>" class="btn btn-success col-md-12"  ><i class="fas fa-file-invoice-dollar"></i>&nbsp;&nbsp; Quitar</a><br><br>
                                                                                    <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $parcela->controle; ?>" class="btn btn-danger col-md-12"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Excluir</a>
                                                                                </div>


                                                                            </div>

                                                                 <!-- modal  Apagar cliente-->
                                                                               <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $parcela->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                   <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                       <div class="modal-content">
                                                                                           <div class="modal-header">
                                                                                               <h5 class="modal-title" id="exampleModalLabel">Apagando Registro</h5>
                                                                                               <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                                                   <span aria-hidden="true">×</span>
                                                                                               </button>
                                                                                           </div>
                                                                                           <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                                                                           <div class="modal-footer">
                                                                                               <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                                                                               <a class="btn btn-danger btn-sm" href="<?php echo base_url('receber/del/' . $parcela->controle); ?>">Sim</a>
                                                                                           </div>
                                                                                       </div>
                                                                                   </div>
                                                                               </div>




                                                                    <?php endforeach; ?>

                                                                 <?php endif;?>

                                                            </fieldset>


                                                    <?php endforeach; ?>
                                            </div>

                                        <?php endif ;?>





                                    </form>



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

            </div

        </div>     

