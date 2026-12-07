

<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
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
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE FORNECEDORES</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Fornecedores' href="<?php echo base_url('fornecedores/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-user-plus"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Fornecedores' href="<?php echo base_url('fornecedores/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Fornecedores' href="<?php echo base_url('fornecedores/pdf_rel_fornecedores'); ?>" target="_blank" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>                </div>
                </div>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">


                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class="mt-4 border p-2">
                                        <legend class="font-small" style="color: white"><i class="fas fa-user-tie">&nbsp;<strong> Dados do Fornecedor</strong></i></legend>

                                        <div class="form-group row" >
                                            <div class="col-md-4">
                                                <label class='pessoa_juridica' style="color: white">Razão Social</label>
                                                <input type="text" class="form-control form-control-user mt-0" name="fornecedor_razao" id="nome" value="<?php echo set_value('fornecedor_razao'); ?>">
                                                <?php echo form_error('fornecedor_razao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3">
                                                <label class='pessoa_juridica' style="color: white"><strong>Nome Fantasia</strong></label>
                                                <input type="text" class="form-control form-control-user" name="fornecedor_nome_fantasia" id="fantasia" value="<?php echo set_value('fornecedor_nome_fantasia'); ?>">
                                                <?php echo form_error('fornecedor_nome_fantasia', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Contato</strong></label>
                                                <input type="text" class="form-control form-control-user" name="fornecedor_contato" value="<?php echo set_value('fornecedor_contato'); ?>">
                                                <?php echo form_error('fornecedor_contato', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Celular</strong></label>
                                                <input type="text" class="form-control form-control-user sp_celphones" name="fornecedor_celular" value="<?php echo set_value('fornecedor_celular'); ?>">
                                                <?php echo form_error('fornecedor_celular', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>

                                        <div class="form-group row">

                                            <div class="col-md-2">

                                                <div class="pessoa_juridica">

                                                    <label style="color: white"><strong>CNPJ</strong></label>
                                                    <input type="text" class="form-control form-control-user cnpj" name="fornecedor_cnpj" id="cnpj" value="<?php echo set_value('fornecedor_cnpj'); ?>">
                                                    <?php echo form_error('fornecedor_cnpj', '<small class="form-text text-danger">', '</small>') ?>
                                                </div>

                                            </div>
                                            <div class="col-md-2">

                                                <label class="pessoa_juridica" style="color: white"><strong>Insc. Estadual</strong></label>    
                                                <input type="text" class="form-control form-control-user" name="fornecedor_ie" id="inscricao_estadual" value="<?php echo set_value('fornecedor_ie'); ?>">
                                                <?php echo form_error('fornecedor_ie', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-6">
                                                <label style="color: white"><strong>Email</strong></label>
                                                <input type="email" class="form-control form-control-user" name="fornecedor_email" id="email" value="<?php echo set_value('fornecedor_email'); ?>">
                                                <?php echo form_error('fornecedor_email', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Fone Fixo</strong></label>
                                                <input type="text" class="form-control form-control-user" name="fornecedor_telefone" id="telefone" value="<?php echo set_value('fornecedor_telefone'); ?>">
                                                <?php echo form_error('fornecedor_telefone', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>
                                        
                                    </fieldset> 

                                    <fieldset class="mt-4 border p-2">

                                        <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Endereço do Fornecedor</strong></i></legend>
                                        <div class="form-group row">

                                            <div class="col-md-2">
                                                <label style="color: white">Cep</label>
                                                <input type="text" class="form-control form-control-user cep" id="cep" name="fornecedor_cep" id="cep" value="<?php echo set_value('fornecedor_cep'); ?>">
                                                <?php echo form_error('fornecedor_cep', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Estado</strong></label>
                                                <input type="text" class="form-control form-control-user uf" id="uf" name="fornecedor_estado" id="uf" value="<?php echo set_value('fornecedor_estado'); ?>">
                                                <?php echo form_error('fornecedor_estado', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Cidade</strong></label>
                                                <input type="text" class="form-control form-control-user cidade" id="cidade" name="fornecedor_cidade" id="cidade" value="<?php echo set_value('fornecedor_cidade'); ?>">
                                                <?php echo form_error('fornecedor_cidade', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Bairro</strong></label>
                                                <input type="text" class="form-control form-control-user" id="bairro" name="fornecedor_bairro" id="bairro"  value="<?php echo set_value('fornecedor_bairro'); ?>">
                                                <?php echo form_error('fornecedor_bairro', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Endereço</strong></label>
                                                <input type="text" class="form-control form-control-user rua" id="rua" name="fornecedor_endereco" id="rua" value="<?php echo set_value('fornecedor_endereco'); ?>">
                                                <?php echo form_error('fornecedor_endereco', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>IBGE</strong></label>
                                                <input type="text" class="form-control form-control-user rua" id="ibge" name="fornecedor_ccidade"  value="<?php echo set_value('fornecedor_ccidade'); ?>">
                                                <?php echo form_error('fornecedor_ccidade', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>

                                    </fieldset>

                                    <fieldset class="mt-4 border p-2">

                                        <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> Configurações</strong></i></legend>

                                        <div class="form-group row">

                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Ativo</strong></label>
                                                <select class="custom-select" name="fornecedor_ativo">
                                                    <option value="0" >Não</option>
                                                    <option value="1" >Sim</option>
                                                </select>

                                            </div>

                                            <div class="col-md-11">
                                                <label style="color: white"><strong>Observação</strong></label>
                                                <input type="text" class="form-control form-control-user" name="fornecedor_obs"  value="<?php echo set_value('fornecedor_obs'); ?>">
                                                <?php echo form_error('fornecedor_obs', '<small class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            
                                        </div>

                                    </fieldset>


                                    <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia ;?>"> 
                                   
                                    
                                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                                </form>

                                <div class="modal-footer">
                                    
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="color: #ffffff"><strong>Fechar</strong></button>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div

        </div>     

