<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <!-- DataTales Example -->
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Gerar Nota Fiscal</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
            </div>
            <br>


            <input type="hidden" id="franquia" value="<?php echo $_SESSION['franquia'];?>">

            <form name="frm_nfe" id="frm_nfe">

                <div id="nfe_dados_cliente">

                    <div class="form-group row">

                        <div class="col-md-2">
                            <span for="nfe_tipo"><strong>Tipo da Nota</strong></span>
                            <select class="custom-select enter" name="nfe_tipo">
                                <option value="entrada"><strong>Entrada</strong></option>
                                <option value="saida" selected><strong>Saida</strong></option>
                            </select>

                        </div>
                        <div class="col-md-2">
                            <span for="nfe_finalidade"><strong>Finalidade da Nota</strong></span>
                            <select class="custom-select enter" name="nfe_finalidade" id="nfe_finalidade">
                                <option value="devolucao"><strong>Devolução</strong></option>
                                <option value="venda" selected><strong>Venda</strong></option>
                                <option value="outros"><strong>Outros</strong></option>
                            </select>

                        </div>
                        <div class="col-md-2">
                            <span for="nfe_tipo_operacao"><strong>Tipo Operação</strong></span>
                            <select class="custom-select enter" name="nfe_tipo_operacao">
                                <option value="interna" selected><strong>Dentro do Estado</strong></option>
                                <option value="interestatual"><strong>Fora do Estado</strong></option>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-success" style="width: 100%; " title="Adicionar Produtos da Nota Fiscal" id="btn-add-prod-nfe"><i class="fas fa-forward"></i>&nbsp; Prosseguir</button>
                        </div>


                    </div>

                    <div class="form-group row">

                        <div class="col-md-5">
                            <fieldset style="border-top: 1px solid #009999">
                                <legend class="font-small" style="color:  black"><i class="fas fa-map-marker-alt">&nbsp;<strong>Dados do Destinatário</strong></i></legend>

                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="text" class="mt-2 txt enter buscar-cliente-cpf" id="txt" style="width: 100%; border:none" value="CPF/CNPJ">
                                        <input type="text" class="mt-2 txt enter" id="txt" style="width: 100%; border:none" value="RG/Insc. Estadual">    
                                        <input type="text" class="mt-2 txt enter" id="txt" style="width: 100%; border:none" value="Cliente/Destinatário">
                                    </div>
                                    <div class="col-md-8">
                                        <input type="hidden" class="mt-1" name="cliente_id" id="cliente_id" style="width: 100%;" value="<?php echo set_value('cliente_id'); ?>">
                                        <input type="text" class="mt-1 dados_dest enter buscar-cliente-cpf" name="cliente_cpf_cnpj" id="cliente_cpf_cnpj" style="width: 50%;" value="<?php echo set_value('cliente_cpf_cnpj'); ?>" autocomplete="off">
                                        <input type="text" class="mt-1 dados_dest enter" name="cliente_rg_ie" id="cliente_rg_ie" style="width: 50%;" value="<?php echo set_value('cliente_rg_ie'); ?>" autocomplete="off">
                                        <input type="text" class="mt-1 dados_dest enter" name="cliente_nome" id="cliente_nome" style="width: 100%;" value="<?php echo set_value('cliente_nome'); ?>" autocomplete="off">
                                    </div>


                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <br>
                                        <button type="button" class="btn col-md-12 btn-primary" id="btn-buscar-cliente-nfe">Adicionar Cliente/Destinatário Cadastrado</button>

                                    </div>


                                </div>


                            </fieldset>

                        </div>

                        <div class="col-md-7">

                            <fieldset class="border p-2">

                                <legend class="font-small" style="color:  black"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Cliente/Destinatário</strong></i></legend>
                                <div class="form-group row">

                                    <div class="col-md-2">
                                        <span for="cliente_cep">Cep</span>
                                        <input type="text" class="cep dados_dest enter" style="width: 100%;" id="cep" name="cliente_cep" value="<?php echo set_value('cliente_cep'); ?>" autocomplete="off">
                                    </div>

                                    <div class="col-md-4">
                                        <span for="cliente_bairro"><strong>Bairro</strong></span>
                                        <input type="text" class="dados_dest enter" style="width: 100%;" id="bairro" name="cliente_bairro" value="<?php echo set_value('cliente_bairro'); ?>" autocomplete="off">
                                    </div>


                                    <div class="col-md-1">
                                        <span for="cliente_uf"><strong>UF</strong></span>
                                        <input type="text" class="uf dados_dest enter" style="width:100%;" id="uf" name="cliente_uf" value="<?php echo set_value('cliente_uf'); ?>" autocomplete="off">
                                        <?php echo form_error('cliente_uf', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>


                                    <div class="col-md-5">
                                        <span for="cliente_xmunicipio"><strong>Cidade</strong></span>
                                        <input type="text" class="cidade dados_dest enter" style="width: 100%;" id="cidade" name="cliente_xmunicipio" value="<?php echo set_value('cliente_xmunicipio'); ?>" autocomplete="off">
                                        <?php echo form_error('cliente_xmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>


                                </div>
                                <div class="form-group row">
                                    <div class="col-md-7">
                                        <span for="cliente_endereco"><strong>Endereço</strong></label>
                                            <input type="text" class="rua dados_dest enter" style="width: 100%;" id="rua" name="cliente_endereco" value="<?php echo set_value('cliente_endereco'); ?>" autocomplete="off">
                                            <?php echo form_error('cliente_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-5">
                                        <span for="cliente_cmunicipio"><strong>IBGE</strong></span>
                                        <input type="text" class="rua dados_dest enter" style="width: 100%;" id="ibge" name="cliente_cmunicipio" value="<?php echo set_value('cliente_cmunicipio'); ?>" autocomplete="off">
                                    </div>

                                </div>


                            </fieldset>

                        </div>

                    </div>

                </div>

                <div id="nfe_dados_produtos">

                    <div class="form-group row">

                        <div class="col-md-5">
                            <h3><label>Adicionar Produtos na Nota Fiscal</label></h3>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-info" id="m-add-prod-nfe" style="width: 100%; " title="Adicionar Produtos na Nota"><i class="fas fa-plus"></i>&nbsp; Adicionar Produto </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" style="width: 100%; " title="Dados do Cliente/Destinatário" id="btn-back-prod-nfe"><i class="fas fa-backward"></i>&nbsp; Voltar </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success" style="width: 100%; " title="Adicionar Frete da Nota" id="btn-add-frete-nfe"><i class="fas fa-forward"></i>&nbsp; Prosseguir</button>
                        </div>

                    </div>
                    <div class="form-group row">

                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                            <table width="100%" cellspacing="0" id="tbl-prod-nfe">
                                <thead style="background-color: #009999; color: #fffafa">
                                    <tr>
                                        <th>Ln</th>
                                        <th>Codigo</th>
                                        <th>Descricao</th>
                                        <th>Und</th>
                                        <th>Preco</th>
                                        <th>Qtde</th>
                                        <th>Total</th>
                                        <th>Desc.</th>
                                        <th>Base Calc.</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>

                                <tbody id="dados-tbl-prod-nfe"></tbody>
                            </table>
                        </div>


                    </div>


                </div>

                <div id="nfe_dados_frente">

                    <div class="form-group row">

                        <div class="col-md-5">
                            <h3><label>Dados Frete da Nota Fiscal</label></h3>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" style="width: 100%; " title="Voltar Dados Produtos da NFe" id="btn-back-frete-nfe"><i class="fas fa-backward"></i>&nbsp; Voltar </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success" style="width: 100%; " title="Adicionar Frete da Nota" id="btn-add-complementos-nfe"><i class="fas fa-forward"></i>&nbsp; Prosseguir</button>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <select class="custom-select enter" name="nfe_tipo_frete">
                                <option value="emitente"><strong>Emitente</strong></option>
                                <option value="destinatario"><strong>Destinatário</strong></option>
                                <option value="sem_frete" selected><strong>Sem Frente</strong></option>
                                <option value="terceiros"><strong>Terceiros</strong></option>
                            </select>
                        </div>
                    </div>


                    <div id="dados_transporte" class="mt-2">

                        <div class="row">

                            <div class="col-md-2">
                                <span for="nfe_transp_cnpj">CPF/CNPJ
                                    <input type="text" class="enter" id="nfe_transp_cnpj" name="nfe_transp_cnpj" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-2">
                                <span for="nfe_transp_ie">Insc. Estadual
                                    <input type="text" class="enter" id="nfe_trans_ie" name="nfe_trans_ie" style="width: 100%; text-align: center;"></span><br>
                            </div>
                            <div class="col-md-5">
                                <span for="nfe_transp_nome">Razão Social Empresa de Transporte
                                    <input type="text" class="enter" id="nfe_transp_nome" name="nfe_transp_nome" style="width: 100%; text-align: center;">
                                </span>
                            </div>
                            <div class="col-md-1">
                                <span for="nfe_transp_uf">UF
                                    <input type="text" class="enter" id="nfe_transp_uf" name="nfe_transp_uf" style="width: 100%; text-align: center;">
                                </span>
                            </div>
                            <div class="col-md-2">
                                <span for="nfe_transp_cidade">Cidade
                                    <input type="text" class="enter" id="nfe_transp_cidade" name="nfe_transp_cidade" style="width: 100%; text-align: center;">
                                </span>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-4">
                                <span for="nfe_transp_endereco">Endereço
                                    <input type="text" class="enter" id="nfe_transp_endereco" name="nfe_transp_endereco" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-2">
                                <span for="nfe_transp_antt">codigo ANTT
                                    <input type="text" class="enter" id="nfe_transp_antt" name="nfe_transp_antt" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-2">
                                <span for="nfe_transp_placa_veiculo">Placa Veiculo
                                    <input type="text" class="enter" id="nfe_transp_placa_veiculo" name="nfe_transp_placa_veiculo" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-1">
                                <span for="nfe_transp_uf_veiculo">UF Veiculo
                                    <input type="text" class="enter" id="nfe_transp_uf_veiculo" name="nfe_transp_uf_veiculo" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-1">
                                <span for="nfe_qtde_volumes">Qtde. Itens
                                    <input type="text" class="required_frete enter" id="nfe_qtde_volumes" name="nfe_qtde_volumes" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-2">
                                <span for="nfe_especie">Espécie
                                    <input type="text" class="required_frete enter" id="nfe_especie" name="nfe_especie" style="width: 100%; text-align: center;" value="Volumes"></span><br>

                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-2">
                                <span for="nfe_preso_bruto">Peso Bruto
                                    <input type="text" id="nfe_peso_bruto" class="required_frete enter" name="nfe_peso_bruto" style="width: 100%; text-align: center;"></span><br>

                            </div>
                            <div class="col-md-2">
                                <span for="nfe_preso_liquido">Peso Liquido
                                    <input type="text" id="nfe_peso_liquido" class="required_frete enter" name="nfe_peso_liquido" style="width: 100%; text-align: center;"></span><br>

                            </div>
                        </div>


                    </div>

                </div>

                <div id="nfe_dados_complementares_nfe">

                    <div class="form-group row">

                        <div class="col-md-5">
                            <h3><label>Resumos da Nota</label></h3><br>
                                      
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" style="width: 100%; " title="Voltar Dados Frete/Transportadora da NFe" id="btn-back-complementares-nfe"><i class="fas fa-backward"></i>&nbsp; Voltar </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success" style="width: 100%; " title="Transmitir Nota Fiscal para a SEFAZ" id="btn-finalizar-nfe"><i class="fas fa-forward"></i>&nbsp; Finalizar</button>
                        </div>

                    </div>
                    
                     <div class="form-group row">

                        <div class="col-md-6">
                            <label>Mensagens Complementares</label><br>
                            <select class="custom-select enter" name="select_nfe_msg" id="select_nfe_msg">
                                <option value=""></option>
                                <?php foreach($msg as $lnMsg) :?>
                                    <option value="<?php echo $lnMsg->msg . '|' . $lnMsg->aliquota ;?>"><strong><?php echo $lnMsg->msg ;?></strong></option>
                                <?php endforeach ;?>        
                            </select>
                                      
                        </div>

                        <div class="col-md-6 mt-2">
                          <span for="refNFe">Chave NFe Devolução
                              <input 
                                  type="text" 
                                  id="refNFe" 
                                  name="refNFe" 
                                  class="enter" 
                                  style="width: 100%; text-align: center; background-color: #C0C0C0" 
                              >
                          </span>
                        </div>
                        
                    </div>

                    <div class="form-group row">
                        <div class="col-md-6">



                            <div class="form-group row">

                                <div class="col-md-3">
                                    <span for="nfe_resumo_num_nfe">Num. NFe
                                        <input 
                                            type="text" 
                                            id="nfe_resumo_num_nfe" 
                                            name="nfe_resumo_num_nfe" 
                                            class="enter" 
                                            style="width: 100%; text-align: center; background-color: #C0C0C0" 
                                            
                                        >
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span for="nfe_resumo_vlr_produtos">Total Produtos
                                        <input 
                                            type="text" 
                                            id="nfe_resumo_vlr_produtos" 
                                            name="nfe_resumo_vlr_produtos" 
                                            class="money2 enter" 
                                            style="width: 100%; text-align: center;"
                                        >
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span for="nfe_resumo_desc_nfe">Descontos
                                        <input
                                            type="text" 
                                            id="nfe_resumo_desc_nfe" 
                                            name="nfe_resumo_desc_nfe" 
                                            class="money2 enter" 
                                            style="width: 100%; text-align: center;"
                                        >
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span for="nfe_resumo_vlr_nfe">Total NFe
                                        <input 
                                           type="text" 
                                           id="nfe_resumo_vlr_nfe" 
                                           name="nfe_resumo_vlr_nfe" 
                                           class="money2 enter" 
                                           style="width: 100%; text-align: center;"
                                        >
                                    </span>
                                </div>

                            </div>

                            <div class="fom-group row">
                                <div class="col-md-12">
                                    <span for="nfe_dados_fiscais">Complementos Fiscais<br>
                                        <textarea name="nfe_dados_fiscais" id="nfe_dados_fiscais" rows="5" cols="75"></textarea>
                                    </span>
                                </div>
                            </div>


                        </div>

                        <div class="col-md-6 require_pgto">


                            <div class="row">

                                <div class="col-md-6">
                                    <span for="nfe_natureza_operacao">Natureza Operação
                                        <input type="text" id="nfe_natureza_operacao" name="nfe_natureza_operacao" class="txt_fiscal enter" style="width: 100%; text-align: center; text-transform: uppercase;">
                                    </span>
                                </div>


                                <div class="col-md-6">
                                    <span for="nfe_meio_pgto">Meios de Pagamento
                                        <select class="custom-select enter" name="nfe_meio_pgto">
                                            <option value="avista"><strong>Pagamento a Vista</strong></option>
                                            <option value="aprazo"><strong>Pagamento a Prazo</strong></option>
                                            <option value="outros"><strong>Outros</strong></option>
                                        </select>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-5 mt-2">
                                    <span for="nfe_add_moeda_pgto">Moeda Pagamento
                                        <select class="custom-select enter" name="nfe_add_moeda_pgto" id="nfe_add_moeda_pgto">
                                            <option value="dinheiro"><strong>Dinheiro</strong></option>
                                            <option value="cheque"><strong>Cheque</strong></option>
                                            <option value="cartao_credito"><strong>Cartão Crédito</strong></option>
                                            <option value="cartao_debito"><strong>Cartão Debito</strong></option>
                                            <option value="credito_loja"><strong>Crédito Loja</strong></option>
                                            <option value="vale_alimentacao"><strong>Vale Alimentação</strong></option>
                                            <option value="vale_refeicao"><strong>Vale Refeição</strong></option>
                                            <option value="vale_presente"><strong>Vale Presente</strong></option>
                                            <option value="vale_combustivel"><strong>Vale Combustivel</strong></option>
                                            <option value="boleto_bancario"><strong>Boleto Bancário</strong></option>
                                            <option value="pix"><strong>Pix</strong></option>
                                            <option value="transferencia"><strong>Transferência Bancária</strong></option>
                                            <option value="fidelidade_cashback"><strong>Fidelidade/Cashback</strong></option>
                                            <option value="sem_pagamentos"><strong>Sem Pagamentos</strong></option>
                                            <option value="outros"><strong>Outros</strong></option>
                                        </select>

                                    </span>

                                </div>
                                <div class="col-md-3 mt-2">
                                    <span for="nfe_add_moeda_vlr">Valor
                                        <input type="text" id="nfe_add_moeda_vlr" name="nfe_add_moeda_vlr" class="money2 enter" style="width: 100%; text-align: center;">
                                    </span>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <button type="button" id="nfe_add_moeda_btn" name="nfe_add_moeda_btn" class="btn btn-info btn-sm mt-2" style="width: 100%; text-align: center;">Adicionar</button>
                                </div>

                            </div>

                            <div class="form-group row">

                                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                                    <table width="100%" cellspacing="0" id="tbl-nfe-moeda">
                                        <thead style="background-color: #009999; color: #fffafa">
                                            <tr>
                                                <th style="display: none;">#</th>
                                                <th style="display: none;">#</th>
                                                <th>Moeda</th>
                                                <th>Valor</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>

                                        <tbody id="dados-tbl-nfe-moedas"></tbody>
                                    </table>
                                </div>


                            </div>

                        </div>

                    </div>

                </div>

                <div id="lista_pgto"></div>
                <div id="lista_produtos_nfe"></div>


            </form>
        </div>



        <div id="pesq-add-prod-nfe">

            <div class="form-group row">

                <div class="col-md-4">
                    <h3>Pesquisar Produtos&nbsp;&nbsp;<i class="fas fa-arrow-right"></i></h3>

                </div>
                <div class="col-md-8" style="margin-left: -5">

                    <div class="row">
                        <div class="col-md-10">
                            <input type="text" class="form-control  form-control-user mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dados_pesquisa" id="dados_pesquisa">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success centered mt-1" id="btn-buscar-prod"><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar</button>
                        </div>

                    </div>

                </div>


            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaProdutos">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>#</th>
                            <th>Ean</th>
                            <th>Descrição</th>
                            <th>Qtde</th>
                            <th>P.Vista</th>
                            <th>P.Prazo</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadosTabelaProdutos">


                    </tbody>
                </table>
            </div>




        </div>




        <!-- modal Adicionar produtos   -->
        <div class="modal fade centered" id="modal-add-prod-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                    <p align="Center"><strong style="font-size: x-large; color: #fffafa">Adicionar Produtos na Nota Fiscal</strong></p>

                    <div id="prod-add-nfe">

                        <fieldset style="border: 1px solid #fffafa; width: 98%;" class="p-2 ml-2">

                            <div class="row">

                                <div class="col-md-6">
                                    <fieldset style="border: 1px solid #fffafa; width: 100%;" class="p-2">
                                        <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Produto Selecionado</strong></i></legend>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_id" style="color: #fffafa;">Código</span>
                                                <input type="text" class="txt_fiscal" id="detalhe_prod_id" style="width: 100%; text-align: center;">
                                            </div>
                                            <div class="col-md-6">
                                                <span for="detalhe_prod_ean" style="color: #fffafa;">Código Barras</span>
                                                <input type="text" class="txt_fiscal" id="detalhe_prod_ean" style="width: 100%; text-align: center;"><br>
                                            </div>
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_und" style="color: #fffafa;">UND</span>
                                                <input type="text" class="txt_fiscal" id="detalhe_prod_und" style="width: 100%; text-align: center;"><br>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <span for="detalhe_prod_descr" style="color: #fffafa;">Descricao</span>
                                                <input type="text" class="txt_fiscal" id="detalhe_prod_descr" style="width: 100%;"><br>

                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_preco_vv" style="color: #fffafa;">Preço</span>
                                                <input type="text" class="txt_fiscal money2" id="detalhe_prod_preco_vv" style="width: 100%; text-align: right;">
                                            </div>
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_qtde" style="color: #fffafa;">Qtde.</span>
                                                <input type="text" class="txt_fiscal money5" id="detalhe_prod_qtde" style="width: 100%; text-align: center;"><br>
                                            </div>
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_total" style="color: #fffafa;">Total</span>
                                                <input type="text" class="txt_fiscal money2" id="detalhe_prod_total" style="width: 100%; text-align: right;" readonly="true"><br>
                                            </div>
                                            <div class="col-md-3">
                                                <span for="detalhe_prod_desconto" style="color: #fffafa;">Desconto</span>
                                                <input type="text" class="txt_fiscal money2" id="detalhe_prod_desconto" style="width: 100%; text-align: center;"><br>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">

                                                <fieldset style="border: 1px solid #fffafa; width: 100%;" class="p-2">
                                                    <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Total Liquido</strong></i></legend>

                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <span for="detalhe_prod_peso_bruto" style="color: #fffafa;">Total</span>
                                                            <input type="text" id="detalhe_prod_preco_total" class="txt_fiscal money_nfe" style="width: 100%; text-align: center;">
                                                        </div>
                                                    </div>



                                                </fieldset>

                                            </div>
                                            <div class="col-md-6">
                                                <fieldset style="border: 1px solid #fffafa; width: 100%;" class="p-2">
                                                    <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Pesos</strong></i></legend>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span for="detalhe_prod_peso_bruto" style="color: #fffafa;">Bruto</span>
                                                            <input type="text" class="txt_fiscal money_nfe" id="detalhe_prod_peso_bruto" style="width: 100%; text-align: right;"><br>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span for="detalhe_prod_peso_liquido" style="color: #fffafa;">Liquido</span>
                                                            <input type="text" class="txt_fiscal money_nfe" id="detalhe_prod_peso_liquido" style="width: 100%; text-align: right;"><br>
                                                        </div>
                                                    </div>



                                                </fieldset>

                                            </div>

                                        </div>


                                        <button type="button" class="col-md-12 btn btn-success" style="margin-top: 2%;" id="btn-gravar-prod-nfe"><strong>Gravar Produto</strong></button>


                                    </fieldset>


                                </div>

                                <div class="col-md-6">

                                    <div class="form-group row">

                                        <fieldset style="border: 1px solid #fffafa; width: 100%; margin-left: -2%" class="p-2">
                                            <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Dados Fiscais</strong></i></legend>

                                            <div class="row">
                                                <div class="col-md-3">
                                                    <span for="detalhe_prod_cfop" style="color: #fffafa;">CFOP</span>
                                                    <input type="text" class="txt_fiscal" id="detalhe_prod_cfop" style="width: 100%">
                                                </div>
                                                <div class="col-md-4">
                                                    <span for="detalhe_prod_ncm" style="color: #fffafa;">NCM</span>
                                                    <input type="text" class="txt_fiscal require_ncm" id="detalhe_prod_ncm" style="width: 100%"><br>
                                                </div>
                                                <div class="col-md-5">
                                                    <span for="detalhe_prod_und" style="color: #fffafa;">Tipo ICMS</span>
                                                    <select class="custom-select" name="detalhe_prod_tipo_icms" id="detalhe_prod_tipo_icms">
                                                        <option value="Tributado"><strong>Tributado</strong></option>
                                                        <option value="Substituicao"><strong>Substituição</strong></option>
                                                    </select>
                                                </div>
                                            </div>


                                            <input type="text" class="mt-2 txt_fiscal" id="prod_fiscal_cst_icms" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2" style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="CST-Icms">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_aliq_icms" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2" style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="% Icms">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_vlr_icms" style="width: 80px; border:none; text-align: right;"> <br>


                                            <input type="text" class="mt-2 txt_fiscal" id="prod_fiscal_cst_ipi" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2" style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="CST-Ipi">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_aliq_ipi" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2 " style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="% Ipi">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_vlr_ipi" style="width: 80px; border:none; text-align: right;"> <br>

                                            <input type="text" class="mt-2 txt_fiscal " id="prod_fiscal_cst_cofins" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2 " style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="CST-Cofins">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_aliq_cofins" style="width: 50px; border:none; text-align: center;">
                                            <input type="text" class="mt-2 " style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="% Cofins">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_vlr_cofins" style="width: 80px; border:none; text-align: right;"> <br>

                                            <input type="text" class="mt-2 txt_fiscal " id="prod_fiscal_cst_pis" style="width: 50px; border:none">
                                            <input type="text" class="mt-2" style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="CST-Pis">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_aliq_pis" style="width: 50px; border:none">
                                            <input type="text" class="mt-2" style="width: 70px; border:none; background-color: transparent; color:#fffafa" value="% Pis">

                                            <input type="text" class="mt-2 txt_fiscal ml-2" id="prod_fiscal_vlr_pis" style="width: 80px; border:none; text-align: right;"> <br>


                                        </fieldset>
                                    </div>

                                    <div class="form-group row">

                                        <fieldset style="border: 1px solid #fffafa; width: 100%; margin-left: -2%" class="p-2">
                                            <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Lei Transparência Fiscal</strong></i></legend>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <span for="detalhe_prod_ibptax_municipal" style="color: #fffafa;">Imposto Municipal</span>
                                                    <input type="text" class="txt_fiscal money2" id="detalhe_prod_ibptax_municipal" style="width: 100%; text-align: center;">
                                                </div>
                                                <div class="col-md-4">
                                                    <span for="detalhe_prod_ibptax_estadual" style="color: #fffafa;">Imposto Estadual</span>
                                                    <input type="text" class="txt_fiscal money2" id="detalhe_prod_ibptax_estadual" style="width: 100%; text-align: center;"><br>
                                                </div>
                                                <div class="col-md-4">
                                                    <span for="detalhe_prod_ibptax_federal" style="color: #fffafa;">Imposto Federal</span>
                                                    <input type="text" class="txt_fiscal money2" id="detalhe_prod_ibptax_federal" style="width: 100%; text-align: center;"><br>
                                                </div>

                                            </div>

                                        </fieldset>
                                    </div>


                                </div>

                            </div>

                            <div class="form-group row">

                                <fieldset style="border: 1px solid #fffafa; width: 98%; margin-left:1%" class="p-2">
                                    <legend class="font-small" style="color: #fffafa"><i class="fas fa-map-marker-alt">&nbsp;<strong>Informações Adicionais</strong></i></legend>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="text" id="detalhe_prod_info_adicionais" class="txt_fiscal" name="detalhe_prod_info_adicionais" style="width: 100%;">
                                        </div>
                                    </div>

                                </fieldset>
                            </div>



                        </fieldset>



                    </div>

                    <br>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('meiospgto'); ?>">Fechar</button>

                    </div>
                </div>
            </div>
        </div>



        <!-- modal Pesquisar Clientes Cadastrados   -->
        <div class="modal fade" id="modal-buscar-clientes-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <p align="Center"><strong style="font-size: x-large">Pesquisar Clientes Cadastrados</strong></p>

                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                        <table width="100%" cellspacing="0" class="dataTable" id="tabela-modal-clientes-encontrados">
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

                            <tbody id="dados-tabela-modal-clientes-encontrados">

                                <?php foreach ($clientes as $cliente) : ?>
                                    <tr>
                                        <td style='width: 5px;' class='ch_cliente_encontrado' name='cliente_id[]' value="<?php echo $cliente->cliente_id; ?>"><?php echo $cliente->cliente_id; ?></td>
                                        <td style='width: 200px;' class='cliente_nome' name='cliente_nome[]' data-name=" <?php echo $cliente->cliente_nome; ?>"><?php echo $cliente->cliente_nome; ?></td>
                                        <td style='width: 10px;' class='cliente_cpf_cnpj' name='cliente_cpf_cnpj[]' value="<?php echo $cliente->cliente_cpf_cnpj; ?>"><?php echo $cliente->cliente_cpf_cnpj; ?></td>
                                        <td style='width: 20px;' class='cliente_xmunicipio' name='cliente_xmunicipio[]' value="<?php echo $cliente->cliente_xmunicipio; ?>"><?php echo $cliente->cliente_xmunicipio; ?></td>
                                        <td style='width: 100px;' class='cliente_fone' name='cliente_fone[]' value="<?php echo $cliente->cliente_fone; ?>"><?php echo $cliente->cliente_fone; ?></td>

                                        <td style='width: 5px; text-align: center;'>
                                            <button title='Adicionar Cliente a Nota fiscal' class='btn-pesq-add-cliente-nfe btn btn-sm btn-success' value="<?php echo $cliente->cliente_id; ?>"><i class='fas fa-plus-circle'></i></button>
                                        </td>

                                    </tr>


                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                    </div>
                </div>
            </div>
        </div>
      
        
        <!-- modal Certificado   -->
        <div class="modal fade" id="certificateModal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <p align="Center"><strong style="font-size: x-large">Selecionar Certificado!</strong></p>

                        
                        <select id="certificateSelect" class="form-control"></select>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                    </div>
                </div>
            </div>
        </div>


    </div>
</div>