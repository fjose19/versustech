$(document).ready(function(){
    
    $("#prod_grupo_id").change(function(){

     




    
        var prod_grupo_id = $("#prod_grupo_id").val();
        
            if (prod_grupo_id > 0){

                $.ajax({
                    url: BASE_URL + 'ajax/produtos_grupo',
                    dataType: "json",
                    type: 'POST',
                    data: {
                        pesq: prod_grupo_id,
                    },
                    success: function (data) {

                            $("#prod_cfop").val(data[0]['grupo_prod_cfop']);
                            $("#prod_ncm").val(data[0]['grupo_prod_ncm']);

                            $("#prod_cst_icms").val(data[0]['grupo_prod_icms']);
                            $("#prod_cst_pis").val(data[0]['grupo_prod_pis']);
                            $("#prod_cst_cofins").val(data[0]['grupo_prod_cofins']);
                            $("#prod_cst_ipi").val(data[0]['grupo_prod_ipi']);

                            $("#prod_aliq_icms").val(data[0]['grupo_prod_aliq_icms']);
                            $("#prod_aliq_pis").val(data[0]['grupo_prod_aliq_pis']);
                            $("#prod_aliq_cofins").val(data[0]['grupo_prod_aliq_cofins']);
                            $("#prod_aliq_ipi").val(data[0]['grupo_prod_aliq_ipi']);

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

            }
        
    })
   
   
   
   
    
})

