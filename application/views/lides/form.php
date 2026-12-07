<div class="container-fluid py-5 bg-main-wrapper rounded-4" style="margin-top:200px">
    <!-- Cabeçalho Principal -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-gradient-primary-soft text-primary rounded-4 p-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <i class="fas fa-layer-group fa-lg"></i>
            </div>
            <div>
                <h1 class="h3 mb-1 fw-bold text-gray-800"><?php echo $titulo; ?></h1>
                <p class="text-muted mb-0 small">Gerenciamento e parametrização operacional do lide</p>
            </div>
        </div>
        <a href="<?php echo base_url('LidesOperacional'); ?>" class="btn btn-white btn-md shadow-sm border rounded-3 px-3 transition-all hover-translate bg-white text-secondary">
            <i class="fas fa-arrow-left fa-sm me-2"></i> Voltar
        </a>
    </div>

    <!-- Card Formulário -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            <form id="formLide">
                <input type="hidden" name="controle" id="controle" value="<?php echo isset($lide) ? $lide->controle : ''; ?>">

                <!-- Seção 1: Identificação (Fundo sutil integrado) -->
                <div class="p-4 rounded-4 bg-section-gray mb-5" style="border-radius: 16px;">
                    <div class="row g-4">
                        <div class="col-12">
                            <h5 class="text-dark fw-bold mb-1 d-flex align-items-center gap-2">
                                <i class="fas fa-id-card text-primary"></i> Identificação Primária
                            </h5>
                            <p class="text-muted small mb-0">Insira as informações de contato do novo lide operacional</p>
                            <hr class="my-3 bg-secondary opacity-25">
                        </div>

                        <div class="col-md-7">
                            <div class="form-floating">
                                <input type="text" class="form-control form-control-modern bg-white" name="nome" id="nome" placeholder="Ex: João Silva Pereira" required value="<?php echo isset($lide) ? $lide->nome : ''; ?>">
                                <label for="nome" class="fw-semibold text-secondary">Nome Completo <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        
                        <div class="col-md-5">
                            <div class="form-floating">
                                <input type="text" class="form-control form-control-modern bg-white sp_celulares" name="whatsapp" id="whatsapp" placeholder="Ex: (11) 99999-9999" required value="<?php echo isset($lide) ? $lide->whatsapp : ''; ?>">
                                <label for="whatsapp" class="fw-semibold text-secondary">WhatsApp / Celular <span class="text-danger">*</span></label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seção 2: Parâmetros Operacionais -->
                <div class="row g-3 mb-5">
                    <div class="col-12">
                        <h5 class="text-dark fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="fas fa-sliders-h text-primary"></i> Parâmetros Operacionais
                        </h5>
                        <p class="text-muted small mb-3">Ative ou desative as diretrizes operacionais deste lide</p>
                    </div>

                    <!-- Item 1: Venda Cancelada -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="vendaCancelada" name="vendaCancelada" value="S" <?php echo (isset($lide) && $lide->vendaCancelada == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-ban fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Venda Cancelada</div>
                                    <span class="text-muted" style="font-size: 11px;">Restringe vendas descontinuadas</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Item 2: Venda Alterada -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="vendaAlterada" name="vendaAlterada" value="S" <?php echo (isset($lide) && $lide->vendaAlterada == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-edit fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Venda Alterada</div>
                                    <span class="text-muted" style="font-size: 11px;">Permite modificações pós-venda</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Item 3: Apontamento CCx -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="apontamentoCCx" name="apontamentoCCx" value="S" <?php echo (isset($lide) && $lide->apontamentoCCx == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-calculator fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Apontamento CCx</div>
                                    <span class="text-muted" style="font-size: 11px;">Módulo de caixa vinculado</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Item 4: Fechamento CCx -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="fechamentoCCx" name="fechamentoCCx" value="S" <?php echo (isset($lide) && $lide->fechamentoCCx == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-lock fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Fechamento CCx</div>
                                    <span class="text-muted" style="font-size: 11px;">Exige fechamento operacional</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Item 5: Recebimento Sangrias -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="recebimentoSangrias" name="recebimentoSangrias" value="S" <?php echo (isset($lide) && $lide->recebimentoSangrias == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-hand-holding-usd fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Recebimento Sangrias</div>
                                    <span class="text-muted" style="font-size: 11px;">Retiradas de caixa autorizadas</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Item 6: Sangria Alterada -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="sangriaAlterada" name="sangriaAlterada" value="S" <?php echo (isset($lide) && $lide->sangriaAlterada == 'S') ? 'checked' : ''; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-exchange-alt fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Sangria Alterada</div>
                                    <span class="text-muted" style="font-size: 11px;">Log de correções em sangrias</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Seção 3: Situação Cadastral (Fundo de Destaque Técnico) -->
                <div class="row g-4 align-items-center bg-section-gray rounded-4 p-4 mb-4" style="border-radius: 16px;">
                    
                
                   <!-- Item 6: Sangria Alterada -->
                    <div class="col-md-4">
                        <label class="w-100 m-0">
                            <input type="checkbox" class="op-check-input d-none" id="situacao" name="situacao" value="1" <?php echo (isset($lide) && $lide->situacao == '1') ? 'checked' : '0'; ?>>
                            <div class="op-card op-card-body p-3 d-flex align-items-center gap-3">
                                <div class="op-icon-box bg-light text-secondary rounded-3">
                                    <i class="fas fa-play fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ml-2">
                                    <div class="fw-bold text-dark small">Lide Ativo</div>
                                    <span class="text-muted" style="font-size: 11px;">Ativado ou Desativado</span>
                                </div>
                            </div>
                        </label>
                    </div>

                
                    
                    <div class="col-md-8">
                        <div class="form-floating">
                            <input type="text" class="form-control form-control-modern border-0 bg-white" name="motivoSituacao" id="motivoSituacao" placeholder="Motivo" value="<?php echo isset($lide) ? $lide->motivoSituacao : ''; ?>">
                            <label for="motivoSituacao" class="fw-semibold text-secondary">Descreva o motivo da situação atual</label>
                        </div>
                    </div>
                </div>

                <!-- Painel de Ações -->
                <div class="d-flex align-items-center justify-content-end gap-3 mt-4 pt-4 border-top">
                    <a href="<?php echo base_url('LidesOperacional'); ?>" class="btn btn-light border btn-lg px-4 fs-6 rounded-3 text-secondary transition-all hover-translate">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-success btn-lg px-5 fs-6 rounded-3 transition-all shadow d-flex align-items-center gap-2 hover-translate" id="btnSalvar">
                        <i class="fas fa-save"></i> <span>Salvar Registro</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>