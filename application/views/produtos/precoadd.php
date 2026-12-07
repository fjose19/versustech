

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
                    <strong style=" font-size: x-large">CONTROLE DE PRODUTOS e ESTOQUE</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('home/index_cadastros'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
                </div>

                <div class="card-header centered py-3" style="text-align:center">
                    <a title='Cadastro de Grupos' href="<?php echo base_url('grupoProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Grupos</strong></a>
                    <a title='Cadastro de Sub Grupos' href="<?php echo base_url('SubGrupos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong>Sub Grupos</strong></a>
                    <a title='Cadastro de Marcas' href="<?php echo base_url('marcaProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Marcas</strong></a>
                    <a title='Cadastro de Kits' href="#" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 180px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Kits</strong></a>
                    <a title='Cadastro de Classificacao' href="<?php echo base_url('classeProdutos') ?>" class="btn btn-info btn-lg float-left ml-3" style="height: 50px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-file-alt"></i>&nbsp;<strong> Classificação</strong></a>                
                </div>


                <div class="card-header py-3" style="border-bottom: 2px solid #009999;">
                    <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-lg btn-success float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="far fa-plus-square"></i><br>&nbsp<strong>Cadastrar Novo</strong></a>
                    <a title='Pesquisar Produtos' href="<?php echo base_url('produtos/pesq') ?>"  class="btn btn-lg btn-primary float-left ml-3" data-whatever="@getbootstrap" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-search"></i><br>&nbsp<strong>Pesquisar</strong></a>
                    <a title='Relatório Produtos' href="<?php echo base_url('produtos/rel_produtos') ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 230px; text-align: center; margin-top: 2%"><i class="fas fa-print"></i><br>&nbsp;<strong> Relatório</strong></a>
                </div>

                <div class="card-body">
                    
                    <!-- modal sangrias   -->
                    <div class="modal fade centered" id="addmodal" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> )">

                                <div class="ml-3 mt-2" style="color: #fff">
                                    <strong> Filial: <?php echo $filial->filial_nome_fantasia ;?> </strong>
                                    <br><br>

                                    <strong>Códigos:&nbsp;&nbsp; <?php echo $tab_produto->prod_id ;?>&nbsp; - 
                                            EAN :  &nbsp; <?php echo $tab_produto->prod_cod_barra ;?> </strong>
                                    <br>
                                    <strong><?php echo $tab_produto->prod_descr ;?> </strong>
                                </div>
                                
                                <form id="form1" class="user" method="POST" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">
                                        
                                    
                                    
                                    
                                    <fieldset class="mt-2 border col-md-12">

                                            <div class="form-group row">
                                                
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Custo</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="preco_c" 
                                                       id="preco_c"  
                                                       value="<?= empty(set_value('preco_c')) ? '0' : set_value('preco_c'); ?>"
                                                    />

                                                </div>


                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Vista</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="preco_vv" 
                                                       id="preco_vv"  
                                                       value="<?= empty(set_value('preco_vv')) ? '0' : set_value('preco_vv'); ?>"
                                                    />
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Prazo</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="preco_vp" 
                                                       id="preco_vp"  
                                                       value="<<?= empty(set_value('preco_vp')) ? '0' : set_value('preco_vp'); ?>"
                                                    />
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Atacado</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="preco_va" 
                                                       id="preco_va"  
                                                       value="<?= empty(set_value('preco_va')) ? '0' : set_value('preco_va'); ?>"
                                                    />
                                                </div>

                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>Qtde</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user" 
                                                       name="qtde_atacado" 
                                                       id="qtde_atacado"  
                                                       value="<?= empty(set_value('qtde_atacado')) ? '0' : set_value('qtde_atacado'); ?>"
                                                    />
                                                </div>

                                                                                                
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>%Lucro</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="lucro_margem" 
                                                       id="lucro_margem"  
                                                       value="<?= empty(set_value('lucro_margem')) ? '0' : set_value('lucro_margem') ;?>"
                                                    />
                                                </div>
                                                
                                                <div class="col-md-2">
                                                    <label style="color: white"><strong>L.Unit</strong></label>
                                                    <input 
                                                       type="text" 
                                                       class="form-control form-control-user money2" 
                                                       name="lucro_unit" 
                                                       id="lucro_unit"  
                                                       value="<?= empty(set_value('lucro_unit')) ? '0' : set_value('lucro_unit') ;?>"
                                                    />
                                                </div>

                                            </div>

                                    </fieldset>
                                    
                                    <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia ;?>"> 
                                    <input type="hidden" id="prod_id" name="prod_id" value="<?php echo $tab_produto->prod_id ;?>"> 
                                    <input type="hidden" id="filial_id" name="filial_id" value="<?php echo $_SESSION['idFilial'] ;?>"> 
                                    <input type="hidden" id="prod_cod_barra" name="prod_cod_barra" value="<?php echo $tab_produto->prod_cod_barra ;?>"> 
                                    <div class="mt-1" style="text-align: center"> 
                                    <button type="submit" class="btn btn-success">Salvar</button>
                                    <br>
                                    </div>
                                    
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal" href="<?php base_url('produtos'); ?>">Fechar</button>

                </div>
                            </div>
                        </div>
                    </div>
                </div>
</div>


