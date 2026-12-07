<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Cartão Vendedor</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <style>
        /* Configurações estritas para a impressora térmica L42 Pro */
        @page {
            size: 110mm 30mm;
            margin: 0;
        }

        /* Reset básico para evitar quebras de página fantasmas */
        html, body {
            margin: 0;
            padding: 0;
            width: 110mm;
            height: 30mm;
            overflow: hidden;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #fff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Container do Cartão / Etiqueta */
        .cartao-container {
            width: 110mm;
            height: 30mm;
            padding: 2mm 4mm;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Linha do Cabeçalho: Empresa à esquerda, Cargo à direita */
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 0.4mm solid #000;
            padding-bottom: 0.5mm;
        }

        .empresa-nome {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 70mm;
        }

        .badge-cargo {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #000;
            color: #fff;
            padding: 0.2mm 2mm;
            border-radius: 0.5mm;
        }

        /* Área do meio: Dados do Vendedor */
        .dados-row {
            display: flex;
            align-items: baseline;
            margin-top: 1mm;
        }

        .vendedor-id {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin-right: 2mm;
        }

        .vendedor-nome {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 85mm;
        }

        /* Área Inferior: Código de Barras centralizado */
        .barcode-row {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 12mm; /* Garante tamanho suficiente para leitura do laser */
            margin-bottom: 0.5mm;
        }

        .barcode-row svg {
            width: 100%;
            height: 100%;
            max-height: 12mm;
        }

        /* Oculta elementos na tela caso queira ver só o layout técnico */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="cartao-container">
        <div class="header-row">
            <div class="empresa-nome">
                <?= htmlspecialchars($filial->filial_nome_fantasia) ?>
            </div>
            <div class="badge-cargo">
                <?= ($vendedor->supervisor === 'S') ? 'Supervisor' : 'Operador' ?>
            </div>
        </div>

        <div class="dados-row">
            <span class="vendedor-id">[ID: <?= str_pad($vendedor->id, 3, '0', STR_PAD_LEFT) ?>]</span>
            <span class="vendedor-nome"><?= htmlspecialchars($vendedor->nome) ?></span>
        </div>

        <div class="barcode-row">
            <svg id="barcode"></svg>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Pega a senha numérica de 13 dígitos vinda do backend PHP
        const senhaVendedor = "<?= trim($vendedor->pws) ?>";

        // Configura o gerador de código de barras para EAN13
        JsBarcode("#barcode", senhaVendedor, {
            format: "EAN13",       // Modificado de CODE128 para EAN13
            displayValue: false,   // Mantém oculto os números abaixo das barras
            margin: 0,
            fontSize: 0,
            height: 45,            // Altura ideal para a etiqueta de 30mm
            width: 2               // Densidade excelente para a Elgin L42 Pro
        });

        // Executa o comando de impressão térmica automática
        window.print();
    });
    </script>
</body>
</html>