<div class="row justify-content-center">
        
        <div class="tab_menu p-2">
            <div style="background-color: #136497; width: 100%; margin-top:5%" class="hide">
                <span  style="color: #fff; font-size: large; text-align: center">Menu de Opções do Sistema</span>
            </div>
            
                <form 
                    class="p-3" 
                    name="form_add" 
                    action="<?php echo base_url('home'); ?>" 
                    method="POST"
                >
                    <div class="row">
                        <div class="col sm-12 col-md-12 col-lg-9">
                            <select class="form-select form-select-sm" name="idFilial" id="idFilial" style="width:98%;">
                                <?php foreach ($filiais as $filial) :  ?>
                                    <?php if (isset($_SESSION['idFilial'])) : ?>
                                        <option value="<?php echo $filial->filial_id; ?>" <?php echo ($filial->filial_id == $_SESSION['idFilial'] ? 'selected' : ''); ?>> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php else : ?>
                                        <option value="<?php echo $filial->filial_id; ?>"> <?php echo $filial->filial_nome_fantasia; ?> </option>
                                    <?php endif;  ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-3" style="text-align:left">
                            <div class="row justify-content-center btn-acessos">
                                <button type="submit" class="btn btn-sm btn-success col-6">Entrar</button>
                                <a class="btn btn-sm btn-danger col-6" type="button" href="<?php echo base_url('login/logout') ?>">Sair</a>
                            </div>
                        </div>
                    </div>
                </form>
            
            
                    <?php if (isset($_SESSION['idFilial'])) : ?>
                        <?php if ($_SESSION['idFilial'] > 0) : ?>
                            <table style="width: 100%"> 
                                <tr>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/home/index_cadastros') ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/Cadastro.fw.png'); ?>"
                                        > 
                                        <span style="margin-top:-10px">Cadastros</span>
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/movimentos'); ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/Movimento.fw.png'); ?>"
                                        > 
                                        <br>
                                        Movimentos
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/cpr'); ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/financeiros.fw.png'); ?>">
                                            <br>
                                            Financeiro
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/fiscal')?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/fiscais.fw.png'); ?>">
                                            <br>
                                            Fiscal
                                        </a>
                                    </td>
                                    <td class="celula_tab_menu">
                                        <a href="<?php echo base_url('/home/index_auxiliares') ?>">
                                        <img 
                                            class="efeito_btn" 
                                            src="<?php echo base_url('public/img/botoes/auxiliar.fw.png'); ?>"> 
                                            <br>
                                            Auxiliares
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
            
        </div>

</div> 