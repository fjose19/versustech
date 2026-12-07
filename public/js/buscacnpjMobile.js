   $(document).ready(function() {

            function limpa_formulário_cnpj() {
                // Limpa valores do formulário de cep.
                
                $(".nome").val("");
                $(".fantasia").val("");
                $(".email").val("");
                
                $(".rua").val("");
                $(".bairro").val("");
                $(".cidade").val("");
                $(".uf").val("");
                $(".ibge").val("");
                $(".cep").val("");
                $(".telefone").val("");
            }
            
            //Quando o campo cep perde o foco.
            $(".cnpj").blur(function() {

                //Nova variável "cep" somente com dígitos.
                var cnpj = $(this).val().replace(/\D/g, '');
                var tamanho = cnpj.length; // conta os dígitos

                //Verifica se campo CNPJ possui valor informado e é de fato um CNPJ.
                if (cnpj != "" && tamanho === 14) {

                    //Expressão regular para validar o CEP.
                  
                        //Preenche os campos com "..." enquanto consulta webservice.
                
                        $(".nome").val("...");
                        $(".fantasia").val("...");
                        $(".email").val("...");
                                        
                        $(".rua").val("...");
                        $(".bairro").val("...");
                        $(".cidade").val("...");
                        $(".uf").val("...");
                        $(".ibge").val("...");
                        $(".cep").val("...");
                        $(".telefone").val("...");

                        // retira a mascara do cnpj 
                        var cnpj = $(this).val().replace(/[^0-9]/g, '');

                        //Consulta o webservice viacep.com.br/
                        $.ajax({
                            
                            'url':'https://www.receitaws.com.br/v1/cnpj/'+ cnpj,
                            'type':'GET',
                            'dataType':'jsonp',
                            'success':function(dados){
                                
                                if(dados.nome == undefined){
                                    alert(dados.status + ' ' + dados.message)
                                } else {

                                    $(".nome").val(dados.nome);
                                    $(".fantasia").val(dados.fantasia);
                                    $(".email").val(dados.email);
                                    
                                    $(".rua").val(dados.logradouro);
                                    $(".bairro").val(dados.bairro);
                                    $(".cidade").val(dados.municipio);
                                    $(".uf").val(dados.uf);
                                    $(".cep").val(dados.cep);
                                    $(".telefone").val(dados.telefone);
                                    
                                    //Consulta o webservice viacep.com.br/
                                    var cep = (dados.cep).replace(/\D/g, '');

                                    $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dadosend) {

                                        if (!("erro" in dadosend)) {
                                            //Atualiza os campos com os valores da consulta.
                                            $("#ibge").val(dadosend.ibge);
                                        } //end if.
                                        else {
                                            //CEP pesquisado não foi encontrado.
                                            alert("CEP não encontrado.");
                                        }
                                    });
                                    
                                    //Consulta Sintegra
                                    
                                    
                                }
                                
                            }
                                
                        });
                        
                        token = 'CA2E5756-185A-48DA-A07B-ACF5352CF9FB';
                        
                        $.ajax({
                            
                           'url':'https://www.sintegraws.com.br/api/v1/execute-api.php?token='+ token +'&cnpj='+cnpj+'&plugin=ST',
                           'type':'GET',
                           'dataType':'jsonp',
                           'success':function(sintegra){
                                
                                if(sintegra.inscricao_estadual == undefined){
                                    alert(sintegra.status + ' ' + sintegra.message)
                                } else {

                                    $("#inscricao_estadual").val(sintegra.inscricao_estadual);
                                }
                                
                           }    
                        })
                        
                    } //end if.
                  
                 //end if.
                else {
                    //cep sem valor, limpa formulário.
                    limpa_formulário_cep();
                }
            });
        });