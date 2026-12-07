$(document).ready(function () {

    arr_clientes_encontrados = [];
    ch_cliente_encontrado = 0;

    ch_prod_nfe = 0;
    ch_moedas_nfe = 0;

    array_prod_nfe = [];
    array_moedas_nfe = [];
    ncm = '';
 
    franquia = $('#franquia').val();


    listagem_nfe = [];

    $(".enter").keypress(function (e) {
        if (e.which == 13) {
            e.preventDefault();
        }
    });


    $('#nfe_dados_produtos').hide();

    $('#nfe_dados_frente').hide();
    $('#nfe_dados_complementares_nfe').hide();
    $('#nfe_finaliza_nfe').hide();

    $('#lista_pgto').hide();
    $('#lista_produtos_nfe').hide();

    $('#pesq-add-prod-nfe').hide();

    $('#dadosTabelaNFe').on('click', '.btn-outros-nfe', function () {

        var dados = this.value;

        $(location).attr('href', BASE_URL + 'fiscal/detalhes/' + dados);
    });

    $('#btn-buscar-cliente-nfe').click(function () {
        $('#modal-buscar-clientes-nfe').modal('show');
    });

    $('#btn-back-prod-nfe').click(function () {
        $('#nfe_dados_produtos').hide();
        $('#nfe_dados_cliente').show();
    });

    $('#btn-back-finalizar-nfe').click(function () {
        $('#nfe_finaliza_nfe').hide();
        $('#nfe_dados_complementares_nfe').show();
    });

    $('#imprimir-danfe-nfe').click(function () {

        $url = BASE_URL + 'fiscal/danfenfe/' + $('#chave_nfe').val();

        window.open($url, '_blank');

    });
    
    

    $('#download-nfe').click(function () {

        $url = BASE_URL + 'fiscal/downloadNFe/' + this.value;

        window.open($url, '_blank');
     


    });
    
    $('#dadosTabelaCartaCorrecaoNFe').on('click', '.btn-outros-cce', function () {

        var protocolo = this.value;

        $url = BASE_URL + 'fiscal/danfeevento/?protocolo=' + protocolo + '&evento=' + 1;

        window.open($url, '_blank');


    });
   
    $('#dadostabelaInutilizaNFe').on('click', '.btn-danfe-inutiliza-nfe', function () {

        var protocolo = this.value;

        $url = BASE_URL + 'fiscal/danfeevento/?protocolo=' + protocolo + '&evento=' + 2;

        window.open($url, '_blank');


    });



    



    $('#cancelar-nfe-sefaz').click(function () {

        var chave = $('#chave_nfe').val();
        var nProt = $('#protocolo_nfe').val();

        $('#cancela-chave').val(chave);
        $('#cancela-nprot').val(nProt);


        $('#modal-cancela-nfe').modal('show');

    });

    $('#consultar-nfe-sefaz').click(function () {

        chave = $('#chave_nfe').val();
        $('#tabela-consulta-nfe tbody').empty();
        $('#modal-consulta-nfe').modal('show');



        $.ajax({
            url: BASE_URL + 'fiscal/consultanfe/' + chave,
            dataType: "json",
            type: 'POST',
            success: function (data) {


                console.log(data);

                var qtde = data.length;

                for (var i = 0; i < qtde; i++) {

                    var $tr = $("<tr class='linha_consulta-nfe'></tr>");

                    if (data[i]['cstat'] == 100) {
                        var $tdCstat = $("<td style='width: 50px; font-size:14px; font-weight: bold;' class='conultanfe-cstat[]' name='consultanfe-cstat[]' value=" + data[i]['cstat'] + " ></td>");
                        var $tddhRecbto = $("<td style='width: 100px; font-size:14px; font-weight: bold;' class='consultanfe-dhRecbto[]' name='consultanfe-dhRecbto[]' value=" + data[i]['dhRecbto'] + "></td>");
                        var $tdnProt = $("<td style='width: 100px; font-size:14px; font-weight: bold;' class='consultanfe-nProt[]' name='consultanfe-nProt[]' value=" + data[i]['nProt'] + "></td>");
                        var $tdxMotivo = $("<td style='width: 300px; font-size:14px; font-weight: bold;' class='consultanfe-xMotivo[]' name='consultanfe-xMotivo[]' value=" + data[i]['xMotivo'] + "></td>");


                    }
                    if (data[i]['cstat'] == 135) {
                        var $tdCstat = $("<td style='width: 50px; color:red; font-size:14px; font-weight: bold;' class='conultanfe-cstat[]' name='consultanfe-cstat[]' value=" + data[i]['cstat'] + " ></td>");
                        var $tddhRecbto = $("<td style='width: 100px; color:red; font-size:14px; font-weight: bold;' class='consultanfe-dhRecbto[]' name='consultanfe-dhRecbto[]' value=" + data[i]['dhRecbto'] + "></td>");
                        var $tdnProt = $("<td style='width: 100px; color:red; font-size:14px; font-weight: bold;' class='consultanfe-nProt[]' name='consultanfe-nProt[]' value=" + data[i]['nProt'] + "></td>");
                        var $tdxMotivo = $("<td style='width: 300px; color:red; font-size:14px; font-weight: bold;' class='consultanfe-xMotivo[]' name='consultanfe-xMotivo[]' value='NFe Cancelada'></td>");

                    }


                    $tdCstat.text(data[i]['cstat']);
                    $tddhRecbto.text(data[i]['dhRecbto']);
                    $tdnProt.text(data[i]['nProt']);
                    $tdxMotivo.text(data[i]['xMotivo']);

                    $tr.append($tdCstat);
                    $tr.append($tddhRecbto);
                    $tr.append($tdnProt);
                    $tr.append($tdxMotivo);

                    $("#dados-tabela-consulta-nfe").append($tr);

                }

            }
        });


    });

    $('#cartacorrecao-nfe').click(function () {

        $('#modal-cartacorrecao-nfe').modal('show');



    });


    $('#btn-cartacorrecao-nfe').click(function () {

        var chave = this.value;
        var motivo = $('#cce-motivo').val();

        $.ajax({
            url: BASE_URL + 'fiscal/cartacorrecaonfe',
            dataType: "json",
            type: 'POST',
            data: {
                cce_sequencial: $('#cce-numero').val(),
                cce_chave: chave,
                cce_motivo: motivo,
            },
            success: function (data) {

                console.log(data);

                if (data['tem_erro'] == true) {

                    

                    Swal.fire({
                        icon: 'error',
                        width: 500,
                        title: 'Opss!',
                        html: '<strong style="color: #ff0000">' + data['xml'] + '</strong>',
                    });

                }
                if (data['tem_erro'] == false) {

                    $('#modal-cartacorrecao-nfe').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        width: 350,
                        title: 'Tudo Certo!',
                        html: '<strong style="color: #66CDAA">Carta Correcao da NFe realizada com Sucesso!</strong>',
                    });


                }


            }
        });

    });



    $('#btn-cancela-nfe').click(function () {

        $.ajax({
            url: BASE_URL + 'fiscal/cancelanfe',
            dataType: "json",
            type: 'POST',
            data: {
                cancela_nprot: $('#cancela-nprot').val(),
                cancela_chave: $('#cancela-chave').val(),
                cancela_motivo: $('#cancela-motivo').val(),

            },
            success: function (data) {

                console.log(data);

                if (data['tem_erro'] == true) {

                    Swal.fire({
                        icon: 'error',
                        width: 500,
                        title: 'Opss!',
                        html: '<strong style="color: #ff0000">' + data['xml']['xMotivo'] + '</strong>',
                    });

                }
                if (data['tem_erro'] == false) {

                    if (data['xml']['cStat'] == 135) {
                        Swal.fire({
                            icon: 'success',
                            width: 350,
                            title: 'Tudo Certo!',
                            html: '<strong style="color: #66CDAA">Nota Fiscal Cancelada com Sucesso!</strong>',
                        });

                    } else {

                        Swal.fire({
                            icon: 'success',
                            width: 350,
                            title: 'Tudo Certo!',
                            html: '<strong style="color: #66CDAA">' + data['xml']['xMotivo'] + '</strong>',
                        });

                    }


                }

            }
        });


    });


    $('#btn-back-frete-nfe').click(function () {
        $('#nfe_dados_frente').hide();
        $('#nfe_dados_produtos').show();
    });

    $('#btn-back-complementares-nfe').click(function () {
        $('#nfe_dados_complementares_nfe').hide();
        $('#nfe_dados_frente').show();

    });


    var cstat = $('#cstat').val();
    if (cstat == 100 || cstat == 135) {

        $('#painelcontroles').show();
        $('#painelerros').hide();

    } else {
        $('#painelcontroles').hide();
        $('#painelerros').show();

    }


    $("#cstat").change(function () {
        var cstat = this.value;

        if (cstat == 100 || cstat == 135) {

            $('#painelcontroles').show();
            $('#painelerros').hide();

        } else {
            $('#painelcontroles').hide();
            $('#painelerros').show();

        }

    });


    $("#select_nfe_msg").change(function () {
      
        var value = $(this).val(); // Pega o value completo
        var parts = value.split('|'); // Divide o value em mensagem e alíquota
        var msg = parts[0]; // Mensagem
        var aliquota = parts[1]; // Alíquota
        
        var nfe_resumo_vlr_nfe = parseFloat($('#nfe_resumo_vlr_nfe').val()); // Valor da NF-e
        if (isNaN(aliquota) || isNaN(nfe_resumo_vlr_nfe)) {
            console.error("Valores inválidos");
            return;
        }
        
        // Multiplica os valores
        var resultado = ((aliquota * nfe_resumo_vlr_nfe) / 100).toFixed(2);
        
         // Substitui os placeholders {valor} e {aliquota} na mensagem
        var novaMensagem = msg.replace('{valor}', resultado).replace('{aliquota}', aliquota);

        // Atualiza o textarea
        $('#nfe_dados_fiscais').val(novaMensagem);
    });


    $('#dados-tabela-modal-clientes-encontrados').on('click', '.btn-pesq-add-cliente-nfe', function () {

        var dados = this.value;

        var cep = '';
        var uf = '';
        var xmunicipio = '';
        var ibge = '';
        var bairro = '';
        var logradouro = '';

        var enderecos = [];

        $.ajax({
            url: BASE_URL + 'fiscal/buscar_cliente_ajax',
            dataType: "json",
            type: 'POST',
            data: {
                cliente_id: dados
            },
            success: function (data) {

                $('#cliente_id').val(data['cliente']['cliente_id']);
                $('#cliente_nome').val(data['cliente']['cliente_nome']);
                $('#cliente_cpf_cnpj').val(data['cliente']['cliente_cpf_cnpj']);
                $('#cliente_rg_ie').val(data['cliente']['cliente_rg_ie']);

                for (var i = 0; i < data['qtde_endereco']; i++) {

                    cep = data['endereco'][i]['cep'];
                    xmunicipio = data['endereco'][i]['cidade'];
                    ibge = data['endereco'][i]['ibge'];
                    logradouro = data['endereco'][i]['logradouro'];
                    bairro = data['endereco'][i]['bairro'];
                    uf = data['endereco'][i]['uf'];

                }

                $('#cep').val(cep);
                $('#bairro').val(bairro);
                $('#cidade').val(xmunicipio);
                $('#ibge').val(ibge);
                $('#rua').val(logradouro);
                $('#uf').val(uf);



                $('#modal-buscar-clientes-nfe').modal('hide');

            }
        });

    });

    $('#m-add-prod-nfe').click(function () {

        $('#nfe_dados_produtos').hide();
       
        $('#pesq-add-prod-nfe').show();
        $('.txt_fiscal').val('');
        $('#dados_pesquisa').val('').focus();

    });



    $("#detalhe_prod_qtde").change(function () {

        if ($('#detalhe_prod_qtde').val() != '') {

            calcula_item(

                $("#detalhe_prod_preco_vv").val(),
                $("#detalhe_prod_qtde").val()

            );

        }

        ibptax($('#detalhe_prod_ncm').val(), 'PA');

    });


    $('#detalhe_prod_ncm').change(function () {
        ibptax($('#detalhe_prod_ncm').val(), 'PA');
    });


    $('#dados-tbl-prod-nfe').on('click', '.btn-del-prod-nfe', function () {

        var controle = this.value;

        removerPorId(array_prod_nfe, controle);

        visualiza_prod_nfe();

        console.log(array_prod_nfe);

    });

    $('#dados-tbl-nfe-moedas').on('click', '.btn-remove-moeda-nfe', function () {

        var controle = $(this)             // $(this) representa o checkbox
            .parent()              // Navega para o elemento pai (td)
            .parent()              // Navega para o pai de td (tr)
            .find(':nth-child(1)') // Encontra o elemento do seletor
            .html();

        remover_moedas_pgto(array_moedas_nfe, controle);

        visualiza_moedas();


    });

    $('#dadosTabelaProdutos').on('click', '.btn-prod-add-nfe', function () {

        var dados = $(this)             // $(this) representa o checkbox
        .parent()              // Navega para o elemento pai (td)
        .parent()              // Navega para o pai de td (tr)
        .find(':nth-child(1)') // Encontra o elemento do seletor
        .html();

        
        $.ajax({
            url: BASE_URL + 'fiscal/buscar_prod_add_fiscal',
            dataType: "json",
            type: 'POST',
            data: {
                prod_id: dados
            },
            success: function (data) {

                $('#detalhe_prod_id').val(data['prod_id']);
                $('#detalhe_prod_ean').val(data['prod_cod_barra']);
                $('#detalhe_prod_und').val(data['prod_und_varejo']);
                $('#detalhe_prod_descr').val(data['prod_descr']);
                $('#detalhe_prod_preco_vv').val(data['preco_vv']);
                $('#detalhe_prod_cfop').val(data['prod_cfop']);
                $('#detalhe_prod_ncm').val(data['prod_ncm']);
                $('#prod_fiscal_cst_icms').val(data['prod_cst_icms']);
                $('#prod_fiscal_cst_ipi').val(data['prod_cst_ipi']);
                $('#prod_fiscal_cst_pis').val(data['prod_cst_pis']);
                $('#prod_fiscal_cst_cofins').val(data['prod_cst_cofins']);
                $('#prod_fiscal_aliq_icms').val(data['prod_aliq_icms']);
                $('#prod_fiscal_aliq_ipi').val(data['prod_aliq_ipi']);
                $('#prod_fiscal_aliq_pis').val(data['prod_aliq_pis']);
                $('#prod_fiscal_aliq_cofins').val(data['prod_aliq_cofins']);
                $('#detalhe_prod_peso_bruto').val(0);
                $('#detalhe_prod_peso_liquido').val(0);


            }
        });

    });

    $('#btn-add-prod-nfe').click(function (e) {

        e.preventDefault();
        var count = 0;

        var finalidadeNFe = $('#nfe_finalidade').val();
        
        
           $(".dados_dest").each(function () {
                if ($(this).val() == "") {
                    $(this).css({ "border": "2px solid #F00", "padding": "2px" });
                    count++
                } else {
                    $(this).css({ "border": "1px solid black", "padding": "2px" });
                }
            });
    
    
            if (count > 0) {
                $('#nfe_dados_cliente').show();
                $('#nfe_dados_produtos').hide();
    
                Swal.fire({
                    icon: 'error',
                    width: 300,
                    title: 'Impossivel Prosseguir!',
                    html: 'Alguns Campos obrigatórios não foram preenchidos!',
                });
    
    
    
            } else {
                $('#nfe_dados_cliente').hide();
                $('#nfe_dados_produtos').show();
    
            }

        
    });
    
    
     $('#uploadForm').on('submit', function(e) {
                e.preventDefault(); // Impede o envio padrão do formulário

                var formData = new FormData(this); // Cria um FormData com os dados do formulário

                // Envia o arquivo via AJAX
                $.ajax({
                    url: BASE_URL + 'fiscal/xmlDevolucao', // O arquivo PHP que processará o upload
                    type: 'POST',
                    data: formData,
                    processData: false, // Impede que o jQuery faça o processamento do arquivo
                    contentType: false, // Impede que o jQuery defina o tipo de conteúdo
                    dataType:'json',
                    success: function(response) {
                        // Exibe a resposta do servidor no <div id="response">
                        
                        console.log(response); // Verificar o que está chegando

                        if (response.NFe) {
                            let nfe = response.NFe;
                            
                            // Exibir algumas informações no console
                            console.log("Emitente:", nfe.infNFe.emit.xNome);
                            console.log("Destinatário:", nfe.infNFe.dest.xNome);
            
                            // Exibir na página
                            $('#response').html(`
                                <strong>Emitente:</strong> ${nfe.infNFe.emit.xNome} <br>
                                <strong>Destinatário:</strong> ${nfe.infNFe.dest.xNome}
                                <strong>CFOP(s):</strong> ${nfe.infNFe.det.map(item => item.prod.cfop).join('<br> ')}
                            `);
                        } else {
                            $('#response').html('<strong>Erro:</strong> Não foi possível encontrar a NFe no XML.');
                        }
            
                    },
                    error: function(xhr, status, error) {
                        // Se houver erro, exibe uma mensagem
                        $('#response').html('Erro: ' + error);
                    }
                });
           
    });
    
    

    $('#btn-buscar-nfe').click(function(){

          var dados = $('#dados_pesquisa_nfe').val();

          if (dados != ''){
            exibe_nfe();
            return false;
          }

          if (dados == '')
          var url = 'Fiscal/pesq_nfe/?dados=0' +'&dt_inicial='+ $('#dt_inicial_nfe').val() + '&dt_final=' + $('#dt_final_nfe').val() ;

        $.ajax({
            url: BASE_URL + url,
            dataType: "json",
            type: 'GET',
            success: function (response) {
               
                $('#lbl-total-autorizadas').val(response['tAutorizado']);
                $('#lbl-totalCanceladas').val(response['tCancelado']);

            },
        });



     

    });

    
    $('#btn-view-autorizadas').click(function (e) {

        exibe_nfe_tipo(100);

    });
  
    $('#btn-view-canceladas').click(function (e) {

        exibe_nfe_tipo(135);

    });

    $('#btn-download-autorizadas').click(function(e){
        download_nfe(100);
    });


    $('#btn-finalizar-nfe').click(function (e) {

        e.preventDefault();
        var count_pgto = 0;


    
        if (array_moedas_nfe == '') {
            $('.require_pgto').css({ "border": "2px solid #F00", "padding": "2px" });
            count_pgto++
        } else {
            $('.require_pgto').css({ "border": "none", "padding": "2px" });
        }


        if (count_pgto < 0) {
        
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Impossivel Prosseguir!',
                html: 'Alguns Campos obrigatórios não foram preenchidos!',
            });

            return false;


        } else {

            valida_resumo_nfe();
            preparaNFe();

           
            // Pega o form pelo id
            var formData = new FormData($('#frm_nfe')[0]); 
            
            formData.append('aProdutos', JSON.stringify(array_prod_nfe));
            

            $.ajax({
                url: BASE_URL + 'Fiscal/transmite_nfe',
                dataType: "json",
                type: 'POST',
                data: formData,
                processData: false,   // 🔴 obrigatório
                contentType: false,   // 🔴 obrigatório
                beforeSend:function() {
                    
                       Swal.fire({
                        position: 'center',
                        icon: 'info',
                        title: 'Atenção!',
                        showConfirmButton: false,
                        html: 'Processando dados da NFe'
                      })
                      
                      
                },
                success: function (data) {
                   
                   console.log(data);
                  if(data.RetornoSefaz.retAutoriza.tem_erro == true){

                       Swal.fire({
                        icon: 'error',
                        width: 500,
                        title: 'Opss! ' + data.RetornoSefaz.retAutoriza.titulo,
                        html: data.RetornoSefaz.retAutoriza.erro,
                       });
    
                  } else {
                      
                        
                      
                      $(location).attr('href', BASE_URL+'fiscal/detalhes/' + data.chave); 
                  }
                   
                   return false;

                },
                error: function (data) {
    
                    console.log(data);

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Opss!',
                        html: 'Erro na validação dos dados. Corrija-os e tente novamente!',
                    });
    
                    return false;
    
                }
    
    
            });

        }

    });
    
    
    
    $('#btn-add-complementos-nfe').click(function () {

        var count_frete = 0;

        $(".required_frete").each(function () {
            if ($(this).val() == "") {
                $(this).css({ "border": "2px solid #F00", "padding": "2px" });
                count_frete++
            } else {
                $(this).css({ "border": "1px solid black", "padding": "2px" });
            }
        });


        if (count_frete > 0) {
            $('#nfe_dados_frente').show();
            $('#nfe_dados_complementares_nfe').hide();

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Impossivel Prosseguir!',
                html: 'Alguns Campos obrigatórios não foram preenchidos!',
            });

            return false;


        } else {

            calcula_resumo_nfe();


            $('#nfe_dados_frente').hide();
            $('#nfe_dados_complementares_nfe').show();

        }

    });


    $('#nfe_add_moeda_btn').click(function () {

        if ($('#nfe_add_moeda_vlr').val() != '') {

            ch_moedas_nfe++

            array_moedas_nfe.push({
                controle_moeda: ch_moedas_nfe,
                tipo_moeda: $('#nfe_add_moeda_pgto :selected').val(),
                moeda: $('#nfe_add_moeda_pgto :selected').text(),
                valor: $('#nfe_add_moeda_vlr').val()
            });

        }

        visualiza_moedas();

    });


    $('#detalhe_prod_desconto').change(function () {

        var $vlr_total = $('#detalhe_prod_total').val().replace(',', '');
        var $vlr_desc = this.value;

        $vlr_desc = $vlr_desc.replace(',', '')

        calcula_item_total(
            $vlr_total,
            $vlr_desc
        )

    });

    $('#prod_fiscal_aliq_icms').change(function () {

        var vlr = $('#detalhe_prod_preco_total').val().replace(',', '');
        calcula_imposto(
            vlr
        )
    });
    $('#prod_fiscal_aliq_ipi').change(function () {

        var vlr = $('#detalhe_prod_preco_total').val().replace(',', '');
        calcula_imposto(
            vlr
        )
    });
    $('#prod_fiscal_aliq_pis').change(function () {

        var vlr = $('#detalhe_prod_preco_total').val().replace(',', '');
        calcula_imposto(
            vlr
        )
    });
    $('#prod_fiscal_aliq_cofins').change(function () {

        var vlr = $('#detalhe_prod_preco_total').val().replace(',', '');
        calcula_imposto(
            vlr
        )
    });

    $('#btn-add-frete-nfe').click(function () {

        if (array_prod_nfe == '') {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Impossivel Prosseguir!',
                html: ' Não hé produtos informados na nota Fiscal!',
            });

            return false;
        }

        calcula_frete();

        $('#nfe_dados_produtos').hide()
        $('#nfe_dados_frente').show()



    });


    $('.buscar-cliente-cpf').change(function(){

        $.ajax({
            url: BASE_URL + 'clientes/buscar_cliente_cpf/'+this.value,
            dataType: "json",
            type: 'POST',
            success: function (response) {

                console.log(response);
                $('#cliente_id').val(response.dados['cliente_id']);
                $('#cliente_nome').val(response.dados['cliente_nome']);
                $('#cliente_rg_ie').val(response.dados['cliente_rg_ie']);

                $('#cep').val(response.endereco['cep']);
                $('#bairro').val(response.endereco['bairro']);
                $('#uf').val(response.endereco['uf']);
                $('#cidade').val(response.endereco['cidade']);
                $('#rua').val(response.endereco['logradouro']);
                $('#ibge').val(response.endereco['ibge']);

            },
        });



    });
    
    
    $('#btn-gravar-prod-nfe').click(function () {


        if (ncm == null || $('#detalhe_prod_ncm').val() == '') {
            $('.require_ncm').css({ "border": "2px solid #F00", "padding": "2px" });

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Impossivel Prosseguir!',
                html: 'NCM não localizado na base de dados da SEFAZ!',
            });

            return false;

        };

        ch_prod_nfe++;

        var bc_icms = 0;
        if ($('#prod_fiscal_vlr_icms').val() > 0) {

            bc_icms = $('#detalhe_prod_preco_total').val().replace(',', '');

        }


        array_prod_nfe.push({
            controle: ch_prod_nfe,
            prod_id: $('#detalhe_prod_id').val(),
            prod_descr: $('#detalhe_prod_descr').val(),
            prod_ean: $('#detalhe_prod_ean').val(),
            prod_und: $('#detalhe_prod_und').val(),
            prod_preco: $('#detalhe_prod_preco_vv').val().replace(',', ''),
            prod_qtde: $('#detalhe_prod_qtde').val().replace(',', ''),
            prod_total: $('#detalhe_prod_total').val().replace(',', ''),
            prod_desc: $('#detalhe_prod_desconto').val().replace(',', ''),
            prod_total_liquido: $('#detalhe_prod_preco_total').val().replace(',', ''),
            prod_peso_bruto: $('#detalhe_prod_peso_bruto').val().replace(',', ''),
            prod_peso_liquido: $('#detalhe_prod_peso_liquido').val().replace(',', ''),
            prod_cfop: $('#detalhe_prod_cfop').val(),
            prod_ncm: $('#detalhe_prod_ncm').val(),
            prod_tipo_icms: $('#detalhe_prod_tipo_icms').val(),
            prod_cst_icms: $('#prod_fiscal_cst_icms').val(),
            prod_cst_ipi: $('#prod_fiscal_cst_ipi').val(),
            prod_cst_pis: $('#prod_fiscal_cst_pis').val(),
            prod_cst_cofins: $('#prod_fiscal_cst_cofins').val(),
            prod_aliq_icms: $('#prod_fiscal_aliq_icms').val().replace(',', ''),
            prod_aliq_ipi: $('#prod_fiscal_aliq_ipi').val().replace(',', ''),
            prod_aliq_pis: $('#prod_fiscal_aliq_pis').val().replace(',', ''),
            prod_aliq_cofins: $('#prod_fiscal_aliq_cofins').val().replace(',', ''),
            prod_vlr_icms: $('#prod_fiscal_vlr_icms').val().replace(',', ''),
            prod_vlr_ipi: $('#prod_fiscal_vlr_ipi').val().replace(',', ''),
            prod_vlr_pis: $('#prod_fiscal_vlr_pis').val().replace(',', ''),
            prod_vlr_cofins: $('#prod_fiscal_vlr_cofins').val().replace(',', ''),
            prod_bc_icms: bc_icms,
            prod_ibptax_municipal: $('#detalhe_prod_ibptax_municipal').val().replace(',', ''),
            prod_ibptax_estadual: $('#detalhe_prod_ibptax_estadual').val().replace(',', ''),
            prod_ibptax_nacional: $('#detalhe_prod_ibptax_federal').val().replace(',', ''),
            prod_info_adicionais: $('#detalhe_prod_info_adicionais').val(),
        });


        
        $('#modal-add-prod-nfe').modal('hide');
        $('#pesq-add-prod-nfe').hide();
        $('#nfe_dados_produtos').show();

        $('.txt_fiscal').val('');

        visualiza_prod_nfe();

    });

    function calcula_item(preco, qtde) {
        var $preco = preco.replace(',', '');
        var $qtde = qtde;
        var total = $preco * $qtde;

        $("#detalhe_prod_total").val(parseFloat(total).toFixed(2)).mask('#,##0.00', { reverse: true });
        $("#detalhe_prod_desconto").val(0);


        calcula_item_total(

            total,
            0,

        )

    };


    function visualiza_prod_nfe() {

        $('#tbl-prod-nfe tbody').empty();

        var a = [];
        $.each(array_prod_nfe, function (index, data) {
            a.push([
                data.controle,
                data.prod_id,
                data.prod_descr,
                data.prod_und,
                data.prod_preco,
                data.prod_qtde,
                data.prod_total,
                data.prod_desc,
                data.prod_total_liquido,
                data.controle,
            ]);
        });



        $('#tbl-prod-nfe').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            data: a,
            columns: [
                { title: "Ln" },
                { title: "Codigo" },
                { title: "Descricao" },
                { title: "Und" },
                {
                    title: "Preco",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    title: "Qtde",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'center');
                    }
                },
                {
                    title: "Total",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    title: "Desc.",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    title: "Base Calc.",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },
                {
                    title: "Ações",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'center');
                    },
                    "mRender": function (data, type, full) {

                        return "<button type='button' title='Apagar Produto' class='btn-del-prod-nfe btn btn-sm btn-danger' value=" + data + "><i class='fas fa-trash-alt'></i></button>\
                                <button type='button' title='Outras Ações' class='link-pesq-outros btn btn-sm btn-dark' data-toggle='modal' data-target='#modal-opcoes-pesq-prod'><i class='fas fa-user-edit'></i>&nbsp;Outros&nbsp;</button>"

                    },

                },

            ],

        });




    }


//    $('#frm_nfe').submit(function (e) {
    function preparaNFe(){

        // preparando lista de pagamento
        $('#lista_pgto').empty();

        for (var i = 0; i < array_moedas_nfe.length; i++) {

            var markup = '<li>\
                <input type="hidden" name="moeda[]" value="' + array_moedas_nfe[i]['tipo_moeda'] + '"readonly>\
                <input type="hidden" name="moeda_vlr[]" value="'+ array_moedas_nfe[i]['valor'] + '" readonly>\
            </li>';

            $("#lista_pgto").append(markup);

        };

        // prepara lista de produtos
        $('#lista_produtos_nfe').empty();





    };

    function calcula_item_total(preco, desc) {
        var $preco = preco;
        var $desc = desc;

        var liquido = $preco - $desc;

        $("#detalhe_prod_preco_total").val(parseFloat(liquido).toFixed(2)).mask('#,##0.00', { reverse: true });

        calcula_imposto(liquido);

    };

    function calcula_imposto(base_calculo) {

        var vlr = base_calculo;

        for (var i = 0; i < 4; i++) {

            if (i == 0) { // calcula icms

                var aliq_icms = $('#prod_fiscal_aliq_icms').val();
                var vlr_icms = 0;

                if (aliq_icms != '') {
                    if (aliq_icms > 0) {

                        vlr_icms = (vlr * aliq_icms) / 100;

                        $("#prod_fiscal_vlr_icms").val(parseFloat(vlr_icms).toFixed(2)).mask('#,##0.00', { reverse: true });

                    } else {
                        $("#prod_fiscal_vlr_icms").val(0);
                    }
                } else {
                    $("#prod_fiscal_vlr_icms").val(0);
                }
            }
            if (i == 1) { // calcula ipi

                var aliq_ipi = $('#prod_fiscal_aliq_ipi').val();
                var vlr_ipi = 0;

                if (aliq_ipi != '') {
                    if (aliq_ipi > 0) {

                        vlr_ipi = (vlr * aliq_ipi) / 100;

                        $("#prod_fiscal_vlr_ipi").val(parseFloat(vlr_ipi).toFixed(2)).mask('#,##0.00', { reverse: true });

                    } else {
                        $("#prod_fiscal_vlr_ipi").val(0);
                    }
                } else {
                    $("#prod_fiscal_vlr_ipi").val(0);
                }
            }

            if (i == 2) { // calcula cofins

                var aliq_cofins = $('#prod_fiscal_aliq_cofins').val();
                var vlr_cofins = 0;

                if (aliq_cofins != '') {
                    if (aliq_cofins > 0) {

                        vlr_cofins = (vlr * aliq_cofins) / 100;

                        $("#prod_fiscal_vlr_cofins").val(parseFloat(vlr_cofins).toFixed(2)).mask('#,##0.00', { reverse: true });

                    } else {
                        $("#prod_fiscal_vlr_cofins").val(0);
                    }
                } else {
                    $("#prod_fiscal_vlr_cofins").val(0);
                }
            }

            if (i == 3) { // calcula pis

                var aliq_pis = $('#prod_fiscal_aliq_pis').val();
                var vlr_pis = 0;

                if (aliq_pis != '') {
                    if (aliq_pis > 0) {

                        vlr_pis = (vlr * aliq_pis) / 100;

                        $("#prod_fiscal_vlr_pis").val(parseFloat(vlr_pis).toFixed(2)).mask('#,##0.00', { reverse: true });

                    } else {
                        $("#prod_fiscal_vlr_pis").val(0);
                    }
                } else {
                    $("#prod_fiscal_vlr_pis").val(0);
                }
            }

        }

    }

    function removerPorId(array, chave) {
        var result = array.filter(function (el) {
            return el.controle == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }
    }

    function remover_moedas_pgto(array, chave) {
        var result = array.filter(function (el) {
            return el.controle_moeda == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }
    }


    function calcula_resumo_nfe() {
        bc_icms = 0;
        bc_icms_st = 0;

        vlr_icms = 0;
        vlr_icms_st = 0;

        vlr_ipi = 0;
        vlr_pis = 0;
        vlr_cofins = 0;
        vlr_tributos = 0;
        vlr_total_produtos = 0;
        vlr_total_descontos = 0;
        vlr_total_nfe = 0;

        bc_icms = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_bc_icms), 0);
        vlr_icms = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_vlr_icms), 0);

        vlr_ipi = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_vlr_ipi), 0);
        vlr_pis = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_vlr_pis), 0);
        vlr_cofins = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_vlr_cofins), 0);

        vlr_tributos = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_ibptax_estadual), 0);

        vlr_total_produtos = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_total), 0);
        vlr_total_descontos = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_desc), 0);
        vlr_total_nfe = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_total_liquido), 0);

        $("#nfe_resumo_vlr_produtos").val(parseFloat(vlr_total_produtos).toFixed(2)).mask('#,##0.00', { reverse: true });
        $("#nfe_resumo_desc_nfe").val(parseFloat(vlr_total_descontos).toFixed(2)).mask('#,##0.00', { reverse: true });
        $("#nfe_resumo_vlr_nfe").val(parseFloat(vlr_total_nfe).toFixed(2)).mask('#,##0.00', { reverse: true });

    };

    function calcula_frete() {
        peso_bruto = 0;
        peso_liquido = 0;
        qtde_itens = 0;

        peso_bruto = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_peso_bruto.replace(/,/, '')), 0);
        peso_liquido = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_peso_liquido.replace(/,/, '')), 0);
        qtde_itens = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_qtde.replace(/,/, '')), 0);

        $("#nfe_peso_liquido").val(parseFloat(peso_liquido).toFixed(3)).mask('#,###0.000', { reverse: true });
        $("#nfe_peso_bruto").val(parseFloat(peso_bruto).toFixed(3)).mask('#,###0.000', { reverse: true });
        $("#nfe_qtde_volumes").val(parseFloat(qtde_itens).toFixed(0)).mask('#0', { reverse: true });


    };

    function valida_resumo_nfe() {
        total_nfe = 0;
        total_moedas = 0;

        total_nfe = array_prod_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.prod_total_liquido), 0);
        total_moedas = array_moedas_nfe.reduce((prevVal, elem) => prevVal + parseFloat(elem.valor.replace(/,/, '')), 0);

        if (total_moedas < total_nfe) {

            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Impossivel Prosseguir!',
                html: 'Somatoria dos meios de pagamento é inferior ao total da nota!',
            });

            $('.require_pgto').css({ "border": "2px solid #F00", "padding": "2px" });


            return false;



        } 


    };



    function visualiza_moedas() {

        $('#tbl-nfe-moeda tbody').empty();

        var qtde_moedas = array_moedas_nfe.length;

        for (var i = 0; i < qtde_moedas; i++) {

            var $tr = $("<tr class='linhamoeda'></tr>");

            var $tdCHAVE = $("<td style='width: 5px; display:none' class='controle_moeda' name='controle_moeda[]' value=" + array_moedas_nfe[i]['controle_moeda'] + " ></td>");
            var $tdTIPO_MOEDA = $("<td style='width: 5px; display:none' class='tipo_moeda' name='tipo_moeda[]' value=" + array_moedas_nfe[i]['tipo_moeda'] + " ></td>");
            var $tdMOEDA = $("<td style='width: 200px;' class='moeda' name='moeda[]' data-name=" + array_moedas_nfe[i]['moeda'] + "></td>");
            var $tdVALOR = $("<td style='width: 5px; text-align:right' class='vlr' name='vlr[]' value=" + array_moedas_nfe[i]['valor'] + "></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Pagamento' class='btn-remove-moeda-nfe btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");


            $tdCHAVE.text(array_moedas_nfe[i]['controle_moeda']);
            $tdTIPO_MOEDA.text(array_moedas_nfe[i]['tipo_moeda']);
            $tdMOEDA.text(array_moedas_nfe[i]['moeda']);
            $tdVALOR.text(array_moedas_nfe[i]['valor']);

            $tr.append($tdCHAVE);
            $tr.append($tdTIPO_MOEDA);
            $tr.append($tdMOEDA);
            $tr.append($tdVALOR);
            $tr.append($btnREMOVE);

            $("#tbl-nfe-moeda tbody").append($tr);

        }

    }

    function ibptax(ncm, uf) {
        var ncm = ncm
        var uf = uf

        $.ajax({
            url: 'https://apidoni.ibpt.org.br/api/v1/produtos?',
            dataType: "json",
            type: 'GET',
            crossDomain: true,
            data: {
                token: 'u_YTwXpRMMto0baRXiJ4F63k4IvL6DJMfUhwKiKE2uvdrCiWzHi2p-4cma7kAh3S',
                cnpj: '41269032000174',
                codigo: ncm,
                uf: uf,
                ex: '0',
                descricao: '-',
                unidadeMedida: 'UN',
                valor: '0.00',
                gtin: 'SEM GETIN'
            },
            success: function (data) {

                var descr = data
                ncm = data['Codigo'];


                if (ncm == null) {
                    $('.require_ncm').css({ "border": "2px solid #F00", "padding": "2px" });

                    Swal.fire({
                        icon: 'error',
                        width: 300,
                        title: 'Impossivel Prosseguir!',
                        html: 'NCM não localizado na base de dados da SEFAZ!',
                    });

                    return false;

                } else {
                    $('.require_ncm').css({ "border": "none", "padding": "2px" });
                }


                var municipal = descr['Municipal'];
                var estadual = descr['Estadual'];
                var nacional = descr['Nacional'];

                var vlr_produto = $('#detalhe_prod_preco_total').val().replace(/,/, '');

                if (municipal > 0) {
                    $('#detalhe_prod_ibptax_municipal').val(parseFloat((vlr_produto * municipal) / 100).toFixed(2)).mask('#,##0.00', { reverse: true })
                } else {
                    $('#detalhe_prod_ibptax_municipal').val(0);
                }

                if (estadual > 0) {
                    $('#detalhe_prod_ibptax_estadual').val(parseFloat((vlr_produto * estadual) / 100).toFixed(2)).mask('#,##0.00', { reverse: true })
                } else {
                    $('#detalhe_prod_ibptax_estadual').val(0);
                }

                if (nacional > 0) {
                    $('#detalhe_prod_ibptax_federal').val(parseFloat((vlr_produto * nacional) / 100).toFixed(2)).mask('#,##0.00', { reverse: true })
                } else {
                    $('#detalhe_prod_ibptax_federal').val(0);
                }


            },

        });


    }


      // Buscar dados Pesquisas
    $('#dados_pesquisa').keyup(function (e) {

        if (e.which == 13) {

            var dados = this.value;
            var texto = dados.replace(/[^a-zA-Zs]/g, "");

            if (texto || dados === "") { // Pesquisar por descrição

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

                                return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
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

                                    return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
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

                                    return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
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

            if (texto || dados ==="") { // Pesquisar por descrição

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

                                return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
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

                                    return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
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

                                    return "<button type='button' title='Adicionar Produto' class='btn-prod-add-nfe btn btn-sm btn-success' data-toggle='modal' data-target='#modal-add-prod-nfe'><i class='fas fa-plus-circle'></i>&nbsp;Adicionar&nbsp;</a>"
                                },

                            },


                        ]

                    });

                };


            }

        

    });


    function a3(dados){
        

        
        const xml = dados;

                // Obter certificados do cliente
        pki.listCertificates({
                    selectId: 'certificateSelect',
                    onFinished: function () {
                        
                        
                        $('#certificateModal').on('hidden.bs.modal', function () {
                            var selectedCertThumbprint = $('#certificateSelect').val();
                            if (!selectedCertThumbprint) {
                                alert("Selecione um certificado para continuar.");
                                return;
                            }
                        
                            // Continue com a assinatura
                        });
                        
                        
                        
                        
                    }
        });
        
        
        

        // Quando o usuário selecionar um certificado
        var selectedCertThumbprint = $('#certificateSelect').val();

                    // Assinar o XML
        pki.signWithRestPki({
                        thumbprint: selectedCertThumbprint,
                        dataToSign: xml,
                        signaturePolicy: pki.standardSignaturePolicies.xmlDSigBasic,
                        onFinished: function (signedXml) {
                            console.log("XML Assinado:", signedXml);
                            
                            return false;

                            // Enviar XML assinado para a API
                            $.ajax({
                                url: '/api/send-xml', // Endpoint para enviar à SEFAZ
                                type: 'POST',
                                dataType: 'json',
                                contentType: 'application/json',
                                data: JSON.stringify({ signedXml: signedXml }),
                                success: function (response) {
                                    alert("XML enviado com sucesso!");
                                    console.log(response);
                                },
                                error: function (xhr, status, error) {
                                    console.error("Erro ao enviar o XML:", error);
                                }
                            });
                        },
                        onError: function (error) {
                            console.error("Erro ao assinar o XML:", error);
                        }
        });

      

        
    }


    function exibe_nfe(){

        var dados = $('#dados_pesquisa_nfe').val();

        $('#tabelaNFe tbody').empty();

        $('#tabelaNFe').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + 'Fiscal/pesq_nfe/?dados=' + dados,
            "autoWidth": false,
            "filter": false,
            "lengthChange": false,
            "aoColumnDefs": [
                { "targets": 0, "width": "5%" },
                { "targets": 1, "width": "30%" },
                { "targets": 2, "width": "10%" },
                {
                    "targets": 3, "width": "40%",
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
                    "targets": 6, "width": "5%",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },

            ]

        });


    }
    
    function exibe_nfe_tipo(tipo = NULL){

        var url = 'Fiscal/pesq_nfe_tipo/?tipo=' +tipo +
                  '&dt_inicial='+ $('#dt_inicial_nfe').val() + 
                  '&dt_final=' + $('#dt_final_nfe').val();

        $('#tabelaNFe tbody').empty();

        $('#tabelaNFe').DataTable({
            "destroy": true,
            "language": { "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json" },
            "ajax": BASE_URL + url,
            "autoWidth": false,
            "filter": false,
            "lengthChange": false,
            "aoColumnDefs": [
                { "targets": 0, "width": "5%" },
                { "targets": 1, "width": "30%" },
                { "targets": 2, "width": "10%" },
                {
                    "targets": 3, "width": "40%",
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
                    "targets": 6, "width": "5%",
                    createdCell: function (td, cellData, rowData, row, col) {
                        $(td).css('text-align', 'right');
                    }
                },

            ]

        });


    }

    function download_nfe(tipo = NULL){
        var url = 'Fiscal/download_xml/?tipo=' +tipo +
        '&dt_inicial='+ $('#dt_inicial_nfe').val() + 
        '&dt_final=' + $('#dt_final_nfe').val();

        $.ajax({
            url: BASE_URL + url,
            dataType: "json",
            type: 'GET',
            crossDomain: true,
            success: function (data) {

                console.log(data)
            },
        });

    }

    // Função para iniciar o download
function downloadFile(filename, content) {
    const blob = new Blob([content], { type: 'text/xml' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}


    

});
