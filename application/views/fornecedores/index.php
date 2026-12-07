<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <!-- DataTales Example -->
            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <div style="text-align: center; border-bottom: 2px solid #009999; margin-bottom: 2%">
                    <strong style=" font-size: x-large">CONTROLE DE FORNECEDORES</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <button type="button" onclick="add_fornecedor()" class="btn btn-sm btn-success mb-3"><i class="fas fa-plus-circle"></i>&nbsp;&nbsp;Novo</button>&nbsp;
                    <a type="button" href="<?php echo base_url('fornecedores/pdf_rel_fornecedores'); ?>" target="_blank" class="btn btn-sm btn-outline-dark mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Relatório</a>
                </div>
            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; ">
                <table class="dataTable" width="100%" cellspacing="0">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th style=" width: 15%; height: 20px !important">CNPJ</th>
                            <th style=" width: 15%; height: 20px !important">Insc. Estadual</th>
                            <th style=" width: 20%; height: 20px !important">Nome Fantasia</th>
                            <th style=" width: 15%; height: 20px !important">Email</th>
                            <th style=" width: 5%; height: 20px !important">Fone</th>
                            <th class='text-sm-right, text-center' style="height: 20px !important">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($tab_fornecedor as $fornecedor) : ?>
                            <tr>
                                <td style=" width: 15%; height: 2% !important"><?php echo $fornecedor->fornecedor_cnpj; ?></td>
                                <td style=" width: 10%; height: 2% !important"><?php echo $fornecedor->fornecedor_ie; ?></td>
                                <td style=" width: 20%; height: 2% !important"><?php echo $fornecedor->fornecedor_nome_fantasia; ?></td>
                                <td style=" width: 20%; height: 2% !important"><?php echo $fornecedor->fornecedor_email; ?></td>
                                <td style=" width: 15%; height: 2% !important"><?php echo $fornecedor->fornecedor_celular; ?></td>
                                <td class='text-sm-right' style=" width: 25%">
                                    <button title="Alterar Registro" id="btn-edit" onclick="get_fornecedor_edit(<?php echo $fornecedor->controle; ?>)" class="btn btn-sm btn-primary"><i class="fas fa-user-edit"></i>&nbsp;Alterar</button>&nbsp;
                                    <a title="Apagar Registro" href="javascript(void)"  data-toggle="modal" data-target="#emp-<?php echo $fornecedor->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-user-minus"></i>&nbsp;Apagar</a>
                                </td>
                            </tr>

                            <!-- modal  Apagar cliente-->
                            <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $fornecedor->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Apagando Registro usuario</h5>
                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                            <a class="btn btn-danger btn-sm" href="<?php echo base_url('fornecedores/del/' . $fornecedor->controle); ?>">Sim</a>
                                        </div>
                                    </div>
                                </div>
                            </div>




                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>




            <!-- modal Cadastrar Fornecedor   -->
            <div class="modal fade" id="modal-add" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">


                        <form class="user" id="form-add" method="POST" action="<?php echo base_url('fornecedores/grava_fornecedor'); ?>" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                            <fieldset class="mt-4 border p-2">
                                <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Fornecedor</strong></i></legend>

                                <div class="form-group row">
                                    <div class="col-md-4">
                                        <label class='pessoa_juridica'><strong>Razão Social</strong></label>
                                        <input type="text" class="form-control form-control-user mt-0" name="fornecedor_razao" id="nome" value="<?php echo set_value('fornecedor_razao'); ?>">
                                        <?php echo form_error('fornecedor_razao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class='pessoa_juridica'><strong>Nome Fantasia</strong></label>
                                        <input type="text" class="form-control form-control-user" name="fornecedor_nome_fantasia" id="fantasia" value="<?php echo set_value('fornecedor_nome_fantasia'); ?>">
                                        <?php echo form_error('fornecedor_nome_fantasia', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label><strong>Contato</strong></label>
                                        <input type="text" class="form-control form-control-user" name="fornecedor_contato" value="<?php echo set_value('fornecedor_contato'); ?>">
                                        <?php echo form_error('fornecedor_contato', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-2">
                                        <label><strong>Celular</strong></label>
                                        <input type="text" class="form-control form-control-user sp_celphones" name="fornecedor_celular" value="<?php echo set_value('fornecedor_celular'); ?>">
                                        <?php echo form_error('fornecedor_celular', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                </div>

                                <div class="form-group row">

                                    <div class="col-md-2">

                                        <div class="pessoa_juridica">

                                            <label><strong>CNPJ</strong></label>
                                            <input type="text" class="form-control form-control-user cnpj" name="fornecedor_cnpj" id="cnpj" value="<?php echo set_value('fornecedor_cnpj'); ?>">
                                            <?php echo form_error('fornecedor_cnpj', '<small class="form-text text-danger">', '</small>') ?>
                                        </div>

                                    </div>
                                    <div class="col-md-2">

                                        <label class="pessoa_juridica"><strong>Insc. Estadual</strong></label>
                                        <input type="text" class="form-control form-control-user" name="fornecedor_ie" id="inscricao_estadual" value="<?php echo set_value('fornecedor_ie'); ?>">
                                        <?php echo form_error('fornecedor_ie', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>
                                    <div class="col-md-6">
                                        <label><strong>Email</strong></label>
                                        <input type="email" class="form-control form-control-user" name="fornecedor_email" id="email" value="<?php echo set_value('fornecedor_email'); ?>">
                                        <?php echo form_error('fornecedor_email', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-2">
                                        <label><strong>Fone Fixo</strong></label>
                                        <input type="text" class="form-control form-control-user" name="fornecedor_telefone" id="telefone" value="<?php echo set_value('fornecedor_telefone'); ?>">
                                        <?php echo form_error('fornecedor_telefone', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                </div>

                            </fieldset>

                            <fieldset class="mt-4 border p-2">

                                <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Fornecedor</strong></i></legend>
                                <div class="form-group row">

                                    <div class="col-md-2">
                                        <label>Cep</label>
                                        <input type="text" class="form-control form-control-user cep" id="cep" name="fornecedor_cep" id="cep" value="<?php echo set_value('fornecedor_cep'); ?>">
                                        <?php echo form_error('fornecedor_cep', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-1">
                                        <label><strong>Estado</strong></label>
                                        <input type="text" class="form-control form-control-user uf" id="uf" name="fornecedor_estado" id="uf" value="<?php echo set_value('fornecedor_estado'); ?>">
                                        <?php echo form_error('fornecedor_estado', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-3">
                                        <label><strong>Cidade</strong></label>
                                        <input type="text" class="form-control form-control-user cidade" id="cidade" name="fornecedor_cidade" id="cidade" value="<?php echo set_value('fornecedor_cidade'); ?>">
                                        <?php echo form_error('fornecedor_cidade', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label><strong>Bairro</strong></label>
                                        <input type="text" class="form-control form-control-user" id="bairro" name="fornecedor_bairro" id="bairro" value="<?php echo set_value('fornecedor_bairro'); ?>">
                                        <?php echo form_error('fornecedor_bairro', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                    <div class="col-md-3">
                                        <label><strong>Endereço</strong></label>
                                        <input type="text" class="form-control form-control-user rua" id="rua" name="fornecedor_endereco" id="rua" value="<?php echo set_value('fornecedor_endereco'); ?>">
                                        <?php echo form_error('fornecedor_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>
                                    <div class="col-md-1">
                                        <label><strong>IBGE</strong></label>
                                        <input type="text" class="form-control form-control-user rua" id="ibge" name="fornecedor_ccidade" value="<?php echo set_value('fornecedor_ccidade'); ?>">
                                        <?php echo form_error('fornecedor_ccidade', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                </div>

                            </fieldset>

                            <fieldset class="mt-4 border p-2">

                                <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;<strong> Configurações</strong></i></legend>

                                <div class="form-group row">

                                    <div class="col-md-1">
                                        <label><strong>Ativo</strong></label>
                                        <select class="custom-select select-css" name="fornecedor_ativo">
                                            <option value="0">Não</option>
                                            <option value="1">Sim</option>
                                        </select>

                                    </div>

                                    <div class="col-md-11">
                                        <label><strong>Observação</strong></label>
                                        <input type="text" class="form-control form-control-user" name="fornecedor_obs" value="<?php echo set_value('fornecedor_obs'); ?>">
                                        <?php echo form_error('fornecedor_obs', '<small class="form-text text-danger">', '</small>') ?>
                                    </div>

                                </div>

                            </fieldset>


                            <input type="hidden" id="tipo_mov" name="tipo_mov" value="1">
                            <input type="hidden" id="controle" name="controle" value="0">

                        <div class="modal-footer">

                        <button type="submit" class="btn btn-success">Gravar</button> &nbsp; <button type="button" class="btn btn-secondary" data-dismiss="modal" style="color: #ffffff"><strong>Fechar</strong></button>

                        </div>

                        </form>
                    </div>
                </div>
            </div>




        </div>