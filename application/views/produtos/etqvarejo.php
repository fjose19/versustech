<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator/umd/qrcode.js"></script>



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

    <div id="exibeEtqVarejo" style="margin-top:-10px"> 
                <fieldset style="width:160mm; height:45mm; font-size:10px; margin:1%; margin-left:2%">  

                    <div style="display:flex;margin-top:2%; margin-left:2%"> 
                            
                            
                        
                            <input 
                               type="text" 
                               id="tituloEAN" 
                               class="col-12"
                               value="Código: &nbsp; <?= $tabPrecos['prod_id'] ?> &nbsp;&nbsp; Cod.Barra: &nbsp;<?= $tabPrecos['prod_cod_barra'] ?>" 
                               style="font-weight: bold;border:none; font-size:18px"
                            > 
                                
                           
                            
                       <hr>
                    </div><br> 
                    
                    <div style="margin-top:-3%; display:flex; margin-left:2%"> 


                        <div class="row">

                             <div class="col-3">

                                <div style="width:110px; text-align:right;"> 
                                    <img id="ean-img" 
                                        src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo trim($tabPrecos['prod_cod_barra']) ;?>" 
                                        alt="QR Code"
                                    /><br>
                                </div> 

                             </div>

                             <div class="col-9">

                                <div class="row">
                                   

                                        <label 
                                         id="tituloEAN"
                                         style="font-weight: bold;border:none; font-size:20px; margin-left:4%"
                                        ><?= $tabPrecos['prod_descr'] ?></label>

                                      
                                   
                                </div>
                                <div class="row">

                                    <?php if($_SESSION['franquia'] == 'IZAIAS') : ?>
                                        <div style="width:260px; height:80px; font-size:20px; border: 1px solid;margin-left:40%; padding:2%" > 
                                        
                                            <p align="center"> 
                                                <strong style="font-weight: bold; font-size:50px">R$</strong> &nbsp;&nbsp; 
                                                <input 
                                                type="text" 
                                                value="<?= number_format($tabPrecos['preco_vv'],2) ?>" id="etqVlrVarejo" 
                                                style="width:60%; text-align:right; font-weight: bold; border:none; font-size:60px; background-color: transparent"> 
                                            </p>
                                        </div>

                                    <?php else :?>
                                        <div style="width:250px; height:60px; font-size:20px; border: 1px solid;margin-left:18%; padding:2%" > 
                                        
                                            <p align="center"> 
                                                <strong style="font-weight: bold; font-size:40px">R$</strong> &nbsp;&nbsp; 
                                                <input 
                                                type="text" 
                                                value="<?= number_format($tabPrecos['preco_vv'],2) ?>" id="etqVlrVarejo" 
                                                style="width:60%; text-align:right; font-weight: bold; border:none; font-size:40px; background-color: transparent"> 
                                            </p>
                                        </div>
                                    <?php endif;?>    
                                        

                                </div>

                                 

                             </div>


                        </div>

                           
                                                 

                          


                    </div> 
                    
                    

                </fieldset> 

        </div> 
    
        <script>
            
               window.print();        
            
        </script>

</body>     


</html>