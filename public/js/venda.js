$(document).ready(function () {
    
   
    // arrays globais
    data_produtos_db = [];
    data_produtos_adicionados = [];
    arr_cta_receber = [];
    
    array_est=[];
    ch_est =0; 
    
    arr_prod_encontrados =[];
    chaveprod =0;
    
    arr_clientes_encontrados =[];
    ch_cliente_encontrado =0;
    
    array_cliente = [];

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
    
    // variaveis entrada
    var chTipoPgto = 0;
    var array_ccx = [];

    // eventos :
    //
    
    $('#dinheiro').val('0');
    $('#cartao').val('0');
    $('#bancario').val('0');
    $('#cliente_nome').val('Consumidor Final - Cliente s/Cadastro');
    $('#cliente_cpf_cnpj').val('000.000.000-00');
    $('#cliente_id').val('0');

    $('#btn_nova_venda').click(function(){
        $(location).attr('href', BASE_URL+'fatura');
    });
    
    
    $("#prod_cod").click(function(){ $("#buscar_produtos").focus(); });
    
    $("#prod_ean").click(function(){ $("#buscar_produtos").focus(); });
    
    $("#prod_d").click(function(){ 
        
        $('#buscar-prod-descr').modal('show');
        
    });
    
    $("#pesq_prod_descr").keyup(function(){
       var dados = this.value;
       
        var n = dados.length;
        if( n > 5){
        
          $.ajax({
            url: BASE_URL + 'ajax/produtos',
            dataType: "json",
            type: 'POST',
            data:{
                 pesq: dados,
                 tipo_pesq:3,
            },
            success: function (data) {
                 
                 arr_prod_encontrados =[];
                 arr_prod_encontrados = data;
                 
                 $('#tabela_pesq_prod tbody').empty();      

                             for(var i=0; i < arr_prod_encontrados.length; i++){

                                chaveprod++;

                                 var $tr = $("<tr class='linhaprodencontrado'></tr>");
                                 
                                 var $tdCHAVE = $("<td style='width: 5px;' class='chaveprod' name='prod_id[]' value="+ arr_prod_encontrados[i]['prod_id'] +" ></td>");
                                 var $tdEAN = $("<td style='width: 8px;' class='prod_cod_barra' name='prod_cod_barra[]' value="+ arr_prod_encontrados[i]['prod_cod_barra'] +" ></td>");
                                 var $tdPRODUTO = $("<td style='width: 200px;' class='prod_descr' name='prod_descr[]' data-name=" + arr_prod_encontrados[i]['prod_descr'] +"></td>");
                                 var $tdEST = $("<td style='width: 5px;' class='qtde' name='qtde[]' value="+ arr_prod_encontrados[i]['qtde'] +"></td>");
                                 var $tdPVISTA = $("<td style='width: 30px;' class='preco_vv' name='preco_vv[]' value="+ arr_prod_encontrados[i]['preco_vv'] +"></td>");
                                 var $tdPPRAZO = $("<td style='width: 30px;' class='preco_vp' name='preco_vp[]' value="+ arr_prod_encontrados[i]['preco_vp'] +"></td>");
                                 var $btn = $("<td style='width: 50px; text-align: center;'>\n\
                                                          <button title='Adicionar Produto a Venda' class='btn-pesq-add-prod btn btn-sm btn-success'><i class='fas fa-plus-circle'></i></button>\n\
                                                          <button title='Estoque' class='btn-pesq-est-prod btn btn-sm btn-secondary'><i class='fas fa-layer-group'></i></button></td>");

                                 $tdCHAVE.text(arr_prod_encontrados[i]['prod_id']);
                                 $tdEAN.text(arr_prod_encontrados[i]['prod_cod_barra']);
                                 $tdPRODUTO.text(arr_prod_encontrados[i]['prod_descr']);        
                                 $tdEST.text(arr_prod_encontrados[i]['qtde']);        
                                 $tdPVISTA.text(arr_prod_encontrados[i]['preco_vv']);        
                                 $tdPPRAZO.text(arr_prod_encontrados[i]['preco_vp']);        

                                 $tr.append($tdCHAVE);
                                 $tr.append($tdEAN);
                                 $tr.append($tdPRODUTO);
                                 $tr.append($tdEST);
                                 $tr.append($tdPVISTA);
                                 $tr.append($tdPPRAZO);
                                 $tr.append($btn);

                                 $("#tabela_pesq_prod tbody").append($tr);

                             };
                 
            }
          });
        } 
    });
    
    $("#dinheiro").keyup(function(){
       
         soma_vlr_recebido();
       
    });
    $("#cartao").keyup(function(){
       
         soma_vlr_recebido();
         
    });
    $("#bancario").keyup(function(){
       
         soma_vlr_recebido();
       
       
        
        
         
    });
    
    $("#modal-cliente-nome").keyup(function(){
       var dados = this.value;
        
          $.ajax({
            url: BASE_URL + 'fatura/buscar_clientes_ajax',
            dataType: "json",
            type: 'POST',
            data:{
                 cliente_nome: dados
            },
            success: function (data) {
                 
                 arr_clientes_encontrados =[];
                 arr_clientes_encontrados = data;
                 
                 $('#tabela-modal-clientes-encontrados tbody').empty();      

                             for(var i=0; i < arr_clientes_encontrados.length; i++){

                                ch_cliente_encontrado++;

                                 var $tr = $("<tr class='linhaclienteencontrado'></tr>");
                                 
                                 var $tdCHAVE = $("<td style='width: 5px;' class='ch_cliente_encontrado' name='cliente_id[]' value="+ arr_clientes_encontrados[i]['cliente_id'] +" ></td>");
                                 var $tdCLIENTE = $("<td style='width: 200px;' class='cliente_nome' name='cliente_nome[]' data-name=" + arr_clientes_encontrados[i]['cliente_nome'] +"></td>");
                                 var $tdCPF = $("<td style='width: 10px;' class='cliente_cpf_cnpj' name='cliente_cpf_cnpj[]' value="+ arr_clientes_encontrados[i]['cliente_cpf_cnpj'] +"></td>");
                                 var $tdCidade = $("<td style='width: 20px;' class='cliente_xmunicipio' name='cliente_xmunicipio[]' value="+ arr_clientes_encontrados[i]['cliente_xmunicipio'] +"></td>");
                                 var $tdFone = $("<td style='width: 20px;' class='cliente_fone' name='cliente_fone[]' value="+ arr_clientes_encontrados[i]['cliente_fone'] +"></td>");

                                 var $btn = $("<td style='width: 10px; text-align: center;'>\n\
                                                          <button title='Adicionar Cliente a Venda' class='btn-pesq-add-cliente btn btn-sm btn-success'><i class='fas fa-plus-circle'></i></button></td>");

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

    $("#buscar_produtos").keypress(function(Event){
        

        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
        
                event.preventDefault();
             
             
                $('#dinheiro').val('0');
                $('#cartao').val('0');
                $('#bancario').val('0');

            
            var pesq = $("#buscar_produtos").val()

            if ($("#prod_cod").is(':checked')){ //-> cheka se o radio button Codigo está selecionado
                var tipo_pesq = $("#prod_cod").val();
            };
            if ($("#prod_ean").is(':checked')){ //-> cheka se o radio button EAN está selecionado
               var tipo_pesq = $("#prod_ean").val();
            };
           
            if(tipo_pesq == 1 || tipo_pesq == 2){
                
                
            
                $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: pesq,
                    tipo_pesq: tipo_pesq,

                },
                success: function (data) {
                    
                    if( data[0]['prod_descr'] == 'Produto não Encontrado'){
                        
                            Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                            });

                        return false;
                        
                    } else {
                        
                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        data_produtos_db = data;
                        
             
                        prod_preco = data[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2});
                        
                        $("#prod_descr").val(data[0]['prod_descr']);
                        $("#prod_preco").val(data[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2}));
                        $("#prod_desconto").val(0);
                        $("#prod_qtde").val('1');
                        
                        calcula_item(prod_preco,0,1);
                        
                        $("#buscar_produtos").val("");
                        
                        $('#prod_qtde').focus();
                        
                        
                    }
                    
                },
                error: function(data){
                    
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
      
    });
    
    $("#btn-buscar-prod").click(function(){

            $('#dinheiro').val('0');
            $('#cartao').val('0');
            $('#bancario').val('0');
        
            
            
            var pesq = $("#buscar_produtos").val()

            if ($("#prod_cod").is(':checked')){ //-> cheka se o radio button Codigo está selecionado
                var tipo_pesq = $("#prod_cod").val();
            };
            if ($("#prod_ean").is(':checked')){ //-> cheka se o radio button EAN está selecionado
               var tipo_pesq = $("#prod_ean").val();
            };
            
            if(tipo_pesq != 3){
            
                event.preventDefault();
            
                $.ajax({
                url: BASE_URL + 'ajax/produtos',
                dataType: "json",
                type: 'POST',
                data: {
                    pesq: pesq,
                    tipo_pesq: tipo_pesq,

                },
                success: function (data) {
                    
                    if( data[0]['prod_descr'] == 'Produto não Encontrado'){
                        
                            Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: '<strong style="color: #ff0000">Produto não Encontrado</strong>',
                            });

                        return false;
                        
                    } else {
                        
                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        data_produtos_db = data;
                        
             
                        prod_preco = data[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2});
                        
                        $("#prod_descr").val(data[0]['prod_descr']);
                        $("#prod_preco").val(data[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2}));
                        $("#prod_desconto").val(0);
                        $("#prod_qtde").val('1');
                        
                        calcula_item(prod_preco,0,1);
                        
                        $("#buscar_produtos").val("");
                        
                        $('#prod_qtde').focus();
                        
                        
                    }
                    
                },
                error: function(data){
                    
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

    $("#prod_qtde").keypress(function(Event){
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();

            calcula_item(
 
                       $("#prod_preco").val(),
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val()
                               
            );

           $('#btn-incluir-produtos').click();

        };
        
    });   

    $("#vlr-receber").keypress(function(Event){
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
            
            if(ult_data == 0){
               var data = new Date ;
            } else {
               var data = $('#dt-vcto').val();
            }
            

            $('#dt-vcto').val(dt_vcto(data));                
                
            
            $('#dt-vcto').focus();
            
        };
        
    });   
    
    $("#dt-vcto").keypress(function(Event){
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();

            lancar_cta_receber();
            calcula_duplicata();
            
        };
        
    });   
    
    // função para atualizar o preco de venda conforme o selecionado no campo TIPO PREÇO
    $( "#tipo_preco" ).change(function() { calcula_item_tipo_preco(); });
    
    // calcula vlr recebido e maca entrada
    
    // Validações proibitivas da Tecla ENTER
    
    $( "#cliente_cpf_cnpj" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#cliente_nome" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#cartao" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#bancario" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#dinheiro" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#dt_venda" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#total_prod" ).keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#total_desconto").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#total_pagar").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#prod_vlr_total").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#prod_desconto").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    $( "#prod_preco").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });

    $( "#total_entrada").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    
    $( "#total_receber").keypress(function(event) {
        
        var keycode = (event.keyCode ? event.keyCode : event.which);
	    if(keycode == '13'){
            
            event.preventDefault();
        }; 
      
    });
    
    
    $( "#prod_preco").prop('readonly',false);
    $( "#total_pagar").prop('readonly',false);
    $( "#total_prod").prop('readonly',false);
   
    
    // Fim das Validações Proibitivas
    
    $("#prod_desconto").keyup(function(){
       
                calcula_item(
 
                       $("#prod_preco").val(),
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val()
                               
                )
        
        
        
    });
    
    $("#prod_desconto").change(function(){
      
        if($('#prod_desconto').val() == ''){
            $('#prod_desconto').val('0');
        }
         
    });
    
    $("#prod_qtde").change(function(){
       
                calcula_item(
 
                       $("#prod_preco").val(),
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val()
                               
                )
        
        
    });
 
    $("#btn-incluir-produtos").click(function(){ incluir_produtos();});
    
    $('#btn-pesq-add-cliente').click(function(){
        
        $('#modal-buscar-clientes').modal('show');
        
    });
    
    $("#btn-lancar-contas").click(function(){ lancar_cta_receber(); });
    
    $('#btn-listar_produtos').click(function(){ listar_produtos(); });
    
    $('#btn-listar-contas').click(function(){ listar_contas(); });
    
    $('#btn-grava-venda').click(function () {

        calcula_duplicata();
       
        var count = data_produtos_adicionados.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Produto adicionado à Venda!</strong>',
            });
            
            return false;
            
        }
        
        enviar_balcao();
      
    });
    
    $('#btn-gravar-orcamento').click(function(){
       
        calcula_duplicata();
       
        var count = data_produtos_adicionados.length;
        if (count < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Nenhum Produto adicionado ao Orçamento!</strong>',
            });
            
            return false;
            
        }
        
        enviar_orcamento(); 
        
        
    });
   
    $('#btn-pesq-remove-cliente').click(function () {

      $('#cliente_nome').val('Consumidor Final - Cliente s/Cadastro');
      $('#cliente_cpf_cnpj').val('000.000.000-00');
      $('#cliente_id').val('0');
      
      arr_cta_receber = [];
      array_cliente = [];
      
      calcula_duplicata();
      
      $("#cliente_nome").prop('readonly',false);
      $("#cliente_cpf_cnpj").prop('readonly',false);
      
    
    });
    
    $('#btn-pesq-novo-cliente').click(function () {

          $('#modal-cad-cliente').modal('show');
    
    });
    
    $('#form-novo-cliente').submit(function(e){
        
        e.preventDefault();
        
        $.ajax({
            url: BASE_URL + 'Clientes/add_ajax',
            dataType: "json",
            type: 'POST',
            data:$('#form-novo-cliente').serialize(),
            success: function (data) {
                
                if(data[0]['status']){
                
                    if(data[0]['status'] == 'CADASTRADO'){
                        Swal.fire({
                            icon: 'success',
                            width: 300,
                            title: 'Sucesso!',
                            html: 'Cliente cadastrado com sucesso!',
                        });    
                    }
                }
                
            },
            error:function(data){
                console.log(data);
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
    $('#lanca-entrada-venda').click(function(){

        $('#modalEntrada-Venda').modal('show');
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
            custo: $('#ccusto_pgto_entrada option:selected').val(),
        });

        console.log(array_ccx);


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
    
    });
    
    /*Inclui Produtos Pesquisados por descricao na venda*/
    $('#dados_prod_encontrados').on('click', '.btn-pesq-add-prod', function () {

        $('#dinheiro').val('0');
        $('#cartao').val('0');
        $('#bancario').val('0');
        
        
        var pesq_prod_id  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_prod_ean  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_prod_descr  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(3)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_preco_vv  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(5)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_preco_vp  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(6)') // Encontra o elemento do seletor
                    .html();              
        
        
        data_produtos_db.push(
                {
        
                    prod_id:pesq_prod_id,
                    prod_cod_barra:pesq_prod_ean,
                    prod_descr:pesq_prod_descr,
                    preco_vv:pesq_preco_vv,
                    preco_vp:pesq_preco_vp,
                    
                }
        );

        prod_preco = data_produtos_db[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2});
                        
        $("#prod_descr").val(data_produtos_db[0]['prod_descr']);
        $("#prod_preco").val(data_produtos_db[0]['preco_vv'].toLocaleString('pt-BR', { minimumFractionDigits: 2}));
        $("#prod_desconto").val(0);
        $("#prod_qtde").val('1');
                        
        calcula_item(prod_preco,0,1);
                        
        $("#buscar-prod-descr").modal('hide');
        
        // zera dados do Modal (buscar-prod-descr)
        arr_prod_encontrados =[];
        $('#tabela_pesq_prod tbody').empty();      
        $('#pesq_prod_descr').empty();      
        

                        
        $('#prod_qtde').focus();
                        
        
        
    
    });
    
    /* Pesquisa Estoque de Filiais*/ 
    $('#dados_prod_encontrados').on('click', '.btn-pesq-est-prod', function (){
        
          var prod_id  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();              
        
          var prod_nome  = $(this)             // $(this) representa o checkbox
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
                    
                    if( data[0]['filial_id'] == '0'){
                        
                            Swal.fire({
                                icon: 'error',
                                width: 300,
                                title: 'Opss!',
                                html: '<strong style="color: #ff0000">Estoques do Produto não encontrado</strong>',
                            });

                        return false;
                        
                    } else {
                        
                        // transferindo dados do Array local para array externo DATA_PRODUTOS_DB
                        array_est=[];
                        ch_est =0;
                        
                        array_est = data;
                        
                        $('#tabela-modal-pesq-est-prod tbody').empty();      

                             for(var i=0; i < array_est.length; i++){

                                ch_est++;

                                 var $tr = $("<tr class='linhaestprod'></tr>");
                                 
                                 var $tdCHAVE = $("<td style='width: 5px;' class='ch_est' name='filial_id[]' value="+ array_est[i]['filial_id'] +" ></td>");
                                 var $tdFILIAL = $("<td style='width: 200px;' class='filial_nome_fantasia' name='filial_nome_fantasia[]' data-name=" + array_est[i]['filial_nome_fantasia'] +"></td>");
                                 var $tdEST = $("<td style='width: 5px;' class='qtde' name='qtde[]' value="+ array_est[i]['qtde'] +"></td>");
                              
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
                error: function(data){
                    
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

        $('#cliente_nome').val('');
        $('#cliente_cpf_cnpj').val('');
        
        var pesq_cliente_id  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_cliente_nome  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(2)') // Encontra o elemento do seletor
                    .html();              
        
        var pesq_cliente_cpf_cnpj  = $(this)             // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(3)') // Encontra o elemento do seletor
                    .html();              

        array_cliente = [];
        
        array_cliente.push(
                {
                    cliente_id:pesq_cliente_id,
                    cliente_nome:pesq_cliente_nome,
                    cliente_cpf_cnpj:pesq_cliente_cpf_cnpj,
                }
        );
                        
        $("#cliente_nome").val(array_cliente[0]['cliente_nome']);
        $("#cliente_cpf_cnpj").val(array_cliente[0]['cliente_cpf_cnpj']);
        $("#cliente_id").val(array_cliente[0]['cliente_id']);
        
        $("#cliente_nome").prop('readonly',true);
        $("#cliente_cpf_cnpj").prop('readonly',true);
        
        $("#modal-buscar-clientes").modal('hide');
        
        // zera dados do Modal (buscar-prod-descr)
        arr_clientes_encontrados =[];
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

        var largura =600;
        var altura = 600;


        var esquerda = (window.screen.width - largura)/2;
        var topo = (window.screen.height - altura)/2;

        pg = window.open(pagina,'','height=' + altura + ', width=' + largura + ', top=' + topo + ', left=' + esquerda);
        pg.print(); 
        pg = window.close();
    });
    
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
    
    
    // funções :
       
    function calcula_item_tipo_preco(){
        var tipo =  $("#tipo_preco option:selected" ).text();
       
           if(tipo == 'Avista'){
               $("#prod_preco").val(data_produtos_db[0]['preco_vv']);
               
                calcula_item(
 
                       data_produtos_db[0]['preco_vv'],
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val()
                               
                )
               
            }
           if(tipo == 'Aprazo'){
               $("#prod_preco").val(data_produtos_db[0]['preco_vp']);
                calcula_item(
 
                       data_produtos_db[0]['preco_vp'],
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val(),
                               
                )
            }
           if(tipo == 'Atacado'){
               $("#prod_preco").val(data_produtos_db[0]['preco_va']);
                calcula_item(
 
                       data_produtos_db[0]['preco_va'],
                       $("#prod_desconto").val(),
                       $("#prod_qtde").val()
                               
                )
           }

        
        
    }
    
    function enviar_orcamento(){
        
         $('#produtos').empty();      
        
            for(var i=0; i < data_produtos_adicionados.length; i++){
            
            var markup = '<li>\
                    <input type="hidden" name="prod_id[]" value="' + data_produtos_adicionados[i]['prod_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_descr[]" value="' + data_produtos_adicionados[i]['prod_descr'] + '" readonly>\
                    <input type="hidden" name="prod_preco[]" value="' + data_produtos_adicionados[i]['prod_preco'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                    <input type="hidden" name="prod_qtde[]" value="'+ data_produtos_adicionados[i]['prod_qtde']+ '" readonly>\
                    <input type="hidden" name="prod_desconto[]" value="'+ data_produtos_adicionados[i]['prod_desconto'] +'" data-format="0,0[.]00 %" readonly>\
                    <input type="hidden" name="prod_vlr_total[]" value="'+ data_produtos_adicionados[i]['prod_vlr_total'] +'" readonly>\
                </li>';
            
                $("#produtos").append(markup);            
            
            };
            
            
            
            $.ajax({
                url: BASE_URL + 'Fatura/add_orcamento',
                dataType: "json",
                type: 'POST',
                data:$('#form-venda').serialize(),
                success: function (data) {

                    if(data[0]['orca_id']){

                        $(location).attr('href', BASE_URL+'fatura/imprimir/' + data[0]['orca_id']);
                        
                    }

                },
                error:function(data){
                    console.log(data);
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Ops!',
                            html: data,
                        });

                }
            });      
        
    }
    
    function enviar_balcao(){
        
         $('#produtos').empty();      
        
            for(var i=0; i < data_produtos_adicionados.length; i++){
            
            var markup = '<li>\
                    <input type="hidden" name="prod_id[]" value="' + data_produtos_adicionados[i]['prod_id'] + '" data-format="0" readonly>\
                    <input type="hidden" name="prod_descr[]" value="' + data_produtos_adicionados[i]['prod_descr'] + '" readonly>\
                    <input type="hidden" name="prod_preco[]" value="' + data_produtos_adicionados[i]['prod_preco'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                    <input type="hidden" name="prod_qtde[]" value="'+ data_produtos_adicionados[i]['prod_qtde']+ '" readonly>\
                    <input type="hidden" name="prod_desconto[]" value="'+ data_produtos_adicionados[i]['prod_desconto'] +'" data-format="0,0[.]00 %" readonly>\
                    <input type="hidden" name="prod_vlr_total[]" value="'+ data_produtos_adicionados[i]['prod_vlr_total'] +'" readonly>\
                    <input type="hidden" name="entrega[]" value="'+ data_produtos_adicionados[i]['entrega'] +'" readonly>\
                </li>';
            
                $("#produtos").append(markup);            
            
            };
            
            
            $('#cta_receber').empty();
            
            for(var i=0; i < arr_cta_receber.length; i++ ){
                
                var cta_receber = '<li>\
                        <input type="hidden" name="dt_vcto[]" value="' + arr_cta_receber[i]['dt_vcto'] + '" readonly>\
                        <input type="hidden" name="tipo[]" value="' + arr_cta_receber[i]['tipo'] + '" readonly>\
                        <input type="hidden" name="vlr_parcela[]" value="' + arr_cta_receber[i]['vlr_parcela'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                        <input type="hidden" name="total_receber" value="' + total_receber + '" class="money" data-format="R$ 0,0.00" readonly>\
                        <input type="hidden" name="ccusto_receber[]" value="' + arr_cta_receber[i]['custo'] + '" readonly>\
                    </li>';
                
                $('#cta_receber').append(cta_receber);
            
            }


            $('#dados_pgto_entrada').empty();

            for (var i = 0; i < array_ccx.length; i++) {
    
                var dados_pgto = '<li>\
                        <input type="hidden" name="tipo_pgto_entrada[]" value="' + array_ccx[i]['tipo_pgto'] + '" readonly>\
                        <input type="hidden" name="complemento_pgto_entrada[]" value="' + array_ccx[i]['complemento_pgto'] + '" readonly>\
                        <input type="hidden" name="vlr_pgto_entrada[]" value="' + array_ccx[i]['vlr_pgto'] + '" class="money" data-format="R$ 0,0.00" readonly>\
                        <input type="hidden" name="ccusto_pgto_entrada[]" value="' + array_ccx[i]['custo'] + '" readonly>\
                    </li>';
    
                $('#dados_pgto_entrada').append(dados_pgto);
            };
            
            
            
            
    }
    
    function listar_contas(){
           var array = [];
           
           array = arr_cta_receber;
            
           $('#receber-adicionados tbody').empty();      
        
            for(var i=0; i < array.length; i++){

                var $tr = $("<tr class='linha_receber' ></tr>");

                var $tdCHAVE_RECEBER = $("<td style='width: 30px; color:#FFF' class='chavereceber' name='chavereceber[]'></td>");
                var $tdVLR = $("<td style='width: 150px; text-align: right; color:#FFF' class='money2'></td>");
                var $tdTIPO = $("<td style='width: 150px; color:#FFF; text-align:center'></td>");
                var $tdDT_VCTO = $("<td style='width: 150px; text-align: right; color:#FFF' id='dt_vcto' class='money2'></td>");
                var $btnREMOVE = $("<td style='width: 50px; text-align: center; color:#FFF'><button title='Remover a Conta' class='btn-remove-cta-receber btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");
                

                $tdCHAVE_RECEBER.text((array[i]['chavereceber']));      
                $tdVLR.text(array[i]['vlr_parcela']);        
                $tdTIPO.text(array[i]['tipo']);        
                $tdDT_VCTO.text( dt_vcto_brasil(array[i]['dt_vcto']));        

                $tr.append($tdCHAVE_RECEBER); 
                $tr.append($tdVLR);
                $tr.append($tdTIPO);
                $tr.append($tdDT_VCTO);
                $tr.append($btnREMOVE);

                $("#receber-adicionados tbody").append($tr);
        
            };
            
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
                var $tdDESCONTO = $("<td style='width: 100px; text-align: right;' class='money2' name='prod_desconto[]' value=" + array[i]['prod_desconto'] + "></td>");
                var $tdQTDE = $("<td style='width: 50px; text-align: right;' class='money2' name='prod_qtde[]'value="+ array[i]['prod_qtde'] +" ></td>");
                var $tdTOTAL = $("<td style='width: 100px; text-align: right;' class='money2' name='prod_vlr_total[]' value="+ array[i]['prod_vlr_total'] +"></td>");
                var $tdENTREGA = $("<td style='width: 150px; text-align: right;' name='entrega[]' value="+ array[i]['entrega'] +"></td>");
                var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button title='Remover o produto' class='btn-remove btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");
                

                $tdCHAVE.text((array[i]['chave']));      
                $tdID.text(array[i]['prod_id']);        
                $tdNOME.text(array[i]['prod_descr']);        
                $tdPRECO.text(array[i]['prod_preco']);        
                $tdDESCONTO.text(array[i]['prod_desconto']);        
                $tdQTDE.text(array[i]['prod_qtde']);        
                $tdTOTAL.text(array[i]['prod_vlr_total']);        
                $tdENTREGA.text(array[i]['entrega']);        

                $tr.append($tdCHAVE); 
                $tr.append($tdID);
                $tr.append($tdNOME);
                $tr.append($tdPRECO);
                $tr.append($tdDESCONTO);
                $tr.append($tdQTDE);
                $tr.append($tdTOTAL);
                $tr.append($tdENTREGA);
                $tr.append($btnREMOVE);

                $("#produtos-adicionados tbody").append($tr);

            };
    }
    
    function incluir_produtos(){
        var tipo_entrega =  $("#retirada option:selected" ).text();
        
        chave++;
        
        data_produtos_adicionados.push(
            {  
                chave:chave,
                prod_id:data_produtos_db[0]['prod_id'],
                prod_cod_barra:data_produtos_db[0]['prod_cod_barra'],
                prod_descr:$('#prod_descr').val(),
                prod_preco:$('#prod_preco').val(),
                prod_desconto:$('#prod_desconto').val(),
                prod_qtde:$('#prod_qtde').val(),
                prod_vlr_total:$('#prod_vlr_total').val(),
                entrega:tipo_entrega
            }
        );

        $('#prod_descr').val("");
        $('#prod_preco').val("");
        $('#prod_desconto').val("");
        $('#prod_qtde').val("");
        $('#prod_vlr_total').val("");
        
        data_produtos_db.shift();
       
        calcula_venda();

        $('#buscar_produtos').focus();
     
        
        
    }
    
    function removerPorId(array, chave) {
      var result = array.filter(function(el) {
        return el.chave == chave;
      });

      for(var elemento of result){
        var index = array.indexOf(elemento);    
        array.splice(index, 1);
      }
    }
    
    function remover_CTA_RECEBER(array, chave) {
      var result = array.filter(function(el) {
        return el.chavereceber == chave;
      });

      for(var elemento of result){
        var index = array.indexOf(elemento);    
        array.splice(index, 1);
      }
      
        soma_vlr_recebido();
        calcula_duplicata();
    }

    function calcula_duplicata(){
        total_receber = 0;
        total_receber = arr_cta_receber.reduce((prevVal, elem)=> prevVal + parseFloat(elem.vlr_parcela),0);
        
        $("#total_receber").val(total_receber);




    }

    function soma_vlr_recebido(){
        
        var vlr_entrada = parseFloat($('#total_entrada').val() != '' ? $('#total_entrada').val() : 0);
        
        if(vlr_entrada > 0){
            entrada = 1;
        } else {
            entrada = 0;
        }
        
        var $counter = arr_cta_receber.length
        qtde_parcelas = $counter; 
        
        $('#plano').val(entrada + ' + '+qtde_parcelas);
        
    }
    
    function lancar_cta_receber(){

        //verifica se o cliente está cadastrado
        if(array_cliente.length < 1){
           
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Impossivel Lancar Contas a Receber com Cliente sem Cadastro!',
            });
            
            return false
            
        }
        
        
       //verifica se existe algum valor inserido
        var vlr = $('#vlr-receber').val();
        if(vlr == ''){
            
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Informe um Valor Válido!',
            });
            
            return false
        }

        // Valida Campo data se é data válida
        if( validaDATAstr($('#dt-vcto').val()) === false ){

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Informe uma Data Válida!',
            });
            
            return false

            
        }

       // verifica se a data ja existe no formulário
       var return_data = arr_cta_receber.find(data => data.dt_vcto === $('#dt-vcto').val() );
       if(typeof return_data !== 'undefined'){
        
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: 'Parcela ja informada para esta DATA!',
            });
            
            return false
   
       }


        // prepara o lancamento no array
        var tp_crediario =  $("#tp-crediario option:selected" ).text();
        var ccusto = $("#centro_custo_receber option:selected" ).val();
        chave_receber++;
        
        arr_cta_receber.push(
            {  
                chavereceber:chave_receber,
                vlr_parcela:$('#vlr-receber').val(),
                tipo:tp_crediario,
                dt_vcto:$('#dt-vcto').val(),
                custo:ccusto
            }
        );

        listar_contas();

        ult_data = $('#dt-vcto').val();

        if(ult_data == 0){
            var data = new Date ;
         } else {
            var data = $('#dt-vcto').val();
         }
         

         $('#dt-vcto').val(dt_vcto_fixa(data)); 



        soma_vlr_recebido();
        calcula_duplicata();


        console.log(arr_cta_receber);
        
    };
    
    // função para calcular o valor unitário do produto
    function calcula_item(preco,desc,qtde){
          var $preco = preco;
          var $desc = desc;
          var $qtde = qtde;
          
          var total =  $preco * $qtde;
          
          var liquido = total - $desc;
          
          $("#prod_vlr_total").val(parseFloat(liquido).toFixed(2)).mask('#,##0.00', {reverse: true});
          
    };
    
    function mask_moeda(valor){
        
        const number = valor;

        const formatter = new Intl.NumberFormat('en-US', {
          style: 'currency',
          currency: 'USA'
        });

        const formatted = formatter.format(number);

        return formatted; // R$ 1.234.567,89
        
    };
     
    function calcula_venda(){

        const total_prod = data_produtos_adicionados.reduce((prevVal, elem)=> prevVal + parseFloat(elem.prod_vlr_total.replace(/,/,'')),0);
        const total_desc = data_produtos_adicionados.reduce((prevVal, elem)=> prevVal + parseFloat(elem.prod_desconto.replace(/,/,'')),0);

        var total_produto = parseFloat(total_prod + total_desc);
        var total_desconto = parseFloat(total_desc);
        var total_pagar = parseFloat(total_prod);


        $('#total_prod').val( parseFloat(total_prod + total_desc).toFixed(2)).mask('###0.00', {reverse: true});
        $('#total_desconto').val( parseFloat(total_desc).toFixed(2)).mask('###0.00', {reverse: true});
        $('#total_pagar').val(parseFloat(total_prod).toFixed(2)).mask('###0.00', {reverse: true});
       
       
       
    };
    

    function calcula_entrada(){

        const total = array_ccx.reduce((prevVal, elem)=> prevVal + parseFloat(elem.vlr_pgto.replace(/,/,'')),0);

        var total_pagar = parseFloat(total);

        $('#temp_total_entrada').val(parseFloat(total_pagar).toFixed(2)).mask('###0.00', {reverse: true});
        $('#total_entrada').val(parseFloat(total_pagar).toFixed(2)).mask('###0.00', {reverse: true});
       
    };

    function dt_vcto(data_atual){
        
        var dataFormatada = new Date( data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 30);

         dia  = novaData.getDate().toString(),
         diaF = (dia.length == 1) ? '0'+dia : dia,
         mes  = (novaData.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
         mesF = (mes.length == 1) ? '0'+mes : mes,
         anoF = novaData.getFullYear();
         
        // var data_final = diaF+"/"+mesF+"/"+anoF;
        var data_final = anoF+"-"+mesF+"-"+diaF;
        
        return data_final;
        
    };

    function dt_vcto_fixa(data_atual){
        
        var dataFormatada = new Date( data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 1);

         dia  = novaData.getDate().toString(),
         diaF = (dia.length == 1) ? '0'+dia : dia,
         mes  = (novaData.getMonth()+2).toString(), //+1 pois no getMonth Janeiro começa com zero.
         mesF = (mes.length == 1) ? '0'+mes : mes,
         anoF = novaData.getFullYear();
         
        // var data_final = diaF+"/"+mesF+"/"+anoF;
        var data_final = anoF+"-"+mesF+"-"+diaF;
        
        return data_final;
        
    };
    
    function dt_vcto_brasil(data_atual){
        
        var dataFormatada = new Date( data_atual);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate()+1);

         dia  = novaData.getDate().toString(),
         diaF = (dia.length == 1) ? '0'+dia : parseInt(dia),
         mes  = (novaData.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
         mesF = (mes.length == 1) ? '0'+mes : mes,
         anoF = novaData.getFullYear();
         
         var data_final = diaF+"/"+mesF+"/"+anoF;
        // var data_final = anoF+"-"+mesF+"-"+diaF;
        
        return data_final;
        
    };
        
    function validaDATAstr(data){
       
        
        var status = true
        var dataFormatada = new Date( data);
        var novaData = dataFormatada;
        novaData.setDate(novaData.getDate() + 30);

         dia  = novaData.getDate().toString(),
         diaF = (dia.length == 1) ? '0'+dia : dia,
         mes  = (novaData.getMonth()+1).toString(), //+1 pois no getMonth Janeiro começa com zero.
         mesF = (mes.length == 1) ? '0'+mes : mes,
         anoF = novaData.getFullYear();
         
         if(anoF == 000 || anoF == 111 || anoF == 222 || anoF == 333 || anoF == 444 || anoF == 555 || anoF == 666 || anoF == 777 || anoF == 888 || anoF == 999 ){ status = false};
         if(anoF == 0000 || anoF == 1111 || anoF == 2222 || anoF == 3333 || anoF == 4444 || anoF == 5555 || anoF == 6666 || anoF == 7777 || anoF == 8888 || anoF == 9999 ){status = false};
         if(anoF == 00000 || anoF == 11111 || anoF == 22222 || anoF == 33333 || anoF == 44444 || anoF == 55555 || anoF == 66666 || anoF == 77777 || anoF == 88888 || anoF == 99999 ){status = false};
         if(anoF == 000000 || anoF == 111111 || anoF == 222222 || anoF == 333333 || anoF == 444444 || anoF == 555555 || anoF == 666666 || anoF == 777777 || anoF == 888888 || anoF == 999999 ){status = false};
         
         if(anoF < 1999){ status = false };
         
         if(diaF == 'NaN'){status = false};
         
         if(mesF == 'NaN'){status = false};
         if(anoF == 'NaN'){status = false};
         
         return status 
        
    }
    
    
});

