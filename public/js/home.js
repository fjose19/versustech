$(document).ready(function() {

    $('#d-btnVER').hide();    
    $('#btnPDFPendencias').hide();
    $('#btnSolucaoPendencia').hide();
    $('#divINFO').hide();
    $('#modalPendencias').modal('show'); // Exibe o modal ao carregar a página
    



    $('#dt-tblPendencias').on('click', '.btnVPendencia', function () {

        
    
        if(this.value == 'ncmvencido'){
            
            $('#d-btnVER').show();
         
            $('#btnPDFPendencias').val('pdfNCM');
            $('#btnPDFPendencias').show();
           
            $('#btnSolucaoPendencia').val('infoNCM');
            $('#btnSolucaoPendencia').show();
              
            $('#tblNCMVencidos').DataTable({
                "destroy": true,
                "ajax": BASE_URL + "ProdutosFiscais/produtosncmvencidos",
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"prod_id"},
                    {"data":"prod_cod_barra"},
                    {"data":"prod_descr"},
                    {"data":"motivo"},
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            }); 
        }        
     
           

    });
    
    
    $('#btnPDFPendencias').click(function(){
        
        if(this.value == 'pdfNCM')
        window.open(BASE_URL + 'ProdutosFiscais/pdf_produtosncmvencidos', '_blank');
    });
    
    
    $('#btn-voltar-pendencias').click(function(){
        $('#divINFO').hide();
        $('#tblPendencias').show();
        $('#d-btnVER').hide();
            
    });
    $('#btnSolucaoPendencia').click(function(){
        
        if(this.value == 'infoNCM'){
            
            $('#tblPendencias').hide();
            $('#d-btnVER').hide();
           
           
            $('#dadosINFO').empty();
            
           
            
            
            var $titulo = $("<h2>Solucionando o Problema:</h2>");
            
            $("#dadosINFO").append($titulo);
           
            
                var $ul =  $("<ul></ul>");
                var $li =  $("<li>Acesse o Menu Cadastros </li>");
                var $li2 = $("<li>Clique no botão Produtos </li>");
                var $li3 = $("<li>Clique no botão Pesquisar </li>");
                var $li4 = $("<li>Localize o Produto </li>");
                var $li5 = $("<li>Clique no botão Outros </li>");
                var $li6 = $("<li>Clique no botão Fiscal </li>");
                var $li6 = $("<li>Corrija o NCM </li>");
                
            
    
                $ul.append($li);
                $ul.append($li2);
                $ul.append($li3);
                $ul.append($li4);
                $ul.append($li5);
                $ul.append($li6);
                
                $("#dadosINFO").append($ul);
                
           
        }
        
        $('#divINFO').show();
        
    });
    
    
    
    
    
   
 
});