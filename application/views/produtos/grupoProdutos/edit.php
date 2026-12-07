<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">
            <form class="user" method="POST" id="form-grupo-add" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                    <strong style="text-align: center; font-size: 15px">Cadastrando Grupo de Produtos</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('grupoProdutos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>&nbsp;
                    
                </div>



                <div class="form-group row">

                    <div class="col-md-6">

                        <div class="row">
                            <div class="col-md-7">
                                <label><strong>Nome do Grupo</strong></label>
                                <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_nome" id="grupo_prod_nome" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_nome; ?>">
                                <?php echo form_error('grupo_prod_nome', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="col-md-3">
                                <label><strong>% Lucro</strong></label>
                                <input type="text" class="form-control  money form-control-user mt-0" name="grupo_prod_lucro" id="grupo_prod_lucro" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_lucro; ?>">
                                <?php echo form_error('grupo_prod_lucro', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                            </div>

                        </div>

                        <div class="row">

                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                <table width="100%" class="dataTable" cellspacing="0" id="tabela-produtos-grupos">
                                    <thead style="background-color: #009999; color: #fffafa">
                                        <tr>
                                            <th>#</th>
                                            <th>Descrição Produto</th>
                                        </tr>
                                    </thead>

                                    <tbody id="dados-tabela-produtos-grupos">
                                    <?php foreach ($produtos as $prod): ?>
                                        <tr>
                                            <td><?php echo $prod->prod_id; ?></td>
                                            <td><?php echo $prod->prod_descr; ?></td>
                                        </tr>
                                    <?php endforeach ?>             




                                    </tbody>
                                </table>
                            </div>


                        </div>


                    </div>

                    <div class="col-md-6">

                        <fieldset class=" border p-2 col-12">
                            <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados fiscais</strong></i></legend>

                            <div class="form-group row">


                                <div class="col-md-4">
                                    <label><strong>NCM</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_ncm" id="grupo_prod_ncm" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_ncm; ?>">
                                    <?php echo form_error('grupo_prod_ncm', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-2">
                                    <label><strong>CFOP</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_cfop" id="grupo_prod_cfop" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_cfop; ?>">
                                    <?php echo form_error('grupo_prod_cfop', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                
                            </div>
                            <div class="form-group row">


                                <div class="col-md-3 mt-3">
                                    <label><strong>CST-Icms</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_icms" id="grupo_prod_icms" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_icms; ?>">
                                    <?php echo form_error('grupo_prod_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label><strong>Aliq-Icms</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_icms" id="grupo_prod_aliq_icms" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_aliq_icms; ?>">
                                    <?php echo form_error('grupo_prod_aliq_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label><strong>CST-Cofins</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_cofins" id="grupo_prod_cofins" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_cofins; ?>">
                                    <?php echo form_error('grupo_prod_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label><strong>Aliq-Cofins</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_cofins" id="grupo_prod_aliq_cofins" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_aliq_cofins; ?>">
                                    <?php echo form_error('grupo_prod_aliq_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>


                                <div class="col-md-3 mt-3">
                                    <label><strong>CST-Pis</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_pis" id="grupo_prod_pis" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_pis ?>">
                                    <?php echo form_error('grupo_prod_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label><strong>Aliq-Pis</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_pis" id="grupo_prod_aliq_pis" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_aliq_pis; ?>">
                                    <?php echo form_error('grupo_prod_aliq_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label><strong>CST-Ipi</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_ipi" id="grupo_prod_ipi" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_ipi; ?>">
                                    <?php echo form_error('grupo_prod_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <label><strong>Aliq-Ipi</strong></label>
                                    <input type="text" class="form-control form-control-user mt-0" name="grupo_prod_aliq_ipi" id="grupo_prod_aliq_ipi" style="font-weight: bold;" value="<?php echo $tab_grupo->grupo_prod_aliq_ipi; ?>">
                                    <?php echo form_error('grupo_prod_aliq_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                </div>


                            </div>
                        </fieldset>



                    </div>

                </div>


            </form>


        </div>
    </div>

</div>