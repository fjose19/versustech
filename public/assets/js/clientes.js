// JQuery
$(document).ready(function ($) {

    var pessoa_fisica = $('#pessoa_fisica');
    var pessoa_juridica = $('#pessoa_juridica');
    var enderecos = [];
    var chave = 0;

    if (pessoa_fisica.is(":checked")) {

        $('.pessoa_juridica').hide();
        $('.pessoa_fisica').show();
    }

    if (pessoa_juridica.is(":checked")) {

        $('.pessoa_fisica').hide();
        $('.pessoa_juridica').show();
    }

    pessoa_fisica.click(function () {

        $('.pessoa_juridica').hide();
        $('.pessoa_fisica').show();

    });

    pessoa_juridica.click(function () {

        $('.pessoa_fisica').hide();
        $('.pessoa_juridica').show();

    });

    $('#link-add-endereco').click(function (e) {
        e.preventDefault();
        
        chave = enderecos.length; 

        chave += 1;

        enderecos.push({
            chave: chave,
            cep: $('#cep').val(),
            uf: $('#uf').val(),
            ibge: $('#ibge').val(),
            cidade: $('#cidade').val(),
            bairro: $('#bairro').val(),
            logradouro: $('#rua').val(),
            complemento: $('#complemento').val(),
            referencia: $('#referencia').val(),
            tipoEndereco: $('#tipo_endereco').val(),
        })

        Swal.fire({
            icon: 'success',
            width: 300,
            title: 'Tudo Certo!',
            html: '<strong style="color: #5F9EA0">Endereço Adicionado com Sucesso!</strong>',
        });


    });
    $('#link-view-endereco').click(function (e) {
        e.preventDefault();



        $('#tab-view-enderecos tbody').empty();

        for (var i = 0; i < enderecos.length; i++) {

            var $tr = $("<tr class='linha' ></tr>");

            var $tdCHAVE = $("<td style='width: 50px;' class='chave' name='chave[]' value=" + enderecos[i]['chave'] + " ></td>");
            var $tdCEP = $("<td style='width: 150px; name='cep[]' value=" + enderecos[i]['cep'] + "></td>");
            var $tdUF = $("<td style='width: 400px;' name='uf[]' value=" + enderecos[i]['uf'] + "></td>");
            var $tdCIDADE = $("<td style='width: 400px;' name='cidade[]' value=" + enderecos[i]['cidade'] + "></td>");
            var $tdBAIRRO = $("<td style='width: 400px;' name='bairro[]' value=" + enderecos[i]['bairro'] + "></td>");
            var $tdRUA = $("<td style='width: 400px;' name='rua[]' value=" + enderecos[i]['logradouro'] + "></td>");
            var $tdCOMPLEMENTO = $("<td style='width: 400px;' name='complemento[]' value=" + enderecos[i]['complemento'] + "></td>");
            var $tdREFERENCIA = $("<td style='width: 400px;' name='referencia[]' value=" + enderecos[i]['referencia'] + "></td>");
            var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button title='Remover Endereço' class='btn-remove-endereco btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");


            $tdCHAVE.text((enderecos[i]['chave']));
            $tdCEP.text(enderecos[i]['cep']);
            $tdUF.text(enderecos[i]['uf']);
            $tdCIDADE.text(enderecos[i]['cidade']);
            $tdBAIRRO.text(enderecos[i]['bairro']);
            $tdRUA.text(enderecos[i]['logradouro']);
            $tdCOMPLEMENTO.text(enderecos[i]['complemento']);
            $tdREFERENCIA.text(enderecos[i]['referencia']);

            $tr.append($tdCHAVE);
            $tr.append($tdCEP);
            $tr.append($tdUF);
            $tr.append($tdCIDADE);
            $tr.append($tdBAIRRO);
            $tr.append($tdRUA);
            $tr.append($tdCOMPLEMENTO);
            $tr.append($tdREFERENCIA);
            $tr.append($btnREMOVE);

            $("#tab-view-enderecos tbody").append($tr);

            $('#modal-view-enderecos').modal('show');


        };

    });

    $('#body-view-enderecos').on('click', '.btn-remove-endereco', function () {

        var linha = $(this).closest('tr');
        var celula = linha.find('.chave').text();

        removerPorId(enderecos, celula);

        $(this).parent().parent().remove();


    });


    $('#btn-add-clientes').click(function () {

        if (enderecos.length < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Ops!',
                html: '<strong style="color: red">Nenhum Endereço Adicionado!</strong>',
            });

            return false;
        }

        enviar_cliente_add();

        $('#form-add-prod').submit();

    });
   
    $('#btn-edit-clientes').click(function () {

        if (enderecos.length < 1) {
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Ops!',
                html: '<strong style="color: red">Nenhum Endereço Adicionado!</strong>',
            });

            return false;
        }

        enviar_cliente_add();

        $('#form-edit-prod').submit();

    });


    function enviar_cliente_add() {

        $('#enderecos').empty();

        for (var i = 0; i < enderecos.length; i++) {

            var markup = '<li>\
                   <input type="hidden" name="cep[]" value="' + enderecos[i]['cep'] + '" readonly>\
                   <input type="hidden" name="uf[]" value="' + enderecos[i]['uf'] + '" readonly>\
                   <input type="hidden" name="ibge[]" value="' + enderecos[i]['ibge'] + '" readonly>\
                   <input type="hidden" name="cidade[]" value="'+ enderecos[i]['cidade'] + '" readonly>\
                   <input type="hidden" name="bairro[]" value="'+ enderecos[i]['bairro'] + '" readonly>\
                   <input type="hidden" name="logradouro[]" value="'+ enderecos[i]['logradouro'] + '" readonly>\
                   <input type="hidden" name="complemento[]" value="'+ enderecos[i]['complemento'] + '" readonly>\
                   <input type="hidden" name="referencia[]" value="'+ enderecos[i]['referencia'] + '" readonly>\
                   <input type="hidden" name="tipoEndereco[]" value="'+ enderecos[i]['tipoEndereco'] + '" readonly>\
               </li>';

            $("#enderecos").append(markup);

        };

    }


    function removerPorId(array, chave) {
        var result = array.filter(function (el) {
            return el.chave == chave;
        });

        for (var elemento of result) {
            var index = array.indexOf(elemento);
            array.splice(index, 1);
        }
    };


    // Buscar Enderecos Cadastrados

    

    var cliente_id = $('#cliente_id').val();
    if (cliente_id) {
        $.ajax({
            url: BASE_URL + 'clientes/view_enderecos/' + cliente_id,
            dataType: "json",
            type: 'POST',
            success: function (data) {

                if(data['status'] == 200){
                     
                    var qtdeEnderecos = data['dados'].length;

                    for(var i=0; i < qtdeEnderecos; i++){

                        chave += 1;

                        enderecos.push({
                            chave: chave,
                            cep: data['dados'][i]['cep'],
                            uf: data['dados'][i]['uf'],
                            ibge: data['dados'][i]['ibge'],
                            cidade: data['dados'][i]['cidade'],
                            bairro: data['dados'][i]['bairro'],
                            logradouro: data['dados'][i]['logradouro'],
                            complemento: data['dados'][i]['complemento'],
                            referencia: data['dados'][i]['referencia'],
                            tipoEndereco: data['dados'][i]['tipo_endereco']
                        })
                    }

                }
               

            },
          

        });
    }

  

});

