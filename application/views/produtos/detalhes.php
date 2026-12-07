


<div class="row justify-content-center" style="margin-top:1%">
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 

           <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                        <strong style="font-size: x-large">CONTROLE DE PRODUTOS e ESTOQUE</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos/pesq'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <?php if (isset($produtos)) : ?>
                        <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-sm btn-success" data-whatever="@getbootstrap"><i class="far fa-plus-square"></i>&nbsp;<strong>Cadastrar Novo</strong></a>
                        <?php endif; ?>
                    </div>
                </div>   
            </div>
        </div>    
    </div>
</div>
       
 
            

            <!-- Editar Cadastro de Produtos-->
            <?php if (isset($produtos)) : ?>
              <div class="container shadow">


                <form  method="POST" action="<?php echo base_url('produtos/edit/' . $produtos[0]->controle) ?>" class="p-2">

                        <div class="form-group row">


                            <div class="col-md-2">
                                <label>Cód. de Barras</label>
                                <input 
                                type="text" 
                                class="form-control form-control-sm" 
                                name="prod_cod_barra" 
                                id="prod_cod_barra" 
                                style="font-weight: bold;" 
                                value="<?php echo $produtos['0']->prod_cod_barra; ?>"
                                >
                            </div>
                            <div class="col-md-5">
                                <label>Nome do Produto</label>
                                <input 
                                type="text" 
                                class="form-control form-control-sm" 
                                name="prod_descr" 
                                id="prod_descr" 
                                style="font-weight: bold;" 
                                value="<?php echo $produtos['0']->prod_descr; ?>">
                            </div>
                            <div class="col-md-1">
                                <label>Unidade</label>
                                <input 
                                type="text" 
                                class="form-control form-control-sm mt-0" 
                                name="prod_und_varejo" 
                                style="font-weight: bold;" 
                                value="<?php echo $produtos['0']->prod_und_varejo; ?>"
                                >
                            </div>

                            <div class="col-md-1">
                                <label>Sessão</label>
                                <input 
                                type="text" 
                                class="form-control form-control-sm" 
                                name="prod_sessao" 
                                style="font-weight: bold;" 
                                value="<?php echo $produtos['0']->prod_sessao; ?>"
                                >
                            </div>
                            <div class="col-md-1">
                                <label>UsaBalança</label>
                                <select class="form-select form-select-sm" name="prod_usa_balanca" style="font-weight: bold;">
                                    <option value="N" <?php echo ($produtos[0]->prod_usa_balanca == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                    <option value="S" <?php echo ($produtos[0]->prod_usa_balanca == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                </select>

                            </div>

                            <div class="col-md-1">
                                <label>Ativo</label>
                                <select class="form-select form-select-sm" name="prod_ativo" style="font-weight: bold;">
                                    <option value="N" <?php echo ($produtos[0]->prod_ativo == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                    <option value="S" <?php echo ($produtos[0]->prod_ativo == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                </select>

                            </div>
                            <div class="col-md-1">
                                <label>Usa Seriais</label>
                                <select class="form-select form-select-sm" style="font-weight: bold;" name="prod_usa_serial">
                                    <option value="N" <?php echo ($produtos[0]->prod_usa_serial == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                    <option value="S" <?php echo ($produtos[0]->prod_usa_serial == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                </select>

                            </div>

                        </div>

                        <div class="form-group row">

                            <div class="col-md-4">



                            
                                <div class="row">

                                    <div class="col-lg-6 col-sm-12">
                                         <label>Cod. Fornecedor</label>
                                         <input type="text" class="form-control form-control-user mt-0" name="prod_fornecedor" id="prod_fornecedor" value="<?php echo $produtos[0]->prod_fornecedor; ?>">
                                         <?php echo form_error('prod_fornecedor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                     </div>
                                     
                                     <div class="col-lg-6 col-sm-12">
                                         <label>Cod. Referência</label>
                                         <input type="text" class="form-control form-control-user mt-0" name="prod_referencia" id="prod_referencia" value="<?php echo $produtos[0]->prod_referencia ?>">
                                         <?php echo form_error('prod_referencia', '<small id="prod_referencia" class="form-text text-danger">', '</small>') ?>
                                     </div>




                                    <div class="col-lg-6 col-sm-12">
                                        <label>Grupo</label>
                                        <select class="form-select form-select-sm" name="prod_grupo_id" style="font-weight: bold;">
                                            <option value="0"></option>
                                            <?php foreach ($grupos_produtos as $grupo) :; ?>
                                                <option value="<?php echo $grupo->grupo_prod_id ?>" <?php echo ($grupo->grupo_prod_id == $produtos['0']->prod_grupo_id ? 'selected' : ''); ?>><strong> <?php echo $grupo->grupo_prod_nome ?></strong></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>


                                    <div class="col-lg-6 col-sm-12">
                                        <label>Sub Grupo</label>
                                        <select class="form-select form-select-sm" name="prod_subgrupo_id" id="prod_grupo_id" style="font-weight: bold;">
                                            <option value="0"></option>
                                            <?php foreach ($tab_subgrupo as $sb) : ?>
                                                <option value="<?php echo $sb->subgrupo_id; ?>" <?php echo ($sb->subgrupo_id == $produtos['0']->prod_subgrupo_id ? 'selected' : ''); ?>><strong><?php echo $sb->subgrupo_descr; ?></strong></option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>

                                    <div class="col-lg-6 col-sm-12">
                                        <label>Classificação</label>
                                        <select class="form-select form-select-sm" name="prod_classe_id" style="font-weight: bold;">
                                            <option value="0"></option>
                                            <?php foreach ($classificacao as $classe) : ?>
                                                <option value="<?php echo $classe->classe_id; ?>" <?php echo ($classe->classe_id == $produtos['0']->prod_classe_id ? 'selected' : ''); ?>><strong> <?php echo $classe->classe_nome ?></strong></option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>

                                    <div class="col-lg-6 col-sm-12">
                                        <label>Vende s/Estoque</label>
                                        <select class="form-select form-select-sm" name="vende_sem_estoque" style="font-weight: bold;">
                                            <option value="N" <?php echo ($produtos[0]->vende_sem_estoque == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                            <option value="S" <?php echo ($produtos[0]->vende_sem_estoque == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                        </select>


                                    </div>


                                    <div class="col-md-6">
                                        <label>Marca</label>
                                        <select class="form-select form-select-sm" name="prod_marca_id" style="font-weight: bold;">

                                            <?php foreach ($marcas_produtos as $marca) : ?>

                                                <option value="<?php echo $marca->marca_id; ?>" <?php echo ($marca->marca_id == $produtos['0']->prod_marca_id ? 'selected' : ''); ?>><strong><?php echo $marca->marca_nome ?></strong></option>

                                            <?php endforeach; ?>
                                        </select>

                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label>Tipo Cadastro</label>
                                        <select class="form-select form-select-sm" name="prod_tipo_cad" style="font-weight: bold;">
                                            <option value="P" <?php echo ($produtos['0']->prod_tipo_cad == 'P' ? 'selected' : ''); ?>><strong>Produtos</strong></option>
                                            <option value="S" <?php echo ($produtos['0']->prod_tipo_cad == 'S' ? 'selected' : ''); ?>><strong>Serviço</strong></option>
                                        </select>

                                    </div>


                                </div>

                            </div>
                            <div class="col-md-8">

                                


                                <?php if (isset($produtos)) : ?>
                                    <?php foreach ($produtos as $produto) : ?>
                                    
                                    
                                        <div class="row">
                                            
                                            <div class="col-lg-3">
                                                
                                                <div class="card mt-3" style="width: 100%">
                                                
                                                <div class="card-body" style="text-align:center">
                                                    <img src="<?php echo $urlImgProd ;?>" id="view-img-prod" class="card-img-top" alt="foto do produto" style="height:118px" ><br>
                                                    
                                                    <div class="row">
                                                        <button 
                                                            type="button" 
                                                            id="uploadProduto" 
                                                            class="btn btn-sm btn-primary mt-2"
                                                            data-toggle="modal" 
                                                            data-target="#modalUploadProd" 
                                                        >
                                                        <i class="fas fa-upload"></i>&nbsp;Upload
                                                        </button>
                                                    &nbsp;
                                                    <button 
                                                    type="button" 
                                                    class="btn btn-sm btn-dark mt-2"
                                                    data-toggle="modal" 
                                                    data-target="#modalZoomProd" 

                                                    >Zoom
                                                    </button>
                                                    
                                                    </div>
                                                
                                                    
                                                    
                                                    
                                                </div>
                                                </div>
                                                
                                            </div>
                                            <div class="col-lg-9">

                                                <div class="form-group row justify-content-center mt-1">

                                            
                                                        <button 
                                                        type="submit" 
                                                        style="text-align: center; width:30%" 
                                                        class="btn btn-form-control btn-success m-1"
                                                        ><i class="fas fa-save"></i>&nbsp;<strong>Atualizar Cadastro</strong></button>
                                            
                                                        <button 
                                                        type="button" 
                                                        id="etq" 
                                                        value="<?= $produto->prod_id ?>" 
                                                        style="text-align: center; width:30%" 
                                                        class="col-md-12 btn btn-formcontrole btn-formcontrol-user btn-primary m-1"
                                                        ><i class="fas fa-print"></i>&nbsp;<strong>Imprimir Etiquetas</strong></button>
                                        
                                                        <button 
                                                        type="button"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#emp-<?php echo $produto->controle; ?>" 
                                                        style="text-align: center; width:30%" 
                                                        class="col-md-12 btn btn-formcontrole btn-formcontrol-user btn-danger m-1"
                                                        ><i class="fas fa-trash"></i>&nbsp;<strong>Apagar</strong></button>
                                                
                                                </div>
                                                <br>
                                                <fieldset class="mt-2 border col-md-12">
                                                    <legend class="font-small"><strong>Opções de Controle</strong></legend>
                                                    <div class="form-group row justify-content-center">


                                                            <?php if($usuario_permissoes->produtos_alt_preco != '1'):?>
                                                            <button
                                                                type="button"
                                                                id="btnAlteraPrecos"
                                                                value="<?php echo $usuario_permissoes->produtos_alt_preco ?>"
                                                                style="text-align: center; width:33%" 
                                                                class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-hand-holding-usd"></i><br>
                                                            <strong>Precos</strong>
                                                            </button>
                                                            <?php else :?>
                                                            <button
                                                                type="button"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#precos-<?php echo $produto->prod_id; ?>" 
                                                                style="text-align: center; width:33%" 
                                                                class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-hand-holding-usd"></i><br>
                                                            <strong>Precos</strong>
                                                            </button>
                                                            
                                                            <?php endif ;?>
                                                            
                                                            <button
                                                                type="button"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#est-<?php echo $produto->controle; ?>" 
                                                                style="text-align: center; width:33%" 
                                                                class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-layer-group"></i><br>
                                                            <strong>Estoque</strong>
                                                            </button>
                                                        

                                                        
                                                            <a 
                                                              href="<?php echo base_url('ProdutosSeriais/index/?produto='.$produto->prod_id)?>" 
                                                              style="text-align: center; width:33%" 
                                                              class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-project-diagram"></i><br>
                                                            <strong>Seriais</strong>
                                                            </a>
                                                    </div>
                                                    <div class="form-group row justify-content-center">
                                                    
                                                            <a 
                                                              href="<?php echo base_url('ProdutosHistoricos/index/?produto='.$produto->prod_id)?>" 
                                                              style="text-align: center; width:33%" 
                                                              class="btn btn-formcontrole btn-formcontrol-user"
                                                            >
                                                            <i class="fas fa-2x fa-briefcase"></i><br>
                                                            <strong>Movimentos</strong>
                                                            </a>
                                                    
                                                            <a 
                                                              href="<?php echo base_url('ProdutosFiscais/index/?produto='.$produto->prod_id)?>" 
                                                              style="text-align: center; width:33%" 
                                                              class="btn btn-formcontrole btn-formcontrol-user"
                                                            ><i class="fas fa-2x fa-receipt"></i><br>
                                                            <strong>Fiscal</strong>
                                                            </a>
                                                    
                                                    
                                                    
                                                            <a 
                                                              href="<?php echo base_url('ProdutosHistoricos/index/?produto='.$produto->prod_id)?>" 
                                                              style="text-align: center; width:33%" 
                                                              class="btn btn-formcontrole btn-formcontrol-user"
                                                            ><i class="fas fa-2x fa-hand-holding-usd"></i><br>
                                                            <strong>Comissões</strong>
                                                            </a>
                                                    


                                                    </div>
                                                </fieldset>            
                                                
                                                
                                            </div>
                                            
                                        </div>
                                        


                                        </form>

                                        <!-- modal  Apagar cliente-->
                                        <div class="modal fade" id="emp-<?php echo $produto->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" sytle="background-color:#FFFFF0" role="document">
                                                <div class="modal-content" >
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Apagando Registro usuario</h5>
                                                        <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">Clique no botão <strong>"Sim"</strong> para apagar este Registro</div>

                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Não</button>
                                                        <a class="btn btn-danger btn-sm" href="<?php echo base_url('Produtos/del/' . $produto->controle); ?>">Sim</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                                            
                                        <div class="modal fade" id="modal-etiquetas" tabindex="-1" aria-labelledby="modalEtiquetas" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 shadow-lg">
                                                    
                                                    <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                                                        <h5 class="modal-title d-flex align-items-center" id="modalEtiquetas">
                                                            <i class="bi bi-printer me-2 text-primary"></i> 
                                                            <span class="fw-bold text-dark">Configuração de Impressão</span>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body px-4 pb-4">
                                                        <div class="container-fluid p-0">
                                                            
                                                            <div class="row mb-4">
                                                                <div class="col-12">
                                                                    <label for="select-tpEtiqueta" class="form-label fw-semibold text-secondary small uppercase">Tipo da Etiqueta</label>
                                                                    <select id="select-tpEtiqueta" class="form-select form-select-lg shadow-sm border-primary-subtle">
                                                                        <option value="0" selected disabled>Escolha o layout...</option>
                                                                        <option value="1">📦 Varejo e Atacado</option>
                                                                        <option value="2">🏷️ Varejo</option>
                                                                        <option value="3">📄 Ean</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <hr class="my-4 opacity-50">

                                                            <div id="config-panel">
                                                                <h6 class="text-uppercase fw-bold text-primary mb-3" style="font-size: 0.85rem; letter-spacing: 1px;">
                                                                    Detalhes do Produto & Dimensões
                                                                </h6>
                                                                
                                                                <div class="row g-3">
                                                              
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Quantidade</label>
                                                                        <input type="number" id="etq-qtde" class="form-control" value="12">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Colunas</label>
                                                                        <input type="number" id="etq-cols" class="form-control" value="3">
                                                                    </div>

                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Largura (mm)</label>
                                                                        <div class="input-group">
                                                                            <input type="number" id="etq-w" class="form-control" value="65">
                                                                            <span class="input-group-text small">W</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-medium">Altura (mm)</label>
                                                                        <div class="input-group">
                                                                            <input type="number" id="etq-h" class="form-control" value="35">
                                                                            <span class="input-group-text small">H</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer border-top-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-link text-decoration-none text-secondary fw-semibold me-auto" data-bs-dismiss="modal">Cancelar</button>
                                                        
                                                        <button type="button" class="btn btn-primary px-5 fw-bold shadow-sm" id="btn-imprimir-etiqueta">
                                                            <i class="bi bi-printer-fill me-2"></i> Gerar Etiquetas
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- modal  Estoque-->
                                        <div class="modal fade" id="est-<?php echo $produto->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content" style="background-color: #858796; color: #ffffff">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Estoque de Filiais</h5>
                                                        <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">

                                                        <?php
                                                        $estoque = $this->Produtos_model->estoque_filial(array('estoque.franquia' => $_SESSION['franquia'], 'prod_id' => $produto->prod_id));
                                                        $permissao_add_estoque = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']));
                                                        ?>

                                                        <?php if(empty($estoque)) : ?>

                                                        
                                                            <h6><strong><?php echo $produto->prod_descr ?></strong></h6>
                                                        
                                                            <a title="Adicionar Novo Estoque" href="<?php echo base_url('Produtos/estadd/' . $produto->prod_id); ?>" class='btn btn-info'><i class="fas fa-money-bill-alt"></i>&nbsp;Cadastrar</a>
                                                        

                                                        <?php endif; ?>

                                                        <br/>


                                                    

                                                        <?php foreach ($estoque as $qtde) : ?>


                                                            <fieldset class="mt-4 border p-2" style="text-align: center">
                                                                <legend class="font-small" style="color: white; align-content: center"><i class="fas fa-map-marker-alt">&nbsp;<strong> <?php echo $qtde->filial_nome_fantasia ?></strong></i></legend>

                                                                <form class="user" method="POST" action="<?php echo base_url('Produtos/estedit/'); ?>" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 100%">
                                                                    <div class="form-group row">

                                                                        <div class="col-md-2" style="text-align: center; align-items: center">
                                                                            <label style="color: white"><strong>Qtde</strong></label>
                                                                            <input type="text" class="form-control form-control-user" name="qtde" value="<?php echo $qtde->qtde; ?>">
                                                                        </div>

                                                                        <div class="col-md-5">
                                                                                    <input type="hidden" id="controle" name="controle" value="<?php echo $qtde->controle; ?>">
                                                                                    <button type="submit" title="Alterar Estoque" class='btn btn-sm  btn-dar  k mt-4 ml-2' style="color: #ffffff"><i class="fas fa-money-bill-alt"></i>&nbsp;<strong>Gravar Alteração</strong></button>
                                                                        </div>

                                                                    </div>
                                                                </form>
                                                            </fieldset>


                                                        <?php endforeach; ?>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- tabela de precos -->
                                        <div class="modal fade" id="precos-<?php echo $produto->prod_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="overflow:auto">
                                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                <div class="modal-content" style="background-repeat: no-repeat; background-size: 100% 100%; background-image: url( <?php echo base_url('public/img/fundo-degrade.png') ?> ); overflow:auto;">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel" style="color: #ffffff; text-align: center">Tabela de Preços das Filiais</h5>
                                                        <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>

                                                    </div>
                                                    <div class="modal-body">

                                                        <center>
                                                            <h6><strong style="color: #ffffff"><?php echo $produto->prod_descr ?></strong></h6>
                                                        </center>

                                                        <center>
                                                            <a title="Adicionar Novo Preço" href="<?php echo base_url('Produtos/Precoadd/' . $produto->prod_id); ?>" class='btn btn-info'><i class="fas fa-money-bill-alt"></i>&nbsp;Cadastrar</a>
                                                        </center>
                                                        <br>

                                                        <?php foreach ($tab_precos_all as $tabPrecos) : ?>
                                                        
                                                            <form class="user" method="POST" action="<?php echo base_url('Produtos/precoedit/'); ?>" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                                                <fieldset class="mt-4 border p-2">

                                                                    <legend class="font-small" style="color: white"><i class="fas fa-map-marker-alt">&nbsp;<strong> <?php echo $tabPrecos->filial_nome_fantasia ?></strong></i></legend>

                                                                    <div class="form-group row">

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>P. Vista</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user money2" 
                                                                            name="preco_vv" 
                                                                            value="<?php echo number_format($tabPrecos->preco_vv,2); ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>P. Prazo</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user money2" 
                                                                            name="preco_vp" 
                                                                            value="<?php echo number_format($tabPrecos->preco_vp,2); ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>P. Atacado</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user money2" 
                                                                            name="preco_va" 
                                                                            value="<?php echo number_format($tabPrecos->preco_va,2); ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>Qtde</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user" 
                                                                            name="qtde_atacado" 
                                                                            value="<?php echo $tabPrecos->qtde_atacado; ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>P.Custo</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user money2" 
                                                                            name="preco_c" 
                                                                            value="<?php if($usuario_permissoes->preco_altera == 1) {
                                                                                                echo number_format($tabPrecos->preco_c,2);
                                                                                            } else {
                                                                                                0.00;
                                                                                            }; 
                                                                                    ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>% Lucro</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user" 
                                                                            name="lucro_margem" 
                                                                            value="<?php if($usuario_permissoes->preco_altera == 1) {
                                                                                                echo number_format($tabPrecos->lucro_margem,2);
                                                                                            } else {
                                                                                                0.00;
                                                                                            }; 
                                                                                    ?>"
                                                                            >
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            <label style="color: white"><strong>Lucro Unit</strong></label>
                                                                            <input 
                                                                            type="text" 
                                                                            class="form-control form-control-user money2" 
                                                                            name="lucro_unit" 
                                                                            value="<?php if($usuario_permissoes->preco_altera == 1) {
                                                                                                echo number_format($tabPrecos->lucro_unit,2);
                                                                                            } else {
                                                                                                0.00;
                                                                                            }; 
                                                                                    ?>"
                                                                            >
                                                                        </div>

                                                                            <?php if ($usuario_permissoes->preco_altera == 1) : ?>

                                                                                <input type="hidden" id="franquia" name="franquia" value="<?php echo $usuario_logado->franquia; ?>">
                                                                                <input type="hidden" id="controle" name="controle" value="<?php echo $tabPrecos->controle; ?>">

                                                                                <br>
                                                                                <center>
                                                                                    <button type="submit" title="Alterar Preço" class='btn btn-sm  btn-dark mt-4 ml-2' style="color: #ffffff"><i class="fas fa-money-bill-alt"></i>&nbsp;<strong>Gravar Alteração</strong></button>
                                                                                </center>

                                                                            <?php endif; ?>
                                                                    </div>

                                                                </fieldset>

                                                            </form>
                                                        <?php endforeach; ?>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Fechar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                    <?php endforeach; ?>

                                <?php endif; ?>


                            </div>
                        </div>


              </div>
             

                

            <?php endif; ?>
            
                

            <!-- Cadastrar Cadastro de Produtos-->
            <?php if (!isset($produtos)) : ?>

            <div class="container shadow">

            <form  method="POST" action="<?php echo base_url('produtos/add'); ?>">

                <div class="form-group row">

                    <div class="col-md-2">
                        <label><strong>Cód. de Barras</strong></label>
                        <input 
                        type="text" 
                        class="form-control form-control-sm" 
                        name="prod_cod_barra" 
                        id="prod_cod_barra" 
                        autocomplete="off"
                        >
                    </div>
                    <div class="col-md-5">
                        <label><strong>Nome do Produto</strong></label>
                        <input 
                        type="text" 
                        class="form-control form-control-sm" 
                        name="prod_descr" 
                        id="prod_descr" 
                        autocomplete="off"
                        >
                    </div>
                    <div class="col-md-1">
                        <label><strong>Unidade</strong></label>
                        <input 
                        type="text" 
                        class="form-control form-control-sm mt-0" 
                        name="prod_und_varejo" 
                        id="prod_und_varejo" 
                        autocomplete="off"
                        >
                    </div>

                    <div class="col-md-1">
                        <label><strong>Sessão</strong></label>
                        <input 
                        type="text" 
                        class="form-control form-control-sm" 
                        name="prod_sessao" 
                        id="prod_sessao" 
                        autocomplete="off"
                        >
                    </div>
                     <div class="col-md-1">
                                <label>UsaBalança</label>
                                <select class="form-select form-select-sm" name="prod_usa_balanca" style="font-weight: bold;">
                                    <option value="N" <?php echo ($produtos[0]->prod_usa_balanca == "N" ? 'selected' : ''); ?>><strong>Não</strong></option>
                                    <option value="S" <?php echo ($produtos[0]->prod_usa_balanca == "S" ? 'selected' : ''); ?>><strong>Sim</strong></option>
                                </select>

                    </div>

                    <div class="col-md-1">
                        <label><strong>Ativo</strong></label>
                        <select class="form-select form-select-sm" name="prod_ativo">
                            <option value="N">Não</option>
                            <option value="S">Sim</option>
                        </select>

                    </div>
                    <div class="col-md-1">
                        <label><strong>Usa Seriais</strong></label>
                        <select class="form-select form-select-sm" name="prod_usa_serial">
                            <option value="N">Não</option>
                            <option value="S">Sim</option>
                        </select>

                    </div>

                </div>
                <div class="form-group row">

                    <div class="col-md-4">

                        <div class="row">


                                    <div class="col-lg-6 col-sm-12">
                                         <label><strong>Cod. Fornecedor</strong></label>
                                         <input type="text" class="form-control form-control-user mt-0" name="prod_fornecedor" id="prod_fornecedor" value="<?php echo set_value('prod_fornecedor'); ?>">
                                         <?php echo form_error('prod_fornecedor', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>
                                     </div>
                                     
                                     <div class="col-lg-6 col-sm-12">
                                         <label><strong>Cod.Referência</strong></label>
                                         <input type="text" class="form-control form-control-user mt-0" name="prod_referencia" id="prod_referencia" value="<?php echo set_value('prod_referencia'); ?>">
                                         <?php echo form_error('prod_referencia', '<small id="prod_referencia" class="form-text text-danger">', '</small>') ?>
                                     </div>




                            <div class="col-lg-6 col-sm-12">
                                <label><strong>Grupo</strong></label>
                                <select class="form-select form-select-sm" name="prod_grupo_id">
                                    <?php foreach ($grupos_produtos as $grupo) :; ?>
                                        <option value="<?php echo $grupo->grupo_prod_id ?>"> <?php echo $grupo->grupo_prod_nome ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>


                            <div class="col-lg-6 col-sm-12">
                                <label><strong>Sub Grupo</strong></label>
                                <select class="form-select form-select-sm" name="prod_subgrupo_id" id="prod_grupo_id">
                                    <?php foreach ($tab_subgrupo as $sb) : ?>
                                        <option value="<?php echo $sb->subgrupo_id; ?>"> <?php echo $sb->subgrupo_descr; ?> </option>
                                    <?php endforeach; ?>
                                </select>

                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <label><strong>Classificação</strong></label>
                                <select class="form-select form-select-sm" name="prod_classe_id">
                                    <?php foreach ($classificacao as $classe) : ?>
                                        <option value="<?php echo $classe->classe_id; ?>"><?php echo $classe->classe_nome ?></option>
                                    <?php endforeach; ?>
                                </select>

                            </div>
                            
                            <div class="col-lg-6 col-sm-12">
                                <label><strong>Vende S/Estoque</strong></label>
                                <select class="form-select form-select-sm" name="vende_sem_estoque">
                                   <option value="N">Não</option>
                                   <option value="S">Sim</option>
                                </select>

                            </div>

                            <div class="col-md-6">
                                <label><strong>Marca</strong></label>
                                <select class="form-select form-select-sm" name="prod_marca_id">
                                    <?php foreach ($marcas_produtos as $marca) : ?>
                                        <option value="<?php echo $marca->marca_id; ?>"><?php echo $marca->marca_nome ?></option>
                                    <?php endforeach; ?>
                                </select>

                            </div>
                            <div class="col-md-6">
                                <label><strong>Tipo Cadastro</strong></label>
                                <select class="form-select form-select-sm" name="prod_tipo_cad" id="prod_tipo_cad">
                                    <option value="P">Produtos</option>
                                    <option value="S">Serviço</option>
                                </select>

                            </div>


                        </div>

                    </div>
                    <div class="col-md-8">
                        <br><br>
                        
                        <div class="row">
                            
                        </div>
                        <div class="row">
                            
                        </div>
                        
                        <fieldset class="mt-2 border col-md-12">
                            <legend class="font-small"><strong>Opções de Controle</strong></legend>
                            <div class="form-group row p-2 justify-content-center">


                               
                                    <button 
                                       type="submit" 
                                       id="btn-add-prod" 
                                       style="text-align: center; width:90%" 
                                       class="btn btn-form-control btn-success"
                                    >
                                    <i class="fas fa-2x fa-save"></i>
                                    <br>Gravar Cadastro</button>
                              

                            </div>


                        </fieldset>



                    </div>
                </div>

            </form>


            </div>    

            
            <?php endif; ?>

    <!-- Modal Upload Imagens do Produto -->
            <div class="modal fade" id="modalUploadProd" tabindex="-1" aria-width aria-labelledby="modalUploadProd" aria-hidden="true">
                                        <div class="modal-dialog modal-open modal-dialog-centered"  role="document" >
                                            <div class="modal-content p-2" >
                                                <p align="Center"><strong style="font-size: x-large">Fazer Upload do Produto</strong><br                           
                                            
                                                   <form 
                                                      method="POST" 
                                                      name="frmUpload" 
                                                      id="frmUpload" 
                                                      enctype="multipart/form-data"
                                                    > 
                                                      <input 
                                                            type="file" 
                                                            id="imgprod" 
                                                            name="imgprod" 
                                                            class="form-control form-control-user form-control-sm"
                                                            style="width:100%; height:35px"
                                                        />
                                                        
                                                        
                                                        <div class="modal-footer">
                                                           <button type="submit" class="btn btn-success" id="enviarUpload" >Enviar</button>
                                                          <button type="button" class="btn btn-secondary" id="close-modalUploadProd">Fechar</button>
                                                        </div>
                                                  </form>    
                                            </div>
                                        </div>
            </div>
                             

    <!-- Modal zoom na imagem -->
            <div class="modal fade" id="modalZoomProd" tabindex="-1" aria-width aria-labelledby="modalZoomProd" aria-hidden="true">
                                        <div class="modal-dialog modal-open modal-dialog-centered"  role="document" >
                                            <div class="modal-content p-2" >
                                                <p align="Center"><strong style="font-size: x-large">Zoom do Produto</strong><br                           
                                            
                                                  <div class="row">
                                                  
                                                      <div class="col-sm-12 col-md-12 col-lg-12 p-2">
                                                          <center>
                                                              
                                                                <img src="<?php echo $urlImgProd ;?>" id="view-img-prod" alt="foto do produto" style="height:600px; width:480px" ><br>
                                                              
                                                              
                                                          </center>    
                                                      </div>
                                                      
                                                  </div>
                                                       
                                            </div>
                                        </div>
            </div>


