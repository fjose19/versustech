<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class BalcaoV2 extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }
        
        $this->load->model('vendas_model');
        $this->load->model('Caixa_model');


        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }
/*
        if($_SESSION['perfilUser'] === 1){

            if ($_SESSION['dispositivo'] == 'mobile') {
                 redirect('BalcaoV2/imobile');
            } else {
                redirect('BalcaoV2');
            }
        }
*/
    }
    
    public function index (){
        
        
        $data = array(
            'titulo' => 'Fatura',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $_SESSION['idFilial'], 'franquia' => $_SESSION['franquia']) ),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                
                
            ),
            'scripts' => array(
              'vendor/datatables/jquery.dataTables.min.js',
              'vendor/datatables/dataTables.bootstrap4.min.js',
              'vendor/datatables/app.js',
              'vendor/mask/jquery.mask.min.js',
              'vendor/mask/app.js',
              'js/demo/datatables-demo.js',  
              'vendor/sweetalert2/sweetalert2.js',
              'js/vbalcao2.js',
              'js/clientes.js',
              'js/endereco.js',
              'js/modaladd.js'
            ),
             
            
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
            
        $data['vendedores'] = $this->core_model->get_all('vendedores',array('franquia'=> $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $data['clientes'] = $this->core_model->get_all_order('clientes',array('franquia'=>$_SESSION['franquia']),'cliente_nome');
        $data['custos'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$_SESSION['franquia']),'codigo');
        $data['canalvendas'] = $this->core_model->get_all_order('vendas_canal',array('franquia'=>$_SESSION['franquia']),'descr_canal');


        if($_SESSION['franquia'] == 'LIDER' || $_SESSION['franquia'] == 'DAMIAO' || $_SESSION['franquia'] == 'XAVIER' ){
            if($_SESSION['franquia'] == 'LIDER' ){
                $data['logo'] = base_url('public/img/logos/liderconstrucao.jpg');
            }
            if($_SESSION['franquia'] == 'DAMIAO' ){
                $data['logo'] = base_url('public/img/logos/damiao.jpeg');
            }
            if($_SESSION['franquia'] == 'XAVIER' ){
                $data['logo'] = base_url('public/img/logos/xavier.png');
            }
        } else {
            $data['logo'] = base_url('public/img/index/versus_200x100.fw.png');
        }

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/balcao/bindex');
        $this->load->view('layout/movimentos/footer');         
           
    }

    public function imobile (){
        
        
        $data = array(
            'titulo' => 'Fatura',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $_SESSION['idFilial'], 'franquia' => $_SESSION['franquia']) ),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/balcao.css',
                'css/ean.css'                
            ),
            'scripts' => array(
              'vendor/datatables/jquery.dataTables.min.js',
              'vendor/datatables/dataTables.bootstrap4.min.js',
              'vendor/datatables/app.js',
              'vendor/mask/jquery.mask.min.js',
              'vendor/mask/app.js',
              'js/demo/datatables-demo.js',  
              'vendor/sweetalert2/sweetalert2.js',
              'js/vimobile.js',
              'js/clientes-imobile.js',
              'js/endereco.js',
              'js/modaladd.js',
            ),
            
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
            
        $data['vendedores'] = $this->core_model->get_all('vendedores',array('franquia'=> $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $data['clientes'] = $this->core_model->get_all_order('clientes',array('franquia'=>$_SESSION['franquia']),'cliente_nome');
        $data['custos'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$_SESSION['franquia']),'codigo');
        $data['canalvendas'] = $this->core_model->get_all_order('vendas_canal',array('franquia'=>$_SESSION['franquia']),'descr_canal');
        

        if($_SESSION['franquia'] == 'LIDER' || $_SESSION['franquia'] == 'DAMIAO' || $_SESSION['franquia'] == 'XAVIER' || $_SESSION['franquia'] == 'NOSSOLAR' ){
            if($_SESSION['franquia'] == 'LIDER' ){
                $data['logo'] = base_url('public/img/logos/liderconstrucao.jpg');
            }
            if($_SESSION['franquia'] == 'DAMIAO' ){
                $data['logo'] = base_url('public/img/logos/damiao.jpeg');
            }
            if($_SESSION['franquia'] == 'XAVIER' ){
                $data['logo'] = base_url('public/img/logos/xavier.png');
            }
            if($_SESSION['franquia'] == 'NOSSOLAR' ){
                $data['logo'] = base_url('public/img/logos/academia.jpeg');
            }
        } else {
            $data['logo'] = base_url('public/img/index/versus_200x100.fw.png');
        }

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/balcao/imobile');
        $this->load->view('layout/movimentos/footer');         
           
    }
    

  
    public function pdf_venda($venda_id = NULL) {
        if (!$venda_id || !$this->core_model->get_by_id('vendas', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'num_fat' => $venda_id))) {
            $this->session->set_flashdata('error', 'Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
            $venda = $this->vendas_model->get_by_id(array('vendas.franquia' => $_SESSION['franquia'], 'vendas.filial_id' => $_SESSION['idFilial'], 'vendas.num_fat' => $venda_id));
            $cliente = $this->core_model->get_by_id('clientes', array('franquia' => $_SESSION['franquia'], 'cliente_id' => $venda->cliente_id));
            $produtos_venda = $this->vendas_model->get_all_produtos(array('vendas_produtos.franquia' => $_SESSION['franquia'], 'vendas_produtos.filial_id' => $_SESSION['idFilial'], 'vendas_produtos.venda_id' => $venda_id));
            $duplicatas = $this->core_model->get_all_order('controle_receber', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'num_fat' => $venda_id), 'dt_vcto');
            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;
            $file_name = 'Fatura_' . $venda_id;

            
            if(
                $_SESSION['franquia'] == 'LIDER' || 
                $_SESSION['franquia'] == 'DAMIAO' || 
                $_SESSION['franquia'] == 'XAVIER' ||
                $_SESSION['franquia'] == 'ELETROMOVEIS' ||
                $_SESSION['franquia'] == 'REGIANE' 
            ){
                if($_SESSION['franquia'] == 'LIDER' ){
                    $logo = base_url('public/img/logos/liderconstrucao.jpg');
                }
                if($_SESSION['franquia'] == 'DAMIAO' ){
                    $logo = base_url('public/img/logos/damiao.jpeg');
                }
                if($_SESSION['franquia'] == 'XAVIER' ){
                    $logo = base_url('public/img/logos/xavier.png');
                }
                if($_SESSION['franquia'] == 'REGIANE' ){
                    $logo = base_url('public/img/empresa/regiane.jpeg');
                }
                if($_SESSION['franquia'] == 'ELETROMOVEIS' ){
                    $logo = base_url('public/img/empresa/eletromoveis.jpeg');
                }

            } else {
                $logo = base_url('public/img/index/versus_200x100.fw.png');
            }



            $html = '<html><head><style>
                body { font-family: sans-serif; color: #333; margin-top:-25px }
                table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                th, td { border: 1px solid #000; padding: 5px; vertical-align: top; }
                .no-border td { border: none; padding: 2px; }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .header-info { font-size: 12px; }
                .items-table { font-size: 11px; }
            </style></head><body>';

            // Cabeçalho Filial e Fatura
            $html .= '<table><tr>';
            $html .= '<td style="width:10%; border-right: none !important;"  class="header-info">
                         <img src="'.$logo.'" style="width:150px; height:100px">       
                      </td>';
            $html .= '<td style="width:50%; border-left: none !important;"  class="header-info">
                        <strong>' . $filial->filial_razao_social . '</strong><br/>
                        CNPJ: ' . $filial->filial_cnpj . ' | IE: ' . $filial->filial_ie . '<br/>
                        Fone: ' . $filial->filial_telefone_movel . ' / ' . $filial->filial_telefone_fixo . '<br/>
                        End: ' . $filial->filial_endereco . ', ' . $filial->filial_bairro . ' - ' . $filial->filial_cidade . '/' . $filial->filial_estado . '
                    </td>';
            $html .= '<td style="width:40%" class="header-info">
                        <strong>Fat. nº ' . $venda->num_fat . '</strong><br/>
                        <strong>Data: ' . formata_data_banco_sem_hora($venda->dt_venda) . ' '. $venda->horario .'</strong><br/>
                        <strong>Vend.: ' . $venda->nome . '</strong>
                    </td>';
            $html .= '</tr></table>';

            // Dados do Cliente
            $html .= '<table><tr><td class="text-center" style="font-size:12px;">';
            if ($cliente) {
                $html .= '<strong>Cliente: ' . $cliente->cliente_id . ' - ' . $cliente->cliente_nome . '</strong><br/>';
                $html .= 'CPF/CNPJ: ' . $cliente->cliente_cpf_cnpj . ' | RG: ' . $cliente->cliente_rg_ie . ' | Fone: ' . $cliente->cliente_fone . '<br/>';
                $html .= 'End: ' . $cliente->cliente_endereco . ', ' . $cliente->cliente_bairro . ' - ' . $cliente->cliente_xmunicipio . '/' . $cliente->cliente_uf;
            } else {
                $html .= '<strong>Cliente: ' . $venda->cliente_nome . '</strong><br/>';
                $html .= 'CPF/CNPJ: ' . $venda->cliente_cpf_cnpj . ' | Fone: (Consumidor Final)';
            }
            $html .= '</td></tr></table>';

            // Financeiro e Totais (Lado a Lado)
            $html .= '<table><tr>';
            // Coluna Financeira (Esquerda)
            $html .= '<td style="width:50%; border:1px solid #000; font-size:11px;">
                        <table class="no-border p-2">
                            <tr>
                                <td colspan="2" style="text-align:center">
                               
                                    <table>
                                        <tr style="background-color: #eee;">
                                            <td style="text-align:center">Meios de Pagamento</td>
                                        </tr>
                                    </table>
                            
                                </td>
                            </tr>
                            

                            <tr>
                            
                                <td  colspan="2" style="padding:2px">
                                   <table style="border: 1px solid">
                                      <tr>
                                        <td>Dinheiro</td>
                                        <td>Cartão</td>
                                        <td>Pix</td>
                                      </tr>
                                      <tr>
                                        <td>R$ ' . number_format($venda->dinheiro, 2, ',', '.') . '</td>
                                        <td>R$ ' . number_format($venda->cartao, 2, ',', '.') . '</td>
                                        <td>R$ ' . number_format($venda->pix, 2, ',', '.') .'</td>
                                      </tr>
                                   </table>
                                
                                
                                </td>
                            
                            <tr><td><strong>Entrada:</strong></td><td class="text-right"><strong>R$ ' . number_format($entrada, 2, ',', '.') . '</strong></td></tr>
                            <tr><td>Restante:</td><td class="text-right">R$ ' . number_format($venda->vlr_duplicata, 2, ',', '.') . '</td></tr>
                        </table>
                    </td>';
            // Coluna Totais (Direita)
            $html .= '<td style="width:50%; border:1px solid #000; font-size:13px;">
                        <table class="no-border" style="margin-top:10px;">
                            <tr><td>Total Produtos:</td><td class="text-right">R$ ' . number_format($venda->total_prod, 2, ',', '.') . '</td></tr>
                            <tr><td>Descontos:</td><td class="text-right">R$ ' . number_format($venda->total_desconto, 2, ',', '.') . '</td></tr>
                            <tr style="font-size:16px;"><td><strong>Total a Pagar:</strong></td><td class="text-right"><strong>R$ ' . number_format($venda->total_pagar, 2, ',', '.') . '</strong></td></tr>
                        </table>
                    </td>';
            $html .= '</tr></table>';

            // Tabela de Itens
            $html .= '<table class="items-table">
                        <tr style="background-color: #eee;">
                            <th width="8%">Cód</th>
                            <th width="52%">Descrição</th>
                            <th width="5%">Un</th>
                            <th width="12%">P.Unit</th>
                            <th width="8%">Qtde</th>
                            <th width="15%">Total</th>
                        </tr>';
            foreach ($produtos_venda as $produtos) {
                $html .= '<tr>
                            <td class="text-center">' . $produtos->prod_id . '</td>
                            <td>' . $produtos->prod_descr . '</td>
                            <td class="text-center">' . $produtos->prod_und . '</td>
                            <td class="text-right">' . number_format($produtos->preco_unit, 2, ',', '.') . '</td>
                            <td class="text-center">' . $produtos->qtde . '</td>
                            <td class="text-right">' . number_format($produtos->total, 2, ',', '.') . '</td>
                        </tr>';
            }
            $html .= '</table>';

            // Rodapé: Duplicatas e Assinatura
            $html .= '<table><tr>';

            if($_SESSION['franquia'] != 'XAVIER'){

                // Duplicatas
                $html .= '<td style="width:50%; font-size:10px;">';
                if ($duplicatas) {
                    $html .= '<div class="text-center"><strong>Duplicatas a Pagar</strong></div>';
                    $html .= '<table class="no-border">
                                <tr style="border-bottom: 1px solid #ccc"><td>Tipo</td><td>Vecto</td><td class="text-right">Valor</td></tr>';
                    foreach ($duplicatas as $duplicata) {
                        $html .= '<tr>
                                    <td>' . $duplicata->tipo_parcela . '</td>
                                    <td>' . formata_data_banco_sem_hora($duplicata->dt_vcto) . '</td>
                                    <td class="text-right">' . number_format($duplicata->vlr_parcela, 2, ',', '.') . '</td>
                                </tr>';
                    }
                    $html .= '</table>';
                }
                $html .= '</td>';


            } else {

                            // Assinatura
                $html .= '<td style="width:50%; height:130px; font-size:10px; text-align:center;">
                </td>';


            }


            if( $_SESSION['franquia'] != 'XAVIER'){

                // Assinatura
            $html .= '<td style="width:50%; font-size:10px; text-align:center;">
                        <p>Estou ciente e acordo com a compra dos produtos acima e sua forma de pagamento.</p>
                        <br/><br/><br/>
                        <div style="border-top: 1px solid #000; width: 80%; margin: 0 auto;">Assinatura do Cliente</div>
                    </td>';

            } else {

                // Assinatura
            $html .= '<td style="width:50%; height:130px; font-size:10px; text-align:center;">
            </td>';

            }
            
            $html .= '</tr></table>';

            

            $html .= '</body></html>';


            $this->pdf->createPDF($html, $file_name, false);
        }
    }
    
    public function pdf_cupom($venda_id = NULL){
        if(!$venda_id || !$this->core_model->get_by_id('vendas',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            $venda  = $this->vendas_model->get_by_id(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial'],'vendas.num_fat'=>$venda_id));
            $cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$venda->cliente_id)); 
            $produtos_venda = $this->vendas_model->get_all_produtos(array('vendas_produtos.franquia'=>$_SESSION['franquia'],'vendas_produtos.filial_id'=>$_SESSION['idFilial'],'vendas_produtos.venda_id'=>$venda_id));
            $duplicatas = $this->core_model->get_all_order('controle_receber',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id, 'dt_vcto'));

            $vendedor = $this->core_model->get_by_id('vendedores',array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'id' => $venda->vendedor_id
            ));
            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;
     
            $data = array(
                'venda'          => $venda,
                'produtos_venda' => $produtos_venda,
                'filial'   => $filial,
                'vendedor' => $vendedor,
                'cliente'  => $cliente,
                'duplicatas'  => $duplicatas,
                'entrada'  => $entrada
            );
                
            if($_SESSION['franquia'] == 'KBCA'){
                $this->load->view('movimentos/balcao/printCupom58', $data);
            } else {
                $this->load->view('movimentos/balcao/printCupom', $data);
            }
           
            
        }
    }

    public function printVenda_matricial($venda_id = NULL){
        if(!$venda_id || !$this->core_model->get_by_id('vendas',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            $venda  = $this->vendas_model->get_by_id(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial'],'vendas.num_fat'=>$venda_id));
            $cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$venda->cliente_id)); 
            $produtos_venda = $this->vendas_model->get_all_produtos(array('vendas_produtos.franquia'=>$_SESSION['franquia'],'vendas_produtos.filial_id'=>$_SESSION['idFilial'],'vendas_produtos.venda_id'=>$venda_id));
            $duplicatas = $this->core_model->get_all_order('controle_receber',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id, 'dt_vcto'));

            $vendedor = $this->core_model->get_by_id('vendedores',array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'id' => $venda->vendedor_id
            ));
            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;
     
            $data = array(
                'venda'          => $venda,
                'produtos_venda' => $produtos_venda,
                'filial'   => $filial,
                'vendedor' => $vendedor,
                'cliente'  => $cliente,
                'duplicatas'  => $duplicatas,
                'entrada'  => $entrada
            );
                
            $this->load->view('movimentos/balcao/printVenda_matricial', $data);
           
            
        }
    }
    
    public function printOrcamentoV2($orca_id = NULL){
        if(!$orca_id || !$this->core_model->get_by_id('orcamento',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'orca_id'=>$orca_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

            $orcamento  = $this->core_model->get_by_id('orcamento',array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial'], 
                'orca_id' => $orca_id
            ));
            
            $produtos_orcamento = $this->core_model->get_all_order('orcamento_produtos',array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial'], 
                'orca_id' => $orca_id
            ));
            
            $vendedor = $this->core_model->get_by_id('vendedores', array(
                'franquia'=>$_SESSION['franquia'], 
                'filial_id'=>$_SESSION['idFilial'], 
                'id'=>$orcamento->orca_vendedor_id
            ));
            
            $cliente = $this->core_model->get_by_id('clientes',array(
                'franquia'=>$_SESSION['franquia'],
                'cliente_id'=>$orcamento->cliente_id
            ));
            
        $data = array(
            'orcamento'          => $orcamento,
            'produtos_orcamento' => $produtos_orcamento,
            'filial'   => $filial,
            'vendedor' => $vendedor,
            'cliente'  => $cliente
        );
            
        if($_SESSION['franquia'] == 'KBCA'){
            $this->load->view('movimentos/balcao/printOrcamento58', $data);
        
        } else {
            $this->load->view('movimentos/balcao/printOrcamento', $data);
        
        }
        

        }
    }
    
    public function pdf_orcamento($orca_id = NULL){
        if(!$orca_id || !$this->core_model->get_by_id('orcamento',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'orca_id'=>$orca_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

            $orcamento  = $this->core_model->get_by_id('orcamento',array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial'], 
                'orca_id' => $orca_id
            ));
            
            $produtos_orcamento = $this->core_model->get_all_order('orcamento_produtos',array(
                'franquia' => $_SESSION['franquia'], 
                'filial_id' => $_SESSION['idFilial'], 
                'orca_id' => $orca_id
            ));
            
            $vendedor = $this->core_model->get_by_id('vendedores', array(
                'franquia'=>$_SESSION['franquia'], 
                'filial_id'=>$_SESSION['idFilial'], 
                'id'=>$orcamento->orca_vendedor_id
            ));
            
            $cliente = $this->core_model->get_by_id('clientes',array(
                'franquia'=>$_SESSION['franquia'],
                'cliente_id'=>$orcamento->cliente_id
            )); 


            $file_name = 'Orcamento'.$orca_id.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            
            $html  = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Orcamento</title>';  
            
            $html .=   '<style type="text/css">'
                    
                    . '@page{margin: 0.0in 0.0in 0.0in 0.0in;}' 
                    
                    .'</stile>';  
            
            
            $html .=   '</head>';  
            $html .=   '<body width="300px">';  
            $html .=        '<table width="265px"> ';
            
            $html .=            '<tr>';

            $html .=             '<td colspan="6" style="width:90%; font-size:10px; font-family: sans-serif; text-align:center; border-bottom:1px solid">'
                                  .' <span  style="font-size:18px !important"><strong>' . $filial->filial_nome_fantasia .'</strong></span><br/>'
               
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'<br/>&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                 .'<br/>'                         
                                 
                    
                                 .'    <strong> Emissão : '. formata_data_banco_com_hora($orcamento->orca_dt).'</strong>&nbsp;&nbsp;&nbsp;'
                                 .'    <strong>Orca. nº '.$orcamento->orca_id.'</strong><br/>'
                                 .'    <strong> Vend.: '.$vendedor->nome
                                 .'</td>';
                         
            $html .=            '</tr>';
            
            $html .=            '<tr>';

            $html .=             '<td colspan="6" style="width:90%; font-size:10px; font-family: sans-serif; text-align:center; border-bottom:1px solid">'
                                  .' <span  style="font-size:18px !important"><strong>ORCAMENTO</strong></span><br/>'
                                  .'</td>';
                         
            $html .=            '</tr>';

            if($cliente){
            
                
                $cpf_somenteNumeros = preg_replace('/[^0-9]/', '', $cliente->cliente_cpf_cnpj);
                
                if($cpf_somenteNumeros >0){
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;"> '
                                           .'<strong>Cliente: '.$cliente->cliente_id .'&nbsp;-'.$cliente->cliente_nome.'</strong><br/>'
                                           .'CPF: '.$cliente->cliente_cpf_cnpj. '&nbsp; RG:' .$cliente->cliente_rg_ie. 'Fone: ' .$cliente->cliente_fone.'<br/>'
                                           .'End: '.$cliente->cliente_endereco . '&nbsp; Bairro:' .$cliente->cliente_bairro . '&nbsp; Cidade:' .$cliente->cliente_xmunicipio . '/'.$cliente->cliente_uf
                                       .'</td>';

                $html .=            '</tr>';
    
                } else {
                
                
                    $html .=            '<tr>';
                    $html .=                '<td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid;"> '
                                               .'<strong>Cliente: '.$cliente->cliente_id .'&nbsp;-'.$cliente->cliente_nome.'</strong><br/>'
                                           .'</td>';

                    $html .=            '</tr>';
                }
            } else {
              
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center; font-size:10px; font-family: sans-serif; border-bottom:1px solid"> '
                                           .'<strong>Cliente: 0 &nbsp;-'.$orcamento->cliente_nome.'</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';

            }
            
            $html .=        '</table> ';
            
            $html .=        '<table width="265px"> ';
            
            
            $html .=            '<tr>';
            $html .=               '<td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">Codigo&nbsp;&nbsp;  Descrição '. str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4).'Preco '.str_repeat("&nbsp;", 4).'  Qtde. &nbsp;&nbsp; Und. '.str_repeat("&nbsp;", 4).' Total</td>';
            $html .=            ' </tr>';

            foreach ($produtos_orcamento as $produtos){
            
            $html .=    '<tr>';
            $html .=       '<td colspan="6" width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">'
                           .'<div style="text-align:left">'.$produtos->prod_id.'&nbsp;&nbsp;'.$produtos->prod_descr.'</div>'
                //           . number_format($produtos->venda_produto_valor_unitario,2) .str_repeat("&nbsp;", 5).''
                           . number_format($produtos->preco_unit,2) .str_repeat("&nbsp;", 5).''
                           . $produtos->qtde . str_repeat("&nbsp;", 1).''
                           . $produtos->prod_und. str_repeat("&nbsp;", 5).''
                //           . number_format($produtos->venda_valor_total,2).'</td>';
                           . number_format($produtos->total,2).'</td>';
                    
            $html .=    '</tr>';
                
            }
            
            $html .=            '<tr>';
            $html .=               '<td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>';
            $html .=            ' </tr>';

            $html .=            '<tr>';
            $html .=               '<td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">'
                                        .'Total Produtos<br/> '
                                        .'Descontos<br/> '
                                        .'Frete<br/>'
                                        .'Total Pagar </td>';
            $html .=               '<td colspan="3" width="90%" style=" font-size:10px; text-align:right">'
                                        . number_format($orcamento->orca_total_prod,2).'<br/> '
                                        . number_format($orcamento->orca_total_desc,2).'<br/> '
                                        . number_format($orcamento->orca_frete,2).'<br/> '
                                        . number_format($orcamento->orca_total_pagar,2).'</td>';
            $html .=            ' </tr>';

            $html .=            '<tr>';            
            
            $html .=               '<td colspan="6" style="font-size:12px; font-family: sans-serif;">';
            $html .=                        '<p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente que este documento trata-se de um orçamento preços podem ser alterados sem aviso prévio!</div></p><br/><br/><br/>'
                                            .'<p><div style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Vendedor</div></p> <br/>'
                                   .'</td>';
            $html .=            '</tr>';
                                                   
                                       
                                       
            };      
                                      
            $html .= '</table>';
            $html .= '<span style="font-size:12px">Obs./Entrega:</span><br>';
            $html .= '<span style="font-size:12px">'.$orcamento->orca_obs.'</span><br/>';
            $html .= '<strong>'. str_repeat('&nbsp;',20).'Até a Volta...</strong>';
    
            
            $html .= '</body>';
            $html .= '</html>';
     

            print_r($html);
           
            //    $this->pdf->createPDFCupom($html, $file_name, false);
            
        
    }
    
    public function pdf_parabens(){
            
        
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

            $num_fat = $this->input->get('numfat');
            $vlr       = $this->input->get('vlr');
        
            
            if($_SESSION['franquia'] == 'KBCA'){
               
                redirect('BalcaoV2/pdf_cupom/'.$num_fat);
               
            }
           
            if($_SESSION['franquia'] == 'RODNEY'){
               
                redirect('fatura/pdf_venda/'.$num_fat);
               
            }



            $file_name = 'Parabens'.$num_fat.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            
            
            $html  = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Parabens</title>';  
            
            $html .=   '<style type="text/css">'
                    
                    . '@page{margin: 0.0in 0.0in 0.0in 0.0in;}' 
                    
                    .'</stile>';  
            
            
            $html .=   '</head>';  
            $html .=   '<body width="300px" style="padding:10px; text-align:center" >';  
    
    
            $html .= '<div style="border: solid 2px;  "> ';
                            
            $html .=  '      <p align="center" style="font-size: 36px; color:green">Parabens!!</p><br>';

                                    
            $html .=  '      <center><img src="'. base_url("/public/img/garoto.png") .'" style="height:15rem; margin-top: -16%"/></center>';
                                    
            $html .=  '      <center><span style="font-weight: bold;color:blue; font-size:16px">Venda Finalizada com sucesso!</span></center><br> '; 
            $html .=  '      <center><span>Nº PréVenda</span></center><br> ';  
            $html .=  '       <div style="display:flex; justify-content:center;">';
            $html .=  '          <fieldset style="border:solid 2px; width:220px; height:60px; color: blue; font-size:3rem; text-align:center; margin: 0 auto;">';
            $html .=  '          <span>'. $num_fat .'</span>  ';  
            $html .=  '          </fieldset>';
            $html .=  '       </div> ';

            $html .=  '       <br> ';
            $html .=  '       <span style="font-size:2rem;color:green;font-weight:bold">R$ ' . number_format($vlr,2) .'</span> ';
                             
            $html .=  '</div> ';

    
            
            $html .= '</body>';
            $html .= '</html>';
            
           // echo $html;
            
             $this->pdf->createPDFCupom($html, $file_name, false);
            
        
    }
    
    
    public function pdf_rel_venda(){
            
            $periodo  = $this->input->post('periodo');
            $situacao = $this->input->post('situacao');
            $vendedor_id = $this->input->post('vendedor_id');
            $dt_inicial = $this->input->post('dt_inicial');
            $dt_final = $this->input->post('dt_final');
            $tipo_rel = $this->input->post('tipo_rel');
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            
        
            if( (!$vendedor_id) and (!$dt_inicial) and (!$dt_final) ){

                $total_vendedor = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial']));

            };

            if( (!$vendedor_id) and ($dt_inicial) and ($dt_final) ){

                $total_vendedor = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                          'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                          'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                                                                          'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                                                                         ));

            };

            if( ($vendedor_id) and (!$dt_inicial) and (!$dt_final) ){

                $total_vendedor = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                          'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                          'vendas.vendedor_id'=> $vendedor_id,
                                                                                         ));

            };

            if(($vendedor_id) and ($dt_inicial) and ($dt_final)){
                $total_vendedor = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                          'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                          'vendas.vendedor_id'=> $vendedor_id,
                                                                                          'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                                                                          'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                                                                         ));

            };
            
            // Monta Relatório de Produtos - Grupos ( food )
            if($tipo_rel == 2){
                $file_name = 'Rel_Vendas&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
                $html = '<html>';
                $html .=   '<head>';  
                $html .=       '<title>Relatorio de Vendas</title>';  
                $html .=   '</head>';  
                $html .=   '<body>';  

                $html .=        '<table width="100%"> ';
                $html .=           '<tr>';
                $html .=              '<td style="width:70%; font-size:14px" colspan="9">'
                                      .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                      .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                      .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                      .'</td>';

                $html .=            '</tr>';

                $html .=            '<tr>';
                $html .=                '<td colspan="9" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                           .'<strong> RELATÓRIO DE VENDAS</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';

                foreach ($total_vendedor as $total_por_vendedor){

                $html .=    '<tr>';
                $html .=       '<td colspan="9" width="90%" style=" font-size:12px">Vendedor: <strong>'.$total_por_vendedor->nome.'</strong></td>';
                $html .=    '</tr>';

                // cabeçalho da vendas
                $html .=    '<tr>';
                $html .=       '<td width="40%" style=" border-bottom:1px solid; font-size:11px">Grupo - Produtos</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Dt. Venda</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Qtde</td>';
                $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">T. Venda</td>';
             //   $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Dinheiro</td>';
            //    $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Cartão</td>';
            //    $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Bancário</td>';
                $html .=    '</tr>';

                // Vendas Geral de todos os vendedores
                if((!$vendedor_id) and (!$dt_inicial) and (!$dt_final)){
                        $vendas =   $this->vendas_model->vendas_prod_grupos(array(
                                    'vendas_produtos.franquia'=>$_SESSION['franquia'],
                                    'vendas_produtos.filial_id'=>$_SESSION['idFilial'],
                                    'vendas_produtos.vendedor_id'=>$total_por_vendedor->vendedor_id,
                                    ));
                        
                          $despesas =  $this->vendas_model->total_despesas_vendedor(array(
                                    'ccx_despesas.franquia'=>$_SESSION['franquia'],
                                    'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                    'ccx_despesas.operador_id'=>$total_por_vendedor->vendedor_id,
                                    ));
                      
                }

                // Vendas Geral do vendedor
                if(($vendedor_id) and (!$dt_inicial) and (!$dt_final)){
                        $vendas = $this->vendas_model->vendas_prod_grupos(array(
                                    'vendas_produtos.franquia'=>$_SESSION['franquia'],
                                    'vendas_produtos.filial_id'=>$_SESSION['idFilial'],
                                    'vendas_produtos.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                    ));
                        $despesas =  $this->vendas_model->total_despesas_vendedor(array(
                                    'ccx_despesas.franquia'=>$_SESSION['franquia'],
                                    'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                    'ccx_despesas.operador_id'=>$total_por_vendedor->vendedor_id,
                                    ));
                }

                // Vendas Geral do vendedor por periodo
                if(($vendedor_id) and ($dt_inicial) and ($dt_final)){
                        $vendas = $this->vendas_model->vendas_prod_grupos(array(
                                    'vendas_produtos.franquia'=>$_SESSION['franquia'],
                                    'vendas_produtos.filial_id'=>$_SESSION['idFilial'],
                                    'SUBSTR(vendas_produtos.dt_venda,1,10) >='=>$dt_inicial,
                                    'SUBSTR(vendas_produtos.dt_venda,1,10) <='=>$dt_final, 
                                    'vendas_produtos.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                    ));
                        $despesas =  $this->vendas_model->total_despesas_vendedor(array(
                                    'ccx_despesas.franquia'=>$_SESSION['franquia'],
                                    'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                    'ccx_despesas.operador_id'=>$total_por_vendedor->vendedor_id,
                                    'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$dt_inicial,
                                    'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$dt_final, 
                                    ));
                }

                // Vendas Geral por periodo
                if((!$vendedor_id) and ($dt_inicial) and ($dt_final)){
                        $vendas = $this->vendas_model->vendas_prod_grupos(array(
                                'vendas_produtos.franquia'=>$_SESSION['franquia'],
                                'vendas_produtos.filial_id'=>$_SESSION['idFilial'],
                                'SUBSTR(vendas_produtos.dt_venda,1,10) >='=>$dt_inicial,
                                'SUBSTR(vendas_produtos.dt_venda,1,10) <='=>$dt_final, 
                                'vendas_produtos.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                ));
                        
                        $despesas =  $this->vendas_model->total_despesas_vendedor(array(
                                    'ccx_despesas.franquia'=>$_SESSION['franquia'],
                                    'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                    'ccx_despesas.operador_id'=>$total_por_vendedor->vendedor_id,
                                    'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$dt_inicial,
                                    'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$dt_final, 
                                    ));
                        
                }


                    if($vendas){

                        foreach ($vendas as $row){

                            // dados do relatório
                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">'. $row->grupo_prod_nome .'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">'. formata_data_banco_sem_hora($row->dt_venda).'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">'.  $row->qtde.'</td>';
                            $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">'. number_format(($row->total), 2) .'</td>';
                           // $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->dinheiro,2).'</td>';
                           // $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->cartao,2).'</td>';
                           // $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->bancario,2).'</td>';
                            $html .=    '</tr>';

                        }

                        
                            // totalizadores do vendedor                    
                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="10%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_total .'</strong></td>';
                          // $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_dinheiro.'</strong></td>';
                          // $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_cartao.'</strong></td>';
                          // $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_bancario.'</strong></td>';
                            $html .=    '</tr>';


                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="10%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                         //   $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                         //   $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                         //   $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=    '</tr>';


                    }

                    
                if($despesas){
                    
                $html .=        '<table width="50%"> ';                    

                $html .=           '<tr>';
                $html .=               '<td width="50%" colspan="2" style="border:2px solid; text-align:Center; font-size:11px"><strong> DESPESAS </strong></td>';
                $html .=           '</tr>';
                        
                
                
                    foreach ($despesas as $despesa){

                $html .=           '<tr>';
                $html .=              '<td width="50%" style=" font-size:11px;  text-align:left">'. $despesa->descricao .'</td>';
                $html .=              '<td width="50%" style=" font-size:11px;  text-align:right">'. number_format($despesa->despesa,2) .'</td>';
                $html .=           '</tr>';
                
                }
                
                $total_despesa = array_sum ( str_replace(",", "", array_column($despesas, 'despesa')));
                    
                $html .=           '<tr>';
                $html .=              '<td width="50%" style=" font-size:11px;  text-align:left">&nbsp;</td>';
                $html .=              '<td width="50%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($total_despesa,2) .'</strong></td>';
                $html .=           '</tr>';
                
                $html .=        '</table>';
                }       
                    

                $html .= '<br/>';
                $html .= '<br/>';

                    

                }

                
                $total = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_total')));
                $dinheiro = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_dinheiro')));
                $cartao = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_cartao')));
                $bancario = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_bancario')));
                $duplicata = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_duplicata')));
                $tx_delivery = array_sum ( str_replace(",", "", array_column($total_vendedor, 'tx_delivery')));

                $html .= '</table>';

                $html .= '<br/>';
                $html .= '<br/>';

                
                

                $html .=        '<table width="30%"> ';
                $html .=           '<tr>';
                $html .=               '<td width="50%" colspan="2" style="border:2px solid; text-align:Center; font-size:11px"><strong>RESUMO</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>TOTAL GERAL</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($total,2) .'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>DINHEIRO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($dinheiro,2).'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>CARTÃO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($cartao,2).'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>BANCARIO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($bancario,2).'</strong></td>';
                $html .=           '</tr>';

                
                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>TX DELIVERY</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($tx_delivery,2).'</strong></td>';
                $html .=           '</tr>';
                
                $html .=        '</table>';


                $html .= '</body>';
                $html .= '</html>';

                $this->pdf->createPDF($html, $file_name, false);

            }
            
            if($tipo_rel == 1){
                $file_name = 'Rel_Vendas&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
                $html = '<html>';
                $html .=   '<head>';  
                $html .=       '<title>Relatorio de Vendas</title>';  
                $html .=   '</head>';  
                $html .=   '<body>';  

                $html .=        '<table width="100%"> ';
                $html .=           '<tr>';
                $html .=              '<td style="width:70%; font-size:14px" colspan="9">'
                                      .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                      .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                      .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                      .'</td>';

                $html .=            '</tr>';

                $html .=            '<tr>';
                $html .=                '<td colspan="9" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                           .'<strong> RELATÓRIO DE VENDAS</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';

                foreach ($total_vendedor as $total_por_vendedor){

                $html .=    '<tr>';
                $html .=       '<td colspan="9" width="90%" style=" font-size:12px">Vendedor: <strong>'.$total_por_vendedor->nome.'</strong></td>';
                $html .=    '</tr>';

                // cabeçalho da vendas
                $html .=    '<tr>';
                $html .=       '<td width="40%" style=" border-bottom:1px solid; font-size:11px">Cliente</td>';
                $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">N. Venda</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Dt. Venda</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Plano</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">T. Venda</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Dinheiro</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Cartão</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Bancário</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Duplicata</td>';
                $html .=    '</tr>';

                // Vendas Geral de todos os vendedores
                if((!$vendedor_id) and (!$dt_inicial) and (!$dt_final)){
                        $vendas =   $this->core_model->get_all('vendas', array(
                                    'vendas.franquia'=>$_SESSION['franquia'],
                                    'vendas.filial_id'=>$_SESSION['idFilial'],
                                    'vendas.vendedor_id'=>$total_por_vendedor->vendedor_id,
                                    ));
                }

                // Vendas Geral do vendedor
                if(($vendedor_id) and (!$dt_inicial) and (!$dt_final)){
                        $vendas = $this->core_model->get_all('vendas', array(
                                    'vendas.franquia'=>$_SESSION['franquia'],
                                    'vendas.filial_id'=>$_SESSION['idFilial'],
                                    'vendas.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                    ));
                }

                // Vendas Geral do vendedor por periodo
                if(($vendedor_id) and ($dt_inicial) and ($dt_final)){
                        $vendas = $this->core_model->get_all('vendas', array(
                                    'vendas.franquia'=>$_SESSION['franquia'],
                                    'vendas.filial_id'=>$_SESSION['idFilial'],
                                    'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                    'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                    'vendas.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                    ));
                }

                // Vendas Geral por periodo
                if((!$vendedor_id) and ($dt_inicial) and ($dt_final)){
                        $vendas = $this->core_model->get_all('vendas', array(
                                'vendas.franquia'=>$_SESSION['franquia'],
                                'vendas.filial_id'=>$_SESSION['idFilial'],
                                'SUBSTR(vendas.dt_venda,1,10) >='=>$dt_inicial,
                                'SUBSTR(vendas.dt_venda,1,10) <='=>$dt_final, 
                                'vendas.vendedor_id'=> $total_por_vendedor->vendedor_id,
                                ));
                }


                    if($vendas){

                        foreach ($vendas as $row){

                            // dados do relatório
                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">'. $row->cliente_nome .'</td>';
                            $html .=       '<td width="2%" style=" font-size:11px; text-align:right">'. $row->num_fat.'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">'. formata_data_banco_sem_hora($row->dt_venda).'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">'.  $row->plano_duplicata.'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->total_pagar, 2) .'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->dinheiro,2).'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->cartao,2).'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->bancario,2).'</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->vlr_duplicata,2).'</td>';
                            $html .=    '</tr>';

                        }

                            // totalizadores do vendedor                    
                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="2%" style=" font-size:11px; text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_total .'</strong></td>';
                            $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_dinheiro.'</strong></td>';
                            $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_cartao.'</strong></td>';
                            $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_bancario.'</strong></td>';
                            $html .=       '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. $total_por_vendedor->venda_duplicata.'</strong></td>';
                            $html .=    '</tr>';


                            $html .=    '<tr>';
                            $html .=       '<td width="50%" style="font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="2%" style=" font-size:11px; text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">&nbsp;</td>';
                            $html .=    '</tr>';


                    }


                }

                $total = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_total')));
                $dinheiro = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_dinheiro')));
                $cartao = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_cartao')));
                $bancario = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_bancario')));
                $duplicata = array_sum ( str_replace(",", "", array_column($total_vendedor, 'venda_duplicata')));

                $html .= '</table>';

                $html .= '<br/>';
                $html .= '<br/>';

                $html .=        '<table width="30%"> ';
                $html .=           '<tr>';
                $html .=               '<td width="50%" colspan="2" style="border:2px solid; text-align:Center; font-size:11px"><strong>RESUMO</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>TOTAL GERAL</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($total,2) .'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>DINHEIRO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($dinheiro,2).'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>CARTÃO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($cartao,2).'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>BANCARIO</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($bancario,2).'</strong></td>';
                $html .=           '</tr>';

                $html .=           '<tr>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:left"><strong>DUPLICATA</strong></td>';
                $html .=              '<td width="5%" style=" border-top:solid 1px; font-size:11px;  text-align:right"><strong>'. number_format($duplicata,2).'</strong></td>';
                $html .=           '</tr>';
                $html .=        '</table>';



                $html .= '</body>';
                $html .= '</html>';

                $this->pdf->createPDF($html, $file_name, false);

            }
                
            
            
            
    }
    
    public function add_venda_balcao() {

     
            $this->form_validation->set_rules('obs', '', 'max_length[400]');

            if ($this->form_validation->run()) {

                $data = elements(array(
                    
                    'obs'
                    ), $this->input->post()
                );
                
                if($this->input->post('tipo_balcao') == 'venda'){
                        // busca dados do cliente para ser adicionado





                        $dinheiro  = 0;
                        $cartao    = 0;
                        $pix       = 0;
                        $duplicata = 0;

                        if($_SESSION['franquia'] == 'KBCA' || $_SESSION['franquia'] == 'RODNEY'){
                          
                        
                      
                        
                                    $dinheiro = str_replace(',', '', $this->input->post('dinheiro'));
                                    $cartao = str_replace(',', '', $this->input->post('cartao'));
                                    $pix = str_replace(',', '', $this->input->post('pix'));
                                    $duplicata = str_replace(',', '', $this->input->post('duplicata'));
                        
                                    $total_entrada = 0;
                        
                                    if($dinheiro != ''){
                                        $total_entrada = $total_entrada + $dinheiro;    
                                    } else {
                                        $dinheiro = 0;
                                    }
                                    if($cartao != ''){
                                        $total_entrada = $total_entrada + $cartao;    
                                    } else {
                                        $cartao = 0;
                                    }
                                    if($pix != ''){
                                        $total_entrada = $total_entrada + $pix;    
                                    } else {
                                        $pix = 0;
                                    }
                                    if($duplicata == ''){
                                        $duplicata = 0;
                                    } 
                        
                                    $troco =  str_replace(',', '', $this->input->post('troco'));
                        
                                    $total_recebido = str_replace(',', '', $this->input->post('total_recebido'));
                        
                                    $dinheiro_recebido = $dinheiro;
                        
                                    $calcula_dinheiro = $total_recebido - $cartao - $pix - $duplicata - $troco;
                        
                                    $total_entrada = $total_entrada -  $dinheiro_recebido;
                                    $total_entrada = $total_entrada + $calcula_dinheiro;

                                    $data['dinheiro_recebido'] =  $dinheiro;
                                    $data['troco'] =  str_replace(',', '', $this->input->post('troco'));
                                    $data['dinheiro'] = str_replace(',', '', $calcula_dinheiro);
                                    $data['cartao'] = $cartao;
                                    $data['pix'] = str_replace(',', '', $pix);
                                    $data['vlr_duplicata'] = $duplicata;
                        

                        }
                        
                        if($this->input->post('txt_id_cliente') > 0){
                            $dados_cliente = $this->core_model->get_by_id('clientes',array(
                                'franquia'=>$_SESSION['franquia'],
                                'cliente_id'=> $this->input->post('txt_id_cliente'),
                                'filial_id' => $_SESSION['idFilial']
                            ));
                            $data['cliente_id']       = $dados_cliente->cliente_id;
                            $data['cliente_cpf_cnpj'] = $dados_cliente->cliente_cpf_cnpj;
                            $data['cliente_nome'] = $dados_cliente->cliente_nome;
                        } else {
                            $data['cliente_id']       = $this->input->post('txt_id_cliente');
                            $data['cliente_cpf_cnpj'] = $this->input->post('txt_cpf');
                            $data['cliente_nome']     = $this->input->post('txt_nome_cliente');
                        }
                        
                        $data['vendedor_id']    = $this->input->post('vendedor_id');
                        $data['total_prod']     = floatVal(str_replace(',','', $this->input->post('total_venda')));
                        $data['total_desconto'] = floatVal(str_replace(',','', $this->input->post('total_desconto')));
                        $data['total_pagar']    = floatVAl(str_replace(',','', $this->input->post('total_compra')));
                        $data['total_frete']    = floatVAl(str_replace(',','', $this->input->post('total_frete')));
                        
                        $data['situacao']           = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                        $data['status_ccx']         = 2; // 1-Autorizado Ccx, 2-Pendente ccx
                        $data['operador_digitacao'] = $this->session->userdata('user_id');
                        
                        $data['franquia']      = $_SESSION['franquia'];
                        $data['filial_id']     = $_SESSION['idFilial'];
                        
                        $data['dt_venda']      = date('Y-m-d');

                        date_default_timezone_set('America/Sao_Paulo');
                        $data['horario'] = date('H:i:s');


                        $data['obs']           = $this->input->post('txt_obs');
        
                
                        // prepara lancamentos tabela produtos
                        
                        $qtde_itens = count($this->input->post('prod_id'));
                        
                        $data['qtde_itens'] = $qtde_itens;
                        
                         $ult_reg = $this->core_model->get_by_ultimoregistro(
                            '4', 
                            'vendas', 
                            array(
                                 'franquia'=>$_SESSION['franquia'], 
                                 'filial_id'=>$_SESSION['idFilial']
                            ));
         
                        if(!empty($ult_reg)){
                           $num_venda = $ult_reg->num_fat + 1; 
                        } else {
                           $num_venda = 1;
                        }
                        
                        $data['num_fat'] = $num_venda;
                        $data['num_fat_filial'] =  $num_venda;


                        $tipoProdPreco    = $this->input->post('prod_tipo_preco');

                        if (in_array('A', array_map('strtoupper', $tipoProdPreco))) {
                            $data['venda_comissionada'] = 'Nao';
                        } else {
                            $data['venda_comissionada'] = 'Sim';
                        }

                        $data = html_escape($data);

                        $this->core_model->insert('vendas', $data);
                      
                       
                        // gravar produtos da Venda
                        $prod_id    = $this->input->post('prod_id');
                        $prod_descr = $this->input->post('prod_descr');
                        $prod_und   = $this->input->post('prod_und');
                        $prod_ean   = $this->input->post('prod_ean'); 
                        $prod_preco = $this->input->post('prod_preco');
                        $prod_qtde  = $this->input->post('prod_qtde');
                        $desconto   = $this->input->post('prod_desconto');
                        $total      = $this->input->post('prod_vlr_total');
                        $entrega    = $this->input->post('entrega');
                        $tipoPreco    = $this->input->post('prod_tipo_preco');
                        
                        for($i = 0; $i < $qtde_itens; $i++){ 
                            $data = array(
                                'franquia'  => $_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'venda_id'  => $num_venda,
                                'prod_id'   => $prod_id[$i],
                                'prod_descr'=> $prod_descr[$i],
                                'prod_ean'  => $prod_ean[$i],
                                'prod_und'  => $prod_und[$i],
                                'tipo_preco'=> $tipoPreco[$i],
                                'preco_unit'=> floatVal( str_replace(',','',$prod_preco[$i])),
                                'qtde'      => floatVal( str_replace(',','',$prod_qtde[$i])),
                                'desconto'  => floatVal( str_replace(',','',$desconto[$i])),
                                'total'     => floatVal( str_replace(',','',$total[$i])),
                                'entrega'   => $entrega[$i]
                            );
                            $data['dt_venda']    = date('Y-m-d');
                            $data['vendedor_id'] = $this->input->post('vendedor_id');
                            
                            $data = html_escape($data);
                            
                            $this->core_model->insert('vendas_produtos', $data);
                            
                            // Atualiza o estoque
                            $tem_estoque = $this->core_model->get_by_id('estoque',array('franquia'=>$_SESSION['franquia'],
                                                                                        'filial_id'=>$_SESSION['idFilial'],
                                                                                        'prod_id'=>$data['prod_id']));
                            
                            if($tem_estoque){
                                
                                
                                $this->vendas_model->baixa_estoque('estoque', 
                                                                   $tem_estoque->qtde, 
                                                                   $data['qtde'], 
                                                                   array('franquia'=>$_SESSION['franquia'],
                                                                        'filial_id'=>$_SESSION['idFilial'],
                                                                        'prod_id'=>$data['prod_id'])
                                ); 
        

                            };
                    
                        }

                    
                        // lanca contas a receber
         
                        if($duplicata > 0){

                            $data_vencimento = date('Y-m-d');
                            $data_vencimento_obj = new DateTime($data_vencimento);
                            $data_vencimento_obj->add(new DateInterval('P30D'));
                            $nova_data_vencimento = $data_vencimento_obj->format('Y-m-d');
        
        
                            $dt_vcto =  $nova_data_vencimento;
                        
                            $qtde_parcelas = 1;
        
                            $ccusto_receber = '0';

                            $fatura = $this->core_model->get_by_id('vendas', array(
                                'franquia' =>$_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'num_fat'   => $num_venda
                            ));
                            
                            for($i=0; $i < $qtde_parcelas; $i++){
                                $dataReceber = array(
                                    'franquia' =>$_SESSION['franquia'],
                                    'filial_id'=>$_SESSION['idFilial'],
                                    'dt_mov'   => date('Y-m-d'),
                                    'dt_vcto'  => $nova_data_vencimento,
                                    'tipo_parcela' => 'Crediario',
                                    'plano'        => '0+1',
                                    'cliente_id'=> $fatura->cliente_id,
                                    'num_fat'=> $fatura->num_fat,
                                    'num_fat_filial' => $fatura->num_fat_filial,
                                    'vlr_fat'=> $fatura->total_pagar,
                                    'vlr_aberto'=>  $fatura->vlr_duplicata,
                                    'vlr_parcela'=> $fatura->vlr_duplicata,
                                    'vlr_juros'=> 0,
                                    'vlr_quitado'=> 0,
                                    'vlr_juros_rec'=> 0,
                                    'situacao'=> 1,
                                    'qtde_parcelas'=> $qtde_parcelas,
                                    'parcela'=> $i+1,
                                    'dias_atraso'=> 0,
                                    'operador_id_lcto'=> $this->session->userdata('user_id'),
                                    'operador_id_quit'=> 0,
                                    'operador_id_vinculado'=> 0,
                                    'nome_comprador'=> '---',
                                    'custo_id'=> 0 ,
                                    'plano'=> $i+1,
                                    'vendedor_id' => $fatura->vendedor_id
                                    
                                );
                                
                                $dataReceber = html_escape($dataReceber);
                                
                                $this->core_model->insert('controle_receber', $dataReceber);
                            
                            }
                            
                            
                        }
                        
                        if(isset($_SESSION['orca_id'])){
                                
                                
                                $this->delete_orcamento($_SESSION['orca_id']);
                            
                                unset($_SESSION['orca_id']);    
                                
                        }    
                        
                
                        redirect('BalcaoV2/?numfat='.$num_venda. '&vlr='.str_replace(',','', $this->input->post('total_compra')));
              
                }
            
                if($this->input->post('tipo_balcao') == 'orcamento'){
                    
                    
                      // busca dados do cliente para ser adicionado
                    
                    if($this->input->post('txt_id_cliente') > 0){
                            $dados_cliente = $this->core_model->get_by_id('clientes',array(
                                'franquia'=>$_SESSION['franquia'],
                                'cliente_id'=> $this->input->post('txt_id_cliente'),
                                'filial_id' => $_SESSION['idFilial']
                            ));
                            $data['cliente_id']       = $dados_cliente->cliente_id;
                            $data['cliente_cpf_cnpj'] = $dados_cliente->cliente_cpf_cnpj;
                            $data['cliente_nome'] = $dados_cliente->cliente_nome;
                    } else {
                            $data['cliente_id']       = $this->input->post('txt_id_cliente');
                            $data['cliente_cpf_cnpj'] = $this->input->post('txt_cpf');
                            $data['cliente_nome']     = $this->input->post('txt_nome_cliente');
                    }
                        
                    
                    
                    $data['orca_obs']         = $this->input->post('txt_obs');
                    $data['orca_dt']          = date('Y-m-d');
                    $data['orca_vendedor_id'] = $this->input->post('vendedor_id');
    
                    $data['orca_total_prod']  = floatVal( str_replace(',','', $this->input->post('total_venda')));
                    $data['orca_total_desc']  = floatVal( str_replace(',','', $this->input->post('total_desconto')));
                    $data['orca_total_pagar'] = floatVal( str_replace(',','', $this->input->post('total_compra')));
                    
                  
                    $data['orca_status']      = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                    $data['orca_operador_id'] = $this->session->userdata('user_id');
                    
                    $data['franquia']  = $_SESSION['franquia'];
                    $data['filial_id'] = $_SESSION['idFilial'];
                    
                    if(isset($_SESSION['orca_id'])){
                        
                        $orca_id = $_SESSION['orca_id'];
                        
                        $this->core_model->delete('orcamento_produtos', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));
                        $this->core_model->delete('orcamento', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));

                        unset($_SESSION['orca_id']);
                        
                    } else {
                    
                        $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'orcamento', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        
                        if (!empty($ult_reg)) {
                            $orca_id = $ult_reg->orca_id + 1;
                        } else {
                            $orca_id = 1;
                        }
                        
                    }
    
                    
                    $data['orca_id'] = $orca_id;
                    
                    unset($data['obs']);
                    
                    $data = html_escape($data);
                    
                    $this->core_model->insert('orcamento', $data);
                    
                    // gravar produtos da Venda
    
                    $qtde_itens = count($this->input->post('prod_id'));
                    
                    $prod_id    = $this->input->post('prod_id');
                    $prod_ean   = $this->input->post('prod_ean');
                    $prod_und   = $this->input->post('prod_und');
                    $prod_descr = $this->input->post('prod_descr');
                    $prod_preco = $this->input->post('prod_preco');
                    $prod_qtde  = $this->input->post('prod_qtde');
                    $desconto   = $this->input->post('prod_desconto');
                    $total      = $this->input->post('prod_vlr_total');
                    $entrega    = $this->input->post('entrega');
                    
                    for($i = 0; $i < $qtde_itens; $i++){
                        
                        
                        $dataProdutosOrca = array(
                            'franquia'  => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'orca_id'   => $orca_id,
                            'prod_id'   => $prod_id[$i],
                            'prod_ean'  => $prod_ean[$i],
                            'prod_und'  => $prod_und[$i],
                            'prod_descr'=> $prod_descr[$i],
                            'preco_unit'=>  floatVal(str_replace(',','', $prod_preco[$i])),
                            'qtde'      =>  floatVal(str_replace(',','', $prod_qtde[$i])),
                            'desconto'  =>  floatVal(str_replace(',','', $desconto[$i])),
                            'total'     =>  floatVal(str_replace(',','', $total[$i])),
                            'vendedor_id' => $this->input->post('vendedor_id')
                        );
                      
                      
                        $dataProdutosOrca = html_escape($dataProdutosOrca);
                        
                        $this->core_model->insert('orcamento_produtos', $dataProdutosOrca);
                    } 
            
                    
                    $saida[] = array(
                         'orca_id' => $orca_id
                    );
                    
                        
                    if(isset($_SESSION['orca_id'])){
                        
                        
                     unset($_SESSION['orca_id']);    
                        
                    }       
                    
                     redirect('BalcaoV2/?orcamento='.$orca_id. '&vlr='.str_replace(',','', $this->input->post('total_compra')));
                    
                }
                
            } else {
                echo '<strong>deu Erro. os Dados Entrega é maior que o permitido!</strong';
                
            }; 
        
        
    }

    public function i_eanmobile(){


             $data = array(
            'titulo' => 'Fatura',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $_SESSION['idFilial'], 'franquia' => $_SESSION['franquia']) ),
            'styles' => array(
                'css/ean.css'
            ),
            'scripts' => array(
              'js/ean.js',
            ),
             
            
        );
        

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/balcao/ean');
        $this->load->view('layout/movimentos/footer');         
    


    }
    
    public function add_venda_mobile() {

                $form = $this->input->post();

                $aHeader  = json_decode($form['aHeader']);
                $aCliente = json_decode($form['aCliente']);
                $aTotais  = json_decode($form['aTotais']);
                $aProdutos = json_decode($form['aProdutos']);

                if($aTotais->duplicata != 0){
  
                   $aDuplicata = json_decode($form['aDuplicata']);

                   $qtde_parcelas = count($aDuplicata);

                } else {
                   $aDuplicata = [];
                }


                $vendedor = $this->core_model->get_by_id('vendedores', 
                     array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id'=> $_SESSION['idFilial'],
                        'pws'      => $aHeader->pws

                     )
                );

                if($vendedor === []){
                    echo json_encode(
                        [
                           'tem_erro' => true,
                           'msg'      => 'Vendedor nao encontrado'
                        ]
                    );
                }
                
                if($aHeader->tipo_balcao === 'venda'){

                        // busca dados do cliente para ser adicionado
                        $filial = $this->core_model->get_by_id('filial', array(
                            'franquia' => $_SESSION['franquia'],
                            'filial_id'=> $_SESSION['idFilial']
                        ));

                        $dinheiro  = 0;
                        $cartao    = 0;
                        $pix       = 0;
                        $duplicata = 0;

                        if($filial->confirma_balcao != 'S'){
                          
                                    $dinheiro = str_replace(',', '', $aTotais->dinheiro);
                                    $cartao = str_replace(',', '', $aTotais->cartao);
                                    $pix = str_replace(',', '', $aTotais->pix);
                                    $duplicata = str_replace(',', '', $aTotais->duplicata);
                        
                                    $total_entrada = 0;
                        
                                    if($dinheiro != ''){
                                        $total_entrada = $total_entrada + $dinheiro;    
                                    } else {
                                        $dinheiro = 0;
                                    }
                                    if($cartao != ''){
                                        $total_entrada = $total_entrada + $cartao;    
                                    } else {
                                        $cartao = 0;
                                    }
                                    if($pix != ''){
                                        $total_entrada = $total_entrada + $pix;    
                                    } else {
                                        $pix = 0;
                                    }
                                    if($duplicata === ''){
                                        $duplicata = 0;
                                    } 
                        
                                    $troco =  str_replace(',', '', $aTotais->troco);
                        
                                    $total_recebido = str_replace(',', '', $aTotais->total_recebido);
                        
                                    $dinheiro_recebido = $dinheiro;
                        
                                    $calcula_dinheiro = $total_recebido - $cartao - $pix - $duplicata - $troco;
                        
                                    $total_entrada = $total_entrada -  $dinheiro_recebido;
                                    $total_entrada = $total_entrada + $calcula_dinheiro;

                                    $data['dinheiro_recebido'] =  $dinheiro;
                                    $data['troco'] =  str_replace(',', '', $aTotais->troco);
                                    $data['dinheiro'] = str_replace(',', '', $calcula_dinheiro);
                                    $data['cartao'] = $cartao;
                                    $data['pix'] = str_replace(',', '', $pix);
                                    $data['vlr_duplicata'] = $duplicata;
                       
                                    $data['status_ccx']         = 1; // 1-Autorizado Ccx, 2-Pendente ccx
                       

                        } else {
                             //Precisa da confirmação do Caixa

                             $data['status_ccx']         = 2; // 1-Autorizado Ccx, 2-Pendente ccx
                       

                        }
                        
                        // busca dados do cliente para ser adicionado
                        if($aCliente->id == 0 || $aCliente->id == ''){
                        
                                $data['cliente_id']       = '0';
                                $data['cliente_cpf_cnpj'] = soNumero($aCliente->cpf);
                                $data['cliente_nome']     = strtoupper($aCliente->nome);

                        } else {
                                $dados_cliente = $this->core_model->get_by_id('clientes',array(
                                    'franquia'=>$_SESSION['franquia'],
                                    'cliente_id'=> $aCliente->id,
                                    'filial_id' => $_SESSION['idFilial']
                                ));
                            
                                $data['cliente_id']       = $dados_cliente->cliente_id;
                                $data['cliente_cpf_cnpj'] = soNumero($dados_cliente->cliente_cpf_cnpj);
                                $data['cliente_nome']     = strtoupper($dados_cliente->cliente_nome);
                        }
                        
                        $data['vendedor_id']    = $vendedor->id;
                        $data['total_prod']     = floatVal(str_replace(',','', $aTotais->totalVenda));
                        $data['total_desconto'] = floatVal(str_replace(',','', $aTotais->totalDesconto));
                        $data['total_pagar']    = floatVAl(str_replace(',','', $aTotais->totalPagar));
                        $data['total_frete']    = floatVAl(str_replace(',','', $aTotais->totalFrete));
                        
                        $data['situacao']           = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                        $data['operador_digitacao'] = $this->session->userdata('user_id');
                        
                        $data['franquia']      = $_SESSION['franquia'];
                        $data['filial_id']     = $_SESSION['idFilial'];
                        
                        $data['dt_venda']      = date('Y-m-d');

                        date_default_timezone_set('America/Sao_Paulo');
                        $data['horario'] = date('H:i:s');


                        $data['obs']           = $aHeader->obs;
        
                
                        // prepara lancamentos tabela produtos
                        
                        $qtde_itens = count($aProdutos);
                        
                        $data['qtde_itens'] = $qtde_itens;
                        
                         $ult_reg = $this->core_model->get_by_ultimoregistro(
                            '4', 
                            'vendas', 
                            array(
                                 'franquia'=>$_SESSION['franquia'], 
                                 'filial_id'=>$_SESSION['idFilial']
                            ));
         
                        if(!empty($ult_reg)){
                           $num_venda = $ult_reg->num_fat + 1; 
                        } else {
                           $num_venda = 1;
                        }
                        
                        $data['num_fat'] = $num_venda;
                        $data['num_fat_filial'] =  $num_venda;


                        $data['venda_comissionada'] = 'Sim';

                        foreach ($aProdutos as $produto) {
                            if (strtoupper($produto->prod_tipo_preco ?? '') === 'A') {
                                $data['venda_comissionada'] = 'Nao';
                                break;
                            }
                        }
  
                        $data = html_escape($data);

                        $this->core_model->insert('vendas', $data);
                      
                        
                        // gravar produtos da Venda
                        foreach($aProdutos as $Produto){
                            
                            
                            $dataProdutos = array(
                                'franquia'  => $_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'venda_id'      => $num_venda,
                                'num_fat_filial'=> $num_venda,
                                'prod_id'   => $Produto->prod_id,
                                'prod_ean'  => $Produto->prod_ean,
                                'prod_und'  => $Produto->prod_und,
                                'prod_descr'=> $Produto->prod_descr,
                                'preco_unit'=>  floatVal(str_replace(',','', $Produto->prod_preco)),
                                'qtde'      =>  floatVal(str_replace(',','', $Produto->prod_qtde)),
                                'desconto'  =>  floatVal(str_replace(',','', $Produto->prod_desconto)),
                                'total'     =>  floatVal(str_replace(',','', $Produto->prod_vlr_total)),
                                'vendedor_id' => 0,
                                'dt_venda'    => date('Y-m-d'),
                                'vendedor_id' => $vendedor->id,
                                'entrega'     => $Produto->entrega     
                            );
                    
                            $dataProdutos = html_escape($dataProdutos);
                                
                            $this->core_model->insert('vendas_produtos', $dataProdutos);
                                
                                // Atualiza o estoque
                                $tem_estoque = $this->core_model->get_by_id('estoque',array('franquia'=>$_SESSION['franquia'],
                                                                                            'filial_id'=>$_SESSION['idFilial'],
                                                                                            'prod_id'=>$Produto->prod_id));
                                
                                if($tem_estoque){
                                    
                                    
                                    $this->vendas_model->baixa_estoque('estoque', 
                                                                    $tem_estoque->qtde, 
                                                                    $Produto->prod_qtde, 
                                                                    array('franquia'=>$_SESSION['franquia'],
                                                                            'filial_id'=>$_SESSION['idFilial'],
                                                                            'prod_id'=>$Produto->prod_id)
                                    ); 
            

                                };
                        

                            // fim foreach
                        }

                        // lanca contas a receber
                        if ($aTotais->duplicata != 0 ) {
    
                            if(empty($aDuplicata)){

                                    $data_vencimento = date('Y-m-d');

                                    $qtde_parcelas = 1;
                                    $plano = '0+1';


                                    $data_vencimento_obj = new DateTime($data_vencimento);
                                    $data_vencimento_obj->add(new DateInterval('P30D'));
                                    $nova_data_vencimento = $data_vencimento_obj->format('Y-m-d');
                
                                    $dt_vcto =  $nova_data_vencimento;
                                
                                    $ccusto_receber = '0';



                            }
                               
                            
                            $fatura = $this->core_model->get_by_id('vendas', array(
                                'franquia' =>$_SESSION['franquia'],
                                'filial_id' => $_SESSION['idFilial'],
                                'num_fat'   => $num_venda
                            ));
                            
                            for($i=0; $i < $qtde_parcelas; $i++){
                                $dataReceber = array(
                                    'franquia' =>$_SESSION['franquia'],
                                    'filial_id'=>$_SESSION['idFilial'],
                                    'dt_mov'   => date('Y-m-d'),
                                    'dt_vcto'  => (!empty($aDuplicata) ? $aDuplicata[$i]->dt_vcto : $nova_data_vencimento),
                                    'tipo_parcela' => 'Crediario',
                                    'plano'        => $qtde_parcelas,
                                    'cliente_id'=> $fatura->cliente_id,
                                    'num_fat'=> $fatura->num_fat,
                                    'num_fat_filial' => $fatura->num_fat_filial,
                                    'vlr_fat'=> $fatura->total_pagar,
                                    'vlr_aberto'=>  (!empty($aDuplicata[$i]->vlr_parcela) ? $aDuplicata[$i]->vlr_parcela : $fatura->vlr_duplicata),
                                    'vlr_parcela'=> (!empty($aDuplicata[$i]->vlr_parcela) ? $aDuplicata[$i]->vlr_parcela : $fatura->vlr_duplicata),
                                    'vlr_juros'=> 0,
                                    'vlr_quitado'=> 0,
                                    'vlr_juros_rec'=> 0,
                                    'situacao'=> 1,
                                    'qtde_parcelas'=> $qtde_parcelas,
                                    'parcela'=> $i+1,
                                    'dias_atraso'=> 0,
                                    'operador_id_lcto'=> $this->session->userdata('user_id'),
                                    'operador_id_quit'=> 0,
                                    'operador_id_vinculado'=> 0,
                                    'nome_comprador'=> '---',
                                    'custo_id'=> 0 ,
                                    'plano'=> $i+1,
                                    'vendedor_id' => $fatura->vendedor_id
                                    
                                );
                                
                                $dataReceber = html_escape($dataReceber);
                                
                                $this->core_model->insert('controle_receber', $dataReceber);
                            
                            }

                        }
                        
                        if(isset($_SESSION['orca_id'])){
                                
                                
                                $this->delete_orcamento($_SESSION['orca_id']);
                            
                                unset($_SESSION['orca_id']);    
                                
                        }    
                        
                
                        $saida = array(
                            'tem_erro'=> false,
                            'num_fat' => $num_venda,
                            'vlr'     => $aTotais->totalPagar,
                            'TESTE'   => '1'
                        );
                        
                            
                        if(isset($_SESSION['orca_id'])){
                            
                            
                        unset($_SESSION['orca_id']);    
                            
                        }       
                        
                        echo json_encode($saida);
                
                }
            
                if($aHeader->tipo_balcao === 'orcamento'){
                    
                    // busca dados do cliente para ser adicionado
                    if($aCliente->id == 0 || $aCliente->id == ''){
                    
                            $data['cliente_id']       = '0';
                            $data['cliente_cpf_cnpj'] = soNumero($aCliente->cpf);
                            $data['cliente_nome']     = strtoupper($aCliente->nome);

                    } else {
                            $dados_cliente = $this->core_model->get_by_id('clientes',array(
                                'franquia'=>$_SESSION['franquia'],
                                'cliente_id'=> $aCliente->id,
                                'filial_id' => $_SESSION['idFilial']
                            ));
                           
                            $data['cliente_id']       = $dados_cliente->cliente_id;
                            $data['cliente_cpf_cnpj'] = soNumero($dados_cliente->cliente_cpf_cnpj);
                            $data['cliente_nome']     = strtoupper($dados_cliente->cliente_nome);
                    }
                    
                    $data['orca_obs']         = $aHeader->obs;
                    $data['orca_dt']          = date('Y-m-d');
                    $data['orca_vendedor_id'] = $vendedor->id;
                    $data['cliente_telefone'] = soNumero($aCliente->telefone);

                    $data['orca_total_prod']  = floatVal( str_replace(',','', $aTotais->totalVenda));
                    $data['orca_total_desc']  = floatVal( str_replace(',','', $aTotais->totalDesconto));
                    $data['orca_total_pagar'] = floatVal( str_replace(',','', $aTotais->totalPagar));

                    $data['orca_status']      = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                    $data['orca_operador_id'] = $this->session->userdata('user_id');
                    
                    $data['franquia']  = $_SESSION['franquia'];
                    $data['filial_id'] = $_SESSION['idFilial'];
                    
                    if(isset($_SESSION['orca_id'])){
                        
                        $orca_id = $_SESSION['orca_id'];
                        
                        $this->core_model->delete('orcamento_produtos', 
                        array(
                            'franquia'=>$_SESSION['franquia'], 
                            'filial_id'=>$_SESSION['idFilial'], 
                            'orca_id'=>$orca_id
                            )
                        );
                        
                        $this->core_model->delete('orcamento', 
                        array(
                            'franquia'=>$_SESSION['franquia'], 
                            'filial_id'=>$_SESSION['idFilial'], 
                            'orca_id'=>$orca_id
                            )
                        );

                        unset($_SESSION['orca_id']);
                        
                    } else {
                    
                        $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'orcamento', 
                                   array(
                                        'franquia' => $_SESSION['franquia'], 
                                        'filial_id' => $_SESSION['idFilial']
                                    )
                        );
        
                        if (!empty($ult_reg)) {
                            $orca_id = $ult_reg->orca_id + 1;
                        } else {
                            $orca_id = 1;
                        }
                        
                    }
    
                    
                    $data['orca_id'] = $orca_id;
                    
                    unset($data['obs']);


                    // Gera uma hash aleatória segura para acesso externo da aplicacao
                    $token = bin2hex(random_bytes(20));
                    $data['hash_acesso'] = $token;
                    
                    $data = html_escape($data);
                    
                    $this->core_model->insert('orcamento', $data);
                    
                    // gravar produtos no Orçamento
                    foreach($aProdutos as $Produto){
                        
                        
                        $dataProdutosOrca = array(
                            'franquia'  => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'orca_id'   => $orca_id,
                            'prod_id'   => $Produto->prod_id,
                            'prod_ean'  => $Produto->prod_ean,
                            'prod_und'  => $Produto->prod_und,
                            'prod_descr'=> $Produto->prod_descr,
                            'preco_unit'=>  floatVal(str_replace(',','', $Produto->prod_preco)),
                            'qtde'      =>  floatVal(str_replace(',','', $Produto->prod_qtde)),
                            'desconto'  =>  floatVal(str_replace(',','', $Produto->prod_desconto)),
                            'total'     =>  floatVal(str_replace(',','', $Produto->prod_vlr_total)),
                            'vendedor_id' => 0
                        );
                        
                      
                        $dataProdutosOrca = html_escape($dataProdutosOrca);
                        
                        $this->core_model->insert('orcamento_produtos', $dataProdutosOrca);
                    } 
            
                    
                    $saida = array(
                         'tem_erro'=> false,
                         'orca_id' => $orca_id,
                         'vlr'     => str_replace(',','', $aTotais->totalPagar),
                         'hash_acesso' => $token,
                         'telefone'    => $aCliente->telefone
                    
                    );
                    
                        
                    if(isset($_SESSION['orca_id'])){
                        
                        
                     unset($_SESSION['orca_id']);    
                        
                    }       
                    
                    echo json_encode($saida);

                    // redirect('BalcaoV2/?orcamento='.$orca_id. '&vlr='.str_replace(',','', $aTotais->totalPagar));
                    
                }
                
        
        
        
    }
    
    
    function delete_orcamento($orca_id = NULL){

           if($orca_id){

              $orcamento = $this->core_model->get_by_id('orcamento',array('franquia'=>$_SESSION['franquia'], 
                                                                          'filial_id'=>$_SESSION['idFilial'],
                                                                          'orca_id'=>$orca_id));


              if($orcamento){


                $this->core_model->delete('orcamento_produtos', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));
                $this->core_model->delete('orcamento', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));

     
              }

           }

    }
    
    public function confirmapdv(){
         
        $data = array(
            'titulo' => 'Fatura',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $_SESSION['idFilial'], 'franquia' => $_SESSION['franquia']) ),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                
            ),
            'scripts' => array(
              'vendor/datatables/jquery.dataTables.min.js',
              'vendor/datatables/dataTables.bootstrap4.min.js',
              'vendor/datatables/app.js',
              'vendor/mask/jquery.mask.min.js',
              'vendor/mask/app.js',
              'js/demo/datatables-demo.js',  
              'vendor/sweetalert2/sweetalert2.js',
              'js/confirmapdv.js',
              'js/lctopgtocliente.js',
            ),
            'custos_pai'  => $this->core_model->get_all_order('centro_custo', array('franquia' => $_SESSION['franquia']), 'codigo'),
            
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
            
        $data['vendedores'] = $this->core_model->get_all('vendedores',array('franquia'=> $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $data['clientes'] = $this->core_model->get_all_order('clientes',array('franquia'=>$_SESSION['franquia']),'cliente_nome');
        $data['custos'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$_SESSION['franquia']),'codigo');
        $data['canalvendas'] = $this->core_model->get_all_order('vendas_canal',array('franquia'=>$_SESSION['franquia']),'descr_canal');

        if($_SESSION['franquia'] == 'LIDER' ){
            $data['logo'] = base_url('public/img/logos/liderconstrucao.jpg');
        }
      
        if($_SESSION['franquia'] == 'DAMIAO' ){
            $data['logo'] = base_url('public/img/logos/damiao.jpeg');
        }
        
        if($_SESSION['franquia'] == 'XAVIER' ){
            $data['logo'] = base_url('public/img/logos/xavier.png');
        }
        
        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/balcao/confirmabalcao');
        $this->load->view('layout/movimentos/footer');         
    
    }
    
    public function del_venda($controle = NULL){
        if (!$controle || !$this->core_model->get_by_id('vendas', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('Fatura');
        } else {

            $usuario_permissoes = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$this->session->userdata('user_id'),'filial'=>$_SESSION['idFilial']));        
            
            if($usuario_permissoes->apaga_venda != 1){
                $this->session->set_flashdata('error', 'Usuário sem permissão para Apagar Registro');
                redirect('movimentos');
            } 
            
            
            
            $venda = $this->core_model->get_by_id('vendas',array('controle'=>$controle));
            $venda_produtos = $this->core_model->get_all('vendas_produtos',array('franquia'=>$venda->franquia, 'filial_id'=>$venda->filial_id,'venda_id'=>$venda->num_fat));

            if($venda_produtos){

                    foreach ($venda_produtos as $produtos){

                        $est_atual = $this->core_model->get_by_id('estoque',array('franquia'=>$produtos->franquia,'filial_id'=>$produtos->filial_id,'prod_id'=>$produtos->prod_id));
           
                        
                        if($est_atual){
                            
                            $est_novo = $est_atual->qtde + $produtos->qtde;

                            $data['qtde'] = $est_novo;

                            $data = html_escape($data);

                            $this->core_model->update('estoque', $data, array('controle'=>$est_atual->controle));
                            
                        }
                        
                        $this->core_model->delete('vendas_produtos', array('controle'=>$produtos->controle));

                    }    
            }
            
            $this->core_model->delete('vendas', array('controle' => $controle));
            redirect('Movimentos');
            
        }

    }
    
    public function del_venda_pdv($controle = NULL){
        if (!$controle || !$this->core_model->get_by_id('vendas', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Registro não localizado');
            redirect('BalcaoV2/confirmapdv');
        } else {

            $usuario_permissoes = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$this->session->userdata('user_id'),'filial'=>$_SESSION['idFilial']));        
            
            if($usuario_permissoes->apaga_venda != 1){
                $this->session->set_flashdata('error', 'Usuário sem permissão para Apagar Registro');
                redirect('BalcaoV2/confirmapdv');
            } 
            
            
            
            $venda = $this->core_model->get_by_id('vendas',array('controle'=>$controle));
            $venda_produtos = $this->core_model->get_all('vendas_produtos',array('franquia'=>$venda->franquia, 'filial_id'=>$venda->filial_id,'venda_id'=>$venda->num_fat));

            if($venda_produtos){

                    foreach ($venda_produtos as $produtos){

                        $est_atual = $this->core_model->get_by_id('estoque',array('franquia'=>$produtos->franquia,'filial_id'=>$produtos->filial_id,'prod_id'=>$produtos->prod_id));
           
                        
                        if($est_atual){
                            
                            $est_novo = $est_atual->qtde + $produtos->qtde;

                            $data['qtde'] = $est_novo;

                            $data = html_escape($data);

                            $this->core_model->update('estoque', $data, array('controle'=>$est_atual->controle));
                            
                        }
                        
                        $this->core_model->delete('vendas_produtos', array('controle'=>$produtos->controle));

                    }    
            }
            
            $this->core_model->delete('vendas', array('controle' => $controle));
            redirect('BalcaoV2/confirmapdv');
            
        }

    }
    
    public function pesq_venda_balcao(){
        $data = array(
            'titulo' => 'Pesquisando Faturas',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        
        $data['vendedores'] = $this->core_model->get_all_order('vendedores',array('franquia'=>$data['usuario_logado']->franquia), 'nome');
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/fatura/tipo_pesq_venda');
        $this->load->view('layout/movimentos/footer');
    
    }
    
    public function rel_venda_balcao(){
        $data = array(
            'titulo' => 'Relatório Faturas',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        
        $data['vendedores'] = $this->core_model->get_all_order('vendedores',array('franquia'=>$data['usuario_logado']->franquia), 'nome');
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/fatura/tipo_rel_venda');
        $this->load->view('layout/movimentos/footer');
    
    }
    
    public function dados_pesq_venda_balcao(){
        $data = array(
            'titulo' => 'Pesquisando Faturas',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));        
        
        $dt_inicial   = $this->input->post('dt_inicial');
        $dt_final     = $this->input->post('dt_final');
        $vendedor_id  = $this->input->post('vendedor_id');
        $num_fat      = $this->input->post('num_fat');
        
        if($this->input->post('num_fat') != ''){
            
            $data['total_vendedor'] = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial'],'vendas.num_fat'=> $this->input->post('num_fat')));
            
        };
        
        if( (!$num_fat) and (!$vendedor_id) and (!$dt_inicial) and (!$dt_final) ){
            
            $data['total_vendedor'] = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial']));
            
        };
        
        if( (!$num_fat) and (!$vendedor_id) and ($dt_inicial) and ($dt_final) ){
            
            $data['total_vendedor'] = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                      'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                      'SUBSTR(vendas.dt_venda,1,10) >='=>$this->input->post('dt_inicial'),
                                                                                      'SUBSTR(vendas.dt_venda,1,10) <='=>$this->input->post('dt_final'), 
                                                                                     ));
            
        };

        
        if( (!$num_fat) and ($vendedor_id) and (!$dt_inicial) and (!$dt_final) ){
            
            $data['total_vendedor'] = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                      'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                      'vendas.vendedor_id'=> $this->input->post('vendedor_id'),
                                                                                     ));
            
        };
        
        if((!$num_fat) and ($vendedor_id) and ($dt_inicial) and ($dt_final)){
            $data['total_vendedor'] = $this->vendas_model->total_venda_vendedor(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                      'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                      'vendas.vendedor_id'=> $this->input->post('vendedor_id'),
                                                                                      'SUBSTR(vendas.dt_venda,1,10) >='=>$this->input->post('dt_inicial'),
                                                                                      'SUBSTR(vendas.dt_venda,1,10) <='=>$this->input->post('dt_final'), 
                                                                                     ));
            
        };
        
        $data['dt_inicial']   = $this->input->post('dt_inicial');
        $data['dt_final']     = $this->input->post('dt_final');
        $data['vendedor_id']  = $this->input->post('vendedor_id');
        $data['num_fat']      = $this->input->post('num_fat');
        
        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/fatura/dados_pesq_venda');
        $this->load->view('layout/movimentos/footer');
            
    }
   
    public function pesq_venda_ajax(){

        
        $vendedor_id = $this->input->get('vendedor_id');
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');


            $dados = $this->vendas_model->get_all(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                      'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                      'vendedor_id'=> $vendedor_id,
                                                                                      'dt_venda >=' => $dt_inicial,
                                                                                      'dt_venda <=' => $dt_final 
                                                                                     ));

            foreach($dados as $qry){
                                                                        
                $retorno[] = [
                    $qry->controle,
                    $qry->cliente_nome,
                    $qry->num_fat,
                    formata_data_banco_sem_hora($qry->dt_venda),
                    $qry->plano_duplicata,
                    number_format($qry->total_pagar,2),
                    number_format($qry->dinheiro,2),
                    number_format($qry->cartao,2),
                    number_format($qry->pix,2),
                    number_format($qry->vlr_duplicata,2)
                ];
                                                                            
            };
                                                                              
            $dadosvenda = [
                'data' =>$retorno
            ];
                                                                               
            echo json_encode($dadosvenda);
    }
    
    public function buscar_clientes_ajax(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
        
            $cliente = $this->input->post('cliente_nome');
            
            if($cliente){
                
                $query = $this->vendas_model->buscar_clientes_por_nome($cliente);
                
                echo json_encode($query);
                
            }
            
        }
    }

    public function buscar_clientes_dataTable(){

            $cliente = $this->input->get('cliente_nome');
            
            if($cliente){
                
                $query = $this->vendas_model->buscar_clientes_por_nome($cliente);

                foreach($query as $ln){

                    $data[] = [
                        'cliente_id'   => $ln->cliente_id,
                        'cliente_nome' => $ln->cliente_nome,
                        'cliente_cpf_cnpj'   => $ln->cliente_cpf_cnpj,
                        'cliente_xmunicipio' => $ln->cliente_xmunicipio,
                        'cliente_fone' => $ln->cliente_fone,
                        'acoes'        => 
                            "<button title='Adicionar Cliente ao Formulário' type='button' value='".$ln->cliente_id."' class='btn-pesq-add-cliente btn btn-sm btn-success'><i class='fas fa-plus-circle'></i></button>"
                    ];
                    
                }

                $aRetorno = [
                    'data' => $data
                ];

            } else {
                $aRetorno = [
                    'data' => $data[]=[]
                ];  
            }


            echo json_encode($aRetorno);
            
       
    }
    
    public function buscar_vendas_pendentes(){
        
        $tipo = $this->input->get('tipo');
        
        if($tipo == ''){
            $tipo = 'pendentes';
        }
        
        
        if($tipo == 'pendentes'){
            
            $dados = $this->core_model->get_all('vendas', array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'status_ccx' => '2'
            ));
        } else {
            $dados = $this->core_model->get_all('vendas', array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'status_ccx' => '1',
               'dt_venda' => date('Y-m-d')
            ));
        }
        
        if($dados){
            
            foreach($dados as $ln){
                
                // localiza o vendedor
                $vendedor = $this->core_model->get_by_id('vendedores', array(
                    'franquia'=>$_SESSION['franquia'],
                    'filial_id'=>$_SESSION['idFilial'], 
                    'id'=> $ln->vendedor_id
                ));
                
                if($vendedor){
                    $vendedor_nome = $vendedor->nome;
                } else {
                    $vendedor_nome = '';
                }
                
                $aDados[] = [
                    'acao'         => 
                    
                    ($tipo == 'pendentes' ? 
                    
                    '
                           <button type="button" title="Receber Venda e Lancar no Caixa" class="btn btn-sm btn-success btn-receber"  value="'.$ln->controle.'"><i class="fas fa-dollar-sign"></i></button>
                           <button type="button" title="Visualizar Venda" class="btn btn-sm btn-primary btn-view-pdv"  value="'.$ln->num_fat.'"><i class="fas fa-eye"></i></button>
                           <a title="Apagar Venda" class="btn btn-sm btn-danger"  href="'. base_url('BalcaoV2/del_venda_pdv/'.$ln->controle).'"><i class="fas fa-trash-alt"></i></a>
                    
                    '
                    :
                     '
                           <button type="button" title="Receber Venda e Lancar no Caixa" class="btn btn-sm btn-success btn-receber"  value="'.$ln->controle.'"><i class="fas fa-dollar-sign"></i></button>
                           <button type="button" title="Visualizar Venda" class="btn btn-sm btn-primary btn-view-pdv"  value="'.$ln->num_fat.'"><i class="fas fa-eye"></i></button>
                           <button type="button" title="Imprimir" class="btn btn-sm btn-dark btn-print-pdv"  value="'.$ln->num_fat.'"><i class="fas fa-print"></i></button>
                    
                    '),
                    'dt_venda'     => formata_data_banco_sem_hora($ln->dt_venda),
                    'num_fat'      => $ln->num_fat,
                    'cliente_nome' => strtoupper($ln->cliente_nome),
                    'valor'        => number_format($ln->total_pagar,2),
                    'dinheiro'        => number_format($ln->dinheiro,2),
                    'cartao'        => number_format($ln->cartao + $ln->cartao_debito,2),
                    'pix'        => number_format($ln->pix,2),
                    'duplicata'        => number_format($ln->vlr_duplicata,2),
                    'vendedor'     => $vendedor_nome
                ];
            }
        } else {
            $aDados = [];
        }
        
        $retorno = [
            
            'data' => $aDados    
        ];
        
        echo json_encode($retorno);
        
        
        
    }

    public function buscar_vendas_pendentes_totais(){
        
      
        $dados = $this->core_model->get_all('vendas', array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'status_ccx' => '1',
               'dt_venda ' => date('Y-m-d')
        ));
       
         $total     = 0;
         $dinheiro  = 0;
         $cartao    = 0;
         $pix       = 0;
         $duplicata = 0;
        
        if($dados){
            
            foreach($dados as $ln){
                
                 $total += $ln->total_pagar;
                 $dinheiro  += $ln->dinheiro;
                 $cartao    += $ln->cartao;
                 $pix       += $ln->pix;
                 $duplicata += $ln->vlr_duplicata;
               
            }
        } 
        
       
         $aDados = [
                    
                    'total'      => number_format($total,2),
                    'dinheiro'   => number_format($dinheiro,2),
                    'cartao'     => number_format($cartao,2),
                    'pix'        => number_format($pix,2),
                    'duplicata'  => number_format($duplicata,2),
                    
                ];
        
       
        echo json_encode($aDados);
        
        
        
    }
    
    public function buscar_venda(){
        
        $controle = $this->input->get('controle');
        
        $dados = $this->core_model->get_by_id('vendas', array(
           'franquia' => $_SESSION['franquia'],
           'filial_id' => $_SESSION['idFilial'],
           'controle'  => $controle
        ));
        
        $aDados = [
            'controle' => $dados->controle,
            'total_prod' => $dados->total_prod,
            'total_desconto' => $dados->total_desconto,
            'total_pagar' => $dados->total_pagar
        ];
        
        echo json_encode($dados);
        
    }
    
    public function baixarConfirma(){
        
        $post = $this->input->post();
        
        $aConfirma = [
            'operador_ccx' => $this->session->userdata('user_id'),
            'status_ccx'=> '1',
            'dinheiro'   => ($post['dinheiro'] != '' ? floatVal(str_replace(',', '', $post['dinheiro']))  : '0'), // 1,500.00
            'pix'        => ($post['pix'] != '' ? floatVal(str_replace(',', '', $post['pix'])) : '0'), 
            'cartao'     => ($post['cartao'] != '' ? floatVal(str_replace(',', '', $post['cartao'])) : '0'), 
            'vlr_duplicata'     => ($post['duplicata'] != '' ? floatVal(str_replace(',', '', $post['duplicata'])) : '0'), 
            'dinheiro_recebido' => ($post['total_recebido'] != '' ? floatVal(str_replace(',', '', $post['total_recebido'])) : '0'), //1500.00
            'troco'             => ($post['troco'] != '' ? floatVal(str_replace(',', '', $post['troco'])) : '0'),
            'dt_venda'          => date('Y-m-d')
        ];
        
        if($aConfirma['dinheiro'] != 0){
            
            $dinheiro =  $aConfirma['vlr_duplicata'] + $aConfirma['cartao'] + $aConfirma['pix'];
            $dinheiro =  $dinheiro - floatVal(str_replace(',', '', $this->input->post('total_liquido_finaliza')));
            
            $aConfirma['dinheiro'] = abs($dinheiro);
                
            
        }

        if($aConfirma['vlr_duplicata'] > 0){
            $aConfirma['cliente_id'] = $post['cliente_id'];
            $aConfirma['cliente_nome'] = $post['cliente_nome'];
        }
       
     
        // atualiza registro da venda quando a venda tiver duplicata
        
        $this->core_model->update(
            'vendas', 
            $aConfirma,
            array(
            'franquia' => $_SESSION['franquia'], 
            'filial_id'=> $_SESSION['idFilial'],
            'controle' => $post['controlePDV']
            )
        );
        
        $fatura = $this->core_model->get_by_id('vendas',array('controle'=>$post['controlePDV']));
     
        
         // lanca contas a receber
        if($fatura->vlr_duplicata > 0){

                 /*   
                    // Criando um objeto DateTime com a data de vencimento inicial
                    $data_vencimento_obj = date('Y-m-d');
                    
                    // Adicionando 30 dias à data de vencimento
                    $data_vencimento_obj->modify('+30 days');
                    
                    // Formatando a nova data de vencimento
                    $nova_data_vencimento = $data_vencimento_obj->format('Y-m-d');
                    */


                    $data_vencimento = date('Y-m-d');
                    $data_vencimento_obj = new DateTime($data_vencimento);
                    $data_vencimento_obj->add(new DateInterval('P30D'));
                    $nova_data_vencimento = $data_vencimento_obj->format('Y-m-d');



                    $dt_vcto =  $nova_data_vencimento;
                    $tipo = $this->input->post('tipo');
                    
                    $qtde_parcelas = 1;

                    $ccusto_receber = '0';
                    
                    for($i=0; $i < $qtde_parcelas; $i++){
                        $dataReceber = array(
                            'franquia' =>$_SESSION['franquia'],
                            'filial_id'=>$_SESSION['idFilial'],
                            'dt_mov'   => date('Y-m-d'),
                            'dt_vcto'  => $nova_data_vencimento,
                            'tipo_parcela' => 'Crediario',
                            'plano'        => '0+1',
                            'cliente_id'=> $fatura->cliente_id,
                            'num_fat'=> $fatura->num_fat,
                            'num_fat_filial' => $fatura->num_fat_filial,
                            'vlr_fat'=> $fatura->total_pagar,
                            'vlr_aberto'=>  $fatura->vlr_duplicata,
                            'vlr_parcela'=> $fatura->vlr_duplicata,
                            'vlr_juros'=> 0,
                            'vlr_quitado'=> 0,
                            'vlr_juros_rec'=> 0,
                            'vlr_juros_rec'=> 0,
                            'situacao'=> 1,
                            'qtde_parcelas'=> $qtde_parcelas,
                            'parcela'=> $i+1,
                            'dias_atraso'=> 0,
                            'operador_id_lcto'=> $this->session->userdata('user_id'),
                            'operador_id_quit'=> 0,
                            'operador_id_vinculado'=> 0,
                            'nome_comprador'=> '---',
                            'custo_id'=> 0 ,
                            'plano'=> $i+1,
                            'vendedor_id' => $fatura->vendedor_id
                            
                        );
                        
                        $dataReceber = html_escape($dataReceber);
                        
                        $this->core_model->insert('controle_receber', $dataReceber);
                     
                    }
                    
                }

        
                $a = [
                    'status'   => '200', // acesso negado, sem permissão para alteracao
                    'venda_id' => $fatura->num_fat
                ];

                echo json_encode($a);

        
        
                // redirect('BalcaoV2/imprimir?num_fat=' . $fatura->num_fat);
       
    }
    
    
    public function imprimir($venda_id = NULL)
    {

        $data = array(
            'titulo' => 'Imprimir Fatura',
            'venda_id' => $venda_id,
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),

            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'js/venda.js',
                'js/atalhos_imprimir_fatura.js'
            ),

        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('movimentos/balcao/imprimir');
        $this->load->view('layout/cadastros/footer');
    }
    
    public function totaliza_fretes(){
        
      
        
        $dados = $this->core_model->get_all('vendas', array(
           'franquia' => $_SESSION['franquia'],
           'filial_id' => $_SESSION['idFilial'],
           'dt_venda'  => date('Y-m-d')
        ));
        
        $frete =0;
    
        if($dados){
            
            foreach($dados as $ln){
                
                $frete += floatVal($ln->total_frete);
                
            }
            
        }
    
        $aDados = [
            'frete' => number_format($frete)
        ];
        
        echo json_encode($aDados);
        
    }
    
    public function itens_venda(){
        
        $venda_id = $this->input->get('venda');
        
        $venda = $this->core_model->get_all('vendas_produtos', array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id' => $_SESSION['idFilial'],
                    'venda_id'  => $venda_id
                    ));
                    
                    
        if($venda){
            
            foreach($venda as $ln){
                
                $retorno[] = [
                    
                    'id'    => $ln->prod_id,
                    'ean'   => $ln->prod_ean,
                    'descr' => $ln->prod_descr,
                    'und'   => $ln->prod_und,
                    'preco' => number_format($ln->preco_unit,2),
                    'qtde'  => $ln->qtde,
                    'total'  => number_format( floatval($ln->preco_unit) * floatVal($ln->qtde),2 ),
                    'desconto'  => $ln->desconto,
                    'totalproduto' => number_format($ln->total,2)
                ];
                
                
            }
            
            $aRetorno = [
                
                'data' => $retorno    
            ];
            
        } else {
            $retorno[] =[];
            
            $aRetorno = [
               'data' => $retorno    
            ];
        }     
        
        echo json_encode($aRetorno);
    }
    
    public function add_sangria()
    {

       
        $parametros = elements(
            array(
                'referente',
                'dt_mov'
            ),
            $this->input->post()
        );

        
        $operador = $this->core_model->get_by_id('users', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id') ));
        
        $parametros['operador_nome']       = strtoupper($operador->first_name . ' ' . $operador->last_name);
        $parametros['operador_controle']   = $operador->id;
        $parametros['supervisor_controle'] = 0;
        $parametros['supervisor_nome']     = $this->input->post('sangria_supervisor');
        
        $parametros['tipo_sangria']   = 'Caixa';
        $parametros['franquia']       = $_SESSION['franquia'];
        $parametros['filial_id']      = $_SESSION['idFilial'];

        $tipo_pgto =  $this->input->post('tipo_pgto');
        $complemento_pgto = $this->input->post('complemento_pgto');
        $vlr_pgto = $this->input->post('vlr_pgto');
        $qtde_pgto = count($tipo_pgto);
        $vlr_total = 0;

        for ($i = 0; $i < $qtde_pgto; $i++) {

            $vlr_total +=  str_replace(',', '', $vlr_pgto[$i]);

            if ($tipo_pgto[$i] == 'Dinheiro') {
                $parametros['dinheiro'] = str_replace(',', '', $vlr_pgto[$i]);
                $parametros['compl_dinheiro'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Cartao') {
                $parametros['cartao'] = str_replace(',', '', $vlr_pgto[$i]);
                $parametros['compl_cartao'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Transferencia') {
                $parametros['transferencia'] = str_replace(',', '', $vlr_pgto[$i]);
                $parametros['compl_transferencia'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Deposito') {
                $parametros['deposito'] = str_replace(',', '', $vlr_pgto[$i]);
                $parametros['compl_deposito'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Pix') {
                $parametros['pix'] = str_replace(',', '', $vlr_pgto[$i]);
                $parametros['compl_pix'] = $complemento_pgto[$i];
            }
        }

        $parametros['valor'] = $vlr_total;


        $parametros['horario'] = date('H:i:s');

        $parametros = html_escape($parametros);

        $this->core_model->insert('sangrias', $parametros);


        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $file_name = 'Sangria&nbsp;' . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
                $html .=       '<style>';
                $html .=       ' @page{ '
                      .        ' margin-top: 10%;'
              //        .        ' margin-bottom: 40%;'
                      .        ' margin-left: -1%;'
                      .        ' margin-right: 1%;'
                      .        '}';
                $html .=       ' table{ '
                        .        ' margin-left: 2px;'
                        .        ' margin-right: 2px;'
                        .        '}';      
                $html .=       '<style>';    
                $html .=       '<title>sangria do caixa</title>';
                $html .=   '</head>';
        $html .=   '<body>';

        $html .=        '<table  border="1px solid #ddd"> ';
        $html .=           '<tr>';
        $html .=              '<td style="text-align:center">'
            . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
            . '<span style="font-size:12px">'
            . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
            . '</span>'
            . '</td>';
        $html .=            '</tr>';

        $html .=            '<tr>';
        $html .=              ' <td style="font-size:12px"> '
            . '    <strong> Data : ' . formata_data_banco_sem_hora($parametros['dt_mov']) . '</strong><br/>'
            . '    <strong> Valor: </strong><br>'
            . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format(str_replace(',', '', $parametros['valor']), 2) . '</strong></p>'
            . '</td>';
        $html .=            '</tr>';

        $html .=            '<tr>';
        $html .=                '<td> '
            . '<p style="text-align:center"><strong style="text-align:center; font-size: 24px">RECIBO SANGRIA</strong><br>(&nbsp;Sangria de Caixa)&nbsp;</p>'
            . '<strong><br> <strong>Operador:&nbsp;</strong> ' . $parametros['operador_nome'] . '<br><strong>Supervisor:&nbsp;</strong> ' . $parametros['supervisor_nome'] . '<br/>'
            . '</td>';
        $html .=            '</tr>';


        // meio de pagamento

        $html .=            '<tr>';
        $html .=                '<td> '
            .                       '<table width="100%" cellspacing="0">'
            .                       '<thead style="font-weight:bold; font-size: 12px;">'
            .                       '   <tr> '
            .                       '      <th>Meio Pgto</th> '
            .                       '      <th>Complemento</th> '
            .                       '      <th style="text-align:right">Valor</th> '
            .                       '   </tr>'
            .                       '</thead>';
        $html .=                       '<tbody style="font-size:12px">';

        for ($i = 0; $i < $qtde_pgto; $i++) {


            $html .=                       '   <tr> ';
            $html .=                       '      <th>' . $tipo_pgto[$i] . '</th> ';
            $html .=                       '      <th>' . $complemento_pgto[$i] . '</th> ';
            $html .=                       '      <th style="text-align:right">' . $vlr_pgto[$i] . '</th> ';
            $html .=                       '   </tr>';
        };



        $html .=                       '</tbody>'
            .                       '</table>'
            . '<br>'


            . '<strong>Correspondente a(ao):</strong><br>'
            . $parametros['referente'] . '<br/>'
            . '</td>';
        $html .=            '</tr>';

        $html .=            '<tr>';
        $html .=                '<td width="260px" style="text-align:Center"> '
            . '<br><br><strong>__________________________</strong><br>'
            . 'Operador<br>'
            . $parametros['operador_nome']

            . '<br><br><strong>__________________________</strong><br>'
            . 'Supervisor<br>'
            . $parametros['supervisor_nome']
            . '</td>';
        $html .=            '</tr>';



        $html .= '</table>';

        $html .= '</body>';
        $html .= '</html>';

        //  echo $html;

        $this->pdf->createPDF($html, $file_name, false);
    }
    
    public function listarFretes(){
        
        
        
        $fretes = $this->core_model->get_all('vendas', array(
            'franquia' =>$_SESSION['franquia'], 
            'filial_id'=>$_SESSION['idFilial'],
            'dt_venda' => date('Y-m-d'),
            'total_frete >' => 0
        ));
        
        if($fretes){
            
            foreach($fretes as $ln){
                $aFretes[] = [
                    'cliente_nome' => strtoupper($ln->cliente_nome),
                    'total_frete'  => number_format($ln->total_frete,2),
                    'obs'          => $ln->obs
                ];
            }
            
        } else {
            
            $aFretes = [];
            
        }
        
        $retorno = [
            
            'data' => $aFretes
        ];
        
        echo json_encode($retorno);
        
        
    }
  
    public function listarDuplRecebidas(){
        
         $dados_contas_recebidas = $this->Caixa_model->duplicatas_recebidas(array(
            'caixa.franquia' => $_SESSION['franquia'],
            'users.franquia' => $_SESSION['franquia'],
            'caixa.filial_id' => $_SESSION['idFilial'],
            'caixa.dt_mov' => date('Y-m-d'),
            'caixa.cliente_id > ' => '0'
        ));
        
        if ($dados_contas_recebidas) {
            foreach ($dados_contas_recebidas as $cta) {
                $contas_recebidas[] = [
                    'cliente_id' => $cta->cliente_id,
                    'cliente_nome' => $cta->nome,
                    'vlr_quitado' => number_format($cta->total, 2),
                    'dinheiro' => number_format($cta->dinheiro, 2),
                    'cartao' => number_format($cta->cartao, 2),
                    'pix' => number_format($cta->pix, 2),
                ];
            }
        } else {
            $contas_recebidas = [];
        }

        $retorno = [
            'data' => $contas_recebidas
        ];
        
        echo json_encode($retorno);
        
    }

    
    public function resumoCCX(){
        
            $V_total     = 0;
            $V_dinheiro  = 0;
            $V_cartao    = 0;
            $V_pix       = 0;
            $V_duplicata = 0;
            $V_duplicatas_Recebidas = 0;
            
            $frete       = 0;
        
            $D_total     = 0;
            $D_dinheiro  = 0;
            $D_pix       = 0;

            $S_total     = 0;
            $S_dinheiro  = 0;
            $S_pix       = 0;

            // buscar entradas Vendas
            $vendas = $this->core_model->get_all('vendas', array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'status_ccx' => '1',
               'dt_venda ' => date('Y-m-d')
            ));
       
            
            if($vendas){
                
                foreach($vendas as $ln){
                    
                     $V_total += $ln->total_pagar;
                     $V_dinheiro  += $ln->dinheiro;
                     $V_cartao    += $ln->cartao;
                     $V_pix       += $ln->pix;
                     $V_duplicata += $ln->vlr_duplicata;
                   
                }
            } 
            
            //Buscar Despesas
            $despesas = $this->core_model->get_all('caixa',array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'dt_mov' => date('Y-m-d'),
               'tipo_mov' => 'Despesas'
            ));
        
            if($despesas){
             
                foreach($despesas as $ln){
             
             
                     $D_total     += $ln->valor;
                     $D_dinheiro  += $ln->dinheiro;
                     $D_pix       += $ln->pix;
                     
                };
        
            
            }
            
            // Buscar Sangrias
            $qrySangriasCCx = $this->core_model->get_all('sangrias', array(
                    'sangrias.franquia'     => $_SESSION['franquia'],
                    'sangrias.filial_id'    => $_SESSION['idFilial'],
                    'sangrias.tipo_sangria' => 'Caixa',
                    'sangrias.dt_mov'       => date('Y-m-d'),
            ));
        
        
            if($qrySangriasCCx){
        
               foreach($qrySangriasCCx as $ln){
             
                     $S_total     += $ln->valor;
                     $S_dinheiro  += $ln->dinheiro;
                     $S_pix       += $ln->pix;
                  
               }
            }
                
                
            // fretes
            $fretes = $this->core_model->get_all('vendas', array(
            'franquia' =>$_SESSION['franquia'], 
            'filial_id'=>$_SESSION['idFilial'],
            'dt_venda' => date('Y-m-d'),
            'total_frete >' => 0
             ));
        
            if($fretes){
            
                foreach($fretes as $ln){
                    
                    $frete += $ln->total_frete; 
                
                }

            } 

            //duplicatas recebidas
            $dados_contas_recebidas = $this->Caixa_model->duplicatas_recebidas(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'users.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'caixa.dt_mov' => date('Y-m-d'),
                'caixa.cliente_id > ' => '0'
            ));
            
            
            $total_cta_recebidas      = 0;
            $total_cta_receb_dinheiro = 0;
            $total_cta_receb_cartao   = 0;
            $total_cta_receb_pix      = 0;

            if ($dados_contas_recebidas) {
                foreach ($dados_contas_recebidas as $cta) {

                    $contas_recebidas[] = array(
                        'cliente_id' => $cta->cliente_id,
                        'cliente_nome' => $cta->nome,
                        'operador'     => $cta->operador,
                        'vlr_quitado' => number_format($cta->total, 2),
                        'dinheiro' => number_format($cta->dinheiro, 2),
                        'cartao' => number_format($cta->cartao, 2),
                        'pix' => number_format($cta->pix, 2),
                    
                    );

                    $total_cta_recebidas += $cta->total;

                    $total_cta_receb_dinheiro += $cta->dinheiro;
                    $total_cta_receb_cartao += $cta->cartao;
                    $total_cta_receb_pix += $cta->pix;
                  
                  
                }

                $V_total     += $total_cta_recebidas;
                $V_dinheiro  += $total_cta_receb_dinheiro;
                $V_cartao    += $total_cta_receb_cartao;
                $V_pix       += $total_cta_receb_pix;

            } else {
                $total_cta_recebidas = 0;
                $contas_recebidas = [];
            }
            
            
            $saidas_total = floatVal($D_total) + floatVal($S_total) + floatVal($frete); 
            $saidas_dinheiro = floatVal($D_dinheiro) + floatVal($S_dinheiro); 
            $saidas_pix = floatVal($D_pix) + floatVal($S_pix);
            
       
            $aDados = [
                        
                        'total'      => number_format($V_total,2),
                        'dinheiro'   => number_format($V_dinheiro,2),
                        'cartao'     => number_format($V_cartao,2),
                        'pix'        => number_format($V_pix,2),
                        'duplicata'  => number_format($V_duplicata,2),
                        
                        'd_total'      => number_format(floatVal($D_total) + floatVal($S_total) ,2),
                        'd_dinheiro'   => number_format(floatVal($D_dinheiro) + floatVal($S_dinheiro),2),
                        'd_pix'        => number_format(floatVal($D_pix) + floatVal($S_pix),2),
                      
                        's_total'      => number_format(floatVal($V_total) - floatVal($saidas_total) ,2),
                        's_cartao'     => number_format($V_cartao,2),
                        's_dinheiro'   => number_format(floatVal($V_dinheiro) - floatVal($saidas_dinheiro),2),
                        's_pix'        => number_format(floatVal($V_pix) - floatVal($saidas_pix),2),
                        's_duplicata'  => number_format($V_duplicata,2),

                        'dupl_recebidas' => number_format($total_cta_recebidas,2)
                        
            ];
            
           
            echo json_encode($aDados);
            
        
        
    }
 


}    