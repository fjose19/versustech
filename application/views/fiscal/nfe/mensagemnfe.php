<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        <!-- Main Content -->
        <div id="content">

            
            <!-- DataTales Example -->
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Gerenciamento de NFe</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                <a title="Digitar Nota Fiscal" href="<?php echo base_url('fiscal/add'); ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i>&nbsp;&nbsp;Gerar NFe</a>&nbsp;
                <a title="Inutilizar Numeracao da NFe" href="<?php echo base_url('fiscal/indexinutilizanfe'); ?>" class="btn btn-sm btn-danger"><i class="fas fa-backspace"></i>&nbsp;&nbsp;Inutilizar Numeração</a>&nbsp;
                <a title="Relatório Nota Fiscal" href="<?php echo base_url('fiscal/add'); ?>" class="btn btn-sm btn-primary"><i class="fas fa-laptop-code"></i>&nbsp;&nbsp;Relatório</a>&nbsp;
                <a title="Mensagens para Nota Fiscal" href="<?php echo base_url('fiscal/mensagemnfe'); ?>" class="btn btn-sm btn-dark"><i class="fas fa-laptop-code"></i>&nbsp;&nbsp;Mensagens</a>&nbsp;<br>
             
            </div>

            <div class="form-group row justify-content-center">

                 <strong style=" font-size: x-large">Mensagens para NFe</strong><br>

                <div class="col-md-12" style="margin-left: -6">

                    <div class="row">
                        <div class="col-md-1">
                            <span> Aliquota
                            <input type="text" class="form-control  form-control-user mt-1" style="color: #000; text-align: center; font-weight: bold;" name="aliquota" id="aliquota">
                            </span>
                        </div>
                        <div class="col-md-9">
                            <span>
                               Mensagem
                               <input type="text" class="form-control  form-control-user mt-1" style="color: #000; font-weight: bold;" name="msg" id="msg">
                            
                            </span>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success centered mt-4" id="btn-gravarmsg"><i class="fas fa-search"></i>&nbsp;&nbsp;Gravar</button>
                        </div>

                    </div>

                </div>


            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaNFeMsg">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>Aliquota</th>
                            <th>Mensagem</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadosTabelaNFeMgs">
                       
                    </tbody>
                </table>
            </div>

            

            
        </div>
    </div>

</div>