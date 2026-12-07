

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

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                                <table class="dataTable" width="100%" cellspacing="0">
                                    <thead style="background-color: #009999; color: #fffafa">
                                        <tr>
                                            <th style=" width: 15%; height: 20px !important">CNPJ</th>
                                            <th style=" width: 15%; height: 20px !important">Insc. Estadual</th>
                                            <th style=" width: 20%; height: 20px !important">Nome Fantasia</th>
                                            <th style=" width: 15%; height: 20px !important">Email</th>
                                            <th style=" width: 5%; height: 20px !important">Fone</th>
                                            <th class='text-sm-right, text-center' style="height: 20px !important">Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($tab_fornecedor as $fornecedor): ?>
                                            <tr>
                                                <td style=" width: 15%; height: 2% !important"><?php echo $fornecedor->fornecedor_cnpj; ?></td>
                                                <td style=" width: 15%; height: 2% !important"><?php echo $fornecedor->fornecedor_ie; ?></td>
                                                <td style=" width: 20%; height: 2% !important"><?php echo $fornecedor->fornecedor_nome_fantasia; ?></td>
                                                <td style=" width: 20%; height: 2% !important"><?php echo $fornecedor->fornecedor_email; ?></td>
                                                <td style=" width: 15%; height: 2% !important"><?php echo $fornecedor->fornecedor_celular; ?></td>
                                                <td class='text-sm-right'>
                                                    <a title="Alterar Registro" href="<?php echo base_url('fornecedores/edit/' . $fornecedor->controle); ?>" class="btn btn-sm btn-primary" style=" width: 20%; height: 2% !important"><i class="fas fa-user-edit"></i></a>&nbsp;
                                                    <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $fornecedor->controle; ?>" class="btn btn-sm btn-danger" style=" width:20%; height: 2% !important"><i class="fas fa-user-minus"></i></a>
                                                </td>
                                            </tr>

                                            <!-- modal  Apagar cliente-->
                                        <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $fornecedor->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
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
                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('fornecedores/del/' . $fornecedor->controle); ?>">Sim</a>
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

