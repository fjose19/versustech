   $(document).ready(function() {
       
        $("#btn-buscar").click(function(){      
       
                $("#municipio option").remove();
            
                var uf = $("#uf").val();

                //Verifica se campo cep possui valor informado.
                if (uf != "") {

                        //Consulta o webservice viacep.com.br/
                        $.getJSON("https://servicodados.ibge.gov.br/api/v1/localidades/estados/"+uf+"/municipios", function(dados) {

                            console.log(dados);

                            if ( dados.length > 0) {
                                
                                var option = '<option>Selecione o Municipio</option>';
                                
                                $.each(dados, function(i, obj){
				  option += '<option value="'+obj.id+'"><strong>'+obj.nome+'</strong></option>';
			        })  
                                
                                $('#municipio').html(option).show();
                                
                            } //end if.
                            else {
                                //UF pesquisado não foi encontrado.
                                alert("Municipios para UF informada não encontrados.");
                            }
                        });
                    } //end if.
                    else {
                        alert("UF Inválido");
                    }
        });
});

