  <div class="container-lg">

    <!-- Outer Row -->
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-6 col-md-12">
                <div class="card o-hidden border-0  my-2" id="blocofrm">
                   <div class="card-body">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
              
                            <div class="col-lg-12">
                                      
                                <div class="p-2">
                                    <div class="text-center">
                                        <span id="bemvindo"> Bem vindo ao Sistema</span><br>
                              
                                    </div>

                                    <div class="row justify-content-center">
                        
                                        <div class="col-lg-6">

                                            <img 
                                                id="logoApp"
                                                src="<?php echo base_url('public/img/index/versus_200x100.fw.png')?>" 
                                                style="width: 100%; height:100%"
                                            >
                                        </div>
                                        <div class="col-lg-6  align-items-end">
                                            <div class="text-center mt-2 mb-4">
                                                <label id="lbl-title" style="color: #000">Entre com seu Login e Senha!</label>
                                            </div>
                                            <form class="user" name="form_auth" method="POST" action="<?php echo base_url('login/auth') ;?>">
                                                <div class="form-group mb-2">
                                                    <input type="email" name="email" class="input-login form-control col-lg-12 text-lg-left form-control-lg text-lg"  placeholder="Digite seu email" required>
                                                </div>
                                                <div class="form-group mb-2">
                                                   <input type="password" inputmode="numeric" name="password" class="input-login form-control form-control-lg text-lg" placeholder="Digite sua senha" required>
                                                </div>
                                                <div class="text-center">
                                                   <button id="btn-login" type="submit" class="btn btn-primary btn-user btn-block col-lg-12 col-md-12">Entrar</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                   </div>
                </div>
        </div>    

    </div>


  </div>
