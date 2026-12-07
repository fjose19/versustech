

<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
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
            </div>    

            <div class="card-body">

                <!-- modal pesquisa cliente   -->
                <div class="modal fade" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" >
                        <div class="modal-content" >
                            <h6><strong style="color: #009999; text-align: center">Pesquisa Clientes</strong></h6><br>
                            
                            <?php foreach ($tab_cliente as $cliente) :?>
                            
                            <fieldset class="mt-2 border p-1" style="background-color: #dde2f1">

                                        <div style="text-align: center">

                                            <legend class="font-small"><i class="fas fa-layer-group"></i>&nbsp;<strong style="color: #13855c !important"> <?php echo $cliente->cliente_nome ?></strong></i></legend>
                                            
                                            <div style="text-align: left !important">
                                            
                                                <i class="fas fa-layer-group"></i>&nbsp;<strong class="font-small"> CPF/CNPJ : &nbsp; <?php echo $cliente->cliente_cpf_cnpj ?></strong></i>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <i class="fas fa-layer-group"></i>&nbsp;<strong class=""> RG/IE : &nbsp; <?php echo $cliente->cliente_rg_ie ?></strong></i></br>    
                                                
                                                <i class="fas fa-layer-group"></i>&nbsp;<strong class="font-small"> UF............. : &nbsp; <?php echo $cliente->cliente_uf ?></strong></i><br>
                                                <i class="fas fa-layer-group"></i>&nbsp;<strong class=""> Cidade..... : &nbsp; <?php echo $cliente->cliente_xmunicipio ?></strong></i></br>    
                                                <i class="fas fa-layer-group"></i>&nbsp;<strong class=""> Fone .........: &nbsp; <?php echo $cliente->cliente_fone ?></strong></i></br>    
                                                
                                                
                                            </div>
                                            
                                            
                                            
                                            <a title="Alterar Registro" href="<?php echo base_url('clientes/edit/' . $cliente->controle); ?>" class="btn btn-sm btn-primary"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Editar</a>&nbsp;
                                            <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $cliente->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar</a>


                                        </div>

                                
                                
                                        <!-- modal  Apagar cliente-->
                                        <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $cliente->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Apagando Registro</h5>
                                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Não</button>
                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('clientes/del/' . $cliente->controle); ?>">Sim</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </fieldset>

                            <?php endforeach; ;?>
                            
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
         </div>

    </div>     

