$(document).ready(function(){

    $('.money').mask('#.##0,00', {reverse: true});
    $('.money2').mask('#,##0.00', {reverse: true});
    $('.money3').mask('#.##0.00', {reverse: true});
    $('.cep').mask('00000-000');
    $('.pws').mask('#'),{reverse:true};
    $('.cpf').mask('000.000.000-00', {reverse: true});
    $('.pis').mask('000.00000.00-0', {reverse: true});
    $('.cnpj').mask('00.000.000/0000-00', {reverse: true});
    $('.phone_with_ddd').mask('(00) 90000-0000');
    $('.uf').mask('AA');
    $('.selectonfocus').mask("00000000", {selectOnFocus: true});

    var SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
            spOptions = {
                onKeyPress: function (val, e, field, options) {
                    field.mask(SPMaskBehavior.apply({}, arguments), options);
                }
            };

    $('.sp_celphones').mask(SPMaskBehavior, spOptions);



    arr_buscar_prod = [];
    data_produtos_adicionados = [];
    arr_sabores = [];
    arr_adicionais = [];
    
    var chave = 0;
    var chave_adicional = 0;
    var dinheiro =0;
    var grupo_id = 0;

        $("#prod-qtde").change(function(){
            var total = $("#prod-vlr").val() * $("#prod-qtde").val()
            var adicional = $('#prod-vlr-adicionais').val();
            
            $("#prod-total").val(  total  );
            
            $("#prod-vlr-produto").val(total)
            $("#prod-total-pagar").val( parseFloat(total) + parseFloat(adicional));
            
        });
        
        $("#btn-adicionar-prod").click(function(){
            incluir_produtos();
        });

        $("#btn-finalizar-pedido").click(function(){
            
            if(data_produtos_adicionados.length === 0){
                
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'Impossivel Finalizar Venda. Movito: Não há produtos no Pedido',
                });
                
                return false;
            }
          
            
            
            
           $("#cpf-cliente").val("000.000.000-00"); 
           $("#nome-cliente").val("Consumidor"); 
           
           
           const total = data_produtos_adicionados.reduce((prevVal, elem)=> prevVal + parseFloat(elem.prod_vlr_total),0);
           const adicionais = data_produtos_adicionados.reduce((prevVal, elem)=> prevVal + parseFloat(elem.prod_adicionais),0);
           const produtos = parseFloat(total) - parseFloat(adicionais)

            $('#pgto-prod-total').val(produtos);
            $('#pgto-adicional-total').val(adicionais);
            $('#pgto-total-pagar').val(total);
           
            $('#dinheiro_recebido').val("");
            $('#cartao').val("");
            $('#cartao_debito').val("");
            $('#pix').val("");
            
            $("#pgto-prod-total").prop( "readonly", true );
            $("#pgto-adicional-total").prop( "readonly", true );
            $("#pgto-total-pagar").prop( "readonly", true );
            
            $('#dinheiro_recebido').focus();
           
        });
        
        $('#dinheiro_recebido').change(function(){
            calcula_troco();
        });
        $('#cartao').change(function(){
            calcula_troco();
        });
        $('#cartao_debito').change(function(){
            calcula_troco();
        });
        $('#pix').change(function(){
            calcula_troco();
        });

        $("#btn-gravar-pedido").click(function(){
           
            var recebido = parseFloat($('#dinheiro_recebido').val()) + parseFloat($('#cartao').val()) + parseFloat($('#cartao_debito').val()) + parseFloat($('#pix').val());
            var total = parseFloat($('#pgto-total-pagar').val());
            
            if ( recebido < total){
                
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Opss!',
                    html: 'A Somatória dos Valores Recebido é Menor que o Total da Venda',
                });
                
            } else {
                	
               enviar_balcao();         
                        
               //$("form").submit();               
               
               
                        $.ajax({
                                    url: BASE_URL + 'foodpdv/add_venda_balcao',
                                    type: 'POST',
                                    data:  $('.frm-pedido').serialize(),
                                    success: function (data) {

                                        console.log(data);
                                        $('#modal-finalizar').modal('hide');
                                           
                                        $(location).attr('href', BASE_URL + 'fatura/imprimir/'+data);   

                                    },
                                    error: function (data){
                
                                        Swal.fire({
                                            icon: 'error',
                                            width: 300,
                                            title: 'Opss!',
                                            html: 'Erro ao Gravar Venda',
                                        });
                
                                    }
                        });
                     
               
            }
            
        });    
        
        $('#btn-lanca-despesas').click(function(){
               
                        $.ajax({
                            url: BASE_URL + 'ccxdespesas/addajax',
                            type: 'POST',
                            data:  $('.frm-despesas').serialize(),
                                success: function (data) {

                                    $('#modal-despesas').modal('hide');
                                },
                                error: function (data){
                                    Swal.fire({
                                        icon: 'error',
                                        width: 300,
                                        title: 'Opss!',
                                        html: 'Erro ao Gravar Despesas',
                                    });
                                }
                        });
            
        })
    
        $("#btn-adicionar-adicionais").click(function(){
                                   
            incluir_adicionais();
            
            listar_adicionais();
            
            calcula_adicionais();

            calcula_totais_prod();
            
        });

        $("#btn-listar_produtos").click(function(){
            listar_produtos();
        });
        
        /*Deleta o produto da venda*/
        $('#produtos_tabela').on('click', '.btn-remove', function () {

            var linha = $(this).closest('tr');
            var celula = linha.find('.chave').text();



             removerPorId(data_produtos_adicionados, celula);

             $(this).parent().parent().remove();
             
             calcula_venda();


        });
        
        /*Deleta o adicionais da venda*/
        $('#adicionais_tabela').on('click', '.btn-remove-adicionais', function () {

            var linha = $(this).closest('tr');
            var celula = linha.find('.chaveadicionais').text();
             
             removerADICIONAIS(arr_adicionais, celula);

             $(this).parent().parent().remove();
             
             calcula_adicionais();
             
             calcula_totais_prod();
             
        });
        
        $('#prod-grupo').on('click', '.btn-adicionar-prod', function () {

            chave_adicional = 0;
            
            arr_adicionais =[];
            $('#adicionais-adicionados tbody').empty();     
            
                        var id  = $(this)                       // $(this) representa o checkbox
                            .parent()              // Navega para o elemento pai (td)
                            .parent()              // Navega para o pai de td (tr)
                            .find(':nth-child(1)') // Encontra o elemento do seletor
                            .html();              
                    
                        var nome  = $(this)                       // $(this) representa o checkbox
                            .parent()              // Navega para o elemento pai (td)
                            .parent()              // Navega para o pai de td (tr)
                            .find(':nth-child(2)') // Encontra o elemento do seletor
                            .html();              
                    
                        var valor  = $(this)                       // $(this) representa o checkbox
                            .parent()              // Navega para o elemento pai (td)
                            .parent()              // Navega para o pai de td (tr)
                            .find(':nth-child(3)') // Encontra o elemento do seletor
                            .html();              
                    
                    
            $("#prod-select").val(nome);
            $("#prod-vlr").val(valor);
            $("#prod-qtde").val(1);
            $("#prod-total").val(valor * 1);
            $("#prod-id").val(id);
            
            $("#prod-vlr-produto").val(valor);
            $("#prod-vlr-adicionais").val(0);
            $("#prod-total-pagar").val(valor);

        });   
    
        $("button.grupo").click(function () {

           var grupo = $(this).val();
           
           grupo_id = grupo;

            $.ajax({
                    url: BASE_URL + 'foodpdv/buscar_produtos',
                    dataType: "json",
                    type: 'POST',
                    data: {
                        pesq: grupo,

                    },
                    success: function (data) {
                            // transferindo dados do Array local para array externo DATA_PRODUTOS_DB

                            arr_buscar_prod = [];
                            
                            // coloca dados externos no array jquery
                            arr_buscar_prod = data;


                            $('#prod-grupo tbody').empty();      

                             for(var i=0; i < arr_buscar_prod.length; i++){

                                chave++;

                                 var $tr = $("<tr class='linha'></tr>");
                                 
                                 var $tdCHAVE = $("<td style='width: 1px; color:#fff' class='chave' name='chave[]' value="+ arr_buscar_prod[i]['prod_id'] +" ></td>");
                                 var $tdProduto = $("<td style='width: 350px;' class='prod_descr' name='prod_descr[]' data-name=" + arr_buscar_prod[i]['prod_descr'] +"></td>");
                                 var $tdValor = $("<td style='width: 50px; text-align: right' class='money2 valor[]' name='preco[]' value="+ arr_buscar_prod[i]['prod_preco'] +"></td>");
                                 var $btnADICIONA = $("<td style='width: 80px; text-align: center;'><button type='button' title='Adicionar Item Pedido' class='btn-adicionar-prod btn btn-sm btn-success' data-toggle='modal' data-target='#modal-adicionar-prod'><i class='fas fa-plus'></i></button></td>");

                                 $tdCHAVE.text(arr_buscar_prod[i]['prod_id']);
                                 $tdProduto.text(arr_buscar_prod[i]['prod_descr']);        
                                 $tdValor.text(arr_buscar_prod[i]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2}));        

                                 $tr.append($tdCHAVE);
                                 $tr.append($tdProduto);
                                 $tr.append($tdValor);
                                 $tr.append($btnADICIONA);

                                 $("#prod-grupo tbody").append($tr);


                             };
                             
                             // Busca Sabores do Grupo
                              $.ajax({
                                    url: BASE_URL + 'foodpdv/buscar_sabores',
                                    dataType: "json",
                                    type: 'POST',
                                    data: {
                                        pesq: grupo,

                                    },
                                    success: function (data) {
                                            // transferindo dados do Array local para array externo DATA_PRODUTOS_DB


                                            if(data[0]['sabor_id'] > 0){
                                                
                                                arr_sabores = [];
                                                arr_sabores = data;
                                                
                                                var selectbox = $('#sabores');
                                                selectbox.find('option').remove();
                                                $.each(data, function (i, d) {
                                                    $('<option>').val(d.sabor_id).text(d.sabor_descr).appendTo(selectbox);
                                                });

                                                $("#select-sabor").show();
                                                
                                                
                                            } else {

                                                var selectbox = $('#sabores');
                                                selectbox.find('option').remove();
                                                
                                                $("#select-sabor").hide();

                                            }

                                    },
                                    error: function (data){
                                        console.log(data);
                                    }
                            });
                            
                             // fim buscar Sabores
                             
                             // bucar Adicionais
                              $.ajax({
                                    url: BASE_URL + 'foodpdv/buscar_adicionais',
                                    dataType: "json",
                                    type: 'POST',
                                    data: {
                                        pesq: grupo,

                                    },
                                    success: function (data) {
                                            // transferindo dados do Array local para array externo DATA_PRODUTOS_DB

                                            
                                            if(data[0]['adicional_id'] > 0){
                                                
                                                var selectbox_adicional = $('#select-adicionais');
                                                selectbox_adicional.find('option').remove();
                                                $.each(data, function (i, d) {
                                                    $('<option>').val(d.adicional_id).text(d.adicional_descr).appendTo(selectbox_adicional);
                                                });

                                                $("#area-adicionais").show();
                                                $("#adicionais-adicionados").show();
                                                
                                                
                                            } else {

                                                var selectbox_adicional = $('#select-adicionais');
                                                selectbox_adicional.find('option').remove();
                                                
                                                $("#area-adicionais").hide();
                                                $("#adicionais-adicionados").hide();

                                            }

                                    },
                                    error: function (data){
                                        console.log(data);
                                    }
                            });
                            
                            // fim busca adicionais

                    },
                    error: function (data){
                        console.log(data);
                    }
            });
                

        });            

        
        function calcula_venda(){

            const total_prod = data_produtos_adicionados.reduce((prevVal, elem)=> prevVal + parseFloat(elem.prod_vlr_total),0);

            $('#cab_tot_contrato').val(parseFloat(total_prod).toFixed(2)).mask('#,##0.00', {reverse: true});


        };
        
        function calcula_adicionais(){

            $('#prod-vlr-adicionais').val("");   

            var total_adicionais = 0;
            total_adicionais = arr_adicionais.reduce((prevVal, elem)=> prevVal + parseFloat(elem.adicional_vlr),0);

            $('#prod-vlr-adicionais').val(parseFloat(total_adicionais).toFixed(2)).mask('#,##0.00', {reverse: true});


        };
        
        function calcula_totais_prod(){

            var total_adicionais =  parseFloat($('#prod-vlr-adicionais').val() != '' ? $('#prod-vlr-adicionais').val() : 0 );
            var total_produtos =  parseFloat($('#prod-vlr-produto').val() != '' ? $('#prod-vlr-produto').val() : 0 );

            $('#prod-total-pagar').val(total_adicionais+total_produtos);


        };
        
        function removerPorId(array, chave) {
            var result = array.filter(function(el) {
              return el.chave == chave;
            });

            for(var elemento of result){
              var index = array.indexOf(elemento);    
              array.splice(index, 1);
            }
        };
        
        function removerADICIONAIS(array, chave) {
            var result = array.filter(function(el) {
              return el.chaveadicionais == chave;
            });

            for(var elemento of result){
              var index = array.indexOf(elemento);    
              array.splice(index, 1);
            }
        };
        
        function listar_produtos(){
           var array = [];
           
           array = data_produtos_adicionados;
            
           $('#produtos-adicionados tbody').empty();      
        
            for(var i=0; i < array.length; i++){

                var $tr = $("<tr class='linha' ></tr>");

                var $tdCHAVE = $("<td style='width: 50px;' class='chave' name='chave[]' value="+ array[i]['chave'] +" ></td>");
                var $tdID = $("<td style='width: 150px; name='prod_id[]' value=" + array[i]['prod_id'] +"></td>");
                var $tdNOME = $("<td style='width: 400px;' name='prod_descr[]' value=" + array[i]['prod_descr'] +"></td>");
                var $tdPRECO = $("<td style='width: 100px; text-align: right;' class='money2' name='preco_preco[]' value="+ array[i]['prod_preco'] +" ></td>");
                var $tdQTDE = $("<td style='width: 50px; text-align: right;' class='money2' name='prod_qtde[]'value="+ array[i]['prod_qtde'] +" ></td>");
                var $tdADICIONAL = $("<td style='width: 50px; text-align: right;' class='money2' name='prod-adicional[]'value="+ array[i]['prod_adicionais'] + "></td>");
                var $tdTOTAL = $("<td style='width: 100px; text-align: right;' class='money2' name='prod_vlr_total[]' value="+ array[i]['prod_vlr_total'] +"></td>");
                var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button title='Remover o produto' class='btn-remove btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");
                

                $tdCHAVE.text((array[i]['chave']));      
                $tdID.text(array[i]['prod_id']);        
                $tdNOME.text(array[i]['prod_descr']);        
                $tdPRECO.text(array[i]['prod_preco']);        
                $tdADICIONAL.text(array[i]['prod_adicionais']);        
                $tdQTDE.text(array[i]['prod_qtde']);        
                $tdTOTAL.text(array[i]['prod_vlr_total']);        

                $tr.append($tdCHAVE); 
                $tr.append($tdID);
                $tr.append($tdNOME);
                $tr.append($tdPRECO);
                $tr.append($tdQTDE);
                $tr.append($tdADICIONAL);
                $tr.append($tdTOTAL);
                $tr.append($btnREMOVE);

                $("#produtos-adicionados tbody").append($tr);

            };
        };
        
        function listar_adicionais(){
           var array = [];
           
           array = arr_adicionais;
            
           $('#adicionais-adicionados tbody').empty();      
        
            for(var i=0; i < array.length; i++){

                var $tr = $("<tr class='linha_adicionais' ></tr>");

                var $tdCHAVE = $("<td style='width: 50px;' class='chaveadicionais' name='chaveadicionais[]' value="+ array[i]['chaveadicionais'] +" ></td>");
                var $tdID = $("<td style='width: 150px; name='adicional_id[]' value=" + array[i]['adicional_id'] +"></td>");
                var $tdNOME = $("<td style='width: 400px;' name='adicional_descr[]' value=" + array[i]['adicional_descr'] +"></td>");
                var $tdPRECO = $("<td style='width: 100px; text-align: right;' class='money2' name='adicional_vlr[]' value="+ array[i]['adicional_vlr'] +" ></td>");
                var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button title='Remover Adicionais do Produto' class='btn-remove-adicionais btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");
                

                $tdCHAVE.text((array[i]['chaveadicionais']));      
                $tdID.text(array[i]['adicional_id']);        
                $tdNOME.text(array[i]['adicional_descr']);        
                $tdPRECO.text(array[i]['adicional_vlr']);        

                $tr.append($tdCHAVE); 
                $tr.append($tdID);
                $tr.append($tdNOME);
                $tr.append($tdPRECO);
                $tr.append($btnREMOVE);

                $("#adicionais-adicionados tbody").append($tr);

            };
        };
        
        function incluir_produtos(){
            chave++;
           
            var adicionais = '';
            
             for(var i=0; i < arr_adicionais.length; i++){
            
                adicionais = adicionais + arr_adicionais[i]['adicional_descr'] + '/';
                
             }
 
            if(arr_adicionais.length > 0){

                data_produtos_adicionados.push(
                    {  
                        chave:chave,
                        grupo_id:grupo_id,
                        prod_id:$('#prod-id').val(),
                        prod_descr:$('#prod-select').val()+' : '+$('#sabores :selected').text() + 'Adicionais('+adicionais+') ('+ $("#prod-vlr-adicionais").val() +')',
                        prod_preco:$('#prod-vlr').val(),
                        prod_qtde:$('#prod-qtde').val(),
                        prod_adicionais:$('#prod-vlr-adicionais').val(),
                        prod_vlr_total:$('#prod-total-pagar').val()
                    }
                );

            } else {
                data_produtos_adicionados.push(
                    {  
                        chave:chave,
                        grupo_id:grupo_id,  
                        prod_id:$('#prod-id').val(),
                        prod_descr:$('#prod-select').val()+' : '+$('#sabores :selected').text(),
                        prod_preco:$('#prod-vlr').val(),
                        prod_qtde:$('#prod-qtde').val(),
                        prod_adicionais:0,
                        prod_vlr_total:$('#prod-total-pagar').val()
                    }
                );

            };
            
            $('#prod_descr').val("");
            $('#prod_preco').val("");
            $('#prod_desconto').val("");
            $('#prod_qtde').val("");
            $('#prod_vlr_total').val("");
            $('#prod_vlr_produto').val("");
            $('#prod_vlr_adicionais').val("");
            $('#prod_total_pagar').val("");
            
            calcula_venda();
            
            arr_adicionais = [];
            
            $('#adicionais_tabela').empty();
            
        };
   
        function incluir_adicionais(){
            chave_adicional++;

            arr_adicionais.push(
                {  
                    chaveadicionais:chave_adicional,
                    adicional_id:$('#select-adicionais').val(),
                    adicional_descr:$('#select-adicionais :selected').text(),
                    adicional_vlr:2,
                }
            );

   
        };
        
        function calcula_troco(){
            
            dinheiro = 0;
            
            var cartao = $('#cartao').val();
            var cartao_debito = $('#cartao_debito').val();
            var dinheiro_recebido = $('#dinheiro_recebido').val();
            var pix = $('#pix').val();
            
            // valida se o campo está zedado
            if(cartao === ''){
                cartao = 0;
            };
            if(cartao_debito === ''){
                cartao_debito = 0;
            };
            if(dinheiro_recebido === ''){
                dinheiro_recebido = 0
            };
            if(pix === ''){
                pix = 0
            }

            
            var recebido = parseFloat(dinheiro_recebido) + parseFloat(cartao) + parseFloat(cartao_debito) + parseFloat(pix);
            var total = parseFloat($('#pgto-total-pagar').val());
            var troco = parseFloat(recebido - total).toFixed(2);
            
            $('#troco').val(troco);
            
            var soma = parseFloat(cartao) + parseFloat(cartao_debito) + parseFloat(pix);
            
            dinheiro = parseFloat(total - soma);
            
            
        }
        
        function enviar_balcao(){
            
            
            var cartao = $('#cartao').val();
            var cartao_debito = $('#cartao_debito').val();
            var dinheiro_recebido = $('#dinheiro_recebido').val();
            var pix = $('#pix').val();
            var tx_delivery = $('#tx_delivery').val();
            
            // valida se o campo está zedado
            if(cartao === ''){
                cartao = 0;
            };
            if(cartao_debito === ''){
                cartao_debito = 0;
            };
            if(dinheiro_recebido === ''){
                dinheiro_recebido = 0
            };
            if(pix === ''){
                pix = 0
            }
            if(tx_delivery === ''){
                tx_delivery = 0
            }


        
         $('#dadosfinaliza').empty();
        
            var dadosfinaliza = '<div> \
                                  <input type="hidden" name="cliente_id" value="0" readonly> \
                                  <input type="hidden" name="cliente_cpf_cnpj" value="'+$('#cpf-cliente').val() +'" readonly> \
                                  <input type="hidden" name="cliente_nome" value="'+$('#nome-cliente').val() +'" readonly> \
                                  <input type="hidden" name="qtde_itens" value="'+data_produtos_adicionados.length+'">\
                                  <input type="hidden" name="total_adicioais" value="'+ $('#pgto-adicional-total').val() +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="total_prod" value="'+$('#pgto-prod-total').val()+'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="total_pagar" value="'+ $('#pgto-total-pagar').val() +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="cartao" value="'+ cartao +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="cartao_debito" value="'+ cartao_debito +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="pix" value="'+ pix +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="troco" value="'+$('#troco').val()+'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="dinheiro_recebido" value="'+ dinheiro_recebido +'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="dinheiro" value="'+dinheiro+'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="tx_delivery" value="'+tx_delivery+'" data-format="R$ 0,0.00">\
                                  <input type="hidden" name="origem_fatura" value="'+$('#origem_fatura').val()+'">\
                                  <input type="hidden" name="vendedor_id" value="'+$('#vendedor_id').val()+'">';
                                  
            
            $("#dadosfinaliza").append(dadosfinaliza);
            
            
         // Monta array de produtos para envio ao PHP
         $('#produtos').empty();      
        
            for(var i=0; i < data_produtos_adicionados.length; i++){
            
               var p_adicional = data_produtos_adicionados[i]['prod_adicionais'];
               var adicional = 0;
            
            if(p_adicional == 'undefined'){
                adicional = 0;
            } else {
                adicional = data_produtos_adicionados[i]['prod_adicionais'];
            }
            
            var markup = '<li>\
                    <input type="hidden" name="grupo_id[]" value="' + data_produtos_adicionados[i]['grupo_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_id[]" value="' + data_produtos_adicionados[i]['prod_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_descr[]" value="' + data_produtos_adicionados[i]['prod_descr'] + '" readonly>\
                    <input type="hidden" name="prod_preco[]" value="' + data_produtos_adicionados[i]['prod_preco'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                    <input type="hidden" name="prod_qtde[]" value="'+ data_produtos_adicionados[i]['prod_qtde']+ '" readonly>\
                    <input type="hidden" name="desconto[]" value="0" readonly>\
                    <input type="hidden" name="prod_adicional[]" value="'+ adicional +'" data-format="0,0[.]00 %" readonly>\
                    <input type="hidden" name="prod_vlr_total[]" value="'+ data_produtos_adicionados[i]['prod_vlr_total'] +'" readonly>\
                    <input type="hidden" name="entrega[]" value="1=Entregue" readonly>\
                </li>';
            
                $("#produtos").append(markup);            
            
            };
            
            chave = 0;
        };
    

    
});

