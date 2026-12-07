<div class="container-lg py-5 mt-2">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card card-custom p-2">
          <div class="card-body text-center">

            <div class="row">
                <div class="col-12 col-md-8 col-lg-8">

                    <h4 class="card-title">CONTROLE DE CLIENTES</h4>
                    <p class="card-subtitle mb-4 text-muted">Gerenciamento de clientes cadastrados</p>
            
                </div>
                <div class="col-12 col-md-4 col-lg-4">

                        
                    <div class="row justify-content-center">

                        <!-- Botão principal -->
                        <button id="btnNovo" class="btn btn-primary px-4">NOVO CLIENTE</button>

                        <!-- Botões que aparecem depois -->
                        <div class="mt-3 acoesCliente" style="display: none;">
                        <button id="btnVoltar" class="btn btn-secondary me-2">Voltar</button>
                        <button id="btnGravar" class="btn btn-success">Gravar</button>
                        
                    </div>
                </div>

                </div>
            </div>


            
          </div>
        </div>
      </div>
    </div>
 
<!-- Componente de busca-->
    <div id="compBusca" class="row justify-content-center mt-2">
      <div class="col-12">
        <div class="card cardPesquisar">
          <div class="card-body text-center">
                <div class="row">
                    <div class="col-12 col-md-10 col-lg-10">

                       <input 
                          type="search" 
                          class="form-control form-control sm col-12" 
                          name="txtPesqCliente" 
                          id="txtPesqCliente" 
                          placeholder="digite Nome, Email ou CPF/CNPJ para localizar o Cliente">
                
                    </div>
                    <div class="col-12 col-md-2 col-lg-2">

                         <button type="button" class="btn btn-sm btn-primary col-12 btnPesquisar">Pesquisar</button>
                            
                    </div>

                </div>
            </div>
        </div>
      </div>
    </div>
  </div>