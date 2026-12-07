<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impressão de Etiquetas - Elgin L42Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        /* Configurações Visuais para Tela */
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; background: #eceff1; margin: 0; }
        #painel-etiquetas {
            display: grid;
            background: white;
            width: 105mm; /* Largura total da bobina/picote */
            margin: 0 auto;
            border: 1px solid #ccc;
        }

        .etiqueta {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            overflow: hidden;
            padding: 1mm;
            border: 0.1mm solid #eee; /* Guia visual na tela */
            margin-left: 8px !important
        }

        .etiqueta-texto { 
            font-size: 8pt; 
            margin-bottom: 1mm; 
            font-weight: bold; 
            line-height: 1;
            
            /* Permite a quebra de linha normal entre palavras */
            white-space: normal; 
            
            /* Força a quebra até de palavras muito grandes (ex: nomes químicos ou códigos) */
            word-break: break-word; 
            overflow-wrap: break-word;

            /* Opcional: Limita a altura e coloca "..." se o texto for absurdamente grande */
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Número máximo de linhas antes de cortar */
            -webkit-box-orient: vertical;
            overflow: hidden;
            
            /* Garante que o texto não cole nas bordas */
            width: 100%; 
            text-align: left;
        }
        
        .etiqueta-preco { 
            font-size: 9pt; 
            margin-top: 1mm; 
            font-weight: bold; 
            text-transform: uppercase; 
            text-align: center;
            line-height: 1;
            white-space: nowrap;
            
        }

        /* CONFIGURAÇÕES DE IMPRESSÃO - CRUCIAL */
        @media print {
            @page {
                size: 105mm 24mm; /* Largura total vs Altura de uma etiqueta */
                margin: 0;
            }
            body { background: none; padding: 0; margin: 0; }
            .config-panel, button { display: none !important; }
            #painel-etiquetas {
                margin: 0 !important;
                border: none !important; 
                width: 105mm !important;
                display: grid !important;
            }
            .etiqueta { 
                margin-top:-15px !important;
                border: none !important; 
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <input type="hidden" id="ean" value="<?= $tabPrecos['prod_cod_barra'] ?>"> 
    <input type="hidden" id="descricao" value="<?= $tabPrecos['prod_descr'] ?>">
    <input type="hidden" id="preco" value="<?= number_format($tabPrecos['preco_vv'],2) ?>">
    <input type="hidden" id="colunas" value="<?= $colunas ?? 3; ?>"> 
    <input type="hidden" id="qtd" value="<?= $qtde ?? 12; ?>"> 
    <input type="hidden" id="altura" value="23"> <input type="hidden" id="largura" value="33.3"> <div class="text-center mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">Imprimir Agora</button>
    </div>

    <div id="painel-etiquetas"></div>

    <script>
    $(document).ready(function() {
        const nome = $('#descricao').val() || "PRODUTO TESTE";
        const ean = $('#ean').val() || "7891234567890";
        const preco = $('#preco').val() || "0.00";
        const qtd = parseInt($('#qtd').val()) || 1;
        const cols = parseInt($('#colunas').val()) || 3;
        const w = parseFloat($('#largura').val());
        const h = parseFloat($('#altura').val());

        const $painel = $('#painel-etiquetas');
        
        // Configura o Grid: 3 colunas que somam 100mm
        $painel.css({
            'grid-template-columns': `repeat(${cols}, ${w}mm)`,
            'grid-auto-rows': `${h}mm`
        }).empty();

        for (let i = 0; i < qtd; i++) {
            const etiquetaId = `barcode-${i}`;
            const html = `
                <div class="etiqueta" style="width: ${w}mm; height: ${h}mm !important;">
                    <div class="etiqueta-texto">${nome}</div>
                    <svg id="${etiquetaId}"></svg>
                    <div class="etiqueta-preco">R$ ${preco}</div>
                </div>
            `;
            $painel.append(html);

            // Gerar código de barras otimizado para etiquetas pequenas
            try {
                JsBarcode(`#${etiquetaId}`, ean, {
                    format: "EAN13",
                    lineColor: "#000",
                    width: 1.1,      // Ajuste para não vazar a largura da etiqueta
                    height: 25,       // Ajuste para caber na altura de 23mm (descontando texto)
                    displayValue: true,
                    fontSize: 10,
                    margin: 0
                });
            } catch (err) {
                console.error("Erro ao gerar código:", err);
            }
        }

        // Auto-print após renderização
        setTimeout(() => {
            // window.print(); 
        }, 800);
    });
    </script>
</body>
</html>