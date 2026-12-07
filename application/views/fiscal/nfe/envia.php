

<div class="container">

    <div style=" width: 100%; margin-top: 15%; margin-left: 0%; ">
        
            <!-- DataTales Example -->
            <div class="card-header py-3" style="text-align: center; border-bottom: 2px solid #009999;">
                <strong style=" font-size: x-large">Gerar Nota Fiscal</strong><br>
                <a title="Voltar Menu Anterior" href="<?php echo base_url('fiscal'); ?>" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;
            </div>
            <br>



                <select id="certificateSelect"></select><br><br>
                <button id="readCertButton" type="button">Read Cert</button>
                <button id="signDataButton" type="button">Sign Data</button>
                <button id="signHashButton" type="button">Sign Hash</button>
                <div style="font-family: monospace;" id="logPanel"></div>
                
        </div>
        </div>
        