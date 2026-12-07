$(document).ready(function (){

    arr_permissoes = [];
    
         $('#cb-produtos').show();
         $('#cb-grupos').hide();
         $('#cb-subgrupo').hide();
         $('#cb-marcas').hide();
         $('#cb-classe').hide();
         
         $('#cb-permissao-vendas').show();
         $('#cb-permissao-guias').hide();
         $('#cb-permissao-auxiliares').hide();
         
         $('#cb-fonte').hide();
         $('#cb-cta-corrente').hide();
         $('#cb-caixa').hide();

                
    
    $("#tp_produtos").change(function(){
       var index = $(this).val();
       
        switch (index){
                case '1': 
                     $('#cb-produtos').show();
                     $('#cb-grupos').hide();
                     $('#cb-subgrupo').hide();
                     $('#cb-marcas').hide(); 
                     $('#cb-classe').hide(); 
                     break;
                case '2': 
                     $('#cb-produtos').hide();
                     $('#cb-grupos').show();
                     $('#cb-subgrupo').hide();
                     $('#cb-marcas').hide();
                     $('#cb-classe').hide();
                     break;
                case '3': 
                     $('#cb-produtos').hide();
                     $('#cb-grupos').hide();
                     $('#cb-subgrupo').show();
                     $('#cb-marcas').hide();
                     $('#cb-classe').hide();
                     break;
                case '4': 
                     $('#cb-produtos').hide();
                     $('#cb-grupos').hide();
                     $('#cb-subgrupo').hide();
                     $('#cb-marcas').show();
                     $('#cb-classe').hide();
                     break;
                case '5': 
                     $('#cb-produtos').hide();
                     $('#cb-grupos').hide();
                     $('#cb-subgrupo').hide();
                     $('#cb-marcas').hide();
                     $('#cb-classe').show();
                     break;
        };
       
    });
  
    
    $("#tp_mov").change(function(){
       var index = $(this).val();
       
        switch (index){
                case '1': 
                     $('#cb-permissao-vendas').show();
                     $('#cb-permissao-guias').hide();
                     $('#cb-permissao-auxiliares').hide();
                     break;
                case '2': 
                     $('#cb-permissao-vendas').hide();
                     $('#cb-permissao-guias').hide();
                     $('#cb-permissao-auxiliares').show();
                     break;
                case '3': 
                     $('#cb-permissao-vendas').hide();
                     $('#cb-permissao-guias').show();
                     $('#cb-permissao-auxiliares').hide();
                     break;
                case '4': 
                     $('#cb-permissao-vendas').hide();
                     $('#cb-permissao-guias').hide();
                     $('#cb-permissao-auxiliares').hide();
                     break;
        };
       
    });

    $("#tp_financeiro").change(function(){
       var index = $(this).val();
       
        switch (index){
                case '1': 
                     $('#cb-caixa').show();
                     $('#cb-cta-corrente').hide();
                     $('#cb-fonte').hide();
                     break;
                case '2': 
                     $('#cb-fonte').show();
                     $('#cb-cta-corrente').hide();
                     $('#cb-caixa').hide();
                     break;
                case '3': 
                     $('#cb-fonte').hide();
                     $('#cb-cta-corrente').show();
                     $('#cb-caixa').hide();
                     break;
                
        };
       
    });
    
    
   $('#db-usuarios').on('click', '.btn-permissao',function(){

        var id_user  = $(this)    // $(this) representa o checkbox
                    .parent()              // Navega para o elemento pai (td)
                    .parent()              // Navega para o pai de td (tr)
                    .find(':nth-child(1)') // Encontra o elemento do seletor
                    .html();              

        $("#frmPermissoes").attr("action", "usuarios/permissoes/"+id_user); 
       
        $.ajax({
            url: BASE_URL + 'usuarios/permissoes_get',
            dataType: "json",
            type: 'POST',
            data:{
               usuario_id:id_user
            },
            success: function (data) {
                
               arr_permissoes = []; 
               arr_permissoes = data;
               
               if(arr_permissoes['acessa_faturas'] == '1'){
                    $('#acessa_faturas').prop('checked', true)
               } else {
                    $('#acessa_faturas').prop('checked', false)
               }

               if(arr_permissoes['apaga_venda'] == '1'){
                    $('#apaga_venda').prop('checked', true)
               } else {
                    $('#apaga_venda').prop('checked', false)
               }
               
               if(arr_permissoes['venda_edit'] == '1'){
                    $('#venda_edit').prop('checked', true)
               } else {
                    $('#venda_edit').prop('checked', false)
               }
               
               if(arr_permissoes['venda_imp_pedido'] == '1'){
                    $('#venda_imp_pedido').prop('checked', true)
               } else {
                    $('#venda_imp_pedido').prop('checked', false)
               }
               
               if(arr_permissoes['venda_pgto_add'] == '1'){
                    $('#venda_pgto_add').prop('checked', true)
               } else {
                    $('#venda_pgto_add').prop('checked', false)
               }
               
               if(arr_permissoes['venda_pgto_edit'] == '1'){
                    $('#venda_pgto_edit').prop('checked', true)
               } else {
                    $('#venda_pgto_edit').prop('checked', false)
               }

               if(arr_permissoes['venda_edit_vendedor'] == '1'){
                    $('#venda_edit_vendedor').prop('checked', true)
               } else {
                    $('#venda_edit_vendedor').prop('checked', false)
               }
               
               if(arr_permissoes['venda_imp_contrato'] == '1'){
                    $('#venda_imp_contrato').prop('checked', true)
               } else {
                    $('#venda_imp_contrato').prop('checked', false)
               }
               
               if(arr_permissoes['venda_imp_guias'] == '1'){
                    $('#venda_imp_guias').prop('checked', true)
               } else {
                    $('#venda_imp_guias').prop('checked', false)
               }
               
               if(arr_permissoes['acessa_guias'] == '1'){
                    $('#acessa_guias').prop('checked', true)
               } else {
                    $('#acessa_guias').prop('checked', false)
               }

               if(arr_permissoes['acessa_user'] == '1'){
                    $('#acessa_user').prop('checked', true)
               } else {
                    $('#acessa_user').prop('checked', false)
               }
               
               if(arr_permissoes['preco_altera'] == '1'){
                    $('#preco_altera').prop('checked', true)
               } else {
                    $('#preco_altera').prop('checked', false)
               }
               if(arr_permissoes['acessa_filial'] == '1'){
                    $('#acessa_filial').prop('checked', true)
               } else {
                    $('#acessa_filial').prop('checked', false)
               }
               
               if(arr_permissoes['fornecedor_index'] == '1'){
                    $('#fornecedor_index').prop('checked', true)
               } else {
                    $('#fornecedor_index').prop('checked', false)
               }
               if(arr_permissoes['fornecedor_add'] == '1'){
                    $('#fornecedor_add').prop('checked', true)
               } else {
                    $('#fornecedor_add').prop('checked', false)
               }
               if(arr_permissoes['fornecedor_edit'] == '1'){
                    $('#fornecedor_edit').prop('checked', true)
               } else {
                    $('#fornecedor_edit').prop('checked', false)
               }
               if(arr_permissoes['fornecedor_del'] == '1'){
                    $('#fornecedor_del').prop('checked', true)
               } else {
                    $('#fornecedor_del').prop('checked', false)
               }
               if(arr_permissoes['fornecedor_rel'] == '1'){
                    $('#fornecedor_rel').prop('checked', true)
               } else {
                    $('#fornecedor_rel').prop('checked', false)
               }
               
               // Associados
               if(arr_permissoes['associados_index'] == '1'){
                    $('#associados_index').prop('checked', true)
               } else {
                    $('#associados_index').prop('checked', false)
               }
               if(arr_permissoes['associados_add'] == '1'){
                    $('#associados_add').prop('checked', true)
               } else {
                    $('#associados_add').prop('checked', false)
               }
               if(arr_permissoes['associados_edit'] == '1'){
                    $('#associados_edit').prop('checked', true)
               } else {
                    $('#associados_edit').prop('checked', false)
               }
               if(arr_permissoes['associados_del'] == '1'){
                    $('#associados_del').prop('checked', true)
               } else {
                    $('#associados_del').prop('checked', false)
               }
               if(arr_permissoes['associados_rel'] == '1'){
                    $('#associados_rel').prop('checked', true)
               } else {
                    $('#associados_rel').prop('checked', false)
               }

               // prontuarios
               if(arr_permissoes['prontuario_index'] == '1'){
                    $('#prontuario_index').prop('checked', true)
               } else {
                    $('#prontuario_index').prop('checked', false)
               }
               if(arr_permissoes['prontuario_add'] == '1'){
                    $('#prontuario_add').prop('checked', true)
               } else {
                    $('#prontuario_add').prop('checked', false)
               }
               if(arr_permissoes['prontuario_imp'] == '1'){
                    $('#prontuario_imp').prop('checked', true)
               } else {
                    $('#prontuario_imp').prop('checked', false)
               }
               if(arr_permissoes['prontuario_del'] == '1'){
                    $('#prontuario_del').prop('checked', true)
               } else {
                    $('#prontuario_del').prop('checked', false)
               }
               
               if(arr_permissoes['prontuario_edit'] == '1'){
                    $('#prontuario_edit').prop('checked', true)
               } else {
                    $('#prontuario_edit').prop('checked', false)
               }
               
               // especialidades
               if(arr_permissoes['especialidade_index'] == '1'){
                    $('#especialidade_index').prop('checked', true)
               } else {
                    $('#especialidade_index').prop('checked', false)
               }
               if(arr_permissoes['especialidade_add'] == '1'){
                    $('#especialidade_add').prop('checked', true)
               } else {
                    $('#especialidade_add').prop('checked', false)
               }
               
               if(arr_permissoes['especialidade_del'] == '1'){
                    $('#especialidade_del').prop('checked', true)
               } else {
                    $('#especialidade_del').prop('checked', false)
               }
               
               if(arr_permissoes['especialidade_edit'] == '1'){
                    $('#especialidade_edit').prop('checked', true)
               } else {
                    $('#especialidade_edit').prop('checked', false)
               }
               
                // Vendedores
               if(arr_permissoes['vendedores_index'] == '1'){
                    $('#vendedores_index').prop('checked', true)
               } else {
                    $('#vendedores_index').prop('checked', false)
               }
               if(arr_permissoes['vendedores_add'] == '1'){
                    $('#vendedores_add').prop('checked', true)
               } else {
                    $('#vendedores_add').prop('checked', false)
               }
               if(arr_permissoes['vendedores_edit'] == '1'){
                    $('#vendedores_edit').prop('checked', true)
               } else {
                    $('#vendedores_edit').prop('checked', false)
               }
               if(arr_permissoes['vendedores_del'] == '1'){
                    $('#vendedores_del').prop('checked', true)
               } else {
                    $('#vendedores_del').prop('checked', false)
               }
               if(arr_permissoes['vendedores_rel'] == '1'){
                    $('#vendedores_rel').prop('checked', true)
               } else {
                    $('#vendedores_rel').prop('checked', false)
               }

                // classificação de Procedimentos
               if(arr_permissoes['procedimento_index'] == '1'){
                    $('#procedimento_index').prop('checked', true)
               } else {
                    $('#procedimento_index').prop('checked', false)
               }
               if(arr_permissoes['procedimento_add'] == '1'){
                    $('#procedimento_add').prop('checked', true)
               } else {
                    $('#procedimento_add').prop('checked', false)
               }
               if(arr_permissoes['procedimento_edit'] == '1'){
                    $('#procedimento_edit').prop('checked', true)
               } else {
                    $('#procedimento_edit').prop('checked', false)
               }
               if(arr_permissoes['procedimento_del'] == '1'){
                    $('#procedimento_del').prop('checked', true)
               } else {
                    $('#procedimento_del').prop('checked', false)
               }
               if(arr_permissoes['procedimento_rel'] == '1'){
                    $('#procedimento_rel').prop('checked', true)
               } else {
                    $('#procedimento_rel').prop('checked', false)
               }
               
               
                // classificação de Procedimentos
               if(arr_permissoes['proc_classe_index'] == '1'){
                    $('#proc_classe_index').prop('checked', true)
               } else {
                    $('#proc_classe_index').prop('checked', false)
               }
               if(arr_permissoes['proc_classe_add'] == '1'){
                    $('#proc_classe_add').prop('checked', true)
               } else {
                    $('#proc_classe_add').prop('checked', false)
               }
               if(arr_permissoes['proc_classe_edit'] == '1'){
                    $('#proc_classe_edit').prop('checked', true)
               } else {
                    $('#proc_classe_edit').prop('checked', false)
               }
               if(arr_permissoes['proc_classe_del'] == '1'){
                    $('#proc_classe_del').prop('checked', true)
               } else {
                    $('#proc_classe_del').prop('checked', false)
               }
               if(arr_permissoes['proc_classe_rel'] == '1'){
                    $('#proc_classe_rel').prop('checked', true)
               } else {
                    $('#proc_classe_rel').prop('checked', false)
               }


               if(arr_permissoes['proc_clinica'] == '1'){
                    $('#proc_clinica').prop('checked', true)
               } else {
                    $('#proc_clinica').prop('checked', false)
               }

                // permissoes rede médica
               if(arr_permissoes['redemedica_index'] == '1'){
                    $('#redemedica_index').prop('checked', true)
               } else {
                    $('#redemedica_index').prop('checked', false)
               }
               if(arr_permissoes['redemedica_add'] == '1'){
                    $('#redemedica_add').prop('checked', true)
               } else {
                    $('#redemedica_add').prop('checked', false)
               }
               if(arr_permissoes['redemedica_edit'] == '1'){
                    $('#redemedica_edit').prop('checked', true)
               } else {
                    $('#redemedica_edit').prop('checked', false)
               }
               if(arr_permissoes['redemedica_del'] == '1'){
                    $('#redemedica_del').prop('checked', true)
               } else {
                    $('#redemedica_del').prop('checked', false)
               }
               if(arr_permissoes['redemedica_rel'] == '1'){
                    $('#redemedica_rel').prop('checked', true)
               } else {
                    $('#redemedica_rel').prop('checked', false)
               }
                
                // permissoes medicos
               if(arr_permissoes['medico_index'] == '1'){
                    $('#medico_index').prop('checked', true)
               } else {
                    $('#medico_index').prop('checked', false)
               }
               if(arr_permissoes['medico_add'] == '1'){
                    $('#medico_add').prop('checked', true)
               } else {
                    $('#medico_add').prop('checked', false)
               }
               if(arr_permissoes['medico_edit'] == '1'){
                    $('#medico_edit').prop('checked', true)
               } else {
                    $('#medico_edit').prop('checked', false)
               }
               if(arr_permissoes['medico_del'] == '1'){
                    $('#medico_del').prop('checked', true)
               } else {
                    $('#medico_del').prop('checked', false)
               }
               if(arr_permissoes['medico_rel'] == '1'){
                    $('#medico_rel').prop('checked', true)
               } else {
                    $('#medico_rel').prop('checked', false)
               }
               if(arr_permissoes['medico_comissao'] == '1'){
                    $('#medico_comissao').prop('checked', true)
               } else {
                    $('#medico_comissao').prop('checked', false)
               }
               
               
               
                // permissoes Plano Assistencial
               if(arr_permissoes['plano_proc_index'] == '1'){
                    $('#plano_proc_index').prop('checked', true)
               } else {
                    $('#plano_proc_index').prop('checked', false)
               }
               if(arr_permissoes['plano_proc_add'] == '1'){
                    $('#plano_proc_add').prop('checked', true)
               } else {
                    $('#plano_proc_add').prop('checked', false)
               }
               if(arr_permissoes['plano_proc_edit'] == '1'){
                    $('#plano_proc_edit').prop('checked', true)
               } else {
                    $('#plano_proc_edit').prop('checked', false)
               }
               if(arr_permissoes['plano_proc_del'] == '1'){
                    $('#plano_proc_del').prop('checked', true)
               } else {
                    $('#plano_proc_del').prop('checked', false)
               }
               if(arr_permissoes['plano_proc_rel'] == '1'){
                    $('#plano_proc_rel').prop('checked', true)
               } else {
                    $('#plano_proc_rel').prop('checked', false)
               }
               
              // permissoes tabelas auxiliares
               if(arr_permissoes['acessa_tp_operacao'] == '1'){
                    $('#acessa_tp_operacao').prop('checked', true)
               } else {
                    $('#acessa_tp_operacao').prop('checked', false)
               }
               if(arr_permissoes['acessa_status_pedido'] == '1'){
                    $('#acessa_status_pedido').prop('checked', true)
               } else {
                    $('#acessa_status_pedido').prop('checked', false)
               }
               if(arr_permissoes['acessa_canal_vendas'] == '1'){
                    $('#acessa_canal_vendas').prop('checked', true)
               } else {
                    $('#acessa_canal_vendas').prop('checked', false)
               }
              
                // permissoes Relatórios de Vendas
               if(arr_permissoes['venda_rel'] == '1'){
                    $('#venda_rel').prop('checked', true)
               } else {
                    $('#venda_rel').prop('checked', false)
               }
               if(arr_permissoes['venda_rel_periodo'] == '1'){
                    $('#venda_rel_periodo').prop('checked', true)
               } else {
                    $('#venda_rel_periodo').prop('checked', false)
               }
               if(arr_permissoes['venda_rel_vendedor'] == '1'){
                    $('#venda_rel_vendedor').prop('checked', true)
               } else {
                    $('#venda_rel_vendedor').prop('checked', false)
               }
               if(arr_permissoes['venda_rel_split'] == '1'){
                    $('#venda_rel_split').prop('checked', true)
               } else {
                    $('#venda_rel_split').prop('checked', false)
               }

                // permissoes contas a pagar
                
                // fonte pagadora
               if(arr_permissoes['pagar_fonte_index'] == '1'){
                    $('#pagar_fonte_index').prop('checked', true)
               } else {
                    $('#pagar_fonte_index').prop('checked', false)
               }
               if(arr_permissoes['pagar_fonte_add'] == '1'){
                    $('#pagar_fonte_add').prop('checked', true)
               } else {
                    $('#pagar_fonte_add').prop('checked', false)
               }
               if(arr_permissoes['pagar_fonte_edit'] == '1'){
                    $('#pagar_fonte_edit').prop('checked', true)
               } else {
                    $('#pagar_fonte_edit').prop('checked', false)
               }
               if(arr_permissoes['pagar_fonte_del'] == '1'){
                    $('#pagar_fonte_del').prop('checked', true)
               } else {
                    $('#pagar_fonte_del').prop('checked', false)
               }
               if(arr_permissoes['pagar_fonte_rel'] == '1'){
                    $('#pagar_fonte_rel').prop('checked', true)
               } else {
                    $('#pagar_fonte_rel').prop('checked', false)
               }
               
               // permissoes Faturas               
               if(arr_permissoes['pagar_fatura_index'] == '1'){
                    $('#pagar_fatura_index').prop('checked', true)
               } else {
                    $('#pagar_fatura_index').prop('checked', false)
               }
               if(arr_permissoes['pagar_fatura_rel'] == '1'){
                    $('#pagar_fatura_rel').prop('checked', true)
               } else {
                    $('#pagar_fatura_rel').prop('checked', false)
               }
               
               // Contas contas a pagar
               if(arr_permissoes['pagar_index'] == '1'){
                    $('#pagar_index').prop('checked', true)
               } else {
                    $('#pagar_index').prop('checked', false)
               }
               if(arr_permissoes['pagar_add'] == '1'){
                    $('#pagar_add').prop('checked', true)
               } else {
                    $('#pagar_add').prop('checked', false)
               }
               if(arr_permissoes['pagar_edit'] == '1'){
                    $('#pagar_edit').prop('checked', true)
               } else {
                    $('#pagar_edit').prop('checked', false)
               }
               if(arr_permissoes['pagar_del'] == '1'){
                    $('#pagar_del').prop('checked', true)
               } else {
                    $('#pagar_del').prop('checked', false)
               }
               
               if(arr_permissoes['pagar_rel'] == '1'){
                    $('#pagar_rel').prop('checked', true)
               } else {
                    $('#pagar_rel').prop('checked', false)
               }
               if(arr_permissoes['pagar_baixar'] == '1'){
                    $('#pagar_baixar').prop('checked', true)
               } else {
                    $('#pagar_baixar').prop('checked', false)
               }

                // Contas contas a pagar
               if(arr_permissoes['cta_corrente_index'] == '1'){
                    $('#cta_corrente_index').prop('checked', true)
               } else {
                    $('#cta_corrente_index').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_add'] == '1'){
                    $('#cta_corrente_add').prop('checked', true)
               } else {
                    $('#cta_corrente_add').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_edit'] == '1'){
                    $('#cta_corrente_edit').prop('checked', true)
               } else {
                    $('#cta_corrente_edit').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_del'] == '1'){
                    $('#cta_corrente_del').prop('checked', true)
               } else {
                    $('#cta_corrente_del').prop('checked', false)
               }
               
               if(arr_permissoes['cta_corrente_rel'] == '1'){
                    $('#cta_corrente_rel').prop('checked', true)
               } else {
                    $('#cta_corrente_rel').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_extrato'] == '1'){
                    $('#cta_corrente_extrato').prop('checked', true)
               } else {
                    $('#cta_corrente_extrato').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_lancar'] == '1'){
                    $('#cta_corrente_lancar').prop('checked', true)
               } else {
                    $('#cta_corrente_lancar').prop('checked', false)
               }
               if(arr_permissoes['cta_corrente_transf'] == '1'){
                    $('#cta_corrente_transf').prop('checked', true)
               } else {
                    $('#cta_corrente_transf').prop('checked', false)
               }
                
               if(arr_permissoes['ccx_lancar_despesas'] == '1'){
                    $('#ccx_lancar_despesas').prop('checked', true)
               } else {
                    $('#ccx_lancar_despesas').prop('checked', false)
               }
               if(arr_permissoes['ccx_lcto_desp_outro_vendedor'] == '1'){
                    $('#ccx_lcto_desp_outro_vendedor').prop('checked', true)
               } else {
                    $('#ccx_lcto_desp_outro_vendedor').prop('checked', false)
               }
               
               
               
               
               
                $('#modal-permissoes').modal('show');
            },
        });


                        

       
       
   }); 
    
    
                   function btnguias(param){
                    if( param == '1'){
                       window.location.href = "<?php echo base_url('guias'); ?>";     
                    } else {
                    
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Sucesso!',
                            html: 'Usuário sem Permissão de Acesso!',
                        });    

                    }   
                    
                    
                }
                function btnfaturas(param){
                    if( param == '1'){
                       window.location.href = "<?php echo base_url('faturaclinicas'); ?>";     
                    } else {
                    
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Sucesso!',
                            html: 'Usuário sem Permissão de Acesso!',
                        });    

                    }   
                    
                    
                }
                function btnusuarios(param){
                    if( param == '1'){
                       window.location.href = "<?php echo base_url('usuarios'); ?>";     
                    } else {
                    
                        Swal.fire({
                            icon: 'error',
                            width: 300,
                            title: 'Sucesso!',
                            html: 'Usuário sem Permissão de Acesso!',
                        });    

                    }   
                    
                    
                }
 
    
});

