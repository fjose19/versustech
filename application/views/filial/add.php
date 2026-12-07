<div class="row justify-content-center"> 
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 
                        <!-- DataTales Example -->

           
   

            <!-- DataTales Example -->
            <div class="card shadow mb-4">

                <div class="card-body">


                    <form method="POST" name="form_add" class="user">

                        <div class="row">
                            <div class="col-12">
                                <div class="card-header py-3" style="text-align: center;">
                                            <strong style=" font-size: x-large">CADASTRO DE FILIAIS</strong><br>
                                            <a title="Voltar Menu Anterior" href="<?php echo base_url('filial'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                                            <button type="submit" class="btn btn-primary btn-sm">Gravar</button>
                                </div>
                            </div>   
                        </div>

                        <fieldset class="border mt-4 p-2">
                            <legend class="font-small"><i class="fas fa-building">&nbsp;&nbsp; Dados da Filial</i></legend>
                            <div class="form-group row mb-3">
                                <div class="col-md-6">
                                    <label>Razao Social</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm" 
                                       id="nome" 
                                       name="filial_razao_social" 
                                       placeholder="Nome Razao Social" 
                                       value="<?php echo set_value('filial_razao_social'); ?>"
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label>Nome Fantazia</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm" 
                                       id="fantasia"
                                       name="filial_nome_fantasia" 
                                       placeholder="Nome Fantazia da Empresa" 
                                       value="<?php echo set_value('filial_nome_fantasia'); ?>"
                                    >

                                </div>
                                <div class="col-md-2">
                                    <label>CNPJ</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm"
                                       id="cnpj" 
                                       name="filial_cnpj" 
                                       placeholder="CNPJ" 
                                       value="<?php echo set_value('filial_cnpj'); ?>"
                                    >
                                </div>

                            </div>

                            <div class="form-group row mb-3">
                                <div class="col-md-2">
                                    <label>Insc. Estadual</label>
                                    <input 
                                        type="text" 
                                        class="form-control form-control-sm" 
                                        id="inscricao_estadual"
                                        name="filial_ie" 
                                        placeholder="Inscrição Estadual" 
                                        value="<?php echo set_value('filial_ie') ?>"
                                    >
                                </div>
                                <div class="col-md-2">
                                    <label>Fone Fixo</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm phone_with_ddd" 
                                       id="telefone"
                                       name="filial_telefone_fixo" 
                                       placeholder="Fone Fixo" 
                                       value="<?php echo set_value('filial_telefone_fixo'); ?>"
                                    >
                                </div>
                                <div class="col-md-2">
                                    <label>Celular</label>
                                    <input type="text" class="form-control form-control-sm phone_with_ddd" name="filial_telefone_movel" placeholder="Celular" value="<?php echo set_value('filial_telefone_movel'); ?>">
                                    <?php echo form_error('filial_telefone_movel', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                                </div>
                                <div class="col-md-3">
                                    <label>Email</label>
                                    <input 
                                       type="email" 
                                       class="form-control form-control-sm" 
                                       id="email" 
                                       name="filial_email" 
                                       placeholder="Email" 
                                       value="<?php echo set_value('filial_email'); ?>"
                                    >
                                </div>
                                <div class="col-md-3">
                                    <label>Site</label>
                                    <input type="text" class="form-control form-control-sm" name="filial_site_url" placeholder="Site da Empresa" value="<?php echo set_value('filial_site_url'); ?>">
                                    <?php echo form_error('filial_site_url', '<small class="form-text text-danger">', '</small>') ?>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="border mt-4 p-2">
                            <legend class="font-small"><i class="fas fa-map-marker-alt">&nbsp;&nbsp; Endereços da Filial</i></legend>


                            <div class="form-group row mb-3">
                                <div class="col-md-4">
                                    <label>Endereço</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm" 
                                       id="rua"
                                       name="filial_endereco" 
                                       placeholder="Endereço" 
                                       value="<?php echo set_value('filial_endereco'); ?>"
                                    >
                                </div>
                                <div class="col-md-2">
                                    <label>Bairro</label>
                                    <input 
                                        type="text" 
                                        class="form-control form-control-sm" 
                                        id="bairro"
                                        name="filial_bairro" 
                                        placeholder="Bairro" 
                                        value="<?php echo set_value('filial_bairro'); ?>"
                                    >
                                </div>
                                <div class="col-md-2">
                                    <label>Cep</label>
                                    <input 
                                        type="text" 
                                        class="form-control form-control-sm cep" 
                                        id="cep"
                                        name="filial_cep" 
                                        placeholder="Cep" 
                                        value="<?php echo set_value('filial_cep'); ?>"
                                    >
                                </div>
                                <div class="col-md-1">
                                    <label>IBGE</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm" 
                                       id="ibge"
                                       name="filial_numero" 
                                       placeholder="NUm. IBGE" 
                                       value="<?php echo set_value('filial_numero'); ?>"
                                    >
                                </div>
                                <div class="col-md-1">
                                    <label>Estado</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm" 
                                       id="uf"
                                       name="filial_estado" 
                                       placeholder="UF" 
                                       value="<?php echo set_value('filial_estado'); ?>"
                                    >
                                </div>
                                <div class="col-md-2">
                                    <label>Cidade</label>
                                    <input 
                                       type="text" 
                                       class="form-control form-control-sm"
                                       id="cidade" 
                                       name="filial_cidade" 
                                       placeholder="Cidade" 
                                       value="<?php echo set_value('filial_cidade'); ?>"
                                    >
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="border mt-4 p-2">
                            <legend class="font-small"><i class="fas fa-puzzle-piece"></i>&nbsp;&nbsp; Configurações da Filial</i></legend>

                            <div class="form-group row mb-3">
                               

                                <div class="col-md-2">
                                    <label>Franquia</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="franquia" 
                                         placeholder="Nome da Franquia" 
                                         value="<?php echo set_value('franquia'); ?>"
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label>Token</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="token" 
                                         placeholder="Token da Filial" 
                                         value="<?php echo set_value('token'); ?>"
                                    >
                                </div>
                                
                                <div class="col-md-2">
                                    <label>Atividade</label>
                                    <select class="form-select form-select-sm" name="segmento">
                                        <option value="SUPERMERCADO">SUPERMERCADO</option>
                                        <option value="LOJA">LOJA</option>
                                        <option value="PERFUMARIA">PERFUMARIA</option>
                                        <option value="CONSTRUCAO"> CONSTRUÇÃO</option>
                                        <option value="PECUARIA">PECUARIA</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="border mt-4 p-2">
                            <legend class="font-small"><i class="fas fa-wallet"></i>&nbsp;&nbsp; Configurações Fiscais Inicial</i></legend>

                            <div class="form-group row mb-3">
                               

                               
                              
                                <div class="col-md-3">
                                    <label>CSC - Produção</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="csc_nfce_producao" 
                                         value="<?php echo set_value('csc_producao'); ?>"
                                    >
                                </div>

                                <div class="col-md-3">
                                    <label>CSC - Homologação</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="csc_nfce_homologacao" 
                                         value="<?php echo set_value('csc_homologacao'); ?>"
                                    >
                                </div>
                                <div class="col-md-1">
                                    <label>Seq. NFe</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="sequencia_nfe" 
                                         value="<?php echo set_value('csc_homologacao'); ?>"
                                    >
                                </div>
                                <div class="col-md-1">
                                    <label>Seq. NFCe</label>
                                    <input 
                                         type="text" 
                                         class="form-control form-control-sm" 
                                         name="sequencia_nfce" 
                                         value="<?php echo set_value('csc_homologacao'); ?>"
                                    >
                                </div>

                              
                                <div class="col-md-2">
                                    <label>Regime Tributário</label>
                                    <select class="form-select form-select-sm" name="filial_regime">
                                        <option value="1"> Simples Nacional</option>
                                        <option value="2"> Regime Normal</option>
                                    </select>
                                </div>
                               
                            </div>
                        </fieldset>

                    </form>


                </div>
            </div>
        </div>

    </div>
</div>