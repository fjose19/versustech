
    <div class="container">
     
      <div style="float: left; width: 100%; margin-top: 15%; margin-left: 0% ">
    

<!-- DataTales Example -->
          <div class="card shadow mt-5">
            <div class="card-header py-3">
                <a title='Voltar' href='<?php echo base_url('usuarios')?>' class="btn btn-success btn-sm float-right"><i class="fas fa-arrow-left"></i></i>&nbsp;Voltar</a>
            </div>
            <div class="card-body">
             
                
                <form method="POST" name="form_add" action="<?php echo base_url('usuarios/gravarUser')?>">
                    <div class="form-group row">
                        <div class="col-md-4">
                            <label>Nome</label>
                            <input type="text" class="form-control" name="first_name" placeholder="digite seu nome" value="<?php echo set_value('first_name')?>">
                            <?php echo form_error('first_name','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>
                        <div class="col-md-4">
                            <label>Sobrenome</label>
                            <input type="text" class="form-control" name="last_name" placeholder="digite seu nome" value="<?php echo set_value('last_name') ?>">
                             <?php echo form_error('last_name','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                            
                        </div>
                        <div class="col-md-4">
                            <label>E-mail&nbsp;(Login)</label>
                            <input type="email" class="form-control" name="email" placeholder="digite seu email (Login)" value="<?php echo set_value('email') ?>">
                            <?php echo form_error('email','<small class="form-text text-danger">','</small>')?>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                     
                        <div class="col-md-4">
                            <label>Usuário</label>
                            <input type="text" class="form-control" name="username" placeholder="digite seu usuario" value="<?php echo set_value('username')?>">
                             <?php echo form_error('username','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>
                        
                        <div class="col-md-2">
                            <label>Ativo</label>
                            <select class="form-control" name="active">
                                
                                <option value="0"> Não </option>
                                <option value="1"> Sim </option>
                                
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label>Franquia</label>
                            <input type="text" class="form-control" name="franquia" placeholder="digite sua franquia" value="<?php echo set_value('franquia')?>">
                             <?php echo form_error('franquia','<small id="emailHelp" class="form-text text-danger">','</small>')?>
                        </div>

                        
                        <div class="col-md-4">
                            <label>Perfil Usuário</label>
                            <select class="form-control" name="perfil_usuario">
                                
                                <option value="2"> Operador </option>
                                <option value="1"> Administrator </option>
                                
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
                        

                    </div>
                
                    
                    <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                </form>
                
                
            </div>
          </div>
      </div>
    </div>