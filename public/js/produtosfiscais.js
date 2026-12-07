$(document).ready(function () {

    var ncm_dt_fim = '';
    var prod_aliq_icms = $('#prod_aliq_icms').val();
    var prod_aliq_ipi  = $('#prod_aliq_ipi').val();
    var prod_aliq_cofins = $('#prod_aliq_cofins').val();
    var prod_aliq_pis    = $('#prod_aliq_pis').val();
    var ncm              = $('#prod_ncm').val();
    
    
    if(prod_aliq_icms === '')
    $('#prod_aliq_icms').val('0')

    if(prod_aliq_ipi === '')
    $('#prod_aliq_ipi').val('0')
    
    if(prod_aliq_pis === '')
    $('#prod_aliq_pis').val('0')
    
    if(prod_aliq_cofins === '')
    $('#prod_aliq_cofins').val('0')
    
    if(ncm != '' && ncm.length < 9){
    
            $.ajax({
            url: BASE_URL + 'ProdutosFiscais/buscarncm?ncm=' + $('#prod_ncm').val(),
            dataType: "json",
            type: 'GET',
                        
            success: function (data) {
                        
                            
                    if(data['tem_erro'] == false){
                               
                               $('#r-ncm').val(data['ncm']);
                               $('#r-dtInicio').val(data['data_inicio']);
                               $('#r-dtFim').val(data['data_fim']);
                               $('#r-descricao').val(data['descricao']);
                               
                               ncm_dt_fim = data['data_fim'];
                               
                                if (data['data_fim'] != '31/12/9999') {
                                    
                                    $('#r-dtFim').css('color', 'yellow');
                                    $('#r-dtFim').addClass('piscar');
                                } else {
                                    $('#r-dtFim').removeClass('piscar');
                                }
                               
                               
                               
                    } else {
                        
                        console.log('Teste de Manutencao', data);
                               
                                 Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">NCM não Localizado</strong>',
                                });
                                return false; 
                               
                    }
                        
                },
            });
        
    }     
         

    $('#btn-enviar').click( function (){
         
         
           const ncm  = $('#prod_ncm').val();
           const cfop = $('#prod_cfop').val();
           const icms = $('#prod_cst_icms').val();
           
           
          if( ncm == '' || ncm.length != 8 ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">NCM Contém Erros ou está Vencido!</strong>',
                });
                return false;
          }
    
          if( cfop == '' || cfop.length != 4  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">CFOP Contém Erros</strong>',
                });
                return false;
          }
    
          if( icms == '' || icms.length !=3  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">ICMS Contém Erros</strong>',
                });
                return false;
          }
          
          if( cfop == '5102' && icms == 500  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">CFOP não combina com ICMS</strong>',
                });
            return false;
          }
          if( cfop == '5405' && icms ==102  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">CFOP não combina com ICMS</strong>',
                });
                
                return false;

          }
   
         
         
         $('#frmEnviaProdutosFiscais').submit();
         
        

         
     });         

    
    $('#prod_ncm').keyup(function (e) {

         var valor = $(this).val();
         var quantidadeDigitos = valor.length;
    
        if (quantidadeDigitos == 8) {
                  $.ajax({
               url: BASE_URL + 'ProdutosFiscais/buscarncm?ncm=' + this.value,
               dataType: "json",
               type: 'GET',
                    
               success: function (data) {
                   
                    
                        
                   if(data['tem_erro'] == false){
                       
                       $('#r-ncm').val(data['ncm']);
                       $('#r-dtInicio').val(data['data_inicio']);
                       $('#r-dtFim').val(data['data_fim']);
                       $('#r-descricao').val(data['descricao']);
                       
                       ncm_dt_fim = data['data_fim'];
                       
                        if (data['data_fim'] != '31/12/9999') {
                            
                            $('#r-dtFim').css('color', 'yellow');
                            $('#r-dtFim').addClass('piscar');
                        } else {
                            $('#r-dtFim').removeClass('piscar');
                        }
                       
                       
                       
                   } else {
                       
                         Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">NCM não Localizado</strong>',
                        });
                        return false; 
                       
                   }
                            
                        
                    
               },
            });
        }
        
        
        
        
        
      
    });
    
     
   
         
});

 