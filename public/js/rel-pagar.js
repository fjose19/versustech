$(document).ready(function(){

    array_cta_pagar = [];
   
      /*Inclui Produtos Pesquisados por descricao na venda*/
    $('.dados-cta-pagar').on('click', '.btn-baixar-cta-pagar', function () {
        
        $('#dt_quit').val('');
        $('#valor').val('');
        
        
        var numero_boleto  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(11)') // Encontra o elemento do seletor
                    .html();
            
        var controle_id  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(2)') // Encontra o elemento do seletor
                    .html();
            
        var fornecedor_razao  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(8)') // Encontra o elemento do seletor
                    .html();
            
        var div  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();
            
            
        var fonte_pagadora = $('.nome_fonte_pagadora').val();   
        
       
          $.ajax({
                url: BASE_URL + 'Pagar/ajax_buscar_conta',
                dataType: "json",
                type: 'POST',
                data: {
                    controle: controle_id,

                },
                success: function (data) {
                    
                    $('#controle').val(data[0]['controle']);
                    $('#numero_doc').val(data[0]['numero_conta']);
                    $('#fonte_pagadora').val(fonte_pagadora);
                    $('#fornecedor_razao').val(fornecedor_razao);
                    $('#tipo_conta').val(data[0]['tipo_conta']);
                    $('#dt_vcto').val(data[0]['dt_vcto']);
                    $('#vlr_pagar').val(data[0]['valor']);
                    $('#obs').val(data[0]['observacao']);

                    
                },
                error: function(data){
                    
                        Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: 'Erro ao buscar Dados no Servidor, Entre em contato com o Administrador do sistema!',
                            });

                        return false;
                    
                }
            });
           
            
        $('#modal-baixar').modal('show');    

    });
    
    
    $('#btn-fechar-modal-baixar').click(function(){
        $('#modal-baixar').modal('hide');    
    });
    
    $('#form-quitar-doc').submit(function(e){
        
        e.preventDefault();
    
        $.ajax({
            url: BASE_URL + 'Pagar/ajax_quitar_doc',
            dataType: "json",
            type: 'POST',
            data:$('#form-quitar-doc').serialize(),
            success: function (data) {
                

                console.log(data);
                var div = '#div-cta-paga-'+data;
                
               $(div).remove(); 
                
               $('#modal-baixar').modal('hide');
                
            },
            error:function(data){
                console.log(data);
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Ops!',
                        html: data,
                    });
    
            }
        });      
        
        
    });
    
    
});