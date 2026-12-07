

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
            <p style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important">
            <div class="card shadow mb-4" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE PRODUTOS e ESTOQUE</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">
                    <a title='Cadastro de Grupos' href="<?php echo base_url('grupoProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Grupos</strong></a>
                    <a title='Cadastro de Sub Grupos' href="<?php echo base_url('SubGrupos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Sub Grupos</strong></a>
                    <a title='Cadastro de Marcas' href="<?php echo base_url('marcaProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Marcas</strong></a>
                    <a title='Cadastro de Kits' href="#" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Kits</strong></a>
                    <a title='Cadastro de Classificacao' href="<?php echo base_url('classeProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Classificação</strong></a>                
                </div>


                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Produtos' href="<?php echo base_url('produtos/pesq') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="#" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>


            </div

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                <table class="table table-bordered table-responsive-sm" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Cod. Barras</th>
                                            <th>Descrição</th>
                                            <th>Tipo Cadastro</th>
                                            <th>Kit</th>
                                            <th class='text-sm-right, text-center' style="height: 20px !important">Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($produtos as $produto): ?>
                                            <tr>
                                                <td><?php echo $produto->prod_id; ?></td>
                                                <td><?php echo $produto->prod_cod_barra; ?></td>
                                                <td><?php echo $produto->prod_descr; ?></td>
                                                <td><?php echo ($produto->prod_tipo_cad == 'S' ? 'Servico' : 'Produto') ?></td>
                                                <td><?php echo ($produto->prod_kit == 1 ? 'Kit' : '') ?></td>
                                                <td class='text-sm-right'>

                                                    <a title="Pesquisar Preço"  href="javascript(void)" data-toggle="modal" data-target="#precos-<?php echo $produto->prod_id ;?>" class='btn btn-sm btn-info'><i class="fas fa-money-bill-alt"></i></a>
                                                    <a title="Estoque do Produto" href="javascript(void)" data-toggle="modal" data-target="#est-<?php echo $produto->controle; ?>" class="btn btn-sm btn-secondary" style=" width:20%; height: 2% !important"><i class="fas fa-layer-group"></i></a>
                                                    <a title="Alterar Registro" href="<?php echo base_url('produtos/edit/' . $produto->controle); ?>" class="btn btn-sm btn-primary" style=" width: 20%; height: 2% !important"><i class="fas fa-pencil-alt"></i></a>&nbsp;
                                                    <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $produto->controle; ?>" class="btn btn-sm btn-danger" style=" width:20%; height: 2% !important"><i class="fas fa-minus-circle"></i></a>
                                                </td>
                                            </tr>

                                            <!-- modal  Apagar cliente-->
                                        <div class="modal fade" id="emp-<?php echo $produto->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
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
                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('Produtos/del/' . $produto->controle); ?>">Sim</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- modal  Estoque-->
                                        <div class="modal fade" id="est-<?php echo $produto->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                        $estoque = $this->Produtos_model->estoque_filial(array('prod_id' => $produto->prod_id));
                                                        ?>

                                                        <center><h6><strong><?php echo $produto->prod_descr ?></strong></h6></center>

                                                        <br>
                                                        <?php foreach ($estoque as $qtde): ?>

                                                        
                                                            <fieldset class="mt-4 border p-2" style="text-align: center">

                                                                    <legend class="font-small" style="color: white; align-content: center"><i class="fas fa-map-marker-alt">&nbsp;<strong> <?php echo $qtde->filial_nome_fantasia ?></strong></i></legend>

                                                       
                                                                        <div class="col-md-2" style="text-align: center; align-items: center">
                                                                            <label style="color: white"><strong>Qtde</strong></label>
                                                                            <input type="text" class="form-control form-control-user money2"  name="quantidade"  value="<?php echo $qtde->quantidade; ?>">
                                                                        </div>

                                                       
                                                             </fieldset>

                                                        <?php endforeach; ?>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- tabela de precos -->   
                                        <div class="modal fade" id="precos-<?php echo $produto->prod_id ;?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="overflow:auto">
                                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                <div class="modal-content" style="background-color: #858796; color: #ffffff; overflow:auto;">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Tabela de Preços das Filiais</h5>
                                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body" >

                                        
                                                        <?php
                                                           $tab_precos_all = $this->Produtos_model->tabPrecos(array('produtos_precos.prod_id' => $produto->prod_id, 'produtos_precos.franquia' => $usuario_logado->franquia));
                                                        ?>

                                                        
                                                        <center><h6><strong><?php echo $produto->prod_descr ?></strong></h6></center>

                                                        <br>
                                                        
                                                         <form class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                             
                                                             <?php foreach ($tab_precos_all as $tabPrecos): ?>
                                                             
                                                             
                                                                    <fieldset class="mt-4 border p-2">

                                                                            <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> <?php echo $tabPrecos->filial_nome_fantasia?></strong></i></legend>

                                                                            <div class="form-group row">

                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>P. Vista</strong></label>
                                                                                    <input type="text" class="form-control form-control-user money2" id="money" name="preco_vv"  value="<?php echo $tabPrecos->preco_vv; ?>">
                                                                                </div>

                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>P. Prazo</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="preco_vp"  value="<?php echo $tabPrecos->preco_vp; ?>">
                                                                                </div>

                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>P. Atacado</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="preco_va"  value="<?php echo $tabPrecos->preco_va; ?>">
                                                                                </div>
                                                                                
                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>Qtde</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="qtde_atacado"  value="<?php echo $tabPrecos->qtde_atacado; ?>">
                                                                                </div>

                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>P.Custo</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="preco_c"  value="<?php echo $tabPrecos->preco_c; ?>">
                                                                                </div>
                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>% Lucro</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="lucro_margem"  value="<?php echo $tabPrecos->lucro_margem ;?>">
                                                                                </div>
                                                                                <div class="col-md-2">
                                                                                    <label style="color: white"><strong>Lucro Unit</strong></label>
                                                                                    <input type="text" class="form-control form-control-user" name="lucro_margem"  value="<?php echo $tabPrecos->lucro_unit ;?>">
                                                                                </div>

                                                                            </div>

                                                                        </fieldset>

                                                                <?php endforeach;?>
                                                            
                                                            
                                                        </form>
                                                        
                                                       

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                            </div>
                        </div>
                    </div>
                </div>




            </div>
        </div>

    </div>     

