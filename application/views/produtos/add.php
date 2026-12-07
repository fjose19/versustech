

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
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">
                    <a title='Cadastro de Grupos' href="<?php echo base_url('grupoProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Grupos</strong></a>
                    <a title='Cadastro de Sub Grupos' href="<?php echo base_url('SubGrupos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Sub Grupos</strong></a>
                    
                    <?php if($_SESSION['segmento'] != 'FOOD') :?>
                      <a title='Cadastro de Marcas' href="<?php echo base_url('marcaProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Marcas</strong></a>
                    <?php endif ;?> 
                    <?php if($_SESSION['segmento'] == 'FOOD') :?>
                      <a title='Cadastro de Sabores de Produtos' href="<?php echo base_url('saborespfood') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Sabores </strong></a>
                    <?php endif ;?>
                      
                      
                    <a title='Cadastro de Kits' href="#" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Kits</strong></a>
                    <?php if($_SESSION['segmento'] != 'FOOD') :?>
                      <a title='Cadastro de Classe' href="<?php echo base_url('classeProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Classificação</strong></a>
                    <?php endif ;?> 
                      
                    <?php if($_SESSION['segmento'] == 'FOOD') :?>
                      <a title='Cadastro de Adicionais de Produtos' href="<?php echo base_url('adicionaisFood') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Adicionais </strong></a>
                    <?php endif ;?> 
                </div>


                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Produtos' href="<?php echo base_url('produtos/pesq') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="<?php echo base_url('produtos/rel_produtos') ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>

                <div class="card-body">

                    <!-- modal Cadastrar produtos   -->
                    <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <form class="user" method="POST" name="form_add" id="form-add-prod" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                    <?php if($segmento != 'FOOD') :?>
                                    
                                        <fieldset class=" border p-2 col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-file-alt"></i>&nbsp;<strong> Dados do Produto</strong></legend>

                                            <div class="form-group  row">
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Código</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_id" id="prod_id">
                                                    <?php echo form_error('prod_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Cód. de Barras</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_cod_barra" id="prod_cod_barra" ?>">
                                                    <?php echo form_error('prod_cod_barra', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label style="color: white"><strong>Nome do Produto</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_descr" id="prod_descr" ?>">
                                                    <?php echo form_error('prod_descr', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Unidade</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_und_varejo" id="prod_und_varejo" value="<?php echo set_value('prod_und_varejo'); ?>">
                                                    <?php echo form_error('prod_und_varejo', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Sessão</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_sessao" id="prod_sessao" value="<?php echo set_value('prod_sessao'); ?>">
                                                    <?php echo form_error('prod_sessao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Ativo</strong></label>
                                                    <select class="custom-select" name="prod_ativo" id="prod_ativo">
                                                        <option value="N">Não</option>
                                                        <option value="S">Sim</option>
                                                    </select>

                                                </div>

                                            </div>
                                        </fieldset> 

                                        <fieldset class="mt-2 border col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-object-group"></i>&nbsp;<strong> Agrupamentos</strong></legend>


                                            <div class="form-group row">

                                                <div class="col-lg-6">
                                                    <label style="color: white"><strong>Cod. Fornecedor</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_fornecedor" id="prod_fornecedor" value="<?php echo set_value('prod_fornecedor'); ?>">
                                                    <?php echo form_error('prod_fornecedor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                
                                                <div class="col-lg-6">
                                                    <label style="color: white"><strong>Cod. Referência</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_referencia" id="prod_referencia" value="<?php echo set_value('prod_referencia'); ?>">
                                                    <?php echo form_error('prod_referencia', '<small id="prod_referencia" class="form-text text-danger">', '</small>') ?>
                                                </div>



                                            </div>



                                            <div class="form-group row">

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Grupo</strong></label>
                                                    <select class="custom-select" name="prod_grupo_id" id="prod_grupo_id">
                                                        <?php foreach ($grupos_produtos as $grupo):; ?>
                                                            <option value="<?php echo $grupo->grupo_prod_id ?>"> <?php echo $grupo->grupo_prod_nome ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Sub Grupo</strong></label>
                                                    <select class="custom-select" name="prod_subgrupo_id" id="prod_subgrupo_id">
                                                        <?php foreach ($tab_subgrupo as $sb): ?>
                                                            <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>

                                                <div class="col-lg-6 col-sm-12">
                                                    <label>Classificação</label>
                                                    <select class="form-select form-select-sm" name="prod_classe_id" style="font-weight: bold;">
                                                        <?php foreach ($classificacao as $classe) : ?>
                                                            <option value="<?php echo $classe->classe_id; ?>" <?php echo ($classe->classe_id == $produtos['0']->prod_classe_id ? 'selected' : ''); ?>><strong> <?php echo $classe->classe_nome ?></strong></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>

                                                <div class="col-lg-6 col-sm-12">
                                                    <label>Vende Sem Estoque</label>
                                                    <select class="form-select form-select-sm" name="vende_sem_estoque" style="font-weight: bold;">
                                                        <option value="N" <?php echo ($produtos[0]->vende_sem_estoque == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                                        <option value="S" <?php echo ($produtos[0]->vende_sem_estoque == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                                    </select>


                                                </div>


                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Marca</strong></label>
                                                    <select class="custom-select" name="prod_marca_id" id="prod_marca_id">

                                                        <?php foreach ($marcas as $marca): ?>

                                                            <option value="<?php echo $marca->marca_id; ?>"  ><?php echo $marca->marca_nome ?></option>

                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>
                                            </div>
                                            <br>
                                        </fieldset>  

                                    <?php endif ;?>

                                    
                                    <!-- Atende Food-->
                                    <?php if($segmento == 'FOOD') :?>
                                    
                                        <fieldset class="mt-2 border col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-object-group"></i>&nbsp;<strong> Agrupamentos</strong></legend>

                                            <div class="form-group row p-2">

                                                <div class="col-md-3">
                                                    <label style="color: white" id="lbl-grupo"><strong>Grupo</strong></label>
                                                    <select class="form-select form-select-sm" name="prod_grupo_id_add" id="prod_grupo_id">
                                                        <option value="0"></option>
                                                        <?php foreach ($grupos_produtos as $grupo):; ?>
                                                            <option value="<?php echo $grupo->grupo_prod_id ?>"> <?php echo $grupo->grupo_prod_nome ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong><span id="lbl-subgrupo">Sub Grupo</span></strong></label>
                                                    <select class="form-select form-select-sm" name="prod_subgrupo_id_add" id="prod_subgrupo_id">
                                                        <option value="0"></option>
                                                        <?php foreach ($tab_subgrupo as $sb): ?>
                                                            <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>


                                                <div class="col-md-3">
                                                    <label style="color: white" id="lbl-classe"><strong>Classificação</strong></label>
                                                    <select class="form-select form-select-sm" name="prod_classe_id" id="prod_classe_id">
                                                      <option value="0"></option>
                                                        <?php foreach ($classificacao as $classe): ?>
                                                            <option value="<?php echo $classe->classe_id; ?>" ><?php echo $classe->classe_nome ?></option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>

                                                <div class="col-md-3">
                                                    <label style="color: white"><strong>Marca</strong></label>
                                                    <select class="form-select form-select-sm" name="prod_marca_id" id="prod_marca_id">
                                                        <option value="0"></option>
                                                        <?php foreach ($marcas as $marca): ?>

                                                            <option value="<?php echo $marca->marca_id; ?>"  ><?php echo $marca->marca_nome ?></option>

                                                        <?php endforeach; ?>
                                                    </select>

                                                </div>
                                            </div>
                                            <br>
                                        </fieldset>  

                                        <fieldset class=" border p-2 col-12">
                                            <legend class="font-small" style="color: white"><i class="far fa-file-alt"></i>&nbsp;<strong> Dados do Produto</strong></legend>

                                            <div class="form-group  row p-2">
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Código</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_id" id="prod_id">
                                                    <?php echo form_error('prod_id', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Cód. de Barras</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_cod_barra" id="prod_cod_barra" ?>">
                                                    <?php echo form_error('prod_cod_barra', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <label style="color: white"><strong>Nome do Produto</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_descr" id="prod_descr" ?>">
                                                    <?php echo form_error('prod_descr', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-1">
                                                    <label style="color: white"><strong>Unidade</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_und_varejo" id="prod_und_varejo" value="<?php echo set_value('prod_und_varejo'); ?>">
                                                    <?php echo form_error('prod_und_varejo', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Sessão</strong></label>
                                                    <input type="text" class="form-control form-control-user mt-0" name="prod_sessao" id="prod_sessao" value="<?php echo set_value('prod_sessao'); ?>">
                                                    <?php echo form_error('prod_sessao', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Ativo</strong></label>
                                                    <select class="form-select form-select-sm" name="prod_ativo" id="prod_ativo">
                                                        <option value="N">Não</option>
                                                        <option value="S">Sim</option>
                                                    </select>

                                                </div>

                                            </div>
                                        </fieldset> 

                                        
                                    <?php endif ;?>                                    
                                    <!-- Fim Atende Food-->
                                    
                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-clipboard-list"></i>&nbsp;<strong> Parametros Fiscais</strong></legend>

                                        <div class=" form-group row p-2">
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>CFOP</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cfop" id="prod_cfop" value="<?php echo set_value('prod_cfop'); ?>">
                                                <?php echo form_error('prod_cfop', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-2">
                                                <label style="color: white"><strong>NCM</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_ncm" id="prod_ncm"  value="<?php echo set_value('prod_ncm'); ?>">
                                                <?php echo form_error('prod_ncm', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Icms</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_icms" id="prod_cst_icms" value="<?php echo set_value('prod_cst_icms'); ?>">
                                                <?php echo form_error('prod_cst_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_icms" id="prod_aliq_icms" value="<?php echo set_value('prod_aliq_icms'); ?>">
                                                <?php echo form_error('prod_aliq_icms', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Pis</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_pis" id="prod_cst_pis" value="<?php echo set_value('prod_cst_pis'); ?>">
                                                <?php echo form_error('prod_cst_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_pis" id="prod_aliq_pis" value="<?php echo set_value('prod_aliq_pis'); ?>">
                                                <?php echo form_error('prod_aliq_pis', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Cofins</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_cofins" id="prod_cst_cofins" value="<?php echo set_value('prod_cst_cofins'); ?>">
                                                <?php echo form_error('prod_cst_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_aliq_cofins" id="prod_aliq_cofins" value="<?php echo set_value('prod_aliq_cofins'); ?>">
                                                <?php echo form_error('prod_aliq_cofins', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>Ipi</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" name="prod_cst_ipi" id="prod_cst_ipi" value="<?php echo set_value('prod_cst_ipi'); ?>">
                                                <?php echo form_error('prod_cst_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>
                                            <div class="col-md-1">
                                                <label style="color: white"><strong>%</strong></label>
                                                <input type="text" class="form-control  form-control-user mt-0" name="prod_aliq_ipi" id="prod_aliq_ipi" value="<?php echo set_value('prod_aliq_ipi'); ?>">
                                                <?php echo form_error('prod_aliq_ipi', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                            </div>

                                        </div>

                                    </fieldset> 

                                    <fieldset class="mt-2 border col-12">
                                        <legend class="font-small" style="color: white"><i class="fas fa-tools"></i>&nbsp;<strong> Parametros</strong></legend>

                                        <div class="form-group row p-2">

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Usa Balança?</strong></label>
                                                <select class="form-select form-select-sm" name="prod_usa_balanca" id="prod_usa_balanca">
                                                    <option value="N" selected=""> Não </option>
                                                    <option value="S">Sim</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Alt. Descrição?</strong></label>
                                                <select class="form-select form-select-sm" name="prod_altera_descr" id="prod_altera_descr">
                                                    <option value="N">Não</option>
                                                    <option value="S">Sim</option>
                                                </select>

                                            </div>


                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Tipo Cadastro</strong></label>
                                                <select class="form-select form-select-sm" name="prod_tipo_cad" id="prod_tipo_cad">
                                                    <option value="P" >Produtos</option>
                                                    <option value="S">Serviço</option>
                                                </select>

                                            </div>

                                            <div class="col-md-2">
                                                <label style="color: white"><strong>Prod. Kit?</strong></label>
                                                <select class="form-select form-select-sm" name="prod_kit" id="prod_kit">
                                                    <option value="0" >Não</option>
                                                    <option value="1">Sim</option>
                                                </select>

                                            </div>
                                        </div>
                                        <br>
                                    </fieldset>          
                                    
                                    <input type="hidden" id="prod_user_cad" name="prod_user_cad" value="<?php echo $usuario_logado->id; ?>"> 
                                    <input type="hidden" id="prod_dt_cadastro" name="prod_dt_cadastro" value="<?php echo date('yy/m/d'); ?>"> 
                                    <br> 
                                    <div style="text-align: center">
                                        <button type="submit" class="btn btn-success" id="prod-btn-salvar">Salvar Cadastro</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-primary" id="prod-btn-preco">Cadastrar Preços</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-dark" id="prod-btn-estoque" >Lançar Estoque</button>
                                    </div>

                                </form>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Fechar</button>
                                </div>
                                                    
                                
                                
                                
                                <!-- modal  Estoque-->
                                <div class="modal fade" id="est"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content" style="background-color: #858796; color: #ffffff">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Estoque de Filiais</h5>
                                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

                                                        <?php
                                                            $permissao_add_estoque = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$usuario_logado->id,'filial'=>$_SESSION['idFilial']));
                                                                                
                                                        ?>
                                                        <?php if($permissao_add_estoque->produto_est_add == 1) :?>
                  
                                                        <form class="user" method="POST" name="form_add" id="form-add-est" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                                            
                                                            <fieldset class="mt-4 border p-2" style="text-align: center">

                                                                <legend class="font-small" style="color: white; align-content: center"><i class="fas fa-map-marker-alt"></i></legend>
                                                                <div class="col-md-2" style="text-align: center; align-items: center">
                                                                    <center>
                                                                        <label style="color: white"><strong>Qtde</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2"  name="qtde"  id="qtde">
                                                                    </center> 
                                                                </div>

                                                            </fieldset>

                                                            <input type="hidden" name="est_prod_id"  id="est_prod_id">
                                                            <input type="hidden" name="est_prod_cod_barra"  id="est_prod_cod_barra">
                                                                                                                                                                             
                                                                                                                                                                             
                                                            <div class="mt-1" style="text-align: center"> 
                                                                <button type="submit" id="btn-gravar-est" class="btn btn-info">Cadastrar</button>
                                                                <br>
                                                            </div>

                                                        </form>  
                                                                                
                                                        <?php endif;?>
                                                                            
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                </div>
                                            </div>
                                       </div>
                                
                                </div>

                               <!--Modal precos -->
                                <div class="modal fade" id="ModaPreco"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content" style="background-color: #858796; color: #ffffff">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Lançamento de Preços</h5>
                                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">

           
                                                        <form id="form-add-preco" class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                            <fieldset class="mt-2 border col-md-12">

                                                                <div class="form-group row">

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>Vista</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" id="preco_vv" name="preco_vv" >
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>Prazo</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" name="preco_vp"  id="preco_vp">
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>Atacado</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" name="preco_va"  id="preco_va">
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                         <label style="color: white"><strong>Qtde</strong></label>
                                                                         <input type="text" class="form-control form-control-user" name="qtde_atacado"  id="qtde_atacado">
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>Custo</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" name="preco_c"  id="preco_c">
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>%Lucro</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" name="lucro_margem"  id="lucro_margem">
                                                                    </div>

                                                                    <div class="col-md-2">
                                                                        <label style="color: white"><strong>L.Unit</strong></label>
                                                                        <input type="text" class="form-control form-control-user money2" name="lucro_unit"  id="lucro_unit">
                                                                    </div>

                                                                </div>

                                                            </fieldset>

                                                            <div class="mt-1" style="text-align: center"> 
                                                                <button type="submit" class="btn btn-success">Salvar</button>
                                                                <br>
                                                            </div>

                                                        </form>

                                                    
                                                    <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                    </div>
                                                    
                                                    
                                                </div>
                                            </div>
                                            
                                            
                                            
                                       </div>
                                
                                </div>
                    

                </div>
            </div>

                        
                        
        </div>     

