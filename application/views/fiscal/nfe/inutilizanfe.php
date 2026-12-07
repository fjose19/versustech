<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <?php if ($message = $this->session->flashdata('sucesso')) : ?>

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


            <?php if ($message = $this->session->flashdata('error')) : ?>

                <div class="row">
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
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Inutilização de Numeração da NFe</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal/nfe'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                <button title="Digitar Nota Fiscal" data-toggle="modal" data-target="#modal-inutilizar-nfe" class="btn btn-sm btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Gerar Inutilização</button>&nbsp;
            </div>


            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaInutilizaNFe">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>Inicial</th>
                            <th>Final</th>
                            <th style="text-align: center;">Emissao</th>
                            <th>Protocolo</th>
                            <th>Justificação</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadostabelaInutilizaNFe">
                        <?php foreach ($dadosInutiliza as $row) : ?>
                            <tr>

                                <td style='width: 20px; text-align: right;' class='inicial' name='inicial[]' value="<?php echo $row->inicial; ?>"><?php echo $row->inicial; ?></td>
                                <td style='width: 20px; text-align: right;' class='final' name='final[]' data-name=" <?php echo $row->final; ?>"><?php echo $row->final; ?></td>
                                <td style='width: 100px; text-align:center' class='dt_emissao' name='dt_emissao[]' value="<?php echo $row->dt_emissao; ?>"><?php echo formata_data_banco_sem_hora($row->dt_emissao); ?></td>
                                <td style='width: 100px;' class='protocolo' name='protocolo[]' value="<?php echo $row->protocolo; ?>"><?php echo $row->protocolo; ?></td>
                                <td style='width: 300px;' class='justificativa' name='justificativa[]' value="<?php echo $row->justificativa; ?>"><?php echo $row->justificativa; ?></td>

                                <td style='width: 5px; text-align: center;'>
                                    <button title='Outros Ações Inutilização NFe' class='btn-danfe-inutiliza-nfe btn btn-sm btn-dark' value="<?php echo $row->protocolo; ?>"><i class="fas fa-keyboard"></i></button>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- modal Inutilizar numeracao NFe  -->
    <div class="modal fade" id="modal-inutilizar-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-open modal-dialog-centered">
            <div class="modal-content">
                <br>
                <p align="Center"><strong style="font-size: x-large">Gerar Inutilização de Numeração da NFe</strong></p>

                <form method="POST" name="frm_inutiliza_nfe" id="frm_inutiliza_nfe" action="<?php echo base_url('fiscal/transmite_inutilizacao_nfe'); ?>">

                    <div class="row ml-2">

                        <div class="col-md-6">
                            <span for="inutiliza-inicial">Num. Inicial</span>
                            <input type="text" class="enter" style="width: 100%;" id="inutiliza-inicial" name="inutiliza-inicial" value="<?php echo set_value('inutiliza-inicial'); ?>">
                        </div>
                        <div class="col-md-5">
                            <span for="inutiliza-final">Num. Final</span>
                            <input type="text" class="enter" style="width: 100%;" id="inutiliza-final" name="inutiliza-final" value="<?php echo set_value('inutiliza-final'); ?>">
                        </div>

                    </div>
                    <div class="row ml-2">
                        <div class="col-md-11">
                            <span for="inutiliza-motivo">Justificativa para a inutilizacao</span>
                            <input type="text" class="enter" style="width: 100%;" id="inutiliza-motivo" name="inutiliza-motivo" value="<?php echo set_value('inutiliza-motivo'); ?>">
                        </div>
                    </div>

                    <center>
                        <br>
                        <button type="submit" id="btn-inutiliza-nfe" class="btn control-user btn-success">Enviar Inutilização</button>
                    </center>
                </form>

                <br>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>



</div>