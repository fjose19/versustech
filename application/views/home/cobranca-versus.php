


        <?php 
        
              $pathatencao = site_url('/public/img/logos/atencao.fw.png');

              

        ;?>
        <div id="menu" class="p-5" style="overflow-y: auto;">

            <div class="py-3" style="margin-top:10%" >
              
              <div class="row">
                <div class="col-lg-5 mx-auto"> 
                    <!-- Card Principal -->
                    <div class="card border-0 shadow-sm text-center p-4 rounded-3" style="background-color: #ffffff;">
                        
                        <!-- Ícone / Imagem -->
                        <div class="mb-3">
                            <img src="<?php echo $pathatencao?>" alt="Aviso" class="img-fluid" style="max-height: 80px;">
                        </div>
                        
                        <!-- Títulos -->
                        <h2 class="h4 text-dark fw-bold mb-2">Ops! Sistema Temporariamente Inacessível.</h2>
                        <p class="text-muted mb-4" style="color:red !important">Por favor, entre em contato com nosso departamento financeiro para regularização.</p>  
                        
                        <hr class="text-muted opacity-25 my-3">
                        
                        <!-- Bloco de Pagamento -->
                        <div class="bg-light rounded-3 p-3 text-start">
                            <h6 class="text-uppercase text-secondary fw-bold small mb-3 text-center tracking-wider">
                                Dados para Pagamento
                            </h6>
                            
                            <div class="row g-2 font-monospace small">
                                <div class="col-4 text-muted fw-bold">Chave Pix:</div>
                                <div class="col-8 text-dark text-break">94 984073503</div>
                                
                                <div class="col-4 text-muted fw-bold">Titular:</div>
                                <div class="col-8 text-dark">Flávio José da Costa Souza</div>
                                
                                <div class="col-4 text-muted fw-bold">Banco:</div>
                                <div class="col-8 text-dark">Inter</div>
                            </div>
                        </div>

                    </div>
                </div> 
                <div class="col-lg-7" style="text-align:left">
                    <ul style="text-align:left">
                      <li>Sacado: <span style="font-weight:bold"><?php echo $filial_razao_social;?>:</span> &nbsp;&nbsp; <span style="font-weight:bold; color:red"><?php echo $filial_nome_fantasia?></span></li>
                      <li>Dia Vencimento: <span style="font-weight:bold"> Vence todo dia <?php echo $filial_vcto;?></span></li>
                      <li>Tipo de Chave: <span style="font-weight:bold">Filial</span></li>
                      <li>Valor: <span style="font-weight:bold"> <?php echo $filial_vlr_mensalidade;?></span></li>
                      <li>Status da Fatura: <span style="font-weight:bold; color:red"> Vencido</span></li></li>
                    </ul> 
                
                    <span>O Pagamento pode ser realizado com o QRCode ao lado.</span><br>
                    <span>O valor mensionado foi previamente acordado na contratação do sistema entre as partes</span><br>
                    <span>Após Realizar o Pagamento pelo aplicativo do seu Banco, você deve clicar no botão <strong style="color:green">Verde</strong> para comunicar o pagamento e aguardar sua liberação Automática</span><br><br>


                    <div class="row">
                          <div class="col-lg-6">
                              <fieldset>
                                  <legend>&nbsp;<i class="fa-solid fa-envelope-circle-check"></i>&nbsp;Informações de Pagamento</legend>

                                  <?php echo form_open('/', ['id' => 'form'], ['controle'=> "0"]) ;?>
                                        
                                        <div class="card shadow mb-2 py-3">
                                            <div class="card-header">
                                            <input type="text" class="form-control form-control-sm" name="titularpix" id="titularpix" style="text-transform: uppercase" placeholder="Digite o Nome do Titular da Chave PIX"/><br> 
                                            <input type="hidden" name="filial" id="filial" value="<?php echo $filial_nome_fantasia ;?>"/>
                                            <input type="hidden" name="filialCNPJ" id="filialCNPJ" value="<?php echo $filial_cnpj ;?>"/>
                                            <button type="submit" title="Informar Pagamento" class="btn  btn-success"><i class="fa-solid fa-comments-dollar"></i>&nbsp;&nbsp;Informar Pagamento</button>;
                                            </div>

                                        </div>
                                    <?php echo form_close() ;?>
                              
                              </fieldset>
            
                          </div>
                          <div class="col-lg-6">
                          <a title="Acessar o Menu Principal do Sistema" href="https://versustech.com.br" class="btn  btn-primary"><i class="fa-solid fa-right-to-bracket"></i>&nbsp;&nbsp;Acessar Sistema</a>&nbsp;<br>
                          </div>
                    </div>
                    
                    

                </div>
              </div>

            </div>
        </div>
   
