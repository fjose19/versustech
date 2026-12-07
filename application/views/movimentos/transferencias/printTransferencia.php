<html>
               <head>  
                   <title>Imprimindo Transferencia</title>  
            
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

                                    <h2>Transferência</h2>
                    
                                     <strong> Emissão : <?php echo formata_data_banco_sem_hora($transferencia->data) ?></strong>
                                      &nbsp;&nbsp;&nbsp;
                                      <?php echo ($transferencia->hora) ?>
                                      &nbsp;&nbsp;&nbsp;
                                     <strong>Fat. nº <?php echo $transferencia->num_fat ?></strong><br/>
                                     <strong>Operador.: <?php echo $operador ?>
                                 .</td>
                         
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid"> 
                                <strong>Destino: &nbsp; <?php echo $destino->filial_nome_fantasia ?></strong><br/>
                            </td>
                        </tr>

                    </table> 
            
                    <table width="265px"> 
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">Codigo&nbsp;&nbsp;  Descrição <?php echo str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4) ?>Preco<?php echo str_repeat("&nbsp;", 4) ?>  Qtde. &nbsp;&nbsp; Und. <?php echo str_repeat("&nbsp;", 4) ?> Total</td>
                        </tr>

                        <?php foreach ($produtos as $prod) : ?>
                        
                            <tr>
                            <td colspan="6" width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">
                                    <div style="text-align:left"><?php echo $prod->prod_id ?>&nbsp;&nbsp;<?php echo $prod->prod_descr ?></div>
                                        <?php echo  number_format($prod->preco_unit,2) .str_repeat("&nbsp;", 5) ?>
                                        <?php echo $prod->qtde . str_repeat("&nbsp;", 1) ?>
                                        <?php echo $prod->prod_und. str_repeat("&nbsp;", 5) ?>
                                        <?php echo number_format($prod->total,2) ?>
                                </td>
                                
                            </tr>
                            
                        <?php endforeach; ?>
                        
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                         </tr>

                        <tr>
                           <td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">
                                        Total</td>
                           <td colspan="3" width="90%" style=" font-size:10px; text-align:right">
                                        <?php echo number_format($transferencia->valor,2) ?> <br/> 
                        </tr>
                       
                        <tr>
                           <td 
                              colspan="6" 
                              width="90%" 
                              style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">
                            </td>
                        </tr>

                        <tr>            
            
                           <td colspan="6" style="font-size:12px; font-family: sans-serif;">
                                    <p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente e acordado do transporte dos produtos acima relacionados e sua quantidade!</div></p><br/><br/><br/><br/><br/><br/>
                                    <p>
                                        <div 
                                           style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center"
                                        >
                                        Motorista: &nbsp;&nbsp; <?php echo $transferencia->motorista; ?>
                                        </div>
                                    </p> 
                                    <br/>
                                   </td>
                        </tr>

                        <tr>            
            
                            <td colspan="6" style="font-size:12px; border:solid 2px; font-family: sans-serif;">
                                <br/><br/>
                                <p>Conferido por: _____________________________________</p>
                                <br/>
                                </td>
                        </tr>

                        <tr>            
            
                            <td colspan="6" style="font-size:12px; border:solid 2px; font-family: sans-serif;">
                                <br/><br/>
                                <p>Recebido por: _____________________________________</p><br/><br/>
                                <p>
                                    
                                    em:____/_____/_______ as ___: ___
                                </p> 
                                <br/>
                                </td>
                        </tr>
                                                   
             </table>
             <span style="font-size:12px">Obs.:</span><br>
             <span style="font-size:12px"><?php echo $transferencia->obs ?></span><br/>
             <strong><?php echo str_repeat('&nbsp;',20) ?>Até a Volta...</strong>
            
            
             <script>
                      
                      window.print();
                      
             </script>
            
            
             </body>
             </html>