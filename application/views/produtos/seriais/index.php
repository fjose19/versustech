<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')) : ?>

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


            <?php if ($message = $this->session->flashdata('error')) : ?>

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
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">CONTROLE DE SERIAIS DE PRODUTOS</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos/detalhes/?produto=' . $produtos[0]->prod_id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                <button type="button" title="Adicionar Novo Serial" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-add-serial"><i class="fas fa-plus-square"></i>&nbsp;&nbsp;Adicionar Novo</button>&nbsp;<br>
            </div>

            <!-- Editar Cadastro de Produtos-->
            <?php if (isset($produtos)) : ?>

                <form method="POST" action="<?php echo base_url('produtos/edit/' . $produtos[0]->controle) ?>">

                    <div class="form-group row">


                        <div class="col-md-2">
                            <label><strong>Cód. de Barras</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="prod_cod_barra" id="prod_cod_barra" style="font-weight: bold;" value="<?php echo $produtos['0']->prod_cod_barra; ?>">
                        </div>
                        <div class="col-md-5">
                            <label><strong>Nome do Produto</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="prod_descr" id="prod_descr" style="font-weight: bold;" value="<?php echo $produtos['0']->prod_descr; ?>">
                        </div>
                        <div class="col-md-1">
                            <label><strong>Unidade</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm mt-0" name="prod_und_varejo" id="prod_und_varejo" style="font-weight: bold;" value="<?php echo $produtos['0']->prod_und_varejo; ?>">
                        </div>
                        

                    </div>
                    <div class="form-group row">

                        <div class="col-md-12">


                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                                <table class="dataTable stripe hover" width="100%" cellspacing="0">
                                    <thead style="background-color: #009999; color: #fffafa">
                                        <tr>
                                            <th style="display:none">Controle</th>
                                            <th>Serial</th>
                                            <th>NFe Compra</th>
                                            <th>Dt. NFe</th>
                                            <th>Doc. Saida</th>
                                            <th>Dt. Baixa</th>
                                            <th>Tipo Baixa</th>
                                            <th>Status</th>
                                            <th class='text-sm-right, text-center'>Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php if (isset($dados_serial)) : ?>

                                            <?php foreach ($dados_serial as $row) : ?>
                                                <tr>
                                                    <td style="display:none"><?php echo $row->controle; ?></td>
                                                    <td><?php echo $row->serial; ?></td>
                                                    <td><?php echo $row->num_nfe_compras; ?></td>
                                                    <td><?php echo formata_data_banco_sem_hora($row->dt_nfe_entrada); ?></td>
                                                    <td><?php echo $row->pedido_id; ?></td>
                                                    <td><?php
                                                        if ($row->dt_saida) {
                                                            echo formata_data_banco_sem_hora($row->dt_saida);
                                                        } else {
                                                            echo $row->dt_saida;
                                                        }

                                                        ?>
                                                    </td>
                                                    <td><?php echo $row->tipo_saida; ?></td>

                                                    <?php if ($row->status == 'Disponivel') : ?>
                                                        <td style="color:green"><?php echo $row->status; ?></td>
                                                    <?php endif; ?>
                                                    <?php if ($row->status == 'Baixado') : ?>
                                                        <td style="color:red"><?php echo $row->status; ?></td>
                                                    <?php endif; ?>

                                                    <td class='text-sm-right'>
                                                        <a title="Detalhes" href="javascript(void)" data-toggle="modal" data-target="#detalhe-<?php echo $row->controle; ?>" class="btn btn-sm btn-info"><i class="fas fa-search"></i></a>
                                                        <a title="Baixar Serial" href="javascript(void)" data-toggle="modal" data-target="#baixa-<?php echo $row->controle; ?>" class="btn btn-sm btn-primary"><i class="fas fa-file-download"></i></a>
                                                        <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#del-<?php echo $row->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i></a>
                                                    </td>
                                                </tr>

                                                <!-- modal  Apagar cliente-->
                                                <div class="modal fade" id="del-<?php echo $row->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                                <a class="btn btn-danger btn-sm" href="<?php echo base_url('ProdutosSeriais/del/?prod_id=' . $row->prod_id) . '&controle=' . $row->controle; ?>">Sim</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- modal  baixar serial-->
                                                <div class="modal fade" id="baixa-<?php echo $row->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Baixar Serial</h5>
                                                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">

                                                                <form method="POST" action="<?php echo base_url('ProdutosSeriais/baixa/'); ?>">

                                                                    <div class="row">
                                                                        <div class="col-md-12" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                                                            <span><strong>Dados Baixa Serial</strong></span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class='col-md-12 mt-1'>
                                                                            <label><strong>Chave NFe Saida</strong></label>
                                                                            <input type="text" class="form-control form-control-user form-control-sm" style="text-align:center; font-weight: bold; text-transform:uppercase" name="chave_nfe_sai" id="chave_nfe_sai" autocomplete="off" value="<?php echo set_value('chave_nfe_sai'); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class='col-md-6 mt-1'>
                                                                            <label><strong>Nº Documento</strong></label>
                                                                            <input type="text" class="form-control form-control-user form-control-sm" style="text-align:center; font-weight: bold; text-transform:uppercase" name="pedido_id" id="pedido_id" autocomplete="off" value="<?php echo set_value('pedido_id'); ?>" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <label><strong>Tipo Baixa</strong></label>
                                                                            <select class="custom-select" name="tipo_saida" id="tipo_saida">
                                                                                <option value="Venda">Venda</option>
                                                                                <option value="Transferencia">Transferência</option>
                                                                                <option value="Devolucao">Devolucao</option>
                                                                                <option value="Outros">Outros</option>
                                                                            </select>

                                                                        </div>
                                                                        <div class='col-md-12 mt-1'>
                                                                            <label><strong>Motivo Baixa</strong></label>
                                                                            <input type="text" class="form-control form-control-user" style="text-align:center; font-weight: bold; text-transform:uppercase" name="motivo_status" id="motivo_status" autocomplete="off" value="<?php echo set_value('motivo_status'); ?>" />
                                                                        </div>

                                                                    </div>
                                                                    <br>

                                                                    <input type="hidden" name="prod_id" value="<?php echo $row->prod_id; ?>">
                                                                    <input type="hidden" name="controle" value="<?php echo $row->controle; ?>">

                                                                    <div class="modal-footer">
                                                                        <button class="btn btn-success btn-sm" type="submit">Baixar</button>
                                                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>

                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- modal  baixar serial-->
                                                <div class="modal fade" id="detalhe-<?php echo $row->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Detalhe Dados do Serial</h5>
                                                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">

                                                                <div class="row">
                                                                    <div class="col-md-6" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                                                        <span><strong>Dados Aquisição Serial</strong></span>
                                                                    </div>
                                                                    <div class="col-md-6" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                                                        <span><strong>Dados Baixa Serial</strong></span><br>

                                                                    </div>
                                                                </div>
                                                                <div class="row">

                                                                    <div class="col-md-6">
                                                                        <div class="row">
                                                                            <div class='col-md-12 mt-1'>
                                                                                <strong>Chave NFe Compras</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green"><?php echo $row->chave_nfe ?></span>
                                                                            </div>

                                                                        </div>

                                                                        <div class="row">
                                                                            <div class='col-md-12 mt-1'>
                                                                                <strong>Fornecedor</strong>
                                                                                <?php
                                                                                $fornecedor_serial = $this->core_model->get_by_id('fornecedores', array('franquia' => $_SESSION['franquia'], 'fornecedor_id' => $row->fornecedor_id));
                                                                                ?>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green"><?php echo str_repeat('&nbsp;',6) . $fornecedor_serial->fornecedor_nome_fantasia ?></span><br>

                                                                                <strong>Nº Documento</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green">&nbsp;<?php echo $row->num_nfe_compras ?></span><br>

                                                                                <strong>Data Aquisição</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green"><?php echo formata_data_banco_sem_hora($row->dt_nfe_entrada); ?></span><br>

                                                                                <?php
                                                                                $usuario_lcto_serial = $this->core_model->get_by_id('users', array('id' => $row->user_id_entrada));
                                                                                ?>
                                                                                <strong>Usuário Lcto&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green">&nbsp;<?php echo $usuario_lcto_serial->first_name . '&nbsp;' . $usuario_lcto_serial->last_name; ?></span><br>

                                                                                <strong>Observações</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:green"><?php echo $row->obs; ?></span><br>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="row">
                                                                            <div class='col-md-12 mt-1'>
                                                                                <strong>Chave NFe Saida</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:red"><?php echo $row->chave_nfe_sai ?></span>
                                                                            </div>

                                                                        </div>

                                                                        <div class="row">
                                                                            <div class='col-md-12 mt-1'>
                                                                                
                                                                                <strong>Nº Documento</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:red">&nbsp;<?php echo $row->pedido_id ?></span><br>

                                                                                <strong>Tipo Baixa</strong>
                                                                                <span style="text-align:center; font-weight: bold; color:red"><?php echo str_repeat('&nbsp;',7) . $row->tipo_saida; ?></span><br>
                                                                               

                                                                                <strong>Data Baixa</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:red"><?php echo  str_repeat('&nbsp;',7) . formata_data_banco_sem_hora($row->dt_saida); ?></span><br>

                                                                                <?php
                                                                                $usuario_lcto_serial_saida = $this->core_model->get_by_id('users', array('id' => $this->input->post('user_id_saida')));
                                                                                ?>
                                                                                <strong>Usuário Lcto&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                                                                <span style="text-align:center; font-weight: bold; text-transform:uppercase; color:red">&nbsp;<?php echo str_repeat('&nbsp;',0) . $usuario_lcto_serial->first_name . '&nbsp;' . $usuario_lcto_serial->last_name; ?></span><br>

                                                                                
                                                                                <strong>Motivo Baixa</strong>
                                                                                <span style="text-align:center; font-weight: bold; color:red"><?php echo str_repeat('&nbsp;',3) . $row->motivo_status; ?></span><br>
                                                                            </div>
                                                                        </div>


                                                                    </div>



                                                                    <div class="modal-footer">
                                                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                                        <button class="btn btn-primary btn-sm" type="button" id="imprimirserial">Imprimir</button>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php endforeach; ?>

                                            <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>

                </form>

            <?php endif; ?>


            <!-- modal  Cadastrar Seriais-->
            <div class="modal fade" id="modal-add-serial" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Cadastrando Seriais</h5>
                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">


                            <form method="POST" action="<?php echo base_url('ProdutosSeriais/add'); ?>">

                                <div class="row">
                                    <div class="col-md-12" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                        <span><strong>Dados Compra do Produto</strong></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class='col-md-12 mt-1'>
                                        <label><strong>Chave NFe</strong></label>
                                        <input type="text" class="form-control form-control-user" style="text-align:center; font-weight: bold; text-transform:uppercase" name="chave_nfe" id="chave_nfe" autocomplete="off" value="<?php echo set_value('chave_nfe'); ?>" />
                                    </div>
                                    <div class="col-md-12">
                                        <label><strong>Fornecedor</strong></label>
                                        <select class="custom-select" name="fornecedor_id" id="fornecedor_id">
                                            <?php foreach ($fornecedores as $fornecedor) : ?>
                                                <option value="<?php echo $fornecedor->fornecedor_id; ?>"> <?php echo $fornecedor->fornecedor_nome_fantasia; ?> </option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>
                                    <div class='col-md-4 mt-1'>
                                        <label><strong>Num. NFe</strong></label>
                                        <input type="text" class="form-control form-control-user" style="text-align:center; font-weight: bold; text-transform:uppercase" name="num_nfe_compras" id="num_nfe_compras" autocomplete="off" value="<?php echo set_value('num_nfe_compras'); ?>" />
                                    </div>
                                    <div class='col-md-5 mt-1'>
                                        <label><strong>Dt. Compra</strong></label>
                                        <input type="date" class="form-control form-control-date date" style="text-align:center; font-weight: bold;" name="dt_nfe_entrada" id="dt_nfe_entrada" autocomplete="off" value="<?php echo set_value('dt_nfe_entrada'); ?>" />
                                    </div>

                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                        <span><strong>Serial</strong></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class='col-md-12 mt-1'>
                                        <textarea name="serial" id="serial" class="form-control  col-md-12 mt-2" rows="3" autocomplete="off"></textarea>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12" style="border: 2px solid #A9A9A9; text-align:center; background-color: #808080; color: black; font-size: larger;">
                                        <span><strong>Observações sobre sereais deste Produto</strong></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class='col-md-12 mt-1'>
                                        <textarea name="obs" id="obs" class="form-control  col-md-12 mt-2" rows="3" autocomplete="off"></textarea>
                                    </div>
                                </div>

                                <input type="hidden" name="prod_id" value="<?php echo $produtos['0']->prod_id; ?>">
                                <input type="hidden" name="ean" value="<?php echo $produtos['0']->prod_cod_barra; ?>">

                                <div class="modal-footer">
                                    <button class="btn btn-success btn-sm" type="submit">Gravar</Button>
                                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Sair</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>










            </div>
        </div>
    </div>

    <div class="imprimir_serial" style="display: none;"></div>