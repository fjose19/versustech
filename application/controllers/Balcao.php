<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Balcao extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }
        
        $this->load->model('vendas_model');


        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }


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
              'js/vbalcao.js',
              'js/clientes.js',
              'js/endereco.js',
              'js/modaladd.js'
            )
            
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
            
        $data['vendedores'] = $this->core_model->get_all('vendedores',array('franquia'=> $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $data['clientes'] = $this->core_model->get_all_order('clientes',array('franquia'=>$_SESSION['franquia']),'cliente_nome');
        $data['custos'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$_SESSION['franquia']),'codigo');
        $data['canalvendas'] = $this->core_model->get_all_order('vendas_canal',array('franquia'=>$_SESSION['franquia']),'descr_canal');


        if($_SESSION['franquia'] == 'LIDER' || $_SESSION['franquia'] == 'DAMIAO' ){
            if($_SESSION['franquia'] == 'LIDER' ){
                $data['logo'] = base_url('public/img/logos/liderconstrucao.jpg');
            }
            if($_SESSION['franquia'] == 'DAMIAO' ){
                $data['logo'] = base_url('public/img/logos/damiao.jpeg');
            }
        } else {
            $data['logo'] = base_url('public/img/index/versus_200x100.fw.png');
        }


        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/balcao/index');
        $this->load->view('layout/movimentos/footer');         
           
    }
    
    public function imprimir ($venda_id = NULL){
        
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
              'js/venda.js' 
                
            ),
            
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        
        echo '<pre>';
        print_r($data);
        exit();
        
        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/fatura/imprimir');
        $this->load->view('layout/movimentos/footer');        
        
    }
    
    public function pdf_venda($venda_id = NULL){
        if(!$venda_id || !$this->core_model->get_by_id('vendas',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            
            $venda  = $this->vendas_model->get_by_id(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial'],'vendas.num_fat'=>$venda_id));
            $cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$venda->cliente_id)); 
            $produtos_venda = $this->vendas_model->get_all_produtos(array('vendas_produtos.franquia'=>$_SESSION['franquia'],'vendas_produtos.filial_id'=>$_SESSION['idFilial'],'vendas_produtos.venda_id'=>$venda_id));
            $duplicatas = $this->core_model->get_all_order('controle_receber',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id, 'dt_vcto'));
            $canal = $this->core_model->get_by_id('vendas_canal',array('franquia'=>$_SESSION['franquia'],'canal_id'=>$venda->origem_fatura));
            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;


            $file_name = 'Fatura&nbsp;'.$venda_id.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Faturamento</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px; border:1px solid" colspan="5">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' Facebook:&nbsp;'. $filial->filial_facebook .'&nbsp;&nbsp; Instagram: &nbsp;'. $filial->filial_instagran .'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</td>';

            $html .=              ' <td style="width: 30%; font-size:14px; border:1px solid"> '
                                 .'    <strong>Fat. nº '.$venda->num_fat.'</strong><br/>'
                                 .'    <strong> Data : '.formata_data_banco_sem_hora($venda->dt_venda).'</strong><br/>'
                                 .'    <strong> Vend.: '.$venda->nome.''
                                 .'</td>';
            
            $html .=            '</tr>';

            if($cliente){
            
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center; font-size:12px; border:1px solid"> '
                                           .'<strong>Cliente: '.$cliente->cliente_id .'&nbsp;-'.$cliente->cliente_nome.'</strong><br/>'
                                           .'CPF: '.$cliente->cliente_cpf_cnpj. '&nbsp; RG:' .$cliente->cliente_rg_ie. 'Fone: ' .$cliente->cliente_fone.'<br/>'
                                           .'End: '.$cliente->cliente_endereco . '&nbsp; Bairro:' .$cliente->cliente_bairro . '&nbsp; Cidade:' .$cliente->cliente_xmunicipio . '/'.$cliente->cliente_uf
                                       .'</td>';

                $html .=            '</tr>';

            } else {
              
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center; font-size:12px; border:1px solid"> '
                                           .'<strong>Cliente: 0 &nbsp;-'.$venda->cliente_nome.'</strong><br/>'
                                           .'CPF: '.$venda->cliente_cpf_cnpj.' &nbsp; RG:000000000 &nbsp; Fone: 00 0000-0000<br/>'
                                           .'End: &nbsp; Bairro:'.$filial->filial_bairro.' &nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.''
                                       .'</td>';

                $html .=            '</tr>';

            }
            
            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">'
                                       .'<p>'
                                             
                                            .'<p><div style="float:left; width:20%">Canal Fat.:&nbsp;&nbsp;</div> <div style="float:left; width:20%; text-align:right; "> '. $canal->descr_canal.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Dinheiro.........:</div><div style="float:left; width:25%; text-align:right; "> '. $venda->dinheiro.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Plano.........:&nbsp;&nbsp;</div> <div style="float:left; width:30%; text-align:right; "> '. $venda->plano_duplicata.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Cartao.............:</div><div style="float:left; width:25%; text-align:right; "> '. $venda->cartao.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Entrada......:&nbsp;&nbsp;R$</div> <div style="float:left; width:30%; text-align:right; "> '. $entrada.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Bancário.........:</div><div style="float:left; width:30%; text-align:right; "> '. $venda->bancario. ' - '.$venda->tipo_bancario.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Restante....:&nbsp;&nbsp;R$</div> <div style="float:left; width:30%; text-align:right;"> '. $venda->vlr_duplicata.'</div></p> <br/>'
                                       .'</p>'
                                       
                                    .'</td>';
            
            
            $html .=               '<td colspan="3" style="font-size:14px; border:1px solid">'
                                       .'<p>'
                                            .'<p><div style="float:left; width:50%">Total Produtos..:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right; " > '. $venda->total_prod.'</div></p><br>'
                                            .'<p><div style="float:left; width:50%">Descontos.........:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right; "> '. $venda->total_desconto.'</div></p> <br>'
                                            .'<p><div style="float:left; width:50%">Total a Pagar....:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right;"> '. $venda->total_pagar.'</div></p> <br/>'
                                       .'</p>'     
                                   .'</td>';
            $html .=            '</tr>';
            
            $html .=            '<tr>';
            $html .=               '<td width="4%" style="border:1px solid">Codigo</td>';
            $html .=               '<td width="68%" style="text-align:center; border:1px solid">Descrição</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Und</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">P.Unit.</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Qtde</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">Total</td>';
            $html .=             ' </tr>';

            

            

            foreach ($produtos_venda as $produtos){
            
            $html .=    '<tr>';
            $html .=       '<td width="4%" style="text-align:center; font-size:12px; border:1px solid">'.$produtos->prod_id.'</td>';
            $html .=       '<td width="68%" style="font-size:12px; border:1px solid">'.$produtos->prod_descr.'</td>';
            $html .=       '<td width="4%" style="text-align:center;  font-size:12px; border:1px solid">'.$produtos->prod_und.'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px; border:1px solid">'.$produtos->preco_unit.'</td>';
            $html .=       '<td width="4%" style="text-align:right;   font-size:12px; border:1px solid">'.$produtos->qtde.'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px; border:1px solid">'.$produtos->total.'</td>';
            $html .=    '</tr>';
                
            }
            
            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">';
           
            if($duplicatas){
            
            $html .=                   '<p>'
                                             
                                            .'<p><div style="float:left; width:100%; text-align:center">Duplicatas a Pagar</div> </p> <br>'
                                            .'<p><div style="float:left; width:100%; text-align:left">Tipo Cobrança '. str_repeat('&nbsp;', 10) .'Vencimento' . str_repeat('&nbsp;', 10) . 'Valor a Pagar &nbsp;&nbsp;</div> </p> <br>'
                                       .'</p>';
                                       foreach ($duplicatas as $duplicata){
                
            $html .=                           '<p> <div style="float:left; width:25%"> ' .$duplicata->tipo_parcela .'</div> <div style="float:left; width:20%"> '. formata_data_banco_sem_hora($duplicata->dt_vcto) . '</div> <div  style="float:left; width:18%; text-align:right">'.number_format($duplicata->vlr_parcela, 2) . '</div></p><br/>';
                                           
                                           
                                       };
            };      
                                       
            $html .=            '</td>';
            
            
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">';
            $html .=                        '<p><div style="float:left; width:100%">Estou ciente e acordado com a compra dos produtos acima relacionados e sua forma de pagamento!</div></p><br/><br/><br/><br/><br/><br/>'
                                            .'<p><div style="float:left; width:100%; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Cliente</div></p> <br/>'
                                   .'</td>';
            $html .=            '</tr>';
            
            
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
          //  echo $html;
            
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

            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;
            
            $file_name = 'Fatura'.$venda_id.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            
            $html  = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Faturamento</title>';  
            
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
                                 
                    
                                 .'    <strong> Emissão : '. formata_data_banco_com_hora($venda->dt_venda).'</strong>&nbsp;&nbsp;&nbsp;'
                                 .'    <strong>Fat. nº '.$venda->num_fat.'</strong><br/>'
                                 .'    <strong> Vend.: '.$venda->nome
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
                                           .'<strong>Cliente: 0 &nbsp;-'.$venda->cliente_nome.'</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';

            }
            
            $html .=        '</table> ';
            
            $html .=        '<table width="265px"> ';
            
            
            $html .=            '<tr>';
            $html .=               '<td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">Codigo&nbsp;&nbsp;  Descrição '. str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4).'Preco '.str_repeat("&nbsp;", 4).'  Qtde. &nbsp;&nbsp; Und. '.str_repeat("&nbsp;", 4).' Total</td>';
            $html .=            ' </tr>';

            foreach ($produtos_venda as $produtos){
            
            $html .=    '<tr>';
            $html .=       '<td colspan="6" width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">'
                           .'<div style="text-align:left">'.$produtos->prod_id.'&nbsp;&nbsp;'.$produtos->prod_descr.'</div>'
                           . number_format($produtos->venda_produto_valor_unitario,2) .str_repeat("&nbsp;", 5).''
                           . $produtos->qtde.str_repeat("&nbsp;", 1).''
                           . $produtos->prod_und_varejo.str_repeat("&nbsp;", 5).''
                           . number_format($produtos->venda_valor_total,2).'</td>';
                    
            $html .=    '</tr>';
                
            }
            
            $html .=            '<tr>';
            $html .=               '<td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>';
            $html .=            ' </tr>';

            $html .=            '<tr>';
            $html .=               '<td colspan="3" width="90%" style=" font-size:10px; font-family: sans-serif">'
                                        .'Total Produtos<br/> '
                                        .'Descontos<br/> '
                                        .'Total Pagar </td>';
            $html .=               '<td colspan="3" width="90%" style=" font-size:10px; text-align:right">'
                                        . number_format($venda->total_prod,2).'<br/> '
                                        . number_format($venda->total_desconto,2).'<br/> '
                                        . number_format($venda->total_pagar,2).'</td>';
            $html .=            ' </tr>';

            $html .=            '<tr>';
            $html .=               '<td colspan="6" width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;"></td>';
            $html .=            ' </tr>';

            if($duplicatas){
                                
                $html .=            '<tr>';
            $html .=               '<td colspan="6" style="font-size:10px; font-family: sans-serif">'
                                       .'<p>'
                                             
                                            .'<p><div style="float:left; width:20%">Origem Fat:&nbsp;&nbsp;</div> <div style="float:left; width:20%; text-align:right; "> '. $venda->origem_fatura.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Dinheiro.........:</div><div style="float:left; width:25%; text-align:right; "> '. $venda->dinheiro.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Plano.........:&nbsp;&nbsp;</div> <div style="float:left; width:30%; text-align:right; "> '. $venda->plano_duplicata.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Cartao.............:</div><div style="float:left; width:25%; text-align:right; "> '. $venda->cartao.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Entrada......:&nbsp;&nbsp;R$</div> <div style="float:left; width:30%; text-align:right; "> '. $entrada.'</div> <div style="float:left; width:10%; text-align:left; ">&nbsp;&nbsp;&nbsp;&nbsp;Bancário.........:</div><div style="float:left; width:30%; text-align:right; "> '. $venda->bancario. ' - '.$venda->tipo_bancario.'</div></p> <br>'
                                            .'<p><div style="float:left; width:10%">Restante....:&nbsp;&nbsp;R$</div> <div style="float:left; width:30%; text-align:right;"> '. $venda->vlr_duplicata.'</div></p> <br/>'
                                       .'</p>'
                                       
                                    .'</td>';
            
            $html .=            '</tr>';

            }            
            
            $html .=            '<tr>';
            $html .=               '<td colspan="6" style="font-size:10px; border-top:1px solid; font-family: sans-serif;">';
           
            if($duplicatas){
                
            
            $html .=                   '<p>'
                                             
                                            .'<p><div style="float:left; width:100%; text-align:center; font-family: sans-serif;">Duplicatas a Pagar</div> </p> <br>'
                                            .'<p><div style="float:left; width:100%; text-align:left; font-family: sans-serif;">Tipo Cobrança '. str_repeat('&nbsp;', 10) .'Vencimento' . str_repeat('&nbsp;', 10) . 'Valor a Pagar &nbsp;&nbsp;</div> </p> <br>'
                                       .'</p>';
                                       foreach ($duplicatas as $duplicata){
            $html .=                           '<p> <div style="float:left; font-family: sans-serif; width:30%"> ' .$duplicata->tipo_parcela .'</div> <div style="float:left; width:20%"> '. formata_data_banco_sem_hora($duplicata->dt_vcto) . '</div> <div  style="float:left; width:18%; text-align:right">'.number_format($duplicata->vlr_parcela, 2) . '</div></p><br/>';
                                           
                                       };
                                       
            $html .=               '</td>';

            $html .=            '</tr>';          
            
            
            $html .=            '<tr>';            
            
            $html .=               '<td colspan="6" style="font-size:12px; font-family: sans-serif;">';
            $html .=                        '<p><div style="float:left; width:100%; font-family: sans-serif;">Estou ciente e acordado com a compra dos produtos acima relacionados e sua forma de pagamento!</div></p><br/><br/><br/><br/><br/><br/>'
                                            .'<p><div style="float:left; width:100%; font-family: sans-serif; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Cliente</div></p> <br/>'
                                   .'</td>';
            $html .=            '</tr>';
                                                   
                                       
                                       
            };      
                                       
            
            
            
            $html .= '</table>';
            
            $html .= '<strong>'. str_repeat('&nbsp;',20).'Até a Volta...</strong>';
            
            
            
            
            $html .= '</body>';
            $html .= '</html>';
            
            
            
            $this->pdf->createPDFCupom($html, $file_name, false);
            
        }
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
                    'cliente_id',
                    'vendedor_id',
                    'dt_venda',
                    'plano_duplicata',
                    'origem_fatura',
                    'tipo_crediario',
                    'obs'
                    ), $this->input->post()
                );
                
                
                  // busca dados do cliente para ser adicionado
                
                if($this->input->post('cliente_id') > 0){
                    $dados_cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=> $this->input->post('cliente_id')));
               
                    $data['cliente_cpf_cnpj'] = $dados_cliente->cliente_cpf_cnpj;
                    $data['cliente_nome'] = $dados_cliente->cliente_nome;
                } else {
                    $data['cliente_cpf_cnpj'] = $this->input->post('cliente_cpf_cnpj');
                    $data['cliente_nome'] = $this->input->post('cliente_nome');
                }
                
                
                $data['total_prod'] = str_replace(',','', $this->input->post('total_prod'));
                $data['total_desconto'] = str_replace(',','', $this->input->post('total_desconto'));
                $data['total_pagar'] = str_replace(',','', $this->input->post('total_pagar'));
                
                $data['situacao'] = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                $data['status_ccx'] = 1; // 1-Autorizado Ccx, 2-Pendente ccx
                $data['operador_digitacao'] = $this->session->userdata('user_id');
                
                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];
                $data['vlr_duplicata'] = $this->input->post('total_receber');


                // Prepara meios de pagamento
                $tipo_pgto_entrada =  $this->input->post('tipo_pgto_entrada');
                $complemento_pgto_entrada =  $this->input->post('complemento_pgto_entrada');
                $vlr_pgto_entrada =  $this->input->post('vlr_pgto_entrada');
                $ccusto_pgto_entrada =  $this->input->post('ccusto_pgto_entrada');

                if($tipo_pgto_entrada){
                    $qtde_pgto = count($tipo_pgto_entrada);
        
                    $data['centro_custo'] = $ccusto_pgto_entrada[0]; 
    
                    for ($i = 0; $i < $qtde_pgto; $i++) {
            
                        if ($tipo_pgto_entrada[$i] == 'Dinheiro') {
                            $data['dinheiro'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data['compl_dinheiro'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Cartao') {
                            $data['cartao'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data['compl_cartao'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Transferencia') {
                            $data['transferencia'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data['compl_transf'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Deposito') {
                            $data['deposito'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data['compl_deposito'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Pix') {
                            $data['pix'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data['compl_pix'] = $complemento_pgto_entrada[$i];
                        }
                    }
                }
     
        
                // prepara lancamentos tabela produtos
                
                $qtde_itens = count($this->input->post('prod_id'));
                
                $data['qtde_itens'] = $qtde_itens;
                
                 $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'vendas', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
 
                if(!empty($ult_reg)){
                   $num_venda = $ult_reg->num_fat + 1; 
                } else {
                   $num_venda = 1;
                }
                
                $data['num_fat'] = $num_venda;
                
                $data = html_escape($data);
                
                $this->core_model->insert('vendas', $data);
                
                // gravar produtos da Venda
                
                $prod_id = $this->input->post('prod_id');
                $prod_descr = $this->input->post('prod_descr');
                $prod_preco = $this->input->post('prod_preco');
                $prod_qtde = $this->input->post('prod_qtde');
                $desconto = $this->input->post('prod_desconto');
                $total = $this->input->post('prod_vlr_total');
                $entrega = $this->input->post('entrega');
                
                for($i = 0; $i < $qtde_itens; $i++){
                    
                    $data = array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'venda_id' => $num_venda,
                        'prod_id'=> $prod_id[$i],
                        'prod_descr'=> $prod_descr[$i],
                        'preco_unit'=> str_replace(',','',$prod_preco[$i]),
                        'qtde'=> $prod_qtde[$i],
                        'desconto'=> str_replace(',','',$desconto[$i]),
                        'total'=> str_replace(',','',$total[$i]),
                        'entrega'=> $entrega[$i]
                    );
                    $data['dt_venda'] = date('Y-m-d', $this->input->post('dt_venda'));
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
                if(!empty($this->input->post('vlr_parcela'))){

                    $vlr_parcela = $this->input->post('vlr_parcela');
                    $dt_vcto = $this->input->post('dt_vcto');
                    $tipo = $this->input->post('tipo');
                    
                    $qtde_parcelas = count($vlr_parcela);

                    $ccusto_receber = $this->input->post('ccusto_receber');


                    // atualiza registro da venda quando a venda tiver duplicata
                      
                    $data_venda = array(
                        'ccusto_duplicata' => $ccusto_receber[0]
                    );

                    $this->core_model->update('vendas',$data_venda, array('franquia'=>$_SESSION['franquia'], 'num_fat'=>$num_venda));
                    
                    for($i=0; $i < $qtde_parcelas; $i++){
                        $data = array(
                            'franquia'=>$_SESSION['franquia'],
                            'filial_id'=>$_SESSION['idFilial'],
                            'dt_mov'=> $this->input->post('dt_venda'),
                            'dt_vcto'=> $dt_vcto[$i],
                            'tipo_parcela'=> $tipo[$i],
                            'plano'=> $this->input->post('plano'),
                            'cliente_id'=> $this->input->post('cliente_id'),
                            'num_fat'=> $num_venda,
                            'vlr_fat'=> str_replace(',','',$this->input->post('total_pagar')),
                            'vlr_aberto'=>  str_replace('','', $vlr_parcela[$i]),
                            'vlr_parcela'=> str_replace('','', $vlr_parcela[$i]),
                            'vlr_juros'=> 0,
                            'vlr_quitado'=> 0,
                            'vlr_juros_rec'=> 0,
                            'vlr_juros_rec'=> 0,
                            'situacao'=> 1,
                            'qtde_parcelas'=> $qtde_parcelas,
                            'parcela'=> $i+1,
                            'dias_atraso'=> 0,
                            'operador_controle_lcto'=> $this->session->userdata('user_id'),
                            'operador_controle_quit'=> 0,
                            'operador_controle_vinculado'=> 0,
                            'nome_comprador'=> '---',
                            'controle_quit'=> 0,
                            'controle_custo'=> $ccusto_receber[$i] ,
                            'plano'=> $this->input->post('plano')
                            
                        );
                        
                        $data = html_escape($data);
                        
                        $this->core_model->insert('controle_receber', $data);
                     
                    }
                    
                }

                // lança entrada da venda ou venda a vista no caixa
                // Prepara meios de pagamento
                $tipo_pgto_entrada =  $this->input->post('tipo_pgto_entrada');
                if($tipo_pgto_entrada){

                    if($this->input->post('cliente_id') > 0){
                        $dados_cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=> $this->input->post('cliente_id')));
                   
                        $data_ccx['tipo_doc'] = 'CPF';
                        $data_ccx['doc'] = $dados_cliente->cliente_cpf_cnpj;
                        $data_ccx['nome'] = strtoupper($dados_cliente->cliente_nome);
                    } else {
                        $data_ccx['tipo_doc'] = 'CPF';
                        $data_ccx['doc'] = $this->input->post('cliente_cpf_cnpj');
                        $data_ccx['nome'] = strtoupper($this->input->post('cliente_nome'));
                    }
    
                    $controle_custo =  $this->input->post('ccusto_pgto_entrada');
                    $data_ccx['custo_controle'] = $controle_custo[0];
                    $custo = $this->core_model->get_by_id('centro_custo',array('franquia'=>$_SESSION['franquia'],'controle'=> $controle_custo[0]));
    
                    $data_ccx['referente'] =  $custo->descricao . ' Fatura n° ' . $num_venda;
                    $data_ccx['dt_mov'] = $this->input->post('dt_venda');
                    $data_ccx['operador_id'] = $this->session->userdata('user_id');
                    $data_ccx['tipo_mov'] = 'Receitas';
                    $data_ccx['franquia'] = $_SESSION['franquia'];
                    $data_ccx['filial_id'] = $_SESSION['idFilial'];
                    $data_ccx['valor'] = str_replace(',','',$this->input->post('total_entrada'));
                    $complemento_pgto_entrada =  $this->input->post('complemento_pgto_entrada');
                    $vlr_pgto_entrada =  $this->input->post('vlr_pgto_entrada');
                    $qtde_pgto = count($tipo_pgto_entrada);
     
                    for ($i = 0; $i < $qtde_pgto; $i++) {
            
                        if ($tipo_pgto_entrada[$i] == 'Dinheiro') {
                            $data_ccx['dinheiro'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data_ccx_['dinheiro_compl'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Cartao') {
                            $data_ccx['cartao'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data_ccx['cartao_compl'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Transferencia') {
                            $data_ccx['transferencia'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data_ccx['transferencia_compl'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Deposito') {
                            $data_ccx['deposito'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data_ccx['deposito_compl'] = $complemento_pgto_entrada[$i];
                        }
                        if ($tipo_pgto_entrada[$i] == 'Pix') {
                            $data_ccx['pix'] = str_replace(',', '', $vlr_pgto_entrada[$i]);
                            $data_ccx['pix_compl'] = $complemento_pgto_entrada[$i];
                        }
                    }
            
                    $data_ccx = html_escape($data_ccx);
            
                    $this->core_model->insert('ccx_despesas', $data_ccx);
        
                }

                redirect('fatura/imprimir/'.$num_venda);
                
            } else {
                echo 'deu Erro';
                
            }; 
        
        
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

    
    // Controller Orcamentos
    
    public function add_orcamento(){
        if(!$this->input->is_ajax_request()){
            exit('Ação Não Permitida');
        } else {
        
            $this->form_validation->set_rules('obs', '', 'max_length[400]');

            if ($this->form_validation->run()) {

                $data = elements(array(
                    'cliente_nome',
                    'cliente_cpf_cnpj',
                    'origem_fatura',
                    'tipo_crediario'
                    ), $this->input->post()
                );
                
                
                  // busca dados do cliente para ser adicionado
                
                $data['orca_obs'] = $this->input->post('obs');
                $data['orca_dt'] = $this->input->post('dt_venda');
                $data['orca_vendedor_id'] = $this->input->post('vendedor_id');

                $data['orca_total_prod'] = str_replace(',','', $this->input->post('total_prod'));
                $data['orca_total_desc'] = str_replace(',','', $this->input->post('total_desconto'));
                $data['orca_total_pagar'] = str_replace(',','', $this->input->post('total_pagar'));
                
                $data['orca_status'] = 1; // 1-Efetuada, 2-Espera, 3-Cancelada
                $data['orca_operador_id'] = $this->session->userdata('user_id');
                
                $data['franquia'] = $_SESSION['franquia'];
                $data['filial_id'] = $_SESSION['idFilial'];
                
                $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'orcamento', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
 
                if(!empty($ult_reg)){
                   $num_venda = $ult_reg->orca_id + 1; 
                } else {
                   $num_venda = 1;
                }
                
                $data['orca_id'] = $num_venda;
                
                $data = html_escape($data);
                
                $this->core_model->insert('orcamento', $data);
                
                // gravar produtos da Venda

                $qtde_itens = count($this->input->post('prod_id'));
                
                $prod_id = $this->input->post('prod_id');
                $prod_descr = $this->input->post('prod_descr');
                $prod_preco = $this->input->post('prod_preco');
                $prod_qtde = $this->input->post('prod_qtde');
                $desconto = $this->input->post('prod_desconto');
                $total = $this->input->post('prod_vlr_total');
                $entrega = $this->input->post('entrega');
                
                for($i = 0; $i < $qtde_itens; $i++){
                    
                    
                    $data = array(
                        'franquia' => $_SESSION['franquia'],
                        'filial_id' => $_SESSION['idFilial'],
                        'orca_id' => $num_venda,
                        'prod_id'=> $prod_id[$i],
                        'prod_descr'=> $prod_descr[$i],
                        'preco_unit'=> $prod_preco[$i],
                        'qtde'=> $prod_qtde[$i],
                        'desconto'=> $desconto[$i],
                        'total'=> $total[$i] - $desconto[$i],
                    );
                    $data['vendedor_id'] = $this->input->post('vendedor_id');
                    
                    $data = html_escape($data);
                    
                    $this->core_model->insert('orcamento_produtos', $data);
                } 
        
                
                $saida[] = array(
                     'orca_id' => $num_venda
                );
                
                echo json_encode($saida);
                
            }
    
        }
    }
}    