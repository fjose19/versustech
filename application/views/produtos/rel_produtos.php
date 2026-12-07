

<div class="container">


    <div style=" width: 100%; margin-top: 10%; margin-left: 0%; ">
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
                    <strong style=" font-size: x-large">RELATÓRIOS DE PRODUTOS e ESTOQUE</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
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

            </div

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Relatório de Produtos e Estoque</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left ">

                                    <form class="user" method="POST" action="<?php echo base_url('produtos/dados_rel_produtos'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">


                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-4">
                                                <label><strong>Tipo Relatório</strong></label>
                                                <select class="custom-select" name="tipo_rel">
                                                    <option value="listagem">Listagem</option>
                                                    <option value="precos">Tabela de Preços</option>
                                                    <option value="estFilial">Estoque</option>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Ordenar</strong></label>
                                                <select class="custom-select" name="ordenar">
                                                    <option value="1">Código</option>
                                                    <option value="2">Alfabetico</option>
                                                </select>                                               

                                            </div>

                                            <div class="col-md-4">
                                                <label><strong>Estoque</strong></label>
                                                <select class="custom-select" name="estoque">
                                                    <option value="0"></option>
                                                    <option value="1">Omitir Zero</option>
                                                    <option value="2">Negativos</option>
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-6">
                                                <label ><strong>Grupo</strong></label>
                                                <select class="custom-select" name="grupo">
                                                    <option value="0"></option>
                                                    <?php foreach ($grupos as $grupo) :?> 
                                                    <option value="<?php echo $grupo->grupo_prod_id ?>"> <?php echo $grupo->grupo_prod_nome ?></option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                            </div>
                                            <div class="col-md-6">
                                                <label ><strong>Sub-Grupo</strong></label>
                                                <select class="custom-select" name="subgrupo">
                                                    <option value="0"></option>
                                                    <?php foreach ($sub_grupos as $sb) :?> 
                                                       <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                                    <?php endforeach;?>
                                                </select>                                               
                                            </div>
                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-6">
                                                <label ><strong>Marcas</strong></label>
                                                <select class="custom-select" name="marcas">
                                                    <option value="0"></option>
                                                    <?php foreach ($marcas as $marca) :?> 
                                                    <option value="<?php echo $marca->marca_id; ?>"  ><?php echo $marca->marca_nome ?></option>
                                                    <?php endforeach;?>
                                                </select>                                               

                                                
                                            </div>
                                            <div class="col-md-6">
                                                <label ><strong>Classificação</strong></label>
                                                <select class="custom-select" name="classe">
                                                    <option value="0"></option>
                                                    <?php foreach ($classificacoes as $classe) :?> 
                                                    <option value="<?php echo $classe->classe_id; ?>" ><?php echo $classe->classe_nome ?></option>
                                                    <?php endforeach;?>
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


            </div>
        </div

    </div>     

