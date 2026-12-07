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

    // variaveis entrada
    var chTipoPgto = 0;
    var array_ccx = [];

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
    
    $('#dinheiro').val('0');
    $('#pix').val('0');
    $('#cartao').val('0');
    $('#duplicata').val('0');

    $('#total_recebido').val('0.00');
    $('#troco').val('0.00');


    titulo = $('#titulo').val();

    if(titulo == 'KBCA' || titulo == 'RODNEY'){
        $('#divVendedor').show();
        $('#divObservacao').hide(); 
    } else {
        $('#divVendedor').hide();
        $('#divObservacao').show();
    }

   
    $('#btn-vendedor').click(function () {

        $('#divVendedor').show();
        $('#divObservacao').hide();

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

    });


    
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
    
    
    $('#btn-fecha-parabens').click(function () {
        
        $('#txt_cod_interno').focus();
        
        
    });
   
    $('#imprimirResultado').click(function () {
        
       window.open(BASE_URL + 'balcaoV2/pdf_parabens/?numfat=' + this.value +'&vlr='+param2Value, '_blank');
    
        
    });

    $('#imprimirOrcamento').click(function () {
        
       window.open(BASE_URL + 'balcaoV2/printOrcamentoV2/' + this.value, '_blank');
     //  window.open(BASE_URL + 'balcaoV2/pdf_orcamento/' + this.value, '_blank');
    
        
    });

          


    $('#btn-pdv-success').click(function () {

        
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
    
    
    

    $('#btn-orcamento').click(function () {

        if (data_produtos_adicionados.length < 1) {


            // tabela despesas Moedas
            $('#tbl_orcamento').DataTable({
                "destroy": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
                "ajax": BASE_URL + 'orcamento/buscar_orcamentos',
                "autoWidth": false,
                "aoColumnDefs": [
                    { // codigo
                        "targets": 0, "width": "5%",
                        createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('color', '#FFF');
                        }
                    },

                    { // Data
                        "targets": 1, "width": "10%",
                        createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('color', '#FFF');
                        }
                    },

                    { // Vendedor
                        "targets": 2, "width": "20%",
                        createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('color', '#FFF');
                        }
                    },

                    { // Cliente
                        "targets": 3, "width": "38%",
                        createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('color', '#FFF');
                        }
                    },
                    { // valor
                        "targets": 4, "width": "10%",
                        createdCell: function (td, cellData, rowData, row, col) {
                            $(td).css('text-align', 'right');
                            $(td).css('color', '#FFF');
                        }
                    },

                    {
                        "targets": 5, "width": "17%",
                     

                    },
                ]
            });


            $('#modal-orcamentos').modal('show');

            return false;
        } else {
            
            $('#tipo_balcao').val('orcamento'); 
    
            calcula_meio_pgto();
    
    
            $('#btn-pdv-success').hide();
        
            $('#modalVendedor').modal('show');
            
            $(".titulomodalVendedor").text("Finalizar Orçamento");
            
             // Definir o foco no campo de entrada
                $('#modalVendedor').on('shown.bs.modal', function () {
                    $('#pws-vendedor').focus();
                });
            
            
            $('#pws-vendedor').val('');

            
            
        }

    

    });

    /*visualizar orcamento*/
    $('#produtos_tbl_orcamento').on('click', '.btn-ver-orcamento', function () {

        var orca_id = $(this)   // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        window.open(BASE_URL + 'orcamento/pdf_orcamento/' + orca_id, '_blank');

    });

    $('#produtos_tbl_orcamento').on('click', '.btn-delete-orcamento', function () {

        var orca_id = $(this)   // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        var tbl_orcamento = $('#tbl_orcamento').DataTable();

        tbl_orcamento.row($(this).parents('tr')).remove().draw();

        $.ajax({
            url: BASE_URL + 'orcamento/delete_orcamento/' + orca_id,
            dataType: "json",
            type: 'POST',
            success: function (data) {

                if (data['retorno'] == 200) {

                    Swal.fire({
                        icon: 'success',
                        width: 300,
                        title: 'Tudo Certo!',
                        html: '<strong style="color: #ff0000">Orcamento Removido com Sucesso!</strong>',
                    });

                    return false;
                }
            }
        });
    });

    $('#produtos_tbl_orcamento').on('click', '.btn-usar-orcamento', function () {


      

        var orca_id = this.value;

        data_produtos_adicionados = [];
        chave = 0;

        $.ajax({
            url: BASE_URL + 'orcamento/buscar_alterar_orcamento/' + orca_id,
            dataType: "json",
            type: 'POST',
            success: function (data) {

                console.log(data);

                for(var i=0; i < data['itensOrcamento'].length; i++ ){

                    chave++;

                    data_produtos_adicionados.push(
                        {
                            chave:           chave,
                            prod_id:         data['itensOrcamento'][i]['prod_id'],
                            prod_ean:        data['itensOrcamento'][i]['prod_ean'],
                            prod_descr:      data['itensOrcamento'][i]['prod_descr'].toUpperCase(),
                            prod_und:        data['itensOrcamento'][i]['prod_und'].toUpperCase(),
                            prod_preco:       parseFloat(data['itensOrcamento'][i]['preco_unit'].replace(',','')) || 0,
                            prod_tipo_preco: data['itensOrcamento'][i]['tipo_preco'],
                            prod_desconto:    parseFloat(data['itensOrcamento'][i]['desconto'].replace(',','')) || 0,
                            prod_qtde:       parseFloat(data['itensOrcamento'][i]['qtde']) || 0,
                            prod_vlr_total:  parseFloat(data['itensOrcamento'][i]['total'].replace(',','')) || 0
    
                        }
                    );
    
                }

                data_produtos_db.shift();


                listar_produtos();

                calcula_venda();

                $('#txt_id_cliente').val(data['orcamento']['cliente_id'])
                $('#txt_cpf').val(data['orcamento']['cliente_cpf_cnpj'])
                $('#txt_nome_cliente').val(data['orcamento']['cliente_nome'])
                $('#txt_obs').val(data['orcamento']['orca_obs']);



                $('#modal-orcamentos').modal('hide');

                $('.txt-produto').val('');
                $('#txt_qtde').val('1');

                $('#txt_codigo_interno').focus();





            }
        });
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
                    {"data":"preco_va",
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
   
    $("#pesq_prod_fornecedor").keyup(function (e) {
        
   
        if (e.which == 13) {
    
            var dados = this.value;

            $('#tabela_pesq_prod').DataTable({
                "destroy": true,
                "ajax": BASE_URL + 'ajax/produtosV2?pesq='+dados+'&tipo_pesq=4',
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
                    {"data":"preco_va",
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

    $("#txt_tipo_preco").on('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        $(this).trigger('change'); // força a execução da lógica do .change()
    
            if($('#txt_tipo_preco').val() === ''){
                $('#txt_tipo_preco').val('V');
            }
        }
    });

    $("#txt_tipo_preco").change(function () {
       
        if (titulo == 'XAVIER'){

            if (array_cliente.length !== 0) {
                
                            let cliente = array_cliente[0]; // pega o cliente do array

                            if ( $("#txt_tipo_preco").val().toUpperCase() === 'A' && cliente.cliente_tabela_preco !== 'Atacado') {
                                alert('Só é Possível vender Atacado para Cliente Cadastrado e Relacionado à tabela de preços ATACADO!');
                                $("#txt_tipo_preco").val('V')
                                return false;
                            }
            } else {
 
            
                if ( $("#txt_tipo_preco").val().toUpperCase() === 'A' ) {
                    alert('Só é Possível vender Atacado para Cliente Cadastrado e Relacionado à tabela de preços ATACADO!');
                    $("#txt_tipo_preco").val('V')
                    return false;
                }
            } 

        }
       
        if ( $("#txt_tipo_preco").val().toUpperCase() === '' ) {
                  
            $("#txt_tipo_preco").val('V')

            return false;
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
        
        if(this.value != ''){

        incluir_produtos();

        calcula_venda();

        }
        
    });


    $("#total_desconto").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

        }

      var total_frete = parseFloat($('#total_frete').val().replace(',', ''));
      var desconto    = parseFloat(this.value.replace(',', ''));
 
       
      var total_liquido = ( parseFloat( $('#total_venda').val() ) + total_frete) - desconto;

      $('#total_compra').val(parseFloat(total_liquido).toFixed(2)).mask('###0.00', { reverse: true });


    });
   
    $("#total_frete").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

        }

       
        var total_frete = parseFloat(this.value.replace(',', ''));
        var desconto    = parseFloat($('#total_desconto').val().replace(',', ''));
 

        var total_liquido = ( parseFloat($('#total_venda').val() ) + total_frete  ) - desconto ;

       $('#total_compra').val(parseFloat(total_liquido).toFixed(2)).mask('###0.00', { reverse: true });


    });







    $("#modal-cliente-nome").keyup(function () {
        var dados = this.value;

        $.ajax({
            url: BASE_URL + 'fatura/buscar_clientes_ajax',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_nome: dados
            },
            success: function (data) {


                arr_clientes_encontrados = [];
                arr_clientes_encontrados = data;

                $('#tabela-modal-clientes-encontrados tbody').empty();

                for (var i = 0; i < arr_clientes_encontrados.length; i++) {

                    ch_cliente_encontrado++;

                    var $tr = $("<tr class='linhaclienteencontrado'></tr>");

                    var $tdCHAVE = $("<td style='width: 5px;' class='ch_cliente_encontrado' name='cliente_id[]' value=" + arr_clientes_encontrados[i]['cliente_id'] + " ></td>");
                    var $tdCLIENTE = $("<td style='width: 200px;' class='cliente_nome' name='cliente_nome[]' data-name=" + arr_clientes_encontrados[i]['cliente_nome'] + "></td>");
                    var $tdCPF = $("<td style='width: 10px;' class='cliente_cpf_cnpj' name='cliente_cpf_cnpj[]' value=" + arr_clientes_encontrados[i]['cliente_cpf_cnpj'] + "></td>");
                    var $tdCidade = $("<td style='width: 20px;' class='cliente_xmunicipio' name='cliente_xmunicipio[]' value=" + arr_clientes_encontrados[i]['cliente_xmunicipio'] + "></td>");
                    var $tdFone = $("<td style='width: 20px;' class='cliente_fone' name='cliente_fone[]' value=" + arr_clientes_encontrados[i]['cliente_fone'] + "></td>");

                    var $btn = $("<td style='width: 10px; text-align: center;'>\n\
                                                          <button title='Adicionar Cliente a Venda' class='btn-pesq-add-cliente btn btn-sm btn-success' value="+arr_clientes_encontrados[i]['cliente_id'] +"><i class='fas fa-plus-circle'></i></button></td>");

                    $tdCHAVE.text(arr_clientes_encontrados[i]['cliente_id']);
                    $tdCLIENTE.text(arr_clientes_encontrados[i]['cliente_nome']);
                    $tdCPF.text(arr_clientes_encontrados[i]['cliente_cpf_cnpj']);
                    $tdCidade.text(arr_clientes_encontrados[i]['cliente_xmunicipio']);
                    $tdFone.text(arr_clientes_encontrados[i]['cliente_fone']);

                    $tr.append($tdCHAVE);
                    $tr.append($tdCLIENTE);
                    $tr.append($tdCPF);
                    $tr.append($tdCidade);
                    $tr.append($tdFone);
                    $tr.append($btn);

                    $("#tabela-modal-clientes-encontrados tbody").append($tr);

                };

            }
        });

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

                        if(dados['data'][0]['vende_sem_estoque'] == 'N'){

                            if(dados['data'][0]['qtde'] == null || dados['data'][0]['qtde'] < 0 || dados['data'][0]['qtde'] == 0){

                                Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">Produto não tem permissão para vender sem Saldo de Estoque</strong>',
                                });


                                return false;

                            }

                            

                        }
                        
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


                        if(dados['data'][0]['vende_sem_estoque'] == 'N'){


                          if(dados['data'][0]['qtde'] == null || dados['data'][0]['qtde'] < 0 || dados['data'][0]['qtde'] == 0){

                                Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">Produto não tem permissão para vender sem Saldo de Estoque</strong>',
                                });


                                return false;

                            }



                        }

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

    // função para atualizar o preco de venda conforme o selecionado no campo TIPO PREÇO
    $("#tipo_preco").change(function () { calcula_item_tipo_preco(); });

    // calcula vlr recebido e maca entrada

    // Validações proibitivas da Tecla ENTER

    $("#cliente_cpf_cnpj").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
        };

    });
    $("#cliente_nome").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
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
    $("#dt_venda").keypress(function (event) {

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();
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



    $('#btn-pesq-add-cliente').click(function () {

        $('#modal-buscar-clientes').modal('show');

    });

    $("#btn-lancar-contas").click(function () { lancar_cta_receber(); });

    $('#btn-listar_produtos').click(function () { listar_produtos(); });

    $('#btn-listar-contas').click(function () { listar_contas(); });

    $('#btn-pesq-remove-cliente').click(function () {

        $('#cliente_nome').val('Consumidor Final - Cliente s/Cadastro');
        $('#cliente_cpf_cnpj').val('000.000.000-00');
        $('#cliente_id').val('0');

        arr_cta_receber = [];
        array_cliente = [];

        calcula_duplicata();

        $("#cliente_nome").prop('readonly', false);
        $("#cliente_cpf_cnpj").prop('readonly', false);


    });

    $('#btn-pesq-novo-cliente').click(function () {

        $('#modal-cad-cliente').modal('show');

    });

    $('#form-novo-cliente').submit(function (e) {

        e.preventDefault();

        $.ajax({
            url: BASE_URL + 'Clientes/add_ajax',
            dataType: "json",
            type: 'POST',
            data: $('#form-novo-cliente').serialize(),
            success: function (data) {

                if (data[0]['status']) {

                    if (data[0]['status'] == 'CADASTRADO') {
                        Swal.fire({
                            icon: 'success',
                            width: 300,
                            title: 'Sucesso!',
                            html: 'Cliente cadastrado com sucesso!',
                        });
                    }
                }

            },
            error: function (data) {
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Ops!',
                    html: data,
                });

            }
        });



    });


    /* lanca Entrada*/
    $('#btn-vender').click(function () {


        if (data_produtos_adicionados.length < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Impossivel prosseguir pois não há produtos na venda!</strong>',
            });

            $('#txt_cod_interno').focus();

            return false;
        }


        calcula_meio_pgto();

        $('#tipo_balcao').val('venda'); 

        $('#btn-pdv-success').hide();
    
        $('#modalVendedor').modal('show');
        
         $(".titulomodalVendedor").text("Finalizar Venda");
        
         // Definir o foco no campo de entrada
            $('#modalVendedor').on('shown.bs.modal', function () {
                $('#pws-vendedor').focus();
            });
        
        
        $('#pws-vendedor').val('');
        
    });
    

    
    $('#pws-vendedor').on('keyup', function (e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) //F2
            $('#btn-pws').trigger('click');
    });
    
    
    $('#btn-pws').click(function(){
       
        $.ajax({
            url: BASE_URL + 'vendedores/buscarVendedor?pws='+ $('#pws-vendedor').val(),
            dataType: "json",
            type: 'GET',
            success: function (dados) {

                console.log();
                
                if(dados['tem_erro'] == false){
    
                    $('#btn-pdv-success').show();
                    $('#vendedor_id').val(dados['vendedor_id']);
                    $('#pws-status').val('');
                    $('.btn-pws').val(dados['vendedor_id']);
                     
    
                    $('#btn-pdv-success').text('Tudo Certo '+dados['vendedor_nome']+'... Finalize a Operacao');

    
                } else {

                    

                    $('#btn-pdv-success').hide();
                    $('#vendedor_id').val(0);
                    $('#pws-status').val('Vendedor Não Localizado!');
    
                }

                
            },
        });

       
       
       
        
    });

    $('#modalEntrada-Venda').on('shown.bs.modal', function () {

        $('#dinheiro').focus();
    });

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
            

            aEditProduto_prod_preco = aEditProduto['prod_preco'].replace(',', '');
            
            $('#edit_preco').val(parseFloat(aEditProduto_prod_preco).toFixed(2));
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


        data_produtos_adicionados[chave_altera]['entrega'] = $('#retirada').is(':checked') ? '2=Entrega' : '1=Entregue';
    
        data_produtos_adicionados[chave_altera]['prod_preco'] = prod_preco;
        data_produtos_adicionados[chave_altera]['prod_qtde'] = qtde;
        data_produtos_adicionados[chave_altera]['prod_desconto'] = desconto;
        data_produtos_adicionados[chave_altera]['prod_vlr_total'] = total;


        listar_produtos();

        calcula_venda();

        $('#modalEdit-Produto').modal('hide');

        $('#retirada').prop('checked', false);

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


                    if(dados['data'][0]['vende_sem_estoque'] == 'N'){


                            if(dados['data'][0]['qtde'] == null || dados['data'][0]['qtde'] < 0 || dados['data'][0]['qtde'] == 0){

                                Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">Produto não tem permissão para vender sem Saldo de Estoque</strong>',
                                });


                                return false;

                            }



                    }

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
    $('#dados-tabela-modal-clientes-encontrados').on('click', '.btn-pesq-add-cliente', function () {

        

        $('#txt_nome_cliente').val('');
        $('#txt_cpf').val('');
        $('#txt_id_cliente').val('');

        var pesq_cliente_id =  $(this).val();

        

        // Busca o cliente com esse controle no array
        const cliente = arr_clientes_encontrados.find(c => c.cliente_id === pesq_cliente_id);

        if (cliente) {
            array_cliente = [];

            array_cliente.push(
                {
                    franquia:cliente.franquia,
                    cliente_id: cliente.cliente_id,
                    cliente_nome: cliente.cliente_nome,
                    cliente_cpf_cnpj: cliente.cliente_cpf_cnpj,
                    cliente_tabela_preco: cliente.cliente_tabela_preco
                }
            );

            $("#txt_nome_cliente").val(array_cliente[0]['cliente_nome']);
            $("#txt_cpf").val(array_cliente[0]['cliente_cpf_cnpj']);
            $("#txt_id_cliente").val(array_cliente[0]['cliente_id']);

            if(cliente.cliente_tabela_preco === 'Atacado'){
                $('#txt_tipo_preco').val('A')
            }
    
        } else {
            alert("Cliente "+ pesq_cliente_id+" não encontrado no array!");
           
            return false;

        }

        
        $("#txt_nome_cliente").prop('readonly', true);
        $("#txt_cpf").prop('readonly', true);
        $("#txt_id_cliente").prop('readonly', true);

        $("#modal-buscar-clientes").modal('hide');

        // zera dados do Modal (buscar-prod-descr)
        arr_clientes_encontrados = [];
        $('#tabela-modal-clientes-encontrados tbody').empty();
        $('#modal-cliente-nome').val('');



    });

    $('#receber_tabela').on('click', '.btn-remove-cta-receber', function () {

        var linha = $(this).closest('tr');
        var celula = linha.find('.chavereceber').text();

        remover_CTA_RECEBER(arr_cta_receber, celula);

        $(this).parent().parent().remove();

        calcula_duplicata();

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

        if (tipo == 'Varejo') {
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

    function enviar_orcamento() {


        $('#produtos').empty();

        for (var i = 0; i < data_produtos_adicionados.length; i++) {

            var markup = '<li>\
                    <input type="hidden" name="prod_id[]" value="' + data_produtos_adicionados[i]['prod_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_ean[]" value="' + data_produtos_adicionados[i]['prod_ean'] + '" readonly>\
                    <input type="hidden" name="prod_descr[]" value="' + data_produtos_adicionados[i]['prod_descr'] + '" readonly>\
                    <input type="hidden" name="prod_tipo_preco[]" value="' + data_produtos_adicionados[i]['prod_tipo_preco'].toUpperCase() + '" readonly>\
                    <input type="hidden" name="prod_preco[]" value="' + data_produtos_adicionados[i]['prod_preco'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                    <input type="hidden" name="prod_und[]" value="' + data_produtos_adicionados[i]['prod_und'] + '" readonly>\
                    <input type="hidden" name="prod_qtde[]" value="'+ data_produtos_adicionados[i]['prod_qtde'] + '" readonly>\
                    <input type="hidden" name="prod_desconto[]" value="'+ data_produtos_adicionados[i]['prod_desconto'] + '" data-format="0,0[.]00 %" readonly>\
                    <input type="hidden" name="prod_vlr_total[]" value="'+ data_produtos_adicionados[i]['prod_vlr_total'] + '" readonly>\
                </li>';

            $("#produtos").append(markup);

        };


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
                    <input type="hidden" name="entrega[]" value="'+ data_produtos_adicionados[i]['entrega'] + '" readonly>\
                    <input type="hidden" name="prod_tipo_preco[]" value="'+ data_produtos_adicionados[i]['prod_tipo_preco'] + '" readonly>\
                </li>';

            $("#produtos").append(markup);

        };


        $('#cta_receber').empty();

        for (var i = 0; i < arr_cta_receber.length; i++) {

            var cta_receber = '<li>\
                        <input type="hidden" name="dt_vcto[]" value="' + arr_cta_receber[i]['dt_vcto'] + '" readonly>\
                        <input type="hidden" name="tipo[]" value="' + arr_cta_receber[i]['tipo'] + '" readonly>\
                        <input type="hidden" name="vlr_parcela[]" value="' + arr_cta_receber[i]['vlr_parcela'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                        <input type="hidden" name="total_receber" value="' + total_receber + '" class="money" data-format="R$ 0,0.00" readonly>\
                        <input type="hidden" name="ccusto_receber[]" value="' + arr_cta_receber[i]['custo'] + '" readonly>\
                    </li>';

            $('#cta_receber').append(cta_receber);

        }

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
                var tipo_preco = 'Varejo';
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
                prod_vlr_total: $('#txt_total').val(),
                entrega: '1=Entregue'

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


        const total_liquido = parseFloat($('#total_compra').val().replace(/,/, ''));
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

    // função para calcular o valor unitário do produto
    function calcula_item(preco, desc, qtde) {
        var $preco = preco.replace(/,/, '');
        var $desc = desc.replace(/,/, '');
        var $qtde = qtde.replace(/,/, '');

        var total = $preco * $qtde;

        var liquido = total - $desc;

        return liquido;



    };

    function mask_moeda(valor) {

        const number = valor;

        const formatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USA'
        });

        const formatted = formatter.format(number);

        return formatted; // R$ 1.234.567,89

    };

    function calcula_meio_pgto() {

        $('#total_venda_finaliza').val( $('#total_venda').val()  );
        $('#total_desconto_finaliza').val( $('#total_desconto').val() );
        $('#total_liquido_finaliza').val( $('#total_compra').val() );

    };
/*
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

*/
function calcula_venda() {
    const total_prod = data_produtos_adicionados.reduce((prevVal, elem) => {
        const total = parseFloat(elem.prod_vlr_total) || 0;
        return prevVal + total;
    }, 0);

    const total_desc = data_produtos_adicionados.reduce((prevVal, elem) => {
        const desconto = parseFloat(elem.prod_desconto) || 0;
        return prevVal + desconto;
    }, 0);

    var frete_raw = $('#total_frete').val();
    var total_frete = 0;

    if (typeof frete_raw === 'string' || typeof frete_raw === 'number') {
        total_frete = parseFloat(String(frete_raw).replace(',', '')) || 0;
    }

    var total_pagar = (total_prod + total_frete);

    $('#total_compra').val(total_pagar.toFixed(2)).mask('###0.00', { reverse: true });
    $('#total_venda').val((total_prod + total_desc).toFixed(2)).mask('###0.00', { reverse: true });
    $('#total_desconto').val(total_desc.toFixed(2)).mask('###0.00', { reverse: true });
    $('#total_frete').val(total_frete.toFixed(2)).mask('###0.00', { reverse: true });
    $('#total_pagar').val(total_pagar.toFixed(2)).mask('###0.00', { reverse: true });

    const a = {
        'totalCompra': $('#total_compra').val(),
        'total_venda': $('#total_venda').val(),
        'total_desconto': $('#total_desconto').val(),
        'total_frete': $('#total_frete').val(),
        'total_pagar': total_pagar.toFixed(2)  // <-- usar direto
    };

    console.log('calculo', a);
}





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

