 async function carregarDadosCliente(clienteId) {
        if (!clienteId) return;
        
        // Exemplo de integração simulada ou requisição AJAX real
        try {
            // Substitua pela sua rota do CodeIgniter: `seu_controller/get_detalhes_cobranca_cliente?cliente_id=${clienteId}`
            // Aqui simulamos uma resposta para validação visual imediata do HTML completo:
            const dadosExemplo = {
                status: 'success',
                kpis: { qtde_cobrancas: 5, qtde_contratos: 2 },
                tipos: { whatsapp: 3, telefonico: 2, presencial: 0 },
                ultima_cobranca: {
                    dt_mov: '28/08/2026 14:30',
                    tipo_canal: 'WhatsApp',
                    operador: 'Carlos (ID: 4)',
                    retorno_cliente: 'Prometeu pagar dia 05.'
                },
                parcelas: [
                    { num_fat: 'FAT-9821', plano: 'Plano Anual', parcela: '01', qtde_parcelas: '12', dt_vcto: '10/08/2026', vlr_aberto: 150.00, dias_atraso: 20, qtde_cobrancas_parcela: 3, controle: 101 },
                    { num_fat: 'FAT-9821', plano: 'Plano Anual', parcela: '02', qtde_parcelas: '12', dt_vcto: '10/09/2026', vlr_aberto: 150.00, dias_atraso: 0, qtde_cobrancas_parcela: 2, controle: 102 }
                ]
            };

            // Atualiza KPIs
            document.getElementById('kpiQtdeCobrancas').innerText = dadosExemplo.kpis.qtde_cobrancas;
            document.getElementById('kpiQtdeContratos').innerText = dadosExemplo.kpis.qtde_contratos;
            
            // Canais
            document.getElementById('tipoWpp').innerText = dadosExemplo.tipos.whatsapp;
            document.getElementById('tipoTel').innerText = dadosExemplo.tipos.telefonico;
            document.getElementById('tipoPres').innerText = dadosExemplo.tipos.presencial;

            // Última Interação
            const ultima = dadosExemplo.ultima_cobranca;
            document.getElementById('ultimaDtCobranca').innerText = ultima.dt_mov;
            document.getElementById('ultimoCanal').innerText = ultima.tipo_canal;
            document.getElementById('ultimoOperador').innerText = ultima.operador;
            document.getElementById('ultimoRetorno').innerText = ultima.retorno_cliente;

            // Tabela
            preencherTabelaParcelas(dadosExemplo.parcelas);

        } catch (error) {
            console.error("Erro ao buscar dados do cliente:", error);
        }
    }

    function preencherTabelaParcelas(parcelas) {
        const tbody = document.getElementById('tbodyParcelasCliente');
        tbody.innerHTML = '';
        
        if (!parcelas || parcelas.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">Nenhum contrato ou parcela encontrada.</td></tr>`;
            document.getElementById('badgeTotalParcelas').innerText = '0 Registros';
            return;
        }

        document.getElementById('badgeTotalParcelas').innerText = `${parcelas.length} Registros`;

        parcelas.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td class="fw-bold">${item.num_fat || item.plano}</td>
                    <td>${item.parcela} / ${item.qtde_parcelas}</td>
                    <td>${item.dt_vcto}</td>
                    <td class="text-danger fw-bold">R$ ${Number(item.vlr_aberto).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                    <td><span class="badge ${item.dias_atraso > 0 ? 'bg-danger' : 'bg-success'}">${item.dias_atraso} dias</span></td>
                    <td class="text-center">
                        <span class="badge bg-primary rounded-pill px-3">${item.qtde_cobrancas_parcela}x</span>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-success" onclick="cobrarItemEspecifico('${item.controle}')" title="Cobrar este título">
                            <i class="fa-solid fa-bullhorn"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }

    function abrirModalNovaCobranca() {
        alert("Abrir modal para registrar nova cobrança.");
    }

    function cobrarItemEspecifico(controle) {
        alert(`Ação de cobrança rápida para o registro ID: ${controle}`);
    }