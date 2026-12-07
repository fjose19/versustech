


<div class="row justify-content-center" style="margin-top:1%">
    <div class="col-12 formulario" >

        <div class="container-lg p-2"> 

           <div class="row">
                <div class="col-12">
                    <div class="card-header py-3" style="text-align: center;">
                        <strong style="font-size: x-large">CONTROLE DE PRODUTOS e ESTOQUE</strong><br>
                        <a title="Voltar Menu Anterior" href="<?php echo base_url('produtos'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
                        <a title='Cadastrar Produtos' href="<?php echo base_url('produtos/add'); ?>" class="btn btn-sm btn-success" data-whatever="@getbootstrap"><i class="far fa-plus-square"></i>&nbsp;<strong>Cadastrar Novo</strong></a>
                    </div>
                </div>   
            </div>

            <div class="form-group row justify-content-center" style="margin-top:1%">

                <div class="col-md-4 justify-content-center">

                    <input type="radio" class="btn-check" name="options-base" id="pesqGeral" value="pesqGeral" autocomplete="off" checked>
                    <label class="btn" for="pesqGeral">Geral</label>

                    <input type="radio" class="btn-check" name="options-base" id="pesqID" value="pesqID" autocomplete="off">
                    <label class="btn" for="pesqID">Código</label>

                    <input type="radio" class="btn-check" name="options-base" id="pesqEan" value="pesqEan" autocomplete="off">
                    <label class="btn" for="pesqEan">Ean</label>

                    <input type="radio" class="btn-check" name="options-base" id="pesqNome" value="pesqNome" autocomplete="off">
                    <label class="btn" for="pesqNome">Nome</label>
                    
                    <input type="radio" class="btn-check" name="options-base" id="pesqFornecedor" value="pesqFornecedor" autocomplete="off">
                    <label class="btn" for="pesqFornecedor">Fornecedor</label>

                </div>
                <div class="col-md-8 " >

                    <div class="row justify-content-center" >
                        <div class="col-md-10">
                            <input 
                               type="text" 
                               class="form-control  form-control-user mt-1" 
                               style="color: #000; text-align: center; font-weight: bold;" 
                               name="dados_pesquisa" 
                               id="dados_pesquisa"
                            >
                        </div>
                   
                        <div class="col-md-2" >
                      
                            <button 
                               type="button" 
                               class="btn btn-success centered mt-1" 
                               id="btn-buscar-prod"
                            ><i class="fas fa-search"></i>&nbsp;&nbsp;Buscar
                            </button>
                        </div>

                    </div>

                </div>


            </div>

            <div class="table-responsive" style="margin-left: 2%; margin-right: 2%; margin-top: 2%; width: 96% ">
                <table class="dataTable" width="100%" cellspacing="0" id="tabelaProdutos">
                    <thead style="background-color: #009999; color: #fffafa">
                        <tr>
                            <th>#</th>
                            <th>Ean</th>
                            <th>Descrição</th>
                            <th>Qtde</th>
                            <th>Varejo</th>
                            <th>Atacado</th>
                            <th class='text-sm-right, text-center'>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="dadosTabelaProdutos">


                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
 