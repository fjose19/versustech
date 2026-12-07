<div class="container">




    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Detalhes da Nota Fiscal</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal/nfe'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>
            </div>

            <div class="form-group row">


                <div class="col-md-2">
                    <label><strong>CPF/CNPJ</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="doc_dest" id="doc_dest" style="font-weight: bold; height: auto;" value="<?php echo $dadosNFe->cliente_cpf_cnpj; ?>" readonly="true">
                </div>
                <div class="col-md-5">
                    <label><strong>Cliente Destinatário</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="nome_dest" id="nome_dest" style="font-weight: bold; height: auto;" value="<?php echo $dadosNFe->cliente_nome; ?>" readonly="true">
                </div>
                <div class="col-md-2">
                    <label><strong>Data Emissão</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm mt-0" name="dt_emissao" id="dt_emissao" style="font-weight: bold; text-align: center; height: auto;" value="<?php echo formata_data_banco_sem_hora($dadosNFe->dt_emissao); ?>" readonly="true">
                </div>

                <div class="col-md-2">
                    <label><strong>Valor da NFe</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="vlrNFe" id="vlrNFe" style="font-weight: bold; text-align: center; height: auto;" value="<?php echo $dadosNFe->nfe_valor; ?>" readonly="true">
                </div>

                <div class="col-md-1">
                    <label><strong>cStat</strong></label>
                    <input type="text" class="form-control form-control-user form-control-sm" name="cstat" id="cstat" style="font-weight: bold; text-align: center; height: auto;" value="<?php echo $dadosNFe->nfe_cstat; ?>" readonly="true">
                </div>

            </div>

            <div class="form-group row">

                <div class="col-md-4">

                    <div class="row">

                        <div class="col-md-12">
                            <label><strong>Chave NFe</strong></label>
                            <input 
                                type="text" 
                                class="form-control form-control-user form-control-sm" 
                                name="chave_nfe" 
                                id="chave_nfe" 
                                style="font-weight: bold; height: auto;" 
                                value="<?php echo $dadosNFe->chave; ?>" 
                                readonly="true"
                            >
                        </div>


                        <div class="col-md-12">
                            <label><strong>Protocolo da NFe</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="protocolo_nfe" id="protocolo_nfe" style="font-weight: bold; height: auto;" value="<?php echo $dadosNFe->protocolo ?>" readonly="true">

                        </div>

                        <div class="col-md-6">
                            <label><strong>Finalidade</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="finalidade_nfe" id="finalidade_nfe" style="font-weight: bold; height: auto;" value="<?php echo  ucfirst($dadosNFe->nfe_finalidade) ?>" readonly="true">


                        </div>
                        <div class="col-md-6">
                            <label><strong>Tipo da NFe</strong></label>
                            <input type="text" class="form-control form-control-user form-control-sm" name="tipo_nfe" id="tipo_nfe" style="font-weight: bold; height: auto;" value="<?php echo  ucfirst($dadosNFe->nfe_tipo) ?>" readonly="true">


                        </div>


                    </div>

                </div>
                <div class="col-md-8">

                    <div id="painelerros" class="col-md-12">

                        <?php

                        echo '<h3>Retornos de errros da SEFAZ</h3>';
                        echo '<hr>';
                        echo '<pre>';



                        if (isset($dadosNFe->RetornoSefaz)) {
                            if (isset($dadosNFe->RetornoSefaz->retAutoriza)) {
                                print_r($dadosNFe->RetornoSefaz->retAutoriza);
                            } else {
                                
                                if($dadosNFe->RetornoSefaz->signNFe->tem_erro == '1'){
                                  print_r($dadosNFe->RetornoSefaz->signNFe);    
                                } else {
                                    print_r($dadosNFe->RetornoSefaz);
                                }
                                
                                
                            }
                        }

                        ?>

                    </div>


                    <div id="painelcontroles" class="col-md-12">
                        <fieldset class="mt-2 border col-md-12">
                            <legend class="font-small"><strong>Opções de Controle</strong></legend>
                            <div class="form-group row">


                                <div class="col-md-3">
                                    <button type="button" id="consultar-nfe-sefaz" title='Consultar na Sefaz o Estado da NFe' class="btn btn-light btn-lg float-left btn-menu-nfe"><i class="fas fa-2x fa-search"></i><br><strong style="margin-top: 5%">Consultar</strong></button>
                                </div>

                                <div class="col-md-3">
                                    <button type="button" id="cancelar-nfe-sefaz" title='Cancelar na Sefaz a NFe' class="btn btn-light btn-lg float-left btn-menu-nfe"><i class="fas fa-2x fa-backspace"></i><br><strong style="margin-top: 5%">Cancelar</strong></button>
                                </div>

                                <div class="col-md-3">
                                    <button type="button" id="imprimir-danfe-nfe" title='Imprimir o Danfe da NFe' class="btn btn-light btn-lg float-left btn-menu-nfe"><i class="fas fa-2x fa-print"></i><br><strong style="margin-top: 5%">Imprimir</strong></button>
                                </div>

                                <div class="col-md-3">
                                    <button type="button" id="cartacorrecao-nfe" title='Gerar Carta de Correção da NFe' class="btn btn-light btn-lg float-left btn-menu-nfe"><i class="far fa-2x fa-edit"></i><br><strong style="margin-top: 5%">Carta Correção</strong></button>
                                </div>


                            </div>
                            <div class="form-group row">


                                
                                <div class="col-md-3">
                                    <button 
                                        type="button" 
                                        id="download-nfe" 
                                        value="<?php echo $dadosNFe->chave; ?>"
                                        title='Download do XML da NFe' 
                                        class="btn btn-light btn-lg float-left  btn-menu-nfe"
                                        ><i class="fas fa-2x fa-download"></i><br><strong style="margin-top: 5%">Download XML</strong></button>
                                </div>



                            </div>
                        </fieldset>
                    </div>



                </div>
            </div>

        </div>
    </div>


    <!-- modal Consulta NFe  -->
    <div class="modal fade" id="modal-consulta-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <br>
                <p align="Center"><strong style="font-size: x-large">Situacao da NFe na Sefaz</strong></p>

                <div id="stat-nfe">

                    <center>
                        <span>Aguarde! Os dados serão solicitados junto a Sefaz do seu estado...</span>
                    </center>

                </div>

                <br>

                <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                    <table width="100%" cellspacing="0" id="tabela-consulta-nfe">
                        <thead style="background-color: #009999; color: #fffafa">
                            <tr>
                                <th>CStat</th>
                                <th>Data Evento</th>
                                <th>Protocolo</th>
                                <th>Motivo</th>
                            </tr>
                        </thead>

                        <tbody id="dados-tabela-consulta-nfe">

                        </tbody>
                    </table>
                </div>



                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>


    <!-- modal Cancelamento NFe  -->
    <div class="modal fade" id="modal-cancela-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <br>
                <p align="Center"><strong style="font-size: x-large">Cancelamento de NFe</strong></p>

                <div class="row">
                    <div class="col-md-12">

                        <fieldset style="border-top: 1px solid #009999">
                            <legend class="font-small"><i class="fas fa-stamp"></i>&nbsp;<strong>Regras para o Cacenlamento de Notas:</strong></i></legend>

                            <ul>
                                <li><span>NF-e autorizada, o usuário deve utilizar a inutilização de numeração se a NF-e não estiver autorizada;</span></li>
                                <li><span>NF-e autorizada em até 24 horas, o prazo máximo é de até 2 horas em MT;</span></li>
                                <li><span>Possuir o número do protocolo de autorização de uso;</span></li>
                                <li><span>A mercadoria não pode ter circulado;</span></li>
                                <li><span>A NF-e não pode ter registro de passagem na fiscalização de trânsito;</span></li>
                                <li><span>A NF-e não pode ter a confirmação de recebimento;</span></li>
                            </ul>

                        </fieldset>

                    </div>
                </div>
                <div class="row ml-2">

                    <div class="col-md-4">
                        <span for="cancela-nprot">Protocolo NFe</span>
                        <input type="text" class="enter" style="width: 100%;" id="cancela-nprot" name="cancela_nprot" value="<?php echo set_value('cancela-nprot'); ?>">
                    </div>
                    <div class="col-md-7">
                        <span for="cancela-chave">Chave de Acesso da NFe</span>
                        <input type="text" class="enter" style="width: 100%;" id="cancela-chave" name="cancela_chave" value="<?php echo set_value('cancela-chave'); ?>">
                    </div>




                </div>
                <div class="row ml-2">
                    <div class="col-md-11">
                        <span for="cancela-motivo">Justificativa para o Cancelamento</span>
                        <input type="text" class="enter" style="width: 100%;" id="cancela-motivo" name="cancela_motivo" value="<?php echo set_value('cancela-motivo'); ?>">
                    </div>
                </div>





                <center>
                    <br>
                    <button type="button" id="btn-cancela-nfe" class="btn control-user btn-success">Enviar Cancelamento</button>
                </center>


                <br>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>


    <!-- modal Carta Correcao NFe  -->
    <div class="modal fade" id="modal-cartacorrecao-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <br>
                <p align="Center"><strong style="font-size: x-large">Carta Correcao NFe</strong></p>

                <div class="row">
                    <div class="col-md-12">

                        <fieldset style="border-top: 1px solid #009999" class="p-3">
                            <legend class="font-small"><i class="fas fa-stamp"></i>&nbsp;<strong>Regras para o Emissão Carta Correção de Notas:</strong></i></legend>

                            <blockquote>
                                <p dir="auto"><em>§ 1o-A Fica permitida a utilização de carta de correção, para regularização de erro ocorrido na emissão de documento fiscal, desde que o erro não esteja relacionado com:</em></p>
                            </blockquote>
                            <blockquote>
                                <p dir="auto"><em>I - as variáveis que determinam o valor do imposto tais como: base de cálculo, alíquota, diferença de preço, quantidade, valor da operação ou da prestação;</em></p>
                            </blockquote>
                            <blockquote>
                                <p dir="auto"><em>II - a correção de dados cadastrais que implique mudança do remetente ou do destinatário;</em></p>
                            </blockquote>
                            <blockquote>
                                <p dir="auto"><em>III - a data de emissão ou de saída.”</em></p>
                            </blockquote>
                        </fieldset>

                    </div>
                </div>
                <div class="row ml-2">

                    <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; width: 96% ; margin-bottom: 2%;">
                        <table width="100%" cellspacing="0" id="tabelaCartaCorrecaoNFe">
                            <thead style="background-color: #009999; color: #fffafa">
                                <tr>
                                    <th>Numero</th>
                                    <th style="text-align: center;">Emissao</th>
                                    <th>Protocolo</th>
                                    <th class='text-sm-right, text-center'>Ações</th>
                                </tr>
                            </thead>

                            <tbody id="dadosTabelaCartaCorrecaoNFe">

                                <?php foreach ($carta_correcao as $Cce) : ?>
                                    <tr class="linhaCce">
                                        
                                        <td style='width: 5px; text-align: right; color:red' class='cce_sequencial' name='sequencial[]' value="<?php echo $Cce->sequencial; ?>"><?php echo $Cce->sequencial; ?></td>
                                        <td style='width: 100px; color:red; text-align: center;' class='cce_dt_emissao' name='cce_dt_emissao[]' value="<?php echo $Cce->dt_emissao; ?>"><?php echo formata_data_banco_sem_hora($Cce->dt_emissao); ?></td>
                                        <td style='width: 250px; color:red;' class='cce_protocolo' name='cce_protocolo[]' value="<?php echo $Cce->protocolo; ?>"><?php echo $Cce->protocolo; ?></td>

                                        <td style='width: 5px; text-align: center;'>
                                            <button title='Outros Ações Carta Correção' class='btn-outros-cce btn btn-sm btn-dark' value="<?php echo $Cce->protocolo; ?>"><i class="fas fa-keyboard"></i></button>
                                        </td>

                                    </tr>


                                <?php endforeach; ?>



                            </tbody>
                        </table>
                    </div>


                    <div class="col-md-3">
                        <span for="cce-numero">Nº da Carta</span>
                        <input type="text" class="enter" style="width: 100%; text-align: center;" id="cce-numero" name="cce_numero" value="<?php echo $idCce ;?>">
                    </div>
                    <div class="col-md-5">
                        <center>
                            <button type="button" id="btn-cartacorrecao-nfe" class="btn control-user btn-success mt-2" value="<?php echo $dadosNFe->chave; ?>">Enviar Carta Correção</button>
                        </center>
                    </div>

                </div>
                <div class="row ml-2">
                    <div class="col-md-11">
                        <span for="cce-motivo">Correção</span>
                        <textarea class="col-md-12" rows="5" id="cce-motivo" name="cce_motivo"><?php echo set_value('cancela-motivo'); ?></textarea>
                    </div>
                </div>







                <br>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

    <!-- modal download NFe  -->
    <div class="modal fade" id="modal-download-nfe" tabindex="-1" aria-width aria-labelledby="addmodal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <br>
                <p align="Center"><strong style="font-size: x-large">Download XML da NFe</strong></p>

                <div class="row">
                    <div class="col-md-12">

                        <fieldset style="border-top: 1px solid #009999" class="p-3">
                            <legend class="font-small"><i class="fas fa-stamp"></i>&nbsp;<strong>Regras para o Emissão Carta Correção de Notas:</strong></i></legend>

                            <div id="downloadNFE">



                            </div>


                        </fieldset>

                    </div>
                </div>
             >

                <br>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                </div>
            </div>
        </div>
    </div>

</div>