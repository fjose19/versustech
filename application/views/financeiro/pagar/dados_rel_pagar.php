<div class="container" style="margin-top:15%">
    <div class="card shadow mb-1" style="align-items: center; justify-content: center; margin-top: 2%">
        <div class="card-header py-3" style="border-bottom: 2px solid #009999; text-align: center">
            <strong style="font-size: x-large">FINANCEIRO - CONTAS A PAGAR</strong><br>
            <strong style="font-size: 15px">Relatório de Contas a Pagar</strong><br>
            <a title="Voltar Menu Anterior" href="<?php echo base_url('pagar'); ?>" class="btn btn-sm btn-warning">
                <i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior
            </a>&nbsp;
        </div>    

        <div class="card-header py-3" style="border-bottom: 2px solid #009999;"> 
            <a title='Fonte Pagadora' href="<?php echo base_url('Fontepagadora'); ?>" class="btn btn-lg btn-success float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%">
                <i class="far fa-plus-square"></i><br><strong>Fonte Pagadora</strong>
            </a>
            <a title='Lançar Conta a Pagar' href="<?php echo base_url('Pagar/Add'); ?>" class="btn btn-lg btn-danger float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%">
                <i class="far fa-minus-square"></i><br><strong>Lançar Conta</strong>
            </a>
            <a title='Pesquisar Contas a Pagar' href="<?php echo base_url('Pagar/dados_baixar') ?>" class="btn btn-lg btn-primary float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%">
                <i class="fas fa-folder-minus"></i><br><strong>Baixar Contas</strong>
            </a>
            <a title='Relatório Contas a Pagar' href="<?php echo base_url('pagar/rel_pagar') ?>" class="btn btn-dark btn-lg float-left ml-3" style="height: 100px; width: 200px; text-align: center; margin-top: 2%">
                <i class="fas fa-print"></i><br><strong>Relatório</strong>
            </a>  
        </div>
    </div>

    <div class="card shadow p-2" style="text-align:center">
        <h3><strong style="color: blue">Relatório de Contas a Pagar</strong></h3>
        <h5 style="color: blue">
            <strong><?php echo formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final); ?></strong>
        </h5>
        <h5>
            <strong style="color:red">
                <?php echo 'R$ ' . number_format($total[0]->valor, 2, ",", "."); ?>
            </strong>
        </h5>
    </div>

    <?php foreach($resumo_pagador as $pagador): ?>
        <fieldset class="mt-2 border p-1" style="background-color: #dddde2; overflow-x: hidden;">
            <div class="row" style="background-color: #278c9b; color: #f8f9fc">
                <div class="col-md-8">
                    <i class="fas fa-layer-group"></i>&nbsp;<strong><?php echo $pagador->fonte_pagador; ?></strong>
                </div>
                <div class="col-md-4" style="text-align: right">
                    <strong>R$ <?php echo number_format($pagador->valor, 2, ",", "."); ?></strong>
                </div>
            </div> 

            <?php 
                $situacao   = $this->input->post('situacao');
                $fornecedor = $this->input->post('fornecedor');
                $dtInicial  = $this->input->post('dt_inicial');
                $dtFinal    = $this->input->post('dt_final');
                $periodo    = $this->input->post('periodo');

                $aCondicao = [
                    'controle_pagar.franquia' => $_SESSION['franquia'],
                    'controle_pagar.filial_id' => $_SESSION['idFilial'],
                    'controle_pagar.fonte_pagadora_id' => $pagador->fonte_pagadora_id
                ];

                if ($fornecedor > '0') $aCondicao['controle_pagar.fornecedor_controle'] = $fornecedor;
                if ($situacao == '1') $aCondicao['situacao'] = '1';
                if ($situacao == '2') $aCondicao['situacao'] = '2';
                if ($dtInicial != '') $aCondicao["SUBSTR(controle_pagar.$periodo,1,10) >="] = $dtInicial;
                if ($dtFinal != '') $aCondicao["SUBSTR(controle_pagar.$periodo,1,10) <="] = $dtFinal;

                $contas = $this->Pagar_model->rel_cta_pagar($aCondicao);
            ?>

            <table width="100%" style="font-weight:bold" id="tblCtaPagar">
                <thead>
                    <tr>
                        <td style="color:black">#</td>
                        <td style="color:black">Doc.</td>
                        <td style="color:black">Valor</td>
                        <td style="color:black">Vencimento</td>
                        <td style="color:black">Fornecedor</td>
                        <td style="color:black; text-align:center">Ações</td>
                    </tr>
                </thead>
                <tbody id="d-tblCtaPagar">
                    <?php foreach ($contas as $conta): ?>
                        <tr>
                            <td style="width:5%"><?php echo $conta->controle; ?></td>
                            <td style="width:5%"><?php echo $conta->numero_conta; ?></td>
                            <td style="text-align:right; width:10%"><?php echo number_format($conta->valor, 2); ?></td>
                            <td style="text-align:center; width:10%"><?php echo formata_data_banco_sem_hora($conta->dt_vcto); ?></td>
                            <td style="width:45%"><?php echo $conta->fornecedor_razao; ?></td>
                            <td style="width:25%">
                                <a title="Apagar Registro" href="javascript:void(0)" data-toggle="modal" data-target="#emp-<?php echo $conta->controle; ?>" class="btn btn-sm btn-danger">
                                    <i class="fas fa-minus-circle"></i>&nbsp;&nbsp;Apagar
                                </a>
                                <a title="Alterar Registro" href="<?php echo base_url('pagar/edit/' . $conta->controle); ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Editar
                                </a>
                                <button title="Baixar Conta" class="btn btn-sm btn-success btn-baixar-cta-pagar" value="<?php echo $conta->controle; ?>">
                                    <i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Baixar Conta
                                </button>
                            </td>
                        </tr>



                                        
                                        
                                        
                                                <!-- modal  Apagar cliente-->
                                                <div class="modal fade" style="background-color: darkgray" id="emp-<?php echo $conta->controle; ?>"  tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                                <a class="btn btn-danger btn-sm" href="<?php echo base_url('pagar/del/' . $conta->controle); ?>">Sim</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                        
                                                <!-- fim modal Apagar -->

                                                <!-- modal Baixar Contas -->

    


                                                <!-- Fim modal Baixar contas>




                    <?php endforeach; ?>
                </tbody>
            </table>
        </fieldset>
    <?php endforeach; ?>
</div>
