
<div class="container" style="margin-top: 5% !important">

    <!-- Main Content -->
    <div id="content" style="height: 450px; overflow-y:auto !important">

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

            <div class="row">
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
        <div class="card shadow mb-4">

            <div class="card-body">


                <form method="POST" name="form_index" class="user">

                    <fieldset class="border mt-4 p-2">
                        <legend class="font-small"><i class="fas fa-building">&nbsp;&nbsp; Dados da Filial</i></legend>
                        <div class="form-group row mb-3">
                            <div class="col-md-6">
                                <label>Razao Social</label>
                                <input type="text" class="form-control form-control-user" name="filial_razao_social" placeholder="Nome Razao Social" value="<?php echo $filial->filial_razao_social ?>">
                                <?php echo form_error('filial_razao_social', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-4">
                                <label>Nome Fantazia</label>
                                <input type="text" class="form-control form-control-user" name="filial_nome_fantasia" placeholder="Nome Fantazia da Empresa" value="<?php echo $filial->filial_nome_fantasia ?>">
                                <?php echo form_error('filial_nome_fantasia', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                            </div>
                            <div class="col-md-2">
                                <label>CNPJ</label>
                                <input type="text" class="form-control form-control-user cnpj" name="filial_cnpj" placeholder="CNPJ" value="<?php echo $filial->filial_cnpj ?>">
                                <?php echo form_error('filial_cnpj', '<small class="form-text text-danger">', '</small>') ?>
                            </div>

                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-md-2">
                                <label>Insc. Estadual</label>
                                <input type="text" class="form-control form-control-user" name="filial_ie" placeholder="Inscrição Estadual" value="<?php echo $filial->filial_ie ?>">
                                <?php echo form_error('filial_ie', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-2">
                                <label>Fone Fixo</label>
                                <input type="text" class="form-control form-control-user phone_with_ddd" name="filial_telefone_fixo" placeholder="Fone Fixo" value="<?php echo $filial->filial_telefone_fixo ?>">
                                <?php echo form_error('filial_telefone_fixo', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-2">
                                <label>Celular</label>
                                <input type="text" class="form-control form-control-user phone_with_ddd" name="filial_telefone_movel" placeholder="Celular" value="<?php echo $filial->filial_telefone_movel ?>">
                                <?php echo form_error('filial_telefone_movel', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                            </div>
                            <div class="col-md-3">
                                <label>Email</label>
                                <input type="email" class="form-control form-control-user" name="filial_email" placeholder="Email" value="<?php echo $filial->filial_email ?>">
                                <?php echo form_error('filial_email', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-3">
                                <label>Site</label>
                                <input type="text" class="form-control form-control-user" name="filial_site_url" placeholder="Site da Empresa" value="<?php echo $filial->filial_site_url ?>">
                                <?php echo form_error('filial_site_url', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="border mt-4 p-2">
                        <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;&nbsp; Endereços da Filial</i></legend>


                        <div class="form-group row mb-3">
                            <div class="col-md-4">
                                <label>Endereço</label>
                                <input type="text" class="form-control form-control-user" name="filial_endereco" placeholder="Endereço" value="<?php echo $filial->filial_endereco ?>">
                                <?php echo form_error('filial_endereco', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-2">
                                <label>Bairro</label>
                                <input type="text" class="form-control form-control-user" name="filial_bairro" placeholder="Bairro" value="<?php echo $filial->filial_bairro ?>">
                                <?php echo form_error('filial_bairro', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-2">
                                <label>Cep</label>
                                <input type="text" class="form-control form-control-user cep" name="filial_cep" placeholder="Cep" value="<?php echo $filial->filial_cep ?>">
                                <?php echo form_error('filial_cep', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-1">
                                <label>Numero</label>
                                <input type="text" class="form-control form-control-user" name="filial_numero" placeholder="Numero" value="<?php echo $filial->filial_numero ?>">
                                <?php echo form_error('filial_numero', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-1">
                                <label>Estado</label>
                                <input type="text" class="form-control form-control-user" name="filial_estado" placeholder="UF" value="<?php echo $filial->filial_estado ?>">
                                <?php echo form_error('filial_estado', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-2">
                                <label>Cidade</label>
                                <input type="text" class="form-control form-control-user" name="filial_cidade" placeholder="Cidade" value="<?php echo $filial->filial_cidade ?>">
                                <?php echo form_error('filial_cidade', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="border mt-4 p-2">
                        <legend class="font-small"><i class="fas fa-puzzle-piece"></i>&nbsp;&nbsp; Configurações da Filial</i></legend>

                        <div class="form-group row mb-3">
                            <div class="col-md-6">
                                <label>Texto Ordem de Serviços e Vendas</label>
                                <textarea class="form-control form-control-user" name="filial_txt_ordem_servico" placeholder="Insira um Texto p/ Ordem de Serviços e Vendas"><?php echo $filial->filial_txt_ordem_servico ?></textarea>
                                <?php echo form_error('filial_txt_ordem_servico', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>

                            <div class="col-md-2">
                                <label>Franquia</label>
                                <input type="text" class="form-control form-control-user" name="franquia" placeholder="Nome da Franquia" value="<?php echo $filial->franquia ?>">
                                <?php echo form_error('franquia', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>

                            <div class="col-md-2">
                                <label>Regime Tributário</label>
                                <select class="custom-select">
                                    <option value="1" <?php echo $filial->filial_regime == 1 ? 'selected' : ''; ?> > Simples Nacional</option>
                                    <option value="2" <?php echo $filial->filial_regime == 2 ? 'selected' : ''; ?> >Regime Normal</option>
                                </select>



                            </div>



                        </div>
                    </fieldset>
                    
                    <input type="hidden" name="filial_id" value="<?php echo $filial->filial_id ?>">
                    
                    <div class="form-group row ml-0 mt-3">

                        

                        <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                        <a title='Voltar' href='<?php echo base_url('filial') ?>' class="btn btn-success btn-sm ml-2"><i class="fas fa-arrow-left"></i></i>&nbsp;Voltar</a>

                    </div>

                </form>


            </div>
        </div>

    </div>
</div>