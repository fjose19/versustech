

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
                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">CONTROLE DE PRODUTOS</strong><br>
                    <strong style="text-align: center; font-size: 15px">Grupo de Produtos</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Marca' href="<?php echo base_url('grupoProdutos/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-plus-circle"></i><br>&nbsp<strong>Cadastrar Nova</strong></a>
                    <a title='Pesquisar Marca' href="<?php echo base_url('grupoProdutos/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Marca' href="<?php echo base_url('grupoProdutos/pdf_rel_grupos'); ?>" target="_blank" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>

                <div class="card-body">

                    <!-- modal pesquisa cliente   -->
                    <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                    <table class="table table-bordered table-responsive-sm" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Descrição</th>
                                                <th>Ncm</th>
                                                <th>Cfop</th>
                                                <th>Icms</th>
                                                <th>% Lucro</th>
                                                <th class='text-sm-right, text-center'>Ações</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php foreach ($tab_grupo as $grupo): ?>
                                                <tr>
                                                    <td><?php echo $grupo->grupo_prod_id; ?></td>
                                                    <td><?php echo $grupo->grupo_prod_nome; ?></td>
                                                    <td><?php echo $grupo->grupo_prod_ncm; ?></td>
                                                    <td><?php echo $grupo->grupo_prod_cfop; ?></td>
                                                    <td><?php echo $grupo->grupo_prod_icms; ?></td>
                                                    <td><?php echo $grupo->grupo_prod_lucro; ?></td>
                                                    <td class='text-sm-right'>
                                                        <a title="Alterar Registro" href="<?php echo base_url('grupoProdutos/edit/' . $grupo->controle); ?>" class="btn btn-sm btn-primary"><i class="fas fa-pencil-alt"></i></a>&nbsp;
                                                        <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $grupo->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i></a>
                                                    </td>
                                                </tr>

                                                <!-- modal  Apagar cliente-->
                                            <div class="modal fade" id="emp-<?php echo $grupo->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Apagando Registro</h5>
                                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                                            <a class="btn btn-danger btn-sm" href="<?php echo base_url('grupoProdutos/del/' . $grupo->controle); ?>">Sim</a>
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
            </div

        </div>     

