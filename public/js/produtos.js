$(document).ready(function () {

    var segmento = '';
    var grupo = '';
    var subgrupo = '';
    var vprodid = 0;
    
    $('#btnAlteraPrecos').click(function(){
        
       
            if(this.value != 1){
         
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Permissão Negada!',
                    html: 'Usuário sem Permissão de acesso!',
                });
                
            }
       
       
    });

    $('#prod_cod_barra').keypress(function(Event){

        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
        

               
                event.preventDefault();

                
        };
 
    });


  $('#prod_cod_barra').blur(function() {

    console.log('Desmembrar codigo de barras da balanca');
    eanBalenca(this.value);

  });

    $('#prod_descr').keypress(function(Event){

        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
        
                event.preventDefault();
        };
 
    });
    $('#prod_sessao').keypress(function(Event){

        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
        
                event.preventDefault();
        };
 
    });
    $('#prod_und_varejo').keypress(function(Event){

        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
        
                event.preventDefault();
        };
 
    });

    // Buscar dados Pesquisas
    $('#dados_pesquisa').keyup(function (e) {
        

        if (e.which == 13) {


            if ($('input[name="options-base"]').is(':checked')) {
                // Obtém o valor do radio button selecionado
                var selectedValue = $('input[name="options-base"]:checked').val();
            } 


            var dados = this.value;
            var texto = dados.replace(/[^a-zA-Zs]/g, "");
            var url = '';

            if (texto || selectedValue == 'pesqNome' || selectedValue == 'pesqFornecedor') { // Pesquisar por descrição
                
                if(selectedValue == 'pesqNome')
                url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=3&' + 'pesq=' + dados;
                
                if(selectedValue == 'pesqFornecedor')
                url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=4&' + 'pesq=' + dados;
                
                
            } else {

                var n = $("#dados_pesquisa").val().length;

                if (n < 8) { // pesquisar por código

                    if(selectedValue == 'pesqID') // Se selecionado Forcar a pesquisa por Codigo
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados;
                    
                    if(selectedValue == 'pesqEan') // Se selecionado Forcar a pesquisa por Ean
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados;
                };

                if (n > 8) { // pesquisar por ean

                    if(selectedValue == 'pesqID') // Se selecionado Forcar a pesquisa por Codigo
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados;
                    
                    if(selectedValue == 'pesqEan') // Se selecionado Forcar a pesquisa por Ean
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados;
                };


            }


            $('#tabelaProdutos tbody').empty();

            $('#tabelaProdutos').DataTable({
                "destroy": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                "ajax": url,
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
                        "mRender": function (data, type, full) {

                            return "<button type='button' title='Outras Ações' class='link-pesq-outros btn btn-sm btn-dark' data-toggle='modal' data-target='#modal-opcoes-pesq-prod'><i class='fas fa-user-edit'></i>&nbsp;Outros&nbsp;</a>"
                        },

                    },


                ]

            });

        };

    });


    $('#etq').click(function(){

        $.ajax({
            url:BASE_URL + 'produtos/etiquetas?produto='+this.value,
            method: "GET", // Use o método HTTP adequado (GET, POST, etc.)
            dataType: "json", // Especifique o tipo de dados que você espera em resposta
            success: function (data) {

                $('#btn-imprimir-etiqueta').val(data['prod_id']);
       
                $('#config-panel').hide();
                $('#select-tpEtiqueta').val('0');

                $('#modal-etiquetas').modal('show');

            },
            error: function (error) {
                console.error("Erro na requisição AJAX:", error);
            }
        });

    });



    $('#close-modalEtiquetas').click(function(){
        $('#modal-etiquetas').modal('hide');
    });

    $('#select-tpEtiqueta').on('change', function() {
        const valorSelecionado = $(this).val();
        const $painelConfig = $('#config-panel');

        if (valorSelecionado === "3") {

            $('#config-panel').show();

            // Aparece com animação de deslize suave
            $painelConfig.slideDown(400); 
        } else {
            // Esconde suavemente
            $painelConfig.slideUp(300);
            
            $('#config-panel').hide();
        }

    });

    $('#btn-imprimir-etiqueta').click(function(){

        var tpEtq = $('#select-tpEtiqueta').val();

        var larguraJanela = 600; // Largura desejada da janela de pop-up
        var alturaJanela = 400; // Altura desejada da janela de pop-up
        var posX = (screen.width - larguraJanela) / 2;
        var posY = (screen.height - alturaJanela) / 2;
  
      
         if(tpEtq != 3){
           var pop_up =  window.open(BASE_URL + 'produtos/etiquetasprint?produto='+this.value+'&etiqueta='+tpEtq,'Imprimir Etiquetas','width=' + larguraJanela + ',height=' + alturaJanela + ',left=' + posX + ',top=' + posY);
         }

         if(tpEtq == 3){
           var pop_up =  window.open(BASE_URL + 'produtos/etiquetasprint?'+
                 'produto='+this.value+
                 '&etiqueta='+tpEtq+
                 '&qtde='+$('#etq-qtde').val()+
                 '&colunas='+$('#etq-cols').val()+
                 '&largura='+$('#etq-w').val()+
                 '&altura='+$('#etq-h').val(),
                 'Imprimir Etiquetas','width=' + larguraJanela + ',height=' + alturaJanela + ',left=' + posX + ',top=' + posY);
         }
         
         $('#modal-etiquetas').modal('hide');

    });


    // Buscar dados Pesquisas
    $('#btn-buscar-prod').click(function() {

        
            var dados = $('#dados_pesquisa').val();
            var texto = dados.replace(/[^a-zA-Zs]/g, "");
            var url = '';

            
            if ($('input[name="options-base"]').is(':checked')) {
                // Obtém o valor do radio button selecionado
                var selectedValue = $('input[name="options-base"]:checked').val();
            } 


             if (texto || selectedValue == 'pesqNome' || selectedValue == 'pesqFornecedor') { // Pesquisar por descrição
                
                if(selectedValue == 'pesqNome')
                url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=3&' + 'pesq=' + dados;
                
                if(selectedValue == 'pesqFornecedor')
                url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=4&' + 'pesq=' + dados;
                
                
            } else {

                var n = $("#dados_pesquisa").val().length;

                if (n < 8) { // pesquisar por código

                    if(selectedValue == 'pesqID') // Se selecionado Forcar a pesquisa por Codigo
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados;
                    
                    if(selectedValue == 'pesqEan') // Se selecionado Forcar a pesquisa por Ean
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados;

                };

                if (n > 8) { // pesquisar por ean
              
                    if(selectedValue == 'pesqID') // Se selecionado Forcar a pesquisa por Codigo
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados;
                    
                    if(selectedValue == 'pesqEan') // Se selecionado Forcar a pesquisa por Ean
                    url = BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados;

                };


            }

            $('#tabelaProdutos tbody').empty();

            $('#tabelaProdutos').DataTable({
                "destroy": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                "ajax": url,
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
                        "mRender": function (data, type, full) {

                            return "<button type='button' title='Outras Ações' class='link-pesq-outros btn btn-sm btn-dark' data-toggle='modal' data-target='#modal-opcoes-pesq-prod'><i class='fas fa-user-edit'></i>&nbsp;Outros&nbsp;</a>"
                        },

                    },


                ]

            });

    });

    $('#imprimirserial').click(function(){

        alert('ok');

        $(".imprimir_serial").html($("#detalhe").html());
        $(".imprimir_serial").printThis();

    });


    $('#dadosTabelaProdutos').on('click', '.link-pesq-outros', function () {

        // primeiro Remove o registro do Banco
        vprodid = $(this)    // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

            var url = BASE_URL + 'produtos/detalhes/?produto=' + vprodid;
            $(location).attr('href', url );

    });


    $('#prod_und_varejo').val('Un');

    $.ajax({
        url: BASE_URL + 'ajax/segmento',
        dataType: "json",
        type: 'POST',
        success: function (data) {
            segmento = data[0]['segmento'];
        },
        error: function (data) {
            segmento = data[0]['segmento'];

        },
    });

    if (segmento === 'FOOD') {

        $('#lbl-grupo').val('Grupo');
        $('#lbl-subgrupo').val('Sabores');
        $('#lbl-classe').val('Acompanhamentos');
    }


    $("#prod_grupo_id").change(function () {

        if (segmento === 'FOOD') {

            $.ajax({
                url: BASE_URL + 'ajax/produtos_grupo',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: $('#prod_grupo_id').val(),

                },
                success: function (data) {
                    // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                    grupo = data[0]['grupo_prod_nome'];

                    $('#prod_descr').val('');

                    $('#prod_descr').val(grupo);

                },
            });

             $('#prod_cfop').val('5405');
             $('#prod_cst_icms').val('500');
             $('#prod_aliq_icms').val('0');
             $('#prod_aliq_pis').val('0');
             $('#prod_aliq_cofins').val('0');
             $('#prod_aliq_ipi').val('0');

        }

       

    });

    $("#prod_subgrupo_id").change(function () {

        if (segmento === 'FOOD') {

            $.ajax({
                url: BASE_URL + 'ajax/produtos_subgrupo',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: $('#prod_subgrupo_id').val(),

                },
                success: function (data) {
                    // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                    subgrupo = data[0]['subgrupo_descr'];

                    $('#prod_descr').val('');

                    $('#prod_descr').val(grupo + " " + subgrupo);

                },
            });

        }

    });

    
    
    $('#form-add-prod').submit(function (e) {
        e.preventDefault();

        let ncm = $('#prod_ncm').val().trim();

        // Remove tudo que não for número
        let ncmNumerico = ncm.replace(/\D/g, '');

        if (ncmNumerico === '' || ncmNumerico.length !== 8) {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Ops!',
                        html: 'NCM não foi preenchido. Esta informação é obrigatório',
                    });

            return false;

        }

        $.ajax({
            url: BASE_URL + 'produtos/add_ajax',
            dataType: "json",
            type: 'POST',
            data: $('#form-add-prod').serialize(),
            success: function (data) {

                if (data['prod_id'] > 0) {
                    $('#prod_id').val(data['prod_id']);
                    $('#prod_cod_barra').val(data['prod_cod_barra']);

                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Sucesso!',
                        html: 'Produto cadastrado com sucesso!',
                    });

                    $('#prod-btn-salvar').prop('disabled', true);

                }
            },
            error: function (data) {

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
    $('#prod-btn-estoque').click(function () {
        $('#est').modal('show');

    });

    $('#prod-btn-preco').click(function () {
        $('#ModaPreco').modal('show')

        //calculos automaticos
        $('#qtde_atacado').val('0');
        $('#preco_c').val('0');
        $('#preco_vv').val('0');
        $('#preco_vp').val('0');
        $('#preco_va').val('0');
        $('#lucro_margem').val('0');
        $('#lucro_unit').val('0');


    });

    // grava_estoque
    $('#form-add-est').submit(function (e) {
        e.preventDefault();


        var vprod_id = $('#prod_id').val();
        var vprod_cod_barra = $('#prod_cod_barra').val();
        var vqtde = $('#qtde').val();

        $.ajax({
            url: BASE_URL + 'produtos/estadd/' + vprod_id,
            dataType: "json",
            type: 'POST',
            data: {
                prod_id: vprod_id,
                prod_cod_barra: vprod_cod_barra,
                qtde: vqtde
            },
            success: function (data) {
                if (data[0]['prod_id'] > 0) {

                    $('#btn-gravar-est').prop('disabled', true);

                }
            },
            error: function (data) {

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

    $('#preco_vv').change(function () {

        var vatacado = $('#preco_vv').val();

        $('#preco_va').val(vatacado);
    });

    $('#preco_c').keyup(function () {
        var p_custo = $('#preco_c').val();
        var p_vvista = $('#preco_vv').val();
        var lucro_unit = 0;

        if (p_custo > 0) {

            lucro_unit = p_vvista - p_custo;

            $('#lucro_unit').val(lucro_unit);

        };
    });
    
  
    
    
    $('#enviarUpload').click(function (event) {

        event.preventDefault(); // Impede o envio padrão do formulário
        var formData = new FormData(); // Cria um novo objeto FormData
        
        // Adiciona manualmente o campo de arquivo ao objeto FormData
        var inputFile = $('#imgprod')[0].files[0];
        formData.append('imgprod', inputFile);
      
        //pegando a Url pra enviar pro controller  
        var paramUrl = getParameterByName('produto');
        formData.append('prod_id', paramUrl);
        
        
        $.ajax({
            url: BASE_URL + 'produtos/uploadimg',
            type: 'POST',
            data: formData,
            processData: false, // Impede o jQuery de processar os dados
            contentType: false, // Não define o cabeçalho Content-Type
            dataType: 'json',
            success: function(data) {
                Swal.fire({
                    icon: 'success',
                    width: 300,
                    title: 'Tudo Certo!',
                    html: 'Imagem Gravada com sucesso!',
                });
                console.log(data);
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Erro na validação dos dados. Corrija-os e tente novamente!',
                });
            }
        });
    });

 
    

    // grava_precos
    $('#form-add-preco').submit(function (e) {
        e.preventDefault();


        var vprod_id = $('#prod_id').val();
        var vprod_cod_barra = $('#prod_cod_barra').val();

        var vqtde_atacado = $('#qtde_atacado').val();
        var vpreco_c = $('#preco_c').val();
        var vpreco_vv = $('#preco_vv').val();
        var vpreco_vp = $('#preco_vp').val();
        var vpreco_va = $('#preco_va').val();
        var vlucro_margem = $('#lucro_margem').val();
        var vlucro_unit = $('#lucro_unit').val();

        $.ajax({
            url: BASE_URL + 'produtos/precoadd_ajax',
            dataType: "json",
            type: 'POST',
            data: {
                prod_id: vprod_id,
                prod_cod_barra: vprod_cod_barra,
                qtde_atacado: vqtde_atacado,
                preco_c: vpreco_c,
                preco_vv: vpreco_vv,
                preco_vp: vpreco_vp,
                preco_va: vpreco_va,
                lucro_margem: vlucro_margem,
                lucro_unit: vlucro_unit

            },
            success: function (data) {
                if (data[0]['prod_id'] > 0) {

                    $('#ModaPreco').modal('hide');
                    $('#btn-gravar-preco').prop('disabled', true);

                }
            },
            error: function (data) {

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


    //pegando parametros da venda se existir e abrir modal
    function getParameterByName(name, url) {
        if (!url) url = window.location.href;
        name = name.replace(/[\[\]]/g, "\\$&");
        var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
            results = regex.exec(url);
        if (!results) return null;
        if (!results[2]) return '';
        return decodeURIComponent(results[2].replace(/\+/g, " "));
    }
    
     // fim...
     
     
     // dá zoon na imagem carregada utilizando a biblioteca  https://unpkg.com/js-image-zoom@0.7.0/js-image-zoom.js" type="application/javascript
    /* 
    var zoom2 = {
        fillContainer: true,
        offset: {vertical: 0, horizontal: 10}
    };
    
    new ImageZoom(document.getElementById("img-container"), zoom2);
    */

});

