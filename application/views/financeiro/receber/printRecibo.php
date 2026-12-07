<html>
               <head>  
                   <title>Imprimindo Recibo</title>  
            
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
                                 
                    
                                     <strong>Emissão : <?php echo formata_data_banco_sem_hora($movCCx->dt_mov) ;?></strong>&nbsp;&nbsp;&nbsp;
                                     <strong>Controle. nº <?php echo $movCCx->controle ?></strong><br/>
                                     <strong>Recebido por: <?php echo $usuario ?>
                                 .</td>
                         
                        </tr>


                        <tr>
                            <td colspan="6" style="text-align:center; font-size:24px; font-weight: bold; border:1px solid" class="p-2">
                                   R E C I B O
                            </td>
                        </tr>

                        <tr>
                           <td colspan="4" width="90%" style="font-weight: bold; font-size:18px; font-family: sans-serif">
                                <br>
                                Total Recibido
                                <br>
                                <br>
                            </td>
                           <td colspan="4" width="90%" style="font-weight: bold; font-size:18px; text-align:right">
                                <br>
                                <?php echo number_format($movCCx->valor,2)?>
                                <br>
                                <br>
                            </td>
                        </tr>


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
                    </table> 
            
                    <table width="265px"> 
                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                         </tr>

                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">&nbsp;Meios de Pagamento</td>
                        </tr>
                        
                        
                        <tr>
                           <td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">
                        
                                    <?php if($movCCx->dinheiro > 0): ?>
                                         &nbsp;Dinheiro<br/> 
                                    <?php endif; ?>
                                    <?php if($movCCx->pix > 0): ?>
                                         &nbsp;Pix<br/> 
                                    <?php endif; ?>
                                    <?php if($movCCx->cartao > 0): ?>
                                         &nbsp;Cartão<br/> 
                                    <?php endif; ?>
                                    <?php if($movCCx->pix > 0): ?>
                                         &nbsp;Pix<br/> 
                                    <?php endif; ?>
                                        
                            </td>
                           <td colspan="3" width="90%" style=" font-size:10px; text-align:right">
                               
                                    <?php if($movCCx->dinheiro > 0): ?>
                                         <?php echo number_format($movCCx->dinheiro,2) ?> <br/>
                                    <?php endif; ?>
                               
                                    <?php if($movCCx->pix > 0): ?>
                                         <?php echo number_format($movCCx->pix,2) ?> <br/>
                                    <?php endif; ?>
                                    <?php if($movCCx->cartao > 0): ?>
                                         <?php echo number_format($movCCx->cartao,2) ?> <br/>
                                    <?php endif; ?>
                                    
                        </tr>
                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                        </tr>

                        <tr>
                           <td colspan="6" style="font-size:10px; border-top:1px solid; font-family: sans-serif;">
           
                        <?php if($duplicatas) : ?>
            
                                <p>
                                    <div 
                                        style="float:left; width:100%; text-align:center; font-family: sans-serif;"
                                    ><br>Duplicatas a Recebidas
                                    </div>
                                </p>
                                <br>
                               
                               
                                <table width="100%">
                                    <tr>
                                        <td style="font-size:10px; font-family: sans-serif;">Fatura</td>
                                        <td style="font-size:10px; font-family: sans-serif;">Compra</td>
                                        <td style="font-size:10px; font-family: sans-serif;">Dt.Pgto</td>
                                        <td style="font-size:10px; font-family: sans-serif; text-align:right">Original</td>
                                        <td style="font-size:10px; font-family: sans-serif; text-align:right">Pago</td>
                                    </tr>
                                    <?php foreach ($duplicatas as $duplicata) :?>
                                    <tr>
                                        <td style="font-size:10px; font-family: sans-serif;"><?php echo $duplicata->num_fat ?></td>
                                        <td style="font-size:10px; font-family: sans-serif;"><?php echo formata_data_banco_sem_hora($duplicata->dt_mov) ?></td>
                                        <td style="font-size:10px; font-family: sans-serif;"><?php echo formata_data_banco_sem_hora($duplicata->dt_pgto) ?></td>
                                        <td style="font-size:10px; font-family: sans-serif; text-align:right"><?php echo number_format($duplicata->vlr_parcela,2) ?></td>
                                        <td style="font-size:10px; font-family: sans-serif;  text-align:right"><?php echo number_format($duplicata->vlr_quitado,2) ?></td>
                                    </tr> 
                                    <?php endforeach ;?>
                                
                                </table>
                                       
                           </td>

                        </tr>          
            
            
                        <tr>            
            
                           <td colspan="6" style="font-size:12px; font-family: sans-serif;">
                                    <p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente e acordado com o pagamento acima relacionados </div></p><br/><br/><br/><br/><br/><br/>
                                    <p><br><div style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Recebedor</div></p> <br/>
                                   </td>
                        </tr>
                                                   
                                       
                                       
                <?php endif ;?>      
                                       
             </table>
             
             <strong><?php echo str_repeat('&nbsp;',20) ?>Até Breve...</strong>
            
            
             <script>
                      
                      window.print();
                      
             </script>
            
            
             </body>
             </html>