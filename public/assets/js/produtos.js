$(document).ready(function () {

    var segmento = '';
    var grupo = '';
    var subgrupo = '';
    var vprodid = 0;



    // Buscar dados Pesquisas
    $('#dados_pesquisa').keyup(function (e) {

        if (e.which == 13) {

            var dados = this.value;
            var texto = dados.replace(/[^a-zA-Zs]/g, "");

            if (texto) { // Pesquisar por descrição

                $('#tabelaProdutos tbody').empty();

                $('#tabelaProdutos').DataTable({
                    "destroy": true,
                    "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                    "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=3&' + 'pesq=' + dados,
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


            } else {

                var n = $("#dados_pesquisa").val().length;

                if (n < 8) { // pesquisar por código
                    $('#tabelaProdutos tbody').empty();

                    $('#tabelaProdutos').DataTable({
                        "destroy": true,
                        "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                        "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados,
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

                if (n > 8) { // pesquisar por ean
                    $('#tabelaProdutos tbody').empty();

                    $('#tabelaProdutos').DataTable({
                        "destroy": true,
                        "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                        "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados,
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


            }

        };

    });

    // Buscar dados Pesquisas
    $('#btn-buscar-prod').click(function() {

        
            var dados = $('#dados_pesquisa').val();
            var texto = dados.replace(/[^a-zA-Zs]/g, "");

            if (texto) { // Pesquisar por descrição

                $('#tabelaProdutos tbody').empty();

                $('#tabelaProdutos').DataTable({
                    "destroy": true,
                    "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                    "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=3&' + 'pesq=' + dados,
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


            } else {

                var n = $("#dados_pesquisa").val().length;

                if (n < 8) { // pesquisar por código
                    $('#tabelaProdutos tbody').empty();

                    $('#tabelaProdutos').DataTable({
                        "destroy": true,
                        "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                        "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=1&' + 'pesq=' + dados,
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

                if (n > 8) { // pesquisar por ean
                    $('#tabelaProdutos tbody').empty();

                    $('#tabelaProdutos').DataTable({
                        "destroy": true,
                        "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                        "ajax": BASE_URL + 'ajax/pesq_produtos/?tipo_pesq=2&' + 'pesq=' + dados,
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


            }

        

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

        $.ajax({
            url: BASE_URL + 'produtos/add',
            dataType: "json",
            type: 'POST',
            data: $('#form-add-prod').serialize(),
            success: function (data) {

                if (data[0]['prod_id'] > 0) {
                    $('#prod_id').val(data[0]['prod_id']);
                    $('#prod_cod_barra').val(data[0]['prod_cod_barra']);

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
        $('#qtde_atacado').val('99');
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

});

