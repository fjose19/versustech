<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Etiquetas</title>

    <script 
         src="https://code.jquery.com/jquery-3.7.1.min.js" 
         integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
         crossorigin="anonymous"
    ></script>
   
    <style>
        /* Define o tamanho da página para impressão */
        @page {
            size: 110mm 33mm; /* Define o tamanho do papel como 10cm x 3cm */
            margin: 0; /* Define margens como 0 para maximizar o uso do espaço */
            margin-top: 0;
            margin-bottom: 0;

        }

        @page :first {
            margin-top: 0;
            margin-bottom: 0;
        }

        @page :blank {
            margin: 0;
        }

        /* Estilo para o conteúdo */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
 
    </style>


</head>
<body>





        <div id="exibeEtqVarejoAtacado"> 
                <fieldset style="width:160mm; height:43mm; font-size:10px; margin:1%; margin-left:2%">  

                    <div style="display:flex;margin-top:2%; margin-left:2%"> 
                       
                            <div><input type="text" id="tituloEAN" value="<?= $tabPrecos['prod_cod_barra'] ?>" style="width:150px; font-weight: bold;border:none; font-size:18px"></div> 
                            <div> <input type="text" id="tituloPRODUTO" value="<?= $tabPrecos['prod_descr'] ?>" style="width:430px; font-weight: bold; border:none; font-size:18px"></div> 
                       <hr>
                    </div><br> 
                    
                    <div style="margin-top:-2%; display:flex; margin-left:2%"> 

                            <div style="width:110px; text-align:right; float:left"> 
                                <img id="ean-img" 
                                     src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo trim($tabPrecos['prod_cod_barra']) ;?>" 
                                     alt="QR Code"
                                /><br>
                       
                                
                            </div> 
                            <div style="width:150px; font-size:16px; float:left; margin-left:5%"> 
                                <p align="center">
                                    ATACADO<br> 
                                    Apartir de <input type="text" id="etqQtdeAtacado" value="<?= $tabPrecos['qtde_atacado'] ?>" style="width:30%; text-align:center; font-weight: bold;"/> UN<br> 
                                    <strong style="font-weight: bold; font-size:20px">R$</strong> &nbsp;&nbsp; <input type="text" value="<?= $tabPrecos['preco_va'] ?>" id="etqVlrAtacado" style="width:60%; text-align:right; font-weight: bold; border:none; font-size:20px"><br> 
                                    
                                </p> 

                            </div> 
                            <div style="width:195px; height:100px; font-size:14px; border: 1px solid; float:left; margin-left:10%" > 
                                <p align="center" > 
                                   
                                    <input 
                                       type="text" 
                                       value="<?= $tabPrecos['preco_vv'] ?>" 
                                       id="etqVlrVarejo" 
                                       style="width:90%; margin-top:-5px; text-align:right; font-weight: bold; border:none; font-size:50px"
                                    > 
                                
                                    VAREJO<br> 
                                    Unidade
                                    
                                </p> 
                                
                            </div> 


                    </div> 
                    <div style="font-size:15px; margin-top:-2%;margin-left:2%">
                        
                        <span >
                                    Emb. c/ <input type="text" id="etqQtdeEmbalagem" value="<?=$tabPrecos['qtde_atacado']?>" style="width:10%; text-align:center; font-weight: bold; border:none"/> UN 
                                    &nbsp;
                                    <strong style="font-weight: bold;">R$</strong> &nbsp;&nbsp; <input type="text" id="etqVlrEmbalagem" value="<?= $tabPrecos['preco_va'] * $tabPrecos['qtde_atacado'] ?>" style="width:20%; font-weight: bold; border:none; font-size:20px">  
                               
                                </span>
                        
                    </div>
                    

                </fieldset> 

        </div> 

        <script>
          
               window.print();        
    
        </script>
</body>     


</html>