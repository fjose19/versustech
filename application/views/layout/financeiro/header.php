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

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/app.css'); ?> " media="all">
        <style>

            html{ overflow-y:auto};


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

</head>
<body>

    <div class="float-right">

        <!-- Topbar -->



        <!-- Topbar Navbar -->
        <ul class="navbar-nav ml-auto">

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">

                <?php if ($this->ion_auth->logged_in()): ?>

                    <?php if (isset($_SESSION['idFilial'])) :; ?>
                        <span ><font style="color: #136497; font-weight: bold" > Filial:</font>&nbsp;&nbsp;<font style="color: #ffffff; font-weight: bold" ><?php echo $_SESSION['idFilial'] . ' - ' . $_SESSION['nomeFilial']; ?></font></span><br>
                    <?php endif; ?>

                    <span ><font style="color: #136497; font-weight: bold" > Franquia:</font>&nbsp;&nbsp;<font style="color: #ffffff; font-weight: bold" ><?php echo $usuario_logado->franquia ?></font></span><br>

                <?php endif; ?>

                <a  href="<?php echo base_url('home') ?>" class="btn btn-success btn-sm btn-info">
                    <i class="fas fa-laptop-house"></i>&nbsp;&nbsp; <span ><font style="color: #136497; font-weight: bold" > Menu Inicial</font></span>
                </a>
                <br>

                <a class="nav-link dropdown-toggle btn btn-success btn-sm btn-info mt-1" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    <?php if ($this->ion_auth->logged_in()): ?>
                        <span ><font style="color: #136497; font-weight: bold" > Usuário Logado:</font>&nbsp;&nbsp;<font style="color: #ffffff; font-weight: bold" > <?php echo $usuario_logado->first_name ?></font></span>
                    <?php endif; ?>

                </a>
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">


                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                        Perfil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Sair do Sistema
                    </a>

                </div>
            </li>

        </ul>

    </div>         




    <div class="topo" style="background-color: #17a2b8">

        <img src="<?php echo base_url('public/img/index/versus_200x100.fw.png') ?>"><br>

    </div>
    
    <div class="titulo"><strong><h3>Controle Financeiro</h3></strong></div>
    
    <div class="botoesControle">

        <div style="text-align: center">

            <a href="<?php echo base_url('cpr/ccx') ;?>" style=" text-decoration: none"><button class="ml-2" style="width: 100px; height: 70px;"><strong>Controle Caixa</strong></button></a>
            <a href="<?php echo base_url('pagar') ;?>" style=" text-decoration: none"><button class="ml-2" style="width: 100px; height: 70px;"><strong>Contas a Pagar</strong></button></a>    
            <a href="<?php echo base_url('receber') ;?>" style=" text-decoration: none"><button class="ml-2" style="width: 100px; height: 70px;"><strong>Contas a Receber</strong></button></a>    
            <a href="<?php echo base_url('contacorrente');?>" style="text-decoration: none"><button class="ml-2" style="width: 100px; height: 70px;"><strong>Conta Corrente</strong></button></a>    
            <a href="<?php echo base_url('custos') ;?>" style=" text-decoration: none"><button type="submit" class="ml-2" style="width: 100px; height: 70px;"><strong>Centro de Custos</strong></button></a>    


        </div>


    </div>


