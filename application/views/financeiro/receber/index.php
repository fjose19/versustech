<div class="container">


    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">



            <!-- DataTales Example -->
            <div style="align-items: center; justify-content: center; align-content: center; margin-top: 15%;">
                <div style="text-align: center; border-bottom: 2px solid #009999; margin-bottom: 2%">
                    <strong style=" font-size: x-large">CONTROLE CONTAS A RECEBER</strong><br>
                    <a title="Voltar Menu Anterior" href="<?php echo base_url('cpr'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                    <a type="button" href="javascript(void)"  data-toggle="modal" data-target="#rel-cliente" class="btn btn-sm btn-outline-dark mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Relatório</a>&nbsp;
                    <a type="button" href="<?= base_url('receber')?>"  class="btn btn-sm btn-info mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Listagem</a>
                   
                </div>
            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; ">
                <table class="dataTable" width="100%" cellspacing="0">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th style=" width: 5%; height: 20px !important">#</th>
                            <th style=" width: 15%; height: 20px !important">CPF/CNPJ</th>
                            <th style=" width: 30%; height: 20px !important">Nome do Cliente</th>
                            <th style=" width: 12%; height: 20px !important">Fone</th>
                            <th style=" width: 5%; height: 20px !important">UF</th>
                            <th style=" width: 10%; height: 20px !important">Cidade</th>
                            <th style=" width: 10%; height: 20px !important">Bairro</th>
                            <th class='text-sm-right, text-center' style="height: 10% !important">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($clientes as $row) : ?>
                            <tr>
                                <td style=" width: 5%; height: 2% !important"><?php echo $row->cliente_id; ?></td>
                                <td style=" width: 10%; height: 2% !important"><?php echo $row->cliente_cpf_cnpj; ?></td>
                                <td style=" width: 30%; height: 2% !important"><?php echo $row->cliente_nome; ?></td>
                                <td style=" width: 12%; height: 2% !important"><?php echo $row->cliente_fone; ?></td>
                                <td style=" width: 5%; height: 2% !important"><?php echo strtoupper($row->cliente_uf); ?></td>
                                <td style=" width: 10%; height: 2% !important"><?php echo strtoupper($row->cliente_xmunicipio); ?></td>
                                <td style=" width: 15%; height: 2% !important"><?php echo strtoupper($row->cliente_bairro); ?></td>
                                <td class='text-sm-right' style=" width: 15%">
                                    <a title="Outros Opções" href="<?php echo base_url('receber/acoes?cliente_id='.$row->cliente_id)?>" class="btn btn-sm btn-dark"><i class="fas fa-keyboard"></i>&nbsp;</a>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>


        </div>
    </div>

      <!-- modal pesquisa cliente   -->
      <div class="modal fade" id="rel-cliente" tabindex="-1" aria-width aria-labelledby="exampleModalLabel" aria-hidden="true"> 
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="text-align: center; overflow-x: hidden">
                            <BR>
                            <h5><strong>Relatório de Clientes Cadastrados</strong>
                                <div class="table-responsive mt-2" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%; text-align: left; overflow: hidden; ">

                                    <form class="user" method="POST" action="<?php echo base_url('clientes/pdf_rel_clientes'); ?>" name="form_add" target="_blank" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96%">

                                        <div class="form-group row" style="text-align: center">
                                            
                                            <div class="col-md-3">
                                                <label><strong>Filtro</strong></label>
                                                <select class="custom-select" name="tipo_rel" style="font-weight: bold">
                                                    <option value="uf"><strong>UF</strong></option>
                                                <option value="municipio"><strong>Cidade</strong></option>
                                                    <option value="nascimento"><strong>Aniversário</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label><strong>UF</strong></label>
                                                <input type="text" class="form-control form-control-user mt-0" style="font-weight: bold" name="uf" id="uf">
                                            </div>
                                            <div class="col-md-0">
                                                
                                                <br>
                                                <button type="button" class="btn btn-sm btn-primary mt-2" name="btn-buscar" id="btn-buscar">...</button>
                                            </div>

                                            
                                            <div class="col-md-6">
                                                <label ><strong>Cidade</strong></label>
                                                <select class="custom-select" id="municipio" name="municipio" style="font-weight: bold">
                                                    
                                                </select>                                               

                                            </div>

                                            
                                        </div>

                                        <div class="form-group row" style="text-align: center">
                                            <div class="col-md-5">
                                                <label><strong>Ordenar</strong></label>
                                                <select class="custom-select" name="ordenar" style="font-weight: bold">
                                                    <option value="1"><strong>Código</strong></option>
                                                    <option value="2"><strong>Alfabetico</strong></option>
                                                </select>                                               
                                            </div>
                                            
                                            <div class="col-md-7">
                                                <p align="center"> 
                                                    <button type="submit" class="btn btn-success btn-lg">&nbsp;&nbsp;Buscar Dados&nbsp;&nbsp;</button>
                                                </p>
        
                                            </div>    
                                        </div>
                                        
                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                                </div>
                        </div>
                    </div>
                </div>


</div>