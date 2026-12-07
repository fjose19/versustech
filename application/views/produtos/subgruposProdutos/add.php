            <div class="container">

                <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
                    <!-- Main Content -->
                    <div id="content">
                        <form class="user" method="POST" id="form-grupo-add" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                            <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                                <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                                <strong style="text-align: center; font-size: 15px">Cadastrando SubGrupo de Produtos</strong><br>
                                <a title="Voltar Menu Anterior" href="<?php echo base_url('Subgrupos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                                <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                            </div>



                            <fieldset class="mt-4 border p-2 col-12">
                                <legend class="font-small" ><i class="fas fa-user-tie">&nbsp;<strong> Dados do Sub-Grupos</strong></i></legend>

                                <div class="form-group row">

                                    <div class="col-md-6">
                                        <label><strong>Grupo</strong></label>
                                        <select class="custom-select" name="grupo_id">
                                            <?php foreach ($grupo as $grupos) :; ?>
                                                <option value="<?php echo $grupos->grupo_prod_id ?>"> <?php echo $grupos->grupo_prod_nome ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>


                                    <div class="col-md-6">
                                        <label ><strong>Nome do SubGrupo</strong></label>
                                        <input type="text" class="form-control form-control-user mt-0" name="subgrupo_descr" value="<?php echo set_value('subgrupo_nome'); ?>">
                                        <?php echo form_error('subgrupo_descr', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                    </div>

                                </div>

                            </fieldset>
                                  
                        </form>


                    </div>
                </div>

            </div>