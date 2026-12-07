

  

      <!-- Main Content -->
      <div id="content">

    

            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?php echo base_url('usuarios')?>">Usuários</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $titulo?></li>
              </ol>
            </nav>
          


<!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
                <a title='Voltar' href='<?php echo base_url('usuarios')?>' class="btn btn-success btn-sm float-right"><i class="fas fa-arrow-left"></i></i>&nbsp;Voltar</a>
            </div>
            <div class="card-body">
             
                
                <form method="POST" name="form_edit">
                    <div class="form-group row">
                        <div class="col-md-4">
                            <label>Nome</label>
                            <input type="text" class="form-control" name="first_name" placeholder="digite seu nome" value="<?php echo $usuario->first_name ?>">
                            <?php echo form_error('first_name','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>
                        <div class="col-md-4">
                            <label>Sobrenome</label>
                            <input type="text" class="form-control" name="last_name" placeholder="digite seu nome" value="<?php echo $usuario->last_name ?>">
                             <?php echo form_error('last_name','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                            
                        </div>
                        <div class="col-md-4">
                            <label>E-mail&nbsp;(Login)</label>
                            <input type="email" class="form-control" name="email" placeholder="digite seu email (Login)" value="<?php echo $usuario->email ?>">
                            <?php echo form_error('email','<small class="form-text text-danger">','</small>')?>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                     
                        <div class="col-md-4">
                            <label>Usuário</label>
                            <input type="text" class="form-control" name="username" placeholder="digite seu usuario" value="<?php echo $usuario->username ?>">
                             <?php echo form_error('username','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>
                        
                        <div class="col-md-2">
                            <label>Ativo</label>
                            <select class="form-control" name="active">
                                
                                <option value="0" <?php echo ($usuario->active == 0) ? 'selected' : '';?>> Não </option>
                                <option value="1" <?php echo ($usuario->active == 1) ? 'selected' : '';?>> Sim </option>
                                
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label>Franquia</label>
                            <input type="text" class="form-control" name="franquia" placeholder="digite sua franquia" value="<?php echo $usuario->franquia ;?>">
                             <?php echo form_error('franquia','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>

                        
                        <div class="col-md-4">
                            <label>Perfil Usuário</label>
                            <select class="form-control" name="perfil_usuario">
                                
                                <option value="2" <?php echo ($perfil_usuario->id == 2) ? 'selected' : '';?>> Operador </option>
                                <option value="1" <?php echo ($perfil_usuario->id == 1) ? 'selected' : '';?>> Administrator </option>
                                
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        
                         <div class="col-md-6">
                            <label>Senha</label>
                            <input type="password" class="form-control" name="password" placeholder="digite sua senha">
                            <?php echo form_error('password','<small class="form-text text-danger">','</small>')?>
                        </div>
                        <div class="col-md-6">
                            <label>Confirme sua senha</label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="confirme sua senha">
                            <?php echo form_error('confirm_password','<small class="form-text text-danger">','</small>')?>
                        </div>  
                        
                        <input type="hidden" name="usuario_id" value="<?php echo $usuario->id?>">
                    </div>
                
                    
                    <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                </form>
                
                
            </div>
          </div>