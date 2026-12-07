
    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">

            <!-- DataTales Example -->
            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <div style="text-align: center; border-bottom: 2px solid #009999;">
                    <strong style=" font-size: x-large">CONTROLE DE VENDAS</strong><br>
                    <strong style=" font-size: larger">Pesquisar Vendas</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('fatura/pesq_venda_balcao'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;

                </div>
            </div>

              
                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96%; text-align: left ">

                    <?php foreach ($total_vendedor as $vendedor_total) : ?>

                        <fieldset class="mt-2 border p-1" style="background-color: #dddde2; overflow-x: hidden;">

                            <div class="row" style="background-color: #278c9b; color: #f8f9fc">
                                <div class="col-md-8" style="background-color: #278c9b; color: #f8f9fc"><i class="fas fa-layer-group"></i>&nbsp;<strong> <?php echo $vendedor_total->nome; ?></strong></div>
                                <div class="col-md-4" style="background-color: #278c9b; color: #f8f9fc; text-align: right">&nbsp;<strong> <?php echo  'R$ ' . $vendedor_total->venda_total; ?></strong></div>
                            </div>


                            <?php

                            // Vendas Geral do vendedor
                            if ((!$num_fat) and (!$dt_inicial) and (!$dt_final)) {

                                $vendas = $this->core_model->get_all('vendas', array(
                                    'vendas.franquia' => $usuario_logado->franquia,
                                    'vendas.filial_id' => $_SESSION['idFilial'],
                                    'vendas.vendedor_id' => $vendedor_total->vendedor_id,
                                ));
                            }

                            // Vendas Geral do vendedor por periodo
                            if ((!$num_fat) and ($dt_inicial) and ($dt_final)) {

                                $vendas = $this->core_model->get_all('vendas', array(
                                    'vendas.franquia' => $usuario_logado->franquia,
                                    'vendas.filial_id' => $_SESSION['idFilial'],
                                    'vendas.vendedor_id' => $vendedor_total->vendedor_id,
                                    'SUBSTR(vendas.dt_venda,1,10) >=' => $dt_inicial,
                                    'SUBSTR(vendas.dt_venda,1,10) <=' => $dt_final,
                                    
                                ));
                            }

                            // Vendas unica 
                            if (($num_fat) and (!$dt_inicial) and (!$dt_final)) {

                                $vendas = $this->core_model->get_all('vendas', array(
                                    'vendas.franquia' => $usuario_logado->franquia,
                                    'vendas.filial_id' => $_SESSION['idFilial'],
                                    'vendas.num_fat' => $num_fat
                                ));
                            }

                            ?>

                            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; ">
                                <table class="dataTable" width="100%" cellspacing="0">
                                    <thead style="background-color: #009999; color: #fffafa">
                                        <tr>
                                            <th style=" width: 40%; height: 20px !important">Cliente</th>
                                            <th style=" width: 10%; height: 20px !important">Fatura</th>
                                            <th style=" width: 5%; height: 20px !important">NFCe</th>
                                            <th style=" width: 5%; height: 20px !important">NFe</th>
                                            <th style=" width: 10%; height: 20px !important">Data</th>
                                            <th style=" width: 10%; height: 20px !important">Total</th>
                                            <th class='text-sm-right, text-center' style="height: 20px !important">Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php


                                        foreach ($vendas as $venda) : ?>


                                            <tr>
                                                <td style=" width: 40%; height: 2%"><strong><?php echo $venda->cliente_nome; ?></strong></td>
                                                <td style=" width: 10%; height: 2%"><strong><?php echo $venda->num_fat; ?></strong></td>
                                                <td style=" width: 5%; height: 2%"><strong><?php echo $venda->num_nfce; ?></strong></td>
                                                <td style=" width: 5%; height: 2%"><strong><?php echo $venda->num_nfe; ?></strong></td>
                                                <td style=" width: 10%; height: 2%"><strong><?php echo formata_data_banco_sem_hora($venda->dt_venda); ?></strong></td>
                                                <td style=" width: 10%; height: 2%; text-align: right;"><strong><?php echo number_format($venda->total_pagar,2); ?></strong></td>
                                                <td class='text-sm-right' style=" width: 30%">
                                                    <a title="Apagar Registro" href="javascript(void)" data-toggle="modal" data-target="#emp-<?php echo $venda->controle; ?>" class="btn btn-sm btn-danger"><i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar</a>
                                                    <a title="Imprimir Fatura" href="javascript(void)" data-toggle="modal" data-target="#imp-<?php echo $venda->controle; ?>" class="btn btn-sm btn-success"><i class="fas fa-print"></i>&nbsp;&nbsp;Imprimir</a>&nbsp;

                                                </td>
                                            </tr>

                                            <!-- modal  Apagar venda-->
                                            <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $venda->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                            <a class="btn btn-danger btn-sm" href="<?php echo base_url('fatura/del_venda/' . $venda->controle); ?>">Sim</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- modal Imprimir Venda-->
                                            <div class="modal fade" style="background-color: darkgray" id="imp-<?php echo $venda->controle; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Imprimir Venda/Faturamento</h5>
                                                            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">

                                                            <div class="row">
                                                                <div class="col-4">
                                                                    <a title="Imprimir Fatura" 
                                                                       style="width: 100%; height:100px" 
                                                                       href="<?php echo base_url('fatura/pdf_venda/' . $venda->num_fat); ?>" 
                                                                       target="_blank" 
                                                                       class="btn btn-success"
                                                                    ><i class="fas fa-2x fa-print"></i><br>Imprimir<br> Pedido</a>
                                                                </div>
                                                                <div class="col-4">
                                                                    <a title="Imprimir Cupom" 
                                                                       style="width: 100%; height:100px" 
                                                                       href="<?php echo base_url('BalcaoV2/pdf_cupom/' . $venda->num_fat); ?>" 
                                                                       target="_blank" 
                                                                       class="btn btn-dark"
                                                                    ><i class="fas fa-2x fa-print"></i><br>Imprimir<br> Cupom</a>
                                                                </div>
                                                                <div class="col-4">
                                                                    <a title="Imprimir NFCe" 
                                                                       style="width: 100%; height:100px" 
                                                                       href="<?php echo base_url('nfce/gerarNfce?venda_id=' . $venda->num_fat); ?>" 
                                                                       target="_blank" class="btn btn-primary"
                                                                    ><i class="fas fa-2x fa-print"></i><br>Imprimir<br> NFCe</a>
                                                                </div>
                                                            </div>
                                                             
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Fechar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endforeach; ?>

                                    </tbody>
                                </table>
                            </div>


                        </fieldset>
                    <?php endforeach; ?>
                </div>

         

    </div>

        