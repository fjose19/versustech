        // Função auxiliar para requisições Fetch
        async function sendWebhookRequest(actionCode, bodyData, spinnerId = null) {
            const webhookUrl = document.getElementById('webhookUrl').value;
            const consoleLog = document.getElementById('consoleLog');
            
            if(spinnerId) document.getElementById(spinnerId).style.display = 'inline-block';

            const payload = {
                action: actionCode.toString(),
                body: bodyData
            };

            consoleLog.innerText = `[ENVIANDO] Ação ${actionCode}...\nPayload: ` + JSON.stringify(payload, null, 2);

            try {
                const response = await fetch(webhookUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const contentType = response.headers.get("content-type");
                let result;
                
                // Se o n8n responder imagem/binary diretamente (Ação 2)
                if (contentType && contentType.includes("image")) {
                    const blob = await response.blob();
                    result = { imageBlobUrl: URL.createObjectURL(blob) };
                } else {
                    result = await response.json();
                }

                consoleLog.innerText = `[RESPOSTA ${response.status}]\n` + JSON.stringify(result, null, 2);
                return result;

            } catch (error) {
                consoleLog.innerText = `[ERRO]\n` + error.message;
                alert("Erro ao se comunicar com o Webhook. Verifique o console.");
                return null;
            } finally {
                if(spinnerId) document.getElementById(spinnerId).style.display = 'none';
            }
        }

        async function criarInstancia(e) {
            e.preventDefault();
            const instanceName = document.getElementById('createName').value;
            const whatsapp = document.getElementById('createPhone').value;
            
            // Captura o estado dos checkboxes (1 se marcado, 0 se desmarcado)
            const cobranca = document.getElementById('checkCobranca').checked ? 1 : 0;
            const oferta = document.getElementById('checkOferta').checked ? 1 : 0;
            const venda = document.getElementById('checkVenda').checked ? 1 : 0;

            // 1. Cria a instância no WhatsApp
            const res = await sendWebhookRequest("1", { instanceName, whatsapp }, 'spin-create');
            
            if(res) {
                // 2. Se deu certo no WhatsApp, salva no banco de dados local
                try {
                    const formData = new URLSearchParams();
                    formData.append('nome', instanceName);
                    formData.append('whatsapp', whatsapp);
                    formData.append('cobranca', cobranca);
                    formData.append('oferta', oferta);
                    formData.append('venda', venda);

                    const dbResponse = await fetch('LidesOperacional/salvarinstancia', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: formData
                    });

                    const result = await dbResponse.json();

                    if (result.status === 'success') {
                        alert("Instância criada e salva no banco com sucesso!");
                        document.getElementById('formCreate').reset();
                        buscarTodasInstancias();
                    } else {
                        alert("Erro ao salvar no banco: " + result.message);
                    }
                } catch (error) {
                    console.error("Erro na requisição do banco:", error);
                    alert("Instância criada no WhatsApp, mas ocorreu um erro ao salvar no banco.");
                }
            }
        }
        // 2. Conectar Instância - QR Code (Ação 2)
        async function conectarInstancia(instanceName) {

            const webhookUrl = document.getElementById('webhookUrl').value;
            const consoleLog = document.getElementById('consoleLog');

            Swal.fire({
                title: 'Gerando QR Code...',
                text: 'Aguarde um momento',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            try {

                // Requisição POST com a estrutura esperada pelo seu n8n ($json.body.body.instanceName)
                const response = await fetch(webhookUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: "2",
                        body: {
                            instanceName: instanceName
                        }
                    })
                });

                const resData = await response.json();

                // Trata o wrapper (Array [0] ou Objeto direto)
                const payload = Array.isArray(resData) ? resData[0] : resData;
                const apiData = payload?.data || payload;

                // Extrai priorizando o base64 completo retornado pela API
                const base64Img = apiData?.base64;
                const qrCodeString = apiData?.code || apiData?.base64_limpo;

                if (base64Img) {
                    Swal.fire({
                        title: `QR Code: ${instanceName}`,
                        text: 'Abra o WhatsApp > Aparelhos Conectados > Conectar um aparelho',
                        imageUrl: base64Img.startsWith('data:image') ? base64Img : `data:image/png;base64,${base64Img}`,
                        imageWidth: 260,
                        imageHeight: 260,
                        confirmButtonText: 'Fechar'
                    });
                } else if (qrCodeString) {
                    Swal.fire({
                        title: `QR Code: ${instanceName}`,
                        html: `
                            <p style="font-size:0.9rem; margin-bottom:15px;">Abra o WhatsApp > Aparelhos Conectados > Conectar um aparelho</p>
                            <div id="qrcode-container" style="display:flex; justify-content:center; align-items:center;"></div>
                        `,
                        confirmButtonText: 'Fechar',
                        didOpen: () => {
                            if (typeof QRCode !== 'undefined') {
                                new QRCode(document.getElementById("qrcode-container"), {
                                    text: qrCodeString,
                                    width: 250,
                                    height: 250
                                });
                            } else {
                                document.getElementById("qrcode-container").innerText = "Erro: Biblioteca QRCodeJS não encontrada.";
                            }
                        }
                    });
                } else {
                    Swal.fire('Atenção', 'A instância já está conectada ou não foi possível obter o QR Code.', 'warning');
                }

            } catch (error) {
                console.error('Erro ao conectar instância:', error);
                Swal.fire('Erro', 'Falha ao se comunicar com o servidor n8n.', 'error');
            }
        }
        // 3. Listar / Buscar Todas as Instâncias (Ação 3)
        async function buscarTodasInstancias() {
            const res = await sendWebhookRequest("3", {});
            renderInstancesList(res);
        }

        // Buscar Instância Única
        async function buscarInstanciaUnica() {
            const name = document.getElementById('searchName').value;
            if(!name) return alert("Digite o nome da instância");
            
            const res = await sendWebhookRequest("3", { instanceName: name }, 'spin-search');
            renderInstancesList(res);
        }

        // Renderizar elementos na Tela
        function renderInstancesList(data) {
            const container = document.getElementById('instancesContainer');
            container.innerHTML = "";

            let list = [];

            // Trata todas as variações de resposta do n8n / Evolution API
            if (Array.isArray(data) && data[0]?.data && Array.isArray(data[0].data)) {
                // Formato retornado pelo nó n8n-nodes-evolution-api: [{ success: true, data: [...] }]
                list = data[0].data;
            } else if (Array.isArray(data) && data[0]?.name) {
                // Formato de Array plano direto: [{ name: "...", ... }]
                list = data;
            } else if (data?.data && Array.isArray(data.data)) {
                // Formato de Objeto com propriedade data: { data: [...] }
                list = data.data;
            } else if (data && typeof data === 'object' && data.name) {
                // Instância única em objeto
                list = [data];
            }

            // Se a lista estiver vazia
            if (!list || list.length === 0) {
                container.innerHTML = `<p style="color: var(--text-muted); font-size: 0.9rem;">Nenhuma instância encontrada.</p>`;
                return;
            }

            // Renderiza cada card de instância
            list.forEach(item => {
                const name = item.name || item.instanceName || "Sem Nome";
                
                // Formata o telefone extraindo do ownerJid (ex: 559484073503@s.whatsapp.net) ou number
                let phone = item.number || "N/A";
                if (phone === "N/A" && item.ownerJid) {
                    phone = item.ownerJid.split('@')[0];
                }

                const status = item.connectionStatus || item.status || "Desconhecido";
                const profilePic = item.profilePicUrl || "";

                const card = document.createElement('div');
                card.className = 'instance-card';
                card.innerHTML = `
                    <div class="instance-info" style="display: flex; align-items: center; gap: 12px;">
                        ${profilePic ? `<img src="${profilePic}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">` : ''}
                        <div>
                            <h4><i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> ${name}</h4>
                            <p><strong>Tel:</strong> ${phone} | <strong>Status:</strong> <span style="color: ${status === 'open' ? '#10b981' : '#f59e0b'}; font-weight: 600;">${status}</span></p>
                        </div>
                    </div>
                    <div class="actions-group">
                        <button class="btn btn-success btn-sm" onclick="conectarInstancia('${name.trim()}')">
                            <i class="fa-solid fa-qrcode"></i> QR Code
                        </button>
                        <button class="btn btn-warning btn-sm" onclick="desconectarInstancia('${name.trim()}')">
                            <i class="fa-solid fa-power-off"></i> Desconectar
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="deletarInstancia('${name.trim()}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // 4. Desconectar Instância (Ação 4)
        async function desconectarInstancia(instanceName) {
            if(confirm(`Tem certeza que deseja desconectar "${instanceName}"?`)) {
                await sendWebhookRequest("4", { instanceName });
                buscarTodasInstancias();
            }
        }

        // 5. Deletar Instância (Ação 5)
        async function deletarInstancia(instanceName) {
            if(confirm(`ATENÇÃO: Deseja REALMENTE deletar a instância "${instanceName}"?`)) {
                await sendWebhookRequest("5", { instanceName });
                buscarTodasInstancias();
            }
        }