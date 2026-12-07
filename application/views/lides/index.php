<div class="container-fluid" style="margin-top:200px">

    <div class="config-bar">
            <i class="fa-solid fa-link"></i>
            <strong>Webhook URL:</strong>
            <input type="text" id="webhookUrl" value="https://n8n.versustech.com.br/webhook/evolution-manager">

            <button class="btn btn-primary btn-sm" onclick="buscarTodasInstancias()">
                <i class="fa-solid fa-rotate-right"></i> Atualizar Lista
            </button>


    </div>

    <div class="dashboard-grid">
            <div class="left-col">
                <div class="card">
                    <div class="card-title">
                        <i class="fa-solid fa-plus-circle"></i> Nova Instância
                    </div>
<form id="formCreate" onsubmit="criarInstancia(event)">
    <div class="form-group">
        <label for="createName">Nome da Instância</label>
        <input type="text" id="createName" class="form-control" placeholder="Ex: Flavio" required>
    </div>
    <div class="form-group">
        <label for="createPhone">WhatsApp (com DDD)</label>
        <input type="text" id="createPhone" class="form-control" placeholder="Ex: 5594984073503" required>
    </div>
    
    <div class="form-group">
        <label>Módulos Ativos</label>
        <div style="display: flex; gap: 20px; align-items: center; margin-top: 5px;">
            <div class="form-check" style="margin-bottom: 0;">
                <input type="checkbox" id="checkCobranca" class="form-check-input" value="1">
                <label class="form-check-label" for="checkCobranca">Cobrança</label>
            </div>
            <div class="form-check" style="margin-bottom: 0;">
                <input type="checkbox" id="checkOferta" class="form-check-input" value="1">
                <label class="form-check-label" for="checkOferta">Oferta</label>
            </div>
            <div class="form-check" style="margin-bottom: 0;">
                <input type="checkbox" id="checkVenda" class="form-check-input" value="1">
                <label class="form-check-label" for="checkVenda">Venda</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <span>Criar Instância</span>
        <i class="fa-solid fa-spinner loading-spinner" id="spin-create"></i>
    </button>
</form>
                </div>

                <div class="card">
                    <div class="card-title">
                        <i class="fa-solid fa-magnifying-glass"></i> Buscar por Nome
                    </div>
                    <div class="form-group">
                        <input type="text" id="searchName" class="form-control" placeholder="Nome da Instância">
                    </div>
                    <button class="btn btn-primary" onclick="buscarInstanciaUnica()">
                        <span>Buscar</span>
                        <i class="fa-solid fa-spinner loading-spinner" id="spin-search"></i>
                    </button>
                </div>
            </div>

            <div class="right-col">
                <div class="card" id="card-qrcode" style="display: none;">
                    <div class="card-title">
                        <i class="fa-solid fa-qrcode"></i> Escanear QR Code
                    </div>
                    <div id="qrcode-container">
                        <img id="qrImage" src="" alt="QR Code WhatsApp">
                        <p style="margin-top: 10px; font-size: 0.85rem; color: var(--text-muted);">Abra seu WhatsApp > Aparelhos Conectados > Conectar um Aparelho</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">
                        <i class="fa-solid fa-server"></i> Instâncias Registradas
                    </div>
                    <div class="instances-list" id="instancesContainer">
                        <p style="color: var(--text-muted); font-size: 0.9rem;">Clique em "Atualizar Lista" para buscar as instâncias...</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">
                        <i class="fa-solid fa-code"></i> Retorno do Servidor (Logs)
                    </div>
                    <div class="console-log" id="consoleLog">// As respostas da API aparecerão aqui...</div>
                </div>
            </div>
    </div>



    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo $titulo; ?></h1>
        <a href="<?php echo base_url('lidesOperacional/form'); ?>" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Adicionar Lide
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tabelaLides" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nome</th>
                            <th>WhatsApp</th>
                            <th class="text-center">Venda Canc.</th>
                            <th class="text-center">Venda Alt.</th>
                            <th>Situação</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lides as $lide): ?>
                            <tr id="linha-<?php echo $lide->controle; ?>">
                                <td><?php echo $lide->nome; ?></td>
                                <td class="sp_celulares"><?php echo $lide->whatsapp; ?></td>
                                <td class="text-center">
                                    <span class="badge <?php echo $lide->vendaCancelada == '1' ? 'badge-danger' : 'badge-secondary'; ?>">
                                        <?php echo $lide->vendaCancelada == '1' ? 'Sim' : 'Não'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?php echo $lide->vendaAlterada == '1' ? 'badge-warning' : 'badge-secondary'; ?>">
                                        <?php echo $lide->vendaAlterada == '1' ? 'Sim' : 'Não'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?php echo $lide->situacao; ?></span>
                                    <br><small class="text-muted"><?php echo $lide->motivoSituacao; ?></small>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo base_url('lidesOperacional/form/' . $lide->controle); ?>" class="btn btn-sm btn-primary" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-deletar" data-controle="<?php echo $lide->controle; ?>" title="Deletar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
