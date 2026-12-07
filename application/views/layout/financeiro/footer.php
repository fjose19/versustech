</div>
</div>
</div>

        <?php if(!$this->router->fetch_class()=='login') :?>

                <table class="tab_rodape"> 
                    <tr>
                        <td>MENU INICIAL DO SISTEMA </td>
                    </tr>    
                         </table>

        <?php endif; ?>



       
            
        </div>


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

        
        <!-- Bootstrap core JavaScript-->
        
        <!-- Bootstrap core JavaScript-->
        <script src="<?php echo base_url('public/vendor/jquery/jquery.min.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/js/util.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
        
        <script src="<?php echo base_url('public/vendor/mask/app.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/mask/jquery.mask.min.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>

        <!-- Core plugin JavaScript-->
        <script src="<?php echo base_url('public/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>

        <!-- Custom scripts for all pages-->
        
        <?php if(isset($scripts)): ?>
            <?php foreach ($scripts as $script) :?>
                  <script src="<?php echo base_url('public/'.$script); ?> "></script>
            <?php endforeach;?>
        <?php endif;?>
  
    </body>
</html>
