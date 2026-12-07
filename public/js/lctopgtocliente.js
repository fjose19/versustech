$(document).ready(function(){

    contasPagar = [];

    var  chTipoPgto = 0;
    var array_ccx = [];

    $('#param_pgto').hide();
    $('#buscar_clientes').show();





    $('#btn-gravar-recibo-cliente').click(function () {

        $('#tabela_recibo_pgto tbody').empty();
        $('#div_pgto').show();

        

        chTipoPgto++

        array_ccx.push({
            chave_pgto: chTipoPgto,
            tipo_pgto: $('#tipo_pgto-cliente option:selected').val(),
            complemento_pgto: $('#complemento_pgto-cliente').val(),
            vlr_pgto: $('#vlr_pgto_receber-cliente').val()
        });
        
        

        $('#vlr_pgto-cliente').val('');
        $('#complemento_pgto-cliente').val('');


        for (var i = 0; i < array_ccx.length; i++) {

            var $tr = $("<tr></tr>");

            var $tdChave_Pgto = $("<td style='display:none; font-size:14px; font-weight: bold; color:black' class='chave_pgto' name='chave_pgto[]' value=" + array_ccx[i]['chave_pgto'] + " ></td>");
            var $tdTipo_Pgto = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_pgto' name='tipo_pgto[]' value=" + array_ccx[i]['tipo_pgto'] + " >" + array_ccx[i]['tipo_pgto'] + "</td>");
            var $tdComplemento_Pgto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='complemento_pgto' name='complemento_pgto[]' data-name=" + array_ccx[i]['complemento_pgto'] + "></td>");
            var $tdVlr_Pgto = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='vlr_pgto' name='vlr_pgto[]' value=" + parseFloat(array_ccx[i]['vlr_pgto']).toFixed(2) + "></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-pgto-recibo btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

            $tdChave_Pgto.text(array_ccx[i]['chave_pgto']);
            $tdTipo_Pgto.text(array_ccx[i]['tipo_pgto']);
            $tdComplemento_Pgto.text(array_ccx[i]['complemento_pgto']);
            $tdVlr_Pgto.text(array_ccx[i]['vlr_pgto']);

            $tr.append($tdChave_Pgto);
            $tr.append($tdTipo_Pgto);
            $tr.append($tdComplemento_Pgto);
            $tr.append($tdVlr_Pgto);
            $tr.append($btnREMOVE);

            $("#dados-recibo_pgto").append($tr);
        }


        console.log(array_ccx);

    });

    /** Baixa Contas a Receber */
    $('#add_pgto_recibo_ctaReceber').click(function () {

        $('#tabela_recibo_pgto tbody').empty();
        $('#div_pgto').show();

        chTipoPgto++

        array_ccx.push({
            chave_pgto: chTipoPgto,
            tipo_pgto: $('#tipo_pgto_ctaReceber option:selected').val(),
            complemento_pgto: $('#complemento_pgto_ctaReceber').val(),
            vlr_pgto: $('#vlr_pgto_receber_ctaReceber').val()
        });
        
        

        $('#vlr_pgto').val('');
        $('#complemento_pgto').val('');


        for (var i = 0; i < array_ccx.length; i++) {

            var $tr = $("<tr></tr>");

            var $tdChave_Pgto = $("<td style='display:none; font-size:14px; font-weight: bold; color:black' class='chave_pgto' name='chave_pgto[]' value=" + array_ccx[i]['chave_pgto'] + " ></td>");
            var $tdTipo_Pgto = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_pgto' name='tipo_pgto[]' value=" + array_ccx[i]['tipo_pgto'] + " >" + array_ccx[i]['tipo_pgto'] + "</td>");
            var $tdComplemento_Pgto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='complemento_pgto' name='complemento_pgto[]' data-name=" + array_ccx[i]['complemento_pgto'] + "></td>");
            var $tdVlr_Pgto = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='vlr_pgto' name='vlr_pgto[]' value=" + parseFloat(array_ccx[i]['vlr_pgto']).toFixed(2) + "></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-pgto-recibo btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

            $tdChave_Pgto.text(array_ccx[i]['chave_pgto']);
            $tdTipo_Pgto.text(array_ccx[i]['tipo_pgto']);
            $tdComplemento_Pgto.text(array_ccx[i]['complemento_pgto']);
            $tdVlr_Pgto.text(array_ccx[i]['vlr_pgto']);

            $tr.append($tdChave_Pgto);
            $tr.append($tdTipo_Pgto);
            $tr.append($tdComplemento_Pgto);
            $tr.append($tdVlr_Pgto);
            $tr.append($btnREMOVE);

            $("#dados-recibo_pgto_ctaReceber").append($tr);
        }

    });

    $('#btn-lcto-duplicata-recebidas').click(function(){

        $('#param_pgto').hide();
        $('#buscar_clientes').hide();

        contasPagar = [];

        chTipoPgto = 0;
        array_ccx = [];

        $('#contratos_pgto_duplicata').empty();
        $('#dados_pgto_duplicata').empty();

        $('#print_contratos_abertos_pagar').hide()
        $('#print_contratos_vencidas_pagar').hide()

        $('#cliente_nome_pgto_receber').focus();


    });


    $('#dados-recibo_pgto').on('click', '.btn-remove-pgto-recibo', function () {


        var linha = $(this).closest('tr');
        var celula = linha.find('.chave_pgto').text();

        remover_PGTO(array_ccx, celula);

        $(this).parent().parent().remove();

        console.log(array_ccx);


    });

    $('#enviar_frm_baixa').click(function () {

        var count = aMoedaCtaReceber.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Valor Adicionado ao Meio de Pagamento!</strong>',
            });

            return false;

        }

        var soma_array_ccx = 0;
        soma_array_ccx = aMoedaCtaReceber.reduce((prevVal, elem) => prevVal + parseFloat(elem.vlr_pgto), 0);

        var total_baixar = $('#baixa_total_quit').val();


        if (soma_array_ccx < parseFloat(total_baixar)) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">O Valor Adicionado ao Meio de Pagamento é inferior ao Valor da Baixa</strong>',
            });

            return false;
        }

        $('#dados_pgto1').empty();

        for (var i = 0; i < aMoedaCtaReceber.length; i++) {

            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + aMoedaCtaReceber[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + aMoedaCtaReceber[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + aMoedaCtaReceber[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';

            $('#dados_pgto1').append(dados_pgto);
        };


        $('#frm-baixar').submit();

        parcelasCliente(1);


    })


    /*Inclui Produtos Pesquisados por descricao na venda*/
    $('#d-tbl-clientes-pagar').on('click', '.btn-pesq-add-cliente', function () {



        $.ajax({
            url: BASE_URL + 'clientes/buscar_cliente_id/?cliente_id='+ this.value,
            dataType: "json",
            type: 'GET',
            success: function (dados) {


                $("#cliente_nome_pgto_receber").val(dados['cliente_nome']);
                $("#cliente_nome_pgto").val(dados['cliente_nome']);
                $("#cliente_id_pgto").val(dados['cliente_id']);

                $("#cliente_cpf_cnpj").val(dados['cliente_cpf_cnpj']);
        
                $("#cliente_cpf_cnpj").prop('readonly', true);
        
                $('#param_pgto').show();
                $('#buscar_clientes').hide();
                    

            }
        });


    
    });

    function remover_PGTO(array, chave) {
        var result = array.filter(function (el) {
            return el.chave_pgto == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }

    }


    // funcoes lcto pgto cliente
    $('#totais_pagar').hide();
    $('#view-dados-aberto').hide()
   
    $('#buscar_contrato_pagar').click( function(){

        var cliente_id  =  $("#cliente_id_pgto").val();
        var contrato  =    $("#contrato_pgto").val();
        
        urlAbertos = BASE_URL + 'receber/contas_pgto_ajax_cliente/?'+
                                'cliente_id=' + cliente_id + 
                                '&contrato='+contrato+
                                '&tipo=1';

                             
        $.ajax({
            type:'GET',
            url: urlAbertos,
            dataType: 'json',
            contentType: false,
            cache: false,
            processData:false,
            success: function(response){

                 $('#vlr_total_aberto').val(response.totalAberto);

                 contasPagar = [];
                 $.each(response.data, function (index, data) {
                    contasPagar.push([
                        data.num_fat_filial,
                        data.parcela,
                        data.vlr_parcela,
                        data.vlr_aberto,
                        0,
                        0,
                    ]);
                });

                console.log(response)
                console.log(contasPagar)

                tabelaProcFaturaPagar();  

                $('#totais_pagar').show();
              
            }
        });


    });
   
    $('#buscar_contratos_abertos_pagar').click( function(){

        var cliente_id  =  $("#cliente_id_pgto").val();
        var contrato  =    $("#contrato_pgto").val();
        
        urlAbertos = BASE_URL + 'receber/contas_pgto_ajax_cliente/?'+
                                'cliente_id=' + cliente_id + 
                                '&contrato='+contrato+
                                '&tipo=2';

                             
        $.ajax({
            type:'GET',
            url: urlAbertos,
            dataType: 'json',
            contentType: false,
            cache: false,
            processData:false,
            success: function(response){

                 $('#vlr_total_aberto').val(response.totalAberto);

                 contasPagar = [];
                 response.data.sort(function(a, b) {
                    return parseInt(a.num_fat_filial) - parseInt(b.num_fat_filial);
                 });

                 $.each(response.data, function (index, data) {
                    contasPagar.push([
                        data.num_fat_filial,
                        data.parcela,
                        data.vlr_parcela,
                        data.vlr_aberto,
                        0,
                        0,
                    ]);
                });

                if(contasPagar != ''){
                    $('#print_contratos_abertos_pagar').show()
                } else {
                    $('#print_contratos_abertos_pagar').hide()
                }
                


                console.log(contasPagar);

                tabelaProcFaturaPagar();  

                $('#totais_pagar').show();
              
            }
        });


    });

    $('#buscar_contratos_venciadas_pagar').click( function(){

        var cliente_id  =  $("#cliente_id_pgto").val();
        var contrato  =    $("#contrato_pgto").val();
        
        urlAbertos = BASE_URL + 'receber/contas_pgto_ajax_cliente/?'+
                                'cliente_id=' + cliente_id + 
                                '&contrato='+contrato+
                                '&tipo=3';

                             
        $.ajax({
            type:'GET',
            url: urlAbertos,
            dataType: 'json',
            contentType: false,
            cache: false,
            processData:false,
            success: function(response){

                 $('#vlr_total_aberto').val(response.totalAberto);

                 contasPagar = [];
                 $.each(response.data, function (index, data) {
                    contasPagar.push([
                        data.num_fat_filial,
                        data.parcela,
                        data.vlr_parcela,
                        data.vlr_aberto,
                        0,
                        0,
                    ]);
                });


                if(contasPagar != ''){
                    $('#print_contratos_vencidas_pagar').show()
                } else {
                    $('#print_contratos_vencidas_pagar').hide()
                }

                tabelaProcFaturaPagar();  

                $('#totais_pagar').show();
              
            }
        });


    });

    $('#print_contratos_abertos_pagar').click(function(){
        var larguraJanela = 600; // Largura desejada da janela de pop-up
        var alturaJanela = 400; // Altura desejada da janela de pop-up
        var posX = (screen.width - larguraJanela) / 2;
        var posY = (screen.height - alturaJanela) / 2;
  

        var cliente_id  =  $("#cliente_id_pgto").val();
        var contrato  =    $("#contrato_pgto").val();
        
        urlAbertos = BASE_URL + 'receber/printCtaCliente/?'+
                                'cliente_id=' + cliente_id + 
                                '&contrato='+contrato+
                                '&tipo=2';

        window.open(urlAbertos,'Imprimir Relatório Contas a Receber','width=' + larguraJanela + ',height=' + alturaJanela + ',left=' + posX + ',top=' + posY);
    });

    $('#print_contratos_vencidas_pagar').click(function(){
        var larguraJanela = 600; // Largura desejada da janela de pop-up
        var alturaJanela = 400; // Altura desejada da janela de pop-up
        var posX = (screen.width - larguraJanela) / 2;
        var posY = (screen.height - alturaJanela) / 2;
  

        var cliente_id  =  $("#cliente_id_pgto").val();
        var contrato  =    $("#contrato_pgto").val();
        
        urlAbertos = BASE_URL + 'receber/printCtaCliente/?'+
                                'cliente_id=' + cliente_id + 
                                '&contrato='+contrato+
                                '&tipo=3';

        window.open(urlAbertos,'Imprimir Relatório Contas a Receber','width=' + larguraJanela + ',height=' + alturaJanela + ',left=' + posX + ',top=' + posY);
    });
     
    $('#select_procedimentos_pagar').click(function(){

        // zerar chave vlr_pagar e restante do array
        
        for(var i = 0; i < contasPagar.length; i++){
           contasPagar[i][4] = 0;
           contasPagar[i][5] = 0;
        };    
        
       
        var vlrPagar = $('#vlr_total_pagar').val();

        vlrPagar = vlrPagar.replace(".","");
        vlrPagar = vlrPagar.replace(",",".")

        vlrPagar = parseFloat(vlrPagar);

        vlrRestante = 0;
        
        for(var i = 0; i < contasPagar.length; i++){

            if(vlrPagar > parseFloat(contasPagar[i][3].replace(",",""))){
                contasPagar[i][4] = contasPagar[i][3].replace(",","");

                vlrPagar -= parseFloat(contasPagar[i][3].replace(",","")) 
            } else {
                contasPagar[i][4] = parseFloat(vlrPagar.toFixed(2));
                contasPagar[i][5] = parseFloat(parseFloat(contasPagar[i][3].replace(",","")) - vlrPagar).toFixed(2);

                break;
            }



        }

      
        
        tabelaProcFaturaPagar();

    });

    // Tela Confirma Pagamento caixa
    $('#btn-gravar-recibo-duplicata').click(function(){

        $('#contratos_pgto_duplicata').empty();
        
        for (var i = 0; i < contasPagar.length; i++) {

            if(parseFloat(contasPagar[i][4]) > 0){


                var dados_contratos = '<li>\
                <input type="hidden" name="num_fat_filial[]" value="' + contasPagar[i][0] + '" readonly>\
                <input type="hidden" name="parcela[]" value="' + contasPagar[i][1] + '" readonly>\
                <input type="hidden" name="vlr_parcela[]" value="' + contasPagar[i][2] + '" readonly>\
                <input type="hidden" name="vlr_quitado[]" value="' + contasPagar[i][4] + '" readonly>\
                <input type="hidden" name="vlr_aberto[]" value="' + contasPagar[i][5] + '" readonly>\
                </li>';

                $('#contratos_pgto_duplicata').append(dados_contratos);


            }


         
        };

        var count = array_ccx.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Valor Adicionado ao Recibo!</strong>',
            });

            return false;

        }

        $('#dados_pgto_duplicata').empty();

        for (var i = 0; i < array_ccx.length; i++) {

            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + array_ccx[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + array_ccx[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + array_ccx[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';

            $('#dados_pgto_duplicata').append(dados_pgto);
        };




    });


    $('#btn-gravar-ctaRecebida').click(function(){


        $('#contratos_pgto').empty();
        
        for (var i = 0; i < contasPagar.length; i++) {

            if(parseFloat(contasPagar[i][4]) > 0){


                var dados_contratos = '<li>\
                <input type="hidden" name="num_fat_filial[]" value="' + contasPagar[i][0] + '" readonly>\
                <input type="hidden" name="parcela[]" value="' + contasPagar[i][1] + '" readonly>\
                <input type="hidden" name="vlr_parcela[]" value="' + contasPagar[i][2] + '" readonly>\
                <input type="hidden" name="vlr_quitado[]" value="' + contasPagar[i][4] + '" readonly>\
                <input type="hidden" name="vlr_aberto[]" value="' + contasPagar[i][5] + '" readonly>\
                </li>';

                $('#contratos_pgto').append(dados_contratos);


            }


         
        };

        var count = array_ccx.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Valor Adicionado ao Recibo!</strong>',
            });

            return false;

        }

        $('#dados_pgto1').empty();

        for (var i = 0; i < array_ccx.length; i++) {

            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + array_ccx[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + array_ccx[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + array_ccx[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';

            $('#dados_pgto1').append(dados_pgto);
        };




    });

    $("#cliente_nome_pgto_receber").keypress(function (Event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#buscar_clientes').show();

            var dados = this.value;
            const url = BASE_URL + 'BalcaoV2/buscar_clientes_dataTable/?cliente_nome=' + dados;
            $('#tbl-clientes-pagar').DataTable({
                "destroy": true,
                "ajax": url,
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"cliente_id"},
                    {"data":"cliente_nome"},
                    {"data":"cliente_cpf_cnpj"},
                    {"data":"cliente_xmunicipio"},
                    {"data":"cliente_fone"},
                    {"data":"acoes"}
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });


        };

    });


        
    function tabelaProcFaturaPagar(){

        $('#d-tblProcFaturas-aberta-pagar').empty();

        $('#tblProcFaturas-aberta-pagar').DataTable({
            "destroy": true,
            data:contasPagar,
            "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
            "columns":[
                {"title":"Contrato",
                    createdCell: function (td, cellData, rowData, row, col) {
                        
                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
                {"title":"Parcela",
                    createdCell: function (td, cellData, rowData, row, col) {
                     
                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
                {"title":"Original",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');

                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
                {"title":"Aberto",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        
                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
                {"title":"Pago",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');

                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
                {"title":"Restante",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');

                        if (parseFloat(rowData[4]) > 0) { // Supondo que vlr_pago esteja na posição [4]
                            $(td).css('color', 'yellow'); // Ou qualquer cor desejada
                        } else {
                            $(td).css('color', 'white'); // Ou a cor padrão
                        }

                    },
                },
              
            ],
            "deferRender":true,
            "responsive":true,
            "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
        });   

    };

    
})