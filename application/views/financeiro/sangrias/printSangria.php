
        <html>
           <head>
                       <style>
                          @page{margin: 0.0in 0.0in 0.0in 0.0in;}
                       </style>    
                       <title>sangria do caixa</title>
           </head>
           <body width="280px">

                <table width="260px" border="1px solid #ddd">
                    <tr> 
                                <td style="text-align:center">
                                   <colspan="6" style="width:100%; font-size:10px; font-family: sans-serif; text-align:center">
                                   <span  style="font-size:18px !important"><strong> <?php echo $filial->filial_nome_fantasia ?> </strong></span><br/>
               
                                   CNPJ : &nbsp; <?php echo $filial->filial_cnpj; ?> &nbsp;&nbsp; IE: <?php echo $filial->filial_ie ?>  <br/>&nbsp;&nbsp; Fone: <?php echo $filial->filial_telefone_movel ?> &nbsp;|<?php echo $filial->filial_telefone_fixo ?>. <br/>
                                   End  : &nbsp; <?php echo $filial->filial_endereco ;?> &nbsp;&nbsp; - Bairro:&nbsp; <?php echo $filial->filial_bairro ;?> &nbsp;&nbsp; Cidade: <?php echo $filial->filial_cidade ?> /<?php echo $filial->filial_estado ?><br/>
                                   <br/>                         
                                 
                    
                                     <strong> Emissão : <?php echo formata_data_banco_sem_hora($parametros['dt_mov']) ?> </strong>&nbsp;&nbsp;&nbsp;'
                                     <strong> Valor: </strong><br>
                                        <p style="text-align:center;"> 
                                          <strong style="text-align:center; font-size: 26px"> 
                                            R$ <?php echo number_format(str_replace(',', '', $parametros['valor']), 2) ?>
                                        </p>
                                 </td> 
                   
                    <tr>
                   
                    <tr>
                        <td> 
                           <p style="text-align:center">
                              <strong style="text-align:center; font-size: 24px">
                                RECIBO SANGRIA</strong><br>(&nbsp;<?php echo $parametros['tipo_operador'] ?>) &nbsp;
                            </p>
                            <strong><br> <strong>Operador:&nbsp;</strong><?php echo $parametros['operador_nome'] ?><br><strong>Supervisor:&nbsp;</strong><?php echo $parametros['supervisor_nome'] ?><br/>
                        </td>
                    </tr>


                    <tr>
                        <td> 
                                   <table width="100%" cellspacing="0">
                                   <thead style="font-weight:bold; font-size: 12px;">
                                      <tr> 
                                         <th>Meio Pgto</th> 
                                         <th>Complemento</th> 
                                         <th style="text-align:right">Valor</th> 
                                      </tr>
                                   </thead>
                               <tbody style="font-size:12px">

       <?php  for ($i = 0; $i < $parametros['qtde_pgto']; $i++) : ?>


                                      <tr> 
                                         <th> <?php echo $tipo_pgto[$i] ;?></th> 
                                         <th> <?php echo $complemento_pgto[$i] ;?> </th> 
                                         <th style="text-align:right"> <?php echo $vlr_pgto[$i] ?></th> 
                                      </tr>
        <?php endfor ;?>



                               </tbody>
                                   </table>
            <br>


            <strong>Correspondente a(ao):</strong><br>
            <?php echo $parametros['referente'] ?> <br/>
            </td>
                     </tr>

                    <tr>
                        <td width="260px" style="text-align:Center">
            <br><br><strong>__________________________</strong><br>
            Operador<br>
            <?php echo $parametros['operador_nome'] ?>

            <br><br><strong>__________________________</strong><br>
            Supervisor<br>
            <?php echo $parametros['supervisor_nome'] ?>
            </td>
                    </tr>



         </table>

         </body>
         </html>