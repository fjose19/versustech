<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <title>
            
            <?php if(isset($_SESSION['franquia'])) : ?>
                <?php echo $_SESSION['franquia'] ;?> &nbsp;Online
            <?php else :?>
                VersusCloud ERP
            <?php endif;?>        
            
        </title>

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/app.css'); ?> " media="all">
        <style>

            html{ overflow-y:auto};

            input[readonly],
            .form-control[readonly] {
                height: calc(1.5em + .5rem + 2px) !important;
                padding: .25rem .5rem !important;
                font-size: .875rem !important;
                line-height: 1.5 !important;
                background-color: #fff !important; /* evita o fundo cinza */
                color: #000 !important;
            }

            .form-control-sm[readonly] {
                height: calc(1.5em + .5rem + 2px) !important;
                padding: .25rem .5rem !important;
                font-size: .875rem !important;
                line-height: 1.5 !important;
                background-color: #fff !important; /* evita o fundo cinza */
                color: #000 !important;
            }


            body { background: #f6f6fb; }
            .app-header { background: #fff; border-bottom: 1px solid #e9e9ef; }
            .large-btn { font-size: 1.05rem; padding: .9rem 1rem; border-radius: .75rem; }
            .product-row { background: #fff; border-radius: .6rem; padding: .6rem; margin-bottom: .6rem; box-shadow: 0 1px 3px rgba(0,0,0,.03); }
            .cart-summary { position: sticky; bottom: 0; background:#fff; padding: .6rem; border-top:1px solid #e9e9ef; }
            .small-muted { font-size: .85rem; color: #6c6c7a; }
            .text-strong { font-weight:600; }
            @media(min-width:768px){ .container { max-width:760px; } }

            .topo {
                background: #000;
                height: 48px;
            }

            .botoesControle {
                position: relative;
                width: 60%; /* ajuste a largura */
                height: 60%; /* ajuste a altura */
                margin: 0 auto; /* alinha a div no centro */
                top: -75px; /*CONTROLE AQUI A DISTANCIA*/

                
                
            }
            .titulo {
                position: relative;
                width: 30%; /* ajuste a largura */
                height: 60%; /* ajuste a altura */
                margin: 0 auto; /* alinha a div no centro */
                top: -80px; /*CONTROLE AQUI A DISTANCIA*/
                text-align: center;
                color: #ffffff;
                    

            }
            
            .titulo-balcao {
                position: relative;
                width: 30%; /* ajuste a largura */
                height: 60%; /* ajuste a altura */
                margin: 0 auto; /* alinha a div no centro */
                top: -80px; CONTROLE AQUI A DISTANCIA*/
                text-align: center;
                
                    

            }
            
            .fundo_food{

                width: 700px;
                height: 300px;

                background-repeat: no-repeat;
                background-image: url("<?php echo base_url('public/img/menu.png') ?>");
                background-size: contain;
                background-position: calc(25%);

                position: absolute;
                top: 58%;
                left: 45%;
                margin-right: -50%;
                transform: translate(-50%, -50%); 

                font-family: sans-serif;
                color: dodgerblue;

                font-size: 12px;
                font-style: normal;


            }


            .zebraUm{background:#C4DCC4}
            .zebraDois{background:#EBF3EB}

        </style>


    </style>    
    
   

    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url('public/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"'); ?>" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href=" <?php echo base_url('public/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href=" <?php echo base_url('public/css/app.css'); ?>" rel="stylesheet">

    <?php if (isset($styles)): ?>

        <?php foreach ($styles as $style): ?>
            <link href=" <?php echo base_url('public/' . $style); ?>" rel="stylesheet">
        <?php endforeach; ?>

    <?php endif; ?>
    
    <link href="https://printjs-4de6.kxcdn.com/print.min.css" rel="stylesheet"/>
</head>
<body>

   
    


