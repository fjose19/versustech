        <div class="container">
            
            
            
                <div style="float: left; width: 100%; margin-top: 6%; ">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                  <li class="breadcrumb-item"><a href="<?php base_url('Home/index')?>">Menu Inicial</a></li>
                                  <li class="breadcrumb-item active" aria-current="page"><?php echo $titulo ?></li>
                              </ol>
                            </nav>
                    
                    <!-- DataTales Example -->
                          <div class="card shadow mb-4">
                            <div class="card-header py-3">
                              
                              <a title='Cadastrar Novo Usuário' href='' class="btn btn-success btn-sm float-right"><i class="fas fa-user-plus"></i>&nbsp;Adicionar</a>
                            </div>
                            <div class="card-body">
                              <div class="table-responsive">
                                <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                                    <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>Usuário</th>
                                        <th>Login</th>
                                        <th>Ativo</th>
                                        <th>Ações</th>
                                      </tr>
                                    </thead>
                                  <tbody>
                                    <?php foreach ($usuarios as $user): ?>
                                        <tr>
                                          <td><?php echo $user->id ?></td>
                                          <td><?php echo $user->username ?></td>
                                          <td><?php echo $user->email ?></td>
                                          <td><?php echo $user->active ?></td>
                                          <td class='text-sm-right'>
                                               <a title="Alterar Registro" href="<?php echo base_url('usuarios/edit/'.$user->id); ?>" class="btn btn-sm btn-primary"><i class="fas fa-user-edit"></i>&nbsp;Alterar</a>&nbsp;
                                               <a title="Apagar Registro" href="" class="btn btn-sm btn-danger"><i class="fas fa-user-minus"></i>&nbsp;Apagar</a>
                         
                                          </td>
                                        </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                
            </div>
            
        </div>   

<div class="modal" tabindex="-1" id="Edita">   
  <div class="modal-dialog modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editando Cadastro de Usuário</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">


                <form>
                    <div class="form-group row">
                        <div class="col-sm-4">
                            
                            <label>Nome</label>
                            <input type="text" class="form-control" name="first_name" placeholder="digite seu nome" value="<?php echo $usuario->first_name ?>">
                            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                            
                        </div>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword1">Password</label>
                      <input type="password" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="form-group form-check">
                      <input type="checkbox" class="form-check-input" id="exampleCheck1">
                      <label class="form-check-label" for="exampleCheck1">Check me out</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
                


          
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
        <button type="button" class="btn btn-primary">Salvar</button>
      </div>
    </div>
  </div>
</div>