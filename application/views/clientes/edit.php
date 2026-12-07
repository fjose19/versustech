<div class="container">
    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">
            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <form class="user" method="POST" action="<?php echo base_url('clientes/edit/'.$cliente_id); ?>" id="form-edit-cliente" name="form_add" enctype="multipart/form-data" accept-charset="utf-8" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 100%">

                    <input type="hidden" id="cliente_id" name="cliente_id" value="<?php echo $cliente->cliente_id ;?>" />


                    <div style="text-align: center; border-bottom: 2px solid #009999; margin-bottom: 2%">
                        <strong style=" font-size: x-large">CONTROLE DE CLIENTES</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('clientes'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <button type="buttom" id="btn-edit-clientes" class="btn btn-sm btn-success mb-3"><i class="fas fa-plus-circle"></i>&nbsp;&nbsp;Gravar</button>&nbsp;
                    </div>


                    <div class="form-group row col-md-12  mt-3">

                        <div class="col-md-2  nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical" style="height: 250px">
                            <a title="Dados Cliente " class="nav-link active btn btn-info" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-user-friends"></i><br>Dados Cliente</strong></a> <br>
                            <a title="Endereços do Cliente" class="nav-link btn btn-info" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false" aria-label="center" style="height: 70px; width: 100%;"><strong style="text-align: center"><i class="fas fa-map-marker-alt"></i><br>Endereços</strong></a> <br>
                            <a title="Configurações" class="nav-link btn btn-info" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false" style="height: 70px; width: 100%; text-align: center "><strong style="text-align: center"><i class="fas fa-business-time"></i><br>Configurações</strong></a>
                        </div>

                        <div class="col-md-10 ml-0">

                            <div class="tab-content" id="v-pills-tabContent">

                                <!-- dados do cliente-->
                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">

                                    <div class="form-group row">

                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/cadastros/cliente.fw.png') ?>" style="height: 100%">
                                        </div>

                                        <div class="row col-md-11 ml-2" style="border: #009999 1px solid;">

                                            <div class="col-md-8">
                                                <div class="custom-control custom-radio custom-control-inline mt-2">
                                                    <input type="radio" id="pessoa_fisica" name="cliente_tipo" class="custom-control-input" value="1"  <?php echo ($cliente->cliente_tipo == "1" ? 'checked' : ''); ?>>
                                                    <label class="custom-control-label pt-1" for="pessoa_fisica" style="color: black  "><strong>Pessoa física</strong></label>
                                                </div>
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="pessoa_juridica" name="cliente_tipo" class="custom-control-input" value="2" <?php echo ($cliente->cliente_tipo == "2" ? 'checked' : ''); ?>>
                                                    <label class="custom-control-label pt-1" for="pessoa_juridica" style="color:  black"><strong>Pessoa jurídica</strong></label>
                                                </div>
                                                <br>
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="pessoa_fisica">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Nome do Cliente">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Apelido do Cliente">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Data Nascimento">
                                                            </div>
                                                            <div class="pessoa_juridica">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Nome Empresarial">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Nome Fantasia">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Data Cadastro">
                                                            </div>
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="Celular">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="Telefone">
                                                            <div class="pessoa_fisica">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Nome do Pai">
                                                                <input type="text" class="mt-2" style="width: 100%; border:none" value="Nome da Mãe">
                                                            </div>
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="Email">


                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control form-control-user mt-1" name="cliente_nome" style="width: 100%;" value="<?php echo $cliente->cliente_nome ;?>">
                                                            <input type="text" class="form-control form-control-user mt-1" name="cliente_apelido" style="width: 100%;" value="<?php echo $cliente->cliente_apelido ;?>">
                                                            <input type="date" class="form-control form-control-user mt-1" name="cliente_dt_nascimento" style="width: 50%;" value="<?php echo $cliente->cliente_dt_nascimento ; ?>">
                                                            <input type="text" class="form-control form-control-user mt-1 phone_with_ddd" name="cliente_fone" style="width: 50%;" value="<?php echo $cliente->cliente_fone ; ?>">
                                                            <input type="text" class="form-control form-control-user mt-1 phone_with_ddd" name="cliente_fone2" style="width: 50%;" value="<?php echo $cliente->cliente_fone2 ;?>">
                                                            <div class="pessoa_fisica">
                                                                <input type="text" class="form-control form-control-user mt-1" name="cliente_pai" value="<?php echo $cliente->cliente_pai ; ?>">
                                                                <input type="text" class="form-control form-control-user mt-1" name="cliente_mae" value="<?php echo $cliente->cliente_mae ; ?>">
                                                            </div>
                                                            <input type="email" class="form-control form-control-user mt-1" name="cliente_email" value="<?php echo $cliente->cliente_email ;?>">
                                                        </div>


                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-4"><br><br>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="pessoa_fisica">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="CPF">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="RG">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="Civil">
                                                        </div>
                                                        <div class="pessoa_juridica">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="CNPJ">
                                                            <input type="text" class="mt-2" style="width: 100%; border:none" value="IE">
                                                        </div>

                                                    </div>
                                                    <div class="col-md-9">

                                                        <div class="pessoa_fisica">
                                                            <input type="text" class="form-control form-control-user cpf" name="cliente_cpf" value="<?php echo $cliente->cliente_cpf_cnpj ;?>">
                                                            <input type="text" class="form-control form-control-user mt-1" name="cliente_rg" value="<?php echo $cliente->cliente_rg_ie ;?>">

                                                            <select class="custom-select mt-1" name="cliente_est_civil">
                                                                <option value="Casado" <?php echo ($cliente->cliente_est_civil == "Casado" ? 'selected' : ''); ?>>Casado</option>
                                                                <option value="Solteiro" <?php echo ($cliente->cliente_est_civil == "Solteiro" ? 'selected' : ''); ?>>Solteiro</option>
                                                                <option value="União Estável" <?php echo ($cliente->cliente_est_civil == "União Estável" ? 'selected' : ''); ?>>União Estável</option>
                                                                <option value="Divorciado" <?php echo ($cliente->cliente_est_civil == "Divorciado" ? 'selected' : ''); ?>>Divorciado</option>
                                                                <option value="Outros" <?php echo ($cliente->cliente_est_civil == "Outros" ? 'selected' : ''); ?>>Outros</option>
                                                            </select>

                                                        </div>

                                                        <div class="pessoa_juridica">
                                                            <input type="text" class="form-control form-control-user cnpj" name="cliente_cnpj" value="<?php echo $cliente->cliente_cpf_cnpj ; ?>">
                                                            <input type="text" class="form-control form-control-user mt-1" name="cliente_ie" value="<?php echo $cliente->cliente_rg_ie ; ?>">

                                                        </div>


                                                    </div>

                                                </div>




                                            </div>


                                        </div>



                                    </div>

                                </div>

                                <!-- tela endereços do cliente -->
                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">

                                    <div class="form-group row">
                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/cadastros/enderecos.fw.png') ?>" style="height: 100%">
                                        </div>
                                        <div class="col-md-11">

                                            <fieldset class="border p-2">

                                                <legend class="font-small" style="color:  black"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Cliente</strong></i></legend>
                                                <div class="form-group row">

                                                    <div class="col-md-2">
                                                        <label>Cep</label>
                                                        <input type="text" class="form-control form-control-user cep" id="cep" name="cliente_cep" value="<?php echo set_value('cliente_cep'); ?>">
                                                        <?php echo form_error('cliente_cep', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    

                                                    <div class="col-md-1">
                                                        <label><strong>Estado</strong></label>
                                                        <input type="text" class="form-control form-control-user uf" id="uf" name="cliente_uf" value="<?php echo set_value('cliente_uf'); ?>">
                                                        <?php echo form_error('cliente_uf', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label><strong>Cidade</strong></label>
                                                        <input type="text" class="form-control form-control-user cidade" id="cidade" name="cliente_xmunicipio" value="<?php echo set_value('cliente_xmunicipio'); ?>">
                                                        <?php echo form_error('cliente_xmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-5">
                                                        <label><strong>Bairro</strong></label>
                                                        <input type="text" class="form-control form-control-user" id="bairro" name="cliente_bairro" value="<?php echo set_value('cliente_bairro'); ?>">
                                                        <?php echo form_error('cliente_bairro', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-md-7">
                                                        <label><strong>Endereço</strong></label>
                                                        <input type="text" class="form-control form-control-user rua" id="rua" name="cliente_endereco" value="<?php echo set_value('cliente_endereco'); ?>">
                                                        <?php echo form_error('cliente_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label><strong>IBGE</strong></label>
                                                        <input type="text" class="form-control form-control-user rua" id="ibge" name="cliente_cmunicipio" value="<?php echo set_value('cliente_cmunicipio'); ?>">
                                                        <?php echo form_error('cliente_cmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label><strong>Tipo Endereço</strong></label>
                                                        <select class="custom-select" name="tipo_endereco" id="tipo_endereco">
                                                            <option value="Residencia">Residencia</option>
                                                            <option value="Trabalho">Trabalho</option>
                                                            <option value="Outros">Outros</option>
                                                        </select>

                                                    </div>

                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-md-4">
                                                        <label><strong>Complemento Endereço</strong></label>
                                                        <input type="text" class="form-control form-control-user rua" id="complemento" name="complemento" value="<?php echo set_value('complemento'); ?>">
                                                        <?php echo form_error('cliente_cmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label><strong>Ponto Referência</strong></label>
                                                        <input type="text" class="form-control form-control-user rua" id="referencia" name="referencia" value="<?php echo set_value('referencia'); ?>">
                                                        <?php echo form_error('cliente_cmunicipio', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                    <div class="col-md-3">

                                                        <a href="javascript(void)" id="link-add-endereco" style="color: green"><i class="fas fa-street-view"></i>&nbsp;Adicionar Endereço</a><br>
                                                        <a href="javascript(void)" id="link-view-endereco" style="color: blue"><i class="fas fa-street-view"></i>&nbsp;Visualizar Endereço</a>

                                                    </div>
                                                </div>

                                            </fieldset>

                                        </div>
                                    </div>

                                </div>

                                <!-- Tela configurações do cliente -->
                                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                                    <div class="form-group row">
                                        <div style=" height: 250px">
                                            <img src="<?php echo base_url('public/img/botoes/cadastros/configuracoes.fw.png') ?>" style="height: 100%">
                                        </div>

                                        <div class="col-md-11">
                                            <fieldset class="mt-4 border p-2">
                                                <legend class="font-small" style="color:  black"><i class="fas fa-map-marker-alt">&nbsp;<strong> Configurações</strong></i></legend>
                                                <div class="form-group row">
                                                    <div class="col-md-2">
                                                        <label style="color:  black"><strong>Ativo</strong></label>
                                                        <select class="custom-select" name="cliente_ativo">
                                                            <option value="0" <?php echo ($cliente->cliente_ativo == "0" ? 'selected' : ''); ?>>Não</option>
                                                            <option value="1" <?php echo ($cliente->cliente_ativo == "1" ? 'selected' : ''); ?>>Sim</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label style="color:  black"><strong>(Motivo) - Ativo</strong></label>
                                                        <input type="text" class="form-control form-control-user" name="cliente_motivo_ativo" value="<?php echo  $cliente->cliente_motivo_ativo ; ?>">
                                                        <?php echo form_error('cliente_motivo_ativo', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label style="color:  black"><strong>Crédito (Compra)</strong></label>
                                                        <input type="text" class="form-control form-control-user " style="text-align:center" name="cliente_credito_liberado" value="<?php echo number_format($cliente->cliente_credito_liberado,2) ; ?>">
                                                        <?php echo form_error('cliente_credito_liberado', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label style="color:  black"><strong>Dt. Credito</strong></label>
                                                        <input type="date" class="form-control form-control-user-date" name="cliente_dt_credito" value="<?php echo $cliente->cliente_dt_credito ; ?>">
                                                        <?php echo form_error('cliente_dt_credito', '<small class="form-text text-danger">', '</small>') ?>
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <div class="col-lg-2">
                                                        <label style="color:  black"><strong>Tabela de Preço</strong></label>
                                                        <select class="custom-select" name="cliente_tabela_preco">
                                                            <option value=""       <?php echo ($cliente->cliente_tabela_preco == "" ? 'selected' : ''); ?>></option>
                                                            <option value="Varejo" <?php echo ($cliente->cliente_tabela_preco == "Varejo" ? 'selected' : ''); ?>>Varejo</option>
                                                            <option value="Atacado"<?php echo ($cliente->cliente_tabela_preco == "Atacado" ? 'selected' : ''); ?>>Atacado</option>
                                                        </select>
                                                    </div>
                                                </div>

                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fim da Tela de Finalização -->
                            </div>
                        </div>
                    </div>

                  
                    <div id="enderecos"></div>


                </form>

            </div>

        </div>
    </div>
</div>



<!-- modal Endereços  -->
<div class="modal fade" id="modal-view-enderecos" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <p align="Center"><strong style="font-size: x-large">Listagem de Endereços</strong></p>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table width="100%" cellspacing="0" id="tab-view-enderecos">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>#</th>
                            <th>cep</th>
                            <th>Uf</th>
                            <th>Cidade</th>
                            <th>Bairro</th>
                            <th>Endereco</th>
                            <th>Complemento</th>
                            <th>Referencia</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="body-view-enderecos">

                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

            </div>
        </div>
    </div>
</div>