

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
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                    <strong style="text-align: center; font-size: 15px">Classificação de Produtos</strong><br>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Produtos' href="<?php echo base_url('Produtos/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Cadastrar Nova</strong></a>
                    <a title='Pesquisar Produtos' href="<?php echo base_url('Produtos/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="<?php echo base_url('produtos/rel_produtos') ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>

                <div class="card-body">

                    <!-- modal Cadastrar cliente   -->
                    <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <fieldset class=" border p-2 col-12">
                                        <legend class="font-small" style="color: white"><i class="far fa-file-alt"></i>&nbsp;<strong> Dados do Produto</strong></legend>

                                        <div class=" from-group row">
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Código</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_id"  value="<?php echo $tab_produto->prod_id; ?>" readonly="true">
                                                <?php echo form_error('prod_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Cód. de Barras</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cod_barra"  value="<?php echo $tab_produto->prod_cod_barra; ?>">
                                                <?php echo form_error('prod_cod_barra', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-4">
                                                <label style="color: white"><strong>Nome do Produto</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_descr"  value="<?php echo $tab_produto->prod_descr; ?>">
                                                <?php echo form_error('prod_descr', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Unidade</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_und_varejo"  value="<?php echo $tab_produto->prod_und_varejo; ?>">
                                                <?php echo form_error('prod_und_varejo', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Sessão</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_sessao"  value="<?php echo $tab_produto->prod_sessao; ?>">
                                                <?php echo form_error('prod_sessao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Ativo</strong></label>
                                                <select class="custom-select" name="prod_ativo">
                                                    <option value="N" <?php echo ($tab_produto->prod_ativo == "N" ? 'selected' : ''); ?>>Não</option>
                                                    <option value="S" <?php echo ($tab_produto->prod_ativo == "S" ? 'selected' : ''); ?>>Sim</option>
                                                </select>

                                            </div>

                                        </div>
                                    </fieldset> 

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="far fa-object-group"></i>&nbsp;<strong> Agrupamentos</strong></legend>

                                        <div class="form-group row">

                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Grupo</strong></label>
                                                <select class="custom-select" name="prod_grupo_id">
                                                    <?php foreach ($grupos_produtos as $grupo):; ?>
                                                        <option value="<?php echo $grupo->grupo_prod_id ?>" <?php echo ($grupo->grupo_prod_id == $tab_produto->prod_grupo_id ? 'selected' : ''); ?>> <?php echo $grupo->grupo_prod_nome ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Sub Grupo</strong></label>
                                                <select class="custom-select" name="prod_subgrupo_id" id="prod_grupo_id">
                                                    <?php foreach ($tab_subgrupo as $sb): ?>
                                                        <option value="<?php echo $sb->subgrupo_id; ?>" <?php echo ($sb->subgrupo_id == $tab_produto->prod_subgrupo_id ? 'selected' : ''); ?>> <?php echo $sb->subgrupo_descr; ?> </option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </div>


                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Classificação</strong></label>
                                                <select class="custom-select" name="prod_classe_id">
                                                    <?php foreach ($classificacao as $classe): ?>
                                                        <option value="<?php echo $classe->classe_id; ?>" <?php echo ($classe->classe_id == $tab_produto->prod_classe_id ? 'selected' : ''); ?> ><?php echo $classe->classe_nome ?></option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </div>

                                            <div class="col-md-3">
                                                <label style="color: white"><strong>Marca</strong></label>
                                                <select class="custom-select" name="prod_marca_id">

                                                    <?php foreach ($marcas as $marca): ?>

                                                        <option value="<?php echo $marca->marca_id; ?>" <?php echo ($marca->marca_id == $tab_produto->prod_marca_id ? 'selected' : ''); ?> ><?php echo $marca->marca_nome ?></option>

                                                    <?php endforeach; ?>
                                                </select>

                                            </div>
                                        </div>
                                        <br>
                                    </fieldset>  

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-clipboard-list"></i>&nbsp;<strong> Parametros Fiscais</strong></legend>

                                        <div class=" form-group row">
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>CFOP</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cfop" id="prod_cfop" value="<?php echo $tab_produto->prod_cfop; ?>" readonly="true">
                                                <?php echo form_error('prod_cfop', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>NCM</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_ncm" id="prod_ncm" value="<?php echo $tab_produto->prod_ncm; ?>">
                                                <?php echo form_error('prod_ncm', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Icms</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_icms" id="prod_cst_icms" value="<?php echo $tab_produto->prod_cst_icms; ?>">
                                                <?php echo form_error('prod_cst_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_icms" id="prod_aliq_icms" value="<?php echo $tab_produto->prod_aliq_icms; ?>">
                                                <?php echo form_error('prod_aliq_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Pis</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_pis" id="prod_cst_pis" value="<?php echo $tab_produto->prod_cst_pis; ?>">
                                                <?php echo form_error('prod_cst_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_pis" id="prod_aliq_pis" value="<?php echo $tab_produto->prod_aliq_pis; ?>">
                                                <?php echo form_error('prod_aliq_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Cofins</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_cofins" id="prod_cst_cofins" value="<?php echo $tab_produto->prod_cst_cofins; ?>">
                                                <?php echo form_error('prod_cst_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_cofins" id="prod_aliq_cofins" value="<?php echo $tab_produto->prod_aliq_cofins; ?>">
                                                <?php echo form_error('prod_aliq_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Ipi</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_ipi" id="prod_cst_ipi" value="<?php echo $tab_produto->prod_cst_ipi; ?>">
                                                <?php echo form_error('prod_cst_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_ipi" id="prod_aliq_ipi" value="<?php echo $tab_produto->prod_aliq_ipi; ?>">
                                                <?php echo form_error('prod_aliq_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>

                                    </fieldset> 

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-tools"></i>&nbsp;<strong> Parametros</strong></legend>

                                        <div class="form-group row">

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Usa Balança?</strong></label>
                                                <select class="custom-select" name="prod_usa_balanca">
                                                    <option value="N" <?php echo ($tab_produto->prod_usa_balanca == 'N' ? 'selected' : ''); ?> >Não</option>
                                                    <option value="S" <?php echo ($tab_produto->prod_usa_balanca == 'S' ? 'selected' : ''); ?> >Sim</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Alt. Descrição?</strong></label>
                                                <select class="custom-select" name="prod_altera_descr">
                                                    <option value="N" <?php echo ($tab_produto->prod_altera_descr == 'N' ? 'selected' : ''); ?> >Não</option>
                                                    <option value="S" <?php echo ($tab_produto->prod_altera_descr == 'S' ? 'selected' : ''); ?> >Sim</option>
                                                </select>

                                            </div>


                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Tipo Cadastro</strong></label>
                                                <select class="custom-select" name="prod_tipo_cad">
                                                    <option value="P" <?php echo ($tab_produto->prod_tipo_cad == 'P' ? 'selected' : ''); ?> >Produtos</option>
                                                    <option value="S" <?php echo ($tab_produto->prod_tipo_cad == 'S' ? 'selected' : ''); ?>  >Serviço</option>
                                                </select>

                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Prod. Kit?</strong></label>
                                                <select class="custom-select" name="prod_kit">
                                                    <option value="0" <?php echo ($tab_produto->prod_kit == 0 ? 'selected' : '' ); ?> >Não</option>
                                                    <option value="1" <?php echo ($tab_produto->prod_kit == 1 ? 'selected' : '' ); ?> >Sim</option>
                                                </select>

                                            </div>
                                        </div>
                                        <br>
                                    </fieldset>          
                                    
                                    <input type="hidden" id="controle" name="controle" value="<?php echo $tab_produto->controle; ?>">    
                                    <br> 
                                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>


                                </form>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div

        </div>     

