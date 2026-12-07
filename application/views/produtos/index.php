

<div class="row justify-content-center" style="margin-top:-2%">
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 

           <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                        <strong style="font-size: x-large">CONTROLE DE PRODUTOS e ESTOQUE</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    </div>
                </div>   
            </div>

        
               

                <div class="row justify-content-center">


                    <a 
                       title='Cadastro de Grupos' 
                       href="<?php echo base_url('grupoProdutos') ?>" 
                       class="btn btn-light m-1" 
                       style="text-align: center; width: 120px; border: solid 2px"
                    >
                    <i class="far fa-file-alt"></i>&nbsp;<strong> Grupos</strong>
                    </a>
                    <a 
                       title='Cadastro de Sub Grupos' 
                       href="<?php echo base_url('Subgrupos') ?>" 
                       class="btn btn-light m-1" 
                       style="width: 150px; text-align: center; border: solid 2px">
                       <i class="far fa-file-alt"></i>&nbsp;<strong>Sub Grupos</strong>
                    </a>


                    <?php if ($_SESSION['segmento'] != 'FOOD') : ?>
                        <a 
                          title='Cadastro de Marcas' 
                          href="<?php echo base_url('marcaProdutos') ?>" 
                          class="btn btn-light m-1" 
                          style="text-align: center; width:120px; border: solid 2px"
                        >
                        <i class="far fa-file-alt"></i>&nbsp;<strong> Marcas</strong>
                        </a>
                    <?php endif; ?>

                    <?php if ($_SESSION['segmento'] == 'FOOD') : ?>
                        <a 
                           title='Cadastro de Sabores de Produtos' 
                           href="<?php echo base_url('saborespfood') ?>" 
                           class="btn btn-light m-1" 
                           style="text-align: center;width:120px; border: solid 2px"
                        >
                        <i class="far fa-file-alt"></i>&nbsp;<strong> Sabores </strong>
                        </a>
                    <?php endif; ?>

                    <?php if ($_SESSION['segmento'] != 'FOOD') : ?>
                        <a 
                           title='Cadastro de Classe' 
                           href="<?php echo base_url('classeProdutos') ?>" 
                           class="btn btn-light m-1" 
                           style="text-align: center; width:120px; border: solid 2px"
                        >
                        <i class="far fa-file-alt"></i>&nbsp;<strong> Classe</strong>
                        </a>
                    <?php endif; ?>

                    <?php if ($_SESSION['segmento'] == 'FOOD') : ?>
                        <a 
                           title='Cadastro de Adicionais de Produtos' 
                           href="<?php echo base_url('adicionaisFood') ?>" 
                           class="btn btn-light m-1" 
                           style="text-align: center; width:120px; border: solid 2px"
                        >
                        <i class="far fa-file-alt"></i>&nbsp;<strong> Adicionais </strong>
                        </a>
                    <?php endif; ?>
                </div>


                <div class="row justify-content-center" style="margin-top:1%" >
                    <a 
                      title='Cadastrar Produtos' 
                      href="<?php echo base_url('produtos/add'); ?>" 
                      class="btn btn-lg btn-success m-1" 
                      data-whatever="@getbootstrap" 
                      style="height: 100px; width: 230px; text-align: center;"
                    >
                    <i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar Novo</strong>
                    </a>
                    <a 
                      title='Pesquisar Produtos' 
                      href="<?php echo base_url('produtos/pesq') ?>" 
                      class="btn btn-lg btn-primary m-1" 
                      data-whatever="@getbootstrap" 
                      style="height: 100px; width: 230px; text-align: center;"
                      >
                      <i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong>
                      </a>
                    <button 
                       title='Relatório Produtos' 
                       type="button" 
                       class="btn btn-dark btn-lg m-1" 
                       style="height: 100px; width: 230px; text-align: center;" 
                       data-bs-toggle="modal" 
                       data-bs-target="#modal-rel-produtos"
                    ><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong>
                    </button>
                </div>


       
      


        </div>

    </div>
</div>



    <!-- modal Relatório Produtos -->
    <div class="modal fade" id="modal-rel-produtos" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="text-align: center; overflow-x: hidden">
                <BR>
                <h5><strong>Relatório de Produtos e Estoque</strong>
                    <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                        <form class="user" method="POST" action="<?php echo base_url('produtos/dados_rel_produtos'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                            <div class="form-group row" style="text-align: center">

                                <div class="col-md-4">
                                    <label><strong>Tipo Relatório</strong></label>
                                    <select class="form-select form-select-sm" name="tipo_rel">
                                        <option value="listagem">Listagem</option>
                                        <option value="precos">Tabela de Preços</option>
                                        <option value="estFilial">Estoque</option>
                                    </select>

                                </div>

                                <div class="col-md-4">
                                    <label><strong>Ordenar</strong></label>
                                    <select class="form-select form-select-sm" name="ordenar">
                                        <option value="1">Código</option>
                                        <option value="2">Alfabetico</option>
                                    </select>

                                </div>

                                <div class="col-md-4">
                                    <label><strong>Estoque</strong></label>
                                    <select class="form-select form-select-sm" name="estoque">
                                        <option value="0"></option>
                                        <option value="1">Omitir Zero</option>
                                        <option value="2">Negativos</option>
                                    </select>

                                </div>


                            </div>

                            <div class="form-group row" style="text-align: center">

                                <div class="col-md-6">
                                    <label><strong>Grupo</strong></label>
                                    <select class="form-select form-select-sm" name="grupo">
                                        <option value="0"></option>
                                        <?php foreach ($grupos as $grupo) : ?>
                                            <option value="<?php echo $grupo->grupo_prod_id ?>"> <?php echo $grupo->grupo_prod_nome ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>
                                <div class="col-md-6">
                                    <label><strong>Sub-Grupo</strong></label>
                                    <select class="form-select form-select-sm" name="subgrupo">
                                        <option value="0"></option>
                                        <?php foreach ($sub_grupos as $sb) : ?>
                                            <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                            </div>

                            <div class="form-group row" style="text-align: center">

                                <div class="col-md-6">
                                    <label><strong>Marcas</strong></label>
                                    <select class="form-select form-select-sm" name="marcas">
                                        <option value="0"></option>
                                        <?php foreach ($marcas as $marca) : ?>
                                            <option value="<?php echo $marca->marca_id; ?>"><?php echo $marca->marca_nome ?></option>
                                        <?php endforeach; ?>
                                    </select>


                                </div>
                                <div class="col-md-6">
                                    <label><strong>Classificação</strong></label>
                                    <select class="form-select form-select-sm" name="classe">
                                        <option value="0"></option>
                                        <?php foreach ($classificacoes as $classe) : ?>
                                            <option value="<?php echo $classe->classe_id; ?>"><?php echo $classe->classe_nome ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>

                            </div>

                            <p align="center">
                                <button type="submit" class="btn btn-success btn-sm">Buscar Dados</button>
                            </p>

                        </form>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                    </div>
            </div>
        </div>
    </div>



