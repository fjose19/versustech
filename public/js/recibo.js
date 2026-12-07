$(document).ready(function(){

    var  chTipoPgto = 0;
    var array_ccx = [];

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

        console.log(array_ccx);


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


    

    $("#frmReciboCCx").on('submit',function(e){
//        e.preventDefault();

     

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


        

      });


    $("#frmlctopgto").on('submit',function(e){
   //     e.preventDefault();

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

      });


    
 
 
 });