<html>
               <head>  
                   <title>Imprimindo Faturamento</title>  
            
               <style type="text/css">
                    
                    @page{margin: 0.0in 0.0in 0.0in 0.0in;} 
                    
                    </style>  
            
            
               </head>
               <body width="300px">

                  

                    <table width="265px"> 
            
                        <tr>

                          <td colspan="6" style="width:90%; font-size:10px; font-family: sans-serif; text-align:center; border-bottom:1px solid">
                                  <span  style="font-size:18px !important"><strong><?php echo $filial->filial_nome_fantasia ?> </strong></span><br/>
               
                                   CNPJ : &nbsp; <?php echo $filial->filial_cnpj ?> &nbsp;&nbsp; IE:  <?php echo $filial->filial_ie ?> <br/>&nbsp;&nbsp; Fone: <?php echo $filial->filial_telefone_movel ?> &nbsp;/<?php echo $filial->filial_telefone_fixo ?><br/>
                                   End  : &nbsp; <?php echo $filial->filial_endereco?> &nbsp;&nbsp; - Bairro:&nbsp;<?php echo $filial->filial_bairro ?>&nbsp; -&nbsp; Cidade: <?php echo $filial->filial_cidade ?>/<?php echo $filial->filial_estado ?><br/>
                                 <br/>                        
                                                     
                                     <strong> Emissão : <?php echo formata_data_banco_sem_hora($venda->dt_venda) ;?> </strong>-><strong><?php echo isset($venda->horario) && !empty($venda->horario) ? ' ' . $venda->horario : '' ?></strong>&nbsp;&nbsp;&nbsp;
                                     <strong>Fat. nº <?php echo $venda->num_fat ?></strong><br/>
                                     <strong> Vend.: <?php echo $vendedor->nome ?>
                                 .</td>
                         
                        </tr>

                        <?php if($_SESSION['franquia'] == 'DAMIAO') :?>

                        <tr>
                            <td style="text-align:center; font-size:24px; font-weight: bold; border:1px solid" class="p-2">
                                    R E C I B O
                            </td>
                        </tr>


                        <?php endif;?>

                        <?php if($cliente) : ?>
                            
                            <?php $cpf_somenteNumeros = preg_replace('/[^0-9]/', '', $cliente->cliente_cpf_cnpj) ?>
                            
                            <?php if($cpf_somenteNumeros >0) : ?>
                                        <tr>
                                            <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;"> 
                                                    <strong>Cliente:<?php echo $cliente->cliente_id ?> &nbsp;- <?php echo $cliente->cliente_nome ?></strong><br/>
                                                    CPF: <?php echo $cliente->cliente_cpf_cnpj ?> &nbsp; RG: <?php echo $cliente->cliente_rg_ie ?> Fone: <?php echo $cliente->cliente_fone ?><br/>
                                                    End:<?php echo $cliente->cliente_endereco ?> &nbsp; Bairro:<?php $cliente->cliente_bairro ?> &nbsp; Cidade:<?php echo $cliente->cliente_xmunicipio ?>/<?php echo $cliente->cliente_uf ?>
                                            </td>

                                        </tr>
                            <?php else :?>    
                                        <tr>
                                            <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;">
                                                        <strong>Cliente:<?php echo  $cliente->cliente_id ?>&nbsp;- <?php echo $cliente->cliente_nome ?></strong><br/>
                                            </td>
                                        </tr>
                            <?php endif; ?>
                        <?php else :?>
                                        <tr>
                                            <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid"> 
                                                <strong>Cliente: 0 &nbsp;- <?php echo $venda->cliente_nome ?></strong><br/>
                                            </td>
                                        </tr>

                        <?php endif ;?>
                    </table> 
            
                    <table width="265px"> 
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">&nbsp;Codigo&nbsp;&nbsp;  Descrição <?php echo str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4) ?>Preco<?php echo str_repeat("&nbsp;", 4) ?>  Qtde. &nbsp;&nbsp; Und. <?php echo str_repeat("&nbsp;", 4) ?> Total</td>
                        </tr>

                        <?php foreach ($produtos_venda as $produtos) : ?>
                        
                            <tr>
                            <td colspan="6" width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">
                                    <div style="text-align:left; margin-left:5px"><?php echo $produtos->prod_id ?>&nbsp;&nbsp;<?php echo $produtos->prod_descr ?></div>
                                        <?php echo  number_format($produtos->preco_unit,2) .str_repeat("&nbsp;", 5) ?>
                                        <?php echo $produtos->qtde . str_repeat("&nbsp;", 1) ?>
                                        <?php echo $produtos->prod_und. str_repeat("&nbsp;", 5) ?>
                                        <?php echo number_format($produtos->total,2) ?>
                                </td>
                                
                            </tr>
                            
                        <?php endforeach; ?>
                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                         </tr>

                        <tr>
                           <td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">
                                        &nbsp;Total Produtos<br/> 
                                        &nbsp;Descontos<br/> 
                                        &nbsp;Frete<br/>
                                        &nbsp;Total Pagar </td>
                           <td colspan="3" width="90%" style=" font-size:10px; text-align:right">
                                        <?php echo number_format($venda->total_prod,2) ?> <br/> 
                                        <?php echo number_format($venda->total_desconto,2)?><br/> 
                                        <?php echo number_format($venda->total_frete,2)?><br/> 
                                        <?php echo number_format($venda->total_pagar,2)?></td>
                        </tr>

                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">&nbsp;Meios de Pagamento</td>
                        </tr>
                        
                        
                        <tr>
                           <td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">
                        
                                    <?php if($venda->dinheiro > 0): ?>
                                         &nbsp;Dinheiro<br/> 
                                    <?php endif; ?>
                                    <?php if($venda->pix > 0): ?>
                                         &nbsp;Pix<br/> 
                                    <?php endif; ?>
                                    <?php if($venda->cartao > 0): ?>
                                         &nbsp;Cartão<br/> 
                                    <?php endif; ?>
                                    <?php if($venda->cartao_debito > 0): ?>
                                         &nbsp;Cartão<br/> 
                                    <?php endif; ?>
                                    <?php if($venda->vlr_duplicata > 0): ?>
                                         &nbsp;Duplicata<br/> 
                                    <?php endif; ?>
                                        
                            </td>
                           <td colspan="3" width="90%" style=" font-size:10px; text-align:right">
                               
                                    <?php if($venda->dinheiro > 0): ?>
                                         <?php echo number_format($venda->dinheiro,2) ?> <br/>
                                    <?php endif; ?>
                               
                                    <?php if($venda->pix > 0): ?>
                                         <?php echo number_format($venda->pix,2) ?> <br/>
                                    <?php endif; ?>
                                    <?php if($venda->cartao > 0): ?>
                                         <?php echo number_format($venda->cartao,2) ?> <br/>
                                    <?php endif; ?>
                                    <?php if($venda->cartao_debito > 0): ?>
                                         <?php echo number_format($venda->cartao_debito,2) ?> <br/>
                                    <?php endif; ?>
                                    <?php if($venda->vlr_duplicata > 0): ?>
                                         <?php echo number_format($venda->vlr_duplicata,2) ?> <br/>
                                    <?php endif; ?>
                                    
                        </tr>
                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                        </tr>

                        <tr>
                           <td colspan="6" style="font-size:10px; border-top:1px solid; font-family: sans-serif;">
           
                        <?php if($duplicatas) : ?>
            
                                <p>
                                    <p><div style="float:left; width:100%; text-align:center; font-family: sans-serif;">Duplicatas a Pagar</div></p><br>
                                    <p><div style="float:left; width:100%; text-align:left; font-family: sans-serif;">Tipo Cobrança <?php echo str_repeat('&nbsp;', 10) ?>Vencimento <?php echo str_repeat('&nbsp;', 10) ?>Valor a Pagar &nbsp;&nbsp;</div></p><br>
                                </p>
                                <?php foreach ($duplicatas as $duplicata) :?>
                                    <p> 
                                        <div style="float:left; font-family: sans-serif; width:30%"><?php echo $duplicata->tipo_parcela ?></div> 
                                        <div style="float:left; width:20%"><?php echo str_repeat('&nbsp;', 4); ?><?php echo formata_data_banco_sem_hora($duplicata->dt_vcto) ?> </div> 
                                        <div style="float:left; width:18%; text-align:right"><?php echo str_repeat('&nbsp;', 22); ?><?php echo number_format($duplicata->vlr_parcela, 2); ?> </div>
                                    </p><br/>
                                <?php endforeach ;?>
                                       
                           </td>

                        </tr>          
            
            
                        <tr>            
            
                           <td colspan="6" style="font-size:12px; font-family: sans-serif;">
                                    <p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente e acordado com a compra dos produtos acima relacionados e sua forma de pagamento!</div></p><br/><br/><br/><br/><br/><br/>
                                            <p><div style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Cliente</div></p> <br/>
                                   </td>
                        </tr>
                                                   
                                       
                                       
                <?php endif ;?>      
                                       
             </table>
             <span style="font-size:12px">Obs./Entrega:</span><br>
             <span style="font-size:12px"><?php echo $venda->obs ?></span><br/>
             <strong><?php echo str_repeat('&nbsp;',20) ?>Até a Volta...</strong>
            
            
             <script>
                      
                      window.print();
                      
             </script>
            
            
             </body>
             </html>