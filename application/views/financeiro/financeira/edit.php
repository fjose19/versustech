<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">
            <form class="user" method="POST" id="form-grupo-add" name="form_add" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
                    <strong style="text-align: center; font-size: x-large">CONTROLE FINANCEIRO</strong><br>
                    <strong style="text-align: center; font-size: 15px">Alterando dados Financeira</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('Financeira'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <button type="submit" class="btn btn-success btn-sm">Salvar</button>

                </div>




                <fieldset class="mt-4 border p-2 col-12">
                    <legend class="font-small"><i class="fas fa-user-tie">&nbsp;<strong> Dados da Finanaceira</strong></i></legend>

                    <div class="row">

                        <div class="col-md-6">
                            <label><strong>Nome da Financeira</strong></label>
                            <input type="text" class="form-control form-control-user mt-0" style="text-align: center;" name="financeira_descr" value="<?php echo $tab_financeira->financeira_descr; ?>">
                        </div>

                        <div class="col-md-6">
                            <label style="color: white"><strong>Situação</strong></label>
                            <select class="custom-select" name="financeira_status">
                                <option value="0" <?php echo ($tab_financeira->financeira_status == "0" ? 'selected' : ''); ?> style="font-weight: bold; color: red">Inativo</option>
                                <option value="1" <?php echo ($tab_financeira->financeira_status == "1" ? 'selected' : ''); ?> style="font-weight: bold; color: green;">Ativo</option>
                            </select>

                        </div>

                    </div>

                </fieldset>

            </form>


        </div>
    </div>

</div>