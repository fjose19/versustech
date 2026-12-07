$(document).ready(function(){

   $('#btn-buscar-nfce').click(function(){

        const dt_inicial = $('#dt_inicial_nfce').val();
        const dt_final   = $('#dt_final_nfce').val();

        $.ajax({
            url: BASE_URL + 'nfce/resumoNFCe/?dt_inicial_nfce=' + dt_inicial + '&dt_final_nfce=' + dt_final, 
            dataType: "json",
            type: 'GET',
            success: function (data) {

                console.log(data);

                $('#lbl-total-autorizadas').val(data['Autorizadas']);
                $('#lbl-totalCanceladas').val(data['Canceladas']);

            }
        });

   });

});