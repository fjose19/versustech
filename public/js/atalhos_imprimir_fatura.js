$(document).ready(function () {


    $(document).on('keyup', function(e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 113) //F2
          $('#btn_nova_venda').trigger('click');
    });
    
    $(document).on('keyup', function(e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 115) //F4
          $('#btn-imprimir-venda').trigger('click');
    });
    $(document).on('keyup', function(e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 116) //F5

          e.preventDefault(); 
          $('#btn-imprimir-cupom').trigger('click');
    });



});