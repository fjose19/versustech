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
            
            
            /* Carroussel */
                .media-carousel 
                {
                  margin-bottom: 0;
                  padding: 0 40px 30px 40px;
                  margin-top: 30px;
                }
                /* Previous button  */
                .media-carousel .carousel-control.left 
                {
                  left: -12px;
                  background-image: none;
                  background: none repeat scroll 0 0 #222222;
                  border: 4px solid #FFFFFF;
                  border-radius: 23px 23px 23px 23px;
                  height: 40px;
                  width : 40px;
                  margin-top: 30px
                }
                /* Next button  */
                .media-carousel .carousel-control.right 
                {
                  right: -12px !important;
                  background-image: none;
                  background: none repeat scroll 0 0 #222222;
                  border: 4px solid #FFFFFF;
                  border-radius: 23px 23px 23px 23px;
                  height: 40px;
                  width : 40px;
                  margin-top: 30px
                }
                /* Changes the position of the indicators */
                .media-carousel .carousel-indicators 
                {
                  right: 50%;
                  top: auto;
                  bottom: 0px;
                  margin-right: -19px;
                }
                /* Changes the colour of the indicators */
                .media-carousel .carousel-indicators li 
                {
                  background: #c0c0c0;
                }
                .media-carousel .carousel-indicators .active 
                {
                  background: #333333;
                }
                .media-carousel img
                {
                  width: 250px;
                  height: 100px
                }
                
                /* Fim Carroussel */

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
                      <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">

                <!-- Nav Item - User Information -->
                <li class="nav-item dropdown no-arrow mt-2">

                    
                    <a  href="<?php echo base_url('home') ?>" class="btn btn-success  btn-info">
                        <i class="fas fa-laptop-house"></i>&nbsp;&nbsp; <span ><font style="color: #136497; font-weight: bold" > Menu Inicial</font></span>
                    </a>
                    <br>

                    <a class="nav-link dropdown-toggle btn btn-success  btn-info mt-1" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                                <i class="fas fa-users-cog"></i>&nbsp;&nbsp; <span ><font style="color: #136497; font-weight: bold" > Perfil&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </font></span>
                                
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">


                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#m-filial">
                            <i class="far fa-building"></i>
                            Filial
                        </a>
                        
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#m-usuario">
                            <i class="far fa-user"></i>
                            Usuário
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
    
    <div class="titulo"><strong><h3>Food-PDV</h3></strong></div>