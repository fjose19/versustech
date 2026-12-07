<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>SuperLider Online </title>
      <meta name="viewport" content="width=device-width,initial-scale=1">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/app.css'); ?> " media="all">
    <style>
        html {
            overflow-y: auto
        }
        .topo {
            background: #000;
            height: 48px;
        }

        .botoesControle {
            position: relative;
            width: 60%;
            /* ajuste a largura */
            height: 60%;
            /* ajuste a altura */
            margin: 0 auto;
            /* alinha a div no centro */
            top: -75px;
            /*CONTROLE AQUI A DISTANCIA*/
        }

        .titulo {
            position: relative;
            width: 30%;
            /* ajuste a largura */
            height: 60%;
            /* ajuste a altura */
            margin: 0 auto;
            /* alinha a div no centro */
            top: -80px;
            /*CONTROLE AQUI A DISTANCIA*/
            text-align: center;
            color: #ffffff;


        }

        .bloco_conteudo {

            float: left;
            width: 40%;
            height: 450px;
            margin-top: 5%;
            margin-left: 2%;
            margin-right: 1%;
            margin-bottom: 1%;


        }


        .tab_menu {

            width: 550px;
            height: 230px;

            background-repeat: no-repeat;
            background-image: url("<?php echo base_url('public/img/menu.png') ?>");
            background-size: contain;
            background-position: calc(25%);


            position: fixed;
            position: absolute;
            margin-top: 3%;
            left: 45%;
            margin-right: -50%;
            transform: translate(-50%, -50%);

            font-family: sans-serif;
            color: dodgerblue;

            font-size: 12px;
            font-style: normal;


        }

        .celula_tab_menu {

            width: 130px;

            text-align: center;
        }




        .efeito_btn {
            transition: all .5s;
            border: 10px solid transparent;
        }

        .efeito_btn:hover {
            border: 10px solid #136497;
            border-radius: 50%;
        }



        .btn-sair {
            margin-right: 3%;
            margin-top: 1.8%;
            background-color: #CC1100;
            width: 150px;
            height: 50px;
            float: right;
            text-align: center;
            font-size: x-large;
            font-family: Arial, Helvetica, sans-serif;
            color: #fff;
            font-stretch: expanded;
            font-weight: bold;


            text-decoration: none;
            display: block;
            position: center top;

            border-radius: 10px;

            display: flex;
            justify-content: center;
            align-items: center;




        }
    </style>



    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url('public/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"'); ?>" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    
   

    <!-- Custom styles for this template-->
    <link href=" <?php echo base_url('public/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href=" <?php echo base_url('public/css/app.css'); ?>" rel="stylesheet">
    
    <?php if (isset($styles)) : ?>

        <?php foreach ($styles as $style) : ?>
            <link href=" <?php echo base_url('public/' . $style); ?>" rel="stylesheet">
        <?php endforeach; ?>

    <?php endif; ?>
    
    
     <!-- Plgin Datatable -->
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.13.2/b-2.3.4/r-2.4.0/datatables.min.css"/>


</head>

<body>

    <?php

    if (isset($_SESSION['franquia'])) {
        $filiais = $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia']));
    }


    ?>

    <a class="btn-sair" type="button" href="<?php echo base_url('login/logout') ?>">Sair</a>

    <div class="topo" style="background-color: #17a2b8">

        <img src="<?php echo base_url('public/img/index/versus_200x100.fw.png') ?>"><br>

    </div>

    <table class="tab_menu ml-5">
        <tr>
            <td>

                <table style="width: 92%; margin-left: 4%;">
                    <tr style="background-color: #136497; width: 100%">
                        <td style="color: #fff; font-size: large; text-align: center">Menu de Opções do Sistema</td>
                    </tr>
                </table>

                <table style="width: 92%; margin-left: 4%">
                    <tr>
                        <label style="color: #fff; margin-left: 4%"><strong>Filial de Acesso:</strong></label>

                        <form class="user" name="form_add" action="<?php echo base_url('home'); ?>" method="POST">
 
                            <select class="custom-select" name="idFilial" id="idFilial" style="width:84%; margin-left: 4%">
                                <?php foreach ($filiais as $filial) :  ?>
                                    <?php if (isset($_SESSION['idFilial'])) : ?>
                                        <option value="<?php echo $filial->filial_id; ?>" <?php echo ($filial->filial_id == $_SESSION['idFilial'] ? 'selected' : ''); ?>> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php else : ?>
                                        <option value="<?php echo $filial->filial_id; ?>"> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php endif;  ?>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-success">Iniciar</button>

                        </form>
                    </tr>
                </table>

                <?php if (isset($_SESSION['idFilial'])) : ?>
                    <?php if ($_SESSION['idFilial'] > 0) : ?>
                    
                           
                    
                        <table style="width: 100%"> 
                            <tr>
                                <td class="celula_tab_menu"><a href="<?php echo base_url('/home/index_cadastros') ?>"><img class="efeito_btn" src="<?php echo base_url('public/img/botoes/Cadastro.fw.png'); ?>" style="width:80%; height:65% !important"><br>Cadastros</a></td>
                                <td class="celula_tab_menu"><a href="<?php echo base_url('/movimentos'); ?>"><img class="efeito_btn" src="<?php echo base_url('public/img/botoes/Movimento.fw.png'); ?>" style="width:80%; height:65% !important"><br>Movimentos</a></td>
                                <td class="celula_tab_menu"><a href="<?php echo base_url('/cpr'); ?>"><img class="efeito_btn" src="<?php echo base_url('public/img/botoes/financeiros.fw.png'); ?>" style="width:80%; height:65% !important"><br>Financeiro</a></td>
                                <td class="celula_tab_menu"><a href="<?php echo base_url('/fiscal')?>"><img class="efeito_btn" src="<?php echo base_url('public/img/botoes/fiscais.fw.png'); ?>" style="width:80%; height:65% !important"><br>Fiscal</a></td>
                                <td class="celula_tab_menu"><a href="<?php echo base_url('/home/index_auxiliares') ?>"><img class="efeito_btn" src="<?php echo base_url('public/img/botoes/auxiliar.fw.png'); ?>" style="width:80%; height:65% !important"><br>Auxiliares</a></td>
                            </tr>
                        </table>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
    </table>