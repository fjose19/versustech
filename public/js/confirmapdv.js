$(document).ready(function () {

     
    arr_cta_receber = [];

   
    // variaveis globais
    var total_receber = 0;
    var chave = 0;
    var chave_receber = 0;
    var prod_preco;
    var t_produtos
    var t_descontos
    var t_liquido
    var t_recebido = 0;
    var qtde_parcelas = 0;
    var entrada = 0;
    var ult_data = 0;
    var tot_recebido = 0;
    var tot_duplicata = 0;
    var total_somado = 0;


    var NumDoc = 0;

    // variaveis entrada
    var chTipoPgto = 0;
    var chTipoSangria = 0;
    var array_ccx = [];
    var array_sangria = [];
    
   

    $("#cliente_nome").prop('readonly', true);
    $("#cliente_id").prop('readonly', true);

    // eventos :
    $(document).on('keyup', function (e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 113) //F2
            $('#btn-vender').trigger('click');
    });

    $(document).on('keyup', function (e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 114) //F3
            $('#btn-orcamento').trigger('click');
    });
    $(document).on('keyup', function (e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 115) //F4
            $('#btn-finalizar-venda').trigger('click');
    });

    function limpaClientePrazo(){
        $('#ClientePrazo').hide();
        $('#cliente_id').val('');
        $('#cliente_nome').val('');
    }



    function listarDuplRecebidas(){
        
        $('#tbl-DuplRecebidas').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'BalcaoV2/listarDuplRecebidas',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"cliente_id",
                           createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('width', '25%');  
                          
                           },
                    },
                    {"data":"cliente_nome",
                           createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('width', '25%'); 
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
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
        
    
        
    }

    function buscarDespesas(){
        
        $('#tbl-Despesas').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'cpr/listDespesas',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"nome",
                           createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('width', '25%');  
                          
                           },
                    },
                    {"data":"referente",
                           createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('width', '25%'); 
                           },
                    },
                  
                    {"data":"valor",
                     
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
                    {"data":"pix",
                     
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
                    {"data":"acao",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                            
                                $(td).css('width', '10%');
                           },
                    }
                    
                
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
        
        var total =0;
        
        $.ajax({
            url: BASE_URL + 'cpr/listDespesas',
            dataType: "json",
            type: 'GET',
           
            success: function (dados) {

                       
                
                    
                        total = dados['data'].reduce(function(acumulador, objetoAtual) {
                            // Convertendo o valor de string para número
                            var valorNumerico = parseFloat(objetoAtual.valor.replace(",", ""));
                            return acumulador + valorNumerico;
                        }, 0);
                                    
                   
                        
                         $('#lbl-Despesas').val( parseFloat(total).toFixed(2)).mask('###0.00', { reverse: true });
            },

        });
        
        
    } 

    function buscarFretes(){
        
        
          // tabela despesas Moedas
            $('#tbl-Fretes').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'BalcaoV2/listarFretes',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"cliente_nome",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '40%'); // Ou qualquer cor desejada
                           
                           },
                    },
                    {"data":"total_frete",
                           createdCell: function (td, cellData, rowData, row, col) {
                              
                              $(td).css('text-align', 'right');
                              
                           },
                    },
                    {"data":"obs",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('text-align', 'right');
                           }
                                                     
                    },
                
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
        
            $.ajax({
                url: BASE_URL + 'BalcaoV2/totaliza_fretes',
                dataType: "json",
                type: 'GET',
               
                success: function (data) {
    
            
                   
            
                     $('#lbl-fretes').val(data['frete'])
                   
    
                },
    
            });

        
    }
    
    function buscarSangrias(){
        
        $('#tbl-sangriasCCx').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'cpr/listSangrias',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"acoes",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '5%'); // Ou qualquer cor desejada
                           
                           },
                    },
                    {"data":"operador",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '25%'); // Ou qualquer cor desejada
                           
                           },
                    },
                    {"data":"supervisor",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '25%'); // Ou qualquer cor desejada
                           
                           },
                    },
                    {"data":"valor",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('width', '10%'); // Ou qualquer cor desejada
                              $(td).css('text-align', 'right');
                              
                           },
                    },
                    {"data":"horario",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '5%'); // Ou qualquer cor desejada
                              $(td).css('text-align', 'center');
                           
                           },
                    },
                    {"data":"referente",
                           createdCell: function (td, cellData, rowData, row, col) {
                           
                              $(td).css('width', '30%'); // Ou qualquer cor desejada
                           
                           },
                    },
                    
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });


        var total =0;
        
        $.ajax({
            url: BASE_URL + 'cpr/listSangrias',
            dataType: "json",
            type: 'GET',
           
            success: function (dados) {

                       
                
                    
                        total = dados['data'].reduce(function(acumulador, objetoAtual) {
                            // Convertendo o valor de string para número
                            var valorNumerico = parseFloat(objetoAtual.valor.replace(",", ""));
                            return acumulador + valorNumerico;
                        }, 0);
                                    
                   
                        
                         $('#lbl-Sangrias').val( parseFloat(total).toFixed(2)).mask('###0.00', { reverse: true });
            },

        });
        
       
    }
    
    function buscarResumo(){
        
         $.ajax({
            url: BASE_URL + 'BalcaoV2/resumoCCX',
            dataType: "json",
            type: 'GET',
           
            success: function (data) {

                console.log(data);
         
                $('#tblResumo tbody').empty();

                $('#lbl-Duplicatas-Recebidas').val(data['dupl_recebidas']);
               
        
                for (var i = 0; i < 5; i++) {

                    var $tr = $("<tr class='linha' ></tr>");

                    if(i == 0){ // total
                        var $tdMOEDA  = $("<td style='width: 100px; text-align:left'></td>");
                        var $tdVLR    = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaidas = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaldo  = $("<td style='width: 100px; text-align:right'></td>");
                      
                        $tdMOEDA.text('Total');
                        $tdVLR.text(data['total']);
                        $tdSaidas.text(data['d_total']);
                        $tdSaldo.text(data['s_total']);
    
                        $tr.append($tdMOEDA);
                        $tr.append($tdVLR);
                        $tr.append($tdSaidas);
                        $tr.append($tdSaldo);
    
                        $("#tblResumo tbody").append($tr);    
                    }
                    if(i == 1){ // Dinheiro
                        var $tdMOEDA  = $("<td style='width: 100px; text-align:left'></td>");
                        var $tdVLR    = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaidas = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaldo  = $("<td style='width: 100px; text-align:right'></td>");
                      
                        $tdMOEDA.text('Dinheiro');
                        $tdVLR.text(data['dinheiro']);
                        $tdSaidas.text(data['d_dinheiro']);
                        $tdSaldo.text(data['s_dinheiro']);
    
                        $tr.append($tdMOEDA);
                        $tr.append($tdVLR);
                        $tr.append($tdSaidas);
                        $tr.append($tdSaldo);
    
                        $("#tblResumo tbody").append($tr);    
                    }
                    if(i == 2){ // Cartão
                        var $tdMOEDA = $("<td style='width: 100px; text-align:left'></td>");
                        var $tdVLR = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaidas = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaldo = $("<td style='width: 100px; text-align:right'></td>");
                      
                        $tdMOEDA.text('Cartão');
                        $tdVLR.text(data['cartao']);
                        $tdSaidas.text(data['d_cartao']);
                        $tdSaldo.text(data['s_cartao']);
    
                        $tr.append($tdMOEDA);
                        $tr.append($tdVLR);
                        $tr.append($tdSaidas);
                        $tr.append($tdSaldo);
    
                        $("#tblResumo tbody").append($tr);    
                    }
                    if(i == 3){ // Pix
                        var $tdMOEDA  = $("<td style='width: 100px; text-align:left'></td>");
                        var $tdVLR    = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaidas = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaldo  = $("<td style='width: 100px; text-align:right'></td>");
                      
                        $tdMOEDA.text('Pix');
                        $tdVLR.text(data['pix']);
                        $tdSaidas.text(data['d_pix']);
                        $tdSaldo.text(data['s_pix']);
    
                        $tr.append($tdMOEDA);
                        $tr.append($tdVLR);
                        $tr.append($tdSaidas);
                        $tr.append($tdSaldo);
    
                        $("#tblResumo tbody").append($tr);    
                    }
                    if(i == 4){ // Duplitas
                        var $tdMOEDA = $("<td style='width: 100px; text-align:left'></td>");
                        var $tdVLR = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaidas = $("<td style='width: 100px; text-align:right'></td>");
                        var $tdSaldo = $("<td style='width: 100px; text-align:right'></td>");
                        
                        $tdMOEDA.text('Duplicata');
                        $tdVLR.text(data['duplicata']);
                        $tdSaidas.text(data['d_duplicata']);
                        $tdSaldo.text(data['s_duplicata']);
                        
    
                        $tr.append($tdMOEDA);
                        $tr.append($tdVLR);
                        $tr.append($tdSaidas);
                        $tr.append($tdSaldo);
    
                        $("#tblResumo tbody").append($tr);    
                    }
                 
                    

                }


            },

        });


        
        
    }
    
      // tabela despesas Moedas
      
    buscarDespesas();
    buscarSangrias();
    buscarFretes();
    buscarResumo();
    listarDuplRecebidas();

    listarPDV('pendentes');
    limpaClientePrazo();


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
                buscarSangrias();
            },

        });

    });



    $('#btn-view-frete').click(function () {

            

          buscarFretes()


    });
   
    $('#btn-view-sangras').click(function () {

            

           buscarSangrias();


    });
   
    
    $("#dinheiro").keyup(function () {

        soma_vlr_recebido();

    });
    $("#cartao").keyup(function () {

        soma_vlr_recebido();

    });
    $("#pix").keyup(function () {

        soma_vlr_recebido();

    });
    $("#duplicata").keyup(function () {

        soma_vlr_recebido();

        if( $('#duplicata').val() != '' ){

           limpaClientePrazo();

           $('#ClientePrazo').show();


        } else {
            limpaClientePrazo();
        }

    });

    $('#btn-pesq-add-cliente').click(function () {

        $('#modal-buscar-clientes').modal('show');

    });
  

    $("#modal-cliente-nome").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            var dados = this.value;
            const url = BASE_URL + 'BalcaoV2/buscar_clientes_dataTable/?cliente_nome=' + dados;
            $('#tbl-clientes').DataTable({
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
        }
    });


     /*Inclui Produtos Pesquisados por descricao na venda*/
     $('#d-tbl-clientes').on('click', '.btn-pesq-add-cliente', function () {



        $.ajax({
            url: BASE_URL + 'clientes/buscar_cliente_id/?cliente_id='+ this.value,
            dataType: "json",
            type: 'GET',
            success: function (dados) {


                $("#cliente_nome").val(dados['cliente_nome']);
                $("#cliente_id").val(dados['cliente_id']);
        
                $("#cliente_nome").prop('readonly', true);
                $("#cliente_id").prop('readonly', true);
        
                $("#modal-buscar-clientes").modal('hide');
        

            }
        });


       
    });

    $("#vlr-receber").keypress(function (Event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            if (ult_data == 0) {
                var data = new Date;
            } else {
                var data = $('#dt-vcto').val();
            }


            $('#dt-vcto').val(dt_vcto(data));


            $('#dt-vcto').focus();

        };

    });

    $("#dt-vcto").keypress(function (Event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            lancar_cta_receber();
            calcula_duplicata();

        };

    });

  
    $("#cartao").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
            $('#duplicata').focus();
        };

    });
    $("#pix").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#cartao').focus();
        };

    });
    $("#dinheiro").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#pix').focus();

        };

    });
 
    $("#total_prod").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#total_desconto").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#total_pagar").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#prod_vlr_total").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#prod_desconto").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#prod_preco").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });

    $("#total_entrada").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });

    $("#total_receber").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });


    $("#prod_preco").prop('readonly', false);
    $("#total_pagar").prop('readonly', false);
    $("#total_prod").prop('readonly', false);
  
    $("#total_venda_finaliza").prop('readonly', true);
    $("#total_desconto_finaliza").prop('readonly', true);
    $("#total_liquido_finaliza").prop('readonly', true);


    // Fim das Validações Proibitivas

    $("#prod_desconto").keyup(function () {

        calcula_item(

            $("#prod_preco").val(),
            $("#prod_desconto").val(),
            $("#prod_qtde").val()

        )



    });

    $("#prod_desconto").change(function () {

        if ($('#prod_desconto').val() == '') {
            $('#prod_desconto').val('0');
        }

    });
    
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
        
        $('#modalLctoSangria').modal('hide');
        
        buscarSangrias()

    })

    $('#btn-lancar-sangria').click(function(){
        
        $('#tabela_sangria tbody').empty();
        
        $('.txt-form-sangria').val('');
        
        array_sangria = [];
        
        
        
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
    
    
    $('#btn-finalizar-venda').click(function () {
        
        
        const total_liquido = parseFloat($('#total_liquido_finaliza').val().replace(/,/, ''));
        var total = 0;
        var troco = 0;

        var dinheiro = parseFloat($('#dinheiro').val().replace(/,/, '') != '' ? $('#dinheiro').val().replace(/,/, '') : 0);
        var cartao = parseFloat($('#cartao').val().replace(/,/, '') != '' ? $('#cartao').val().replace(/,/, '') : 0);
        var pix = parseFloat($('#pix').val().replace(/,/, '') != '' ? $('#pix').val().replace(/,/, '') : 0);
        var duplicata = parseFloat($('#duplicata').val().replace(/,/, '') != '' ? $('#duplicata').val().replace(/,/, '') : 0);


        total = dinheiro + cartao + pix + duplicata;
        troco = total - total_liquido;


        
        if (troco < 0) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Valor Recebido é inferior ao total da Venda!</strong>',
            });

            return false;
        }

        if ( $('#duplicata').val() != '') {
            
            if ( $('#cliente_id').val() == ''){

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Venda Duplicata não permitida para cliente sem cadastro!</strong>',
                });

                return false;
            }
            
        }
       
        $('#frm-confirma').submit();    



    });


    $('#frm-confirma').submit(function(e){

        e.preventDefault();

        $.ajax({
            url: BASE_URL + 'BalcaoV2/baixarConfirma',
            dataType: "json",
            type: 'POST',
            data: $('#frm-confirma').serialize(),
            success: function (data) {


                if (data['status'] == '200') {

                    
                    $('#modalEntrada-Venda').modal('hide');

                    NumDoc = data['venda_id'];

                    listarPDV('pendentes');
                            
                    buscarFretes();
                    buscarDespesas();
                    buscarSangrias()

               
                
                    $('#modalPrintBalcao').modal('show');
                    $('#imprimeDOC').show();
                    $('#tipoImpressora').hide();

                   
                } else {

                    
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Erro!',
                            html: 'Não foi possivel gravar Venda! Acesso Negado.',
                        });

                }

    

            }

        });


    });

    
     $('#d-tblVendas').on('click', '.btn-receber', function () {
         
        $('.limpaedit').val('0');
        $('.limpaeditduplicata').val('');
        $('#controlePDV').val(this.value);


        $.ajax({
            url: BASE_URL + 'BalcaoV2/buscar_venda?controle='+this.value,
            dataType: "json",
            type: 'GET',
           
            success: function (data) {


                $("#total_venda_finaliza").val(data['total_prod']);
                $("#total_desconto_finaliza").val(data['total_desconto']);
                $("#total_liquido_finaliza").val(data['total_pagar']);

               
        
                $('#modalEntrada-Venda').modal('show');
        
                $('#modalEntrada-Venda').on('shown.bs.modal', function () {
                
                        $('#dinheiro').focus();
                });
        
        
                   

            },

        });




 
    });
    
     $('#d-tblVendas').on('click', '.btn-view-pdv', function () {
         
       
            $('#tbl-itensPDV').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'BalcaoV2/itens_venda?venda='+this.value,
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"id",
                           createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('width', '5%');  
                          
                           },
                    },
                    {"data":"ean",
                           createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('width', '5%'); 
                           },
                    },
                    {"data":"descr",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('width', '40%'); 
                         
                           },
                    },
                    {"data":"und",
                            createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('text-align', 'left');  
                             $(td).css('width', '5%'); 
                           },
                    },
                    {"data":"preco",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');
                           },
                    },
                    {"data":"qtde",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');  
                           },
                    },
                    {"data":"total",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');
                           },
                    },
                    {"data":"desconto",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');
                           },
                    },
                    {"data":"totalproduto",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('width', '10%');
                           },
                    }
                    
                
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
       

             $('#modalProdutos-Venda').modal('show');


    });
    
     $('#d-tblVendas').on('click', '.btn-print-pdv', function () {
 
        NumDoc = this.value;
 
        $('#modalPrintBalcao').modal('show');
        $('#imprimeDOC').show();
        $('#tipoImpressora').hide();

    });

    $(document).on('click', '.btn-voltar-tipoImpressora', function(){
        $('#imprimeDOC').show();
        $('#tipoImpressora').hide();

    });
    
    
     $('#d-tbl-Despesas').on('click', '.btn-remover-despesa', function () {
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
        
        buscarDespesas();

     });


     $('#btn-imprimir-venda').click(function(){

        // imprimirDoc(this.value,NumDoc);
        $('#imprimeDOC').hide();
        $('#tipoImpressora').show();
     });

     $('#btn-imprimir-tinta').click(function(){

        imprimirDoc(this.value,NumDoc);
        $('#imprimeDOC').hide();
        $('#tipoImpressora').show();
     });
     
     $('#btn-imprimir-termica').click(function(){
        
        
        imprimirDoc(this.value,NumDoc);
     });
     
     $('#btn-imprimir-matricial').click(function(){
        
        imprimirDoc(this.value,NumDoc);
     });

     $('#btn-imprimir-venda-a4').click(function(){
        
        var url = 'fatura/pdf_venda/'

        imprimirDoc(url,NumDoc);
     });
    
     $('#btn-imprimir-cupom').click(function(){
        
        var url = 'nfce/gerarNfce?venda_id='

        imprimirDoc(url,NumDoc);
     });


    $('#btn-view-despesa').click(function (){
        
           buscarDespesas();
        
       
       
        
    });

    $("#btn-lancar-contas").click(function () { lancar_cta_receber(); });

    $('#btn-listar_produtos').click(function () { listar_produtos(); });

    $('#btn-listar-contas').click(function () { listar_contas(); });


    $('#btn-pendentes').click(function(){
        
        listarPDV('pendentes');
        
        buscarFretes();
        buscarDespesas();
        buscarSangrias()
        
    });
    $('#btn-confirmadas').click(function(){
        
        listarPDV('confirmadas');
        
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
            
            buscarDespesas();
            buscarResumo()
    
    })

    $('#add_pgto_recibo').click(function () {

        $('#tabela_recibo_pgto tbody').empty();
        $('#div_pgto').show();

       
        chTipoPgto++

        array_ccx.push({
            chave_pgto: chTipoPgto,
            tipo_pgto: $('#tipo_pgto option:selected').val(),
            complemento_pgto: $('#complemento_pgto').val(),
            vlr_pgto: $('#vlr_pgto').val(),
            custo: $('#custo_id_entrada option:selected').val(),
        });



        calcula_entrada();
        soma_vlr_recebido();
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

            $("#dados-recibo_pgto").append($tr);
        }

    });

    $('#dados-recibo_pgto').on('click', '.btn-remove-pgto-recibo', function () {


        var linha = $(this).closest('tr');
        var celula = linha.find('.chave_pgto').text();

        remover_PGTO(array_ccx, celula);

        $(this).parent().parent().remove();

        calcula_entrada();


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


    $('#receber_tabela').on('click', '.btn-remove-cta-receber', function () {

        var linha = $(this).closest('tr');
        var celula = linha.find('.chavereceber').text();

        remover_CTA_RECEBER(arr_cta_receber, celula);

        $(this).parent().parent().remove();

        calcula_duplicata();

    });


    // funções :

    function imprimirDoc(url,value){


        var urlDoc = BASE_URL + url + value;
 
        window.open(urlDoc, "_blank");

    }

    function listarPDV(tipo){
        
         if(tipo){
             $('#lbl-tipo').val(tipo);
         } else {
             $('#lbl-tipo').val('PENDENTES'); 
         }
        
           $('#tblVendas').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'BalcaoV2/buscar_vendas_pendentes?tipo='+tipo,
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"acao",
                           createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('width', '12%');  
                          
                           },
                    },
                    {"data":"dt_venda",
                           createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('width', '5%'); 
                           },
                    },
                    {"data":"num_fat",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('width', '5%'); 
                         
                           },
                    },
                    {"data":"cliente_nome",
                            createdCell: function (td, cellData, rowData, row, col) {
                             $(td).css('text-align', 'left');  
                             $(td).css('width', '30%'); 
                           },
                    },
                    {"data":"valor",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                                $(td).css('background-color', '#6495ED');
                                $(td).css('color', '#fffafa');
                             
                           },
                    },
                    {"data":"dinheiro",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                             
                           },
                    },
                    {"data":"cartao",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                             
                           },
                    },
                    {"data":"pix",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                             
                           },
                    },
                    {"data":"duplicata",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'right');
                             
                           },
                    },
                    {"data":"vendedor",
                           createdCell: function (td, cellData, rowData, row, col) {
                              
                           },
                    },
                
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });
            
            
        // totalizar
        buscarResumo()

        

        
    }
    
    
  
    function listar_contas() {
        var array = [];

        array = arr_cta_receber;

        $('#total_duplicata').val($('#duplicata').val());


        $('#receber-adicionados tbody').empty();

        for (var i = 0; i < array.length; i++) {

            var $tr = $("<tr class='linha_receber' ></tr>");

            var $tdCHAVE_RECEBER = $("<td style='width: 30px; color:#FFF' class='chavereceber' name='chavereceber[]'></td>");
            var $tdVLR = $("<td style='width: 150px; text-align: right; color:#FFF' class='money2'></td>");
            var $tdTIPO = $("<td style='width: 150px; color:#FFF; text-align:center'></td>");
            var $tdDT_VCTO = $("<td style='width: 150px; text-align: right; color:#FFF' id='dt_vcto' class='money2'></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center; color:#FFF'><button title='Remover a Conta' class='btn-remove-cta-receber btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");


            $tdCHAVE_RECEBER.text((array[i]['chavereceber']));
            $tdVLR.text(array[i]['vlr_parcela']);
            $tdTIPO.text(array[i]['tipo']);
            $tdDT_VCTO.text(dt_vcto_brasil(array[i]['dt_vcto']));

            $tr.append($tdCHAVE_RECEBER);
            $tr.append($tdVLR);
            $tr.append($tdTIPO);
            $tr.append($tdDT_VCTO);
            $tr.append($btnREMOVE);

            $("#receber-adicionados tbody").append($tr);

        };

    };

    function remover_CTA_RECEBER(array, chave) {
        var result = array.filter(function (el) {
            return el.chavereceber == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }

        soma_vlr_recebido();
        calcula_duplicata();
    }

    function calcula_duplicata() {
        total_receber = 0;
        total_receber = arr_cta_receber.reduce((prevVal, elem) => prevVal + parseFloat(elem.vlr_parcela), 0);

        $("#total_receber").val(total_receber);



    }

    function soma_vlr_recebido() {


        const total_liquido = parseFloat($('#total_liquido_finaliza').val().replace(/,/, ''));
        var total = 0;
        var troco = 0;

        var dinheiro = parseFloat($('#dinheiro').val().replace(/,/, '') != '' ? $('#dinheiro').val().replace(/,/, '') : 0);
        var cartao = parseFloat($('#cartao').val().replace(/,/, '') != '' ? $('#cartao').val().replace(/,/, '') : 0);
        var pix = parseFloat($('#pix').val().replace(/,/, '') != '' ? $('#pix').val().replace(/,/, '') : 0);
        var duplicata = parseFloat($('#duplicata').val().replace(/,/, '') != '' ? $('#duplicata').val().replace(/,/, '') : 0);


        total = dinheiro + cartao + pix + duplicata;
        troco = total - total_liquido;

        $('#total_recebido').val(parseFloat(total).toFixed(2)).mask('###0.00', { reverse: true });
        $('#troco').val(parseFloat(troco).toFixed(2)).mask('###0.00', { reverse: true });

    }

    function lancar_cta_receber() {

        //verifica se o cliente está cadastrado
        if (array_cliente.length < 1) {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Impossivel Lancar Contas a Receber com Cliente sem Cadastro!',
            });

            return false

        }


        //verifica se existe algum valor inserido
        var vlr = $('#vlr-receber').val().replace(/,/, '');
        if (vlr == '') {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Informe um Valor Válido!',
            });

            return false
        }

        // Valida Campo data se é data válida
        if (validaDATAstr($('#dt-vcto').val()) === false) {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Informe uma Data Válida!',
            });

            return false


        }

        // verifica se a data ja existe no formulário
        var return_data = arr_cta_receber.find(data => data.dt_vcto === $('#dt-vcto').val());
        if (typeof return_data !== 'undefined') {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Parcela ja informada para esta DATA!',
            });

            return false

        }


        // prepara o lancamento no array
        var tp_crediario = $("#tp-crediario option:selected").text();
        var ccusto = $("#centro_custo_receber option:selected").val();
        chave_receber++;

        arr_cta_receber.push(
            {
                chavereceber: chave_receber,
                vlr_parcela: $('#vlr-receber').val().replace(/,/, ''),
                tipo: tp_crediario,
                dt_vcto: $('#dt-vcto').val(),
                custo: ccusto
            }
        );

        listar_contas();

        ult_data = $('#dt-vcto').val();

        if (ult_data == 0) {
            var data = new Date;
        } else {
            var data = $('#dt-vcto').val();
        }


        $('#dt-vcto').val(dt_vcto_fixa(data));



        soma_vlr_recebido();
        calcula_duplicata();



    };

    function calcula_meio_pgto() {

        $('#total_venda_finaliza').val( $('#total_venda').val()  );
        $('#total_desconto_finaliza').val( $('#total_desconto').val() );
        $('#total_liquido_finaliza').val( $('#total_compra').val() );

    };

    function calcula_entrada() {

        const total = array_ccx.reduce((prevVal, elem) => prevVal + parseFloat(elem.vlr_pgto.replace(/,/, '')), 0);

        var total_pagar = parseFloat(total);

        $('#temp_total_entrada').val(parseFloat(total_pagar).toFixed(2)).mask('###0.00', { reverse: true });
        $('#total_entrada').val(parseFloat(total_pagar).toFixed(2)).mask('###0.00', { reverse: true });

    };

    function calcula_troco() {

        const total_liquido = $('#total_liquido').val();

        var dinheiro = parseFloat($('#dinheiro').val().replace(/,/, ''));
        var cartao = parseFloat($('#cartao').val().replace(/,/, ''));
        var pix = parseFloat($('#pix').val().replace(/,/, ''));
        var duplicata = parseFloat($('#duplicata').val().replace(/,/, ''));


        var total = dinheiro + cartao + pix + duplicata;

        $('#total_recebido').val(parseFloat(total).toFixed(2)).mask('###0.00', { reverse: true });

    };

    function dt_vcto(data_atual) {

        var dataFormatada = new Date(data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 30);

        dia = novaData.getDate().toString(),
            diaF = (dia.length == 1) ? '0' + dia : dia,
            mes = (novaData.getMonth() + 1).toString(), //+1 pois no getMonth Janeiro começa com zero.
            mesF = (mes.length == 1) ? '0' + mes : mes,
            anoF = novaData.getFullYear();

        // var data_final = diaF+"/"+mesF+"/"+anoF;
        var data_final = anoF + "-" + mesF + "-" + diaF;

        return data_final;

    };

    function dt_vcto_fixa(data_atual) {

        var dataFormatada = new Date(data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 1);

        dia = novaData.getDate().toString(),
            diaF = (dia.length == 1) ? '0' + dia : dia,
            mes = (novaData.getMonth() + 2).toString(), //+1 pois no getMonth Janeiro começa com zero.
            mesF = (mes.length == 1) ? '0' + mes : mes,
            anoF = novaData.getFullYear();

        // var data_final = diaF+"/"+mesF+"/"+anoF;
        var data_final = anoF + "-" + mesF + "-" + diaF;

        return data_final;

    };

    function dt_vcto_brasil(data_atual) {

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

    function validaDATAstr(data) {


        var status = true
        var dataFormatada = new Date(data);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 30);

        dia = novaData.getDate().toString(),
            diaF = (dia.length == 1) ? '0' + dia : dia,
            mes = (novaData.getMonth() + 1).toString(), //+1 pois no getMonth Janeiro começa com zero.
            mesF = (mes.length == 1) ? '0' + mes : mes,
            anoF = novaData.getFullYear();

        if (anoF == '000' || anoF == 111 || anoF == 222 || anoF == 333 || anoF == 444 || anoF == 555 || anoF == 666 || anoF == 777 || anoF == 888 || anoF == 999) { status = false };
        if (anoF == '0000' || anoF == 1111 || anoF == 2222 || anoF == 3333 || anoF == 4444 || anoF == 5555 || anoF == 6666 || anoF == 7777 || anoF == 8888 || anoF == 9999) { status = false };
        if (anoF == '00000' || anoF == 11111 || anoF == 22222 || anoF == 33333 || anoF == 44444 || anoF == 55555 || anoF == 66666 || anoF == 77777 || anoF == 88888 || anoF == 99999) { status = false };
        if (anoF == '000000' || anoF == 111111 || anoF == 222222 || anoF == 333333 || anoF == 444444 || anoF == 555555 || anoF == 666666 || anoF == 777777 || anoF == 888888 || anoF == 999999) { status = false };

        if (anoF < 1999) { status = false };

        if (diaF == 'NaN') { status = false };
        if (mesF == 'NaN') { status = false };
        if (anoF == 'NaN') { status = false };

        return status

    }


});

