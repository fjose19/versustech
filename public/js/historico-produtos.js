$(document).ready(function () {


    $('#painelResumoHistorico').hide();


    $('#btn-view-entradas').click(function () {

        $('#lbl-ean-entrada').val($('#prod_cod_barra').val());
        $('#lbl-descr-prod-entrada').val($('#prod_descr').val());
        $('#lbl-und-prod-entrada').val($('#prod_und_varejo').val());

        $('#modalEntradas').modal('show');


    });
  
    $('#btn-view-saidas').click(function () {

        $('#lbl-ean-saida').val($('#prod_cod_barra').val());
        $('#lbl-descr-prod-saida').val($('#prod_descr').val());
        $('#lbl-und-prod-saida').val($('#prod_und_varejo').val());

        $('#modalVendas').modal('show');


    });





    $('#btn-view-entradas').click(function () {

        var prod_id = $('#prod_id').val();
        var periodo_inicial = $('#periodo_inicial').val().replace(/[^0-9]/g, '');
        var periodo_final = $('#periodo_final').val().replace(/[^0-9]/g, '');

        if (periodo_inicial.length < 6) {
            alert('periodo inicial inválido, utilize 6 digitos');
            return false;
        }

        if (periodo_final.length < 6) {
            alert('periodo final inválido, utilize 6 digitos');
            return false;
        }


        // tabela Entradas do Produto
        $('#tabela_entradas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'ProdutosHistoricos/entradas_historico_itens/?pInicial=' + periodo_inicial + '&pFinal=' + periodo_final + '&prod_id=' + prod_id,
            "autoWidth": false,
            "aoColumnDefs": [
                { // controle
                    "targets": 0, "width": "50%",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('display', 'none');
                    }
                },
                { "targets": 1, "width": "8%" }, // entrada_id
                { "targets": 2, "width": "10%" }, // dt_emissao
                { "targets": 3, "width": "28%"}, // Emitente
                {
                    "targets": 4, "width": "8%", // Preco_compras
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 5, "width": "8%", // Preco_custo
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 6, "width": "8%", // preco_vv 
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 7, "width": "8%", // preco_vp
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 8, "width": "8%", // preco_va
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 9, "width": "8%", // lucro_unit
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 10, "width": "8%", // Qtde
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                
            ]
        });

    });
    
    $('#btn-view-saidas').click(function () {

        var prod_id = $('#prod_id').val();
        var periodo_inicial = $('#periodo_inicial').val().replace(/[^0-9]/g, '');
        var periodo_final = $('#periodo_final').val().replace(/[^0-9]/g, '');

        if (periodo_inicial.length < 6) {
            alert('periodo inicial inválido, utilize 6 digitos');
            return false;
        }

        if (periodo_final.length < 6) {
            alert('periodo final inválido, utilize 6 digitos');
            return false;
        }


        // tabela Entradas do Produto
        $('#tabela_saidas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'ProdutosHistoricos/saidas_historico_itens/?pInicial=' + periodo_inicial + '&pFinal=' + periodo_final + '&prod_id=' + prod_id,
            "autoWidth": false,
            "aoColumnDefs": [
                { // controle
                    "targets": 0, "width": "50%",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('display', 'none');
                    }
                },
                { "targets": 1, "width": "8%" }, // venda_id
                { "targets": 2, "width": "10%" }, // dt_venda
                { "targets": 3, "width": "28%"}, // Cliente
                {
                    "targets": 4, "width": "8%", // Preco_Unitário
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 5, "width": "8%", // qtde
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 6, "width": "8%", // total 
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                
            ]
        });

    });





    $('#btn-buscar-historico-produto').click(function () {

        var prod_id = $('#prod_id').val();
        var periodo_inicial = $('#periodo_inicial').val().replace(/[^0-9]/g, '');
        var periodo_final = $('#periodo_final').val().replace(/[^0-9]/g, '');

        if (periodo_inicial.length < 6) {
            alert('periodo inicial inválido, utilize 6 digitos');
            return false;
        }

        if (periodo_final.length < 6) {
            alert('periodo final inválido, utilize 6 digitos');
            return false;
        }

        $.ajax({
            url: BASE_URL + 'ProdutosHistoricos/resumos_historico_itens/?pInicial=' + periodo_inicial + '&pFinal=' + periodo_final + '&prod_id=' + prod_id,
            dataType: "json",
            type: 'POST',
            success: function (data) {

                $('#painelResumoHistorico').show();

                $('#entrada_ult_compra').val(data['entradas']['0']['dt_ult_compra']);
                $('#entrada_qtde_compras').val(data['entradas']['0']['qtde_lcto']);
                $('#entrada_custo').val(data['entradas']['0']['custo']);

                $('#saidas_ult_saida').val(data['saidas']['0']['dt_ult_saida']);
                $('#saidas_qtde').val(data['saidas']['0']['qtde_lcto']);
                $('#saidas_valor').val(data['saidas']['0']['total']);

            },
        });


    });




});