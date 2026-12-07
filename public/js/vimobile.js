$(document).ready(function () {

  
    //ocultando telas 
    $('#produtos').hide();
 
    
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
    const franquia = $('#franquia').val();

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






    $(document).on('click','#btn-finalizar-venda',function(){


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

        $('#frm-envia-venda').submit();


    });

    $(document).on('click','#btnEan',function(){


           let txtEan = $('#txt_ean').val();

            if(txtEan != ''){
                var vPesq = txtEan;
                    
                if (vPesq == '0') {

                        $('#txt_cod_interno').val('0');
                        $('#txt_descr_prod').val('Produtos Diversos s/Cadastro').focus();
                        $('#txt_und').val('UN');
                        $('#txt_qtde').val('1');
                        $('#txt_tipo_preco').val('V');
                        $('#txt_desconto').val('0');
        
                        $('#txt_descr_prod').focus();
        
                } else {
        
                        if (vPesq.length > 0)
                        buscar_produtos(2, vPesq);
                    
                        $('#txt_descr_prod').focus();
        
                }
        
            } else {


                    // Configuração de performance
                    const config = { 
                        fps: 15, // Quadros por segundo (15-20 é o ideal para não travar o celular)
                        qrbox: { width: 250, height: 150 }, // Área de foco (melhora MUITO a velocidade)
                        aspectRatio: 1.0
                    };

                    const html5QrCode = new Html5Qrcode("camera");

                    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                        // Aqui você recebe o resultado (EAN ou QR Code)
                        $("#resultado").html("Lido: " + decodedText);
                        console.log(`Código detectado: ${decodedText}`);
                        
                        // Opcional: Para a câmera após ler um código
                        html5QrCode.stop();
                        
                        $('#modalEan').modal('hide');


                        buscar_produtos(2, decodedText);

                    };

                    // Inicia a câmera traseira
                    html5QrCode.start(
                        { facingMode: "environment" }, 
                        config, 
                        qrCodeSuccessCallback
                    ).catch((err) => {
                        console.error("Erro ao iniciar câmera: ", err);
                    });


                $('#modalEan').modal('show');



            }

    })

    $('#txt_nome_cliente').focus(function() {
       
       const clienteID = $('#txt_id_cliente').val();

        
        if(clienteID == '0' || clienteID == ''){

            $(this).val('');

        } 
        
    });

    $("#frm-envia-venda").on('submit',function(e){
       e.preventDefault();

          // Prepare os dados para enviar junto com o formulário
                var aHeader = {
                    tipo_balcao :$('#btn-pdv-success').val(),
                    pws:$('#pws-vendedor').val(),
                    obs: $('#txt_obs').val(),
                    
                }

                var aCliente = {
                    id: $('#txt_id_cliente').val(),
                    cpf: $('#txt_cpf').val(),
                    nome: $('#txt_nome_cliente').val(),
                    telefone: $('#txt_telefone').val()
                };

                var aTotais = {
                    totalVenda    : $('#total_venda').val(),
                    totalDesconto : $('#total_desconto').val(),
                    totalFrete    : $('#total_frete').val(),
                }

                // converte para número com segurança
                var totalVenda = parseFloat(aTotais.totalVenda) || 0;
                var totalFrete = parseFloat(aTotais.totalFrete) || 0;
                var totalDesconto = parseFloat(aTotais.totalDesconto) || 0;

                aTotais.totalPagar = (totalVenda + totalFrete) - totalDesconto;

                var formData = new FormData(); // Obtém o formulário


                if(aHeader['tipo_balcao'] === 'venda'){

                  formData.append('aDuplicata', JSON.stringify(arr_cta_receber));
            
                  aTotais['dinheiro']  = $('#dinheiro').val();
                  aTotais['pix']       = $('#pix').val();
                  aTotais['cartao']    = $('#cartao').val();
                  aTotais['duplicata'] = $('#duplicata').val();
                  aTotais['troco']     = $('#troco').val();
                  aTotais['total_recebido'] = $('#total_recebido').val();

                }
                


                formData.append('aHeader', JSON.stringify(aHeader));
                formData.append('aCliente', JSON.stringify(aCliente));
                formData.append('aTotais', JSON.stringify(aTotais));
                formData.append('aProdutos', JSON.stringify(data_produtos_adicionados));

                
                $.ajax({
                    type:'POST',
                    url: BASE_URL + 'balcaoV2/add_venda_mobile',
                    data: formData,
                    dataType: 'json',
                    contentType: false,
                    cache: false,
                    processData:false,
                    success: function(response) {

                        console.log(response);
                        
                        if(response.tem_erro == false){
                           $('#modalVendedor').modal('hide'); 
                           $('#vlrResultado').text(response.vlr);

                           if(aHeader.tipo_balcao == 'venda'){

                                $('#imprimirResultado').val(response.num_fat);
                                $('#imprimirResultadoA4').val(response.num_fat);
                                $('#num_fatResultado').text(response.num_fat);

                                $('#imprimirOrcamento').hide();
                                $('#whatsApp_Orcamento').hide();

                           } else {

                                orcamentoWhatsApp(response.hash_acesso,response.telefone);

                            
                                $('#whatsApp_Orcamento').val(response.hash_acesso);
                                $('#imprimirOrcamento').val(response.orca_id);
                                $('#imprimirResultado').hide();

                           }

                           $('#modalParabens').modal('show'); 
                        } 
                    },
                    error: function(xhr, status, error) {
                        console.error("Status do erro:", status);
                        console.error("Resposta do servidor:", xhr.responseText); // Aqui você verá o erro real
                    }
       
       
       
                });


  
    });
    
    $(document).on('click', '.btn-remove', function() {
        const chave = $(this).val();

        removerPorId(data_produtos_adicionados, chave);

        $(this).parent().parent().remove();

        calcula_venda();


    });
  
    $(document).on('click', '.btn-edit', function() {
        const chave = $(this).val();

        $('#modal-listProdutos').modal('hide');
        
        editProd(chave);

        calcula_venda();


    });

    $(document).on('click', '.btn-usarRegistroImobile', function(){


        $('#txt_nome_cliente').val('');
        $('#txt_cpf').val('');
        $('#txt_id_cliente').val('');

        var pesq_cliente_id = String($(this).data('id')); // força string
      

      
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
                    cliente_tabela_preco: cliente.cliente_tabela_preco,
                    cliente_ativo:cliente.cliente_ativo,
                    cliente_credito_liberado:cliente.cliente_credito_liberado,
                    cliente_saldoDevedor:cliente.saldoDevedor,
                }
            );

            let corStatusCliente = (array_cliente[0]['cliente_ativo'] != 1 ? 'red' : 'black');
            let efeitoRabiscado  = (array_cliente[0]['cliente_ativo'] != 1 ? 'line-through' : 'none');
            

            $("#txt_nome_cliente")
            .val(array_cliente[0]['cliente_nome'])
            .attr('style', `color: ${corStatusCliente} !important; text-decoration:${efeitoRabiscado} ;font-weight: bold;`)
            .prop('readonly', true);
            
            $("#txt_cpf")
            .val(array_cliente[0]['cliente_cpf_cnpj'])
            .attr('style', `color: ${corStatusCliente} !important; text-decoration:${efeitoRabiscado} ; font-weight: bold;`)
            .prop('readonly', true);
            
            $("#txt_id_cliente")
            .val(array_cliente[0]['cliente_id'])
            .attr('style', `color: ${corStatusCliente} !important; text-decoration:${efeitoRabiscado} ; font-weight: bold;`)
            .prop('readonly', true);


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





    })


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

        atualizarBotoes();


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

        // valor digitado no input
            let vlr = parseFloat(this.value.replace(/,/g, '')) || 0;

            // limite de crédito
            const limite = parseFloat(array_cliente[0].cliente_credito_liberado) || 0;

            // adiciona saldo devedor
            const saldoDevedor = parseFloat(array_cliente[0].cliente_saldoDevedor.replace(/,/g, '')) || 0;
            vlr += saldoDevedor;
/*
            // verifica se ultrapassa o limite
            if (vlr > limite) {
                $(this).val(0); // zera o input
                Swal.fire({
                    icon: 'error',
                    title: 'Limite Excedido',
                    text: `O valor informado ultrapassa o limite de crédito do cliente (${limite.toFixed(2)}).`
                });


                $('#btn-listar-contas').prop('disabled', true);

                return false;
            } else {
                 $('#btn-listar-contas').prop('disabled', false);

            }

            */
            // chama função de soma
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
        

       if( $('#franquia').val() == 'ELETROMOVEIS' || $('#franquia').val() == 'XAVIER' || $('#franquia').val() == 'ANDREIACOSMETICOS'){


           if($('#franquia').val() == 'XAVIER' || $('#franquia').val() == 'ELETROMOVEIS' ){
               
              window.open(BASE_URL + 'balcaoV2/pdf_cupom/' + this.value,'_blank');
     
           } 

           if($('#franquia').val() == 'ANDREIACOSMETICOS'){
               
              window.open(BASE_URL + 'balcaoV2/pdf_venda/' + this.value,'_blank');
     
           } 

         

       } else {
         
          window.open(BASE_URL + 'balcaoV2/pdf_parabens/?numfat=' + this.value +'&vlr='+param2Value, '_blank');
    
       } 
      
        
    });

    $('#imprimirResultadoA4').click(function () {
        

       if( franquia == 'XAVIER' || franquia == 'ANDREIACOSMETICOS' || franquia == 'ELETROMOVEIS'){


              window.open(BASE_URL + 'balcaoV2/pdf_venda/' + this.value,'_blank');
     

       } else {
         
          window.open(BASE_URL + 'balcaoV2/pdf_parabens/?numfat=' + this.value +'&vlr='+param2Value, '_blank');
    
       } 
      
        
    });

    $('#imprimirOrcamento').click(function () {
        
       window.open(BASE_URL + 'balcaoV2/printOrcamentoV2/' + this.value, '_blank');
     //  window.open(BASE_URL + 'balcaoV2/pdf_orcamento/' + this.value, '_blank');
    
        
    });
   

    $('#btnIncluirProdutos').click(function(){
       $(this).prop('disabled', true); 
       $('#produtos').show();

       $('.txt-produto').val('');
       $('#txt_qtde').val('1');

       $('#txt_cod_interno').focus();
    });
          
    
    $('#btnListarProdutos').click(function(){
       $('#produtos').hide();

       listarProdutosMobile();

       $('#modal-listProdutos').modal('show');
        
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


        $('#frm-envia-venda').submit();


    });
    
    
    

    $('#btn-orcamento').click(function () {


        if (data_produtos_adicionados.length === 0) {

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
            
            $('#btn-pdv-success').val('orcamento')
    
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

    $('#btnBuscaProdutos').click(function(){

        

        let tipoPesq = $('#SelecttipoPesq').val();
        let dados    = $('#pesq_prod_descr').val();
        let vUrl = ''; 

        vUrl = BASE_URL + 'ajax/produtosV2?pesq='+dados+'&tipo_pesq='+tipoPesq
       
         if($(window).width() >= 768){

            $('#tabela_pesq_prod').DataTable({
                "destroy": true,
                "ajax": vUrl,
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
                    {"data":"acoes"},
                    {"data":"permite_desconto",
                            createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('display', 'none');
                            },
                    },
                    {"data":"desconto_maximo",
                            createdCell: function (td, cellData, rowData, row, col) {
                              $(td).css('display', 'none');
                            },
                    }
                ],
                "deferRender":true,
                "responsive":true,
                "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
            });


        } else {

            $.ajax({
                    url: vUrl,
                    dataType: "json",
                    type: 'GET',
                    beforeSend: function () {
                        Swal.fire({
                        title: 'Processando...',
                        html: 'Aguarde um momento enquanto buscamos o produtos.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading(); // ícone de loading
                        }
                        });
                    },
                    success: function (response) {

                        Swal.close(); // Fecha o loading
                        listarProdutosAddMobile(response.data)

                    }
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




    $("#txt_descr_prod").focusout(function () {

        var cod_interno = $('#txt_cod_interno').val();

        if (cod_interno === '' &&  this.value.length > 3) {
            
            // Armazena o valor atual
            var valor = this.value;

            // Mostra o modal
            $('#modalPesqProd').modal('show');

            // Quando o modal terminar de abrir, define o valor e foca o input
            $('#modalPesqProd').on('shown.bs.modal', function () {
                if($(window).width() < 769){
                    $('.table-responsive').empty();
                }
                $('#pesq_prod_descr').val(valor).focus();
            });
        }
    });

    $("#txt_descr_prod").keyup(function (event) {

        var cod_interno = $('#txt_cod_interno').val();

        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

            if (cod_interno === '') {
                $('#modalPesqProd').modal('show');
            }

            $('#txt_und').focus();

        }

        if (this.value.length > 3) {
            if (cod_interno === '') {
                
                $('#pesq_prod_descr').val(this.value).focus();
                $('#modalPesqProd').modal('show');
            }

        }

    });

    $("#txt_ean").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13' || keycode == '9') {

                event.preventDefault();

                var vPesq = this.value;
                  
                ean_digitado = this.value;  

           

                if (ean_digitado == '0') {

                    $('#txt_cod_interno').val('0');
                    $('#txt_descr_prod').val('Produtos Diversos s/Cadastro').focus();
                    $('#txt_und').val('UN');
                    $('#txt_qtde').val('1');
                    $('#txt_tipo_preco').val('V');
                    $('#txt_desconto').val('0');
    
                    $('#txt_descr_prod').focus();
    
                } else {
    
                    if (ean_digitado.length > 0)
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

        
        var chaveProd = parseInt($('#btn-edit-success').val());

        // procura o índice do produto
        var chave_altera = data_produtos_adicionados.findIndex(x => x.chave === chaveProd);
        var produto = data_produtos_adicionados[chave_altera];

        // converte para número (se vier como string)
        var descontoMaximo = parseFloat(produto.desconto_maximo) || 0;
        var permiteDesconto = produto.permite_desconto;

        if(permiteDesconto != null){

           var vDesconto = parseFloat($('#edit_desconto').val().replace(/,/g, ''));
           var vlrProduto = parseFloat( $('#edit_vlr_total').val().replace(/,/g, ''));
        
           var calcDesc = (vDesconto / vlrProduto) * 100;

           if(parseFloat(calcDesc) > descontoMaximo){

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Desconto '+ $('#edit_desconto').val()+' Maior que o Permitido para este Produto</strong>',
                });

                $('#edit_desconto').val(0);

                $('#edit_vlr_total').val(
                    parseFloat(
                        calcula_item(
                            $('#edit_preco').val(),
                            '0',
                            $('#edit_qtde').val()
                        )
                    ).toFixed(2)).mask('###0.00', { reverse: true }
                );


                return false;

           }



        } else {

            // Pegando valores da tela
            var totalItens      = num($('#total_venda').val());        // soma dos itens já calculada
            var totalDescontos  = num($('#total_desconto').val());     // descontos já aplicados
            var descontoDigitado = num($('#edit_desconto').val());     // desconto que estou digitando

            // Somatória real
            var descontosSomados = totalDescontos + descontoDigitado;

            // Evita divisão por zero
            if (totalItens <= 0) return;

            // Cálculo do percentual total
            var percentual = (descontosSomados / totalItens) * 100;

            console.log("Percentual atual:", percentual.toFixed(4));

            // --------- REGRA DE NEGÓCIO: MÁX 10% -----------
            if (percentual > 10) {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: `<strong style="color:red">
                            O desconto ultrapassou o limite de 10%.
                        </strong>`
                });

                // Reseta desconto digitado
                $('#edit_desconto').val(0);

                // Recalcula total do item SEM desconto
                var novoTotal = calcula_item(
                    $('#edit_preco').val(),
                    '0',
                    $('#edit_qtde').val()
                );

                $('#edit_vlr_total')
                    .val(parseFloat(novoTotal).toFixed(2))
                    .mask('###0.00', { reverse: true });

                return false;
            }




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

    function num(v) {
       return parseFloat(String(v).replace(/,/g, '')) || 0;
    }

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
        
                calcula_item(
                    $('#edit_preco').val(),
                    $('#edit_desconto').val(),
                    $('#edit_qtde').val()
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

    $('#txt_preco').focusout(function(){


        $('#txt_total').val(
        
                calcula_item(
                    $('#txt_preco').val(),
                    $('#txt_desconto').val(),
                    $('#txt_qtde').val()
                ).toFixed(2)).mask('###0.00', { reverse: true }
            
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

    $('#btnIncluirProd-success').click(function(){


        
        if (!validaBeforeIncludeProdTxt()) return; // cancela se houver campo vazio

        $('#btnIncluirProdutos').prop('disabled', false);
        $('#produtos').hide();


        incluir_produtos();

        $('#modalEdit-Produto').modal('hide');

        calcula_venda();

    });
  
    $('#btnIncluirProd-cancela').click(function(){

        $('#btnIncluirProdutos').prop('disabled', false);
        $('#produtos').hide();
        
    });


    $("#total_desconto").keyup(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {

            event.preventDefault();

        }

      var total_frete = parseFloat($('#total_frete').val().replace(',', ''));
      var desconto    = parseFloat(this.value.replace(',', ''));
 

       // procura o índice do produto
        
       // converte para número (se vier como string)
        var descontoMaximo = parseFloat(10) || 0;

     
           var vlrVenda = parseFloat( $('#total_venda').val().replace(/,/g, ''));
        
           var calcDesc = (desconto / vlrVenda) * 100;

           if(parseFloat(calcDesc) > descontoMaximo){

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: '<strong style="color: #ff0000">Desconto ' 
                        + $('#total_desconto').val() 
                        + ' corresponde a ' 
                        + String(calcDesc) 
                        + '%. Maior que o permitido para esta venda.</strong>',
                });


                $('#total_desconto').val(0);
                
                desconto = 0;

                calcula_venda();


           } 

      // Finaliza Desconto:
      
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


    $("#btnBuscaCliente").click(function () {
        var dados = $('#modal-cliente-nome').val()

        $.ajax({
            url: BASE_URL + 'fatura/buscar_clientes_ajax',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_nome: dados
            },
            beforeSend: function () {
                  Swal.fire({
                  title: 'Processando...',
                  html: 'Aguarde um momento enquanto buscamos o cliente.',
                  allowOutsideClick: false,
                  allowEscapeKey: false,
                  didOpen: () => {
                    Swal.showLoading(); // ícone de loading
                  }
                });
            },
            success: function (data) {

                

                Swal.close(); // Fecha o loading

                arr_clientes_encontrados = [];
                arr_clientes_encontrados = data;


                if($(window).width() >= 768){

                    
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

                           
                            $("#dados-tabela-modal-clientes-encontrados").append($tr);

                        };



                } else {

                    listarClientesMobile(data);
                
                }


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
                 
            } else {

                var qtde = $('#txt_qtde').val();
                qtde = qtde.replace(/,/g, ".");

                var codigo = pesq;

            }
  

            $.ajax({
                url: BASE_URL + 'ajax/produtos?_=' + new Date().getTime(),
                dataType: 'json',
                type: 'POST',
                cache:false,
                data: {
                    pesq: codigo,
                    tipo_pesq: tipo_pesq,
                },
                beforeSend: function () {
                    Swal.fire({
                    title: 'Processando...',
                    html: 'Aguarde um momento enquanto buscamos dados do produto',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading(); // ícone de loading
                    }
                    });
                },
                success: function (response, textStatus, jqXHR) {

                    Swal.close(); // Fecha o loading

                    if( $('#txt_tipo_preco').val() === '')
                        $('#txt_tipo_preco').val('V');


                    if (response['data'][0]['prod_descr'] == 'Produto não Encontrado') {

                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Opss!',
                            html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                        });

                        return false;

                    } else {

                        if(response['data'][0]['vende_sem_estoque'] == 'N'){

                            if(response['data'][0]['qtde'] == null || response['data'][0]['qtde'] < 0 || response['data'][0]['qtde'] == 0){

                                Swal.fire({
                                    icon: 'error',
                                    width: 300,
                                    title: 'Opss!',
                                    html: '<strong style="color: #ff0000">Produto não tem permissão para vender sem Saldo de Estoque</strong>',
                                });


                                return false;

                            }

                            

                        }
                        
                        data_produtos_db = response['data'];

                        console.log(data_produtos_db);

                        if ($('#txt_tipo_preco').val().toUpperCase() == 'V') {
                            prod_preco = response['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(response['data'][0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }
                        if ($('#txt_tipo_preco').val().toUpperCase() == 'P') {
                            prod_preco = response['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(response['data'][0]['preco_vp'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }
                        if ($('#txt_tipo_preco').val().toUpperCase() == 'A') {
                            prod_preco = response['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            $("#txt_preco").val(response['data'][0]['preco_va'].toLocaleString('pt-BR', { minimumFractionDigits: 2 }));
                        }



                        $("#txt_cod_interno").val(response['data'][0]['prod_id']);
                        $("#txt_ean").val(response['data'][0]['prod_cod_barra']);
                        $("#txt_descr_prod").val(response['data'][0]['prod_descr']);
                        $("#txt_und").val(response['data'][0]['prod_und']);

                        $("#txt_desconto").val(0);
                        $("#txt_qtde").val(qtde);

                        $('#txt_total').val(
                            calcula_item(
                                $('#txt_preco').val(),
                                $('#txt_desconto').val(),
                                $('#txt_qtde').val()
                            )
                        );

                        incluir_produtos(response['data'][0]);

                        if (tipo_pesq == 2) {
                            $('#txt_ean').focus()
                        }
                        if (tipo_pesq == 1) {
                            $('#txt_cod_interno').focus()
                        }

                    }

                },
                error: function (response) {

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

        $('.cardListagem').show(); // mostra a div de listagem
       
        if($(window).width() >= 768){
        
            $('#tabela-modal-clientes-encontrados tbody').empty();

        } else {

            const container = $('.cardListagem');
            container.empty(); // limpa listagem anterior, se houver


        }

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



        $('#btn-pdv-success').val('venda')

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


        if(franquia === 'XAVIER' || franquia === 'ELETROMOVEIS'){

           $('#btnPgtoVenda').trigger('click');

        } else {

            
                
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
            

        }

    });
    
    $('#btnConfirmarVenda').click(function(){

            calcula_meio_pgto();

            $('#tipo_balcao').val('venda'); 

            $('#btn-pdv-success').hide();
            $('#modalpgtoVenda').hide();
    
            
            $('#modalVendedor').modal('show');
            
            $(".titulomodalVendedor").text("Finalizar Venda");
            
            // Definir o foco no campo de entrada
                $('#modalVendedor').on('shown.bs.modal', function () {
                    $('#pws-vendedor').focus();
                });
            
            
            $('#pws-vendedor').val('');
        

    })

    /*
    $('#pws-vendedor').on('keyup', function (e) {
        var keyCode = e.keyCode || e.which;

        e.preventDefault();

        if (keyCode === 13) //F2
            $('#btn-pws').trigger('click');
    });
    */

    $('#pws-vendedor').on('keydown', function (e) {
        if (e.keyCode === 13) {
            e.preventDefault(); // CANCELA o envio do formulário
            $('#btn-pws').click(); // Executa apenas a sua busca AJAX
            return false; 
        }
    });
    
    $('#btn-pws').click(function(){
       
        $.ajax({
            url: BASE_URL + 'vendedores/buscarVendedor?pws='+ $('#pws-vendedor').val(),
            dataType: "json",
            type: 'GET',
            success: function (dados) {

                console.log(dados);
                
                if(dados['tem_erro'] == false){
    
                    $('#btn-pdv-success').show();
                    $('#vendedor_id').val(dados['vendedor_id']);
                     $('#pws-status').val('');
    
                    $('#btn-pdv-success').text('Tudo Certo '+dados['vendedor_nome']+'... Finalize a Compra');

    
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

        $('#txt_ean').val('');
        $('#edit_preco').prop('readonly', false);
        
        $('#btnIncluirProdutos').prop('disabled', false);

        removerPorId(data_produtos_adicionados, this.value);


        listar_produtos();

        calcula_venda();
        

        $('#modalEdit-Produto').modal('hide');



         $('#txt_cod_interno').focus();

    });

    $('#edit_preco').click(function(){


        var chave_desc = parseInt( $('#btn-edit-success').val() );
        var chave_altera = data_produtos_adicionados.findIndex(x => x.chave === chave_desc);

        var produto = data_produtos_adicionados[chave_altera];

        if(produto.prod_id !== 0){
            
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Não é possivel alterar o valor original do produto</strong>',
            });

            $('#edit_preco').prop('readonly', true);


            return false;
        }



    })

    $('#btn-edit-success').click(function () {

        $('#btnIncluirProdutos').prop('disabled', false);

        var prod_preco = $('#edit_preco').val().replace(/,/, '');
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
        data_produtos_adicionados[chave_altera]['prod_desconto'] = desconto.replace(/,/, '');
        data_produtos_adicionados[chave_altera]['prod_vlr_total'] = total;


    

        calcula_venda();

        $('#modalEdit-Produto').modal('hide');

        $('#retirada').prop('checked', false);
        
        $('#edit_preco').prop('readonly', false);

        $('#txt_ean').val('');
        $('#produtos').hide()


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

                    incluir_produtos(response['data'][0]);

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
        $('#modalPesqProd').modal('hide');
        $('#modalEdit-Produto').modal('show');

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
                    cliente_tabela_preco: cliente.cliente_tabela_preco,
                    cliente_ativo:cliente.cliente_ativo,
                    cliente_credito_liberado:cliente.cliente_credito_liberado,
                    cliente_saldoDevedor:cliente.saldoDevedor,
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

    // Evento de clique no botão "Usar Registro"
    $(document).on('click', '.btnUsarProduto', function () {
        const btn = $(this);

        let tipoPreco = '';

        if(array_cliente.length > 0){
           tipoPreco = array_cliente[0]['cliente_tabela_preco'];
        }
    
        
        let preco = 0;

        if(tipoPreco != ''){

          if(tipoPreco === 'Atacado'){
            tipoPreco = 'A';
            preco     = btn.data('precoa');
          }
          
          if(tipoPreco === 'Varejo'){
            tipoPreco = 'V';
            preco     = btn.data('precov');
          }


        } else {
            tipoPreco = 'V';
            preco     = btn.data('precov');
        }

        aData = {
            'prod_id' : btn.data('id'),
            'ean'     : btn.data('ean'),
            'descr'   : btn.data('descr'),
            'und'     : btn.data('und'),
            'tipoPreco': tipoPreco,
            'preco'    : (String)(preco).replace(/,/g, ''),
            'permite_desconto':btn.data('permite_desconto'),
            'desconto_maximo' :btn.data('desconto_maximo')
        };

        // Fecha o modal
        $('#modalPesqProd').modal('hide');

        // Chama a função que adiciona o produto
        incluirProdutosMobile(aData);
    });

    $('#btnCancelaEan').click(function(){

        $('#txt_ean').val('');
        $('#modalEan').modal('hide');
    });

    $(document).on('click', '#btnPgtoVenda', function(){


        if (data_produtos_adicionados.length === 0) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Impossivel prosseguir pois não há produtos na venda!</strong>',
            });

            return false;
        }

        let totalVendaFinaliza    = $('#total_venda').val();
        let totalDescontoFinaliza = $('#total_desconto').val();
        let totalFreteFinaliza    = $('#total_frete').val();
        let totalPagarFinaliza    = $('#total_compra').val();

        $('#total_venda_finaliza').val(totalVendaFinaliza);
        $('#total_desconto_finaliza').val(totalDescontoFinaliza); 
        $('#total_freteFinaliza').val(totalFreteFinaliza); 
        $('#total_liquido_finaliza').val(totalPagarFinaliza); 

        $('#modalpgtoVenda').modal('show');

        const clienteValido =
            array_cliente.length > 0 &&
            array_cliente[0].cliente_ativo == 1 &&
            ['','0'].includes($('#txt_id_cliente').val()) === false;

        $('#duplicata, #btn-listar-contas').prop('disabled', !clienteValido);                      

    });
$(document).on('click', '#btn-gerar-contas', function () {

    const qtdeParcelas = num($('#qtdeParcelas').val());

    if (qtdeParcelas > 0) {

        chave_receber = 0;
        // já existe algo lançado?
        if (arr_cta_receber.length > 0) {

            Swal.fire({
                icon: 'warning',
                width: 350,
                title: 'Atenção!',
                html: 'Existem parcelas já lançadas.<br>Deseja realmente reiniciar?',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim, reiniciar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {

                if (result.value === true) {

                    $('#vlr-receber').val('');
                    $('#dt_vcto').val('');

                    arr_cta_receber = [];

                    listar_contas();
                    soma_vlr_recebido();
                    calcula_duplicata();

                    // data volta pra hoje
                    $('#dt-vcto').val(new Date().toISOString().slice(0,10));

                    // agora FUNCIONA!
                    gerarCtaReceber(qtdeParcelas);
                }
            });

            return;
        }

        // sem parcelas anteriores
        gerarCtaReceber(qtdeParcelas);

    } else {

        Swal.fire({
            icon: 'error',
            width: 300,
            title: 'Opss!',
            html: 'Informe uma quantidade de parcelas válida!',
        });

        return false;
    }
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


      //Função para listar em modo mobile
    function listarClientesMobile(dados) {
        $('.cardListagem').show(); // mostra a div de listagem
        const container = $('.cardListagem');
        container.empty(); // limpa listagem anterior, se houver
        
        $.each(dados, function(index, cliente) {
            const {cliente_id, cliente_cpf_cnpj, cliente_nome, cliente_email, cliente_ativo, cliente_credito_liberado} = cliente;

            let corSituacao = (cliente_ativo == 1 ? 'green' : 'red' );
            let statusSituacao = (cliente_ativo == 1 ? 'Ativo' : 'Inativo');
            let iconeSituacao  = (cliente_ativo == 1 ? '<i class="fas fa-thumbs-up"></i>' : '<i class="fas fa-ban"></i>')
            let corFieldSetSituacao = (cliente_ativo == 1 ? '#fff' : '#FFF0F5' );

            const card = `
            <fieldset class="cliente-card" style="border:1px solid #ccc; border-radius:8px; padding:12px; margin-bottom:10px; background:${corFieldSetSituacao};">
                <legend style="font-size:1rem; font-weight:bold; color:#333;background-color:#DBE7F3">#-${cliente_nome}</legend>
                
                <div><strong>ID:</strong> ${cliente_id}</div>
                <div><strong>CPF/CNPJ:</strong> ${cliente_cpf_cnpj}</div>
                <div><strong>Email:</strong> ${cliente_email}</div>
                <div><strong>Situacao:&nbsp;</strong><span style='color:${corSituacao}'>${iconeSituacao} &nbsp; ${statusSituacao}</span></div>
                
                <div class="botoes-acoes" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:6px;">
                    <button class="col-12 btn btn-sm btn-primary btn-usarRegistroImobile" data-id="${cliente_id}">
                        <i class="fas fa-edit"></i> Usar Registro
                    </button>
                </div>
            </fieldset>
            `;

            container.append(card);
        });
    }

 function validaBeforeIncludeProdTxt() {

    let codInterno     = $('#txt_cod_interno').val().trim();
    let prod_ean       = $('#txt_ean').val().trim();
    let prod_descr     = $('#txt_descr_prod').val().trim().toUpperCase();
    let prod_und       = $('#txt_und').val().trim();
    let prod_preco     = $('#txt_preco').val().trim();
    let prod_tipo_preco = $('#txt_tipo_preco').val().trim().toUpperCase();
    let prod_desconto  = $('#txt_desconto').val().trim();
    let prod_qtde      = $('#txt_qtde').val().trim();
    let prod_vlr_total = $('#txt_total').val().trim();

    // Verifica se algum dos campos obrigatórios está vazio
    if (
        codInterno === '' ||
        prod_ean === '' ||
        prod_descr === '' ||
        prod_und === '' ||
        prod_preco === '' ||
        prod_tipo_preco === '' ||
        prod_desconto === '' ||
        prod_qtde === '' ||
        prod_vlr_total === ''
    ) {

        Swal.fire({
            icon: 'error',
            width: 300,
            title: 'Opss!',
            html: 'Preencha todos os campos antes de incluir o produto!',
        });

        return false; // impede a inclusão
    }

    return true; // todos os campos preenchidos → pode incluir
}


      //Função para listar em modo mobile
    function listarProdutosMobile() {
        
        console.log(data_produtos_adicionados);
        // Ordena o array por 'chave' (como na versão desktop)
        let array = data_produtos_adicionados.sort((a, b) => b.chave - a.chave);

        const container = $('.divprod'); // onde os cards serão exibidos
        container.show();
        container.empty();

        // percorre todos os produtos
        $.each(array, function (i, item) {

            console.log(item.prod_preco);

            let tipo_preco = '';
            switch (item.prod_tipo_preco?.toUpperCase()) {
            case 'V': tipo_preco = 'À Vista'; break;
            case 'P': tipo_preco = 'A Prazo'; break;
            case 'A': tipo_preco = 'Atacado'; break;
            }

            // formata o total com duas casas decimais
            const totalItem = Number(item.prod_vlr_total || 0).toFixed(2);

            // monta o card
            const card = `
            <fieldset class="produto-card" style="
                border:1px solid #ccc;
                border-radius:8px;
                padding:10px 12px;
                margin-bottom:12px;
                background:#fff;
                box-shadow:0 1px 4px rgba(0,0,0,0.1);
            ">
                <legend style="
                font-size:1rem;
                font-weight:bold;
                color:#fff;
                background-color:#136497;
                padding:4px 10px;
                border-radius:4px;
                ">
                ${item.prod_descr}
                </legend>

                <div><strong>ID:</strong> ${item.prod_id}</div>
                <div><strong>EAN:</strong> ${item.prod_ean}</div>
                <div><strong>Unidade:</strong> ${item.prod_und}</div>
                <div><strong>Quantidade:</strong> ${item.prod_qtde}</div>
                <div><strong>Tipo de Preço:</strong> ${tipo_preco}</div>
                <div><strong>Preço:</strong> R$ ${Number(item.prod_preco).toFixed(2)}</div>
                <div><strong>Desconto:</strong> R$ ${Number(item.prod_desconto).toFixed(2)}</div>
                <div><strong>Total:</strong> <span style="font-weight:bold;color:#28a745;">R$ ${totalItem}</span></div>
                <div><strong>Entrega:</strong> <span style="font-weight:bold;color:blue;">${item.entrega}</span></div>

                <div class="botoes-acoes" style="
                margin-top:10px;
                display:flex;
                flex-wrap:nowrap;
                justify-content:space-between;
                gap:6px;
                ">
                <button title="Editar o Produto" class="btn btn-sm btn-info btn-edit flex-fill" value="${item.chave}">
                    <i class="fas fa-edit"></i> Alterar
                </button>
                <button title="Remover o Produto" class="btn btn-sm btn-danger btn-remove flex-fill" value="${item.chave}">
                    <i class="fas fa-trash-alt"></i> Remover
                </button>
                </div>
            </fieldset>
            `;

            container.append(card);
        });

        // Se não houver produtos, mostra mensagem
        if (array.length === 0) {
            container.html(`
            <div class="text-center text-muted" style="padding:20px;">
                <i class="fas fa-box-open fa-2x"></i><br>
                Nenhum produto adicionado.
            </div>
            `);
        }
        }

    function listarProdutosAddMobile(dados) {
        // Seleciona o container onde os produtos serão exibidos
        
        
        const container = $('.table-responsive');
        container.show();
        container.empty();

        // Verifica se o array está vazio
        if (!dados || dados.length === 0) {
            container.html(`
                <div class="text-center text-muted" style="padding:20px;">
                    <i class="fas fa-box-open fa-2x"></i><br>
                    Nenhum produto encontrado.
                </div>
            `);
            return; // encerra a função
        }

        // Percorre todos os produtos
        $.each(dados, function (i, item) {
            // Converte preços corretamente

            // Monta o card
            const card = `
            <fieldset class="produto-card" style="
                border:1px solid #ccc;
                border-radius:8px;
                padding:10px 12px;
                margin-bottom:12px;
                background:#fff;
                box-shadow:0 1px 4px rgba(0,0,0,0.1);
            ">
                <legend style="
                    font-size:1rem;
                    font-weight:bold;
                    color:#fff;
                    background-color:#136497;
                    padding:4px 10px;
                    border-radius:4px;
                ">
                ${item.prod_descr}
                </legend>

                <div><strong>ID:</strong> ${item.prod_id}</div>
                <div><strong>EAN:</strong> ${item.prod_cod_barra}</div>
                <div><strong>Unidade:</strong> ${item.prod_und}</div>
                <div><strong>Estoque:</strong> ${item.qtde}</div>
                <div><strong>Preço Varejo:</strong> R$ ${item.preco_vv}</div>
                <div><strong>Preço Atacado:</strong> R$ ${item.preco_va}</div>

                <div class="botoes-acoes" style="
                    margin-top:10px;
                    display:flex;
                    flex-wrap:nowrap;
                    justify-content:space-between;
                    gap:6px;
                ">
                    <button 
                        title="Adicionar Produto" 
                        class="btn btn-sm btn-info btnUsarProduto flex-fill" 
                        data-id="${item.prod_id}"
                        data-ean="${item.prod_cod_barra}"
                        data-descr="${item.prod_descr}"
                        data-und="${item.prod_und}"
                        data-precoV="${item.preco_vv}"
                        data-precoA="${item.preco_va}"
                        data-permite_desconto="${item.permite_desconto}"
                        data-desconto_maximo="${item.desconto_maximo}"
                    ">
                    <i class="fas fa-edit"></i> Usar Registro
                    </button>
                </div>
            </fieldset>
            `;

            // Adiciona o card ao container
            container.append(card);
        });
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

    function incluir_produtos(data) {

        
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
                entrega: '1=Entregue',
                permite_desconto:null,
                desconto_maximo:null


            }
        );

        data_produtos_db.shift();

        
        if(ean_digitado != '0'){
           
           if(ean_digitado.includes('*') ){
                
           } else {
               editProd(chave); 
            }
           
        }


        listar_produtos();

        calcula_venda();

        $('.txt-produto').val('');
        $('#txt_qtde').val('1');


        

        $('#txt_codigo_interno').focus();



    }

    function incluirProdutosMobile(data) {

        console.log(data);
        chave++;
        data_produtos_adicionados.push(
            {
                chave: chave,
                prod_id: data.prod_id,
                prod_ean: data.ean,
                prod_descr:data.descr.toUpperCase(),
                prod_und: data.und.toUpperCase(),
                prod_preco:  data.preco,
                prod_tipo_preco: data.tipoPreco,
                prod_desconto: 0,
                prod_qtde: 1,
                prod_vlr_total: data.preco,
                entrega: '1=Entregue',
                permite_desconto:data.permite_desconto,
                desconto_maximo:data.desconto_maximo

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

    function atualizarBotoes() {
    if (data_produtos_adicionados.length === 0) {
        $('.btnAcao').hide();
    } else {
        $('.btnAcao').show();
    }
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

    function gerarCtaReceber(qtdeParcelas = null) {

        //verifica se o cliente está cadastrado
        if (array_cliente.length < 1) {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Impossível lançar Contas a Receber com Cliente sem cadastro!',
            });

            return false;
        }


        // ==============================
        // VERIFICA O VALOR
        // ==============================
        let vlrDigitado = $('#vlr-receber').val().replace(/\,/g, '');

        if (vlrDigitado === '' || parseFloat(vlrDigitado) <= 0) {

            // se não foi informado o valor da parcela, dividir o valor total pelo número de parcelas
            if (qtdeParcelas !== null && qtdeParcelas > 1) {

                let total = parseFloat($('#total_duplicata').val().replace(/\,/g, ''));

                if (isNaN(total) || total <= 0) {

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: 'Informe um valor ou total válido!',
                    });

                    return false;
                }

                let vlrParcelaCalc = (total / qtdeParcelas).toFixed(2);
                $('#vlr-receber').val(vlrParcelaCalc.replace(/\,/g, ''));
                vlrDigitado = vlrParcelaCalc;

            } else {

                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Informe um valor ou quantidade de parcelas!',
                });

                return false;
            }
        }


        // ==============================
        // VALIDA OU CRIA A DATA
        // ==============================
        let dataVcto = $('#dt-vcto').val();

        if (validaDATAstr(dataVcto) === false) {

            // gerar automaticamente uma data com intervalos de 30 dias
            let hoje = new Date();
            hoje.setDate(hoje.getDate() + 30);
            let dtAuto = hoje.toISOString().slice(0, 10);

            $('#dt-vcto').val(dtAuto);
            dataVcto = dtAuto;
        }


        // ==============================
        // VERIFICA DATA DUPLICADA
        // ==============================
        var return_data = arr_cta_receber.find(data => data.dt_vcto === dataVcto);
        if (typeof return_data !== 'undefined') {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Parcela já informada para esta DATA!',
            });

            return false;
        }


        // ==============================
        // PREPARA O LANÇAMENTO
        // ==============================
        var tp_crediario = $("#tp-crediario option:selected").text();
        var ccusto = $("#centro_custo_receber").val();
        chave_receber++;

        arr_cta_receber.push({
            chavereceber: chave_receber,
            vlr_parcela: vlrDigitado,
            tipo: tp_crediario,
            dt_vcto: dataVcto,
            custo: ccusto
        });

        listar_contas();
        soma_vlr_recebido();
        calcula_duplicata();


        // ==============================
        // GERA PRÓXIMA DATA AUTOMÁTICA (30 dias após a última)
        // ==============================
        let novaData;

        if (!dataVcto) {
            novaData = new Date();
        } else {
            novaData = new Date(dataVcto + "T00:00:00");
        }

        novaData.setDate(novaData.getDate() + 30);

        let dtProx = novaData.toISOString().slice(0, 10);
        $('#dt-vcto').val(dtProx);


        // ==============================
        // SE FOI PASSADO qtdeParcelas, GERAR AUTOMATICAMENTE
        // ==============================
        if (qtdeParcelas !== null && qtdeParcelas > 1) {

            for (let i = 2; i <= qtdeParcelas; i++) {

                gerarCtaReceber(); // gera a próxima parcela individualmente

            }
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

    atualizarBotoes();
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

    function orcamentoWhatsApp(hash,telefone){

                // Definição dos textos com emojis
            const saudacoes = "\u{1F44B} Olá! Nós do *Lider Materiais para Construção* somos gratos por sua visita em nossa loja! \u{1F3E0} \u{2728}";

            const promocoes = BASE_URL + 'api/autorizaPromocoes/' + hash;
            const urlOrcamento = BASE_URL + 'api/printOrcamentoV2/' + hash;

            // Montagem da mensagem estruturada
           var mensagem = saudacoes + '\n\n' +
                '\uD83D\uDCC4 *Seu Orçamento:* \n' + 
                'Clique no link abaixo \uD83D\uDC47 para visualizar:\n' + 
                urlOrcamento + '\n\n' +
                '\uD83D\uDCE2 *Novidades e Ofertas:* \n' + 
                'Gostaria de receber avisos de nossas promoções? Clique aqui:\uD83D\uDC47 \n' + 
                promocoes + '\n\n' +
                'Ficamos à disposição! \u2705';
                
            // Definição do link do WhatsApp
            var linkBase = "https://wa.me/55" + telefone;

            // Codificação (o encodeURIComponent cuida dos emojis perfeitamente)
            var mensagemCodificada = encodeURIComponent(mensagem);

            // Atualiza o link no HTML
            $('#whatsApp_Orcamento').attr('href', linkBase + "?text=" + mensagemCodificada);

    }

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

