$(document).ready(function () {

    var total_pagar = 0;
    var total_dinheiro = 0;
    var total_pix = 0;
    var total_debito = 0;
    var total_credito = 0;
    var total_convenio = 0;
    var total_atendimento = 0;
    var total_sangria_vendedor = 0;

    // variaveis do caixa
    var chTipoPgto = 0;
    var chTipoSangria = 0;
    var array_ccx = [];
    var array_sangria = [];
    var array_vendas_canceladas = [];
    var moeda_geral = '';
    $('#div_pgto').hide();
    $('#div_sangria').hide();


    $("#custo").hide();
   
    
    $('#pnl-total-cancelada').show();
    $('#pnl-tabela-cancelada').hide();

    $(document).on('click', '.btn-imprimir-cupom', function () {

        imprimirRecibo(this.value,'A4');

    });
    
    $(document).on('click', '.btnImprimirReciboCCx', function () {

        imprimirRecibo(this.value,'termica');


    });
    


    $('#btn-despesas').click(function () {

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesq = '?periodo=0';
        } else {
            urlPesq = '?periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_inicial').val();
        }


        $.ajax({
            url: BASE_URL + 'cpr/listagem_despesas/' + urlPesq,
            dataType: "json",
            type: 'GET',
            success: function (data) {


                console.log(data);

                total_pagar = 0;
                total_dinheiro = 0;
                total_pix = 0;
                total_debito = 0;
                total_credito = 0;

                $('#tabela_centro_custo-listagem tbody').empty();


                for (var i = 0; i < data.length; i++) {

                    total_pagar += parseFloat(data[i]['valor']);
                    total_dinheiro += parseFloat(data[i]['dinheiro']);
                    total_pix += parseFloat(data[i]['pix']);
                    total_cartao += parseFloat(data[i]['cartao']);

                    var $tr = $("<tr class='linhadespesas'></tr>");

                    var $tdcontrole = $("<td style='width:1px; display:none' class='controle_despesas' name='controle_despesas[]'></td>");
                    var $tdObs = $("<td style='width:250px; font-size:large' class='obs_desp' name='obs_desp[]'></td>");
                    var $tdDesp_vlr = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='despesa_vlr' name='custo_vlr[]'></td>");
                    var $tdDesp_dinheiro = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_dinheiro' name='custo_vlr_dinheiro[]'></td>");
                    var $tdDesp_pix = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_pix' name='custo_vlr_pix[]'></td>");
                    var $tdDesp_cartao = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_cartao' name='custo_vlr_cartao[]'></td>");
                    var $tdDesp_Btn = $("<td style='width: 50px; text-align:center'><button title='Apagar Despesa' class='btn-remover-despesa btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

                    $tdcontrole.text(data[i]['controle']);
                    $tdObs.text(data[i]['obs']);
                    $tdDesp_vlr.text(parseFloat(data[i]['valor']).toFixed(2));
                    $tdDesp_dinheiro.text(parseFloat(data[i]['dinheiro']).toFixed(2));
                    $tdDesp_pix.text(parseFloat(data[i]['pix']).toFixed(2));
                    $tdDesp_cartao.text(parseFloat(data[i]['cartao']).toFixed(2));

                    $tr.append($tdcontrole);
                    $tr.append($tdObs);
                    $tr.append($tdDesp_vlr);
                    $tr.append($tdDesp_dinheiro);
                    $tr.append($tdDesp_pix);
                    $tr.append($tdDesp_cartao);
                    $tr.append($tdDesp_Btn);

                    $("#dados-tabela-centro-custo-listagem").append($tr);

                }


                //totais despesas
                $('#total-despesas-listagem tbody').empty();

                var $tr = $("<tr class='totais_linhadespesas'></tr>");

                var $tdtotais_controle = $("<td style='width:1px; display:none' class='totais_controle_despesas' name='totais_controle_despesas[]'></td>");
                var $tdtotais_Obs = $("<td style='width:250px; font-size:large; background-color: #009999; color: #009999;  font-size: 14px;' class='totais_obs_desp' name='totais_obs_desp[]'></td>");
                var $tdtotais_Desp_vlr = $("<td style='width: 100px; background-color: #009999; color: #fffafa;  font-size: 14px; font-weight: bold; text-align:right' class='totais_despesa_vlr' name='totais_custo_vlr[]'></td>");
                var $tdtotais_Desp_dinheiro = $("<td style='width: 100px; background-color: #009999; color: #fffafa;  font-size: 14px; font-weight: bold; text-align:right' class='totais_custo_vlr_dinheiro' name='totais_custo_vlr_dinheiro[]'></td>");
                var $tdtotais_Desp_pix = $("<td style='width: 100px; background-color: #009999; color: #fffafa;  font-size: 14px; font-weight: bold; text-align:right' class='totais_custo_vlr_pix' name='totais_custo_vlr_pix[]'></td>");
                var $tdtotais_Desp_cartao = $("<td style='width: 100px; background-color: #009999; color: #fffafa;  font-size: 14px; font-weight: bold; text-align:right' class='totais_custo_vlr_credito' name='custo_vlr_cartao[]'></td>");
                var $tdtotais_btn = $("<td style='width: 50px; background-color: #009999; color: #009999;  font-size: 14px; font-weight: bold; text-align:right' class='totais_custo_vlr_credito' name='custo_vlr_credito[]'></td>");

                $tdtotais_controle.text('0');
                $tdtotais_Obs.text("Teste");
                $tdtotais_Desp_vlr.text(parseFloat(total_pagar).toFixed(2));
                $tdtotais_Desp_dinheiro.text(parseFloat(total_dinheiro).toFixed(2));
                $tdtotais_Desp_pix.text(parseFloat(total_pix).toFixed(2));
                $tdtotais_Desp_cartao.text(parseFloat(total_cartao).toFixed(2));
                $tdtotais_btn.text('0');

                $tr.append($tdtotais_controle);
                $tr.append($tdtotais_Obs);
                $tr.append($tdtotais_Desp_vlr);
                $tr.append($tdtotais_Desp_dinheiro);
                $tr.append($tdtotais_Desp_pix);
                $tr.append($tdtotais_Desp_cartao);
                $tr.append($tdtotais_btn);

                $("#dados-total-despesas-listagem").append($tr);





            }
        });

        $('#modalDespesas-listagem').modal('show');

    });

    $('#despesas').click(function () {

        var despesas = 0;
        var receitas = 0;

        if ($("#despesas").is(':checked')) { despesas = 1 } else { despesas = 0; }
        if ($("#receitas").is(':checked')) { receitas = 1 } else { receitas = 0; }

        if (receitas == '0' && despesas == '1') {
            $("#custo").show();
        } else {
            $("#custo").hide();
            $('#custo_id').val('0');
        }

    });

    $('#receitas').click(function () {

        var despesas = 0;
        var receitas = 0;

        if ($("#despesas").is(':checked')) { despesas = 1 } else { despesas = 0; }
        if ($("#receitas").is(':checked')) { receitas = 1 } else { receitas = 0; }

        if (receitas == '0' && despesas == '1') {
            $("#custo").show();
        } else {
            $("#custo").hide();
        }

    });
    
    $('#btn-reciboAvulso').click(function(){
        
        
         array_ccx = [];
         $('#tabela_recibo_pgto tbody').empty();
         
         $("#reciboAvulso")[0].reset();
         
         $('#div_pgto').show();
        
    })

    $('#btn-ver-duplicatas').click(function(){


        $('#modalListagemCtaRecebidas').modal('show');


        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesq = '?periodo=0';
        } else {
            urlPesq = '?periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();
        }


        $('#tblDuplicatasRecebidas').DataTable({
            "destroy": true,
            "ajax": BASE_URL + "cpr/listagem_receber_recebidas_dataTable/" + urlPesq,
            "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
            "columns":[
                {"data":"cliente_nome",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'left');
                        $(td).css('width', '40%');
                     },
                },
                {"data":"vlr_quitado",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('width', '10%');
                     },
                }, 
                {"data":"dinheiro",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('width', '10%');
                     },
                }, 
                {"data":"cartao",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('width', '10%');
                     },
                }, 
                {"data":"pix",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('width', '10%');
                     },
                }, 
                {"data":"operador",
                createdCell: function (td, cellData, rowData, row, col) {
                   $(td).css('text-align', 'left');
                   $(td).css('width', '20%');
                },
           },
             
            ],
            "filter": true,
            "paging": true,
            "info": true,
            "deferRender":true,
            "responsive":true,
            "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
         });
      
    });

    $('#btn-ver-cta-cancelada').click(function(){


        $('#tbl-prod-nfe tbody').empty();

        var a = [];
        $.each(array_vendas_canceladas, function (index, data) {
            a.push([
                data.vendedor_nome,
                data.qtde,
                data.total_pagar,
                data.dinheiro,
                data.pix,
                data.cartao,
                data.duplicata,
            ]);
        });

        $('#modalVendasCanceladas').modal('show');

        $('#tblVendasCanceladas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            data: a,
            columns: [
                {
                    title: "Vendedor/CCx",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('color', 'red');
                    }
                
                },
                {
                    title: "Qtde",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('color', 'red');
                    }
                },
                {
                    title: "Total",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'center');
                        $(td).css('color', 'red');
                    }
                },
                {
                    title: "Dinheiro",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('color', 'red');
                    }
                },
                {
                    title: "Pix",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('color', 'red');
                    }
                },
                {
                    title: "Cartão",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('color', 'red');
                    }
                },
                {
                    title: "Duplicata",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                        $(td).css('color', 'red');
                    }
                },
              
            ],

        });

    });

    
    $('#btn-modalSangria').click(function(){
        $('#tabela_sangria tbody').empty();
        $("#frmAddSangria")[0].reset(); 
    });

    $('#btn-buscar').click(function () {

        $('#tabela_receitas_vendedores tbody').empty();
        $('#tblVendasCanceladas tbody').empty();
        $('#tabela_moedas tbody').empty();
        $('#total-tabela_receitas_vendedores tbody').empty();
        $('#tabela_centro_custo tbody').empty();
        $('#tabela_centro_custo-detalhes tbody').empty();
        $('#tabela_contas_recebidas tbody').empty();
        $('#tblDuplicatasRecebidas tbody').empty();
        $('#tbl-sangriasCCx tbody').empty();
        $('#tbl-sangriasVendedor tbody').empty();
        $('#tabela_vendas tbody').empty();

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesq = '?tipo=consulta&periodo=0';
        } else {
            urlPesq = '?tipo=consulta&periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();
        }

        $.ajax({
            url: BASE_URL + 'cpr/dadosccx/' + urlPesq,
            dataType: "json",
            type: 'POST',
            success: function (data) {
         
                if (data['vendedores'].length > -1) {

                    $('#operadoresCaixa').empty();

                    for (var i = 0; i < data['vendedores'].length; i++) {
         
                        // Create the accordion item dynamically
                        var accordionItem = $('<div class="accordion-item"></div>');
                        
                        var header = $('<h2 class="accordion-header"></h2>');
                        var button = $('<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-'+data['vendedores'][i]['vendedor_id']+'" aria-expanded="true" aria-controls="collapseOne">'+data['vendedores'][i]['vendedor_nome']+'</button>');
                        header.append(button);
                        
                        var collapse = $('<div id="collapse-'+data['vendedores'][i]['vendedor_id']+'" class="accordion-collapse collapse" data-bs-parent="#accordionExample"></div>');
                        var body = $('<div class="accordion-body"></div>');
                        
                        var row1 = $('<div class="row justify-content-center"></div>');
                        var btnVendas = $('<button type="button" id="btn-vendas-view" class="btn btn-sm btn-success col-6 btn-vendas-view"><strong style="font-size: 14px;" value="'+data['vendedores'][i]['vendedor_id']+'">Listagem de Vendas</strong></button>');
                        var btnSangrias = $('<button type="button" id="btn-sangrias-vendedor-view" class="btn btn-sm btn-warning col-6 btn-sangrias-vendedor-view"><strong style="font-size: 14px;" value="'+data['vendedores'][i]['vendedor_id']+'">Listagem de Sangrias</strong></button>');
                      
                      
                       // Add onclick event to btnVendas
                        btnVendas.on('click', function () {
                            var vendedorId = $(this).find('strong').attr('value');

                            buscarVendasVendedor(vendedorId,''); 

                          
                        });
                    
                        // Add onclick event to btnSangrias
                        btnSangrias.on('click', function () {
                            var vendedorId = $(this).find('strong').attr('value');

                            buscarSangriasVendedor(vendedorId); 

                            $('#modalSangrias-Vendedor').modal('show');

                        });


                      
                      
                        row1.append(btnVendas).append(btnSangrias);
                        
                        var row2 = $('<div class="row"></div>');
                        var col1 = $('<div class="col-lg-6"></div>');
                        var ul1 = $('<ul></ul>');
                        ul1.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['qtde']+'" style="width:100px; text-align:center; font-weight: bold;"/> Qtde</li>');
                        ul1.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['total_pagar']+'" style="width:100px; text-align:right; font-weight: bold;"/> Total</li>');
                        ul1.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['dinheiro']+'"style="width:100px; text-align:right; font-weight: bold;"/> Dinheiro</li>');
                        ul1.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['cartao']+'" style="width:100px; text-align:right; font-weight: bold;"/>Cartao</li>');
                        col1.append(ul1);
                        
                        var col2 = $('<div class="col-lg-6"></div>');
                        var ul2 = $('<ul></ul>');
                        ul2.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['pix']+'" style="width:100px; text-align:right; font-weight: bold;"/> Pix</li>');
                        ul2.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['duplicata']+'" style="width:100px; text-align:right; font-weight: bold;"/> Duplicatas</li>');
                        ul2.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['sangria']+'" style="width:100px; text-align:right; font-weight: bold;"/> Sangrias</li>');

                        if(data['vendedores'][i]['saldo'] >= 0 ){
                            ul2.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['saldo']+'" style="width:100px; text-align:right; font-weight: bold; color:green"/> Saldo</li>');
                        } else {
                            ul2.append('<li class="p-1"><input type="text" value="'+data['vendedores'][i]['saldo']+'" style="width:100px; text-align:right; font-weight: bold; color:red"/> Saldo</li>');
                        }

                        col2.append(ul2);
                        
                        row2.append(col1).append(col2);
                        
                        body.append(row1).append(row2);
                        collapse.append(body);
                        accordionItem.append(header).append(collapse);
                        
                        // Append the accordion item to the accordion container
                        $('#operadoresCaixa').append(accordionItem);

                    };

                    $('#edtTotalQtde').val(data['totaisVendedores']['qtde']);
                    $('#edtTotalVendas').val(data['totaisVendedores']['totalpagar']);
                    $('#edtTotalDinheiro').val(data['totaisVendedores']['dinheiro']);
                    $('#edtTotalPix').val(data['totaisVendedores']['pix']);
                    $('#edtTotalCartao').val(data['totaisVendedores']['cartao']);
                    $('#edtTotalDuplicata').val(data['totaisVendedores']['duplicata']);
                    $('#edtTotalSangrias').val(data['totaisVendedores']['sangria']);

                    $('.lblresumovenda').attr('readonly', true);

                }
                
                //vendasCanceladas
                if (data['vendasCanceladas'].length > -1) {

                    array_vendas_canceladas = [];

                    array_vendas_canceladas = data['vendasCanceladas'];

                };  
                
                $('#ccxGeral').val(data['totalCaixa']);
                $('#despesaGeral').val(data['totalDespesaDinheiro']);
                $('#saldoCCx').val(data['saldoCaixa']);
                $('#sangriaGeral').val(data['totalSangrias']);
                $('#iTotalDplRec').val(data['totalDuplicatas']);
                $('#iTotalCanceladas').val(data['totalCanceladas']);


                if (data['despesas'].length > -1) {

                     for (var i = 0; i < data['despesas'].length; i++) {

                        var $tr = $("<tr class='linhadespesas'></tr>");

                       
                        var $tdFavorecido = $("<td style='width:250px; font-size:large' class='favorecido' name='favorecido[]'></td>");
                        var $tdObs = $("<td style='width:250px; font-size:large' class='obs_desp' name='obs_desp[]'></td>");
                        var $tdDesp_vlr = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='despesa_vlr' name='custo_vlr[]'></td>");
                        var $tdDesp_dinheiro = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_dinheiro' name='custo_vlr_dinheiro[]'></td>");
                        var $tdDesp_pix = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_pix' name='custo_vlr_pix[]'></td>");
                        var $tdDesp_cartao = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_credito' name='custo_vlr_cartao[]'></td>");
                        var $tdDesp_Btn = $("<td style='width: 50px; text-align:center'><button title='Apagar Despesa' value="+data['despesas'][i]['controle']+" class='btn-remover-despesa btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

                       
                        $tdFavorecido.text(data['despesas'][i]['nome']);
                        $tdObs.text(data['despesas'][i]['referente']);
                        $tdDesp_vlr.text(data['despesas'][i]['valor']);
                        $tdDesp_dinheiro.text(data['despesas'][i]['dinheiro']);
                        $tdDesp_pix.text(data['despesas'][i]['pix']);
                        $tdDesp_cartao.text(data['despesas'][i]['cartao']);

                       
                        $tr.append($tdFavorecido);
                        $tr.append($tdObs);
                        $tr.append($tdDesp_vlr);
                        $tr.append($tdDesp_dinheiro);
                        $tr.append($tdDesp_pix);
                        $tr.append($tdDesp_cartao);
                        $tr.append($tdDesp_Btn);

                        $("#dados-tabela-centro-custo-detalhes").append($tr);

                    };

                }
                
                if (data['sangriasCCx'].length > -1) {

                     for (var i = 0; i < data['sangriasCCx'].length; i++) {

                        var $tr = $("<tr class='linhasangriasCCx'></tr>");

                        var $tdOperador       = $("<td style='width:250px; font-size:large' class='operador' name='operador[]'></td>");
                        var $tdFavorecido     = $("<td style='width:250px; font-size:large' class='supervisor' name='supervisor[]'></td>");
                        
                        var $tdSangriaData    = $("<td style='width:250px; font-size:large' class='sangriaData' name='sangriaData[]'></td>");
                        var $tdSangriaHorario = $("<td style='width:250px; font-size:large' class='sangriaHorario' name='sangriaHorario[]'></td>");
                        var $tdReferente      = $("<td style='width:250px; font-size:large' class='referente' name='referente[]'></td>");
                        var $tdSangria_vlr    = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='sangria_vlr' name='sangria_vlr[]'></td>");
                        var $tdSangria_Btn    = $("<td style='width: 50px; text-align:center'><button title='Apagar Despesa' value="+data['sangriasCCx'][i]['controle']+" class='btn-remover-sangria btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

                        $tdOperador.text(data['sangriasCCx'][i]['operador']);
                        $tdFavorecido.text(data['sangriasCCx'][i]['supervisor']);
                       
                        $tdSangriaData.text(data['sangriasCCx'][i]['data']);
                        $tdSangriaHorario.text(data['sangriasCCx'][i]['horario']);
                        $tdReferente.text(data['sangriasCCx'][i]['referente']);
                        $tdSangria_vlr.text(data['sangriasCCx'][i]['valor']);
                    
                        $tr.append($tdOperador);
                        $tr.append($tdFavorecido);
                       
                        $tr.append($tdSangriaData);
                        $tr.append($tdSangriaHorario);
                        $tr.append($tdReferente);
                        $tr.append($tdSangria_vlr);
                        $tr.append($tdSangria_Btn);

                        $("#d-tbl-sangriasCCx").append($tr);

                    };

                }

               

            }
        });

    });


    $('#lbl-duplicata').click(function(){
        buscarVendasVendedor('','duplicata')
    });
    $('#lbl-dinheiro').click(function(){
          buscarVendasVendedor('','dinheiro')
    });
    $('#lbl-pix').click(function(){
          buscarVendasVendedor('','pix')
    });
    $('#lbl-cartao').click(function(){
          buscarVendasVendedor('','cartao')
    });
    $('#lbl-totalVendas').click(function(){
          buscarVendasVendedor('','')
    });

    function buscarSangriasVendedor(vendedor_id){

       var URL = BASE_URL +
                 'cpr/listagem_sangria_vendedor/?vendedor_id=' + vendedor_id + 
                 '&dt_inicial=' + $('#dt_inicial').val() + 
                 '&dt_final=' + $('#dt_final').val();


        $('#tbl-sangriasVendedor').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": URL,
            "autoWidth": false,
            "columns":[
                {"data":"controle",
                     createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'left');
                     },
                },
            ]
        });


    };

    function buscarVendasVendedor(vendedor_id, moeda){


        $('#modalVendas-Vendedor').modal('show');

        var URL = BASE_URL +
        'fatura/pesq_venda_vendedor/?vendedor_id=' + vendedor_id + 
        '&moeda='+moeda +
        '&dt_inicial=' + $('#dt_inicial').val() + 
        '&dt_final=' + $('#dt_final').val();

        // tabela vendas vendedor
        $('#tabela_vendas').DataTable({
                    "destroy": true,
                    "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                    "ajax": URL,
                    "autoWidth": false,
                    "columns":[
                        {"data":"controle",
                             createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'left');
                             },
                        },
                    ]
        });
        
    }



    $('#btn-imprimir-comissao').click(function () {


        var id = $('#lbl-id-comissao-listagem').val();
        var urlPesqCusto = '';

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesqCusto = '?periodo=0&medico_id=' + id;
        } else {
            urlPesqCusto = '?periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_inicial').val() + '&medico_id=' + id;
        }

        window.open(BASE_URL + 'cpr/imprimir_listagem_comissao_medicos/' + urlPesqCusto, '_blank');

    });

    $('#btn-rel-ccx').click(function () {

        var urlPesqCusto = '';

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesqCusto = '?tipo=relatorio&periodo=0';
        } else {
            urlPesqCusto = '?tipo=relatorio&periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();
        }

        window.open(BASE_URL + 'cpr/dadosccx/' + urlPesqCusto, '_blank');

    });

    $('#imprimir-sangrias-vendedor').click(function () {

        var urlPesqCusto = '';
        urlPesqCusto = '?vendedor_id=' + $('#vendedor_id_ccx').val() + '&dt_inicial=' + $('#dt_inicial_ccx').val() + '&dt_final=' + $('#dt_final_ccx').val();

        window.open(BASE_URL + 'RelCaixa/pdf_sangria_listagem_vendedor/' + urlPesqCusto, '_blank');

    });
    
    $('#imprimir-moedas-receitas').click(function () {

        var urlPesqCusto = '';
        urlPesqCusto = '?moeda=' + moeda_geral + '&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();

        window.open(BASE_URL + 'cpr/listagem_receitas_moedas_pdf/' + urlPesqCusto, '_blank');

    });

    $('#imprimir-moedas-despesas').click(function () {

        var urlPesqCusto = '';
        urlPesqCusto = '?moeda=' + moeda_geral + '&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();

        window.open(BASE_URL + 'cpr/listagem_despesas_moedas_pdf/' + urlPesqCusto, '_blank');

    });
    
    $('#imprimir-moedas-sangrias').click(function () {

        var urlPesqCusto = '';
        urlPesqCusto = '?moeda=' + moeda_geral + '&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val();

        window.open(BASE_URL + 'cpr/listagem_sangria_usuario_pdf/' + urlPesqCusto, '_blank');

    });

    $('#imprimir-vendas-ccx').click(function () {

        var urlPesqCusto = '';
        urlPesqCusto = '?vendedor_id=' + $('#vendedor_id_ccx').val() + '&dt_inicial=' + $('#dt_inicial_ccx').val() + '&dt_final=' + $('#dt_final_ccx').val();

        window.open(BASE_URL + 'relcaixa/pdf_listagem_venda_vendedor/' + urlPesqCusto, '_blank');

    });

    // exportar vendas do caixa para o excel
    $('#exportar-vendas-ccx').click(function () {
        $("#vendas-ccx").table2excel({
            exclude: ".excludeThisClass",
            name: "Worksheet Name",
            filename: "Listagem_Vendas.xls", // do include extension
            preserveColors: true // set to true if you want background colors and font colors preserved
        });

    });

    // exportar sangrias do vendedor para o excel
    $('#exportar-sangrias-vendedor').click(function () {
        $("#tabela_sangrias").table2excel({
            exclude: ".excludeThisClass",
            name: "Worksheet Name",
            filename: "Listagem_Sangrias_Vendedor.xls", // do include extension
            preserveColors: true // set to true if you want background colors and font colors preserved
        });

    });

     // exportar receitas por moedas do caixa
     $('#exportar-moedas-receitas').click(function () {

        $("#view-moedas-receitas").table2excel({
            exclude: ".excludeThisClass",
            name: "Worksheet Name",
            filename: "Listagem_Receitas_moedas.xls", // do include extension
            preserveColors: true // set to true if you want background colors and font colors preserved
        });

    });
     
    // exportar Despesas por moedas do caixa
     $('#exportar-moedas-despesas').click(function () {

        $("#view-moedas-despesas").table2excel({
            exclude: ".excludeThisClass",
            name: "Worksheet Name",
            filename: "Listagem_Despesas_moedas.xls", // do include extension
            preserveColors: true // set to true if you want background colors and font colors preserved
        });

    });

    // exportar Sangrias por moedas do caixa
     $('#exportar-moedas-sangrias').click(function () {

        $("#view-moedas-sangrias").table2excel({
            exclude: ".excludeThisClass",
            name: "Worksheet Name",
            filename: "Listagem_Sangrias_moedas.xls", // do include extension
            preserveColors: true // set to true if you want background colors and font colors preserved
        });

    });




    $('#dados-tabela-centro-custo').on('click', '.btn-pesq-custo', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        var urlPesqCusto = '';

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesqCusto = '?periodo=0&custo=' + id;
        } else {
            urlPesqCusto = '?periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_final').val() + '&custo=' + id;
        }


        $.ajax({
            url: BASE_URL + 'cpr/despesas_custo/' + urlPesqCusto,
            dataType: "json",
            type: 'GET',
            success: function (data) {

                console.log(data);


                $('#tabela_centro_custo-detalhes tbody').empty();

                if (data.length < 1) {

                    $('#modalDuplicatas-listagem').modal('show');

                } else {

                    for (var i = 0; i < data.length; i++) {

                        var $tr = $("<tr class='linhadespesas'></tr>");

                        var $tdcontrole = $("<td style='width:1px; display:none' class='controle_despesas' name='controle_despesas[]'></td>");
                        var $tdObs = $("<td style='width:250px; font-size:large' class='obs_desp' name='obs_desp[]'></td>");
                        var $tdDesp_vlr = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='despesa_vlr' name='custo_vlr[]'></td>");
                        var $tdDesp_dinheiro = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_dinheiro' name='custo_vlr_dinheiro[]'></td>");
                        var $tdDesp_pix = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_pix' name='custo_vlr_pix[]'></td>");
                        var $tdDesp_cartao = $("<td style='width: 100px; font-size:14px; color:#B22222; font-weight: bold; text-align:right' class='custo_vlr_credito' name='custo_vlr_cartao[]'></td>");
                        var $tdDesp_Btn = $("<td style='width: 50px; text-align:center'><button title='Apagar Despesa' class='btn-remover-despesa btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

                        $tdcontrole.text(data[i]['controle']);
                        $tdObs.text(data[i]['referente']);
                        $tdDesp_vlr.text(parseFloat(data[i]['valor']).toFixed(2));
                        $tdDesp_dinheiro.text(parseFloat(data[i]['dinheiro']).toFixed(2));
                        $tdDesp_pix.text(parseFloat(data[i]['pix']).toFixed(2));
                        $tdDesp_cartao.text(parseFloat(data[i]['cartao']).toFixed(2));

                        $tr.append($tdcontrole);
                        $tr.append($tdObs);
                        $tr.append($tdDesp_vlr);
                        $tr.append($tdDesp_dinheiro);
                        $tr.append($tdDesp_pix);
                        $tr.append($tdDesp_cartao);
                        $tr.append($tdDesp_Btn);

                        $("#dados-tabela-centro-custo-detalhes").append($tr);

                    };

                    $('#lbl-despesa').val(data[0]['centro_custo']);

                    $('#modalDespesas-detalhes').modal('show');

                }

            }
        });


    });

    $('#dados-comissoes_medicos').on('click', '.btn-pesq-comissao', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        $('#lbl-id-comissao-listagem').val(id);


        var urlPesqCusto = '';

        if ($('#dt_inicial').val() == '' || $('#dt_final').val() == '') {
            urlPesqCusto = '?periodo=0&medico_id=' + id;
        } else {
            urlPesqCusto = '?periodo=1&dt_inicial=' + $('#dt_inicial').val() + '&dt_final=' + $('#dt_inicial').val() + '&medico_id=' + id;
        }


        $.ajax({
            url: BASE_URL + 'cpr/listagem_comissao_medicos/' + urlPesqCusto,
            dataType: "json",
            type: 'GET',
            success: function (data) {

                console.log(data);

                $('#tabela_comissao-listagem tbody').empty();

                for (var i = 0; i < data.length; i++) {

                    var $tr = $("<tr class='linhacomissaolistagem'></tr>");

                    var $tdcontrole = $("<td style='width:1px; display:none' class='controle_listagem_comissao' name='controle_listagem_comissao[]'></td>");
                    var $tdCliente_nome = $("<td style='width:250px; font-size:14px' class='cliente_nome' name='cliente_nome[]'></td>");
                    var $tdFatura = $("<td style='width: 50px; font-size:14px; font-weight: bold;' class='fatura' name='fatura[]'></td>");
                    var $tdProcedimento = $("<td style='width: 200px; font-size:14px; font-weight: bold;' class='procedimento' name='procedimento[]'></td>");
                    var $tdComissao = $("<td style='width: 50px; font-size:14px; font-weight: bold; text-align:right' class='comissao_vlr' name='comissao_vlr[]'></td>");

                    $tdcontrole.text(data[i]['controle']);
                    $tdCliente_nome.text(data[i]['cliente_nome']);
                    $tdFatura.text(data[i]['pedido_id']);
                    $tdProcedimento.text(data[i]['prod_descr']);
                    $tdComissao.text(parseFloat(data[i]['medico_comissao_vlr']).toFixed(2));

                    $tr.append($tdcontrole);
                    $tr.append($tdCliente_nome);
                    $tr.append($tdFatura);
                    $tr.append($tdProcedimento);
                    $tr.append($tdComissao);

                    $("#dados-tabela_comissao-listagem").append($tr);

                };

                $('#lbl-comissao-listagem').val(data[0]['medico_nome']);

                $('#modalComissao-listagem').modal('show');



            }
        });


    });

    $('#dados-tabela-centro-custo-detalhes').on('click', '.btn-remover-despesa', function () {
        var id = this.value;



        $.ajax({
            url: BASE_URL + 'cpr/despesas_del',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },

        });

        Swal.fire({
            icon: 'success',
            width: 300,
            title: 'Ops!',
            html: 'Registro Removido com sucesso, Atualize os Dados Novamente!',
        });

        $('#modalDespesas-detalhes').modal('hide');

    });

    $('#d-tbl-sangriasCCx').on('click', '.btn-remover-despesa', function () {
            var id = this.value;
    
    
    
            $.ajax({
                url: BASE_URL + 'cpr/despesas_del',
                dataType: "json",
                type: 'POST',
                data: {
                    controle: id
                },
    
            });
    
            Swal.fire({
                icon: 'success',
                width: 300,
                title: 'Ops!',
                html: 'Registro Removido com sucesso, Atualize os Dados Novamente!',
            });
    
            $('#modalDespesas-detalhes').modal('hide');
    
    });


    $('#dados_tabela_sangria_vendedor').on('click', '.delete-sangria-vendedor', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        $.ajax({
            url: BASE_URL + 'cpr/delete_sangria',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },
            success: function (data) {
                alert('Registro Apagado com sucesso!');

                var data_table = $('#tabela_sangrias').DataTable();
                data_table.row($('#item' + id)).remove().draw();


            },

        });

    });
    
      $('#d-tbl-sangriasCCx').on('click', '.btn-remover-sangria', function () {
        var id = this.value;

        $.ajax({
            url: BASE_URL + 'cpr/delete_sangria',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },
            success: function (data) {
                alert('Registro Apagado com sucesso!');
                
            
            },

        });

    });

    

    $('#dados_tabela_sangria_moedas').on('click', '.delete-sangria-moedas', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        $.ajax({
            url: BASE_URL + 'cpr/delete_sangria',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },
            success: function (data) {
                alert('Registro Apagado com sucesso!');

                var data_table = $('#tabela_sangrias_moedas').DataTable();
                data_table.row($('#item' + id)).remove().draw();
                $('#modalMoedas').modal('hide');

            },

        });

    });



    $('#dados-tabela_moedas').on('click', '.linhamoeda', function () {

        var moeda = $(this).parent().prevObject[0].cells[0].innerText;
        moeda_geral = $(this).parent().prevObject[0].cells[0].innerText;


        var dt_inicial = $('#dt_inicial').val();
        var dt_final = $('#dt_final').val();

        // tabela sangrias moedas
        $('#tabela_sangrias_moedas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'cpr/listagem_sangria_usuario/?moeda=' + moeda + '&dt_inicial=' + dt_inicial + '&dt_final=' + dt_final,
            "autoWidth": false,
            "aoColumnDefs": [
                { // controle
                    "targets": 0, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('display', 'none');
                    }
                },
                { "targets": 1, "width": "200px" }, // operador_nome
                { "targets": 2, "width": "200px" }, // supervisor_nome
                {
                    "targets": 3, "width": "60px", // valor
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'center');
                    }
                },
                {
                    "targets": 4, "width": "50px", // valor
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 5, "width": "50px", // dinheiro
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 6, "width": "50px", // cartao
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 7, "width": "50px", // pix
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 8, "width": "50px", // deposito
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 9, "width": "50px", // transferencia
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 10, "width": "30px",
                    "mRender": function (data, type, full) {
                        return "<button title='Apagar Registro' type='button' class='delete-sangria-moedas' style='color:red;><i class='fas fa-user-minus'></i>&nbsp;Apagar</button>"
                    },

                },
            ]
        });

        // tabela despesas Moedas
        $('#tabela_moedas_despesas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'cpr/listagem_despesas_moedas/?moeda=' + moeda + '&dt_inicial=' + dt_inicial + '&dt_final=' + dt_final,
            "autoWidth": false,
            "aoColumnDefs": [
                {
                    "targets": 0, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('display', 'none');
                    }
                },
                { "targets": 1, "width": "200px" },
                { "targets": 2, "width": "150px" },
                { "targets": 3, "width": "60px" },
                { "targets": 4, "width": "50px" },
                {
                    "targets": 5, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 6, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 7, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 8, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 10, "width": "30px",
                    "mRender": function (data, type, full) {
                        return "<button title='Apagar Registro' type='button' class='delete-moedas-despesa' style='color:red;><i class='fas fa-user-minus'></i>&nbsp;Apagar</button>"
                    },

                },
            ]
        });

          // tabela Receitas Moedas
          $('#tabela_moedas_receitas').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'cpr/listagem_receitas_moedas/?moeda=' + moeda + '&dt_inicial=' + dt_inicial + '&dt_final=' + dt_final,
            "autoWidth": false,
            "aoColumnDefs": [
                {
                    "targets": 0, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('display', 'none');
                    }
                },
                { "targets": 1, "width": "200px" },
                { "targets": 2, "width": "150px" },
                { "targets": 3, "width": "60px" },
                { "targets": 4, "width": "50px" },
                {
                    "targets": 5, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 6, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 7, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    "targets": 8, "width": "50px",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
              
            ]
        });


        $('#modalMoedas').modal('show')
        $('#footer-moedas-receitas').show();
        $('#footer-moedas-despesas').hide();
        $('#footer-moedas-sangrias').hide();

        $('#view-moedas-receitas').show()
        $('#view-moedas-despesas').hide();
        $('#view-moedas-sangrias').hide();

    });

    $('#btn-Moedas-receitas').click(function () {
        $('#footer-moedas-receitas').show();
        $('#footer-moedas-despesas').hide();
        $('#footer-moedas-sangrias').hide();


        $('#view-moedas-receitas').show();
        $('#view-moedas-despesas').hide();
        $('#view-moedas-sangrias').hide();
    });

    $('#btn-Moedas-despesas').click(function () {

        $('#footer-moedas-receitas').hide();
        $('#footer-moedas-despesas').show();
        $('#footer-moedas-sangrias').hide();


        $('#view-moedas-receitas').hide();
        $('#view-moedas-despesas').show();
        $('#view-moedas-sangrias').hide();
    });

    $('#btn-Moedas-sangrias').click(function () {

        $('#footer-moedas-receitas').hide();
        $('#footer-moedas-despesas').hide();
        $('#footer-moedas-sangrias').show();

        $('#view-moedas-receitas').hide();
        $('#view-moedas-despesas').hide();
        $('#view-moedas-sangrias').show();
    });

    // imprimir Venda 
    $('#tabela_vendas tbody').on('click', 'tr', function () {

       var num_fat =  $(this).parent().prevObject[0].cells[2].innerText;
       var DELAY = 700, clicks = 0, timer = null;

       $(this).on("click", function(e){

            clicks++;  //conta os clicks

            if(clicks === 1) {

                 timer = setTimeout(function() {

                    window.open(BASE_URL + 'fatura/pdf_venda/' + num_fat, '_blank');
                    clicks = 0;             //apos executado zera o timer

                }, DELAY);

            } else {

                 clearTimeout(timer);    //previne o click unico action
                 window.open(BASE_URL + 'fatura/pdf_cupom/' + num_fat, '_blank');
                 clicks = 0;             //apos fazer a ação reseta o timer
            }

        })
        .on("dblclick", function(e){
           e.preventDefault();  //cancela   o double click default do navegador
        });
       
    });




    $('#dados-tabela-centro-custo-listagem').on('click', '.btn-remover-despesa', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();



        $.ajax({
            url: BASE_URL + 'cpr/despesas_del',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },

        });

        Swal.fire({
            icon: 'success',
            width: 300,
            title: 'Ops!',
            html: 'Registro Removido com sucesso, Atualize os Dados Novamente!',
        });

        $('#modalDespesas-listagem').modal('hide');


    });

    $('#dados_tabela_moedas_despesas').on('click', '.delete-moedas-despesa', function () {
        var id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();



        $.ajax({
            url: BASE_URL + 'cpr/despesas_del',
            dataType: "json",
            type: 'POST',
            data: {
                controle: id
            },

        });

        Swal.fire({
            icon: 'success',
            width: 300,
            title: 'Ops!',
            html: 'Registro Removido com sucesso, Atualize os Dados Novamente!',
        });

        $('#modalMoedas').modal('hide');

    });


    $('#add_pgto_recibo').click(function () {

        $('#tabela_recibo_pgto tbody').empty();
        $('#div_pgto').show();


        chTipoPgto++

        array_ccx.push({
            chave_pgto: chTipoPgto,
            tipo_pgto: $('#tipo_pgto option:selected').val(),
            complemento_pgto: $('#complemento_pgto').val(),
            vlr_pgto: $('#vlr_pgto').val()
        });
        
        console.log(array_ccx)

        $('#vlr_pgto').val('');
        $('#complemento_pgto').val('');


        for (var i = 0; i < array_ccx.length; i++) {

            var $tr = $("<tr></tr>");

            var $tdChave_Pgto = $("<td style='display:none; font-size:14px; font-weight: bold; color:black' class='chave_pgto' name='chave_pgto[]' value=" + array_ccx[i]['chave_pgto'] + " ></td>");
            var $tdTipo_Pgto  = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_pgto' name='tipo_pgto[]' value=" + array_ccx[i]['tipo_pgto'] + " >" + array_ccx[i]['tipo_pgto'] + "</td>");
            var $tdComplemento_Pgto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='complemento_pgto' name='complemento_pgto[]' data-name=" + array_ccx[i]['complemento_pgto'] + "></td>");
            var $tdVlr_Pgto = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='vlr_pgto' name='vlr_pgto[]' value=" + parseFloat(array_ccx[i]['vlr_pgto']).toFixed(2) + "></td>");
            var $btnREMOVE  = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-pgto-recibo btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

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

    });

    $('#add_pgto_sangria').click(function () {

        $('#tabela_sangria tbody').empty();
        $('#div_sangria').show();


        chTipoSangria++

        array_sangria.push({
            chave_pgto: chTipoSangria,
            tipo_pgto: $('#tipo_pgto_sangria option:selected').val(),
            complemento_pgto: $('#complemento_sangria').val(),
            vlr_pgto: $('#vlr_pgto_sangria').val()
        });

        $('#vlr_pgto_sangria').val('');
        $('#complemento_sangria').val('');


        for (var i = 0; i < array_sangria.length; i++) {

            var $tr = $("<tr></tr>");

            var $tdChave_Pgto = $("<td style='display:none; font-size:14px; font-weight: bold; color:black' class='chave_pgto_sangria' name='chave_pgto[]' value=" + array_sangria[i]['chave_pgto'] + " ></td>");
            var $tdTipo_Pgto = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_pgto_sangria' name='tipo_pgto[]' value=" + array_sangria[i]['tipo_pgto'] + " >" + array_sangria[i]['tipo_pgto'] + "</td>");
            var $tdComplemento_Pgto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='complemento_pgto_sangria' name='complemento_pgto[]' data-name=" + array_sangria[i]['complemento_pgto'] + "></td>");
            var $tdVlr_Pgto = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='vlr_pgto_sangria' name='vlr_pgto[]' value=" + parseFloat(array_sangria[i]['vlr_pgto']).toFixed(2) + "></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-pgto-sangria btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

            $tdChave_Pgto.text(array_sangria[i]['chave_pgto']);
            $tdTipo_Pgto.text(array_sangria[i]['tipo_pgto']);
            $tdComplemento_Pgto.text(array_sangria[i]['complemento_pgto']);
            $tdVlr_Pgto.text(array_sangria[i]['vlr_pgto']);

            $tr.append($tdChave_Pgto);
            $tr.append($tdTipo_Pgto);
            $tr.append($tdComplemento_Pgto);
            $tr.append($tdVlr_Pgto);
            $tr.append($btnREMOVE);

            $("#dados-tabela-sangria").append($tr);

        }

    });

    $('#btn-gravar-recibo').click(function () {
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

        $('#dados_pgto').empty();

        for (var i = 0; i < array_ccx.length; i++) {

            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + array_ccx[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + array_ccx[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + array_ccx[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';

            $('#dados_pgto').append(dados_pgto);
        };

    })

    $('#btn-gravar-sangria').click(function () {
        var count = array_sangria.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Valor Adicionado a Sangria!</strong>',
            });

            return false;

        }

        $('#dados_pgto_sangria').empty();

        for (var i = 0; i < array_sangria.length; i++) {

            var dados_pgto = '<li>\
                    <input type="hidden" name="tipo_pgto[]" value="' + array_sangria[i]['tipo_pgto'] + '" readonly>\
                    <input type="hidden" name="complemento_pgto[]" value="' + array_sangria[i]['complemento_pgto'] + '" readonly>\
                    <input type="hidden" name="vlr_pgto[]" value="' + array_sangria[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                </li>';

            $('#dados_pgto_sangria').append(dados_pgto);
        };

    })

    $('#dados_tbl_parcelas').on('click', '.btn-baixar-parcela', function () {

        array_ccx = [];
        chTipoPgto = 0;
        $('#div_pgto').hide();

    });



    $('#dados-recibo_pgto').on('click', '.btn-remove-pgto-recibo', function () {


        var linha = $(this).closest('tr');
        var celula = linha.find('.chave_pgto').text();

        remover_PGTO(array_ccx, celula);

        $(this).parent().parent().remove();

        console.log(array_ccx);


    });

    $('#dados-tabela-sangria').on('click', '.btn-remove-pgto-sangria', function () {


        var linha = $(this).closest('tr');
        var celula = linha.find('.chave_pgto_sangria').text();

        remover_PGTO(array_sangria, celula);

        $(this).parent().parent().remove();

        console.log(array_sangria);


    });

 
    $("#sangria-operador").keypress(function (e) {
        if (e.which == 13) {
            e.preventDefault();
            
            
            
            var tipo_operador = $("#tipo_operador option:selected").val();
            var urlPesqCusto = '';
         
            urlPesqCusto = '?tipo_operador=' + tipo_operador + '&pws=' + this.value;
 
            $.ajax({
                url: BASE_URL + 'cpr/buscar_operador_sangria/' + urlPesqCusto,
                dataType: "json",
                type: 'GET',
                success: function (data) {

                    if (data['nome'] != '') {
                        $('#sangria-operador').attr('type', 'text');
                        $('#sangria-operador').val(data['nome']);
                        $('#pws_sangria_operador').val(data['pws']);
                        $('#operador_id_sangria').val(data['operador_id']);
                        
                    } else {
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">' + data['mensagem'] + '</strong>',
                        });

                        return false;
                    }
                },
            });
        } else {
            
            $('#sangria-operador').attr('type', 'password');
            
        }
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



    function data_brasil(data_atual) {

        var dataFormatada = new Date(data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 1);

        dia = novaData.getDate().toString(),
            diaF = (dia.length == 1) ? '0' + dia : parseInt(dia),
            mes = (novaData.getMonth() + 1).toString(), //+1 pois no getMonth Janeiro começa com zero.
            mesF = (mes.length == 1) ? '0' + mes : mes,
            anoF = novaData.getFullYear();

        var data_final = diaF + "/" + mesF + "/" + anoF;
        // var data_final = anoF+"-"+mesF+"-"+diaF;

        return data_final;

    };

    function imprimirRecibo(controle,tipodoc){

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



})
