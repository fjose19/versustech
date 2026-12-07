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
                                 
                    
                                     <strong style="font-size:large"> Relatório de Contas a Receber</strong><br>
                                     <strong> Emissão : <?php echo formata_data_banco_sem_hora(date('Y-m-d')) ?></strong>&nbsp;&nbsp;&nbsp;
                                 .</td>
                         
                        </tr>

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
            
                    <table width="265px" style=" font-size:10px; font-family: sans-serif; border:none">
                        <tr>
                            <td>Contrato</td>
                            <td>Data</td>
                            <td>Original</td>
                            <td>Pago</td>
                            <td>Aberto</td>
                        </tr>
                    </table>
                               
                    <table width="265px" style="font-size:10px; text-align:right; font-family: sans-serif; border:none">
                        <?php foreach ($data as $ln) : ?>
                            <tr>
                                       <td style="text-align:left"><?= $ln['num_fat_filial']?></td>
                                       <td style="text-align:left"><?= $ln['emissao'] ;?></td>
                                       <td style="text-align:right"><?= $ln['vlr_parcela'] ;?></td>
                                       <td style="text-align:right"><?= $ln['vlr_pago'] ;?></td>
                                       <td style="text-align:right"><?= $ln['vlr_aberto'] ;?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>   
                    
                    <table width="265px">
                        <tr>
                           <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>
                         </tr>

                        <tr>
                           <td colspan="3" width="90%" style=" font-size:12px; font-family: sans-serif">
                              Total
                           </td>
                           <td colspan="3" width="90%" style=" font-size:12px; text-align:right">
                              <?php echo $totalAberto ;?> <br/> 
                           </td>             
                        </tr>
                                       
                    </table>
            
                <strong><?php echo str_repeat('&nbsp;',20) ?>Até a Volta...</strong>
            
            
                 <script>
                    window.print();
                 </script>
            
            
             </body>
</html>