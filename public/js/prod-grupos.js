$(document).ready(function () {

        $('#grupo_prod_lucro').val('0');
        $('#grupo_prod_ncm').val('00000000');
        $('#grupo_prod_cfop').val('5102');
        $('#grupo_prod_icms').val('102');
        $('#grupo_prod_aliq_icms').val('0');
        $('#grupo_prod_aliq_cofins').val('0');
        $('#grupo_prod_aliq_pis').val('0');
        $('#grupo_prod_aliq_ipi').val('0');


        

        $('#d-tblGrupos').on('click', '.btn-atualia-ncm', function () {

                var grupo = this.value;


                $.ajax({
                        url: BASE_URL + 'produtos/atualizancm',
                        dataType: "json",
                        type: 'POST',
                        data:{
                             grupo_id : grupo
                        },
                        success: function (data) {

                                console.log(data);

                                
                                Swal.fire({
                                        icon: 'success',
                                        width: 300,
                                        title: 'Sucesso!',
                                        html: 'Produto cadastrado com sucesso!',
                                    });
                
                        },
                        error: function (data) {

                                console.log(data);


                                Swal.fire({
                                        icon: 'error',
                                        width: 300,
                                        title: 'Erro!',
                                        html: 'Deu Erro ao Atualizar o NCMs!',
                                    });
                
                
                        },
                    });



        });



});