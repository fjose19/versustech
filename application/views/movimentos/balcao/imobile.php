<div class="container-fluid tela-vendas p-3" style="min-height:100vh;">
  <input type="hidden" id="BASE_URL" value="<?= BASE_URL() ?>" />
  <input type="hidden" id="usuario" name="usuario" value="<?php echo $this->session->userdata('user_id'); ?>">
  <input type="hidden" id="franquia" name="franquia" value="<?php echo $_SESSION['franquia']?>">

  <?php if ($usuario_permissoes->acessa_filial === '1') : ?>


 <!-- MODAL RELATORIOS-->
      <div class="modal fade centered" id="modalRelatorio" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-open modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>

                              <form class="user" method="POST" action="<?php echo base_url('fatura/pdf_rel_venda'); ?>" target="_blank">

                                 <input type="hidden" name="periodo"  value="dt_venda">
                                 <input type="hidden" name="situacao" value="1">
                                 <input type="hidden" name="tipo_rel" value="1">
                                             

                                <div class="modal-body">
                                    
                 
                                    <div class="row mt-2">
                                        <div class="col-sm-12 col-md-3 col-lg-3">
                                            
                                            <center>
                                            <?php 
                                                $avatar = base_url('/public/img/garoto.png')
                                            ;?>

                                            <?php if(isset($avatar)) :?>
                                            <img 
                                              src="<?php echo $avatar ;?>"
                                              style="height:12rem"
                                            
                                            />
                                            <?php else :?>
                                              <img 
                                              src="<?php echo base_url('/public/img/garoto.png');?>"
                                              style="height:12rem"
                                              />
                                            <?php endif;?>  
                                            </center>
                                            
                                        </div>
                                        <div class="col-sm-12 col-md-9 col-lg-9 p-3">
                                            <div 
                                                style="width:100%;" 
                                                class="shadow p-2"
                                                 id="resultado"

                                            >
                                                  <div style="text-align:center">
                                                      <span style="font-weight:font-size:16px">Relatório de Vendas</span><br>  
                                                      <span>Periodo</span><br>  
                                                    
                                                  </div>
                                                        
                                                          <div class="form-group row mt-3">

                                                              <div class="col-md-6">
                                                                  <label><strong>Data Inicial</strong></label>
                                                                  <input type="date" class="form-control form-control-user-date" name="dt_inicial"  id="dt_inicial">
                                                              </div>

                                                              <div class="col-md-6">
                                                                  <label><strong>Data Final</strong></label>
                                                                  <input type="date" class="form-control form-control-user-date" name="dt_final"  id="dt_final">
                                                              </div>
                                                          </div>
                                                  
                                              
                                                <br>
                                                
                                                <span style="font-weight: bold;font-size:16px">Finalize digitando sua senha!</span><br>
                                                <input 
                                                    type="password"
                                                    inputmode="numeric" 
                                                    pattern="[0-9]*" 
                                                    style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                                    id="pws-vendedorImobile"
                                                    name="pws-vendedorImobile"
                                                    autocomplete="off" 
                                                    required="true"
                                                />
                                                
                                                <input 
                                                    type="text" 
                                                    style="width: 100%; font-weight: bold; text-align: center; font-size: large; border:none; color:red" 
                                                    id="pws-status"
                                                    name="pws-status"
                                                    autocomplete="off" 
                                                    readonly="true"
                                                />
                                                
                                                
                                                
                                            </div>
                                            <br/>
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    
                                        <button 
                                           class="btn btn-dark"   
                                           type="submit"
                                        >Imprimir
                                        </button>
                                    
                                    <a 
                                      href="<?php  echo base_url('/BalcaoV2/imobile'); ?>" 
                                      class="btn btn-danger" 
                                      type="button" 
                                    >
                                      Fechar
                                    </a>

                                </div>

                              </form>

                            </div>
            </div>
      </div>


  <form method="POST" id="frm-envia-venda" action="<?php echo base_url('balcaoV2/add_venda_mobile'); ?>">
  

 




  <!-- TOPO -->
  <div class="row justify-content-center mb-3">
    <div class="col-12 col-md-10 col-lg-12">
      <div class="card card-topo shadow-lg rounded-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
          <div class="logo-box text-center text-md-start">
            <img src="<?php echo $logo ?>" alt="Logo" class="img-fluid mx-auto d-block" style="max-width:230px;">
          </div>

          <div class="flex-fill text-center">
            <h2 class="fw-bold text-primary mb-1 fs-4"><?php echo $filial->filial_nome_fantasia;?></h2>
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
              <h6 class="text-muted m-0">Força de Vendas</h6>
              <?php if(isset($_SESSION['orca_id'])) :?>
              <span class="badge bg-warning text-dark">Faturando Orçamento nº <?php echo $_SESSION['orca_id']; ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="text-center text-md-end mt-2 mt-md-0">
            <div class="col-12 col-lg-6 px-0">
              <div class="d-flex justify-content-between align-items-stretch flex-nowrap">
                <div class="row">

                    <button type="button" id="btn-vender" class="btnAcao btn btn-success btn-md flex-fill mx-1">
                      <i class="fas fa-check-circle"></i> Vender
                    </button>
                    
                    <button type="button" id="btn-orcamento" class="btnAcao btn btn-primary btn-md flex-fill mx-1">
                      <i class="fas fa-file-invoice"></i> Orçamento
                    </button>
                    
                    <button 
                        type="button" 
                        id="btn-relatorio" 
                        data-toggle="modal" data-target="#modalRelatorio"
                        class="btn btn-dark btn-md flex-fill mx-1"
                    >
                    <i class="fas fa-clipboard"></i> Relatório
                    </button>

                    <a href="<?php echo base_url('login/logout'); ?>" class="btn btn-danger btn-md flex-fill mx-1">
                      <i class="fa fa-sign-out-alt"></i> Sair
                    </a>

                </div>
                
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- BARRA INFORMATIVA -->
  <div class="row justify-content-center mb-3">
    <div class="col-12 col-md-10 col-lg-12">
      <div class="card shadow-sm rounded-3 border-0 card-info-bar">
        <div class="card-body py-2 d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small">
          <div><strong>Filial:</strong> <?php echo $filial->filial_nome_fantasia;?></div>
          <div>Usuário: <?php echo $this->session->userdata('user_nome'); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- CLIENTE + TOTAL + BOTÕES PRODUTOS -->
  <div class="row justify-content-center g-3 mb-3">
    <div class="col-12 col-lg-6">
      <div class="card shadow rounded-4 bg-white card-opaque">
        <div class="card-header bg-primary text-white py-1 rounded-top-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Dados do Cliente</h6>
        <button type="button" id="btn-pesq-add-cliente" class="btn btn-light btn-sm text-primary fw-bold">
            <i class="fas fa-search"></i> Buscar
        </button>
        </div>
        <div class="card-body">
          <div class="row g-2">
            <div class="col-2 col-md-2">
              <label for="txt_id_cliente" class="small">Cód.</label>
              <input type="text" class="form-control form-control-sm" id="txt_id_cliente" />
            </div>
            
            <div class="col-10 col-md-8">
              <label for="txt_nome_cliente" class="small">Nome</label>
              <input type="text" class="form-control form-control-sm" id="txt_nome_cliente" />
            </div>

            <div class="col-7 col-md-6">
              <label for="txt_cpf" class="small">CPF/CNPJ</label>
              <input 
                 type="text" 
                 class="form-control form-control-sm" 
                 id="txt_cpf"
                 inputmode="numeric" 
                 pattern="[0-9]*"  
              />
            </div>
            
            <div class="col-5 col-md-6">
              <label for="txt_telefone" class="small">Telefone</label>
              <input 
                 type="text" 
                 class="form-control form-control-sm" 
                 id="txt_telefone" 
                 placeholder="(00)0000-0000"
                 inputmode="numeric" 
                 pattern="[0-9]*" 
              />
            </div>
            
            
          </div>
        </div>
      </div>
    </div>

    <!-- TOTAL -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-lg rounded-4 bg-dark card-total text-center">
        <div class="card-body py-4">
 
          <div class="row">
            <div class="col-12 text-center">

              <label class="d-block text-white mb-1 fs-5">Total a Pagar</label>
              <input type="text" id="total_compra" class="form-control money2 text-center fw-bold text-warning border-0 bg-transparent fs-2" readonly />

            </div>
          </div>

          <div class="row">

                   <button type="button" id="btnIncluirProdutos" class="btn btn-info btn-md flex-fill mx-1">
                      <i class="fas fa-shopping-cart"></i> Adicionar
                    </button>
                    
                    <button type="button" id="btnListarProdutos" class="btn btn-light btn-md flex-fill mx-1">
                      <i class="fas fa-receipt"></i>Listar
                    </button>



          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- PRODUTOS -->
  <div id="produtos" class="row justify-content-center mb-3">
    <div class="col-12 col-lg-12">
      <div class="card shadow rounded-4 card-produtos">
        <div class="card-header bg-primary text-white py-1 rounded-top-4 d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Incluindo Produtos</h6>
            
        </div>
        <div class="card-body">
          <div class="row g-2 align-items-end">
            <div class="col-4 col-lg-1">
              <label class="small">Código</label>
              <input 
                  class="form-control form-control-sm txt-produto text-center" 
                  id="txt_cod_interno" 
                  name="txt_cod_interno"
                  inputmode="numeric" 
                  pattern="[0-9]*" 
              />
            </div>
            <div class="col-6 col-lg-2">
              <label class="small">Cod. Barras</label>
              <input 
                  class="form-control form-txt-produto control-sm" 
                  id="txt_ean" 
                  name="txt_ean"
                  inputmode="numeric"
                  pattern="[0-9]*" 
              />
            </div>
            <div class="col-2 col-lg-2">
                <button type="button" class="btn btn-sm btn-warning" id="btnEan">
                  Ler EAN
                </button>

            </div>
            <div class="col-12 col-lg-3">
              <label class="small">Descrição</label>
              <input class="form-control form-control-sm txt-produto text-uppercase" id="txt_descr_prod" name="txt_descr_prod" />
            </div>
            <div class="col-4 col-lg-1">
              <label class="small">Und</label>
              <input class="form-control form-control-sm txt-produto text-uppercase text-center" id="txt_und" name="txt_und" />
            </div>
            <div class="col-4 col-lg-1">
              <label class="small">Qtde</label>
              <input class="form-control form-control-sm txt-produto text-center" id="txt_qtde" name="txt_qtde" />
            </div>
            <div class="col-4 col-lg-1">
              <label class="small">Tipo</label>
              <input class="form-control form-control-sm txt-produto text-uppercase text-center" id="txt_tipo_preco" name="txt_tipo_preco" />
            </div>
            <div class="col-6 col-lg-1">
              <label class="small">P.Unit</label>
              <input class="form-control form-control-sm txt-produto text-end money2" id="txt_preco" name="txt_preco" />
            </div>
            <div class="col-6 col-lg-1">
              <label class="small">Desc.</label>
              <input class="form-control form-control-sm txt-produto text-end money2" id="txt_desconto" name="txt_desconto" />
            </div>
            
            <div class="col-6 col-lg-1">
              <label class="small">total.</label>
              <input class="form-control form-control-sm txt-produto text-end money2" id="txt_total" name="txt_total" />
            </div>
            
            <div class="col-6 col-lg-12 mt-2">
              <div class="row">
                  <div class="col-6">
                     <button class="btn btn-success mr-2 btn-sm col-12" type="button" id="btnIncluirProd-success">Gravar</button>
                  </div>  
                  <div class="col-6">
                      <button class="btn btn-danger mr-2 btn-sm col-12" type="button" id="btnIncluirProd-cancela">Desistir</button>
                  </div>
                  
              </div>
             </div>

          </div>
        </div>
      </div>
    </div>
  </div>

 
  <!-- Totais -->
    <div class="row justify-content-center mb-3">
      <div class="col-12 col-lg-12">
        <div class="card shadow rounded-4 bg-white card-opaque">
          <div class="card-body">
            <div class="row g-2">
              <div class="col-4">
                <label class="small mb-1">Total Venda</label>
                <input type="text" id="total_venda" class="form-control money2 text-center fw-bold text-danger fs-5" readonly />
              </div>
              <div class="col-4">
                <label class="small mb-1">Desconto</label>
                <input type="text" id="total_desconto" class="form-control money2 text-center text-primary"/>
              </div>
              <div class="col-4">
                <label class="small mb-1">Frete</label>
                <input type="text" id="total_frete" class="form-control money2 text-center text-primary" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

   <!-- OBSERVAÇÃO / PAGAMENTO / TOTAIS / BOTÕES -->
    <div class="row justify-content-center mb-3">
      <div class="col-12">
        <div class="card shadow rounded-4 bg-white card-opaque">
          <div class="card-body">
            <div class="row mb-3">
              
              <div class="col-12">
                <button type="button" id="btnPgtoVenda" name="btnPgtoVenda" class="btn btn-outline-primary btn-sm w-100">Definir Meios de Pagamento</button>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <label class="small mb-1">Observação</label>
                <textarea rows="3" id="txt_obs" name="txt_obs" class="form-control form-control-sm"></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div>

   <!-- Modal Edit Produto -->
        <div class="modal fade" id="modalEdit-Produto" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Alterando Produto da Venda</h5>
                        <button class="close" type="button" data-bs-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="p-2 shadow mb-3">
                            <input type="text" name="edit_produto_descr" id="edit_produto_descr" class="form-control text-center" style="font-size: 1.2rem; color: red; border:none; font-weight:bold;" readonly />
                            
                            <div class="row mt-2">
                                <div class="col-6">
                                    <label class="small">Código</label>
                                    <input 
                                        type="text" 
                                        name="edit_prod_id" 
                                        id="edit_prod_id" 
                                        class="form-control text-center" 
                                        style="color: red; font-weight:bold; background-color:#EEE9E9" readonly />
                                </div>
                                <div class="col-6">
                                    <label class="small">EAN</label>
                                    <input type="text" name="edit_prod_ean" id="edit_prod_ean" class="form-control text-center" style="color: red; font-weight:bold;background-color:#EEE9E9" readonly/>
                                </div>
                            </div>
                        </div>
                
                        <div class="row">
                            <div class="col-6 col-md-3 mb-2">
                                <label class="small font-weight-bold">Preço</label>
                                <input 
                                   type="text" 
                                   class="form-control money2 text-center" 
                                   id="edit_preco" 
                                   name="edit_preco"
                                   inputmode="numeric"
                                   pattern="[0-9]*"  
                                />
                            </div>
                            <div class="col-6 col-md-2 mb-2">
                                <label class="small font-weight-bold">Qtde.</label>
                                <input 
                                   type="text" 
                                   class="form-control money2 text-center" 
                                   id="edit_qtde" 
                                   name="edit_qtde"
                                   inputmode="numeric"
                                   pattern="[0-9]*" 
                                />
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <label class="small font-weight-bold">Desconto</label>
                                <input 
                                   type="text" 
                                   class="form-control money2 text-center" 
                                   id="edit_desconto"
                                   inputmode="numeric"
                                   pattern="[0-9]*"   
                                />
                            </div>
                            <div class="col-6 col-md-3 mb-2">
                                <label class="small font-weight-bold">Total</label>
                                <input type="text" class="form-control money2 text-center" id="edit_vlr_total" readonly />
                            </div>
                            <div class="col-12 col-md-1 mb-2">
                                <label class="small font-weight-bold">Entrega</label>
                                <input type="checkbox" class="form-control" id="retirada" name="retirada" style="height:38px" />
                            </div>
                        </div>
                        
                        <input type="hidden" id="edit_chave" name="edit_chave" />
                    </div>

                    <div class="modal-footer rows">
                        <button class="btn btn-success mr-2 btn-sm" type="button" id="btn-edit-success">Gravar</button>
                        <button class="btn btn-danger  btn-sm" type="button" id="btn-edit-cancela">Desistir</button>
                    </div>
                </div>
            </div>
        </div>
        
   <!-- Modal Ler EAN -->
        <div class="modal fade" id="modalEan" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Buscar Produtos EAN</h5>
                        <button class="close" type="button" data-bs-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                 

                          <div class="container">


                              <h2 style="text-align:center;">Leitor de Código de Barras</h2>

                              <div id="camera"></div>

                              <div id="resultado">Aguardando leitura...</div>

                          </div>


                    </div>

                    <div class="modal-footer rows">
                        <button class="btn btn-danger  btn-sm" type="button" id="btnCancelaEan">Desistir</button>
                    </div>
                </div>
            </div>
        </div>
        
   <!-- modal Meio de pagamento Pagamento -->
        <div class="modal fade centered" id="modalpgtoVenda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
     
                              <div class="modal-body">

        
                                    <div class="row">
                                        <div class="col-md-3">
                                            <span for="total_venda_finaliza" style="color: #FFF; font-weight: bold;">Total Venda</span>
                                            <input 
                                                type="text" 
                                                style="width: 100%; color: green; font-weight: bold; text-align: center; font-size: large;" 
                                                id="total_venda_finaliza" 
                                                name="total_venda_finaliza" 
                                                class="money2" 
                                                readonly="true" 
                                            />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_desconto_finaliza" style="color: #FFF; font-weight: bold;">Desconto</span>
                                            <input 
                                               type="text" 
                                               style="width: 100%; color: blue; font-weight: bold; text-align: center; font-size: large;" 
                                               id="total_desconto_finaliza" 
                                               name="total_desconto_finaliza" 
                                               class="money2" 
                                               readonly="true" 
                                            />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_frete" style="color: #FFF; font-weight: bold;">Frete</span>
                                            <input 
                                               type="text" 
                                               style="width: 100%; color: blue; font-weight: bold; text-align: center; font-size: large;" 
                                               id="total_freteFinaliza" 
                                               name="total_freteFinaliza" 
                                               class="money2" 
                                               readonly="true" 
                                            />
                                        </div>
                                        <div class="col-md-3">
                                            <span for="total_liquido_finaliza" style="color: #FFF; font-weight: bold;">Total a Pagar</span>
                                            <input 
                                               type="text" 
                                               style="width: 100%; color: #009999; font-weight: bold; text-align: center; font-size: large;" 
                                               id="total_liquido_finaliza" 
                                               name="total_liquido_finaliza" 
                                               class="money2" 
                                               readonly="true" 
                                            />
                                        </div>
                                    </div>
        
        
                                    <p align="center"><span style="font-size:xx-large; color:#FFF">Finalizar Venda</span></p>
        
                                    <!-- Meios de Pagamento -->
        
                                    <div class="form-group row">
        
                                        <div class='col-md-12'>
        
                                            <fieldset class="border col-md-12">
                                                <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Meio de Pagamento:</strong></i></legend>
        
        
                                                <div class="row">
        
                                                    <br>
                                                    <div class="col-md-6">
        
                                                        <fieldset class="col-md-12 mt-2 mb-2" style="border-top: solid 1px #fff">
                                                            <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong>Moedas:</strong></i></legend>
        
                                                            <div class="row">
        
                                                                <div class="col-md-6">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="dinheiro" style="color: #FFF; font-weight: bold;">Dinheiro</span>
                                                                            <input 
                                                                               type="text" 
                                                                               style="width: 100%; color: green; font-weight: bold; text-align: right; font-size: large;" 
                                                                               id="dinheiro" 
                                                                               name="dinheiro" 
                                                                               class="money2" 
                                                                               autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="pix" style="color: #FFF; font-weight: bold;">Pix</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: blue; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="pix" 
                                                                                name="pix" 
                                                                                class="money2" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="cartao" style="color: #FFF; font-weight: bold;">Cartão</span>
                                                                            <input 
                                                                               type="text" 
                                                                               style="width: 100%; color: #009999; font-weight: bold; text-align: right; font-size: large;" 
                                                                               id="cartao" 
                                                                               name="cartao" 
                                                                               class="money2" 
                                                                               autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <span for="duplicata" style="color: #FFF; font-weight: bold;">Duplicata</span>
                                                                            <input 
                                                                                type="text" 
                                                                                style="width: 100%; color: red; font-weight: bold; text-align: right; font-size: large;" 
                                                                                id="duplicata" 
                                                                                name="duplicata" 
                                                                                class="money2" 
                                                                                autocomplete="off" 
                                                                            />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <button 
                                                                                type="button" 
                                                                                style="width: 100%;" 
                                                                                class="btn btn-sm btn-primary" 
                                                                                id="btn-listar-contas" 
                                                                                data-toggle="modal" 
                                                                                data-target="#modal-contas-receber"
                                                                            ><i class="fas fa-plus-circle"></i>&nbsp;Parcelar Duplicata</button>
                                                                        </div>
                                                                    </div>
        
                                                                </div>
                                                                <div class="col-md-6">
                                                                     &nbsp;
                                                                </div>
        
                                                            </div>
        
                                                        </fieldset>
        
                                                    </div>
        
                                                    <div class="col-md-6">
        
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TOTAL RECEBIDO" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" name="total_recebido" id="total_recebido" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:#FFF; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
        
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" class="mt-3" style="width: 100%; background-color: black; color:#FFF; text-align: center; font-weight: bold;" value="TROCO" />
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="text" id="troco" name="troco" class="mt-3" style="width: 100%; border: none;  background-color: transparent; color:black; text-align: center; font-weight: bold; font-size: xx-large;" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
        
                                                    </div>
        
                                                </div>
        
                                            </fieldset>
                                        </div>
        
                                    </div>
                                    
                                </div>
        
                                <div class="modal-footer">
                                    
                                    <input type="hidden" name="controlePDV" id="controlePDV" />
                                    
                                    <button class="btn btn-warning" type="button" name="btnConfirmarVenda" id="btnConfirmarVenda">Finalizar Venda</button>
        
                                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Fechar</button>
        
                                </div>
                            
                            
                      

                    </div>
                </div>
        </div>

   <!-- Modal formulario contas a receber -->
        <div class="modal fade centered" id="modal-contas-receber" tabindex="-1" role="dialog" style="background-color: #003399;">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">
                    <div class="modal-header">
    
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
    
                        <p align="center"><span style="color:#FFF; font-size: x-large;">Duplicatas ( Contas a Receber )</span></p>
                        <P align="center"><input type="text" id="total_duplicata" name="total_duplicata" style="background-color: transparent; font-size: xx-large; font-weight: bold; color: #FFF; border: none; text-align: center;" readonly="true" /></P>
    
                        <div class="row">
    
                            <div class="col-md-6">
                                <div class="form-group row">
    
                                    <div class="col-md-12">
                                        <span for="centro_custo_receber" style="color: #FFF; font-weight: bold;">Conta Custo:</span>
                                        <select class="custom-select" id="centro_custo_receber" name="centro_custo_receber" style="font-weight: bold">
                                            <?php foreach ($custos as $custo) : ?>
                                                <option style="font-weight: bold" value="<?php echo $custo->cod_reduzido; ?>"><?php echo $custo->codigo . ' | ' . $custo->descricao; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
    
                                </div>
    
                                <div class="form-group row">
    
                                    <!-- Valor -->
                                    <div class="col-md-3">
                                        <span style="font-weight:bold ; color:#FFF" for="vlr-receber">Valor</span>
                                        <input type="text" id="vlr-receber" name="vlr-receber" class="money4 col-md-12" style="height: 30px;" />
                                    </div>
    
                                    <!-- Tipo -->
                                    <div class="col-md-4">
                                        <span style="font-weight:bold ; color:#FFF">Tp. Dupl.:</span>
                                        <select id="tp-crediario" name="tp-crediario" style="font-weight: bold; height: 30px;" class="col-md-12">
                                            <option style="font-weight: bold" value="Boleto">Boleto</option>
                                            <option style="font-weight: bold" value="Crediario" selected>Crediario</option>
                                            <option style="font-weight: bold" value="Pix">Pix</option>
                                            <option style="font-weight: bold" value="Transf">Transf.</option>
                                            <option style="font-weight: bold" value="Deposito">Deposito</option>
                                            <option style="font-weight: bold" value="Cheque">Cheque</option>
    
                                        </select>
                                    </div>
    
                                    <!-- Vencimento -->
                                    <div class="col-md-5">
                                        <span for="dt-vcto" style="font-weight:bold ; color:#FFF">Vencimento</span>
                                        <input id="dt-vcto" name="dt_vcto" style="font-weight: bold; height: 30px;" type="date" class="col-md-12">
                                    </div>
    
                                </div>
    
                                <div class="form-group row">
    
                                    <div class="col-md-12">
                                        <button 
                                           type="button" 
                                           id='btn-lancar-contas' 
                                           class="btn btn-primary btn-lg col-12"
                                        ><i class="fas fa-plus-circle"></i>&nbsp;Lançar</button>
    
                                    </div>
                                </div>
                                <div class="form-group row">

                                  <div class="col-12 p-3" style="border: 1px solid #fff">
                                    <div class="row">

                                        <div class="col-6">

                                            <span for="dt-vcto" style="font-weight:bold ; color:#FFF">Parcelas</span>
                                            <input 
                                              id="qtdeParcelas" 
                                              name="qtdeParcelas" 
                                              style="font-weight: bold; height: 30px;" 
                                              type="number" 
                                              class="col-12 text-center"
                                            />

                                        </div>
                                        <div class="col-6">

                                            <button 
                                                type="button" 
                                                id='btn-gerar-contas' 
                                                class="btn btn-info btn-lg col-12"
                                              ><i class="fas fa-plus-circle"></i>&nbsp;Gerar</button>
          
                                        </div>

                                    </div>
                                    
                                  </div>  
                                    
                                </div>
                                      
    
                                    <!-- botoes contas a receber-->
    
                            </div>
    
    
    
    
                            </div>
                            <div class="col-md-6">
                                <table id="receber-adicionados" style=' width: 100%; border: #00c 1px solid'>
                                    <thead>
                                        <tr>
                                            <th style="background-color: #003399; color: #fff; width: 30px;"><strong>Nº</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Valor</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 70px;"><strong>Tipo</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 100px;"><strong>Vencimento</strong></th>
                                            <th style="background-color: #003399; color: #fff; width: 30px; text-align: right"></th>
    
                                        </tr>
                                    </thead>
                                    <tbody id="receber_tabela">
    
                                    </tbody>
                                    <tfoot>
    
                                    </tfoot>
                                </table>
    
                            </div>
    
                        </div>
    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- modal Vendedor -->
        <div class="modal fade centered" id="modalVendedor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-open modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p align="center" style="font-size: 25px;"><span class="titulomodalVendedor">Finalizar Venda</span></p><br>

                            <div class="row mt-2">
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    
                                    <center>
                                    
                                    <img 
                                       src="<?php echo base_url('/public/img/garoto.png');?>"
                                       style="height:12rem"
                                    
                                    />
                                   
                                        
                                    </center>
                                    
                                    
                                    
                                </div>
                                <div class="col-sm-12 col-md-9 col-lg-9 p-3">
                                    
                                    
                                    <div style="width:100%;" class="shadow p-2">
                                        <center>
                                           <span style="font-weight: bold;color:red; font-size:16px">Importante:</span><br>  
                                          
                                        </center>

                                        <span>Confira os produtos</span><br>                                        
                                        <span>Encaminhe o Cliente ao Caixa</span>                                        
                                        
                                    </div>
                                    
                                    <br/>
                                    
                                 
                                    <span style="font-weight: bold;font-size:16px">Finalize digitando sua senha!</span><br>
                                    <input 
                                        type="password"
                                        inputmode="numeric" 
                                        pattern="[0-9]*" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large;" 
                                        id="pws-vendedor"
                                        name="pws-vendedor"
                                        autocomplete="off" 
                                    />
                                    
                                    <input 
                                        type="text" 
                                        style="width: 100%; font-weight: bold; text-align: center; font-size: large; border:none; color:red" 
                                        id="pws-status"
                                        name="pws-status"
                                        autocomplete="off" 
                                        readonly="true"
                                    />
                                    
                                    <center>
                                        
                                        <button
                                           type="button"
                                           class="btn btn-control-user btn-dark mt-2"
                                           id="btn-pws"
                                        >
                                        Localizar Vendedor    
                                        </button>
                                    
                                    </center>
                                    
                                </div>
                    
                            </div>



                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success" type="button" id="btn-pdv-success">Finalizar</button>
                            <button class="btn btn-danger" type="button" data-dismiss="modal">Voltar e Incluir outros Produtos</button>

                        </div>
                    </div>
                </div>
        </div>

        
        <div class="modal fade centered" id="modalParabens" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-open modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>

                                <div class="modal-body" id="imprimirRecibo">
                                    
                                    <p align="center" style="font-size: 36px; color:green">Parabens!!</p><br>

                                    <div class="row mt-2">
                                        <div class="col-sm-12 col-md-3 col-lg-3">
                                            
                                            <center>
                                            <?php 
                                                $avatar = base_url('/public/img/garoto.png')
                                            ;?>

                                            <?php if(isset($avatar)) :?>
                                            <img 
                                              src="<?php echo $avatar ;?>"
                                              style="height:12rem"
                                            
                                            />
                                            <?php else :?>
                                              <img 
                                              src="<?php echo base_url('/public/img/garoto.png');?>"
                                              style="height:12rem"
                                              />
                                            <?php endif;?>  
                                            </center>
                                            
                                        </div>
                                        <div class="col-sm-12 col-md-9 col-lg-9 p-3">
                                            <div style="width:100%;" class="shadow p-2" id="resultado">
                                                  <?php if($this->input->get('numfat') ) : ?>
                                                    <span style="font-weight: bold;color:blue; font-size:16px">Venda Finalizada com sucesso!</span><br>  
                                                    <span>Nº PréVenda</span><br>  
                                                    <fieldset style="border:solid 2px; width:220px; height:60px; color: blue; font-size:3rem">
                                                        <span id="num_fatResultado"></span>    
                                                    </fieldset>
                                                  <?php endif ?>
                                                  
                                                  <?php if($this->input->get('orcamento')  ) : ?>
                                                    <span style="font-weight: bold;color:blue; font-size:16px">Orcamento Finalizado com sucesso!</span><br>  
                                                    <span>Nº Orcamento</span><br>
                                                    <fieldset style="border:solid 2px; width:220px; height:60px; color: blue; font-size:3rem">
                                                      <span></span>    
                                                    </fieldset>
                                                  <?php endif ?>
                                                  
                                              
                                                <br>
                                                <span 
                                                    style="font-size:2rem;color:green;font-weight:bold"
                                                    id="vlrResultado"
                                                >
                                                </span>
                                                                                        
                                                
                                            </div>
                                            <br/>
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    
                                        <button 
                                            class="btn btn-dark"   
                                            type="button" 
                                            id="imprimirResultado" 
                                        >Imprimir
                                        </button>
                                    
                                        <button 
                                            class="btn btn-light"   
                                            type="button" 
                                            id="imprimirResultadoA4" 
                                        >Imprimir A4
                                        </button>
                                    
                                        <a 
                                           class="btn btn-success"   
                                           type="button"  
                                           id="whatsApp_Orcamento" 
                                           target="_blank"
                                        >WhatsApp
                                        </a>
                                        
                                        <button 
                                           class="btn btn-dark"   
                                           type="button"  
                                           id="imprimirOrcamento" 
                                        >Imprimir
                                        </button>
                                    
                                    <a 
                                      href="<?php  echo base_url('/BalcaoV2/imobile'); ?>" 
                                      class="btn btn-danger" 
                                      type="button" 
                                    >
                                      Fechar
                                    </a>

                                </div>
                            </div>
            </div>
        </div>


        <!-- modal Buscar Produto para Adicionar na Venda -->
        <div class="modal fade" id="modalPesqProd" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

              <div class="card-header bg-primary text-white py-1 rounded-top-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Pesquisar Produtos Cadastrados</h6>
                  <button type="button" id="btnBuscaProdutos" class="btn btn-light btn-sm text-primary fw-bold">
                      <i class="fas fa-search"></i> Buscar
                  </button>
              </div>

              <div class="modal-body">

                <div class="row">
                  <div class="col-12 col-md-6 col-lg-6 mb-2">
                    <strong>Outras Pesquisas</strong>
                    <select id="SelecttipoPesq" name="SelecttipoPesq" class="custom-select">
                        <option value="3">Descrição</option>
                        <option value="4">Cod. Fornecedor</option>
                        <option value="5">Referência</option>
                    </select>
                  </div>
                <div class="col-md-5">
                    <strong>Nome do Produto</strong>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" 
                          name="pesq_prod_descr" id="pesq_prod_descr" autocomplete="off">
                  </div>

                </div>
                <div class="table-responsive mt-3">
                  <table width="100%" cellspacing="0" id="tabela_pesq_prod" class="display">
                    <thead style="background-color: #009999; color: #fffafa">
                      <tr>
                        <th>#</th>
                        <th>Ean</th>
                        <th>Produto</th>
                        <th>Und</th>
                        <th>Est.</th>
                        <th>Varejo</th>
                        <th>Atacado</th>
                        <th class='text-center'>Ações</th>
                        <th style="display:none">Permite Desconto</th>
                        <th style='display:none'>Desconto Maximo</th>
                      </tr>
                    </thead>
                    <tbody id="dados_prod_encontrados"></tbody>
                  </table>
                </div>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
              </div>

            </div>
          </div>
        </div>


  </form>


  <?php endif; ?>
 

 <!-- modal Pesquisar Produtos Adicionados   -->
    <div class="modal fade" id="modal-listProdutos" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-2">

                <div class="divprod">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

 <!-- modal Pesquisar Clientes Cadastrados   -->
    <div class="modal fade" id="modal-buscar-clientes" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">


              <!-- CLIENTE + TOTAL -->
                <div class="row justify-content-center g-3 mb-3">
                  <div class="col-12">
                    <div class="card shadow rounded-4 bg-white card-opaque">
                      <div class="card-header bg-primary text-white py-1 rounded-top-4 d-flex justify-content-between align-items-center">
                      <h6 class="mb-0">Pesquisar Clientes Cadastrados</h6>
                    
                        <div class="d-flex gap-2">
                                <button type="button" id="btnBuscaCliente" class="btn btn-light btn-sm text-primary fw-bold">
                                    <i class="fas fa-search"></i> Buscar
                                </button>

                                <button type="button" class="btn btn-warning btn-sm fw-bold ml-2" data-dismiss="modal">
                                    <i class="fas fa-times"></i> Fechar
                                </button>
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="row g-2">
                         
                          <div class="col-12 card shadow-sm rounded-3 border-0 p-2 mb-2" style="background-color:#DBE7F3">
                            <label for="txt_nome_cliente" class="small">Nome do Cliente</label>
                            <input type="text" class="form-control form-control-user form-control-sm mt-0 mb-2" autocomplete="off" name="cliente_nome" id="modal-cliente-nome" autocomplete="off">
              
                          </div>

                          <div class="col-12 cardListagem">


                              <table width="100%" cellspacing="0" class="mt-2" id="tabela-modal-clientes-encontrados">
                                  <thead style="background-color: #009999; color: #fffafa">
                                      <tr>
                                          <th>#</th>
                                          <th>Nome do Cliente</th>
                                          <th>CPF ou CNPJ</th>
                                          <th>Cidade</th>
                                          <th>Fone</th>
                                          <th class='text-sm-right, text-center'>Ações</th>
                                      </tr>
                                  </thead>

                                  <tbody id="dados-tabela-modal-clientes-encontrados"></tbody>
                              </table>

                          </div>


                        </div>
                      </div>
                    </div>
                  </div>

                  
                <div class="modal-footer">
                    
                </div>
            </div>
        </div>
    </div>
 
 


<!-- CSS -->
<style>
  .tela-vendas {
    background: url('<?php echo base_url("public/img/fundo-vendas.jpg"); ?>') center/cover fixed no-repeat;
  }

  .card-opaque { background: rgba(255, 255, 255, 0.92); border: 0; }
  .card-topo { background: rgba(255, 255, 255, 0.98); border: 0; }
  .card-total { background: linear-gradient(180deg, #0b1220 0%, #101827 100%); color: #fff; }
  .card-produtos { background: rgba(14,82,170,0.06); border: 1px solid rgba(255,255,255,0.06); }
  .bg-gradient-produtos { background: linear-gradient(90deg, #0e52aa, #1478dc); }
  .rounded-4 { border-radius: 12px !important; }
  .btn { border-radius: 8px; min-height: 44px; }

  @media (max-width: 768px) {
    .card-topo img { max-width: 160px; }
    .card-total input { font-size: 1.8rem !important; height: 56px !important; }
    h2 { font-size: 1.25rem !important; }
  }

  @media (max-width: 480px) {
    .card-topo .d-flex { flex-direction: column !important; text-align: center; }
    .card-total input { font-size: 1.6rem !important; }
  }
</style>
