$(document).ready(function () {

   listarMensagens()


   $('#btn-gravarmsg').click(function(){
   
     
       var aliq = $('#aliquota').val();
       var msg  = $('#msg').val();
   
       $.ajax({
                url: BASE_URL + 'fiscal/addmsgnfe',
                dataType: "json",
                type: 'POST',
                data:{
                
                   'aliquota' : aliq,
                   'msg'      :msg
                
                },
                success: function (data) {
    
    
                    listarMensagens();
                    
                      $('#aliquota').val('');
                      $('#msg').val('');
    
                }
        });     
         
   
   });


    // apaga os itens da nota de entrada
    $('#dadosTabelaNFeMgs').on('click', '.btn-del-msg-nfe', function () {

      
        $.ajax({
                url: BASE_URL + 'fiscal/delmsg/'+this.value,
                dataType: "json",
                type: 'POST'
        });        

        
        listarMensagens();
       
        
    });
     
     
    function listarMensagens(){
        
        $('#tabelaNFeMsg').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'Fiscal/list_msg_nfe',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
    
                    {"data":"aliquota",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');
                           },
                    },
                    {"data":"msg",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'left');
                                $(td).css('width', '80%');
                           },
                    },
                    {"data":"acoes",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'center');
                                $(td).css('width', '10%');
                           },
                    },
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
        
    
        
    }

});