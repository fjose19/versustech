
        
  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Deseja realmente sair do sistema?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Clique no botão "Sair" para encerrar a sessão ou Cancelar para continuar</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
          <a class="btn btn-primary" href="<?php echo base_url('login/logout')?>">Sair</a>
        </div>
      </div>
    </div>
  </div>
        
  <!-- Modal dados da filial-->
  <div class="modal fade" id="m-filial" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Perfil da Empresa Selecionada</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
          <div class="modal-body">
              
                    <?php if ($this->ion_auth->logged_in()): ?>
                                 <span ><font style="color: #136497; font-weight: bold" > Franquia:</font>&nbsp;&nbsp;<font style="color: #E13300; font-weight: bold" ><?php echo $usuario_logado->franquia ?></font></span><br>                         
                          <?php  if(isset($_SESSION['idFilial'])) : ;?>
                                <span ><font style="color: #136497; font-weight: bold" > Filial.......:</font>&nbsp;&nbsp;<font style="color: #E13300; font-weight: bold" ><?php echo $_SESSION['idFilial'] . ' - '. $_SESSION['nomeFilial'] ;?></font></span><br>
                          <?php  endif ;?>
                        
                          
                          
                    <?php endif; ?>

              
              
          </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>
        
  
  <!-- Modal dados da usuario-->
  <div class="modal fade" id="m-usuario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Dados do Usuário Logado</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
          <div class="modal-body">
              
               <?php if ($this->ion_auth->logged_in()): ?>
                            <span ><font style="color: #136497; font-weight: bold" > Usuário Logado:</font>&nbsp;&nbsp;<font style="color: #E13300; font-weight: bold" > <?php echo $usuario_logado->first_name ?></font></span>
               <?php endif; ?>

              
              
          </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>


        
        <!-- Bootstrap core JavaScript-->
        <script src="<?php echo base_url('public/vendor/jquery/jquery.min.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/js/util.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
        
         <!-- Assinar XML com Web-Pki-->
        <script type="text/javascript" src="https://cdn.lacunasoftware.com/libs/web-pki/lacuna-web-pki-2.16.1.min.js"
          integrity="sha256-m+PP8JYWZLctZIxqeHm1tld6dzCLfCx8Onjp7OjmZlQ="
          crossorigin="anonymous">
        </script>
        
        
        <!-- Core plugin JavaScript-->
        <script src="<?php echo base_url('public/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>

        <!-- Custom scripts for all pages-->
        <script src="<?php echo base_url('public/js/sb-admin-2.min.js'); ?> "></script>
                
        <!-- QUAGGA PRIMEIRO -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

        <!-- Ler QrCode -->
        <script src="https://unpkg.com/html5-qrcode"></script>

        <?php if(isset($scripts)): ?>
            <?php foreach ($scripts as $script) :?>
                  <script src="<?php echo base_url('public/'.$script); ?> "></script>
            <?php endforeach;?>
        <?php endif;?>
        
        <script src="https://printjs-4de6.kxcdn.com/print.min.js"></script>
  
    </body>
</html>
