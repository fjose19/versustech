$(document).ready(function(){

    array_cta_pagar = [];
   
      /*Inclui Produtos Pesquisados por descricao na venda*/
    /*Inclui Produtos Pesquisados por descricao na venda*/
    $('#d-tblCtaPagar').on('click', '.btn-baixar-cta-pagar', function () {

        var controle_id = this.value;
        // Captura a linha (<tr>) atual antes de entrar no escopo do AJAX
        var $linhaTabela = $(this).closest('tr');
        
        $.ajax({
            url: BASE_URL + 'Pagar/ajax_autoquitar_doc',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle_id,
            },
            success: function (data) {
                console.log(data);  

                // Verifica se a baixa foi feita com sucesso (temErro === false)
                if (data.temErro === false) {
                    // Remove a linha da tela com um efeito suave de fade
                    $linhaTabela.fadeOut(400, function() {
                        $(this).remove();
                    });

                    // Opcional: Um alerta de sucesso usando o SweetAlert que você já usa no código
                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Sucesso!',
                        text: 'Conta baixada com sucesso.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    // Caso o backend retorne temErro: true por algum motivo interno
                    Swal.fire({
                        icon: 'warning',
                        width: 300,
                        title: 'Atenção',
                        text: data.msg || 'Não foi possível baixar esta conta.'
                    });
                }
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
    });
    
    /*
    $('#d-tblCtaPagar').on('click', '.btn-baixar-cta-pagar', function () {

        $('#dt_quit').val('');
        $('#valor').val('');
        
        var controle_id = this.value;
        
       
          $.ajax({
                url: BASE_URL + 'Pagar/ajax_buscar_conta',
                dataType: "json",
                type: 'POST',
                data: {
                    controle: controle_id,

                },
                success: function (data) {
                    
                    console.log(data);  

                    $('#controle').val(data['controle']);
                    $('#numero_doc').val(data['numero_conta']);
                    $('#fonte_pagadora').val(data['fonte_pagadora']);
                    $('#fornecedor_razao').val(data['fornecedor_razao']);
                    $('#tipo_conta').val(data['tipo_conta']);
                    $('#dt_vcto').val(data['dt_vcto']);
                    $('#vlr_pagar').val(data['valor']);
                    $('#obs').val(data['observacao']);

                    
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
    */
    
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
                var div = '#div-cta-paga-'+data[0]['controle'];
                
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

