<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>
            
            <?php if(isset($_SESSION['franquia'])) : ?>
                <?php echo $_SESSION['franquia'] ;?> &nbsp;&nbsp;Online
            <?php else :?>
                VersusCloud ERP
            <?php endif;?>        
            
        </title>

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/css.css'); ?> " media="all">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/login.css'); ?> " media="all">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
              rel="stylesheet" 
              integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
              crossorigin="anonymous"
        >
        

        <!-- Custom fonts for this template-->
        <link href="<?php echo base_url('public/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"'); ?>" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
        
        <!-- DataTable -->
        <link href="https://cdn.datatables.net/v/dt/dt-2.0.5/datatables.min.css" rel="stylesheet">
  
        <!-- Custom styles for this template-->
        <link href=" <?php echo base_url('public/css/app.css'); ?>" rel="stylesheet">

        <?php if (isset($styles)) : ?>
            <?php foreach ($styles as $style) : ?>
                <link href=" <?php echo base_url('public/' . $style); ?>" rel="stylesheet">
            <?php endforeach; ?>
        <?php endif; ?>

    </head>
    <body>