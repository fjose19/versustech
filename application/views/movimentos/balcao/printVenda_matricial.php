<html>
   <head>  
        <title>Imp.Fatura-matricial</title>  
        <style type="text/css">
                    
            @page{margin: 0.0in 0.0in 0.0in 0.0in;} 

            @media print {
                body, table, td {
                    font-family: "Courier New", Courier, monospace;
                    font-size: 10px;
                }

                table {
                    border-collapse: collapse;
                }

                td {
                    padding: 2px;
                }
            }

        </style>  
    </head>
    <body>

        <table width="100%">
            <tr>

                <td style="font-size:14px; border:1px solid" colspan="4" >

                   <table>
                   <tr>
                     <td>
                        <strong><?= $filial->filial_razao_social ?> </strong><br/>
                        CNPJ : &nbsp; <?= $filial->filial_cnpj ?> &nbsp;&nbsp; IE: <?= $filial->filial_ie ?> &nbsp;&nbsp; Fone: <?=$filial->filial_telefone_movel ?> &nbsp;/ <?= $filial->filial_telefone_fixo ?> <br/>
                        End  : &nbsp; <?= $filial->filial_endereco ?> &nbsp;&nbsp; - Bairro:&nbsp; <?= $filial->filial_bairro ?> &nbsp; -&nbsp; Cidade: <?= $filial->filial_cidade ?> / <?= $filial->filial_estado ?><br/>
                     </td>
                    </tr>
                    </table>
                
                </td>


                <td style="font-size:14px; border:1px solid" colspan="4"> 
                  <strong>Fat. nº <?=$venda->num_fat ?></strong><br/>
                  <strong> Data : <?= formata_data_banco_sem_hora($venda->dt_venda) ?> </strong><br/>
                  <strong> Vend.: <?= $vendedor->nome ?>
                </td>

            </tr>

            <?php if ($cliente) : ?> 

                <tr>
                    <td colspan="8" style="text-align:Center; font-size:12px; border:1px solid">
                       <strong>Cliente: <?= $cliente->cliente_id ?> &nbsp;- <?= $cliente->cliente_nome ?></strong><br/>
                       CPF: <?= $cliente->cliente_cpf_cnpj ?> &nbsp; RG:<?= $cliente->cliente_rg_ie ?> Fone: <?= $cliente->cliente_fone ?><br/>
                       End: <?= $cliente->cliente_endereco ?> &nbsp; Bairro: <?=$cliente->cliente_bairro ?> &nbsp; Cidade: <?= $cliente->cliente_xmunicipio ?> / <?= $cliente->cliente_uf ?>
                    </td>
                </tr>
            <?php else :?>

                <tr>
                  <td colspan="8" style="text-align:Center; font-size:12px; border:1px solid">
                    <strong>Cliente: 0 &nbsp;-<?= $venda->cliente_nome ?></strong><br/>
                    CPF: <?=$venda->cliente_cpf_cnpj ?> &nbsp; RG:000000000 &nbsp; Fone: 00 0000-0000<br/>
                    End: &nbsp; Bairro: <?= $filial->filial_bairro ?> &nbsp; Cidade: <?= $filial->filial_cidade ?> / <?= $filial->filial_estado ?>
                   </td>
                </tr>
            <?php endif ?>

                <tr>
                   <td colspan="4" style="font-size:12px; border:1px solid">
                      <table width="100%">
                         <tr>
                            <td>
                                Canal Fat.:<br>
                                Plano.........:<br>
                                Entrada......:<br>
                                Restante....:
                            </td>
                            <td>
                                &nbsp;    <br>
                                <?= $venda->plano_duplicata ?><br>
                                <?= number_format($entrada,0) ?><br>
                                <?= number_format($venda->vlr_duplicata,2) ?> 
                            </td>
                            <td>
                                Dinheiro.........:<br>
                                Cartao.............:<br>
                                Bancário.........:<br>
                            </td>
                            <td style="text-align:right">
                                <?= number_format($venda->dinheiro,2) ?><br>
                                <?= number_format($venda->cartao,2) ?><br>
                                <?= number_format($venda->pix,2) ?>
                            </td>
                        </tr>
               
                      </table>
                   </td>
            
                   <td colspan="4" style="font-size:12px; border:1px solid">
                       <table width="100%">
                          <tr>
                             <td>
                                Total Produtos..:<br>
                                Descontos.........:<br>
                                Total a Pagar....:<br>
                             </td>
                            <td style="text-align:right">
                                <?= number_format($venda->total_prod,2) ?><br>
                                <?= number_format($venda->total_desconto,2) ?><br> 
                                <?= number_format($venda->total_pagar,2) ?>
                            </td>
                           </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td width="4%" style="border:1px solid">Codigo</td>
                    <td width="68%" style="text-align:center; border:1px solid">Descricao</td>
                    <td width="4%" style="text-align:center; border:1px solid">Und</td>
                    <td width="10%" style="text-align:center; border:1px solid">Entrega</td>
                    <td width="10%" style="text-align:center; border:1px solid">T.Preco</td>
                    <td width="10%" style="text-align:center; border:1px solid">P.Unit.</td>
                    <td width="4%" style="text-align:center; border:1px solid">Qtde</td>
                    <td width="10%" style="text-align:center; border:1px solid">Total</td>
                </tr>


                <?php foreach ($produtos_venda as $produtos) :?>
                <tr>
                    <td width="4%" style="text-align:center; font-size:12px; border:1px solid"><?= $produtos->prod_id ?> </td>
                    <td width="68%" style="font-size:12px; border:1px solid"><?= $produtos->prod_descr ?></td>
                    <td width="4%" style="text-align:center;  font-size:12px; border:1px solid"><?= $produtos->prod_und ?></td>
                    <td width="10%" style="text-align:center;  font-size:12px; border:1px solid"><?= $produtos->entrega ?></td>
                    <td width="10%" style="text-align:center;  font-size:12px; border:1px solid"><?= $produtos->tipo_preco ?></td>
                    <td width="10%" style="text-align:right;  font-size:12px; border:1px solid"><?= number_format($produtos->preco_unit,2) ?></td>
                    <td width="4%" style="text-align:right;   font-size:12px; border:1px solid"><?= $produtos->qtde ?></td>
                    <td width="10%" style="text-align:right;  font-size:12px; border:1px solid"><?= number_format($produtos->total,2) ?></td>
                </tr>
                <?php endforeach ;?>

                <tr>
                    <td colspan="4" style="font-size:12px; border:1px solid">
                        <?php if($venda->obs != '') :?>
                              <p><div style="float:left; width:100%; text-align:center; background-color:#BEBEBE">Observação/Entrega</div></p><br>
                              <div><?= $venda->obs?> </div><br>
                                
                        <?php endif;?>

                        <?php if ($duplicatas) :?>

                        <p>

                        <p><div style="float:left; width:100%; text-align:center; background-color:#BEBEBE">Duplicatas a Pagar</div> </p> <br>
                    
                    
                        <table width="80%">    
                            <tr>
                                <td style="font-weight:bold; text-align:left; background-color:#BEBEBE">Tipo Cobrança</td>    
                                <td style="font-weight:bold; text-align:left; background-color:#BEBEBE">Vencimento</td>   
                                <td style="font-weight:bold; text-align:right; background-color:#BEBEBE">Vlr Pagar</td>    
                            </tr>    
                        
                            <?php foreach ($duplicatas as $duplicata) : ?>
                               <tr>
                                  <td><?= $duplicata->tipo_parcela ?></td>
                                  <td><?=formata_data_banco_sem_hora($duplicata->dt_vcto) ?></td>
                                  <td style="float:left; text-align:right"><?= number_format($duplicata->vlr_parcela, 2) ?></td>
                                </tr>
                            <?php endforeach ;?>
                
                        </table>    
               
                        <?php endif;?>

                    </td>

                    <td colspan="4" style="font-size:12px; border:1px solid">
                       <p><div style="float:left; width:100%">Estou ciente e acordado com a compra dos produtos acima relacionados e sua forma de pagamento!</div></p><br/><br/><br/><br/><br/><br/>'
                       <p><div style="float:left; width:100%; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Cliente</div></p> <br/>'
                    </td>
                </tr>



    </table>




            
             <script>
                      
                      window.print();
                      
             </script>
            
            
             </body>
             </html>