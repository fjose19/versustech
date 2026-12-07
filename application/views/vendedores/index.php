<div class="container" style="margin-top:200px">
    <div class="card shadow mb-4">
        
        <div class="card-header py-3 bg-white d-flex flex-column flex-md-row justify-content-between align-items-center" style="border-bottom: 2px solid #009999;">
            <h4 class="m-0 font-weight-bold text-dark text-uppercase mb-3 mb-md-0">
                <i class="fas fa-users text-info mr-2"></i> Cadastro de Vendedores
            </h4>
            <div class="d-flex flex-wrap justify-content-center border-0 p-0 m-0">
                <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning mr-2 mb-2 mb-md-0 shadow-sm">
                    <i class="fas fa-arrow-circle-left mr-1"></i> Voltar
                </a>
                <a title="Cadastrar Novo Vendedor" href="<?php echo base_url('vendedores/add'); ?>" class="btn btn-sm btn-success mr-2 mb-2 mb-md-0 shadow-sm">
                    <i class="fas fa-plus-circle mr-1"></i> Novo Vendedor
                </a>
                <a title="Gerar Relatório em PDF" href="<?php echo base_url('vendedores/pdf_rel_vendedores'); ?>" target="_blank" class="btn btn-sm btn-outline-dark mb-2 mb-md-0 shadow-sm">
                    <i class="fas fa-file-pdf mr-1"></i> Relatório
                </a>
            </div>
        </div>

        <div class="card-body bg-light">
            <div class="table-responsive p-1">
                <table class="table table-bordered table-striped table-hover dataTable w-100 m-0" cellspacing="0">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th class="text-center" style="width: 10%">Id</th>
                            <th>Nome do Vendedor</th>
                            <th class="text-center" style="width: 35%">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tab_vendedor as $vendedor) : ?>
                            <tr>
                                <td class="text-center font-weight-bold align-middle"><?php echo $vendedor->id; ?></td>
                                <td class="align-middle text-uppercase"><?php echo $vendedor->nome; ?></td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center flex-wrap btn-group-sm">
                                        <a title="Imprimir Cartão com Código de Barras" 
                                           href="<?php echo base_url('vendedores/printOperador?id=' . $vendedor->id); ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-dark mr-1 my-1 shadow-sm">
                                            <i class="fas fa-barcode mr-1"></i> Cartão
                                        </a>

                                        <a title="Alterar Registro" 
                                           href="<?php echo base_url('vendedores/edit/' . $vendedor->controle); ?>" 
                                           class="btn btn-sm btn-primary mr-1 my-1 shadow-sm">
                                            <i class="fas fa-pencil-alt mr-1"></i> Editar
                                        </a>

                                        <button title="Apagar Registro" 
                                                type="button"
                                                data-toggle="modal" 
                                                data-target="#emp-<?php echo $vendedor->controle; ?>" 
                                                class="btn btn-sm btn-danger my-1 shadow-sm">
                                            <i class="fas fa-trash-alt mr-1"></i> Apagar
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="emp-<?php echo $vendedor->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel-<?php echo $vendedor->controle; ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="modalLabel-<?php echo $vendedor->controle; ?>">
                                                <i class="fas fa-exclamation-triangle mr-2"></i> Atenção!
                                            </h5>
                                            <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body text-center p-4">
                                            <p class="mb-1">Você tem certeza que deseja remover o vendedor?</p>
                                            <strong class="text-uppercase text-dark font-size-large"><?php echo $vendedor->nome; ?></strong>
                                            <p class="text-muted small mt-2 mb-0">Esta operação não poderá ser desfeita.</p>
                                        </div>
                                        <div class="modal-footer bg-light justify-content-between">
                                            <button class="btn btn-secondary btn-sm px-3" type="button" data-dismiss="modal">Não, Cancelar</button>
                                            <a class="btn btn-danger btn-sm px-4 shadow-sm" href="<?php echo base_url('vendedores/del/' . $vendedor->controle); ?>">Sim, Apagar</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>