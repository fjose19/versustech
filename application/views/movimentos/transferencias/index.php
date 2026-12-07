

<div class="container" style="margin-top:13%">


            <!-- DataTales Example -->
            <div class="card shadow mb-4 p-2" >


                  
                    <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                        <strong style="text-align: center; font-size: x-large">ROMANEIO DE CARGAS</strong><br>
                        <strong style="text-align: center; font-size: 15px">Gerenciamento de Transferência entre Filiais</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <a title="Gerar Transferência" href="<?php echo base_url('transferencias/indexTransferencia'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Gerar Transferência</a>&nbsp;
                    </div>

                    <div class="row mt-2 p-3 justify-content-center">

                        
                        <div class="col">
                            <span>Dt. Inicial</span>
                            <input type="date" class="form-control form-control-sm mt-1" style="color: #000; text-align: center; font-weight: bold;" name="dt_inicial" id="dt_inicial">
                        </div>
                        <div class="col">
                            <span>Dt. Final</span>1
                            <input type="date" class="form-control form-control-sm mt-1 form-check-inline" style="color: #000; text-align: center; font-weight: bold;" name="dt_final" id="dt_final">
                        </div> 
                        <div class="col">
                            <span>Tipo</span>
                            <select class="custom-select mt-1" name="tipo" id="tipo" style="font-weight: bold">
                                <option style="font-weight: bold" value="1">Enviadas</option>
                                <option style="font-weight: bold" value="2">Recebidas</option>
                            </select> 
                        </div>
                        <div class="col-4" id="boxDestino">
                            <span>Destino</span>
                            <select class="custom-select mt-1" name="destino_id" id="destino_id" style="font-weight: bold">
                                <option style="font-weight: bold" value="0"></option>
                                <?php foreach ($destinos as $destino): ?>
                                    <option style="font-weight: bold" value="<?php echo $destino->filial_id ;?>"><?php echo $destino->filial_nome_fantasia ;?> </option>
                                <?php endforeach; ;?>
                            </select> 
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-success centered mt-2" value="<?= $_SESSION['filial_id'];?>" id="btn-buscar-transferencia"><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar</button>
                        </div>
                            
                    </div>

                        <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ">
                            <table width="100%" cellspacing="0" id="tblTransferencia" class="dataTable">
                                <thead style="background-color: #009999; color: #fffafa">
                                    <tr>
                                        <th>#</th>
                                        <th>Tipo</th>
                                        <th>Emissão</th>
                                        <th>Emitente</th>
                                        <th>Destinatário</th>
                                        <th>Valor</th>
                                        <th class='text-sm-right, text-center'>Ações</th>
                                    </tr>
                                </thead>

                                <tbody id="d-tblTransferencia">
                                </tbody>
                                        
                            </table>
                        </div> 
                        
                        
       



</div>    



    <!-- modal  Apagar entrada-->
    <div class="modal fade" style="background-color: darkgray" id="modalApagarTransferencia" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Apagando Registro de Transferencia</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                    <button type="button" class="btn btn-danger btn-sm" id="btn-remover-transferencia" value="">Sim</a>
                </div>
            </div>
        </div>
    </div>


       <!-- Fim Modal Buscar produtos por descricao -->
    <div class="modal fade" id="modalPrintTansferencia" style="background-color:#D3D3D3" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" >
            <div class="modal-content" >
               
                <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                    <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                        <strong style=" font-size: x-large">Imprimir Transferência!</strong><br>
                        <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                    </div>

                    <div class="card-header centered py-3" style="text-align:center">

                        <div class="form-group row">

                    
                                        
                            <div class="col-md-6">
                                <button type="button" class="btn btn-primary btn-icon-split btn-lg col-md-12">
                                    <span class="icon text-white-50"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="text">Imprimir <br> A4</span>
                                </button>
                            </div>


                            <div class="col-md-6">
                            
                                    <button 
                                    type="button" 
                                    class="btn btn-dark btn-icon-split btn-lg col-md-12 btn-imprimir-cupom" 
                                    id="btn-imprimir-termica" 
                                    style="width: 100%;"
                                    value=""
                                    >
                                        <span class="icon text-white-50"><i class="fas fa-print"></i></span>
                                        <span class="text">Imprimir Termica</span>
                                    </button>


                            </div>
                        

                        </div>
                        
                    </div>
                        
                
                        
                </div>
               
                <div class="modal-footer">
                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Receber Transferencia -->
    <div class="modal fade" id="modalRecebeTansferencia" style="background-color:#D3D3D3" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" >
            <div class="modal-content" >
               
                <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                    <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                        <strong style=" font-size: x-large">Receber Transferência!</strong><br>
                        <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                    </div>

                    <div class="card-header centered py-3" style="text-align:center">

                        <div class="form-group row">
                              
                              <span>
                              Recebido em:   
                              <input 
                                type="date"
                                name="recebido_em"
                                id="recebido_em"
                                class="from-control"
                              />
                              </span>

                              &nbsp;

                              <span>
                              Horario
                              <input 
                                type="time"
                                name="recebido_hora"
                                id="recebido_hora"
                                class="from-control"
                              />
                              </span>
                              
                        </div>
                        
                    </div>
                </div>
               
                <div class="modal-footer">
                   <button type="button" id="gravarRecebimento" class="btn btn-success" value=""><i class="fas fa-save"></i>&nbsp;Gravar Recebimento</button>
                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal view Recebedor -->
    <div class="modal fade" id="modalViewRecebido" style="background-color:#D3D3D3" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" >
            <div class="modal-content" >
               
                <div class="card shadow mb-4 col-12" style="align-items: center !important; justify-content: center; align-content: center; margin-top: 2% !important" >
                    <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                        <strong style=" font-size: x-large">Transferência recebida por!</strong><br>
                        <a title="Voltar Opções de Vendas" href="<?php echo base_url('Movimentos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar ao Menu de Vendas</a>&nbsp;<br>
                    </div>

                    <div class="card-header centered py-3" style="text-align:center">

                        <div class="form-group row">
                              
                              <span>
                              Recebido em:   
                              <input 
                                type="date"
                                name="recebido_em"
                                id="viewRecebido_em"
                                class="from-control"
                                readonly="true"
                              />
                              </span>

                              &nbsp;

                              <span>
                              Horario
                              <input 
                                type="time"
                                name="recebido_hora"
                                id="viewRecebido_hora"
                                class="from-control"
                                readonly="true"
                              />
                              </span>

                              &nbsp;
                              
                              <span>
                              Recebido por:   
                              <input 
                                type="text"
                                name="recebido_por"
                                id="viewRecebido_por"
                                class="from-control"
                                readonly="true"
                              />
                              </span>
                        </div>
                        <div class="form-group row">
                              
                           <div class="col-lg-12">

                             <span>
                              Motorista:   
                              <input 
                                type="text"
                                name="motorista"
                                id="viewMotorista"
                                class="from-control"
                                readonly="true"
                              />
                              </span>


                           </div>
                            
                        </div>
                        
                    </div>
                </div>
               
                <div class="modal-footer">
                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

  
      
  