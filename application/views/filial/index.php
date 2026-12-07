<div class="row justify-content-center"> 
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 
                        <!-- DataTales Example -->

            <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                                <strong style=" font-size: x-large">CADASTRO DE FILIAIS</strong><br>
                                <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                    </div>
                </div>   
            </div>

            <!-- DataTales Example -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                            <a title='Cadastrar Nova Filial' href="<?php echo base_url('filial/add'); ?>" class="btn btn-success btn-sm float-right"><i class="fas fa-user-plus"></i>&nbsp;Adicionar</a>
                </div>
                
                <div class="card-body">
                        
                             <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                          <tr>
                                            <th>CNPJ</th>
                                            <th>Nome Razao</th>
                                            <th>Cidade</th>
                                            <th>Bairro</th>
                                            <th class="text-center">Estado</th>
                                            <th class='text-sm-right, text-center'>Ações</th>
                                          </tr>
                                        </thead>
                                        
                                        <tbody>
                                                
                                            <?php foreach ($filial as $emp): ?>
                                                <tr>
                                                  <td><?php echo $emp->filial_cnpj ?></td>
                                                  <td><?php echo $emp->filial_razao_social ?></td>
                                                  <td><?php echo $emp->filial_cidade ?></td>
                                                  <td><?php echo $emp->filial_bairro ?></td>
                                                  <td class="text-center"><?php echo $emp->filial_estado ?></td>
                                                  <td class='text-sm-right'>
                                                      <a title="Alterar Registro" href="<?php echo base_url('filial/edit/'.$emp->filial_id); ?>" class="btn btn-sm btn-primary"><i class="fas fa-user-edit"></i>&nbsp;Editar</a>&nbsp;
                                                      <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $emp->filial_id ?>" class="btn btn-sm btn-danger"><i class="fas fa-user-minus"></i>&nbsp;Apagar</a>
                                                  </td>
                                                </tr>


                                                <!-- modal -->
                                                 <div class="modal fade" id="emp-<?php echo $emp->filial_id?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                        <div class="modal-header">
                                                          <h5 class="modal-title" id="exampleModalLabel">Apagando Registro usuario</h5>
                                                          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                          </button>
                                                        </div>
                                                          <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                                        <div class="modal-footer">
                                                          <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                                          <a class="btn btn-danger btn-sm" href="<?php echo base_url('filial/del/'.$emp->filial_id)?>">Sim</a>
                                                        </div>
                                                      </div>
                                                    </div>
                                                  </div>



                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                             </div>
                            
                </div>
            </div>

        </div>    
    </div>
</div>

            
