

<div class="container-fluid" id="dashboardCobrancaIndividual" style="margin-top:200px">
    
    <!-- Seletor de Cliente e Busca -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">SELECIONE OU BUSQUE O CLIENTE</label>
                            <select id="selectClienteCobranca" class="form-select form-select-lg shadow-sm" onchange="carregarDadosCliente(this.value)">
                                <option value="">Pesquisar por nome ou CPF/CNPJ...</option>
                                <!-- Exemplo estático para teste -->
                                <option value="1">João da Silva (Exemplo)</option>
                                <option value="2">Maria Oliveira (Exemplo)</option>
                            </select>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <button class="btn btn-primary px-4 shadow-sm" onclick="abrirModalNovaCobranca()">
                                <i class="fa-solid fa-plus me-1"></i> Registrar Nova Cobrança
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção de Resumo / KPIs do Cliente -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm bg-gradient-primary text-white h-100">
                <div class="card-body">
                    <div class="text-xs fw-bold text-uppercase opacity-75 mb-1">Total de Cobranças Realizadas</div>
                    <div class="h3 mb-0 fw-bold" id="kpiQtdeCobrancas">0</div>
                    <small class="opacity-75">Histórico geral do cliente</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm bg-gradient-success text-white h-100">
                <div class="card-body">
                    <div class="text-xs fw-bold text-uppercase opacity-75 mb-1">Contratos / Parcelas Ativas</div>
                    <div class="h3 mb-0 fw-bold" id="kpiQtdeContratos">0</div>
                    <small class="opacity-75">Títulos em aberto/atraso</small>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-xs fw-bold text-muted text-uppercase mb-2">Canais de Atendimento Utilizados</div>
                    <div class="d-flex justify-content-around text-center py-2">
                        <div class="border-end pe-4">
                            <span class="d-block text-muted small"><i class="fa-brands fa-whatsapp text-success me-1"></i> WhatsApp</span>
                            <span class="h5 fw-bold text-dark" id="tipoWpp">0</span>
                        </div>
                        <div class="border-end pe-4">
                            <span class="d-block text-muted small"><i class="fa-solid fa-phone text-primary me-1"></i> Telefônico</span>
                            <span class="h5 fw-bold text-dark" id="tipoTel">0</span>
                        </div>
                        <div>
                            <span class="d-block text-muted small"><i class="fa-solid fa-store text-warning me-1"></i> Presencial</span>
                            <span class="h5 fw-bold text-dark" id="tipoPres">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloco Destacado: Dados da Última Cobrança e Retorno -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Status da Última Interação</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 border-end">
                            <span class="text-muted d-block small">Data / Hora da Ação</span>
                            <span class="fw-bold text-dark" id="ultimaDtCobranca">-</span>
                        </div>
                        <div class="col-md-3 border-end">
                            <span class="text-muted d-block small">Canal Utilizado</span>
                            <span class="fw-bold text-dark" id="ultimoCanal">-</span>
                        </div>
                        <div class="col-md-3 border-end">
                            <span class="text-muted d-block small">Operador Responsável</span>
                            <span class="fw-bold text-dark" id="ultimoOperador">-</span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted d-block small">Retorno / Resposta do Cliente</span>
                            <span class="badge bg-info text-dark mt-1" id="ultimoRetorno" style="font-size: 0.9rem;">Aguardando histórico</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela de Contratos, Parcelas e Contagem de Cobranças -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark">Detalhamento de Contratos, Parcelas e Histórico de Cobrança</h6>
                    <span class="badge bg-secondary" id="badgeTotalParcelas">0 Registros</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelaParcelasCliente">
                            <thead class="table-light">
                                <tr>
                                    <th>Contrato / Fatura</th>
                                    <th>Parcela</th>
                                    <th>Vencimento</th>
                                    <th>Valor Saldo</th>
                                    <th>Dias Atraso</th>
                                    <th class="text-center">Qtde. Cobranças Vinculadas</th>
                                    <th class="text-end">Ações Rápidas</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyParcelasCliente">
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Selecione um cliente acima para carregar as informações.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
