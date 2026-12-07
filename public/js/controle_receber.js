$(document).ready(function () {

    var vvcliente = 0;
    var vvcontrato = 0;
    var chTipoPgto = 0;
    var aMoedaCtaReceber = [];

     $(document).on('click', '.btn-imprimir-cupom', function () {
        var pagina = $(this).data('pagina'); 
        var pg;
        var imprimir;

        var largura =600;
        var altura = 600;


        var esquerda = (window.screen.width - largura)/2;
        var topo = (window.screen.height - altura)/2;

        pg = window.open(pagina,'','height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print(); 
        pg = window.close();
    });


    $('#dados-tabela-fatura').on('click', '.btn-imprimir-carne', function () {
        var franquia = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();
        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();

        

        $url = BASE_URL + 'receber/imprimir_carne/?num_fat=' + fatura + '&franquia='+ franquia + '&tipo=PreImpresso ';
        
        window.open($url, '_blank');


    });

    $('#dados-tabela-fatura').on('click', '.btn-pgto-fatura', function () {
        var contrato = this.value;
        var parcela = 0;
        
        var url = window.location.href;

        // Cria um objeto URLSearchParams com a URL
        var params = new URLSearchParams(new URL(url).search);

        // Obtém o valor do parâmetro 'cliente_id'
        var cliente_id = params.get('cliente_id');
    
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_contrato',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_id: cliente_id,
                contrato: contrato,
                prestacao: parcela

            },
            success: function (data) {

                $('#tbl_parcelas tbody').empty();

                for (var i = 0; i < data.length; i++) {

                    var $tr = $("<tr class='linha_parcela' ></tr>");

                    var $tdSTATUS = $("<td style='width: 50px; display:none' class='status[]' name='status[]' value=" + data[i]['status'] + "></td>");
                    var $tdFATURA = $("<td style='width: 50px; text-align:right; color:" + data[i]['corlinha'] +"' class='num_fat[]' name='num_fat[]' value=" + data[i]['num_fat'] + "></td>");
                    var $tdCONTROLE = $("<td style='width: 50px; display:none' class='controle[]' name='controle[]' value=" + data[i]['controle'] + "></td>");
                    var $tdPARCELA = $("<td style='width: 5px; text-align:right; color:" + data[i]['corlinha'] + "' name='parcela[]' value=" + data[i]['parcela'] + ">"+ data[i]['parcela'] +"</td>");
                    var $tdVENCIMENTO = $("<td style='width: 100px; text-align:center; color:" + data[i]['corlinha'] + "' name='dt_vcto[]' value=" + data[i]['dt_vcto'] + "></td>");
                    var $tdVLR_PARCELA = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_parcela[]' value=" + parseFloat(data[i]['vlr_parcela']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdVLR_QUITADO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_quitado[]' value=" + parseFloat(data[i]['vlr_quitado']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdVLR_ABERTO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_aberto[]' value=" + parseFloat(data[i]['vlr_aberto']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdDIAS_ATRASO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' name='dias_atraso[]' value=" + data[i]['dias_atraso'] + "></td>");
                    var $tdJUROS = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_juros[]' value=" + parseFloat(data[i]['vlr_juros']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdVLR_PAGAR = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_pagar[]' value=" + parseFloat(data[i]['vlr_pagar']).toFixed(2).replace('.', ',') + " ></td>");

                    var $btnREMOVE = $("<td style='width: 120px; text-align: center;'> \
                                       <button type='button' title='Baixar Parcela' class='btn-baixar-parcela btn btn-sm btn-success'><i class='fas fa-cloud-download-alt'></i></button>\
                                       <button type='button' title='Imprimir Parcela' class='btn-imprimir-parcela btn btn-sm btn-dark'><i class='fas fa-print'></i></button>\
                                       <button type='button' title='Dados Pagamentos da Parcela' class='btn-desliquida-parcela btn btn-sm btn-warning'><i class='fas fa-undo'></i></button>\
                                       <button type='button' title='Alterar Dados da Parcela' class='btn-altera-parcela btn btn-sm btn-primary'><i class='fas fa-edit'></i></button>\
                                       <button type='button' title='Remover o parcela' class='btn-remove-parcela btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>\
                                       </td>");

                    $tdSTATUS.text(data[i]['status']);
                    $tdFATURA.text(data[i]['num_fat']);
                    $tdCONTROLE.text(data[i]['controle']);
                    $tdPARCELA.text(data[i]['parcela']);
                    $tdVENCIMENTO.text(data[i]['dt_vcto']);
                    $tdVLR_PARCELA.text(data[i]['vlr_parcela']);
                    $tdVLR_QUITADO.text(data[i]['vlr_quitado']);
                    $tdVLR_ABERTO.text(data[i]['vlr_aberto']);
                    $tdDIAS_ATRASO.text(data[i]['dias_atraso']);
                    $tdJUROS.text(data[i]['vlr_juros']);
                    $tdVLR_PAGAR.text(data[i]['vlr_pagar']);

                    $tr.append($tdSTATUS);
                    $tr.append($tdFATURA);
                    $tr.append($tdCONTROLE);
                    $tr.append($tdPARCELA);
                    $tr.append($tdVENCIMENTO);
                    $tr.append($tdVLR_PARCELA);
                    $tr.append($tdVLR_QUITADO);
                    $tr.append($tdVLR_ABERTO);
                    $tr.append($tdDIAS_ATRASO);
                    $tr.append($tdJUROS);
                    $tr.append($tdVLR_PAGAR);

                    $tr.append($btnREMOVE);

                    $("#tbl_parcelas tbody").append($tr);

                }


            },

        });

        $('#modalParcelasContrato').modal("show");


    });

    $('#dados_tbl_parcelas').on('click', '.btn-imprimir-parcela', function () {
        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();

        var parcela = $(this)
            .parent()
            .parent()
            .find(':nth-child(4)')
            .html();

        $url = BASE_URL + 'receber/imprimir_carne/' + fatura + '/' + parcela;
        
        window.open($url, '_blank');


    });

    
    $('#dados_tbl_parcelas').on('click', '.btn-altera-parcela', function () {
        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();
       
        var controle = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(3)') // Encontra o elemento do seletor
            .html();

        var parcela = $(this)
            .parent()
            .parent()
            .find(':nth-child(4)')
            .html();

        var cliente_id = $('#cliente_id').val();
            
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_contrato',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_id: cliente_id,
                contrato: fatura,
                prestacao: parcela
            },
            success: function (data) {

                
                $('#controle-parcela-alterar').val(controle);
                $('#altera_fat_numero').val(data[0]['num_fat']);
                $('#altera_parcela').val(data['0']['parcela']);
                $('#altera_vcto').val(data[0]['dt_vcto']);
                $('#altera_vlr_parcela').val(data[0]['vlr_parcela']);
                $('#altera_cliente').val(data[0]['vlr_parcela']);

                $('#modal_alterar_parcela').modal('show');


            }
        });



    });

    $('#dados_tbl_parcelas').on('click', '.btn-remove-parcela', function () {
        var controle = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(3)') // Encontra o elemento do seletor
            .html();

        $.ajax({
            url: BASE_URL + 'receber/del_parcela',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {

                console.log(data);

                if (data[0]['status'] == '401') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Você não tem permissão para Apagar Parcelas deste contrato! Acesso Negado.',
                    });
                };
                if (data[0]['status'] == '402') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não é Possivel remover parcelas com registros de recebimentos parciais!',
                    });


                };
                if (data[0]['status'] == '200') {


                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Tudo Certo!',
                        html: 'Parcela foi removida com Sucesso!',
                    });


                    $(this).parent().parent().remove();

                };

            },

        });


    });

    $('#dados_tbl_parcelas').on('click', '.btn-desliquida-parcela', function () {
        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();

        var parcela = $(this)
            .parent()
            .parent()
            .find(':nth-child(4)')
            .html();

        let cliente_id = $('#cliente_id').val();


        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_contrato_baixados',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_id: cliente_id,
                contrato: fatura,
                prestacao: parcela

            },
            success: function (data) {

                console.log(data);

                $('#desliq_cliente_id').val(data[0]['cliente_id']);
                $('#desliq-contrato').val(data[0]['num_fat']);
                $('#desliq-parcela').val(data[0]['parcela']);
                $('#desliq-dt_vcto').val(data[0]['dt_vcto']);
                $('#desliq-vlr_parcela').val(data[0]['vlr_parcela']);
                $('#desliq-total_recebido').val(data[0]['vlr_quitado']);



                $('#tbl_parcelas_desliq tbody').empty();

                for (var i = 0; i < data.length; i++) {

                    var $tr = $("<tr class='linha_parcela' ></tr>");

                    var $tdFATURA = $("<td style='width: 50px; display:none' class='num_fat[]' name='num_fat[]' value=" + data[i]['num_fat'] + "></td>");
                    var $tdCONTROLE = $("<td style='width: 50px; display:none' class='controle[]' name='controle[]' value=" + data[i]['controle'] + "></td>");
                    var $tdDT_PGTO = $("<td style='width: 10%; text-align:center; color:" + data[i]['corlinha'] + "' name='dt_pgto[]' value=" + data[i]['dt_pgto'] + "></td>");
                    var $tdDIAS_ATRASO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' name='dias_atraso[]' value=" + data[i]['dias_atraso'] + "></td>");
                    var $tdJUROS = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='juros_rec[]' value=" + parseFloat(data[i]['juros_rec']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdVLR_QUITADO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_quitado[]' value=" + parseFloat(data[i]['vlr_quitado']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdOPERADOR = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' name='operador[]' value=" + data[i]['operador'] + " ></td>");

                    var $btnREMOVE = $("<td style='width: 50px; text-align: center;'> \
                                          <button title='Remover o parcela' class='btn-delisquida-parcela btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>\
                                          </td>");

                    $tdFATURA.text(data[i]['num_fat']);
                    $tdCONTROLE.text(data[i]['controle']);
                    $tdDT_PGTO.text(data[i]['dt_pgto']);
                    $tdDIAS_ATRASO.text(data[i]['dias_atraso']);
                    $tdJUROS.text(data[i]['juros_rec']);
                    $tdVLR_QUITADO.text(data[i]['vlr_quitado']);
                    $tdOPERADOR.text(data[i]['operador']);

                    $tr.append($tdFATURA);
                    $tr.append($tdCONTROLE);
                    $tr.append($tdDT_PGTO);
                    $tr.append($tdDIAS_ATRASO);
                    $tr.append($tdJUROS);
                    $tr.append($tdVLR_QUITADO);
                    $tr.append($tdOPERADOR);

                    $tr.append($btnREMOVE);

                    $("#tbl_parcelas_desliq tbody").append($tr);

                }


            },

        });


        $('#modal_desliquida_parcela').modal('show');

    });

    $('#dados_tbl_parcelas').on('click', '.btn-baixar-parcela', function () {

       chTipoPgto = 0;


        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();

        var parcela = $(this)
            .parent()
            .parent()
            .find(':nth-child(4)')
            .html();
 
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_contrato',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_id: $('#cliente_id').val(),
                contrato: fatura,
                prestacao: parcela
            },
            success: function (data) {

                console.log(data); 

                if (data[0]['status'] == 'pago') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não foi possivel Baixar Parcela ja quitada!',
                    });
                    return false;
                } else {

                    $('#controle-baixa').val(data[0]['controle']);
                    $('#baixa_fat_numero').val(data[0]['num_fat']);
                    $('#baixa_parcela').val(data[0]['parcela']);
                    $('#baixa_vcto').val(data[0]['dt_vcto']);
                    $('#baixa_vlr_parcela').val(data[0]['vlr_parcela']);
                    $('#baixa_atrazo').val(data[0]['dias_atraso']);
                    $('#baixa_juros').val(data[0]['vlr_juros']);
                    $('#baixa_total_receb').val(data[0]['vlr_quitado']);
                    $('#baixa_total_aberto').val(data[0]['vlr_aberto']);
                    $('#baixa_vlr_pagar').val(data[0]['vlr_pagar']);
                    $('#baixa_juros_cobrar').val(data[0]['vlr_juros']);
                    $('#baixa_total_quit').val(data[0]['vlr_pagar']);


                }


            },

        });

        $('#modal_baixar_parcela').modal('show');

    });

    $('#imprimir_extrato_baixas_parcelas').click(function () {

        let fatura = $('#desliq-contrato').val();
        let parcela = $('#desliq-parcela').val();
        let cliente_id = $('#desliq_cliente_id').val();


        $url = BASE_URL + 'receber/imprimir_extrato_pgto_parcela?contrato=' + fatura + '&cliente_id=' + cliente_id + '&parcela=' + parcela;
        window.open($url, '_blank');

    });

    $('#btn-imprimir-extrato-parcelas').click(function () {

        let fatura = vvcontrato;
        let cliente_id = vvcliente;


        $url = BASE_URL + 'receber/imprimir_extrato_parcelas?contrato=' + fatura + '&cliente_id=' + cliente_id;
        window.open($url, '_blank');

    });


    $('#dados_tbl_parcelas_desliq').on('click', '.btn-delisquida-parcela', function () {
        var controle = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();

        $.ajax({
            url: BASE_URL + 'receber/desliquidar_parcela',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {

                $('#tbl_parcelas_desliq tbody').empty();


                if (data[0]['status'] == '401') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não foi possivel Desliquidar Parcela! Acesso Negado.',
                    });
                } else {


                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Tudo Certo!',
                        html: 'Parcela foi desliquidada com Sucesso!',
                    });


                    $(this).parent().parent().remove();

                };

            },

        });

        $('#modal_desliquida_parcela').modal('hide');

    });


    $('#d_tbl_parcelasReceberDashboarda').on('click', '.btn-imprimir-parcela', function () {
        var fatura = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(2)') // Encontra o elemento do seletor
            .html();
    
        var parcela = $(this)
            .parent()
            .parent()
            .find(':nth-child(4)')
            .html();
    
        $url = BASE_URL + 'receber/imprimir_carne/' + fatura + '/' + parcela;
        
        window.open($url, '_blank');
    
    
    });
    
    
    $('#d_tbl_parcelasReceberDashboarda').on('click', '.btn-altera-parcela', function () {
        var controle = this.value;
            
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_controle',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {
    
                
                $('#controle-parcela-alterar').val(controle);
                $('#altera_fat_numero').val(data['num_fat']);
                $('#altera_parcela').val(data['parcela']);
                $('#altera_vcto').val(data['dt_vcto']);
                $('#altera_vlr_parcela').val(data['vlr_parcela']);
                $('#altera_cliente').val(data['vlr_parcela']);
    
                $('#modal_alterar_parcela').modal('show');
    
    
            }
        });
    
    
    
    });
    
    $('#d_tbl_parcelasReceberDashboarda').on('click', '.btn-remove-parcela', function () {
        var controle = this.value;
    
        $.ajax({
            url: BASE_URL + 'receber/del_parcela',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {
    
                if (data[0]['status'] == '401') {
    
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Você não tem permissão para Apagar Parcelas deste contrato! Acesso Negado.',
                    });
                };
                if (data[0]['status'] == '402') {
    
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não é Possivel remover parcelas com registros de recebimentos parciais!',
                    });
    
    
                };
                if (data[0]['status'] == '200') {
    
    
                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Tudo Certo!',
                        html: 'Parcela foi removida com Sucesso!',
                    });
    
                    parcelasCliente(1);
    
                };
    
            },
    
        });
    
    
    });
    
    $('#d_tbl_parcelasReceberDashboarda').on('click', '.btn-desliquida-parcela', function () {
        var controle = this.value;
    
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_baixados_controle',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {
    
                $('#desliq_cliente_id').val(data[0]['cliente_id']);
                $('#desliq-contrato').val(data[0]['num_fat']);
                $('#desliq-parcela').val(data[0]['parcela']);
                $('#desliq-dt_vcto').val(data[0]['dt_vcto']);
                $('#desliq-vlr_parcela').val(data[0]['vlr_parcela']);
                $('#desliq-total_recebido').val(data[0]['vlr_quitado']);
    
    
    
                $('#tbl_parcelas_desliq tbody').empty();
    
                for (var i = 0; i < data.length; i++) {
    
                    var $tr = $("<tr class='linha_parcela' ></tr>");
    
                    var $tdFATURA = $("<td style='width: 50px; display:none' class='num_fat[]' name='num_fat[]' value=" + data[i]['num_fat'] + "></td>");
                    var $tdCONTROLE = $("<td style='width: 50px; display:none' class='controle[]' name='controle[]' value=" + data[i]['controle'] + "></td>");
                    var $tdDT_PGTO = $("<td style='width: 10%; text-align:center; color:" + data[i]['corlinha'] + "' name='dt_pgto[]' value=" + data[i]['dt_pgto'] + "></td>");
                    var $tdDIAS_ATRASO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' name='dias_atraso[]' value=" + data[i]['dias_atraso'] + "></td>");
                    var $tdJUROS = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='juros_rec[]' value=" + parseFloat(data[i]['juros_rec']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdVLR_QUITADO = $("<td style='width: 100px; text-align: right; color:" + data[i]['corlinha'] + "' class='money2' name='vlr_quitado[]' value=" + parseFloat(data[i]['vlr_quitado']).toFixed(2).replace('.', ',') + " ></td>");
                    var $tdOPERADOR = $("<td style='width: 50px; text-align: right; color:" + data[i]['corlinha'] + "' name='operador[]' value=" + data[i]['operador'] + " ></td>");
    
                    var $btnREMOVE = $("<td style='width: 50px; text-align: center;'> \
                                          <button title='Remover o parcela' class='btn-delisquida-parcela btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>\
                                          </td>");
    
                    $tdFATURA.text(data[i]['num_fat']);
                    $tdCONTROLE.text(data[i]['controle']);
                    $tdDT_PGTO.text(data[i]['dt_pgto']);
                    $tdDIAS_ATRASO.text(data[i]['dias_atraso']);
                    $tdJUROS.text(data[i]['juros_rec']);
                    $tdVLR_QUITADO.text(data[i]['vlr_quitado']);
                    $tdOPERADOR.text(data[i]['operador']);
    
                    $tr.append($tdFATURA);
                    $tr.append($tdCONTROLE);
                    $tr.append($tdDT_PGTO);
                    $tr.append($tdDIAS_ATRASO);
                    $tr.append($tdJUROS);
                    $tr.append($tdVLR_QUITADO);
                    $tr.append($tdOPERADOR);
    
                    $tr.append($btnREMOVE);
    
                    $("#tbl_parcelas_desliq tbody").append($tr);
    
                }
    
    
            },
    
        });
    
    
        $('#modal_desliquida_parcela').modal('show');
    
    });
    
    $('#d_tbl_parcelasReceberDashboarda').on('click', '.btn-baixar-parcela', function () {
    
      
    
      var controle = this.value;
    
        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_controle',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {
    
                if (data['status'] == 'pago') {
    
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não foi possivel Baixar Parcela ja quitada!',
                    });
                    return false;
                } else {
    
                    $('#controle-baixa').val(data['controle']);
                    $('#baixa_fat_numero').val(data['num_fat']);
                    $('#baixa_parcela').val(data['parcela']);
                    $('#baixa_vcto').val(data['dt_vcto']);
                    $('#baixa_vlr_parcela').val(data['vlr_parcela']);
                    $('#baixa_atrazo').val(data['dias_atraso']);
                    $('#baixa_juros').val(data['vlr_juros']);
                    $('#baixa_total_receb').val(data['vlr_quitado']);
                    $('#baixa_total_aberto').val(data['vlr_aberto']);
                    $('#baixa_vlr_pagar').val(data['vlr_pagar']);
                    $('#baixa_juros_cobrar').val(data['vlr_juros']);
                    $('#baixa_total_quit').val(data['vlr_pagar']);
    
    
                }
    
    
            },
    
        });

        $('#tabela_recibo_pgto_ctaReceber tbody').empty();

        aMoedaCtaReceber = [];
    
        $('#modal_baixar_parcela').modal('show');
    
    });

    $('#d_tbl_parcelas').on('click', '.btn-baixar-parcela', function () {
    
      
    
      var controle = this.value;
    
      alert(controle);
      return false;

        $.ajax({
            url: BASE_URL + 'receber/busca_parcelas_controle',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (data) {
    
                if (data['status'] == 'pago') {
    
                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Não foi possivel Baixar Parcela ja quitada!',
                    });
                    return false;
                } else {
    
                    $('#controle-baixa').val(data['controle']);
                    $('#baixa_fat_numero').val(data['num_fat']);
                    $('#baixa_parcela').val(data['parcela']);
                    $('#baixa_vcto').val(data['dt_vcto']);
                    $('#baixa_vlr_parcela').val(data['vlr_parcela']);
                    $('#baixa_atrazo').val(data['dias_atraso']);
                    $('#baixa_juros').val(data['vlr_juros']);
                    $('#baixa_total_receb').val(data['vlr_quitado']);
                    $('#baixa_total_aberto').val(data['vlr_aberto']);
                    $('#baixa_vlr_pagar').val(data['vlr_pagar']);
                    $('#baixa_juros_cobrar').val(data['vlr_juros']);
                    $('#baixa_total_quit').val(data['vlr_pagar']);
    
    
                }
    
    
            },
    
        });

        $('#tabela_recibo_pgto_ctaReceber tbody').empty();

        aMoedaCtaReceber = [];
    
        $('#modal_baixar_parcela').modal('show');
    
    });
    
    $('#dados-recibo_pgto_ctaReceber').on('click', '.btn-remove-pgto-recibo', function () {

        var linha = $(this).closest('tr');
        var celula = linha.find('.chave_pgto').text();

        remover_PGTO(aMoedaCtaReceber, celula);

        $(this).parent().parent().remove();

        console.log(aMoedaCtaReceber);


    });


    $('#add_pgto_ctaReceber').click(function () {

      

        $('#tabela_recibo_pgto_ctaReceber tbody').empty();
        $('#div_pgto').show();


        chTipoPgto++

        aMoedaCtaReceber.push({
            chave_pgto: chTipoPgto,
            tipo_pgto: $('#tipo_pgto option:selected').val(),
            complemento_pgto: $('#complemento_pgto').val(),
            vlr_pgto: $('#vlr_pgto').val()
        });
        
        console.log(aMoedaCtaReceber)

        $('#vlr_pgto').val('');
        $('#complemento_pgto').val('');


        for (var i = 0; i < aMoedaCtaReceber.length; i++) {

            var $tr = $("<tr></tr>");

            var $tdChave_Pgto = $("<td style='display:none; font-size:14px; font-weight: bold; color:black' class='chave_pgto' name='chave_pgto[]' value=" + aMoedaCtaReceber[i]['chave_pgto'] + " ></td>");
            var $tdTipo_Pgto  = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_pgto' name='tipo_pgto[]' value=" + aMoedaCtaReceber[i]['tipo_pgto'] + " >" + aMoedaCtaReceber[i]['tipo_pgto'] + "</td>");
            var $tdComplemento_Pgto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='complemento_pgto' name='complemento_pgto[]' data-name=" + aMoedaCtaReceber[i]['complemento_pgto'] + "></td>");
            var $tdVlr_Pgto = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='vlr_pgto' name='vlr_pgto[]' value=" + parseFloat(aMoedaCtaReceber[i]['vlr_pgto']).toFixed(2) + "></td>");
            var $btnREMOVE  = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-pgto-recibo btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

            $tdChave_Pgto.text(aMoedaCtaReceber[i]['chave_pgto']);
            $tdTipo_Pgto.text(aMoedaCtaReceber[i]['tipo_pgto']);
            $tdComplemento_Pgto.text(aMoedaCtaReceber[i]['complemento_pgto']);
            $tdVlr_Pgto.text(aMoedaCtaReceber[i]['vlr_pgto']);

            $tr.append($tdChave_Pgto);
            $tr.append($tdTipo_Pgto);
            $tr.append($tdComplemento_Pgto);
            $tr.append($tdVlr_Pgto);
            $tr.append($btnREMOVE);

            $("#dados-recibo_pgto_ctaReceber").append($tr);
        }

    });
    

    $('#enviar_frm_baixa_parcela').click(function(){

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
        
        
        if ($("#opcao1").is(":visible") && $("#opcao2").is(":visible")) {
                
                console.log("Ambos os radios estão visíveis.");
                
                
                if ($("input[name='opcao']:checked").length > 0) {
                    console.log("você está usando tipo de Marcação.");
                } else {
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">Selecione Quitar Parcela ou Haver Parcela!</strong>',
                        });
                
                        return false;
                }
                
        }
    
        var soma_array_ccx = 0;
        soma_array_ccx = aMoedaCtaReceber.reduce((prevVal, elem) => prevVal + parseFloat(elem.vlr_pgto), 0);
    
        var total_baixar = $('#baixa_total_quit').val();
    
    /*
        if (soma_array_ccx < parseFloat(total_baixar)) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">O Valor Adicionado ao Meio de Pagamento é inferior ao Valor da Baixa</strong>',
            });
    
            return false;
        }
    */
        $('#dados_pgto').empty();
    
        for (var i = 0; i < aMoedaCtaReceber.length; i++) {
    
            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + aMoedaCtaReceber[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + aMoedaCtaReceber[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + aMoedaCtaReceber[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';
    
            $('#dados_pgto').append(dados_pgto);
        };
    
    
        $('#frm-baixar').submit();
    
      });
    


    $('#frm-baixar').submit(function (e) {

        e.preventDefault();

        var controle = $('#controle-baixa').val();

        $.ajax({
            url: BASE_URL + 'Receber/baixar_parcela/' + controle,
            dataType: "json",
            type: 'POST',
            data: $('#frm-baixar').serialize(),
            success: function (data) {


                console.log(data);
                
                if (data[0]['status'] == '200') {
/*
                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Sucesso!',
                        html: 'Parcela Baixado com Sucesso!',
                    });
*/
                    $('#modal_baixar_parcela').modal('hide');

                    imprimirReciboCR(data[0]['controle'],'termica');

                } else {

                    if (data[0]['status'] == '501') {

                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Erro!',
                            html: 'Parcela anterior está em aberto. Proibido Intercalar Pagamentos!',
                        });
                    };
                    if (data[0]['status'] == '401') {

                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Erro!',
                            html: 'Não foi possivel Baixar Parcela! Acesso Negado.',
                        });
                    };




                }


            }

        });

    });
  
    $('#frm-alterar-parcela').submit(function (e) {

        e.preventDefault();

        $.ajax({
            url: BASE_URL + 'Receber/altera_parcela_contrato',
            dataType: "json",
            type: 'POST',
            data: $('#frm-alterar-parcela').serialize(),
            success: function (data) {

                if (data[0]['status'] == '202') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Esta parcela contém registros de pagamento, não sendo possivel alterar! Acesso Negado.',
                    });
                };
                
                if (data[0]['status'] == '400') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Parcela não localizada! Acesso Negado.',
                    });
                };
                if (data[0]['status'] == '403') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Erro!',
                        html: 'Usuário sem permissão! Acesso Negado.',
                    });
                };
                if (data[0]['status'] == '200') {

                    $('#modal_alterar_parcela').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Sucesso!',
                        html: 'Parcela Alterada com Sucesso!',
                    });
                };

            }

        });

    });


   
  function parcelasCliente(vtipo){

    var url = window.location.href;

    // Cria um objeto URLSearchParams com a URL
    var params = new URLSearchParams(new URL(url).search);

    // Obtém o valor do parâmetro 'cliente_id'
    var cliente_id = params.get('cliente_id');

    $('#tbl_parcelasReceberDashboarda tbody').empty();



    $('#tbl_parcelasReceberDashboarda').DataTable({
      "destroy": true,
      "ajax": BASE_URL + 'receber/busca_parcelas_cliente?tipo='+vtipo+'&cliente_id='+cliente_id,
      "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
      "columns":[
      {"data":"num_fat",
          createdCell: function (td, cellData, rowData, row, col) {

            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
            }

            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"parcela",
          createdCell: function (td, cellData, rowData, row, col) {
             
            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'green'); // Ou qualquer cor desejada
            }
            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"dt_vcto",
          createdCell: function (td, cellData, rowData, row, col) {
              
            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'green'); // Ou qualquer cor desejada
            }
            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"vlr_parcela",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"vlr_quitado",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"vlr_aberto",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"dias_atraso",
        createdCell: function (td, cellData, rowData, row, col) {
          $(td).css('text-align', 'center');
           
          if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
            $(td).css('color', 'green'); // Ou qualquer cor desejada
          }
          if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
            $(td).css('color', 'red'); // Ou qualquer cor desejada
          }
        },
      },
      {"data":"vlr_juros",
      
        createdCell: function (td, cellData, rowData, row, col) {
                $(td).css('text-align', 'right');
            
                if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'red'); // Ou qualquer cor desejada
                }
            
        },
      },
      {"data":"vlr_pagar",
      
        createdCell: function (td, cellData, rowData, row, col) {
                $(td).css('text-align', 'right');
            
                if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'red'); // Ou qualquer cor desejada
                }
            
        },
      },
      {"data":"acoes"}
      ],
      "deferRender":true,
      "responsive":true,
      "ordering": false,
      "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
    });

  };

  function imprimirReciboCR(controle,tipodoc){

        var pagina = BASE_URL + 'cpr/reciboquitacao/?controle='+controle+'&tipoimpressao='+ tipodoc; 
        var pg;
        var imprimir;

        var largura =600;
        var altura = 600;


        var esquerda = (window.screen.width - largura)/2;
        var topo = (window.screen.height - altura)/2;

        pg = window.open(pagina,'','height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print(); 
       // pg = window.close();

    }


    
    function remover_PGTO(array, chave) {
        var result = array.filter(function (el) {
            return el.chave_pgto == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }

    }



});