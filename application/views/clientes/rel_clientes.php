

<div class="container">


    <div style=" width: 100%; margin-top: 10%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')): ?>      

                <div class="row">
                    <div class="col-md-12">

                        <div class="alert alert-sucess alert-dismissible fade show" role="alert">
                            <strong><i class="far fa-smile-wink"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      


            <?php if ($message = $this->session->flashdata('error')): ?>      

                <div class="row" >
                    <div class="col-md-12">

                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;<?php echo $message ?></strong> 
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                    </div>

                </div>

            <?php endif; ?>      

            <!-- DataTales Example -->
            <div class="card shadow mb-4" style="align-items: center; justify-content: center; align-content: center; margin-top: 2%" >
                <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE CLIENTES</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Clientes' href="<?php echo base_url('clientes/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-user-plus"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Clientes' href="<?php echo base_url('clientes/pesq'); ?>" class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Clientes' href="<?php echo base_url('clientes/rel'); ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>                
                </div>

            </div

            <div class="card-body">
                
                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Relatório de Clientes Cadastrados</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left; overflow: hidden; ">

                                    <form class="user" method="POST" action="<?php echo base_url('clientes/pdf_rel_clientes'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-3">
                                                <label><strong>Filtro</strong></label>
                                                <select class="custom-select" name="tipo_rel" style="font-weight: bold">
                                                    <option value="uf"><strong>UF</strong></option>
                                                <option value="municipio"><strong>Cidade</strong></option>
                                                    <option value="nascimento"><strong>Aniversário</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label><strong>UF</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="uf" id="uf">
                                            </div>
                                            <div class="col-md-0">
                                                
                                                <br>
                                                <button type="button" class="btn btn-sm btn-primary mt-2" name="btn-buscar" id="btn-buscar">...</button>
                                            </div>

                                            
                                            <div class="col-md-6">
                                                <label ><strong>Cidade</strong></label>
                                                <select class="custom-select" id="municipio" name="municipio" style="font-weight: bold">
                                                    
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            <div class="col-md-5">
                                                <label><strong>Ordenar</strong></label>
                                                <select class="custom-select" name="ordenar" style="font-weight: bold">
                                                    <option value="1"><strong>Código</strong></option>
                                                    <option value="2"><strong>Alfabetico</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-7">
                                                <p align="center"> 
                                                    <button type="submit" class="btn btn-success btn-lg">&nbsp;&nbsp;Buscar Dados&nbsp;&nbsp;</button>
                                                </p>
        
                                            </div>    
                                        </div>
                                        
                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                </div>
                        </div>
                    </div>
                </div>


            </div>
        </div

    </div>     

