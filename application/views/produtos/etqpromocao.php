<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta de Oferta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <style>

        /* Força a impressão exata de cores de fundo e imagens em todos os navegadores */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        /* Define o tamanho exato da página para impressão de etiqueta[cite: 1] */
        @page {
            size: 110mm 33mm;
            margin: 0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .etiqueta-container {
            width: 110mm;
            height: 33mm;
            position: relative;
            overflow: hidden;
            display: flex;
            box-sizing: border-box;
        }

        /* Aba lateral branca com a palavra Oferta[cite: 1] */
        .selo-oferta {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            padding: 12px 10px 12px 16px;
            border-radius: 0 16px 16px 0;
            font-weight: bold;
            font-size: 24px;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            transform: translateY(-50%) rotate(180deg);
            box-shadow: 1px 0 3px rgba(0,0,0,0.15);
            z-index: 10;
        }

        .conteudo-etiqueta {
            margin-left: 20mm; /* Compensa o espaço da aba lateral */
            width: calc(110mm - 20mm);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5mm 3mm 1.5mm 1mm;
            box-sizing: border-box;
        }

        .prod-descr {
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #000;
            line-height: 1.1;
        }

        .bloco-principal {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preco-principal {
            font-size: 28px;
            font-weight: bold;
            color: #000;
            line-height: 1;
        }

        .preco-principal span.rs {
            font-size: 16px;
            vertical-align: super;
        }

        /* Bloco preto de preço de referência[cite: 1] */
        .preco-referencia-box {
            background-color: #000;
            color: #fff;
            padding: 6px;
            text-align: center;
            border-radius: 2px;
            min-width: 42mm;
            height:20mm;
        }

        .ref-titulo {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #dcdcdc;
        }

        .ref-valor-area {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 16px;
        }

        .ref-peso {
            font-size: 10px;
            font-weight: bold;
            color: #fff;
        }

        .ref-valor {
            font-size: 36px;
            font-weight: bold;
            color: #bfff00; /* Verde em destaque no fundo preto[cite: 1] */
            line-height: 1;
        }

        .codigo-barras-area {
            text-align: left;
            font-size: 14.5px;
            font-weight: bold;
            color: #222;
        }

        .codigo-barras-area img {
            height: 24px;
            max-width: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>

    <div class="etiqueta-container">
        <!-- Aba lateral de Oferta[cite: 1] -->
        <div class="selo-oferta">Oferta</div>

        <div class="conteudo-etiqueta">
            <!-- Descrição do Produto[cite: 1] -->
            <div class="prod-descr">
                <?= $tabPrecos['prod_descr'] ?>
            </div>

            <!-- Área Central (Preço Principal + Caixa de Referência)[cite: 1] -->
            <div class="bloco-principal">

            
            <!-- Código de Barras na parte inferior[cite: 1] -->
            <div class="codigo-barras-area">
                <img src="https://barcode.tec-it.com/barcode.ashx?data=<?= trim($tabPrecos['prod_cod_barra']) ?>&code=Code128&dpi=96" alt="Código de Barras">
                <div><?= $tabPrecos['prod_cod_barra'] ?></div>
            </div>

                <!-- Bloco Preto de Preço de Referência[cite: 1] -->
                <div class="preco-referencia-box" style="background-color:black">
                    <div class="ref-titulo">PREÇO PROMOCIONAL</div>
                    <div class="ref-valor-area">
                        <!-- Substitua a variável abaixo caso possua o campo específico de preço por kg no seu banco -->
                        <span class="ref-valor"><?= number_format($tabPrecos['preco_vv'] ?? 2.50, 2, ',', '.') ?></span>
                    </div>
                </div>

                
            </div>

        </div>
    </div> 

    <script>
        window.print();
    </script>
</body> 
</html>