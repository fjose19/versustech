$(document).ready(function(){

    data_produtos_db = [];
    arr_prod_encontrados =[];
    prod_temp =[];
    chaveprod = 0;
    chave =0;

    $('#cabecalho-nota').show();
    $('#produtos-nota').hide();
    $('#legenda').show();
    $('#div-precos').hide();
    $('#exibeTabelaAddProd').hide();

        function eanBalenca(ean){

        const codigo = ean.trim();


        const prefixo = codigo.substring(0, 1);           // 2
        const codProduto = codigo.substring(1, 5);        // CCCC
        const separador = codigo.substring(5, 6);         // 0
        const total = codigo.substring(6, 12);            // TTTTTT
        const digito = codigo.substring(12, 13);          // D
      //  const verificador = codigo.substring(13, 14);     // V

        const totalFormatado = parseInt(total) / 100;     // Ex: 001250 -> 12.50

        let html = `
          <p><strong>Prefixo:</strong> ${prefixo}</p>
          <p><strong>Código do Produto:</strong> ${codProduto}</p>
          <p><strong>Total:</strong> R$ ${totalFormatado.toFixed(2)}</p>
          <p><strong>Dígito:</strong> ${digito}</p>
        `;

       console.log(html);

       if (prefixo === '2')
       $('#prod_cod_barra').val(codProduto); 

       


    }


    function gerarQRCode(texto = NULL, tamanho = null){

        texto = texto || '';
        tamanho = tamanho || '200x200';
    
        var textoCodificado = encodeURIComponent(texto);
        var Api = 'https://chart.googleapis.com/chart?cht=qr&chs=' + tamanho + '&chl=' + textoCodificado + '&choe=UTF-8';
    
        return Api;

    }

    function zera_imputs(){

        $('#preco_vv').val('0');
        $('#preco_vp').val('0');
        $('#preco_va').val('0');
        $('#preco_compras').val('0');
        $('#preco_c').val('0');
        $('#qtde_atacado').val('0');
        $('#lucro_margem').val('0');
        $('#lucro_unit').val('0');
        $('#est').val('0');
        $('#prod_descr').val('');
    
    }
    
    zera_imputs();


    $('#prod_cod_barra').blur(function() {

        console.log('Desmembrar codigo de barras da balanca');
        eanBalenca(this.value);

    });

    $( "#fornecedor_id" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    
    $( "#tipo_entrada" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    
    $( "#dt_emissao" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    
    $( "#id" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    
    $( "#valor" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    
    $( "#chave" ).keypress(function(event) {

            var keycode = (event.keyCode ? event.keyCode : event.which);
            if(keycode == '13'){

                event.preventDefault();
            }; 

    });    

    $('#btn-cadastrar-produtos').click(function(){
        
        
              $("#form-add-prod").trigger("reset");
                    
                              $.ajax({
                                        url: BASE_URL + 'grupoProdutos/carregarselect',
                                        dataType: "json",
                                        type: 'POST',
                                      
                                        success: function (data) {
                                            
                                            console.log(data);
                    
                                              var select = $('#prod_grupo_id_add');
                                              select.empty();
                                              
                                              // Adicione novas opções
                                                select.append($('<option>', {
                                                  value: "0",
                                                  text:  ""
                                                }));
                                            
                                            
                                            
                                             for(var i=0; i < data.length; i++){
                                                  
                                                select.append($('<option>', {
                                                  value: data[i]['grupo_prod_id'],
                                                  text:  data[i]['grupo_prod_nome']
                                                }));
                                                                          
                      
                                              }
                        
                                              select.trigger('change');
                                              
                                              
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

                    
                    
         
        
        $('#modal-cad-produtos').modal('show');
        
        $('#prod_cod_barra').focus();
        
        
        $('#prod_und_varejo').val('PC');
        $('#prod_sessao').val('Diversos');
        
        
        $('#prod_aliq_icms').val('0');
        $('#prod_cst_pis').val('0');
        $('#prod_aliq_pis').val('0');
        $('#prod_cst_cofins').val('0');
        $('#prod_aliq_cofins').val('0');
        $('#prod_cst_ipi').val('0');
        $('#prod_aliq_ipi').val('0');
        
        
    })  
    
    $('#fechar-modal-cad-produtos').click(function(){

        $('#modal-cad-produtos').modal('hide');
    });
    
    $("#prod_cod_barra").keypress(function(e){
        
            var keycode = (e.keyCode ? e.keyCode : e.which);
            if(keycode == '13'){

                $('#prod_descr_cad').focus();
            }; 
       
        
    });
    
    $("#prod_descr_cad").keypress(function(e){
        
            var keycode = (e.keyCode ? e.keyCode : e.which);
            if(keycode == '13'){

                $('#prod_und_varejo').focus();
            }; 
        
    });
    
    $("#prod_und_varejo").keypress(function(e){
        
            var keycode = (e.keyCode ? e.keyCode : e.which);
            if(keycode == '13'){

                $('#prod_sessao').focus();
            }; 
        
    });
    
    $('#prod_d').click(function(){
        $('#buscar-prod-descr').modal('show'); 
    });
    
     $('#open-modal-cad-grupos-produtos').click(function(){
        $('#modal-cad-grupos-produtos').modal('show'); 
    });
   
    
    
    
    $('#dados_tabela_entrada_estoque').on('click', '.btn-del-entrada', function () {

             $('#btn-remover-entrada').val(this.value);
             $('#modalApagarEntrada').modal('show');

           

    });
    

    $('#btn-remover-entrada').click(function(){
        

        $.ajax({
            url: BASE_URL + 'entradas/del_entrada',
            dataType: "json",
            type: 'POST',
            data: {
                controle:this.value,

            },
            success: function (data) { 

                console.log(data);

                if(data['tem_erro'] == false)
                $(location).attr('href', BASE_URL+'entradas');


            }

        });
    });



     $('#dados_tabela_entrada_estoque').on('click', '.btn-pesq-produtos-entradas', function () {
      
        listar_produtos(this.value);
        $('#modal-pesq-prod-nfe').modal('show');
     
    });

    // gravar nota fiscal manual de entrada
    $('#btn-gravar-entrada').click(function(){
       
        var fornecedor = $('#fornecedor_id option:selected').text();
      
        
        if($('#valor').val() == ''){
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Informe o Valor Total da Nota!</strong>',
            });
            
            return false;
           
        }
        
        if($('#id').val() == ''){
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Informe o Numero da Nota!</strong>',
            });
            
            return false;
           
        }
        
        if($('#dt_emissao').val() == ''){
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Informe a Data de Emissão da Nota!</strong>',
            });
            
            return false;
           
        }
        
        if($('#tipo_entrada').val() == 'NFe'){
            
            if($('#chave').val() == ''){
            
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Informe a Chave de Acesso da Nota Fiscal!</strong>',
                });

                return false;
            }
        }
        

            $.ajax({
                url: BASE_URL + 'entradas/entradaadd',
                crossDomain: true,
                dataType: "json",
                type: 'POST',
                data:$('#form-add-entrada').serialize(),
                success: function (data) {
                   
                    console.log(data);

                    if(data[0]['status'] == 'CADASTRADO'){
                        $('#controle_entrada_nfe').val(data['0']['auto_incremento']);

                        $("#div-dados-nfe").html("<p align='center'>Adicionando Produtos na NFe nº <strong>"+$('#id').val()+"</strong> do Fornecedor: <strong> "+fornecedor+" </strong></p>");
                        $('#btn-listar-produtos').val(data['0']['auto_incremento']);

                        $('#cabecalho-nota').hide();
                        $('#produtos-nota').show();
                        $('#legenda').show();
                        $('#div-precos').hide();
                    }
                   
                    if(data[0]['status'] == 'EXISTE'){

                        $('#controle_entrada_nfe').val(data['0']['auto_incremento']);

                        $("#div-dados-nfe").html("<p align='center'>Adicionando Produtos na NFe nº <strong>"+$('#id').val()+"</strong> do Fornecedor: <strong> "+fornecedor+" </strong></p>");
                        $('#btn-listar-produtos').val(data['0']['auto_incremento']);

                        $('#cabecalho-nota').hide();
                        $('#produtos-nota').show();
                        $('#legenda').show();
                        $('#div-precos').hide();

                     
                        Swal.fire({
                            icon: 'warning',
                            width: 400,
                            title: 'Ops!',
                            html: 'Esta Nota Fiscal/Compra ja foi Registrado no sistema, \
                                   porém você pode fazer Manutencao nos produtos da NFe \
                                   clique no botão LISTAR PRODUTOS para verificar os produtos ja incluidos',
                        });


                    }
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
    
 

    $("#btn-buscar-prod").click(function(){

            var pesq = $('#buscar_produtos').val();
            var texto = pesq.replace(/[^a-zA-Zs]/g, "");

            if(texto){
                $('#tabelaProdutos tbody').empty();

                $('#tabelaProdutos').DataTable({
                    "destroy": true,
                    "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                    "ajax": BASE_URL + 'ajax/produtos/?tipo_pesq=3&' + 'pesq=' + texto,
                    "columns": [ 
                        { "data":"prod_id", 
                            
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css("width", "5%");
                            }
                        },
                        { "data":"prod_cod_barra", 
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css("width", "10%");
                            }
                        },
                        { "data":"prod_descr", 
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css("width", "50%");
                            }
                        },
                        {
                            "data":"qtde",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css("width", "5%");
                            }
                        },
                        {
                            "data": "preco_vv",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css("width", "10%");
                            }
                        },
                        {
                            "data": "preco_vp",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css("width", "10%");
                            }
                        },
                        {
                            "data": "acoes",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'center');
                                $(td).css("width", "10%");
                            },

                        },
                    ],
                    "deferRender":true,
                    "responsive":true,
                    "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",

                });
            } else {
                var n = $("#buscar_produtos").val().length;

                if (n < 8) // pesquisar por código
                var tipo_pesq = 1

                if (n > 8) // pesquisar por código
                var tipo_pesq = 2
            }

            if(tipo_pesq != 3){
            
                event.preventDefault();
            
                $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: pesq,
                    tipo_pesq: tipo_pesq,

                },
                success: function (data) {
              
                    console.log(data);

                    if( data[0]['prod_descr'] == 'Produto não Encontrado'){
                        
                            Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                            });

                        return false;
                        
                    } else {
                        
                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        prod_temp = [];
                        prod_temp = data;
                        
                        $("#prod_descr").val(data[0]['prod_cod_barra'] +' - ' +data[0]['prod_descr']);
                        $("#prod_id_add").val(data[0]['prod_id']);
                        $("#prod_grupo_id").val(data[0]['prod_grupo_id']);
                        $("#prod_marca_id").val(data[0]['prod_marca_id']);
                        $("#prod_ean_add").val(data[0]['prod_cod_barra']);

                        $('#preco_vv').val(data[0]['preco_vv']);
                        $('#preco_vp').val(data[0]['preco_vp']);
                        $('#preco_va').val(data[0]['preco_va']);
                        $('#preco_c').val(data[0]['preco_c']);
                        $('#qtde_atacado').val(data[0]['qtde_atacado']);
                        $('#lucro_unit').val(data[0]['lucro_unit']);
                        
                        $("#buscar_produtos").val("");

                        $('#legenda').hide();
                        $('#div-precos').show();
                        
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
            
            };
	
    });
    
    $('#btn-incluir-produtos').click(function(){

        $('#div-precos input').each(function(){
            if ( $(this).value == ''){


                
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Ops!',
                    html: 'Todos os Dados devem ser preenchidos!',
                });

                return false;

            }; 

          
         });

         if( $('#est').val() == '0'){
               
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Ops!',
                html: 'O Campo ESTOQUE deve conter um valor acima de zero. Atualize os Preços e clique novamento no botão INCLUR PRODUTOS!',
            });

            return false;

        }

        

        $.ajax({
            url: BASE_URL + 'entradas/entrada_add_prod',
            crossDomain: true,
            dataType: "json",
            type: 'POST',
            data:$('#form-add-prod-entrada').serialize(),
            success: function (data) {
               
                console.log('aqui');
                console.log(data);

                 if(data['tem_erro'] == true){
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Ops!',
                        html: data['msg'],
                    });
                 }
                 if(data['tem_erro'] == false){

                   

                    $('#div-precos input').each(function(){
                        $(this).val(''); 
                     });
                     
                     $('#prod_descr').val(''); 
             
                     zera_imputs(); 

                     $('#div-precos').hide();
                     $('#legenda').show();
                     
                     $('#etq').val(data['prod_id']);
                     
                     Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Ops!',
                        html: data['msg'],
                    });

                 }
            },
            error:function(data){
                console.log(data);
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Ops!',
                        html: data['msg'],
                    });

            }
        });      


   
        
      


    });
    
    $('#btn-incluir-produtos-pesq').click(function(){
        
        if(prod_temp.length > 0){
            chave++
            data_produtos_db.push({
                fornecedor_id:$('#for_id').val(),
                id_entrada:$('#id_ent').val(),
                dt_emissao:$('#dt_emi').val(),
                chave:chave,
                prod_id:prod_temp[0]['prod_id'],
                prod_ean:prod_temp[0]['prod_cod_barra'],
                prod_descr:prod_temp[0]['prod_descr'],
                preco_vv:$('#preco_vv').val(),
                preco_vp:$('#preco_vp').val(),
                preco_va:$('#preco_va').val(),
                preco_compras:$('#preco_compras').val(),
                preco_c:$('#preco_c').val(),
                qtde_atacado:$('#qtde_atacado').val(),
                lucro_margem:$('#lucro_margem').val(),
                lucro_unit:$('#lucro_unit').val(),
                qtde:$('#est').val(),
                prod_grupo_id:prod_temp[0]['prod_grupo_id'],
                prod_marca_id:prod_temp[0]['prod_marca_id']
            });
            
            $('#etq').val(prod_temp[0]['prod_id']);

        };
        
        $('#div-precos input').each(function(){
           $(this).val('0'); 
        });
        
        $('#prod_descr').val(''); 
        
        listar_produtos();
    });


    // buscar entradas do fornecedor
    
    $('#btn-buscar-nfe').click(function(){
        const fornecedor_id = $('#fornecedor_id').val();
      
        $.ajax({
            url: BASE_URL + "entradas/entradapesq/?fornecedor_id="+fornecedor_id+'&dtInicial='+$('#dt_inicial_nfe').val()+'&dtFinal='+$('#dt_final_nfe').val(),
            dataType: "json",
            type: 'GET',
                success: function (dados) {
                  
                    $('#lbl-qtdeCompras').val(dados['qtdeCompras']);
                    $('#lbl-totalCompras').val(dados['totalCompras']);
                    $('#lbl-ultCompra').val(dados['ultCompra'])
                },
                error: function (dados){
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: 'Erro ao Buscar Dados',
                    });
                }
        });

        $('#tabela_entradas_estoque').DataTable({
            "destroy": true,
            "ajax": BASE_URL + "entradas/entradapesq/?fornecedor_id="+fornecedor_id+'&dtInicial='+$('#dt_inicial_nfe').val()+'&dtFinal='+$('#dt_final_nfe').val(),
            "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
            "columns":[
                {"data":"num_nfe",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '10%');
                    },
                },
                {"data":"tipo_entrada",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '15%');
                    },
                },
                {"data":"dt_emissao",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '5%');
                    },
                },
                {"data":"dt_lcto",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '5%');
                    },
                },
                {"data":"razao",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '35%');
                    },
            
                },
                {"data":"valor",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '10%');
                        $(td).css('text-align', 'right');
                    },
                },
                {"data":"acoes",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('width', '15%');
                        $(td).css('text-align', 'center');
                    },
                } 
            ],
            "deferRender":true,
            "responsive":true,
            "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            

        });

      
       
    })



  

    // apaga os itens da nota de entrada
    $('#produtos_tabela').on('click', '.btn-remove', function () {

      
        $.ajax({
                url: BASE_URL + 'entradas/del_prod_entrada/'+this.value,
                dataType: "json",
                type: 'POST'
        });        

        $(this).parent().parent().remove();
       
        
    });
 
    // apaga os itens da nota de entrada
    $('#dados_produtos_nfe').on('click', '.btn-remove-prod-pesq-nfe', function () {

        var controle = $(this).parent().parent().find(':nth-child(1)').html();
        var qtde = $(this).parent().parent().find(':nth-child(4)').html();
      
        $.ajax({
                url: BASE_URL + 'entradas/del_prod_entrada/'+controle+'/'+qtde,
                dataType: "json",
                type: 'POST'
        });        

        var linha = $(this).closest('tr');
        var celula = linha.find('.controle').text();

        removerPorId(data_produtos_db, celula);

        $(this).parent().parent().remove();
       
        
    });
    
    $('#btn-listar-produtos').click(function(){
        listar_produtos(this.value);

        $('#modal-prod-adicionados').modal('show');
    });
    
    $('#itensBalanca').click(function(){
        $("#buscar_produtos").focus()
    });
    
    $('#itensFornecedor').click(function(){
        $("#buscar_produtos").focus()
    });


    $("#buscar_produtos").keypress(function(e){
        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
            
            event.preventDefault();

            zera_imputs();
    
            var pesq = this.value;
            var texto = pesq.replace(/[^a-zA-Zs]/g, "");

            if ($("#itensBalanca").is(':checked')){ //-> cheka se o radio button Codigo está selecionado
                var itens_balanca = 1
            } else {
                var itens_balanca = 0
            }
            
            if ($("#itensFornecedor").is(':checked')){ //-> cheka se o radio button Codigo está selecionado
                var itens_fornecedor = 1
            } else {
                var itens_fornecedor = 0
            }
            
            if(texto){

                

                $('#tabelaProdutos tbody').empty();

                $('#tabelaProdutos').DataTable({
                    "destroy": true,
                    "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                    "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=3&' + 'pesq=' + texto + '&itens_balanca='+itens_balanca + '&itens_fornecedor='+itens_fornecedor,
                    "autoWidth": false,
                    "aoColumnDefs": [
                        { "targets": 0, "width": "5%" },
                        { "targets": 1, "width": "10%" },
                        { "targets": 2, "width": "50%" },
                        {
                            "targets": 3, "width": "5%",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                            }
                        },
                        {
                            "targets": 4, "width": "10%",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                            }
                        },
                        {
                            "targets": 5, "width": "10%",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                            }
                        },
                        {
                            "targets": 6, "width": "10%",
                            createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'center');
                            },
                           
                        },


                    ]

                });

                $('#div-precos').hide();
                $('#exibeTabelaAddProd').show();

            } else {
                var n = $("#buscar_produtos").val().length;

                if (n < 6) // pesquisar por código
                var tipo_pesq = 1

                if (n > 5) // pesquisar por código
                var tipo_pesq = 2

                $('#exibeTabelaAddProd').hide();

   
                $.ajax({
                    url: BASE_URL + 'ajax/produtos',
                    dataType: "json",
                    type: 'POST',
                    data: {
                        pesq:pesq,
                        tipo_pesq: tipo_pesq,
                        itens_balanca:itens_balanca,
                        itens_fornecedor:itens_fornecedor
    
                    },
                    success: function (dados) {
                        
                        console.log(dados);
    
    
                        if( dados['data'][0]['prod_descr'] == 'Produto não Encontrado'){
                            
                                Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                                });
    
                            return false;
                            
                        } else {
                            
                            // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                            prod_temp = [];
                            prod_temp = dados['data'];
                            
                            $("#prod_descr").val(dados['data'][0]['prod_cod_barra'] +' - ' +dados['data'][0]['prod_descr']);
                            $("#prod_id_add").val(dados['data'][0]['prod_id']);
                            $("#prod_grupo_id").val(dados['data'][0]['prod_grupo_id']);
                            $("#prod_marca_id").val(dados['data'][0]['prod_marca_id']);
                            $("#prod_ean_add").val(dados['data'][0]['prod_cod_barra']);
    
                            $('#preco_vv').val(dados['data'][0]['preco_vv']);
                            $('#preco_vp').val(dados['data'][0]['preco_vp']);
                            $('#preco_va').val(dados['data'][0]['preco_va']);
                            $('#preco_c').val(dados['data'][0]['preco_c']);
                            $('#qtde_atacado').val(dados['data'][0]['qtde_atacado']);
                            $('#lucro_unit').val(dados['data'][0]['lucro_unit']);
    
    
                            $('#etq').val(dados['data'][0]['prod_id']);
                            
                            $("#buscar_produtos").val("");
    
                            $('#legenda').hide();
                            $('#div-precos').show();                        
                        }
                        
                    },
                    error: function(dados){
                        
                            Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: 'Erro ao buscar Dados no Servidor, Entre em contato com o Administrador do sistema!',
                                });
    
                            return false;
                        
                    }
                });

            }
            
        }
        
     });    
    
    $('#preco_vv').change(function(){
        
        var vatacado = $('#preco_vv').val();
        var qtdeAtacado = $('#qtde_atacado').val();
        
        $('#preco_va').val(vatacado);
       
        if(qtdeAtacado == '0')
        $('#qtde_atacado').val(0);
         
    });
    
    $('#preco_c').keyup(function(){
        var p_custo =  $('#preco_c').val().replace(/,/g,"");
        var p_vvista = $('#preco_vv').val().replace(/,/g,"");
         
        
        if( p_custo > 0){
        
            var lucro_unit = parseFloat(p_vvista) - parseFloat(p_custo);
            
            $('#lucro_unit').val(lucro_unit);
            
        };
    });
    
    
    $('#dados_tabela_entrada_estoque').on('click', '.btn-pesq-add-prod-nfe', function () {
        

        $.ajax({
            url: BASE_URL + "entradas/get_entrada_id/?controle="+this.value,
            dataType: "json",
            type: 'GET',
                success: function (dados) {

                   
                  
                    $('#controle_entrada_nfe').val(dados[0]['controle']);
                    $("#div-dados-nfe").html("<p align='center'>Adicionando Produtos na NFe nº <strong>"+dados[0]['id']+"</strong> do Fornecedor: <strong> "+dados[0]['fornecedor_nome_fantasia']+" </strong></p>");
                                
                    $('#modal-add-prod-nfe').modal('show');

                },
                error: function (dados){
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: 'Erro ao Buscar Dados',
                    });
                }
        });

    });


    // imprimir etiquetas
    $('#produtos_tabela').on('click', '.btn-etiqueta', function () {

        $.ajax({
            url:BASE_URL + 'produtos/etiquetas?produto='+this.value,
            method: "GET", // Use o método HTTP adequado (GET, POST, etc.)
            dataType: "json", // Especifique o tipo de dados que você espera em resposta
            success: function (data) {
                console.log(data)
              
                $('#tituloEAN').val(data['prod_cod_barra']);
                $('#tituloPRODUTO').val(data['prod_descr']);
                $('#etqQtdeAtacado').val(data['qtde_atacado']);
                $('#etqQtdeEmbalagem').val(data['qtde_atacado']);
                $('#etqVlrAtacado').val(data['preco_va']);
                $('#etqVlrVarejo').val(data['preco_vv']);
                $('#etqVlrEmbalagem').val(parseFloat(data['preco_vv']) *  parseFloat(data['qtde_atacado']));
                $('#btn-imprimir-etiqueta').val(data['prod_id']);

                $('#modal-add-prod-nfe').modal('hide');
                $('#modal-pesq-prod-nfe').modal('hide');
                $('#modal-prod-adicionados').modal('hide');

                $('#modal-etiquetas').modal('show');
              

                
            },
            error: function (error) {
                console.error("Erro na requisição AJAX:", error);
            }
        });

        
    });

    $('#dados_tabela_entrada_estoque').on('click', '.btn-chave', function () {
    
      $('#chave').val(this.value);  
      $('#modal-chave').modal('show');
        
    });

 
    $('#etq').click(function(){

        var qrCodeURL = '';

        $.ajax({
            url:BASE_URL + 'produtos/etiquetas?produto='+this.value,
            method: "GET", // Use o método HTTP adequado (GET, POST, etc.)
            dataType: "json", // Especifique o tipo de dados que você espera em resposta
            success: function (data) {
              
                $('#btn-imprimir-etiqueta').val(data['prod_id']);

                $('#modal-etiquetas').modal('show');
                $('#modal-add-prod-nfe').modal('hide');
                $('#modal-pesq-prod-nfe').modal('hide');

            },
            error: function (error) {
                console.error("Erro na requisição AJAX:", error);
            }
        });

    });

    $('#close-modalEtiquetas').click(function(){
        $('#modal-etiquetas').modal('hide');
    });

    $('#btn-imprimir-etiqueta').click(function(){

        var tpEtq = $('#select-tpEtiqueta').val();

        var larguraJanela = 600; // Largura desejada da janela de pop-up
        var alturaJanela = 400; // Altura desejada da janela de pop-up
        var posX = (screen.width - larguraJanela) / 2;
        var posY = (screen.height - alturaJanela) / 2;
  
         var pop_up =  window.open(BASE_URL + 'produtos/etiquetasprint?produto='+this.value+'&etiqueta='+tpEtq,'Imprimir Etiquetas','width=' + larguraJanela + ',height=' + alturaJanela + ',left=' + posX + ',top=' + posY);
  
         $('#modal-etiquetas').modal('hide');


    });



    $('#dados_prod_encontrados').on('click', '.btn-pesq-add-prod', function () {

        var pesq = this.value;
        var tipo_pesq = 1;
        
        $.ajax({
            url: BASE_URL + 'ajax/produtos',
            dataType: "json",
            type: 'POST',
            data: {
                pesq:pesq,
                tipo_pesq: tipo_pesq,

            },
            success: function (dados) {
                
           


                if( dados['data'][0]['prod_descr'] == 'Produto não Encontrado'){
                    
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                        });

                    return false;
                    
                } else {
                    
                    // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                    prod_temp = [];
                    prod_temp = dados['data'];
                    
                    $("#prod_descr").val(dados['data'][0]['prod_cod_barra'] +' - ' +dados['data'][0]['prod_descr']);
                    $("#prod_id_add").val(dados['data'][0]['prod_id']);
                    $("#prod_grupo_id").val(dados['data'][0]['prod_grupo_id']);
                    $("#prod_marca_id").val(dados['data'][0]['prod_marca_id']);
                    $("#prod_ean_add").val(dados['data'][0]['prod_cod_barra']);

                    $('#preco_vv').val(dados['data'][0]['preco_vv']);
                    $('#preco_vp').val(dados['data'][0]['preco_vp']);
                    $('#preco_va').val(dados['data'][0]['preco_va']);
                    $('#preco_c').val(dados['data'][0]['preco_c']);
                    $('#qtde_atacado').val(dados['data'][0]['qtde_atacado']);
                    $('#lucro_unit').val(dados['data'][0]['lucro_unit']);


                    $('#etq').val(dados['data'][0]['prod_id']);
                    
                    $("#buscar_produtos").val("");

                    $('#legenda').hide();
                    $('#exibeTabelaAddProd').hide();
                    $('#div-precos').show();                        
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

    $('#closeModal-chave').click(function(){
       $('#modal-chave').modal('hide');
    });

    
    $('#close-modal-cad-grupos').click(function(){
        $('#modal-cad-grupos-produtos').modal('hide');
    })

    $('#close-modal-buscar-prod-descr').click(function(){
        $('#buscar-prod-descr').modal('hide');
    });

    $('#form-add-prod').submit(function(e){


        e.preventDefault();
        
           const ncm = $('#prod_ncm').val();
           const cfop = $('#prod_cfop').val();
           const icms = $('#prod_cst_icms').val();
           const produto = $('#prod_descr_cad').val();    
           const prod_grupo_id = $('#prod_grupo_id_cad').val()
    
          if( produto == '' ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Informe uma descrição Válida para o Produto</strong>',
                });
                return false;
          }
    
          if( ncm == '' || ncm.length != 8  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">NCM Contém Erros</strong>',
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
          if( prod_grupo_id == 0  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Informe um Grupo Válido para este Produto</strong>',
                });
                
                return false;

          }
    
    
    
    
            $.ajax({
                url: BASE_URL + 'Produtos/add_ajax',
                dataType: "json",
                type: 'POST',
                data:$('#form-add-prod').serialize(),
                success: function (data) {

                    console.log(data);
                
                        if(data['prod_id'] > 0){


                           buscarProdutos(1, data['prod_id'] );



                            Swal.fire({
                                icon: 'success',
                                width: 300,
                                title: 'Sucesso!',
                                html: 'Produto cadastrado com sucesso!',
                            });    
                        }
                
                    $('#modal-cad-produtos').modal('hide');
                    $('#div-precos').show();

                },
                error:function(data){
                    console.log(data);
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Ops!',
                            html: 'Nao foi possivel cadastrar Produtos: '+ data['msg'],
                        });

                }
            });      




    })    
    

    // Cadastrado grupo de produtos
    $('#form-grupo-add').submit(function(e){

        e.preventDefault();
        
           const ncm = $('#grupo_prod_ncm').val();
           const cfop = $('#grupo_prod_cfop').val();
           const icms = $('#grupo_prod_icms').val();
         
           if( ncm == '' || ncm.length != 8  ){
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">NCM Contém Erros</strong>',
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
    
    
    
    
            $.ajax({
                url: BASE_URL + 'grupoProdutos/add_ajax',
                dataType: "json",
                type: 'POST',
                data:$('#form-grupo-add').serialize(),
                success: function (data) {

                    console.log(data);
              
                    
                    
                    
                    

                
                        if(data['tem_erro'] == false ){


                            Swal.fire({
                                icon: 'success',
                                width: 300,
                                title: 'Sucesso!',
                                html: 'Grupo cadastrado com sucesso!',
                            });    
                        }
                
                    $('#modal-cad-grupos-produtos').modal('hide');

                },
                error:function(data){
                    console.log(data);
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Ops!',
                            html: 'Nao foi possivel cadastrar Grupo',
                        });

                }
            });      




    })   
    
    
function listar_produtos(controle = null){

       
    $('#produtos_adicionados').DataTable({
        "destroy": true,
        "ajax": BASE_URL + "entradas/buscar_prod_entrada/?controle="+controle,
        "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
        "columns":[
         
            {"data":"prod_id",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                },
            },
         
            {"data":"prod_descr",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '50%');
                },
            },
            {"data":"qtde",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                    $(td).css('text-align', 'center');
                },
            },
            {"data":"preco_compras",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                    $(td).css('text-align', 'right');
                },
        
            },
            {"data":"preco_vv",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '10%');
                    $(td).css('text-align', 'right');
                },
        
            },
            {"data":"preco_vp",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                    $(td).css('text-align', 'right');
                },
            },
            {"data":"preco_va",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                    $(td).css('text-align', 'right');
                },
            },
           
            {"data":"lucro",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '5%');
                    $(td).css('text-align', 'right');
                },
            },
           
            {"data":"acoes",
                createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('width', '10%');
                    $(td).css('text-align', 'center');
                },
            } 
        ],
        "deferRender":true,
        "responsive":true,
        "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
        

    });

}
     
function removerPorId(array, chave) {
      var result = array.filter(function(el) {
        return el.chave == chave;
      });

      for(var elemento of result){
        var index = array.indexOf(elemento);    
        array.splice(index, 1);
      }
}




function buscarProdutos(tipo, dados){

     $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq:dados,
                    tipo_pesq: tipo,

                },
                success: function (dados) {
                    
                    console.log(dados);


                    if( dados['data'][0]['prod_descr'] == 'Produto não Encontrado'){
                        
                            Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                            });

                        return false;
                        
                    } else {
                        
                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        prod_temp = [];
                        prod_temp = dados['data'];
                        
                        $("#prod_descr").val(dados['data'][0]['prod_cod_barra'] +' - ' +dados['data'][0]['prod_descr']);
                        $("#prod_id_add").val(dados['data'][0]['prod_id']);
                        $("#prod_grupo_id").val(dados['data'][0]['prod_grupo_id']);
                        $("#prod_marca_id").val(dados['data'][0]['prod_marca_id']);
                        $("#prod_ean_add").val(dados['data'][0]['prod_cod_barra']);

                        $('#preco_vv').val(dados['data'][0]['preco_vv']);
                        $('#preco_vp').val(dados['data'][0]['preco_vp']);
                        $('#preco_va').val(dados['data'][0]['preco_va']);
                        $('#preco_c').val(dados['data'][0]['preco_c']);
                        $('#qtde_atacado').val(dados['data'][0]['qtde_atacado']);
                        $('#lucro_unit').val(dados['data'][0]['lucro_unit']);
                        
                        $("#buscar_produtos").val("");
                        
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

    
    
    
}
    
    
    
    
    
});

    