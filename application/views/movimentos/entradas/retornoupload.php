
<div class="container" style="margin-top:15%">
<div class="row">
    <div class="col-sm-12 col-md-3">
       <section>

          <img src="<?php echo BASE_URL('img/logos/lider.jpg')?>" alt="logo_cliente" style="width: 100%; heigth:100%">

       </section>
    </div>
    <div class="col-9">

        <span class='text-center'><h2>Confirmação de Pedido Ancorado</h2></span>
    
        <div class="row mt-2">
            <div class="col-12">

                <section>
                   <span>Chave:<?php echo str_repeat('&nbsp',7);?></span><span><strong><?= $dados['chave']?></strong><br> 
                   <span>Emitente:<?php echo str_repeat('&nbsp',3);?></span><span><strong><?= $dados['emitente']?></strong><br> 
                   <span>CNPJ:<?php echo str_repeat('&nbsp',9);?></span><span><strong><?= $dados['emitenteCNPJ']?></strong><br> 
                </section>
            </div>
        </div>

        <div class="text-center">

            <img src="<?php echo BASE_URL('public\img\logos\atencao.fw.png')?>" style="margin-top:5%"/><br>
            <span style="font-size:14px"><strong>Seu Pedido foi Encaminhado a nossa central de relacionamento com Fonrcederes!</strong></span><br>
            <span style="font-size:16px; color:blue"><strong>Aguardando Leitura!</strong></span>
            <br>
            <a href="<?php echo BASE_URL('uploadxml');?>" type="button" class="btn btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;Voltar</a>
        </div>

        

    </div>
</div>

</div>


