 
              <html> 
                  <head>   
                      <title>Imprimindo Orcamento</title>   
            
                  <style type="text/css">
                    
                    @page{margin: 0.0in 0.0in 0.0in 0.0in;}
                    
                  </style>   
            
            
                  </head>   
                  <body width="200px">
                       <table width="150px">  
            
                           <tr> 
                                <td style="text-align:center">
                                   <colspan="6" style="width:100%; font-size:10px; font-family: sans-serif; text-align:center">
                                   <span  style="font-size:18px !important"><strong> <?php echo $filial->filial_nome_fantasia ?> </strong></span><br/>
               
                                   CNPJ : &nbsp; <?php echo $filial->filial_cnpj; ?> &nbsp;&nbsp; IE: <?php echo $filial->filial_ie ?>  <br/>&nbsp;&nbsp; Fone: <?php echo $filial->filial_telefone_movel ?> &nbsp;|<?php echo $filial->filial_telefone_fixo ?>. <br/>
                                   End  : &nbsp; <?php echo $filial->filial_endereco ;?> &nbsp;&nbsp; - Bairro:&nbsp; <?php echo $filial->filial_bairro ;?> &nbsp;&nbsp; Cidade: <?php echo $filial->filial_cidade ?> /<?php echo $filial->filial_estado ?><br/>
                                   <br/>                         
                                 
                    
                                     <strong> Emissão : <?php echo formata_data_banco_com_hora($orcamento->orca_dt) ?> </strong>&nbsp;&nbsp;&nbsp;'
                                     <strong>Orca. nº ' <?php echo $orcamento->orca_id ?> </strong><br/>
                                     <strong> Vend.: <?php echo $vendedor->nome ?></strong>
                                 </td> 
                         
                           </tr> 
            
                           <tr> 

                            <td colspan="6" style="width:90%; font-size:10px; font-family: sans-serif; text-align:center; border-bottom:1px solid">
                                   <span  style="font-size:18px !important"><strong>ORCAMENTO</strong></span><br/>
                            </td> 
                         
                           </tr> 

            <?php if($cliente) : ?>
            
                <?php  $cpf_somenteNumeros = preg_replace('/[^0-9]/', '', $cliente->cliente_cpf_cnpj) ?>
                
                <?php if($cpf_somenteNumeros >0) : ?>
                               <tr> 
                                   <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;"> 
                                          <strong>Cliente: <?php echo $cliente->cliente_id ?> &nbsp;- <?php echo $cliente->cliente_nome ?> </strong><br/>
                                           CPF: <?php echo $cliente->cliente_cpf_cnpj ?> &nbsp; RG: <?php echo $cliente->cliente_rg_ie ?> Fone: <?php echo $cliente->cliente_fone ?> <br/>
                                           End: <?php echo $cliente->cliente_endereco ?> &nbsp; Bairro: <?php echo $cliente->cliente_bairro ?> &nbsp; Cidade: <?php echo $cliente->cliente_xmunicipio ?>  / <?php echo $cliente->cliente_uf ?>
                                     </td> 

                               </tr> 
    
                <?php else :?>
                
                
                                   <tr> 
                                       <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;"> 
                                                <strong>Cliente: <?php echo $cliente->cliente_id ?> &nbsp;- <?php echo $cliente->cliente_nome ?> </strong><br/>
                                        </td> 

                                   </tr> 
                <?php endif; ?>
            <?php else :?>
              
                               <tr> 
                                   <td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid">
                                            <strong>Cliente: 0 &nbsp;- <?php echo $orcamento->cliente_nome ?> </strong><br/>
                                   </td> 

                               </tr> 

            <? endif ;?>
            
                       </table>  
            
                       <table width="150px">  
            
            
                           <tr> 
                              <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">Codigo&nbsp;&nbsp;  Descrição <?php echo str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4) ?> Preco <?php echo str_repeat("&nbsp;", 4) ?> Qtde. &nbsp;&nbsp; Und. <?php echo str_repeat("&nbsp;", 4) ?> Total</td> 
                           </tr> 
                            <?php foreach ($produtos_orcamento as $produtos): ?>
                                <tr>
                                    <td colspan="6" width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">
                                        <div style="text-align:left">
                                            <?php echo $produtos->prod_id . '&nbsp;&nbsp;' . $produtos->prod_descr; ?>
                                        </div>
                                        <?php echo number_format($produtos->preco_unit, 2) . str_repeat("&nbsp;", 5); ?>
                                        <?php echo $produtos->qtde . str_repeat("&nbsp;", 1); ?>
                                        <?php echo $produtos->prod_und . str_repeat("&nbsp;", 5); ?>
                                        <?php echo number_format($produtos->total, 2); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

            
                           <tr> 
                              <td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td> 
                           </tr> 

                           <tr> 
                              <td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">
                                        Total Produtos<br/> 
                                        Descontos<br/> 
                                        Frete<br/>
                                        Total Pagar 
                              </td> 
                              <td colspan="3" width="90%" style=" font-size:10px; text-align:right">
                                        <?php echo number_format($orcamento->orca_total_prod,2) ?> <br/> 
                                        <?php echo  number_format($orcamento->orca_total_desc,2) ?> <br/> 
                                        <?php echo  number_format($orcamento->orca_frete,2) ?> <br/> 
                                        <?php echo  number_format($orcamento->orca_total_pagar,2) ?>
                              </td> 
                           </tr> 

                           <tr>             
            
                              <td colspan="6" style="font-size:12px; font-family: sans-serif;"> 
                                       <p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente que este documento trata-se de um orçamento preços podem ser alterados sem aviso prévio!</div></p><br/><br/><br/>
                                       <p><div style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Vendedor</div></p> <br/>
                              </td> 
                           </tr> 
                </table> 
                <span style="font-size:12px">Obs./Entrega:</span><br> 
                <span style="font-size:12px"> <?php echo $orcamento->orca_obs ?> </span><br/> 
                <strong><?php echo  str_repeat('&nbsp;',20) ?> Até a Volta...</strong> 
    
            
                  <script>
                      
                      window.print();
                      
                  </script>
            
            
            
                </body> 
                </html> 
     



           