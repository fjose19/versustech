<div class="container" style="margin-top: -90px">
    
    <div style=" width: 100%; margin-top: 5%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')): ?>      

                <div class="row">
                    <div class="col-md-12">

                        <div class="alert alert-sucess alert-dismissible fade show" role="alert">
                            <strong><i class="far fa-smile-wink"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      


            <?php if ($message = $this->session->flashdata('error')): ?>      

                <div class="row" >
                    <div class="col-md-12">

                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      

            <p align="center" style="align-items: center !important; justify-content: center; align-content: center !important">
                       <strong style=" font-size: x-large">CONTROLE DE VENDAS</strong><br>
                       <strong>Pesquisar Orçamento</strong><br>
                       <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
            </p>

            
            <div class="form-group row ">
                    
                
                <div class="col-md-4 ml-3" id="dados_pesquisar">
                    <label><strong>Dados a Pesquisar:</strong></label>
                   <input type="text" class="form-control  form-control-user form-control-sm col-md-12" style="text-align: center; font-weight: bold; height: 28px" name="text_pesquisa" id="text-pesquisa"  autocomplete="off">
                </div>
                

                <div class="col-md-2">
                       <label><strong>Dt. Inicial:</strong></label>
                       <input type="date" class="form-control  form-control-user form-control-sm" style="text-align: center; font-weight: bold; height: 28px" name="dt_inicial" id="dt_inicial"  autocomplete="off">
                </div>
                <div class="col-md-2">
                       <label><strong>Dt. Final:</strong></label>
                       <input type="date" class="form-control  form-control-user form-control-sm" style="text-align: center; font-weight: bold; height: 28px" name="dt_final" id="dt_final"  autocomplete="off">
                </div>
                                                
                <div class="col-md-3 mt-4">
                       <button type="button" id="btn-pesq-orcamento" title='Pesquisar Orçamento do Período' class='btn btn-success btn-sm'><i class="fas fa-search"></i>&nbsp;Buscar Orçamentos do Período</button>
                </div>
                                                
            </div>
                
            
            <div id="dados_pesquisas" class="col-md-12">
                
                   <!-- Totais dos procedimentos -->
                <div class="table-responsive table-striped" style="border:2px solid #008080; height: 290px; overflow: auto">
                    <table width="100%" cellspacing="0" id="tabela_pedidos">
                        <thead style="background-color: #009999; color: #fffafa;">
                            <tr>
                               <th style="display: none">#</th>
                               <th style="display: none">#</th>
                               <th>Associado</th>
                               <th>Dt. Emissão</th>
                               <th>Total</th>
                               <th>Operação</th>
                               <th class='text-sm-right, text-center'>Ações</th>
                            </tr>
                        </thead>

                        <tbody id="dados-pedido">
                            
                            <?php foreach ($query as $row) : ?>
                            
                                 <tr>
                            
                                    <td style='width: 5px;display: none' class='controle' name='controle[]' value="<?php echo $row->controle; ?>" ><?php echo $row->controle; ?></td>
                                    <td style='width: 5px;display: none' class='associado_id' name='associado_id[]' value="<?php echo $row->associado_id ;?>" ><?php echo $row->associado_id ;?></td>
                                    <td style='width: 5px;display: none' class='orca_id' name='orca_id[]' value="<?php echo $row->orca_id ;?>" ><?php echo $row->orca_id ;?></td>
                                    <td style='width: 200px;' class='cliente_nome' name='cliente_nome[]' value="<?php echo $row->cliente_nome ;?>"><?php echo $row->cliente_nome ;?></td>
                                    <td style='width: 90px;' class='dt_emissao' name='dt_emissao[]' value="<?php echo $row->dt_emissao ;?>"><?php echo $row->dt_emissao ;?></td>
                                    <td style='width: 50px;text-align: right;' class='total_pagar mr-3' name='total_pagar[]' value="<?php echo $row->total_pagar ;?>"><?php echo $row->total_pagar ;?></td>
                                    <td style='width: 100px;' class='operacao_descr' name='operacao_descr[]' value="<?php echo $row->operacao_descr ;?>"><?php echo $row->operacao_descr ;?></td>
                                    <td style='width: 100px; text-align: center;'>
                                        <button title='Apagar Orçamento' class='btn-remover-pedido btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>
                                        <button title='Alterar Orçamento' class='btn-edit-pedido btn btn-sm btn-primary'><i class="far fa-edit"></i></button>
                                        <button title='Imprimir' class='btn-imprimir btn btn-sm btn-dark'><i class='fas fa-print'></i></button>
                                    </td>

                                     
                                 </tr>   
                            
                            <?php endforeach;?>
                            
                            
                            
                            
                            
                        </tbody>
                    </table>
                                                                        
                                                                        
                </div>
                
            </div>    
            
        </div>    
            
    </div>
        
    </div>    
    
    
     <!-- modal  Apagar Orçamento-->
     <div class="modal fade" style="background-color: darkgray" id="modal-apagar-pedido"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Apagando Orçamento</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                <input type="hidden" id="pedido_id_remove"/>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                    <button class="btn btn-danger btn-sm" type="button" id="yes-remove"data-dismiss="modal">Sim</button>
                </div>
            </div>
        </div>
     </div>
    


                                        
    
</div>        
