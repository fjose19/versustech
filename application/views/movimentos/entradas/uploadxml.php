<div class="container" style="margin-top:15%">
<div class="row">
   
    <div class="col-12">

         <div class="row">
            <div class="col-12" style="text-align:rigth">

               <img src="<?php echo BASE_URL('img/logos/lider.png')?>" id="logo_cliente" alt="logo_cliente" style="width:60%; height:70%; float:right; background-color:transparent">

            </div>
          
         </div>
         
         <br>

        <span class='text-center'><h2>Ancorar Pedido</h2></span>
        <hr>

        <div class="row">
            <div class="col-12">
            <form class="mt-2 p-3" action="<?php echo BASE_URL('uploadxml/enviar')?>" method="post" enctype="multipart/form-data">
            
            Selecione o arquivo para enviar:<br> 
            <input type="file" name="userfile" id="userfile"><br>
            <input type="submit" value="Enviar Arquivo" name="submit"  style="width:113px">
            </form>
            </div>
        </div>
   
    </div>
</div>

</div>


