<!DOCTYPE html>
<html lang="pt-br"> 
<head>   
    <meta charset="UTF-8">
    <title>Imprimindo Orcamento</title>   
    <style type="text/css">
        @page { margin: 0; }
        body { 
            width: 280px; /* Ajustado para margens de impressoras térmicas comuns */
            margin: 0 auto;
            font-family: sans-serif;
        }
        table { width: 100%; border-collapse: collapse; }
        .text-center { text-align: center; }
        .border-bottom { border-bottom: 1px solid #000; }
        .font-10 { font-size: 10px; }
        .font-12 { font-size: 12px; }
        .line-signature { 
            margin-top: 30px; 
            border-top: 1px solid #000; 
            text-align: center; 
            width: 100%; 
            display: inline-block;
        }
    </style>   
</head>   
<body>
    <table>   
        <tr> 
            <td colspan="6" class="text-center font-10">
                <span style="font-size:18px !important"><strong><?php echo $filial->filial_nome_fantasia; ?></strong></span><br/>
                CNPJ: <?php echo $filial->filial_cnpj; ?> &nbsp;&nbsp; IE: <?php echo $filial->filial_ie; ?><br/>
                Fone: <?php echo $filial->filial_telefone_movel; ?> | <?php echo $filial->filial_telefone_fixo; ?><br/>
                End: <?php echo $filial->filial_endereco; ?> - <?php echo $filial->filial_bairro; ?> - <?php echo $filial->filial_cidade; ?>/<?php echo $filial->filial_estado; ?><br/><br/>
                <strong>Emissão: <?php echo formata_data_banco_com_hora($orcamento->orca_dt); ?></strong><br/>
                <strong>Orca. nº <?php echo $orcamento->orca_id; ?></strong>&nbsp;&nbsp;
                <strong>Vend.: <?php echo $vendedor->nome; ?></strong>
            </td> 
        </tr> 
        <tr> 
            <td colspan="6" class="text-center border-bottom" style="padding: 5px 0;">
                <span style="font-size:18px !important"><strong>ORÇAMENTO</strong></span>
            </td> 
        </tr> 
        <?php if ($cliente): ?>
            <?php $cpf_somenteNumeros = preg_replace('/[^0-9]/', '', $cliente->cliente_cpf_cnpj); ?>
            <tr> 
                <td colspan="6" class="text-center font-10 border-bottom" style="padding: 5px 0;"> 
                    <strong>Cliente: <?php echo $cliente->cliente_id; ?> - <?php echo $cliente->cliente_nome; ?></strong><br/>
                    <?php if ($cpf_somenteNumeros > 0): ?>
                        CPF: <?php echo $cliente->cliente_cpf_cnpj; ?> &nbsp; RG: <?php echo $cliente->cliente_rg_ie; ?><br/>
                        Fone: <?php echo $cliente->cliente_fone; ?><br/>
                        End: <?php echo $cliente->cliente_endereco; ?> - <?php echo $cliente->cliente_xmunicipio; ?>/<?php echo $cliente->cliente_uf; ?>
                    <?php endif; ?>
                </td>
            </tr> 
        <?php else: ?>
            <tr> 
                <td colspan="6" class="text-center font-10 border-bottom">
                    <strong>Cliente: 0 - <?php echo $orcamento->cliente_nome; ?></strong>
                </td> 
            </tr> 
        <?php endif; ?>
    </table>   

    <table class="font-10">   
        <tr class="border-bottom"> 
            <td style="text-align:left; width:40%">Item</td>
            <td style="text-align:right;">Preço</td>
            <td style="text-align:right;">Qtde</td>
            <td style="text-align:right;">Total</td>
        </tr> 
        <?php foreach ($produtos_orcamento as $produtos): ?>
            <tr>
                <td colspan="4" style="padding-top: 5px;">
                    <?php echo $produtos->prod_id . ' - ' . $produtos->prod_descr; ?>
                </td>
            </tr>
            <tr class="border-bottom">
                <td></td>
                <td style="text-align:right;"><?php echo number_format($produtos->preco_unit, 2, ',', '.'); ?></td>
                <td style="text-align:right;"><?php echo $produtos->qtde . ' ' . $produtos->prod_und; ?></td>
                <td style="text-align:right;"><?php echo number_format($produtos->total, 2, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <table class="font-10" style="margin-top: 10px;">
        <tr> 
            <td style="width: 60%;">Total Produtos</td> 
            <td style="text-align:right"><?php echo number_format($orcamento->orca_total_prod, 2, ',', '.') ?></td> 
        </tr> 
        <tr> 
            <td>Descontos</td> 
            <td style="text-align:right">- <?php echo number_format($orcamento->orca_total_desc, 2, ',', '.') ?></td> 
        </tr> 
        <tr> 
            <td>Frete</td> 
            <td style="text-align:right"><?php echo number_format($orcamento->orca_frete, 2, ',', '.') ?></td> 
        </tr> 
        <tr style="font-size: 13px; font-weight: bold;"> 
            <td>TOTAL A PAGAR</td> 
            <td style="text-align:right"><?php echo number_format($orcamento->orca_total_pagar, 2, ',', '.') ?></td> 
        </tr> 
    </table> 

    <div class="font-12" style="margin-top: 15px;">
        <p><i>Estou ciente que este documento trata-se de um orçamento. Preços podem ser alterados sem aviso prévio!</i></p>
        <div class="line-signature">Assinatura do Vendedor</div>
    </div>

    <div class="font-12 text-center" style="margin-top: 20px;">
        Obs./Entrega: <?php echo $orcamento->orca_obs; ?><br/>
        
        <button type="button" class="p-1" onclick="voltar()"><strong>Até a Volta!</strong></button>
        
        
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        const BASE_URL = '<?php echo base_url(); ?>';

        window.onload = function() {
            window.print();
        }


        function voltar() {
            // Se você já carregou o jQuery acima, pode usar assim:
            const urlRedirect = BASE_URL + 'BalcaoV2/imobile'; 
            window.location.href = urlRedirect; // Use JavaScript puro para garantir o redirect
        }

    </script>
</body> 
</html>