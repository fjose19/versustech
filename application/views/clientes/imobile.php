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
                        <button type="button" id="btnVoltar" class="btn btn-secondary me-2"><i class="fas fa-times"></i>&nbsp;Voltar</button>
                        <button type="button" id="btnGravar" class="btn btn-success"><i class="fas fa-save"></i>&nbsp;Gravar</button>
                        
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

                         <button type="button" class="btn btn-primary col-12 btnPesquisar">Pesquisar</button>
                            
                    </div>

                </div>
            </div>
        </div>
      </div>
    </div>
 
    <div class="card cardListagem mt-2">
            <div class="card-body text-center">

                    <table id="tblClientes" class="display table-striped" width="100%" cellspacing="0">
                        <thead style="background-color: #009999; color: #fffafa; font-size: 14px;">
                            <tr>
                                <th style=" width: 5%; height: 20px !important">Id</th>
                                <th style=" width: 15%; height: 20px !important">CPF/CNPJ</th>
                                <th style=" width: 30%; height: 20px !important">Nome do Cliente</th>
                                <th style=" width: 10%; height: 20px !important">Email</th>
                                <th class='text-sm-right, text-center' style="height: 10% !important">Ações</th>
                            </tr>
                        </thead>

                        <tbody id="d-tblClientes"></tbody>
                    </table>

            </div>  
    </div>

    <div class="acoesCliente">

             <!-- Formulário -->
            <form id="formCliente" class="p-2">

              <div class="row">
                <!-- Navegação lateral -->
                <div class="col-12 col-md-3 col-lg-2 mb-3">
                  <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                    <button class="nav-link active col-4 col-md-12" id="tab-dados" data-bs-toggle="pill" data-bs-target="#dados" type="button">
                      <i class="fas fa-user"></i><br>Dados
                    </button>
                    <button class="nav-link mt-2 col-4 col-md-12" id="tab-endereco" data-bs-toggle="pill" data-bs-target="#endereco" type="button">
                      <i class="fas fa-map-marker-alt"></i><br>Endereços
                    </button>
                    <button class="nav-link mt-2 col-4 col-md-12" id="tab-config" data-bs-toggle="pill" data-bs-target="#config" type="button">
                      <i class="fas fa-cog"></i><br>Configurações
                    </button>
                  </div>
                </div>

                <!-- Conteúdo das abas -->
                <div class="col-md-9 col-lg-10">
                  <div class="tab-content" id="v-pills-tabContent">

                    <!-- Aba 1: Dados -->
                    <div class="tab-pane fade show active" id="dados" role="tabpanel">
                       <fieldset class="p-1">
                        <div class="row">
                          <div class="col-md-6">
                            <label>Nome do Cliente</label>
                            <input type="text" name="cliente_nome" id="cliente_nome" class="form-control txtForm nome" placeholder="Digite o nome completo">

                            <label class="mt-2">Apelido</label>
                            <input type="text" name="cliente_apelido" id="cliente_apelido" class="form-control txtForm fantasia" placeholder="Apelido / Nome curto">

                            <label class="mt-2">Telefone</label>
                            <input type="number" name="cliente_fone" id="cliente_fone" class="form-control txtForm phone_with_ddd" placeholder="(xx) xxxxx-xxxx">

                            <label class="mt-2">E-mail</label>
                            <input type="email" name="cliente_email" id="cliente_email" class="form-control txtForm email" placeholder="email@exemplo.com">
                            
                            
                          
                          </div>

                          <div class="col-md-6">
                            <label>CPF / CNPJ</label>
                            <input type="number" name="cliente_cpf" id="cliente_cpf" class="form-control txtForm cnpj" placeholder="Somente Numeros">

                            <label class="mt-2">RG / IE</label>
                            <input type="number" name="cliente_rg" id="cliente_rg" class="form-control txtForm ie"  placeholder="Digite o documento">

                            <label class="mt-2">Data Nascimento / Cadastro</label>
                            <input type="date" name="cliente_dt_nascimento" id="cliente_dt_nascimento" class="form-control txtForm">

                            <label class="mt-2 cliente_est_civil">Estado Civil</label>
                            <select class="form-select cliente_est_civil txtForm" name="cliente_est_civil" id="cliente_est_civil">
                              <option>Solteiro</option>
                              <option>Casado</option>
                              <option>Divorciado</option>
                            </select>
                          </div>

                          
                        </div>

                        <div class="row filiacao">
                          <div class="col-md-6">
                            <label class="mt-2">Pai</label>
                            <input type="text" name="cliente_pai" id="cliente_pai" class="form-control txtForm" placeholder="Nome Completo do Pai">
                          
                            
                          </div>
                          <div class="col-md-6">

                            <label class="mt-2">Mãe</label>
                            <input type="text" name="cliente_mae" id="cliente_mae" class="form-control txtForm" placeholder="Nome Completo da Mãe">
                          
                          </div>
                        </div>
                       </fieldset>
                    </div>

                    <!-- Aba 2: Endereço -->
                    <div class="tab-pane fade" id="endereco" role="tabpanel">
                      <fieldset class="p-3">
                        <legend><i class="fas fa-map"></i> Endereço</legend>
                        <div class="row">
                          <div class="col-md-3">
                            <label>CEP</label>
                            <input type="number" class="form-control txtForm cep" name="cliente_cep" id="cep">
                          </div>
                          <div class="col-md-1">
                            <label>UF</label>
                            <input type="text" class="form-control txtForm uf" id="uf" name="cliente_uf">
                          </div>
                          <div class="col-md-4">
                            <label>Cidade</label>
                            <input type="text" class="form-control txtForm cidade" id="cidade" name="cliente_xmunicipio">
                            <input type="hidden" class="form-control txtForm ibge"  id="ibge" name="cliente_cmunicipio">
                          </div>
                          <div class="col-md-4">
                            <label>Bairro</label>
                            <input type="text" class="form-control txtForm bairro"  id="bairro" name="cliente_bairro">
                          </div>
                        </div>
                        <div class="row mt-3">
                          <div class="col-md-8">
                            <label>Endereço</label>
                            <input type="text" class="form-control txtForm rua" id="rua" name="cliente_endereco" >
                          </div>
                          <div class="col-md-4">
                            <label>Tipo</label>
                            <select class="form-select txtForm" name="tipo_endereco" id="tipo_endereco">
                              <option value="Residencia">Residência</option>
                              <option value="Trabalho">Trabalho</option>
                              <option value="Outros">Outros</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group row">
                           <div class="col-12 col-lg-6">
                               <label>Complemento Endereço</label>
                               <input type="text" class="form-control txtForm" id="complemento" name="cliente_endereco_compl">>
                           </div>
                           <div class="col-12 col-lg-6">
                               <label>Ponto Referência</label>
                               <input type="text" class="form-control txtForm" id="referencia" name="cliente_endereco_referencia">
                           </div>
                         </div>

                      </fieldset>
                    </div>

                    <!-- Aba 3: Configurações -->
                    <div class="tab-pane fade" id="config" role="tabpanel">
                      <fieldset class="p-3">
                        <legend><i class="fas fa-cog"></i> Configurações</legend>
                        <div class="row">
                          <div class="col-6 col-md-2 col-lg-2">
                            <label>Ativo</label>
                            <select class="form-select txtForm" name="cliente_ativo" id="cliente_ativo">
                              <option value="1">Sim</option>
                              <option value="0">Não</option>
                            </select>
                          </div>
                          <div class="col-6 col-md-7 col-lg-7">
                            <label>Motivo</label>
                            <input type="text" name="cliente_motivo_credito" id="cliente_motivo_credito" class="form-control txtForm">
                          </div>
                          <div class="col-6 col-md-3 col-lg-3">
                            <label>Crédito</label>
                            <input type="number" name="cliente_credito_liberado" id="cliente_credito_liberado" class="form-control text-center txtForm">
                          </div>
                          
                        </div>
                        <div class="row">
                          <div class="col-6 col-md-6">
                            <label>Data</label>
                            <input type="date" name="cliente_dt_credito" id="cliente_dt_credito" class="form-control txtForm">
                          </div>
                             <div class="col-6 col-lg-6">
                               <label style="color:  black">Tabela de Preço</label>
                               <select class="form-select txtForm" name="cliente_tabela_preco" id="cliente_tabela_preco">
                                   <option value="" selected></option>
                                   <option value="Varejo">Varejo</option>
                                   <option value="Atacado">Atacado</option>
                               </select>
                           </div>
                        </div>
                      </fieldset>
                    </div>

                  </div>
                </div>
              </div>

          
            </form>


    </div>
    

  </div>