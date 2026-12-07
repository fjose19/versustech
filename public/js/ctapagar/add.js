$(document).ready(function(){



aBoletos = [];
iCont = 0; 



$('#btn-lancar-boleto').click(function(){

    iCont += 1;

    aBoletos.push({
       iCont: iCont,
       dt_vcto: $('#dt_vcto').val(),
       numero_conta: $('#numero_conta').val(),
       ean:$('#ean').val(),
       tipo_conta:$('#tipo_conta').val(),
       valor: $('#valor').val(),
    });
   
    limpaEdtLcto();
    listar();

});


function limpaEdtLcto (){
   
   $('#numero_conta').val('');
   $('#valor').val('');
   $('#dt_vcto').val('');
   $('#ean').val('');
   
}

function listar(){
   
    $('#tblBoletos tbody').empty();

    for (var i = 0; i < aBoletos.length; i++) {

        var $tr = $("<tr></tr>");

        var $tdChave = $("<td style='display:none;' class='chave_boleto' name='chave_boleto[]'></td>");
        var $tdEan = $("<td style='display:none;' class='ean' name='ean[]'></td>");
        var $tdtipo_conta = $("<td style='width: 150px; font-size:14px; font-weight: bold; color:black' class='tipo_conta' name='tipo_conta[]'></td>");
        var $tdnumero_conta = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='numero_conta' name='numero_conta[]'></td>");
        var $tdDtVcto = $("<td style='width: 380px; font-size:14px; font-weight: bold; color:black' class='dt_vcto' name='dt_vcto[]'></td>");
        var $tdVl = $("<td style='width: 50px; text-align:right; font-size:14px;font-weight: bold;color:black' class='valor' name='valor[]' data-format='0,0.00'></td>");
        var $btnREMOVE = $("<td style='width: 50px; text-align: center;'><button type='button' title='Remover Boleto' class='btn-del-boleto btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button></td>");

        $tdChave.text(aBoletos[i]['iCont']);
        $tdEan.text(aBoletos[i]['ean']);
        $tdtipo_conta.text(aBoletos[i]['tipo_conta']);
        $tdnumero_conta.text(aBoletos[i]['numero_conta']);
        $tdDtVcto.text(aBoletos[i]['dt_vcto']);
        $tdVl.text(aBoletos[i]['valor']);

        $tr.append($tdChave);
        $tr.append($tdEan);
        $tr.append($tdtipo_conta);
        $tr.append($tdnumero_conta);
        $tr.append($tdDtVcto);
        $tr.append($tdVl);
        $tr.append($btnREMOVE);

        $("#d-tblBoletos").append($tr);

        }
}


$('#btn-gravar-boletos').click(function () {
        

    if ( aBoletos == '') {
        
            Swal.fire({
                icon: 'error',
                width: 300,
                title: 'Opss!',
                html: '<strong style="color: #ff0000">Você não tem Boletos Lançados!</strong>',
            });

        
    }
   
    
    $('#boletos').empty();

    for (var i = 0; i < aBoletos.length; i++) {


        var dBoletos = '<li>\
                <input type="hidden" name="tipo_conta_pagar[]" value="' + aBoletos[i]['tipo_conta'] + '" readonly>\
                <input type="hidden" name="ean_pagar[]" value="' + aBoletos[i]['ean'] + '" readonly>\
                <input type="hidden" name="numero_conta_pagar[]" value="' + aBoletos[i]['numero_conta'] + '" readonly>\
                <input type="hidden" name="dt_vcto_pagar[]" value="' + aBoletos[i]['dt_vcto'] + '" readonly>\
                <input type="hidden" name="valor_pagar[]" value="' + aBoletos[i]['valor'] + '" class="money" data-format="R$ 0,0.00" readonly>\
            </li>';

        $('#boletos').append(dBoletos);
    };


    $('#frm-grava-boletos').submit();


});


$('#d-tblBoletos').on('click', '.btn-del-boleto', function () {


    var linha = $(this).closest('tr');
    var celula = linha.find('.chave_boleto').text();

    remover_PGTO(aBoletos, celula);

    $(this).parent().parent().remove();


});

function remover_PGTO(array, chave) {
    var result = array.filter(function (el) {
        return el.iCont == chave;
    });

    for (var elemento of result) {
        var index = array.indexOf(elemento);
        array.splice(index, 1);
    }

}



});