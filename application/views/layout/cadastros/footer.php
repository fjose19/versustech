
        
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
        <script src="<?php echo base_url('public/vendor/jquery/jquery.min.js'); ?>"></script>
        <script src="<?php echo base_url('public/vendor/js/util.js'); ?>"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="<?php echo base_url('public/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
        
    
             

        <!-- Core plugin JavaScript-->
        <script src="<?php echo base_url('public/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>

         <!-- Exportar dados para Excel-->
         <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="<?php echo base_url('public/js/sb-admin-2.min.js'); ?> "></script>
        
        
    
        
        <?php if(isset($scripts)): ?>
            <?php foreach ($scripts as $script) :?>
                  <script src="<?php echo base_url('public/'.$script); ?> "></script>
            <?php endforeach;?>
        <?php endif;?>
        
        <!-- plugin DataTable -->
        <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.13.2/b-2.3.4/r-2.4.0/datatables.min.js"></script>
  
        <!-- Zoom na imagem -->
        <script src="https://unpkg.com/js-image-zoom@0.7.0/js-image-zoom.js" type="application/javascript"></script>
 
  
    </body>
</html>
