<div class="container" style="margin-top:200px">
    <div class="card shadow mb-4">
        
        <div class="card-header py-3 bg-white d-flex flex-column flex-md-row justify-content-between align-items-center" style="border-bottom: 2px solid #009999;">
            <h4 class="m-0 font-weight-bold text-dark text-uppercase mb-3 mb-md-0">
                <i class="fas fa-user-tie text-info mr-2"></i> 
                <?php echo isset($tab_vendedor) ? 'Editar Vendedor' : 'Cadastro de Vendedores'; ?>
            </h4>
            <div>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('vendedores'); ?>" class="btn btn-sm btn-warning mr-2 shadow-sm">
                    <i class="fas fa-arrow-circle-left mr-1"></i> Voltar
                </a>
                <button type="submit" form="form-grupo-add" class="btn btn-success btn-sm shadow-sm">
                    <i class="fas fa-save mr-1"></i> Salvar dados
                </button>
            </div>
        </div>

        <div class="card-body bg-light">
            <form class="user" method="POST" id="form-grupo-add" name="form_add">
                
                <div class="card shadow-sm mb-4 border-left-info">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-info text-uppercase mb-3">Dados de Acesso</h6>
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label class="font-weight-bold text-secondary">Nome do Vendedor</label>
                                <input type="text" class="form-control" name="nome" value="<?php echo isset($tab_vendedor) ? $tab_vendedor->nome : set_value('nome'); ?>" placeholder="Ex: JOÃO SILVA">
                                <?php echo form_error('nome', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-bold text-secondary">Senha</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="pws" id="pws" value="<?php echo isset($tab_vendedor) ? $tab_vendedor->pws : ''; ?>" placeholder="Digite a senha" autocomplete="false">
                                    <div class="input-group-append">
                                        <button class="btn btn-info" type="button" id="btnGerarSenha" title="Gerar Senha Aleatória">
                                            <i class="fas fa-key"></i> Gerar
                                        </button>
                                    </div>
                                </div>
                                <?php echo form_error('pws', '<small class="form-text text-danger">', '</small>') ?>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4 border-left-primary">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary text-uppercase mb-3">Limites de Desconto (%)</h6>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold text-secondary">Desc. Máximo Varejo</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" class="form-control" name="venda_desc_varejo" value="<?php echo isset($tab_vendedor) ? $tab_vendedor->venda_desc_varejo : set_value('venda_desc_varejo', '0.00'); ?>">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                                <?php echo form_error('venda_desc_varejo', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold text-secondary">Desc. Máximo Atacado</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" class="form-control" name="venda_desc_atacado" value="<?php echo isset($tab_vendedor) ? $tab_vendedor->venda_desc_atacado : set_value('venda_desc_atacado', '0.00'); ?>">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                                <?php echo form_error('venda_desc_atacado', '<small class="form-text text-danger">', '</small>') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-2 border-left-success">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-success text-uppercase mb-4">Permissões & Status do Sistema</h6>
                        
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3">
                            
                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Vendedor Ativo</span>
                                        <small class="text-muted">Permite login no sistema</small>
                                    </div>
                                    <div class="custom-control custom-switch custom-switch-md">
                                        <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" value="1" 
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->ativo == 1) ? 'checked' : (!isset($tab_vendedor) ? 'checked' : ''); ?>>
                                        <label class="custom-control-label" for="ativo"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Supervisor</span>
                                        <small class="text-muted font-small">Acesso a gerência</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="supervisor" name="supervisor" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->supervisor == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="supervisor"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Apaga Item PDV</span>
                                        <small class="text-muted font-small">Excluir produtos da venda</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="apaga_item_pdv" name="apaga_item_pdv" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->apaga_item_pdv == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="apaga_item_pdv"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Cancelar Cupom PDV</span>
                                        <small class="text-muted font-small">Apagar venda inteira</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="apaga_pdv" name="apaga_pdv" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->apaga_pdv == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="apaga_pdv"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Relatórios CCX</span>
                                        <small class="text-muted font-small">Acesso a relatórios CCX</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="acessa_ccx_rel" name="acessa_ccx_rel" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->acessa_ccx_rel == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="acessa_ccx_rel"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Baixar Cta. Receber</span>
                                        <small class="text-muted font-small">Liquidar títulos</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="BAIXACTARECEBER" name="BAIXACTARECEBER" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->BAIXACTARECEBER == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="BAIXACTARECEBER"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Acessar Cta. Receber</span>
                                        <small class="text-muted font-small">Visualizar financeiro</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="ACESSA_CTA_RECEBER" name="ACESSA_CTA_RECEBER" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->ACESSA_CTA_RECEBER == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="ACESSA_CTA_RECEBER"></label>
                                    </div>
                                </div>
                            </div>


                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Altera Venda</span>
                                        <small class="text-muted font-small">Altera Meios de Pagamento</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="altera_fatura" name="altera_fatura" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->altera_fatura == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="altera_fatura"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="col mb-4">
                                <div class="p-3 bg-white rounded border d-flex align-items-center justify-content-between shadow-sm">
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">Envia Notificações</span>
                                        <small class="text-muted font-small">Notifica Ações</small>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="envia_notificacao" name="envia_notificacao" value="S"
                                            <?php echo (isset($tab_vendedor) && $tab_vendedor->envia_notificacao == 'S') ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="envia_notificacao"></label>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>  