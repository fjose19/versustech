$(document).ready(function(){
    
    $('#form-add-prod').submit(function(e){
        e.preventDefault();
        
        $.ajax({
            url: BASE_URL + 'produtos/add',
            dataType: "json",
            type: 'POST',
            data:$('#form-add-prod').serialize(),
            success: function (data) {
                
                if(data[0]['prod_id'] > 0){
                    $('#prod_id').val(data[0]['prod_id']);
                    $('#prod_cod_barra').val(data[0]['prod_cod_barra']);
                             
                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Sucesso!',
                        html: 'Produto cadastrado com sucesso!',
                    });    
                    
                    $('#prod-btn-salvar').prop('disabled',true);
   
                }
            },
             error: function(data){

                            Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: 'Erro na validação dos dados. Corrija-os e tente novamente!',
                                });

                            return false;

                    }

                
         });
            
        
    });

    // adicionando o estoque do produto adicionado
    $('#prod-btn-estoque').click(function(){
        $('#est').modal('show');
        
    });
    
    $('#prod-btn-preco').click(function(){
       $('#ModaPreco').modal('show') 
    });
    
    // grava_estoque
    $('#form-add-est').submit(function(e){
        e.preventDefault();
        
        var vprod_id = $('#prod_id').val();
        var vprod_cod_barra = $('#prod_cod_barra').val();
        var vqtde = $('#qtde').val();

        $.ajax({
            url: BASE_URL + 'produtos/estadd/'+vprod_id,
            dataType: "json",
            type: 'POST',
            data: {
                prod_id:vprod_id,
                prod_cod_barra:vprod_cod_barra,
                qtde:vqtde
            },
            success: function (data) {
                if(data[0]['prod_id'] > 0){
                             
                 $('#btn-gravar-est').prop('disabled',true);            
                 
                }
            },
            error: function(data){

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Não foi possivel gravar estoque!',
                });

                return false;

            }
               
        });
        
        $("#est").modal('hide');

    });    
    
    // grava_precos
    $('#form-add-preco').submit(function(e){
        e.preventDefault();
    
        
        var vprod_id = $('#prod_id').val();
        var vprod_cod_barra = $('#prod_cod_barra').val();

        var vqtde_atacado = $('#qtde_atacado').val();
        var vpreco_c  = $('#preco_c').val();
        var vpreco_vv = $('#preco_vv').val();
        var vpreco_vp = $('#preco_vp').val();
        var vpreco_va = $('#preco_va').val();
        var vlucro_margem = $('#lucro_margem').val();
        var vlucro_unit   = $('#lucro_unit').val();
        
        $.ajax({
            url: BASE_URL + 'produtos/precoadd/'+vprod_id,
            dataType: "json",
            type: 'POST',
            data: {
                prod_id:vprod_id,
                prod_cod_barra:vprod_cod_barra,
                qtde_atacado: vqtde_atacado,
                preco_c:vpreco_c,
                preco_vv:vpreco_vv,
                preco_vp:vpreco_vp,
                preco_va:vpreco_va,
                lucro_margem:vlucro_margem,
                lucro_unit:vlucro_unit
                
            },
            success: function (data) {
                if(data[0]['prod_id'] > 0){
                             
                 $('#ModaPreco').modal('hide');             
                 $('#btn-gravar-preco').prop('disabled',true);            
                 
                }
            },
            error: function(data){

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Não foi possivel gravar preço!',
                });

                return false;

            }
               
        });

    });    
    
});

