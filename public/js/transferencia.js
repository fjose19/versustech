$(document).ready(function () {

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
    
    
    var param1Value = getParameterByName('numfat');
    var param2Value = getParameterByName('vlr');
    
    var param3Value = getParameterByName('orcamento');
    
    if(param3Value !== null || param1Value !== null ){
       
        if (param2Value !== null) {
        
         $(this).prop("disabled", false);
         $('#modalParabens').modal('show');
        
        };
       
       
    }
    
   
   

     // fim...
     
    

    // arrays globais
    data_produtos_db = [];
    data_produtos_adicionados = [];
    arr_cta_receber = [];

    array_est = [];
    ch_est = 0;

    arr_prod_encontrados = [];
    chaveprod = 0;

    arr_clientes_encontrados = [];
    ch_cliente_encontrado = 0;

    array_cliente = [];

    // variaveis globais
    var titulo = '';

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

    var ean_digitado = '';

 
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

    $('#txt_dinheiro').val('0');
    $('#txt_cartao').val('0');
    $('#txt_pix').val('0');
    $('#txt_duplicata').val('0');
    $('#txt_nome_cliente').val('Consumidor Final - Cliente s/Cadastro');
    $('#txt_cpf').val('000.000.000-00');
    $('#txt_id_cliente').val('0');
    $('#total_compra').val('0.00');
    $('#total_frete').val('0');
    $('#txt_tipo_preco').val('V');
    $('#txt_qtde').val('1');
    

    $('#total_recebido').val('0.00');
   
  
    $('#txt_obs').keyup(function (){
        
        const QtdeMaxima = 400;
        
        var digitados =$(this).val().length
        
        var restante = parseInt(QtdeMaxima) - parseInt(digitados);
        
        if (restante >= 0) { // Verifica se ainda há espaço disponível
            $('#lblObs').text('Observação: Você tem ' + restante + ' caracteres restantes');
        } else {
            $('#lblObs').text('Você atingiu a quantidade máxima');
        }
        
        
    })
  
    $('#txt_cod_interno').focus();

    $('#btn-vender').click(function () {

        if (data_produtos_adicionados == []) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Impossivel prosseguir pois não há produtos na venda!</strong>',
            });

            return false;
        }

        $(this).prop("disabled", true);

        enviar_balcao();
     
        $('#frm-envia-venda').submit();


    });
    
    
 

    $("#pesq_prod_descr").keyup(function (e) {
        
   
        if (e.which == 13) {
    
            var dados = this.value;

    
            $('#tabela_pesq_prod').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'ajax/produtosV2?pesq='+dados+'&tipo_pesq=3',
                "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
                "columns":[
                    {"data":"prod_id",
                           createdCell: function (td, cellData, rowData, row, col) {
                            
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"prod_cod_barra",
                           createdCell: function (td, cellData, rowData, row, col) {
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"prod_descr",
                           createdCell: function (td, cellData, rowData, row, col) {
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"prod_und",
                            createdCell: function (td, cellData, rowData, row, col) {
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"qtde",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'center');
                             
                                if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                                }
                              
                           },
                    },
                    {"data":"prod_sessao",
                     
                           createdCell: function (td, cellData, rowData, row, col) {
                                $(td).css('text-align', 'center');
                             
                                if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                                }
                              
                           },
                    },
                    {"data":"preco_vv",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('text-align', 'right');
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"preco_vp",
                           createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('text-align', 'right');
                              
                              if (parseFloat(rowData['qtde']) < 1) { // Supondo que vlr_pago esteja na posição [4]
                                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                              }
                           },
                    },
                    {"data":"acoes"}
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });

           
        }
    
    });



    $("#txt_cod_interno").keyup(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#txt_ean').focus();

        }

    });


    $("#txt_cod_interno").focusout(function () {
        
        var vPesq = this.value;

        

        if (this.value == '0') {

            $('#txt_ean').val('0');
            $('#txt_descr_prod').val('Produtos Diversos s/Cadastro').focus();
            $('#txt_und').val('UN');
            $('#txt_qtde').val('1');
            $('#txt_tipo_preco').val('V');
            $('#txt_desconto').val('0');

        } else {

            if (vPesq.length > 0)
            buscar_produtos(1, this.value);
        

        }

    });


    $('#buscar-prod-descr').on('shown.bs.modal', function () {
        $('#pesq_prod_descr').focus();
    });


    $("#txt_descr_prod").keyup(function (event) {

        var cod_interno = $('#txt_cod_interno').val();

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            if (cod_interno == '') {
                $('#buscar-prod-descr').modal('show');
            }

            $('#txt_und').focus();

        }

        if (this.value.length > 3) {
            if (cod_interno == '') {
                $('#pesq_prod_descr').val(this.value).focus();
                $('#buscar-prod-descr').modal('show');
            }

        }

    });

    $("#txt_ean").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            var vPesq = this.value;
                  
                ean_digitado = this.value;  

           

                if (this.value == '0') {

                    $('#txt_cod_interno').val('0');
                    $('#txt_descr_prod').val('Produtos Diversos s/Cadastro').focus();
                    $('#txt_und').val('UN');
                    $('#txt_qtde').val('1');
                    $('#txt_tipo_preco').val('V');
                    $('#txt_desconto').val('0');
    
                    $('#txt_descr_prod').focus();
    
                } else {
    
                    if (vPesq.length > 0)
                    buscar_produtos(2, this.value);
                
                    $('#txt_descr_prod').focus();
    
                }
    
        };

    });


    $("#txt_und").keyup(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#txt_qtde').focus();
        }

    });
    $("#txt_qtde").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            if ($('#txt_descr_prod').val() == '' && $('#txt_ean').val() == '' && $('#txt_cod_interno').val() == '') {
                $('#txt_cod_interno').focus();
            } else {
                $('#txt_tipo_preco').focus();
            }


        }
    });

    $("#txt_tipo_preco").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#txt_preco').focus();
        }
    });

    $("#txt_tipo_preco").change(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();



        }
    });

    $("#txt_preco").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
            
            if(this.value != '')
            $('#txt_desconto').focus();
           
        }
    });

    $("#txt_desconto").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            $('#txt_total').focus().val(
                parseFloat(
                    calcula_item(
                        $('#txt_preco').val(),
                        $('#txt_desconto').val(),
                        $('#txt_qtde').val()
                    )
                ).toFixed(2)).mask('###0.00', { reverse: true }
                );

        }
    });

    $("#edit_desconto").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
            event.preventDefault();
            $('#edit_vlr_total').focus();
        }

        $('#edit_vlr_total').val(
            parseFloat(
                calcula_item(
                    $('#edit_preco').val(),
                    $('#edit_desconto').val(),
                    $('#edit_qtde').val()
                )
            ).toFixed(2)).mask('###0.00', { reverse: true }
            );


    });
   
    $("#edit_vlr_total").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        
        if (keycode == '13') {
            event.preventDefault();
            
            $('#btn-edit-success').click();
        }

   
    });

    $("#edit_qtde").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
            event.preventDefault(); // Impede o comportamento padrão (submit)
            $('#edit_desconto').focus(); // Dá foco a outro campo de entrada com o ID #outroInput
        }

        $('#edit_vlr_total').val(
            parseFloat(
                calcula_item(
                    $('#edit_preco').val(),
                    $('#edit_desconto').val(),
                    $('#edit_qtde').val()
                )
            ).toFixed(2)).mask('###0.00', { reverse: true }
        );

      

    });

    $("#txt_desconto").focusout(function () {

        $('#txt_total').focus().val(
            calcula_item(
                $('#txt_preco').val(),
                $('#txt_desconto').val(),
                $('#txt_qtde').val()
            )
        );
    });


    $("#txt_total").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
            
             if(this.value != '')
             $('#txt_cod_interno').focus();

        }
    });


    $("#txt_total").focusout(function () {
        
        if(this.value != '')
        incluir_produtos();
    });


    $("#total_desconto").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

        }

        var total_liquido = ( parseFloat($('#total_venda').val()) + parseFloat($('#total_frete').val()))- parseFloat(this.value);

        $('#total_compra').val(parseFloat(total_liquido).toFixed(2)).mask('###0.00', { reverse: true });


    });
   


    function buscar_produtos(tipo_pesq, pesq) {


        if (tipo_pesq == 1 || tipo_pesq == 2) {

            if(pesq.indexOf('*') > -1 ){

                const dados = pesq.split('*');

                var qtde = dados[0];
                qtde = qtde.replace(/,/g, ".");

                var codigo = dados[1]
    

                console.log(codigo);

            } else {

                var qtde = $('#txt_qtde').val();
                qtde = qtde.replace(/,/g, ".");

                var codigo = pesq;

                console.log('qtde '+ qtde + ' codigo '+codigo); 

            }

            

            $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: codigo,
                    tipo_pesq: tipo_pesq,

                },
                success: function (dados) {

                    if (dados['data'][0]['prod_descr'] == 'Produto não Encontrado') {

                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                        });


                        return false;

                    } else {

                        data_produtos_db = dados['data'];

                        if ($('#txt_tipo_preco').val().toUpperCase() == 'V') {
                            prod_preco = dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }
                        if ($('#txt_tipo_preco').val().toUpperCase() == 'P') {
                            prod_preco = dados['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(dados['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }
                        if ($('#txt_tipo_preco').val().toUpperCase() == 'A') {
                            prod_preco = dados['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(dados['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }



                        $("#txt_cod_interno").val(dados['data'][0]['prod_id']);
                        $("#txt_ean").val(dados['data'][0]['prod_cod_barra']);
                        $("#txt_descr_prod").val(dados['data'][0]['prod_descr']);
                        $("#txt_und").val(dados['data'][0]['prod_und']);

                        $("#txt_desconto").val(0);
                        $("#txt_qtde").val(qtde);

                        $('#txt_total').val(
                            calcula_item(
                                $('#txt_preco').val(),
                                $('#txt_desconto').val(),
                                $('#txt_qtde').val()
                            )
                        );

                        incluir_produtos();

                        if (tipo_pesq == 2) {
                            $('#txt_ean').focus()
                        }
                        if (tipo_pesq == 1) {
                            $('#txt_cod_interno').focus()
                        }

                    }

                },
                error: function (data) {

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

    };

    $("#btn-buscar-prod").click(function () {


        var pesq = $("#buscar_produtos").val()

        if ($("#prod_cod").is(':checked')) { //-> cheka se o radio button Codigo está selecionado
            var tipo_pesq = $("#prod_cod").val();
        };
        if ($("#prod_ean").is(':checked')) { //-> cheka se o radio button EAN está selecionado
            var tipo_pesq = $("#prod_ean").val();
        };

        if (tipo_pesq != 3) {

            event.preventDefault();

            $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: pesq,
                    tipo_pesq: tipo_pesq,

                },
                success: function (dados) {

                    if (dados['data'][0]['prod_descr'] == 'Produto não Encontrado') {

                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                        });

                        return false;

                    } else {

                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        data_produtos_db = dados['data'];


                        prod_preco = dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });

                        $("#prod_descr").val(dados['data'][0]['prod_descr']);
                        $("#prod_preco").val(dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        $("#prod_desconto").val(0);
                        $("#prod_qtde").val('1');

                        calcula_item(prod_preco, 0, 1);

                        $("#buscar_produtos").val("");

                        $('#prod_qtde').focus();


                    }

                },
                error: function (data) {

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


    $('#btn-buscar-transferencia').click(function(){

       buscarTransferencia();
       buscarTransferenciaApi(this.value)

    });

    function buscarTransferenciaApi(filialId = null){

        var urlApi = '';

        if(filialId == '1')
        urlApi = 'https//superlideronline.com.br/sistema/';    

        if(filialId == '2')
        urlApi = 'https//superlideronline.com.br/sistema/';
        
        if(filialId == '3')
        urlApi = 'https//superlideronline.com.br/sistema/itainopolis/';

        if(filialId == '4')
        urlApi = 'https//superlideronline.com.br/sistema/santao/';

         // Valor da sessão do PHP injetado no JavaScript
         var filialSessao = '<?= $_SESSION["filial_id"] ?>';

        var paramUrl = '?destino='+$('#destino_id').val()+
        '&inicial='+$('#dt_inicial').val()+
        '&final='+$('#dt_final').val()+
        '&franquia=LIDER' +
        '&tipo='+$('#tipo').val() +
        '&filialId=' + filialSessao;

        console.log(urlApi +filialSessao  );


        $('#tblTransferencia').DataTable({
        "destroy": true,
        "ajax": urlApi + 'transferencias/dadosTransferencia'+ paramUrl,
        "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
        "columns":[
        {"data":"num_fat",
            createdCell: function (td, cellData, rowData, row, col) {
               
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"data",
            createdCell: function (td, cellData, rowData, row, col) {
                
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"tipo",
            createdCell: function (td, cellData, rowData, row, col) {
               
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                
            },
        },
        {"data":"emitente",
            createdCell: function (td, cellData, rowData, row, col) {
                
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"destino",
                createdCell: function (td, cellData, rowData, row, col) {
                
                    if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                        $(td).css('color', 'green'); // Ou qualquer cor desejada
                    }
            },
        },
        {"data":"valor",
        
            createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('text-align', 'right');
                
                    if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                        $(td).css('color', 'green'); // Ou qualquer cor desejada
                    }
                
            },
        },

        {"data":"acoes"}
        ],
        "deferRender":true,
        "responsive":true,
        "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
        });




    }

    function buscarTransferencia(){


        var paramUrl = '?destino='+$('#destino_id').val()+
        '&inicial='+$('#dt_inicial').val()+
        '&final='+$('#dt_final').val()+
        '&tipo='+$('#tipo').val()


        $('#tblTransferencia').DataTable({
        "destroy": true,
        "ajax": BASE_URL + 'transferencias/dadosTransferencia'+ paramUrl,
        "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
        "columns":[
        {"data":"num_fat",
            createdCell: function (td, cellData, rowData, row, col) {
               
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"data",
            createdCell: function (td, cellData, rowData, row, col) {
                
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"tipo",
            createdCell: function (td, cellData, rowData, row, col) {
               
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                
            },
        },
        {"data":"emitente",
            createdCell: function (td, cellData, rowData, row, col) {
                
                if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
            },
        },
        {"data":"destino",
                createdCell: function (td, cellData, rowData, row, col) {
                
                    if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                        $(td).css('color', 'green'); // Ou qualquer cor desejada
                    }
            },
        },
        {"data":"valor",
        
            createdCell: function (td, cellData, rowData, row, col) {
                    $(td).css('text-align', 'right');
                
                    if(rowData['tipo'] == 'Recebida') { // Supondo que vlr_pago esteja na posição [4]
                        $(td).css('color', 'green'); // Ou qualquer cor desejada
                    }
                
            },
        },

        {"data":"acoes"}
        ],
        "deferRender":true,
        "responsive":true,
        "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
        });




    }


    // função para atualizar o preco de venda conforme o selecionado no campo TIPO PREÇO
    $("#tipo_preco").change(function () { calcula_item_tipo_preco(); });

 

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
    $("#total_frete").keypress(function (event) {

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

 
    $("#prod_preco").prop('readonly', false);
    $("#total_pagar").prop('readonly', false);
    $("#total_prod").prop('readonly', false);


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

    $("#txt_qtde").change(function () {



        calcula_item(

            $("#prod_preco").val(),
            $("#prod_desconto").val(),
            $("#prod_qtde").val()

        )


    });


    
    $("#tipo").change(function () {

       if(this.value == 1)
       $('#boxDestino').show();
       
       if(this.value == 2)
       $('#boxDestino').hide();


    });

  
    $('#btn-listar_produtos').click(function () { listar_produtos(); });

  
    /*Deleta o produto da venda*/
    $('#produtos_tabela').on('click', '.btn-remove', function () {

        var linha = $(this).closest('tr');
        var celula = linha.find('.chave').text();

        removerPorId(data_produtos_adicionados, celula);

        $(this).parent().parent().remove();

        calcula_venda();
        
         $('#txt_cod_interno').focus();
    });

    /*Editar produto da venda*/
    $('#produtos_tabela').on('click', '.btn-edit', function () {
  
        editProd(this.value);
        
        

    });
    
    function editProd(chave){
        var edit_chave = chave;
        var aEditProduto = null
        
        $.each(data_produtos_adicionados, function(index, ln) {
            if (ln.chave == edit_chave){
                aEditProduto = ln;
                return false; // Para a iteração quando a pessoa é encontrada
            }
        });
        
        
        if(aEditProduto != null){
            $('#edit_chave').val(edit_chave);
            $('#edit_produto_descr').val(aEditProduto['prod_descr']);
            $('#edit_prod_id').val(aEditProduto['prod_id']);
            $('#edit_prod_ean').val(aEditProduto['prod_ean']);
            
            
            $('#edit_preco').val(parseFloat(aEditProduto['prod_preco']).toFixed(2));
            $('#edit_qtde').val(aEditProduto['prod_qtde']);
            $('#edit_desconto').val(parseFloat(aEditProduto['prod_desconto']).toFixed(2));
            $('#edit_vlr_total').val(parseFloat(aEditProduto['prod_vlr_total']).toFixed(2));
    
    
            $('#btn-edit-success').val(edit_chave);
            $('#btn-edit-cancela').val(edit_chave);
    
            $('#modalEdit-Produto').modal('show');

            // Definir o foco no campo de entrada
            $('#modalEdit-Produto').on('shown.bs.modal', function () {
                $('#edit_qtde').focus();
            });
            
        
        }    

    }

    // gravar alteração do produto na venda
    
    
        /*Deleta o produto da venda*/
    $('#btn-edit-cancela').click( function () {

        removerPorId(data_produtos_adicionados, this.value);


        listar_produtos();

        calcula_venda();
        

        $('#modalEdit-Produto').modal('hide');



         $('#txt_cod_interno').focus();

    });

    

    $('#btn-edit-success').click(function () {

        var prod_preco = $('#edit_preco').val();
        var qtde       = $('#edit_qtde').val();
        var chave_desc = parseInt(this.value);

        var chave_altera;
        chave_altera = data_produtos_adicionados.findIndex(x => x.chave === chave_desc);

        var desconto = $('#edit_desconto').val();
        var total    = $('#edit_vlr_total').val();

        if (qtde == '' || qtde == 0) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Qtde precisa ser maior q 1</strong>',
            });

            return false;
        }

        if (total == '' || total == 0 || parseFloat(total) < 0) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Valor Total não pode ser menor que 0</strong>',
            });

            return false;
        }

        data_produtos_adicionados[chave_altera]['prod_preco'] = prod_preco;
        data_produtos_adicionados[chave_altera]['prod_qtde'] = qtde;
        data_produtos_adicionados[chave_altera]['prod_desconto'] = desconto;
        data_produtos_adicionados[chave_altera]['prod_vlr_total'] = total;

        console.log(data_produtos_adicionados[chave_altera]);

        listar_produtos();

        calcula_venda();

        $('#modalEdit-Produto').modal('hide');

        $('#txt_cod_interno').focus();


    });

    /*Inclui Produtos Pesquisados por descricao na venda*/
    $('#dados_prod_encontrados').on('click', '.btn-pesq-add-prod', function () {

        $('#dinheiro').val('0');
        $('#cartao').val('0');
        $('#bancario').val('0');


        var pesq_prod_id = this.value;

        var tipo_pesq = 1;

        $.ajax({
            url: BASE_URL + 'ajax/produtos',
            dataType: "json",
            type: 'POST',
            data: {
                pesq: pesq_prod_id,
                tipo_pesq: tipo_pesq,

            },
            success: function (dados) {

                if (dados['data'][0]['prod_descr'] == 'Produto não Encontrado') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                    });


                    return false;

                } else {

                    data_produtos_db = dados['data'];

                    if ($('#txt_tipo_preco').val().toUpperCase() == 'V') {
                        prod_preco = dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                        $("#txt_preco").val(dados['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                    }
                    if ($('#txt_tipo_preco').val().toUpperCase() == 'P') {
                        prod_preco = dados['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                        $("#txt_preco").val(dados['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                    }
                    if ($('#txt_tipo_preco').val().toUpperCase() == 'A') {
                        prod_preco = dados['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                        $("#txt_preco").val(dados['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                    }


                    $("#txt_cod_interno").val(dados['data'][0]['prod_id']);
                    $("#txt_ean").val(dados['data'][0]['prod_cod_barra']);
                    $("#txt_descr_prod").val(dados['data'][0]['prod_descr']);
                    $("#txt_und").val(dados['data'][0]['prod_und']);
                    $("#txt_desconto").val(0);


                    $('#txt_total').val(
                        calcula_item(
                            $('#txt_preco').val(),
                            $('#txt_desconto').val(),
                            $('#txt_qtde').val()
                        )
                    );

                    incluir_produtos();

                    $("#txt_qtde").val('1');

                    if (tipo_pesq == 2) {
                        $('#txt_ean').focus()
                    }
                    if (tipo_pesq == 1) {
                        $('#txt_cod_interno').focus()
                    }

                }

            },
            error: function (data) {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Erro ao buscar Dados no Servidor, Entre em contato com o Administrador do sistema!',
                });

                return false;

            }
        });


        $("#buscar-prod-descr").modal('hide');

        // zera dados do Modal (buscar-prod-descr)
        arr_prod_encontrados = [];
        $('#tabela_pesq_prod tbody').empty();
        $('#pesq_prod_descr').empty();


        $('#txt_cod_interno').focus()




    });

    /* Pesquisa Estoque de Filiais*/
    $('#dados_prod_encontrados').on('click', '.btn-pesq-est-prod', function () {

        var prod_id = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        var prod_nome = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(3)') // Encontra o elemento do seletor
            .html();

        $.ajax({
            url: BASE_URL + 'Produtos/estpesq',
            dataType: "json",
            type: 'POST',
            data: {
                produto: prod_id,

            },
            success: function (data) {

                if (data[0]['filial_id'] == '0') {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: '<strong style="color: #ff0000">Estoques do Produto não encontrado</strong>',
                    });

                    return false;

                } else {

                    // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                    array_est = [];
                    ch_est = 0;

                    array_est = data;

                    $('#tabela-modal-pesq-est-prod tbody').empty();

                    for (var i = 0; i < array_est.length; i++) {

                        ch_est++;

                        var $tr = $("<tr class='linhaestprod'></tr>");

                        var $tdCHAVE = $("<td style='width: 5px;' class='ch_est' name='filial_id[]' value=" + array_est[i]['filial_id'] + " ></td>");
                        var $tdFILIAL = $("<td style='width: 200px;' class='filial_nome_fantasia' name='filial_nome_fantasia[]' data-name=" + array_est[i]['filial_nome_fantasia'] + "></td>");
                        var $tdEST = $("<td style='width: 5px;' class='qtde' name='qtde[]' value=" + array_est[i]['qtde'] + "></td>");

                        $tdCHAVE.text(array_est[i]['filial_id']);
                        $tdFILIAL.text(array_est[i]['filial_nome_fantasia']);
                        $tdEST.text(array_est[i]['qtde']);

                        $tr.append($tdCHAVE);
                        $tr.append($tdFILIAL);
                        $tr.append($tdEST);

                        $("#tabela-modal-pesq-est-prod tbody").append($tr);

                    };

                }

            },
            error: function (data) {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Erro ao buscar Dados no Servidor, Entre em contato com o Administrador do sistema!',
                });

                return false;

            }
        });

        $("#nome_do_produto_pesq_est").val(prod_nome);

        $("#modal-pesq-est-prod").modal('show');

    });


    /*Inclui Produtos Pesquisados por descricao na venda*/
    $('#d-tblTransferencia').on('click', '.btn-apagaTransferencia', function () {

        $('#btn-remover-transferencia').val(this.value);

        $("#modalApagarTransferencia").modal('show');

    });

    $('#d-tblTransferencia').on('click', '.btn-printTransferencia', function () {

        var url = BASE_URL + 'transferencias/printTransferencia/'+this.value

        $('#btn-imprimir-termica').val(url);
        $("#modalPrintTansferencia").modal('show');

    });

    $('#d-tblTransferencia').on('click', '.btn-viewRecebido', function () {

        var controle = this.value;

        
        $('#viewRecebido_em').val('');
        $('#viewRecebido_hora').val('');
        $('#viewRecebido_por').val('');
        $('#viewMotorista').val('');

        $.ajax({
            url: BASE_URL + 'transferencias/recebidoPor',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
            },
            success: function (dados) {

              

                 $('#viewRecebido_em').val(dados[0]['recebido_em'])
                 $('#viewRecebido_hora').val(dados[0]['recebido_hora'])
                 $('#viewRecebido_por').val(dados[0]['recebido_por'])
                 $('#viewMotorista').val(dados[0]['motorista'])
              

            }
        });
       
        $("#modalViewRecebido").modal('show');

    });

    $('#d-tblTransferencia').on('click', '.btn-recebeTransferencia', function () {

        $('#gravarRecebimento').val(this.value);
        $("#modalRecebeTansferencia").modal('show');

    });




    $('#btn-remover-transferencia').click(function(){

       var num_fat = this.value;

        $.ajax({
            url: BASE_URL + 'transferencias/del',
            dataType: "json",
            type: 'POST',
            data: {
                num_fat: num_fat,
            },
            success: function (data) {

              console.log(data)

              if(data['tem_erro'] == false){

                $('#modalApagarTransferencia').modal('hide');

                Swal.fire({
                    icon: 'success',
                    width: 300,
                    title: 'Tudo Certo!',
                    html: data['msg'],
                });

                buscarTransferencia();
    

              } else {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: data['msg'],
                });
    

              }
            
            },
            error: function (data) {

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

    $('#gravarRecebimento').click(function(){

       var controle = this.value;
       var recebido_em = $('#recebido_em').val();
       var recebido_hora = $('#recebido_hora').val();

        $.ajax({
            url: BASE_URL + 'transferencias/receberTransferencia',
            dataType: "json",
            type: 'POST',
            data: {
                controle: controle,
                recebido_em:recebido_em,
                recebido_hora:recebido_hora
            },
            success: function (data) {

              console.log(data)

              if(data['tem_erro'] == false){

                $('#modalRecebeTansferencia').modal('hide');

                Swal.fire({
                    icon: 'success',
                    width: 300,
                    title: 'Tudo Certo!',
                    html: data['msg'],
                });

                buscarTransferencia();
    

              } else {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: data['msg'],
                });
    

              }
            
            },
            error: function (data) {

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


    $(document).on('click', '.btn-imprimir-venda', function () {
        var pagina = $(this).data('pagina');
        var pg;
        var imprimir;

        var largura = 600;
        var altura = 600;


        var esquerda = (window.screen.width - largura) / 2;
        var topo = (window.screen.height - altura) / 2;

        pg = window.open(pagina, '', 'height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print();
        
            window.onafterprint = function () {
            // Esta função será chamada após a impressão
            window.close(); // Fecha a janela pop-up
            }
    });

    $(document).on('click', '.btn-imprimir-cupom', function () {
        var pagina = this.value; // $(this).data('pagina');
        var pg;
        var imprimir;

        var largura = 600;
        var altura = 600;


        var esquerda = (window.screen.width - largura) / 2;
        var topo = (window.screen.height - altura) / 2;

        pg = window.open(pagina, '', 'height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print();
        pg = window.close();
    });

    $(document).on('click', '.btn-printTransferencia-cupom', function () {
        
        var pagina = $(this).data('pagina');
        var pg;
        var imprimir;

        var largura = 600;
        var altura = 600;


        var esquerda = (window.screen.width - largura) / 2;
        var topo = (window.screen.height - altura) / 2;

        pg = window.open(pagina, '', 'height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print();
        pg = window.close();
    });

    // funções :

    function calcula_item_tipo_preco() {
        var tipo = $("#tipo_preco option:selected").text();

        if (tipo == 'Avista') {
            $("#prod_preco").val(data_produtos_db[0]['preco_vv']);

            calcula_item(

                data_produtos_db[0]['preco_vv'],
                $("#prod_desconto").val(),
                $("#prod_qtde").val()

            )

        }
        if (tipo == 'Aprazo') {
            $("#prod_preco").val(data_produtos_db[0]['preco_vp']);
            calcula_item(

                data_produtos_db[0]['preco_vp'],
                $("#prod_desconto").val(),
                $("#prod_qtde").val(),

            )
        }
        if (tipo == 'Atacado') {
            $("#prod_preco").val(data_produtos_db[0]['preco_va']);
            calcula_item(

                data_produtos_db[0]['preco_va'],
                $("#prod_desconto").val(),
                $("#prod_qtde").val()

            )
        }



    }

  
    function enviar_balcao() {

        $('#produtos').empty();

        for (var i = 0; i < data_produtos_adicionados.length; i++) {

            var markup =
                '<li>\
                    <input type="hidden" name="prod_id[]" value="' + data_produtos_adicionados[i]['prod_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_ean[]" value="' + data_produtos_adicionados[i]['prod_ean'] + '" readonly>\
                    <input type="hidden" name="prod_descr[]" value="' + data_produtos_adicionados[i]['prod_descr'] + '" readonly>\
                    <input type="hidden" name="prod_preco[]" value="' + data_produtos_adicionados[i]['prod_preco'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                    <input type="hidden" name="prod_qtde[]" value="'+ data_produtos_adicionados[i]['prod_qtde'] + '" readonly>\
                    <input type="hidden" name="prod_und[]" value="'+ data_produtos_adicionados[i]['prod_und'] + '" readonly>\
                    <input type="hidden" name="prod_desconto[]" value="'+ data_produtos_adicionados[i]['prod_desconto'] + '" data-format="0,0[.]00 %" readonly>\
                    <input type="hidden" name="prod_vlr_total[]" value="'+ data_produtos_adicionados[i]['prod_vlr_total'] + '" readonly>\
                </li>';

            $("#produtos").append(markup);

        };


    }

    function listar_produtos() {
        var array = [];

        //array = data_produtos_adicionados;

        array = data_produtos_adicionados.sort((a, b) => {
            return b.chave - a.chave;
        });



        $(".divprod").each(function () {
            //$(this).outerHeight(true) > 200 ? $(this).css('height','200px') : 0;
            var tamanhoDiv = $(this).outerHeight(true);


            if (tamanhoDiv > 183.1562) {
                $(this).css('height', '200px');
                $(this).css('overflow', 'auto');
            }


        });

        $('#produtos-adicionados tbody').empty();

        for (var i = 0; i < array.length; i++) {


            if (array[i]['prod_tipo_preco'] === "V" || array[i]['prod_tipo_preco'] === "v") {
                var tipo_preco = 'AVista';
            }
            if (array[i]['prod_tipo_preco'] === "P" || array[i]['prod_tipo_preco'] === "p") {
                var tipo_preco = 'APrazo';
            }
            if (array[i]['prod_tipo_preco'] === "A" || array[i]['prod_tipo_preco'] === "a") {
                var tipo_preco = 'Atacado';
            }

           


            var pTotalItem = array[i]['prod_vlr_total']; // Example value
            var num = Number(pTotalItem); // Convert to number
            var totalItem = num.toFixed(2); // Round to 2 decimal places

            var $tr = $("<tr class='linha' ></tr>");

            var $tdCHAVE = $("<td style='width: 50px;display:none' class='chave' name='chave[]' value=" + array[i]['chave'] + " ></td>");
            var $tdID = $("<td style='width: 50px; name='prod_id[]' value=" + array[i]['prod_id'] + "></td>");
            var $tdEAN = $("<td style='width: 100px;' name='prod_descr[]' value=" + array[i]['prod_ean'] + "></td>");
            var $tdNOME = $("<td style='width: 350px;' name='prod_und[]' value=" + array[i]['prod_descr'] + "></td>");
            var $tdUND = $("<td style='width: 50px; text-align: center;' name='prod_und[]' value=" + array[i]['prod_und'] + "></td>");
            var $tdQTDE = $("<td style='width: 50px; text-align: right;' name='prod_qtde[]'value=" + array[i]['prod_qtde'] + " ></td>");
            var $tdTIPO_PRECO = $("<td style='width: 50px; text-align: center;' name='prod_tipo_prod[]' value=" + tipo_preco + " ></td>");
            var $tdPRECO = $("<td style='width: 100px; text-align: right;' class='money2' name='preco_preco[]' value=" + array[i]['prod_preco'] + " ></td>");
            var $tdDESCONTO = $("<td style='width: 100px; text-align: right;' class='money2' name='prod_desconto[]' value=" + array[i]['prod_desconto'] + "></td>");
            var $tdTOTAL = $("<td style='width: 100px; text-align: right;' class='money2' name='prod_vlr_total[]' value=" + totalItem + "></td>");
            var $btnREMOVE = $("<td style='width: 80px; text-align: center;'>\
                                 <button title='Editar o Produto' class='btn-edit btn btn-sm btn-info' value='"+array[i]['chave']+"'><i class='fas fa-edit'></i></button>\
                                 <button title='Remover o produto' class='btn-remove btn btn-sm btn-danger' value='"+array[i]['chave']+"'><i class='fas fa-trash-alt'></i></button></td>");

            $tdCHAVE.text((array[i]['chave']));
            $tdID.text(array[i]['prod_id']);
            $tdEAN.text(array[i]['prod_ean']);
            $tdNOME.text(array[i]['prod_descr']);
            $tdUND.text(array[i]['prod_und']);
            $tdQTDE.text(array[i]['prod_qtde']);
            $tdTIPO_PRECO.text(tipo_preco);
            $tdPRECO.text(array[i]['prod_preco']);
            $tdDESCONTO.text(array[i]['prod_desconto']);
            $tdTOTAL.text(totalItem);

            $tr.append($tdCHAVE);
            $tr.append($tdID);
            $tr.append($tdEAN);
            $tr.append($tdNOME);
            $tr.append($tdUND);
            $tr.append($tdQTDE);
            $tr.append($tdTIPO_PRECO);
            $tr.append($tdPRECO);
            $tr.append($tdDESCONTO);

            $tr.append($tdTOTAL);
            $tr.append($btnREMOVE);

            $("#produtos-adicionados tbody").append($tr);

        };

        $("table tr:nth-child(even)").addClass("zebraDois");


    }

    function incluir_produtos() {

        chave++;

        data_produtos_adicionados.push(
            {
                chave: chave,
                prod_id: $('#txt_cod_interno').val(),
                prod_ean: $('#txt_ean').val(),
                prod_descr: $('#txt_descr_prod').val().toUpperCase(),
                prod_und: $('#txt_und').val(),
                prod_preco: $('#txt_preco').val(),
                prod_tipo_preco: $('#txt_tipo_preco').val().toUpperCase(),
                prod_desconto: $('#txt_desconto').val(),
                prod_qtde: $('#txt_qtde').val(),
                prod_vlr_total: $('#txt_total').val()

            }
        );

        data_produtos_db.shift();

        
        if(ean_digitado != '0'){
           
           if(ean_digitado.includes('*') ){
              console.log(' contem *');
              
                
           } else {
               console.log('nao contem *')
               editProd(chave); 
            }
           
        }


         console.log(data_produtos_adicionados);        

        listar_produtos();

        calcula_venda();

        $('.txt-produto').val('');
        $('#txt_qtde').val('1');


        

        $('#txt_codigo_interno').focus();



    }

    function removerPorId(array, chave) {
        var result = array.filter(function (el) {
            return el.chave == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }
    }

    // função para calcular o valor unitário do produto
    function calcula_item(preco, desc, qtde) {
        var $preco = preco.replace(/,/, '');
        var $desc = desc.replace(/,/, '');
        var $qtde = qtde.replace(/,/, '');

        var total = $preco * $qtde;

        var liquido = total - $desc;

        return liquido;



    };

     
    function calcula_venda() {

        const total_prod = data_produtos_adicionados.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_vlr_total.replace(/,/, '')), 0);
        const total_desc = data_produtos_adicionados.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_desconto.replace(/,/, '')), 0);

        var total_frete    = parseFloat($('#total_frete').val());
        var total_produto  = parseFloat(total_prod + total_desc);
        var total_desconto = parseFloat(total_desc);
        var total_pagar    = parseFloat(total_prod - total_desc) + parseFloat(total_frete) ;




        $('#total_compra').val(parseFloat(total_prod).toFixed(2)).mask('###0.00', { reverse: true });

                
        $('#total_venda').val(parseFloat(total_prod + total_desc).toFixed(2)).mask('###0.00', { reverse: true });
        $('#total_desconto').val(parseFloat(total_desc).toFixed(2)).mask('###0.00', { reverse: true });
        $('#total_pagar').val(parseFloat(total_prod).toFixed(2)).mask('###0.00', { reverse: true });
        


    };


  

});

