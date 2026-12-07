<div class="container">


    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">



            <!-- DataTales Example -->
            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <div style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE VENDAS</strong><br>
                    <strong style=" font-size: larger">Pesquisar Vendas</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('movimentos/fatura'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;

                </div>
            </div>

            <div class="card-body">

                <form class="user" method="POST" action="<?php echo base_url('fatura/dados_pesq_venda_balcao'); ?>" name="form_add" style="margin-left: 2%; margin-right: 2%; width: 96%">


                    <div class="form-group row" style="text-align: center">

                        <div class="col-md-2">
                            <label><strong>Tipo Periodo</strong></label>
                            <select class="custom-select" name="periodo">
                                <option value="dt_venda">Venda</option>
                                <option value="dt_cancela">Cancelamento</option>
                            </select>

                        </div>

                        <div class="col-md-2">
                            <label><strong>Situação</strong></label>
                            <select class="custom-select" name="situacao">
                                <option value="1">Faturado</option>
                                <option value="2">Em Espera</option>
                                <option value="3">Cancelado</option>
                            </select>

                        </div>

                        <div class="col-md-2">
                            <label><strong>Fatura</strong></label>
                            <input type="text" class="form-control form-control-user-date" name="num_fat" id="num_fat">
                            <?php echo form_error('num_fat', '<small id="num_fat" class="form-text text-danger">', '</small>') ?>

                        </div>

                        <div class="col-md-2">
                            <label><strong>Vendedor</strong></label>
                            <select class="custom-select" name="vendedor_id">
                                <option value="0"></option>
                                <?php foreach ($vendedores as $vendedor) : ?>
                                    <option value="<?php echo $vendedor->id; ?>"><?php echo $vendedor->nome; ?></option>
                                <?php endforeach; ?>
                            </select>

                        </div>

                        <div class="col-md-2">
                            <label><strong>Data Inicial</strong></label>
                            <input type="date" class="form-control form-control-user-date" name="dt_inicial" id="dt_inicial">
                            <?php echo form_error('dt_inicial', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                        </div>

                        <div class="col-md-2">
                            <label><strong>Data Final</strong></label>
                            <input type="date" class="form-control form-control-user-date" name="dt_final" id="dt_final">
                            <?php echo form_error('dt_final', '<small id="emailHelp" class="form-text text-danger">', '</small>') ?>

                        </div>



                    </div>



                    <p align="center">
                        <button type="submit" class="btn btn-success">Buscar Dados</button>
                    </p>

                </form>



            </div>





        </div>
    </div>
</div>