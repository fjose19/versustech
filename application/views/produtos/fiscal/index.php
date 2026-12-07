<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">


            <!-- DataTales Example -->
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">DADOS FISCAIS DO PRODUTO/SERVIÇO</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos/detalhes/?produto=' . $produto->prod_id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
            </div>


            <form id="frmEnviaProdutosFiscais" method="Post" action="<?php echo base_url('/ProdutosFiscais/add')?>">

            <div class="form-group row mt-2">

                


                <input type="hidden" id="prod_id" name="prod_id" value="<?php echo $produto->prod_id; ?>" />
                <input type="hidden" id="controle" name="controle" value="<?php echo $produto->controle; ?>" />


                <div class="col-md-2">
                    <label><strong>Cód. de Barras</strong></label>
                    <input 
                        type="text" 
                        class="form-control form-control-sm" 
                        name="prod_cod_barra" 
                        id="prod_cod_barra" 
                        style="font-weight: bold; background-color:#C0C0C0" 
                        value="<?php echo $produto->prod_cod_barra; ?>"
                        enabled="false"
                        
                    >
                </div>
                <div class="col-md-5">
                    <label><strong>Nome do Produto</strong></label>
                    <input 
                        type="text" 
                        class="form-control form-control-user form-control-sm" 
                        name="prod_descr" 
                        id="prod_descr" 
                        style="font-weight: bold; background-color:#C0C0C0" 
                        value="<?php echo $produto->prod_descr; ?>"
                    >
                </div>
                <div class="col-md-1">
                    <label><strong>Unidade</strong></label>
                    <input 
                        type="text" 
                        class="form-control form-control-user form-control-sm mt-0" 
                        name="prod_und_varejo" 
                        id="prod_und_varejo" 
                        style="font-weight: bold; background-color:#C0C0C0" 
                        value="<?php echo $produto->prod_und_varejo; ?>"
                    >
                </div>
                
                
                <div class="col-md-2">
                    <label><strong>NCM</strong></label>
                    <input 
                        type="text" 
                        class="form-control form-control-user form-control-sm mt-0" 
                        name="prod_ncm" 
                        id="prod_ncm" 
                        style="font-weight: bold;" 
                        value="<?php echo $produto->prod_ncm; ?>"
                    >
                </div>
                <div class="col-md-1">
                    <label><strong>CFOP</strong></label>
                    <input 
                        type="text" 
                        class="form-control form-control-user form-control-sm mt-0" 
                        name="prod_cfop" 
                        id="prod_cfop" 
                        style="font-weight: bold;" 
                        value="<?php echo $produto->prod_cfop; ?>"
                    >
                </div>

        
            </div>
            <div class="row mt-2 mb-2 p-3 shadow" style="background-color:#D3D3D3">
             
                           
                <div class="col-md-2">
                                        <label><strong>NCM</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0" 
                                            id="r-ncm" 
                                            style="font-weight: bold; text-align:center; background-color:#808080; color:#fff" 
                                            
                                        >
                </div>
                <div class="col-md-2">
                                        <label><strong>Dt Inicio</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0 money2" 
                                            id="r-dtInicio" 
                                            style="font-weight: bold; text-align:center; background-color:#808080; color:#fff" 
                                            
                                        >
                </div>
                <div class="col-md-2">
                                        <label><strong>Dt Fim</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0 money2" 
                                            id="r-dtFim" 
                                            style="font-weight: bold; text-align:center; background-color:#808080; color:#fff" 
                                            
                                        >
                </div>
                
                <div class="col-md-6">
                                        <label><strong>Descricao</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0 money2" 
                                            id="r-descricao" 
                                            style="font-weight: bold; background-color:#808080; color:#fff" 
                                           
                                        >
                </div>
                          
                     
                   
               
                
            </div>

            
            <div class="row">
                <div class="col-lg-3">
                    
                      <fieldset class="mt-2  col-md-12 p-3 shadow">
                          <p align="center">
                               <strong style="color:blue">ICMS</strong>
                          </p>
                     
                      
                         <div class="row">
                             
                           
                                  <div class="col-md-6">
                                        <label><strong>CST</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0" 
                                            name="prod_cst_icms" 
                                            id="prod_cst_icms" 
                                            style="font-weight: bold; text-align:center" 
                                            value="<?php echo $produto->prod_cst_icms; ?>"
                                        >
                                   </div>
                                  <div class="col-md-6">
                                        <label><strong>Aliquota</strong></label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-user form-control-sm mt-0 money2" 
                                            name="prod_aliq_icms" 
                                            id="prod_aliq_icms" 
                                            style="font-weight: bold; text-align:center" 
                                            value="<?php echo $produto->prod_aliq_icms; ?>"
                                        >
                                   </div>
                          
                             
                         </div>
                      
                      
                      
                      
                      </fieldset>
                                           
                    
                    
                </div>
                <div class="col-lg-3">
                    
                      <fieldset class="mt-2  col-md-12 p-3 shadow">
                          <p align="center">
                               <strong style="color:blue">IPI</strong>
                          </p>
                     
                      
                         <div class="row">
                             
                           
                                  <div class="col-md-6">
                                        <label><strong>CST</strong></label>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0" 
                                           name="prod_cst_ipi" 
                                           id="prod_cst_ipi" 
                                           style="font-weight: bold; text-align:center" 
                                           value="<?php echo $produto->prod_cst_ipi; ?>"
                                        >
                                   </div>
                                  <div class="col-md-6">
                                        <label><strong>Aliquota</strong></label>
                                        <input
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0 money2" 
                                           name="prod_aliq_ipi" 
                                           id="prod_aliq_ipi" 
                                           style="font-weight: bold; text-align:center" 
                                           value="<?php echo $produto->prod_aliq_ipi; ?>"
                                        >
                                   </div>
                          
                             
                         </div>
                      
                      
                      
                      
                      </fieldset>
                                           
                    
                    
                </div>
                <div class="col-lg-3">
                    
                      <fieldset class="mt-2  col-md-12 p-3 shadow">
                          <p align="center">
                               <strong style="color:blue">PIS</strong>
                          </p>
                     
                      
                         <div class="row">
                             
                           
                                  <div class="col-md-6">
                                        <label><strong>CST</strong></label>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0" 
                                           name="prod_cst_pis" 
                                           id="prod_cst_pis" 
                                           style="font-weight: bold; text-align:center" 
                                           value="<?php echo $produto->prod_cst_pis; ?>"
                                        >
                                   </div>
                                  <div class="col-md-6">
                                        <label><strong>Aliquota</strong></label>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0 money2" 
                                           name="prod_aliq_pis" 
                                           id="prod_aliq_pis" 
                                           style="font-weight: bold; text-align:center" 
                                           value="<?php echo $produto->prod_aliq_pis; ?>"
                                        >
                                   </div>
                          
                             
                         </div>
                      
                      
                      
                      
                      </fieldset>
                                           
                    
                    
                </div>
                <div class="col-lg-3">
                    
                      <fieldset class="mt-2  col-md-12 p-3 shadow">
                          <p align="center">
                               <strong style="color:blue">COFINS</strong>
                          </p>
                     
                      
                         <div class="row">
                             
                           
                                  <div class="col-md-6">
                                        <label><strong>CST</strong></label>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0" 
                                           name="prod_cst_cofins" 
                                           id="prod_cst_cofins" 
                                           style="font-weight: bold; text-align:center" 
                                           value="<?php echo $produto->prod_cst_cofins; ?>"
                                        >
                                   </div>
                                  <div class="col-md-6">
                                        <label><strong>Aliquota</strong></label>
                                        <input 
                                           type="text" 
                                           class="form-control form-control-user form-control-sm mt-0" 
                                           name="prod_aliq_cofins" 
                                           id="prod_aliq_cofins" 
                                           style="font-weight: bold;" 
                                           value="<?php echo $produto->prod_aliq_cofins; ?>"
                                        >
                                   </div>
                          
                             
                         </div>
                      
                      
                      
                      
                      </fieldset>
                                           
                    
                    
                </div>
            </div>
            <br>
            <p align="center">
                
                <button type="button" id="btn-enviar" class="btn btn-form-control btn-success">Gravar Dados</button>
            </p>
            
            </form>


        </div>
    </div>

    


</div>