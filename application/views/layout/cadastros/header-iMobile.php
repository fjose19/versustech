<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <title>App Web </title>

         <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                
       
        
        <!-- FontAwesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/app.css'); ?> " media="all">
        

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




<div class="container">


    <div class="row justify-content-center">

        <div class="tab_menu p-2">
            <div style="background-color: #136497; width: 100%; margin-top:5%" class="hide">
                <span  style="color: #fff; font-size: large; text-align: center">Menu de Opções do Sistema</span>
            </div>
            
                <form 
                    class="p-3" 
                    name="form_add" 
                    action="<?php echo base_url('home'); ?>" 
                    method="POST"
                >
                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-9">
                            <select class="custom-select" name="idFilial" id="idFilial" style="width:98%;">
                                <?php foreach ($filiais as $filial) :  ?>
                                    <?php if (isset($_SESSION['idFilial'])) : ?>
                                        <option value="<?php echo $filial->filial_id; ?>" <?php echo ($filial->filial_id == $_SESSION['idFilial'] ? 'selected' : ''); ?>> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php else : ?>
                                        <option value="<?php echo $filial->filial_id; ?>"> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php endif;  ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-12 col-lg-3" style="text-align:left">
                            <div class="row justify-content-center btn-acessos">
                                <button type="submit" class="btn btn-sm btn-success col-6">Entrar</button>
                                <a class="btn btn-sm btn-danger col-6" type="button" href="<?php echo base_url('login/logout') ?>">Sair</a>
                            </div>
                        </div>
                    </div>
                </form>
            
            
                    <?php if (isset($_SESSION['idFilial'])) : ?>
                        <?php if ($_SESSION['idFilial'] > 0) : ?>
                        
                            
                        
                            <table style="width: 100%"> 
                                <tr>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/home/index_cadastros') ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/Cadastro.fw.png'); ?>"> 
                                            <br>
                                            Cadastros
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/movimentos'); ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/Movimento.fw.png'); ?>"> 
                                            <br>
                                            Movimentos
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/cpr'); ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/financeiros.fw.png'); ?>">
                                            <br>
                                            Financeiro
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/fiscal')?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/fiscais.fw.png'); ?>">
                                            <br>
                                            Fiscal
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/home/index_auxiliares') ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/auxiliar.fw.png'); ?>"> 
                                            <br>
                                            Auxiliares
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
            
        </div>


    </div>
</div>







    