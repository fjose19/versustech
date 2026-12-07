
    <div class="container-fluid mt-1">
        <div class="text-center">
           <strong style=" font-size: x-large">AÇÕES DO CLIENTES</strong><br>
           <a title="Voltar Menu Anterior" href="<?php echo base_url('clientes'); ?>" class="btn btn-sm btn-warning mb-3"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
        </div>
    </div>


    <div class="container-fluid mt-2">


        <div class="row">


            <div class="col-12 col-lg-6 col-md-6">

                    <!-- Fieldset do cliente -->
                    <fieldset class="cliente-info row g-3 mb-2 justify-content-center">

                        <div class="row cliente-dados">
                            <div class="col-12 col-lg-2 col-md-2 mb-2">
                                <strong>ID:</strong> <span id="cliente-id"><?= $clientes->cliente_id ;?></span>
                            </div>
                            <div class="col-12 col-lg-7 col-md-7  mb-2">
                                <strong>Nome:</strong> <span id="cliente-nome"><?= $clientes->cliente_nome ;?></span>
                            </div>
                            <div class="col-12 col-lg-3 col-md-3 mb-2">
                                <strong>CPF:</strong> <span id="cliente-cpf"><?= $clientes->cliente_cpf_cnpj ;?></span>
                            </div>
                        </div>
                    </fieldset>
                    <br>
            </div>

            <div class="col-12 col-lg-6 col-md-6">

                    <!-- Filtros -->
                    <fieldset id="filtroCompras" class="row g-3 mb-2 text-center">
                        <div class="col-12 col-lg-4 col-md-4 ">
                        <label class="form-label">Data Inicial</label>
                        <input type="date" id="dataInicial" class="form-control form-control-sm" >
                        </div>
                        <div class="col-12 col-lg-4 col-md-4">
                        <label class="form-label">Data Final</label>
                        <input type="date" id="dataFinal" class="form-control form-control-sm" >
                        </div>
                        <div class="col-12 col-lg-4 col-md-4 d-grid">
                        <button type="button" id="btn-buscarDados" class="btn btn-primary btn-sm mt-4" value="<?= $clientes->cliente_id ;?>"><i class="fas fa-search"></i> Buscar</button>
                        </div>
                    </fieldset>

                    
            </div>

        </div>


    </div>


    <div class="container-fluid mt-3">
        <div class="row g-3 justify-content-center">

                    <!-- Azul -->
            <div class="col-lg-3 col-md-4 col-sm-6">
            <fieldset class="dashboard-card bg-azul">
                <div class="dados-info">
                <div><label>Qtde Compras</label> <span id="qtdeCompras">0</span></div>
                <div><label>Total Compras</label> <span id="totalCompras">R$ 0,00</span></div>
                </div>
                <button class="btn btn-light btn-buscar-sm btn-buscar-compras">
                <i class="fas fa-search"></i> Buscar
                </button>
            </fieldset>
            </div>

            <!-- Amarelo -->
            <div class="col-lg-3 col-md-4 col-sm-6">
            <fieldset class="dashboard-card bg-amarelo">
                <div class="dados-info">
                <div><label>Qtde Abertos</label> <span id="qtdeAbertos">0</span></div>
                <div><label>Total Abertos</label> <span id="totalAbertos">R$ 0,00</span></div>
                </div>
                <button class="btn btn-dark btn-buscar-sm btn-buscar-abertos">
                <i class="fas fa-search"></i> Buscar
                </button>
            </fieldset>
            </div>

            <!-- Vermelho -->
            <div class="col-lg-3 col-md-4 col-sm-6">
            <fieldset class="dashboard-card bg-vermelho">
                <div class="dados-info">
                <div><label>Qtde Vencidas</label> <span id="qtdeVencidas">0</span></div>
                <div><label>Total Vencidas</label> <span id="totalVencidas">R$ 0,00</span></div>
                </div>
                <button class="btn btn-light btn-buscar-sm btn-buscar-vencidas">
                <i class="fas fa-search"></i> Buscar
                </button>
            </fieldset>
            </div>

        </div>
    </div>
    
    <div class="container-fluid mt-2">
        <!-- Listagem -->
                    <div class="cardListagem" style="display:none;">
                        <!-- Aqui entra a tabela (desktop) ou cards (mobile) -->
                        <div class="table-responsive">
                        <table id="tblContratos" class="table table-bordered table-striped" style="width:100%;"></table>
                        </div>
                    </div>

    </div>




