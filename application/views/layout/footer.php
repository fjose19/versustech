
<!--
        <div id="tab_rodape">
            Corporate 2024 by VersusTech Sistems Technology (94) 98407-3503
            &nbsp;&nbsp; <input type="text" id="screen" name="screen" style="border:none; background-color:transparent; color: #fff; font-size:14px; font-weight:bold" />
        </div>

-->  
        <script 
           src="https://code.jquery.com/jquery-3.7.1.min.js" 
           integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
           crossorigin="anonymous">
        </script>
        
    
        <!-- Bootstrap core JavaScript-->
        <script 
           src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
           integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
           crossorigin="anonymous">
        </script>

         <!-- DataTable -->
        <script src="https://cdn.datatables.net/v/dt/dt-2.0.5/datatables.min.js"></script>

        <script src="<?php echo base_url('public/vendor/js/util.js'); ?>"></script>

        <!-- Custom scripts for all pages-->
        <script src="<?php echo base_url('public/js/sb-admin-2.min.js'); ?> "></script>
  
        <script src="<?php echo base_url('public/js/login.js'); ?>"></script>
      
        <?php if(isset($scripts)): ?>
            <?php foreach ($scripts as $script) :?>
                  <script src="<?php echo base_url('public/'.$script); ?> "></script>
            <?php endforeach;?>
        <?php endif;?>
  
    </body>
</html>