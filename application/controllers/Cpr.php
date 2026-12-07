<?php

defined('BASEPATH') or exit('Ação não Permitida');

class Cpr extends CI_Controller
{


    private  $usuario_permissoes;


    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('Caixa_model');
        $this->load->model('Receber_model');

        date_default_timezone_set('America/Sao_Paulo');


        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }
        
        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );

        if($this->usuario_permissoes->caixa_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }

    }

    public function index()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'css/menu.css',
                    'css/cadastros/m-cadastros.css'
                ),
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }


            $this->load->view('layout/header', $data);
            $this->load->view('financeiro/pg_financeiro');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }
   
  
    public function auxiliares()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'css/cadastros/m-cadastros.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                ),
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            );

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }


            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('financeiro/pg_tabelas');
            $this->load->view('layout/cadastros/footer');
        } else {
            redirect('login');
        }
    }

    public function ccx()
    {

        if ($this->ion_auth->logged_in()) {

            $data = array(
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                    'css/menu.css',
                    'css/tabela.css',
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/mask/jquery.mask.min.js',
                    'vendor/datatables/app.js',
                    'vendor/mask/app.js',
                    'vendor/sweetalert2/sweetalert2.js',
                    'js/cpr.js'
                ),
                'custos_pai'  => $this->core_model->get_all_order('centro_custo', array('franquia' => $_SESSION['franquia']), 'codigo'),
            );

            if($this->usuario_permissoes->caixa_index != '1'){
                
                 redirect('alertas/permissaoacesso/0/0');
                
            }

            $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
            $data['idFilial'] = $this->input->post('idFilial');

            if (!is_null($data['idFilial'])) {


                $filial = $this->core_model->get_by_id('filial', array('franquia' => $data['usuario_logado']->franquia, 'filial_id' => $data['idFilial']));

                $_SESSION['idFilial'] = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            }


            $this->load->view('layout/header', $data);
            $this->load->view('financeiro/caixa/index');
            $this->load->view('layout/footer');
        } else {
            redirect('login');
        }
    }

    public function dadosccx()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $periodo = $this->input->get('periodo');
        $tipo = $this->input->get('tipo');

        $total_cta_recebidas = 0;
        $total_cta_receb_dinheiro = 0;
        $total_cta_receb_cartao = 0;
        $total_cta_receb_pix = 0;
        $total_cta_receb_deposito = 0;
        $total_cta_receb_transferencia = 0;

        $totalCanceladas = 0;

        $moeda_dinheiro = 0;
        $moeda_cartao = 0;
        $moeda_pix = 0;
        $moeda_deposito = 0;
        $moeda_transferencia = 0;

        $moeda_despesa_dinheiro = 0;
        $moeda_despesa_cartao = 0;
        $moeda_despesa_pix = 0;
        $moeda_despesa_deposito = 0;
        $moeda_despesa_transferencia = 0;
        
        $total_despesas =0;

        $sangria_dinheiro = 0;
        
        $sangria_ccx = 0;
      

        if ($periodo == 0) {

            $resumo_rec_vendedor = $this->Caixa_model->resumo_receitas_caixa_vendedor(array(
                'vendas.franquia' => $_SESSION['franquia'],
                'vendas.filial_id' => $_SESSION['idFilial']
            ));

            $contas_recebidas = $this->Receber_model->cta_receber_pagas(array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $resumo_despesas_ccusto = $this->Caixa_model->resumo_despesas_ccusto(array('caixa.franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $sangria_vendedor = $this->Caixa_model->resumo_sangria_vendedor(array(
                'sangrias.franquia' => $_SESSION['franquia'],
                'sangrias.filial_id' => $_SESSION['idFilial'],
                'sangrias.tipo_sangria' => 'Vendas'
            ));
        }
        if ($periodo == 1) {

            $resumo_rec_vendedor = $this->Caixa_model->resumo_receitas_caixa_vendedor(array(
                'vendas.franquia' => $_SESSION['franquia'],
                'vendas.filial_id' => $_SESSION['idFilial'],
                'vendas.dt_venda >=' => $dt_inicial,
                'vendas.dt_venda <=' => $dt_final,
                'vendas.situacao' => 1
              
            ));
            
          
            // calcula totais do vendedor
            $dinheiro = 0;
            $cartao = 0;
            $duplicata = 0;
            $qtde = 0;
            $pix = 0;
            $sangria = 0;
            $total_pagar =0;

            if($resumo_rec_vendedor){
                foreach($resumo_rec_vendedor as $lnVendedor){
                
                    // busca sangrias do Vendedor
                   $sangria_vendedor = $this->Caixa_model->resumo_sangria_vendedor(array(
                       'sangrias.franquia' => $_SESSION['franquia'],
                       'sangrias.filial_id' => $_SESSION['idFilial'],
                       'sangrias.vendedor_id' => $lnVendedor->vendedor_id,
                       'sangrias.tipo_sangria' => 'Vendas',
                       'sangrias.dt_mov >=' => $dt_inicial,
                       'sangrias.dt_mov <=' => $dt_final
                   ));
                   
                   if($sangria_vendedor){
                      
                      $vlrSangria = $sangria_vendedor[0]->sangria;                
                       
                   } else {
                      $vlrSangria = 0;    
                   }
                   
                   $saldoVendedor = floatVal($vlrSangria) - floatVal($lnVendedor->dinheiro);
                   
                   if($saldoVendedor >= 0){
                       $situacao = 'positivo';
                   }
                   
                    if($saldoVendedor < 0){
                       $situacao = 'negativo';
                   }
                   
                   
                   $totalVendedor = floatVal($lnVendedor->dinheiro) + floatVal($lnVendedor->cartao) + floatVal($lnVendedor->pix) + floatVal($lnVendedor->duplicata);
                   
                   $aVendasVendedores[] = array(
                   
                        'vendedor_id'    => $lnVendedor->vendedor_id,  
                        'vendedor_nome'  => $lnVendedor->vendedor_nome,
                        'cartao'         => number_format($lnVendedor->cartao,2),
                        'deposito'       => number_format($lnVendedor->deposito,2),
                        'dinheiro'       => number_format($lnVendedor->dinheiro,2),
                        'duplicata'      => number_format($lnVendedor->duplicata,2),
                        'pix'            => number_format($lnVendedor->pix,2),
                        'qtde'           => $lnVendedor->qtde,
                        'total_pagar'    => number_format($totalVendedor,2),
                        'transferencia'  => number_format($lnVendedor->transferencia,2),
                        'sangria'        => number_format($vlrSangria,2),
                        'saldo'          => number_format($saldoVendedor,2),
                        'situacao'       => $situacao
                       
                   );
                   
                   $dinheiro += floatVal($lnVendedor->dinheiro);
                   $cartao += floatVal($lnVendedor->cartao);
                   $pix += floatVal($lnVendedor->pix);
                   $duplicata += floatVal($lnVendedor->duplicata);
                   $sangria += floatVal($vlrSangria);
                   $total_pagar += floatVal($lnVendedor->total_pagar);
                   
                   $qtde += $lnVendedor->qtde;
                   
                   $sangria_dinheiro += floatVal($vlrSangria);
                   
               }
             
            } else {
                $aVendasVendedores[] = [];
            }
            
            
         
            //Totais Vendedores
            
            $totalTemp = floatVal($dinheiro) + floatVal($cartao) + floatVal($pix) + floatVal($duplicata);
            
            
            $aTotaisVendedores = array(
                
                'qtde' => $qtde,
                'dinheiro' => number_format($dinheiro,2),
                'cartao'   => number_format($cartao,2),
                'pix'      => number_format($pix,2),
                'duplicata'=> number_format($duplicata,2),
                'totalpagar' => number_format($totalTemp,2),
                'sangria'  => number_format($sangria,2),
                
            );
            
            
            // Vendas Canceladas
            $resumo_canceladas_vendedor = $this->Caixa_model->resumo_receitas_caixa_vendedor(array(
                'vendas.franquia' => $_SESSION['franquia'],
                'vendas.filial_id' => $_SESSION['idFilial'],
                'vendas.dt_venda >=' => $dt_inicial,
                'vendas.dt_venda <=' => $dt_final,
                'vendas.situacao' => 0
              
            ));
            
            if($resumo_canceladas_vendedor){
                
                foreach($resumo_canceladas_vendedor as $lnVendedor){
             
                    $aVendasCanceladasVendedores[] = array(
                    
                         'vendedor_id'    => $lnVendedor->vendedor_id,  
                         'vendedor_nome'  => $lnVendedor->vendedor_nome,
                         'cartao'         => number_format($lnVendedor->cartao,2),
                         'dinheiro'       => number_format($lnVendedor->dinheiro,2),
                         'duplicata'      => number_format($lnVendedor->duplicata,2),
                         'pix'            => number_format($lnVendedor->pix,2),
                         'qtde'           => $lnVendedor->qtde,
                         'total_pagar'    => number_format($lnVendedor->total_pagar,2),
                     
                    );
                    
                    $dinheiro += floatVal($lnVendedor->dinheiro);
                    $cartao += floatVal($lnVendedor->cartao);
                    $pix += floatVal($lnVendedor->pix);
                    $duplicata += floatVal($lnVendedor->duplicata);
                    $total_pagar += floatVal($lnVendedor->total_pagar);
                    
                    $qtde += $lnVendedor->qtde;

                    $totalCanceladas += $lnVendedor->total_pagar;
                    
                }
                
                //Totais Canceladas Vendedores
                $aTotaisCanceladasVendedores = array(
                    
                    'qtde' => $qtde,
                    'dinheiro' => number_format($dinheiro,2),
                    'cartao'   => number_format($cartao,2),
                    'pix'      => number_format($pix,2),
                    'duplicata'=> number_format($duplicata,2),
                    'totalpagar' => number_format($dinheiro + $cartao + $pix + $duplicata,2),
                );
                
                
            } else {
                
                    $aVendasCanceladasVendedores = [];
                    $aTotaisCanceladasVendedores = [];

                    $totalCanceladas = 0;
                
            }
       
            
            
         
       
            $dados_contas_recebidas = $this->Caixa_model->duplicatas_recebidas(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'users.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'caixa.dt_mov >=' => $dt_inicial,
                'caixa.dt_mov <=' => $dt_final,
                'caixa.cliente_id > ' => '0'
            ));
            
            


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
            } else {
                $contas_recebidas = [];
            }
            
            $resumo_despesas_ccusto = $this->Caixa_model->resumo_despesas_ccusto(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'caixa.dt_mov >=' => $dt_inicial,
                'caixa.dt_mov <=' => $dt_final,
                'caixa.tipo_mov' => 'Despesas'
            ));


            if (isset($resumo_despesas_ccusto)) {
                foreach ($resumo_despesas_ccusto as $moeda_ccusto) {

                    if ($moeda_ccusto->tipo_mov == 'Receitas') {

                        $moeda_dinheiro += $moeda_ccusto->dinheiro;
                        $moeda_cartao += $moeda_ccusto->cartao;
                        $moeda_pix += $moeda_ccusto->pix;
                        $moeda_deposito += $moeda_ccusto->deposito;
                        $moeda_transferencia += $moeda_ccusto->transferencia;
                    } else {
                        $moeda_despesa_dinheiro += $moeda_ccusto->dinheiro;
                        $moeda_despesa_cartao += $moeda_ccusto->cartao;
                        $moeda_despesa_pix += $moeda_ccusto->pix;
                        $moeda_despesa_deposito += $moeda_ccusto->deposito;
                        $moeda_despesa_transferencia += $moeda_ccusto->transferencia;
                        
                       
                    }
                }
            }

        }
        
        $despesas = $this->core_model->get_all('caixa',array(
           'franquia' => $_SESSION['franquia'],
           'filial_id' => $_SESSION['idFilial'],
           'dt_mov >=' => $dt_inicial,
           'dt_mov <=' => $dt_final,
           'tipo_mov' => 'Despesas'
        ));
        
        if($despesas){
            
            foreach($despesas as $ln){
                $aDespesas[] = array(
                    'controle' => $ln->controle,
                    'nome' => strtoupper($ln->nome),
                    'referente' => $ln->referente,
                    'valor'     => number_format($ln->valor,2),
                    'dinheiro'  => number_format($ln->dinheiro,2),
                    'pix'       => number_format($ln->pix,2),
                    'cartao'    => number_format($ln->cartao,2)
                );
                
                $total_despesas += $ln->valor;
            }
            
            
        } else {
            $aDespesas = [];
        }
        
        
        // Sangrias Caixa
        $qrySangriasCCx = $this->core_model->get_all('sangrias', array(
                    'sangrias.franquia' => $_SESSION['franquia'],
                    'sangrias.filial_id' => $_SESSION['idFilial'],
                    'sangrias.tipo_sangria' => 'Caixa',
                    'sangrias.dt_mov >=' => $dt_inicial,
                    'sangrias.dt_mov <=' => $dt_final  
        ));
        
        
        if($qrySangriasCCx){
        
           foreach($qrySangriasCCx as $ln){
               
               $aSangriasCCx[] = array(
                  'controle'   => $ln->controle,
                  'valor'      => number_format( $ln->valor,2),
                  'operador'   => $ln->operador_nome,
                  'supervisor' => strtoupper( $ln->supervisor_nome ),
                  'referente'  => $ln->referente,
                  'data'       => formata_data_banco_sem_hora($ln->dt_mov),
                  'horario'    => $ln->horario,
                  
                );
               
                $sangria_ccx += $ln->valor;
           }    
            
            
        } else {
            $aSangriasCCx = [];
        }
        
        
         $totalCcx = floatVal($sangria_dinheiro) + floatVal($total_cta_receb_dinheiro);
         $saldoCcx = ( floatVal($total_despesas) + floatVal($sangria_ccx) ) - floatVal($totalCcx);
      

        $a = array(
            'vendedores' => $aVendasVendedores,
            'totaisVendedores' => $aTotaisVendedores,
            'vendasCanceladas' => $aVendasCanceladasVendedores,
            'totaisVendasCanceladas' => $aTotaisCanceladasVendedores,
            'totalDespesaDinheiro'   => number_format( $total_despesas,2),
            'totalCaixa'             => number_format( $totalCcx ,2 ),
            'saldoCaixa'             => number_format( $saldoCcx,2 ),
            'despesas'               => $aDespesas,
            'cta_recebidas'          => $contas_recebidas,
            'sangriasCCx'            => $aSangriasCCx,
            'totalSangrias'          => number_format($sangria_ccx,2),
            'totalDuplicatas'        => number_format($total_cta_recebidas,2),
            'totalCanceladas'        => number_format($totalCanceladas,2)
           
        );

        if($tipo == 'consulta'){
            echo json_encode($a);
        };
        
        if($tipo == 'relatorio'){

            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
            $operador = $this->core_model->get_by_id('users', array('id'=>$this->session->userdata('user_id')));
            $file_name = 'Relatorio_Resumo_ccx_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];
    
            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Relatório Caixa Resumido</title>';
            $html .=   '</head>';
            $html .=   '<body>';
    
            $html .= '<p align="center">';
    
            $html .=              '<span style="font-size:12px; text-align:center">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</span><br>';
    
            $html .=              ' <span style="font-size:14px; text-align:center"> '
                . '    <strong> Relatório Caixa Resumido </strong><br/>'
                . '    <strong> Operador (' . $operador->first_name . ' '. $operador->last_name . ') </strong> <br>'
                . '    <strong> Periodo : ' . formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final) . '</strong><br/>'
    
                . '</span>';
    
            $html .= '</p>';
            $html .= 'Resumo Vendedor:</br>';

            $html .=        '<table width="100%"> ';
            $html .=            '<tr>';
            $html .=               '<td width="40%" style="font-size:12px; font-weight: bold;">Vendedor</td>';
            $html .=               '<td width="5%" style="text-align:center; font-size:12px;  font-weight: bold;">Qtde</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Duplicatas</td>';
            $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Sangrias</td>';
            $html .=             ' </tr>';
    
            $html .=            '<tr>';
            $html .=               '<td width="100%" colspan="9"><hr></td>';
            $html .=             ' </tr>';
    
            $total_valor = 0;
            $total_dinheiro = 0;
            $total_cartao = 0;
            $total_pix = 0;
            $total_duplicatas = 0;
            $total_sangrias = 0;
    
            foreach ( $a['vendedores'] as $vendedor ) {
    
    
    
                $total_valor    += floatVal($vendedor['total_pagar']);
                $total_dinheiro += floatVal($vendedor['dinheiro']);
                $total_cartao   += floatVal($vendedor['cartao']);
                $total_pix      += floatVal($vendedor['pix']);
                $total_duplicatas += floatVal($vendedor['duplicata']);
                $total_sangrias   += floatVal($vendedor['sangria']);
    
    
                $html .=    '<tr>';
                $html .=       '<td width="30%" style="font-size:12px;">' . $vendedor['vendedor_nome'] . '</td>';
                $html .=       '<td width="5%"  style="text-align:center; font-size:12px;">' . $vendedor['qtde'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['total_pagar'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['dinheiro'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['cartao'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['pix'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['duplicata'] . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $vendedor['sangria'] . '</td>';
                $html .=    '</tr>';
            }
    
            $html .=        '<tr>';
            $html .=           '<td width="100%" colspan="9"><hr></td>';
            $html .=        ' </tr>';
    
            $html .=    '<tr>';
            $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . $a['totaisVendedores']['totalpagar'] . '</td>';
            $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . $a['totaisVendedores']['dinheiro'] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a['totaisVendedores']['cartao'] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a['totaisVendedores']['pix'] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a['totaisVendedores']['duplicata'] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a['totaisVendedores']['sangria']  . '</td>';
            $html .=    '</tr>';
    
    
    
            $html .= '</table>';
            
            $html .= '<br><br>';

            if(isset($a['ccusto'])){

                $html .= '<br><br>';
                $html .=        '<table width="100%"> ';
                $html .=            '<tr>';
                $html .=               '<td width="50%" >';
                $html .=                    '<fieldset style="border: 1px solid green; width: 100%"> ';
                $html .= '                      <legend>Resumo Centro de Custos</legend> ';
                $html .=                       '<table width="100%"> ';
                $html .=                          '<tr>';
                $html .=                             '<td width="40%" style="font-size:12px; font-weight: bold;">Custo</td>';
                $html .=                             '<td width="30%" style="text-align:center; font-size:12px;  font-weight: bold;">Receitas</td>';
                $html .=                             '<td width="30%" style="text-align:center; font-size:12px;  font-weight: bold;">Despesas</td>';
                $html .=                          '</tr>';

                    $qtde = count($a['ccusto']);
                    $qtde = $qtde - 1;
        
                    for( $i = 0; $i < $qtde; $i++) {
        
                    $html .=                      '<tr>';
                    $html .=                         '<td width="40%" style="font-size:12px;">' . $a['ccusto'][$i]->centro_custo . '</td>';
        
                        if($a['ccusto'][$i]->tipo_mov == 'Receitas'){
                            $html .=                 '<td width="30%" style="text-align:right;  font-size:12px;">' . number_format($a['ccusto'][$i]->valor,2) . '</td>';
                        } else {
                            $html .=                 '<td width="30%" style="text-align:right;  font-size:12px;">' . number_format($a['ccusto'][$i]->valor,2) . '</td>';
                        }
        
                    $html .=                       '</tr>';
        
                    }

                    $dpl_recebidas = end($a['ccusto']);
                    if($dpl_recebidas != ''){
        
                        $html .=                    '<tr>';
                        $html .=                       '<td width="60%" style="font-size:12px;">' . $dpl_recebidas->centro_custo . '</td>';
                        $html .=                       '<td width="20%" style="text-align:right;  font-size:12px;">' . number_format($dpl_recebidas->valor,2) . '</td>';
                        $html .=                   '</tr>';

                    }
        
                    $html .=                   '</table>';
                    $html .=                '</fieldset>';

            $html .=                   '</td>';
            $html .=                   '<td width="50%" >';
            $html .=                       '<fieldset style="border: 1px solid green; width: 100%"> ';
            $html .=                       '<legend>Resumo de Moedas</legend> ';
            $html .=                           '<table width="100%"> ';
            $html .=                           '<tr>';
            $html .=                              '<td width="40%" style="font-size:12px; font-weight: bold;">Moeda</td>';
            $html .=                              '<td width="20%" style="text-align:center; font-size:12px;  font-weight: bold;">Receitas</td>';
            $html .=                              '<td width="20%" style="text-align:center; font-size:12px;  font-weight: bold;">Despesas</td>';
            $html .=                              '<td width="20%" style="text-align:center; font-size:12px;  font-weight: bold;">Sangrias</td>';
            $html .=                           '</tr>';

            if(isset($a['moedas'])){
                
                $qtde_moedas = count($a['moedas']);
                $qtde_moedas = $qtde_moedas - 1;
    
                for( $i = 0; $i < $qtde_moedas; $i++) {
    
                $html .=                       '<tr>';
                $html .=                           '<td width="40%" style="font-size:12px;">' . $a['moedas'][$i]['moeda'] . '</td>';
                $html .=                           '<td width="20%" style="text-align:right;  font-size:12px;">' . number_format($a['moedas'][$i]['receita'],2) . '</td>';
                $html .=                           '<td width="20%" style="text-align:right;  font-size:12px;">' . number_format($a['moedas'][$i]['despesa'],2) . '</td>';
                $html .=                           '<td width="20%" style="text-align:right;  font-size:12px;">' . number_format($a['moedas'][$i]['sangria'],2) . '</td>';
                $html .=                       '</tr>';
    
                }
    
            }

            $html .=                           '</table>';
            $html .=                       '</fieldset>';
            $html .=                   '</td>';
            $html .=                '</tr>';
            
            $html .=            '</table>';
    
            }
            
            $html .= '</body>';
            $html .= '</html>';
    

            $this->pdf->createPDF($html, $file_name, false);
            exit();
    
        };


        
    }

    public function delete_sangria()
    {
        $controle = $this->input->post('controle');

        $this->core_model->delete('sangrias', array('controle' => $controle));

        echo json_encode('ok');
    }

    public function listagem_sangria_vendedor()
    {
        $vendedor_id = $this->input->get('vendedor_id');
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');

        $sangria = $this->core_model->get_all_order('sangrias', array(
            'franquia' => $_SESSION['franquia'],
            'filial_id' => $_SESSION['idFilial'],
            'vendedor_id' => $vendedor_id,
            'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
            'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
        ), 'dt_mov');

        if ($sangria) {
            foreach ($sangria as $row) {

                $vendedor = $this->core_model->get_by_id('vendedores',array(
                    'franquia' => $_SESSION['franquia'],
                    'filial_id' => $_SESSION['idFilial'],
                    'id' => $row->vendedor_id
                ));


                 $html = ' <div class="row">';
                 $html .='               <fieldset class="col-12" style="background-color:#F5F5F5">';
                 $html .='                 <div class="row">';   
                 $html .='                 <div class="col-sm-12 col-md-6 col-lg-6">';     
                 $html .='                   <table width="100%" style="font-size:12px">';
                 $html .='                       <tr>';
                 $html .='                           <td style="font-weight:bold">Operador</td>';
                 $html .='                           <td style="font-weight:bold">Supervisor</td>';
                 $html .='                           <td style="font-weight:bold">Data</td>';
                 $html .='                       </tr>';
                 $html .='                       <tr>';
                 $html .='                           <td style="font-weight:bold; color:blue">'.$vendedor->nome.'</td>';
                 $html .='                           <td style="font-weight:bold; color:blue">'.$row->supervisor_nome.'</td>';
                 $html .='                           <td style="font-weight:bold;color:blue">'.formata_data_banco_sem_hora($row->dt_mov) . ' ' . $row->horario.'</td>';
                 $html .='                       </tr>';
                 $html .='                   </table>';
                 $html .='                  </div>';
                 $html .='                  <div class="col-sm-12 col-md-6 col-lg-6">';     
                 $html .='                   <table width="100%" style="font-size:12px">';
                 $html .='                       <tr>';
                 $html .='                          <td style="font-weight:bold; text-align:right; width:25%">Valor</td>';
                 $html .='                          <td style="font-weight:bold; text-align:right; width:25%">Dinheiro</td>';
                 $html .='                          <td style="font-weight:bold; text-align:right; width:25%">Pix</td>';
                 $html .='                          <td style="font-weight:bold; text-align:right; width:25%">Cartão</td>';
                 $html .='                       </tr>';
                 $html .='                       <tr>';
                 $html .='                          <td style="font-weight:bold; color:#A52A2A; text-align:right; width:25%">'.number_format($row->valor, 2).'</td>';
                 $html .='                          <td style="font-weight:bold; color:#FF4500; text-align:right; width:25%">'.number_format($row->dinheiro, 2).'</td>';
                 $html .='                          <td style="font-weight:bold; color:#FF4500; text-align:right; width:25%">'.number_format($row->cartao, 2).'</td>';
                 $html .='                          <td style="font-weight:bold; color:#FF4500; text-align:right; width:25%">'.number_format($row->pix, 2).'</td>';
                 $html .='                       </tr>';
                 $html .='                   </table>';
                 $html .='                  </div>';
                 $html .='                  </div>';
                 $html .='               </fieldset>'; 
                 $html .='           </div>';


                 $a[] = [
                    'controle' => $html
                 ];

          
            }

            $dadossangria = [
                'data' => $a
            ];

            echo json_encode($dadossangria);
        } else {

            $dadossangria = [
                'data' => $sangria
            ];

            echo json_encode($dadossangria);
        }
    }

    public function listagem_sangria_usuario()
    {
        $moeda = $this->input->get('moeda');
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');

        if ($moeda == 'Dinheiro') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'dinheiro > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'Cartao') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'cartao > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'Pix') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'pix > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'Deposito') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'deposito >' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'Transferência') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'transferencia > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };

        if ($sangria) {
            foreach ($sangria as $row) {

                $a[] = [
                    $row->controle,
                    $row->operador_nome,
                    $row->supervisor_nome,
                    formata_data_banco_sem_hora($row->dt_mov) . ' ' . $row->horario,
                    number_format($row->valor, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                    '-',
                ];
            }

            $dadossangria = [
                'data' => $a
            ];

            echo json_encode($dadossangria);
        } else {

            $dadossangria = [
                'data' => $sangria
            ];

            echo json_encode($dadossangria);
        }
    }

    public function listagem_sangria_usuario_pdf()
    {
        $moeda = strtolower($this->input->get('moeda'));
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');

        if ($moeda == 'dinheiro') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'dinheiro > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'cartao') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'cartao > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'pix') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'pix > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'deposito') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'deposito >' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };
        if ($moeda == 'transferência') {
            $sangria = $this->core_model->get_all_order('sangrias', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'vendedor_id' => 0,
                'operador_controle' => $this->session->userdata('user_id'),
                'transferencia > ' => 0,
                'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final
            ), 'dt_mov');
        };

        foreach ($sangria as $row) {

            $a[] = [
                $row->controle,
                $row->operador_nome,
                $row->supervisor_nome,
                formata_data_banco_sem_hora($row->dt_mov) . ' ' . $row->horario,
                number_format($row->valor, 2),
                number_format($row->dinheiro, 2),
                number_format($row->cartao, 2),
                number_format($row->pix, 2),
                number_format($row->deposito, 2),
                number_format($row->transferencia, 2),
                '-',
            ];
        }

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        $file_name = 'Listagem_Sangrias_Moedas_' . $moeda . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Imprimindo Listagem Despesas Moedas</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .= '<p align="center">';

        $html .=              '<span style="font-size:12px; text-align:center">'
            . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
            . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
            . '</span><br>';

        $html .=              ' <span style="font-size:14px; text-align:center"> '
            . '    <strong> Listagem Despesas por Moeda </strong><br/>'
            . '    <strong> Moeda (' . $moeda . ') </strong> <br>'
            . '    <strong> Periodo : ' . formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final) . '</strong><br/>'

            . '</span>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        $html .=            '<tr>';
        $html .=               '<td width="40%" style="font-size:12px; font-weight: bold;">Operador</td>';
        $html .=               '<td width="5%" style="text-align:center; font-size:12px;  font-weight: bold;">Supervisor</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Dt.mov</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Deposito</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Transferencia</td>';
        $html .=             ' </tr>';

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $total_valor = 0;
        $total_dinheiro = 0;
        $total_cartao = 0;
        $total_pix = 0;
        $total_deposito = 0;
        $total_transferencia = 0;

        $qtde = count($a);
        for ($i = 0; $i < $qtde; $i++) {

            $total_valor += floatval(str_replace(',', '', $a[$i][4]));
            $total_dinheiro += floatval(str_replace(',', '', $a[$i][5]));
            $total_cartao += floatval(str_replace(',', '', $a[$i][6]));
            $total_pix += floatval(str_replace(',', '', $a[$i][7]));
            $total_deposito += floatval(str_replace(',', '', $a[$i][8]));
            $total_transferencia += floatval(str_replace(',', '', $a[$i][9]));


            $html .=    '<tr>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][1] . '</td>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][2] . '</td>';
            $html .=       '<td width="5%" style="text-align:center;  font-size:12px;">' . $a[$i][3] . '</td>';
            $html .=       '<td width="5%" style="text-align:right;   font-size:12px;">' . $a[$i][4] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][5] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][6] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][7] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][8] . '</td>';
            $html .=    '</tr>';
        }

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $html .=    '<tr>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_valor, 2) . '</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_dinheiro, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_cartao, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_pix, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_deposito, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_transferencia, 2) . '</td>';
        $html .=    '</tr>';



        $html .= '</table>';

        $html .= '</body>';
        $html .= '</html>';

        // echo $html;

        $this->pdf->createPDF($html, $file_name, false);
    }

    public function listagem_despesas_moedas()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $moeda = $this->input->get('moeda');


        if ($moeda == 'Dinheiro') {

            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'dinheiro > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'Cartao') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'cartao > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'Pix') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'pix > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'Deposito') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'deposito > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'Transferência') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'transferencia > ' => 0
            ), 'dt_mov');
        }


        if ($despesas_moedas) {

            foreach ($despesas_moedas as $row) {

                $a[] = [
                    $row->controle,
                    $row->nome,
                    $row->referente,
                    formata_data_banco_sem_hora($row->dt_mov),
                    number_format($row->valor, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                    '-',
                ];
            }

            $dadosDespesas = [
                'data' => $a
            ];

            echo json_encode($dadosDespesas);
        } else {

            $dadosDespesas = [
                'data' => $despesas_moedas
            ];

            echo json_encode($dadosDespesas);
        }
    }

    public function listagem_despesas_moedas_pdf()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $moeda = strtolower($this->input->get('moeda'));


        if ($moeda == 'dinheiro') {

            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'dinheiro > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'cartao') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'cartao > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'pix') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'pix > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'deposito') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'deposito > ' => 0
            ), 'dt_mov');
        }
        if ($moeda == 'transferência') {
            $despesas_moedas = $this->core_model->get_all_order('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
                'tipo_mov' => 'Despesas',
                'operador_id' => $this->session->userdata('user_id'),
                'transferencia > ' => 0
            ), 'dt_mov');
        }

        foreach ($despesas_moedas as $row) {

            $a[] = [
                $row->controle,
                $row->nome,
                $row->referente,
                formata_data_banco_sem_hora($row->dt_mov),
                number_format($row->valor, 2),
                number_format($row->dinheiro, 2),
                number_format($row->cartao, 2),
                number_format($row->pix, 2),
                number_format($row->deposito, 2),
                number_format($row->transferencia, 2),
                '-',
            ];
        }



        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        $file_name = 'Listagem_Despesas_Moedas_' . $moeda . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Imprimindo Listagem Despesas Moedas</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .= '<p align="center">';

        $html .=              '<span style="font-size:12px; text-align:center">'
            . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
            . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
            . '</span><br>';

        $html .=              ' <span style="font-size:14px; text-align:center"> '
            . '    <strong> Listagem Despesas por Moeda </strong><br/>'
            . '    <strong> Moeda (' . $moeda . ') </strong> <br>'
            . '    <strong> Periodo : ' . formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final) . '</strong><br/>'

            . '</span>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        $html .=            '<tr>';
        $html .=               '<td width="40%" style="font-size:12px; font-weight: bold;">Favorecido</td>';
        $html .=               '<td width="5%" style="text-align:center; font-size:12px;  font-weight: bold;">Referente</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Dt.mov</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Deposito</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Transferencia</td>';
        $html .=             ' </tr>';

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $total_valor = 0;
        $total_dinheiro = 0;
        $total_cartao = 0;
        $total_pix = 0;
        $total_deposito = 0;
        $total_transferencia = 0;

        $qtde = count($a);
        for ($i = 0; $i < $qtde; $i++) {

            $total_valor += floatval(str_replace(',', '', $a[$i][4]));
            $total_dinheiro += floatval(str_replace(',', '', $a[$i][5]));
            $total_cartao += floatval(str_replace(',', '', $a[$i][6]));
            $total_pix += floatval(str_replace(',', '', $a[$i][7]));
            $total_deposito += floatval(str_replace(',', '', $a[$i][8]));
            $total_transferencia += floatval(str_replace(',', '', $a[$i][9]));


            $html .=    '<tr>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][1] . '</td>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][2] . '</td>';
            $html .=       '<td width="5%" style="text-align:center;  font-size:12px;">' . $a[$i][3] . '</td>';
            $html .=       '<td width="5%" style="text-align:right;   font-size:12px;">' . $a[$i][4] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][5] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][6] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][7] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][8] . '</td>';
            $html .=    '</tr>';
        }

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $html .=    '<tr>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_valor, 2) . '</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_dinheiro, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_cartao, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_pix, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_deposito, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_transferencia, 2) . '</td>';
        $html .=    '</tr>';



        $html .= '</table>';

        $html .= '</body>';
        $html .= '</html>';

        // echo $html;

        $this->pdf->createPDF($html, $file_name, false);
    }

    public function listagem_receitas_moedas()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $moeda = strtolower($this->input->get('moeda'));

        if ($moeda == 'dinheiro') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.dinheiro > ' => 0
            ));

            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'dinheiro >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'cartao') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.cartao > ' => 0
            ));


            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'cartao >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'pix') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.pix > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'pix >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'deposito') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.deposito > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'deposito >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'transferência') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.transferencia > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'transferencia >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }

        if ($dados_contas_recebidas) {

            foreach ($dados_contas_recebidas as $row) {

                $a[] = [
                    $row->num_fat,
                    $row->cliente_nome,
                    $row->descricao . ' - ' . $row->num_fat,
                    formata_data_banco_sem_hora($row->dt_pgto),
                    number_format($row->vlr_quitado, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                ];
            }
        }

        if ($dados_outras_receitas) {

            foreach ($dados_outras_receitas as $row) {

                array_push($a, [
                    $row->controle,
                    $row->nome,
                    $row->referente,
                    formata_data_banco_sem_hora($row->dt_mov),
                    number_format($row->valor, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                    '-'
                ]);
            }
        }

        if (isset($a)) {
            $dadosReceitas = [
                'data' => $a
            ];
        } else {
            $a[] = [
                '',
                '',
                '',
                '',
                '0',
                '0',
                '0',
                '0',
                '0',
                '0'
            ];
            $dadosReceitas = [
                'data' => $a
            ];
        }



        echo json_encode($dadosReceitas);
    }

    public function listagem_receitas_moedas_pdf()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $moeda = strtolower($this->input->get('moeda'));

        if ($moeda == 'dinheiro') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.dinheiro > ' => 0
            ));

            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'dinheiro >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'cartao') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.cartao > ' => 0
            ));


            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'cartao >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'pix') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.pix > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'pix >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'deposito') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.deposito > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'deposito >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }
        if ($moeda == 'transferência') {
            $dados_contas_recebidas = $this->Receber_model->cta_receber_pagas_moedas(array(
                'controle_receber_haver.franquia' => $_SESSION['franquia'],
                'controle_receber_haver.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dt_inicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dt_final,
                'controle_receber_haver.transferencia > ' => 0
            ));
            $dados_outras_receitas = $this->core_model->get_all('caixa', array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'tipo_mov' => 'Receitas',
                'transferencia >' => 0,
                'SUBSTR(dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(dt_mov,1,10) <=' => $dt_final,
            ));
        }

        if ($dados_contas_recebidas) {

            foreach ($dados_contas_recebidas as $row) {

                $a[] = [
                    $row->num_fat,
                    $row->cliente_nome,
                    $row->descricao . ' - ' . $row->num_fat,
                    formata_data_banco_sem_hora($row->dt_pgto),
                    number_format($row->vlr_quitado, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                ];
            }
        }

        if ($dados_outras_receitas) {

            foreach ($dados_outras_receitas as $row) {

                array_push($a, [
                    $row->controle,
                    $row->nome,
                    $row->referente,
                    formata_data_banco_sem_hora($row->dt_mov),
                    number_format($row->valor, 2),
                    number_format($row->dinheiro, 2),
                    number_format($row->cartao, 2),
                    number_format($row->pix, 2),
                    number_format($row->deposito, 2),
                    number_format($row->transferencia, 2),
                    '-'
                ]);
            }
        }

        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
        $file_name = 'Listagem_Receitas_Moedas_' . $moeda . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

        $html = '<html>';
        $html .=   '<head>';
        $html .=       '<title>Imprimindo Listagem Receitas Moedas</title>';
        $html .=   '</head>';
        $html .=   '<body>';

        $html .= '<p align="center">';

        $html .=              '<span style="font-size:12px; text-align:center">'
            . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
            . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
            . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
            . '</span><br>';

        $html .=              ' <span style="font-size:14px; text-align:center"> '
            . '    <strong> Listagem Receitas por Moeda </strong><br/>'
            . '    <strong> Moeda (' . $moeda . ') </strong> <br>'
            . '    <strong> Periodo : ' . formata_data_banco_sem_hora($dt_inicial) . ' a ' . formata_data_banco_sem_hora($dt_final) . '</strong><br/>'

            . '</span>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        $html .=            '<tr>';
        $html .=               '<td width="40%" style="font-size:12px; font-weight: bold;">Sacado</td>';
        $html .=               '<td width="5%" style="text-align:center; font-size:12px;  font-weight: bold;">Referente</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Dt.mov</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Deposito</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Transferencia</td>';
        $html .=             ' </tr>';

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $total_valor = 0;
        $total_dinheiro = 0;
        $total_cartao = 0;
        $total_pix = 0;
        $total_deposito = 0;
        $total_transferencia = 0;

        $qtde = count($a);
        for ($i = 0; $i < $qtde; $i++) {

            $total_valor += floatval(str_replace(',', '', $a[$i][4]));
            $total_dinheiro += floatval(str_replace(',', '', $a[$i][5]));
            $total_cartao += floatval(str_replace(',', '', $a[$i][6]));
            $total_pix += floatval(str_replace(',', '', $a[$i][7]));
            $total_deposito += floatval(str_replace(',', '', $a[$i][8]));
            $total_transferencia += floatval(str_replace(',', '', $a[$i][9]));


            $html .=    '<tr>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][1] . '</td>';
            $html .=       '<td width="30%" style="font-size:12px;">' . $a[$i][2] . '</td>';
            $html .=       '<td width="5%" style="text-align:center;  font-size:12px;">' . $a[$i][3] . '</td>';
            $html .=       '<td width="5%" style="text-align:right;   font-size:12px;">' . $a[$i][4] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][5] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][6] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][7] . '</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . $a[$i][8] . '</td>';
            $html .=    '</tr>';
        }

        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $html .=    '<tr>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="30%" style="font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">&nbsp;</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_valor, 2) . '</td>';
        $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">' . number_format($total_dinheiro, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_cartao, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_pix, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_deposito, 2) . '</td>';
        $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">' . number_format($total_transferencia, 2) . '</td>';
        $html .=    '</tr>';



        $html .= '</table>';

        $html .= '</body>';
        $html .= '</html>';

        // echo $html;

        $this->pdf->createPDF($html, $file_name, false);
    }


    public function despesasadd()
    {

        $this->form_validation->set_rules('dt_mov', '', 'required');
        $this->form_validation->set_rules('custo_id', '', 'required');
        $this->form_validation->set_rules('obs', '', 'max_length[400]');

        if ($this->form_validation->run()) {
            $data = elements(
                array(
                    'dt_mov',
                    'custo_id',
                    'obs'
                ),
                $this->input->post()
            );

            $data['dinheiro'] = str_replace(',', '', $this->input->post('lcto_desp_dinheiro'));
            $data['pix'] = str_replace(',', '', $this->input->post('lcto_desp_pix'));
            $data['cartao'] = str_replace(',', '', $this->input->post('lcto_desp_cartao'));

            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['operador_id'] = $this->session->userdata('user_id');


            $dinheiro = str_replace(',', '', $this->input->post('lcto_desp_dinheiro'));
            $pix = str_replace(',', '', $this->input->post('lcto_desp_pix'));
            $cartao = str_replace(',', '', $this->input->post('lcto_desp_cartao'));

            $data['valor'] =   $dinheiro + $pix + $cartao;

            $data = html_escape($data);

            $this->core_model->insert('caixa', $data);

            redirect('cpr/ccx');
        }
    }


    public function despesas_custo()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $periodo = $this->input->get('periodo');
        $custo = $this->input->get('custo');

        if ($periodo == 0) {

            $despesas_custo = $this->Caixa_model->get_allDespesas_ccx(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'caixa.custo_id' => $custo
            ));
        }
        if ($periodo == 1) {

            $despesas_custo = $this->Caixa_model->get_allDespesas_ccx(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(caixa.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(caixa.dt_mov,1,10) <=' => $dt_final,
                'caixa.custo_id' => $custo
            ));
        }

        echo json_encode($despesas_custo);
    }

    public function listagem_despesas()
    {

        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $periodo = $this->input->get('periodo');

        if ($periodo == 0) {

            $listagem_despesas = $this->Caixa_model->get_allDespesas_ccx(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial']
            ));
        }
        if ($periodo == 1) {

            $listagem_despesas = $this->Caixa_model->get_allDespesas_ccx(array(
                'caixa.franquia' => $_SESSION['franquia'],
                'caixa.filial_id' => $_SESSION['idFilial'],
                'SUBSTR(caixa.dt_mov,1,10) >=' => $dt_inicial,
                'SUBSTR(caixa.dt_mov,1,10) <=' => $dt_final
            ));
        }

        echo json_encode($listagem_despesas);
    }

    public function despesas_del()
    {

        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {


            $controle = $this->input->post('controle');

            $this->core_model->delete('caixa', array('controle' => $controle));
        }
    }


    public function cta_receber_baixadas()
    {

        $periodo = $this->input->get('periodo');
        $dtInicial = $this->input->get('dt_inicial');
        $dtFinal = $this->input->get('dt_final');

        if ($periodo == 0) { // Buscar Geral

            $dados = $this->Receber_model->cta_receber_pagas(array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial']
            ));
        };
        if ($periodo == 1) { // buscar por periodo
            $dados = $this->Receber_model->cta_receber_pagas(array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) >=' => $dtInicial,
                'SUBSTR(controle_receber_haver.dt_pgto,1,10) <=' => $dtFinal
            ));
        };

        echo json_encode($dados);
    }

    public function listagem_receber_recebidas_dataTable(){


        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
        $periodo = $this->input->get('periodo');
        


        $dados_contas_recebidas = $this->Caixa_model->duplicatas_recebidas(array(
            'caixa.franquia' => $_SESSION['franquia'],
            'users.franquia' => $_SESSION['franquia'],
            'caixa.filial_id' => $_SESSION['idFilial'],
            'caixa.dt_mov >=' => $dt_inicial,
            'caixa.dt_mov <=' => $dt_final,
            'caixa.cliente_id > ' => '0'
        ));
        
        if ($dados_contas_recebidas) {
            foreach ($dados_contas_recebidas as $cta) {

                $contas_recebidas[] = [
                    'cliente_nome' => '<button type="button" class="btn btn-sm btn-dark btnImprimirReciboCCx" value="'.$cta->controle.'"><i class="far fa-file-alt"></i></button>
                                       <button type="button" class="btn btn-sm btn-dark btn-imprimir-cupom" value="'.$cta->controle.'"><i class="fas fa-print"></i></button> 
                                      '. $cta->nome,
                    'operador'     => $cta->operador,
                    'vlr_quitado'  => number_format($cta->total, 2),
                    'dinheiro'     => number_format($cta->dinheiro, 2),
                    'cartao'       => number_format($cta->cartao, 2),
                    'pix'          => number_format($cta->pix, 2),
                ];

            }
        } else {
            $contas_recebidas[] = [];
        }
     

        $aDados = [
            'data' => $contas_recebidas
        ];

        echo json_encode($aDados);


    }

    public function reciboavulsoA4()
    {
        

        $parametros = elements(
            array(
                'tipo_doc',
                'doc',
                'referente',
                'custo_id',
            ),
            $this->input->post()
        );

        $parametros['nome'] = strtoupper($this->input->post('nome_cliente'));
        $parametros['operador_id'] = $this->session->userdata('user_id');
        $parametros['tipo_mov'] = $this->input->post('tipo_recibo');
        $parametros['franquia'] = $_SESSION['franquia'];
        $parametros['filial_id'] = $_SESSION['idFilial'];
        $parametros['dt_mov'] = date('Y-m-d');

        $tipo_pgto =  $this->input->post('tipo_pgto');
        $complemento_pgto = $this->input->post('complemento_pgto');
        $vlr_pgto = $this->input->post('vlr_pgto');
        $qtde_pgto = count($tipo_pgto);
        $vlr_total = 0;
        
        $vlr_Dinheiro = 0;
        $vlr_Cartao = 0;
        $vlr_Pix = 0;
        $vlr_Duplicata = 0;
        $vlr_Transferencia = 0;
        $vlr_Deposito = 0;

        for ($i = 0; $i < $qtde_pgto; $i++) {

            $vlr_total +=  str_replace(',', '', $vlr_pgto[$i]);

            if ($tipo_pgto[$i] == 'Dinheiro') {
                
                $vlr_Dinheiro += floatVal(str_replace(',', '', $vlr_pgto[$i]));
                
                
                $parametros['dinheiro'] =  $vlr_Dinheiro;
                $parametros['dinheiro_compl'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Cartao') {
                
                $vlr_Cartao += floatVal(str_replace(',', '', $vlr_pgto[$i]));
                
                $parametros['cartao'] = $vlr_Cartao ;
                $parametros['cartao_compl'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Transferencia') {
                
                 $vlr_Transferencia += floatVal(str_replace(',', '', $vlr_pgto[$i]));
                
                $parametros['transferencia'] = $vlr_Transferencia;
                $parametros['transferencia_compl'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Deposito') {
                
                $vlr_Deposito += floatVal(str_replace(',', '', $vlr_pgto[$i]));
                
                $parametros['deposito'] = $vlr_Deposito;
                $parametros['deposito_compl'] = $complemento_pgto[$i];
            }
            if ($tipo_pgto[$i] == 'Pix') {
                
                $vlr_Pix += floatVal(str_replace(',', '', $vlr_pgto[$i]));
                
                $parametros['pix'] = $vlr_Pix;
                $parametros['pix_compl'] = $complemento_pgto[$i];
            }
        }

        $parametros['valor'] = $vlr_total;
     

        $parametros = html_escape($parametros);


        if ($this->input->post('tipomov') == 'lcto_ccx') {

            $this->core_model->insert('caixa', $parametros);
        }



        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia']));

        if ($this->input->post('tipoimpressao') == 'A4') {


            $file_name = 'ReciboAvulso&nbsp;' . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Recibo</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table  border="1px solid #ddd" width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="5">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Facebook:&nbsp;' . $filial->filial_facebook . '&nbsp;&nbsp; Instagram: &nbsp;' . $filial->filial_instagran . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=              ' <td style="width: 30%; font-size:14px"> '
                . '    <strong> Data : ' . formata_data_banco_sem_hora($parametros['dt_mov']) . '</strong><br/>'
                . '    <strong> Valor: </strong><br>'
                . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format(str_replace(',', '', $parametros['valor']), 2) . '</strong><br>'
                . '    (&nbsp;' . $this->input->post('tipo_recibo') . ')&nbsp;</p>'
                . '</td>';

            $html .=            '</tr>';

            if ($this->input->post('tipomov') == 'lcto_ccx') {
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center"> '
                    . '<strong style="text-align:center; font-size: 24px">RECIBO DE CAIXA</strong><br><br>'

                    . '<strong>Tipo Doc:</strong> ' . $parametros['tipo_doc'] . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . $parametros['doc'] . '&nbsp;&nbsp; <strong>Cliente:&nbsp;</strong> ' . $parametros['nome'] . '<br/>'
                    . '</td>';
                $html .=            '</tr>';
            } else {
                $html .=            '<tr>';
                $html .=                '<td colspan="6" style="text-align:Center"> '
                    . '<strong style="text-align:center; font-size: 24px">RECIBO AVULSO</strong><br><br>'

                    . '<strong>Tipo Doc:</strong> ' . $parametros['tipo_doc'] . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . $parametros['doc'] . '&nbsp;&nbsp; <strong>Cliente:&nbsp;</strong> ' . $parametros['nome'] . '<br/>'
                    . '</td>';
                $html .=            '</tr>';
            }



            // meio de pagamento

            $html .=            '<tr>';
            $html .=                '<td colspan="6"> '
                .                       '<table width="100%" cellspacing="0">'
                .                       '<thead style="background-color: #808080; color: #fffafa; font-size: 14px;">'
                .                       '   <tr> '
                .                       '      <th>Meio Pgto</th> '
                .                       '      <th>Complemento</th> '
                .                       '      <th style="text-align:right">Valor</th> '
                .                       '   </tr>'
                .                       '</thead>';
            $html .=                       '<tbody>';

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


                . '<strong>Correspondente a(ao):</strong>'
                . $parametros['referente'] . '<br/>'
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="4" style="text-align:Center"> '
                . '<br><br><strong>____________________________________</strong><br>'
                . 'Sacado/Cliente<br>'
                . $parametros['nome']
                . '</td>';
            $html .=                '<td colspan="2" style="text-align:Center"> '
                . '<br><br><strong>_______________________________</strong><br>'
                . 'Favorecido<br>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
            // echo $html;



        };

        if ($this->input->post('tipoimpressao') == 'termica') {

            $file_name = 'ReciboAvulso&nbsp;' . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Recibo</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table  border="1px solid #ddd" width="320px"> ';
            $html .=           '<tr>';
            $html .=              '<td width="320px">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . '<span style="font-size:14px">'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Facebook:&nbsp;' . $filial->filial_facebook . '<br> Instagram: &nbsp;' . $filial->filial_instagran . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</span>'
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=              ' <td width="320px" font-size:14px"> '
                . '    <strong> Data : ' . formata_data_banco_sem_hora($parametros['dt_mov']) . '</strong><br/>'
                . '    <strong> Valor: </strong><br>'
                . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format(str_replace(',', '', $parametros['valor']), 2) . '</strong></p>'
                . '</td>';
            $html .=            '</tr>';

            if ($this->input->post('tipomov') == 'lcto_ccx') {
                $html .=            '<tr>';
                $html .=                '<td width="320px"> '
                    . '<p style="text-align:center"><strong style="text-align:center; font-size: 24px">RECIBO DE CAIXA</strong><br>(&nbsp;' . $this->input->post('tipo_recibo') . ')&nbsp;</p>'
                    . '<strong>Tipo Doc:</strong> ' . $parametros['tipo_doc'] . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . $parametros['doc'] . '<br> <strong>Cliente:&nbsp;</strong> ' . $parametros['nome'] . '<br/>'
                    . '</td>';
                $html .=            '</tr>';
            } else {
                $html .=            '<tr>';
                $html .=                '<td width="320px"> '
                    . '<p style="text-align:center"><strong style="text-align:center; font-size: 24px">RECIBO AVULSO</strong><br>(&nbsp;' . $this->input->post('tipo_recibo') . ')&nbsp;</p>'
                    . '<strong>Tipo Doc:</strong> ' . $parametros['tipo_doc'] . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . $parametros['doc'] . '<br> <strong>Cliente:&nbsp;</strong> ' . $parametros['nome'] . '<br/>'
                    . '</td>';
                $html .=            '</tr>';
            }



            // meio de pagamento

            $html .=            '<tr>';
            $html .=                '<td width="320px"> '



                .                       '<table width="100%" cellspacing="0">'
                .                       '<thead style="background-color: #808080; color: #fffafa; font-size: 14px;">'
                .                       '   <tr> '
                .                       '      <th>Meio Pgto</th> '
                .                       '      <th>Complemento</th> '
                .                       '      <th style="text-align:right">Valor</th> '
                .                       '   </tr>'
                .                       '</thead>';
            $html .=                       '<tbody>';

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
            $html .=                '<td width="280px" style="text-align:Center"> '
                . '<br><br><strong>__________________________</strong><br>'
                . 'Sacado/Cliente<br>'
                . $parametros['nome']

                . '<br><br><strong>__________________________</strong><br>'
                . 'Favorecido<br>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
        }
    }
  
    public function reciboquitacao()
    {
        
         $parametros = elements(
            array(
                'controle',
                'tipoimpressao',
            ),
            $this->input->get()
        );

   
        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia']));


        $pathlogo = base_url('/public/img/empresa/' . strtolower($_SESSION['franquia']) . '.jpeg');
         

        $caixa  = $this->core_model->get_by_id('caixa', 
                  array(
                    'franquia' => $_SESSION['franquia'], 
                    'controle' => $parametros['controle']
                    ));
        
        $prestacoes = $this->core_model->get_all('controle_receber',array(
                      'franquia' => $_SESSION['franquia'],
                      'controle_ccx' => $caixa->controle
                    ));
        
        $totalPago  = $this->core_model->get_all('caixa', 
                  array(
                    'franquia' => $_SESSION['franquia'], 
                    'filial_id' => $caixa->filial_id,
                    'dt_mov'    => $caixa->dt_mov,
                    'cliente_id'=> $caixa->cliente_id,
                    ));

        $vlrPgto   = 0;
        $dinheiro  = 0;
        $pix       = 0;
        $cartao    = 0; 


        $vlrPrestacao = 0;

        if (!empty($prestacoes)) {

            $tblPrestacoes  = '<div style="text-align: center; margin-bottom: 5px;">';
            $tblPrestacoes .= '    <span class="bold" style="font-size: 18px;">DETALHAMENTO DA BAIXA/QUITAÇÃO</span>';
            $tblPrestacoes .= '</div>';

            // Tabela centralizada, ocupando 100% da largura
            $tblPrestacoes .= '<table class="tabela-meios bold" style="width: 100%; border-collapse: collapse; margin: 0 auto; text-align: center;">';
            $tblPrestacoes .= '    <thead>';
            $tblPrestacoes .= '        <tr style="background-color: #e9ecef;">'; // Cor suave de fundo
            $tblPrestacoes .= '            <th style="width: 25%; padding: 4px 2px; font-weight: bold; border-bottom: 1px solid #ccc; font-size: 14px;">Contr.</th>';
            $tblPrestacoes .= '            <th style="width: 20%; padding: 4px 2px; font-weight: bold; border-bottom: 1px solid #ccc; font-size: 14px;">Parc.</th>';
            $tblPrestacoes .= '            <th style="width: 25%; padding: 4px 2px; font-weight: bold; border-bottom: 1px solid #ccc; font-size: 14px;">Venc.</th>';
            $tblPrestacoes .= '            <th style="width: 30%; padding: 4px 2px; font-weight: bold; border-bottom: 1px solid #ccc; font-size: 14px; text-align: right;">Vlr Baix.</th>';
            $tblPrestacoes .= '        </tr>';
            $tblPrestacoes .= '    </thead>';
            $tblPrestacoes .= '    <tbody>';

            foreach ($prestacoes as $p) {

                $vlrPrestacao = $p->vlr_quitado;


                $tblPrestacoes .= '        <tr>';
                $tblPrestacoes .= '            <td style="padding: 3px 2px; font-size: 14px; text-align: center;">' . (isset($p->num_fat) ? $p->num_fat : '-') . '</td>';
                $tblPrestacoes .= '            <td style="padding: 3px 2px; font-size: 14px; text-align: center;">' . (isset($p->parcela) ? $p->parcela : '-') . '</td>';
                $tblPrestacoes .= '            <td style="padding: 3px 2px; font-size: 14px; text-align: center;">' . (isset($p->dt_vcto) ? formata_data_banco_sem_hora($p->dt_vcto) : '-') . '</td>';
                $tblPrestacoes .= '            <td style="padding: 3px 2px; font-size: 14px; text-align: right;">R$ ' . number_format(str_replace(',', '', $p->vlr_quitado), 2, ',', '.') . '</td>';
                $tblPrestacoes .= '        </tr>';
            }

            $tblPrestacoes .= '    </tbody>';
            $tblPrestacoes .= '</table>';

        }
            
        foreach($totalPago as $pgto){
          $vlrPgto += $pgto->valor;
          $dinheiro += $pgto->dinheiro;
          $cartao   += $pgto->cartao;
          $pix      += $pgto->pix;
        }

        if ($parametros['tipoimpressao'] == 'A4') {


            $file_name = 'ReciboPgto&nbsp;' . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Recibo</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table  border="1px solid #ddd" width="100%"> ';
            $html .=           '<tr>';


            $html .= '<td style="width:10%; border-right:none; text-align:center; vertical-align:middle;">'
                  .  '<img src="' . $pathlogo . '" style="width:80px; height:75px; display:inline-block; margin:0 auto;" />'
                  .  '</td>';



            $html .=              '<td style="width:60%; font-size:14px; border-left:none" colspan="5">'
                . ' <strong>' . $filial->filial_razao_social . ' - '. $filial->filial_nome_fantasia .'</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Facebook:&nbsp;' . $filial->filial_facebook . '&nbsp;&nbsp; Instagram: &nbsp;' . $filial->filial_instagran . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=              ' <td style="width: 30%; font-size:14px"> '
                . '    <strong> Data : ' . formata_data_banco_sem_hora($caixa->dt_mov) . '</strong><br/>'
                . '    <strong> Valor: </strong><br>'
                . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format(str_replace(',', '', $vlrPrestacao), 2) . '</strong><br>'
                . '    (&nbsp;' . $caixa->tipo_mov . ')&nbsp;</p>'
                . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="7" style="text-align:Center"> '
                    . '<strong style="text-align:center; font-size: 24px">RECIBO DE CAIXA</strong><br><br>'

                    . '<strong>Tipo Doc:</strong> ' . 
                       $caixa->tipo_mov . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . 
                       $caixa->controle . '&nbsp;&nbsp; <strong>Cliente:&nbsp;</strong> ' . 
                       $caixa->nome . '<br/>'
                    . '</td>';
            $html .=            '</tr>';
            


            // meio de pagamento

            $html .=            '<tr>';
            $html .=                '<td colspan="7"> '
                .                       '<table width="100%" cellspacing="0">'
                .                       '<thead style="background-color: #808080; color: #fffafa; font-size: 14px;">'
                .                       '   <tr> '
                .                       '      <th>Meio Pgto</th> '
                .                       '      <th>Complemento</th> '
                .                       '      <th style="text-align:right">Valor</th> '
                .                       '   </tr>'
                .                       '</thead>';
            $html .=                       '<tbody>';

            if($dinheiro > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Dinheiro</th> ';
                    $html .=                       '      <th>Pgto em Especie</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $dinheiro), 2)  . '</th> ';
                    $html .=                       '   </tr>';
            }
    
               
            if($cartao > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Cartao</th> ';
                    $html .=                       '      <th>Pgto em Cartao</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $cartao), 2) . '</th> ';
                    $html .=                       '   </tr>';
            }
               
            if($pix > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Pix</th> ';
                    $html .=                       '      <th>Pgto em Pix</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $pix), 2) . '</th> ';
                    $html .=                       '   </tr>';
            }
               

            $html .=                       '</tbody>'
                .                       '</table>'
                . '<br>'


                . '<strong>Correspondente a(ao):</strong>'
                . $caixa->referente . '<br/></br>'
                . $tblPrestacoes
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="5" style="text-align:Center"> '
                . '<br><br><strong>____________________________________</strong><br>'
                . 'Sacado/Cliente<br>'
                . $caixa->nome
                . '</td>';
            $html .=                '<td colspan="2" style="text-align:Center"> '
                . '<br><br><strong>_______________________________</strong><br>'
                . 'Favorecido<br>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';
            
            $html .= '<br><br>';

            $html .=        '<table  border="1px solid #ddd" width="100%"> ';
            $html .=           '<tr>';

            $html .= '<td style="width:10%; border-right:none; text-align:center; vertical-align:middle;">'
                  .  '<img src="' . $pathlogo . '" style="width:80px; height:75px; display:inline-block; margin:0 auto;" />'
                  .  '</td>';

            $html .=              '<td style="width:60%; font-size:14px; border-left:none" colspan="5">'
                . ' <strong>' . $filial->filial_razao_social . ' - '. $filial->filial_nome_fantasia .'</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Facebook:&nbsp;' . $filial->filial_facebook . '&nbsp;&nbsp; Instagram: &nbsp;' . $filial->filial_instagran . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=              ' <td style="width: 30%; font-size:14px"> '
                . '    <strong> Data : ' . formata_data_banco_sem_hora($caixa->dt_mov) . '</strong><br/>'
                . '    <strong> Valor: </strong><br>'
                . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format(str_replace(',', '', $vlrPrestacao), 2) . '</strong><br>'
                . '    (&nbsp;' . $caixa->tipo_mov . ')&nbsp;</p>'
                . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="7" style="text-align:Center"> '
                    . '<strong style="text-align:center; font-size: 24px">RECIBO DE CAIXA</strong><br><br>'

                    . '<strong>Tipo Doc:</strong> ' . 
                       $caixa->tipo_mov . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . 
                       $caixa->controle . '&nbsp;&nbsp; <strong>Cliente:&nbsp;</strong> ' . 
                       $caixa->nome . '<br/>'
                    . '</td>';
            $html .=            '</tr>';
            


            // meio de pagamento

            $html .=            '<tr>';
            $html .=                '<td colspan="7"> '
                .                       '<table width="100%" cellspacing="0">'
                .                       '<thead style="background-color: #808080; color: #fffafa; font-size: 14px;">'
                .                       '   <tr> '
                .                       '      <th>Meio Pgto</th> '
                .                       '      <th>Complemento</th> '
                .                       '      <th style="text-align:right">Valor</th> '
                .                       '   </tr>'
                .                       '</thead>';
            $html .=                       '<tbody>';

            if($dinheiro > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Dinheiro</th> ';
                    $html .=                       '      <th>Pgto em Especie</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $dinheiro), 2)  . '</th> ';
                    $html .=                       '   </tr>';
            }
    
               
            if($cartao > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Cartao</th> ';
                    $html .=                       '      <th>Pgto em Cartao</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $cartao), 2) . '</th> ';
                    $html .=                       '   </tr>';
            }
               
            if($pix > 0){

                    $html .=                       '   <tr> ';
                    $html .=                       '      <th>Pix</th> ';
                    $html .=                       '      <th>Pgto em Pix</th> ';
                    $html .=                       '      <th style="text-align:right">' . number_format(str_replace(',', '', $pix), 2) . '</th> ';
                    $html .=                       '   </tr>';
            }
               

            $html .=                       '</tbody>'
                .                       '</table>'
                . '<br>'


                . '<strong>Correspondente a(ao):</strong>'
                . $caixa->referente . '<br/><br>'
                . $tblPrestacoes
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="5" style="text-align:Center"> '
                . '<br><br><strong>____________________________________</strong><br>'
                . 'Sacado/Cliente<br>'
                . $caixa->nome
                . '</td>';
            $html .=                '<td colspan="2" style="text-align:Center"> '
                . '<br><br><strong>_______________________________</strong><br>'
                . 'Favorecido<br>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $this->pdf->createPDF($html, $file_name, false);
            



        };

        
       if ($parametros['tipoimpressao'] == 'termica') {

            $file_name = 'ReciboPgto_Termica_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .= '<head>';
            $html .= '    <title>Imprimindo Recibo Térmico</title>';
            $html .= '    <style>';
            $html .= '        @page { margin: 0; }';
            $html .= '        body {';
            $html .= '            font-family: "Courier New", Courier, monospace;';
            $html .= '            font-size: 16px;';
            $html .= '            width: 80mm;'; // Largura útil de impressão para papel 80mm
            $html .= '            margin: 0 auto;';
            $html .= '            padding: 5px 2px;';
            $html .= '            color: #000;';
            $html .= '        }';
            $html .= '        .centralizado { text-align: center; }';
            $html .= '        .direita { text-align: right; }';
            $html .= '        .bold { font-weight: bold; }';
            $html .= '        .divisor { border-top: 1px dashed #000; margin: 6px 0; }';
            $html .= '        .tabela-meios { width: 100%; border-collapse: collapse; margin-top: 5px; }';
            $html .= '        .tabela-meios th, .tabela-meios td { font-size: 10px; padding: 2px 0; text-align: left; }';
            $html .= '        .valor-destaque { font-size: 24px; margin: 5px 0; }';
            $html .= '    </style>';
            $html .= '</head>';
            $html .= '<body>';

            // Cabeçalho da Empresa
            $html .= '<div class="centralizado bold" style="font-size:14px">';
            $html .= '    <img src="' . $pathlogo . '"  style="width:180px; height: 100px; margin-top:1%;"/><br>';
            $html .= '    <span class="bold">' . $filial->filial_razao_social . ' - '. $filial->filial_nome_fantasia .'</span><br/>';
            $html .= '    CNPJ: ' . $filial->filial_cnpj . '<br/>';
            $html .= '    Fone: ' . $filial->filial_telefone_movel . ' / ' . $filial->filial_telefone_fixo . '<br/>';
            $html .= '    End: ' . $filial->filial_endereco . '<br/>';
            $html .= '    ' . $filial->filial_bairro . ' - ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>';
            $html .= '</div>';

            $html .= '<div class="divisor"></div>';

            // Título e Dados do Recibo
            $html .= '<div class="centralizado bold">';
            $html .= '    <span class="bold" style="font-size: 18px;">RECIBO DE CAIXA</span><br/>';
            $html .= '    Data: ' . formata_data_banco_sem_hora($caixa->dt_mov) . '<br/>';
            $html .= '</div>';

            $html .= '<div class="divisor"></div>';

            $html .= '<div class="bold">';
            $html .= '    <span class="bold">Nº Doc:</span> ' . $caixa->controle . '<br/>';
            $html .= '    <span class="bold">Tipo:</span> ' . $caixa->tipo_mov . '<br/>';
            $html .= '    <span class="bold">Cliente:</span> ' . $caixa->nome . '<br/>';
            $html .= '</div>';

            $html .= '<div class="divisor"></div>';

            // Meios de Pagamento
            $html .= '<table class="tabela-meios">';
            $html .= '    <thead>';
            $html .= '        <tr>';
            $html .= '            <th class="bold">Meio Pgto</th>';
            $html .= '            <th class="direita bold">Valor</th>';
            $html .= '        </tr>';
            $html .= '    </thead>';
            $html .= '    <tbody>';

            if ($dinheiro > 0) {
                $html .= '        <tr>';
                $html .= '            <td class="bold">Dinheiro</td>';
                $html .= '            <td class="direita bold">R$ ' . number_format(str_replace(',', '', $dinheiro), 2, ',', '.') . '</td>';
                $html .= '        </tr>';
            }

            if ($cartao > 0) {
                $html .= '        <tr>';
                $html .= '            <td class="bold">Cartão</td>';
                $html .= '            <td class="direita bold">R$ ' . number_format(str_replace(',', '', $cartao), 2, ',', '.') . '</td>';
                $html .= '        </tr>';
            }

            if ($pix > 0) {
                $html .= '        <tr>';
                $html .= '            <td class="bold">Pix</td>';
                $html .= '            <td class="direita bold">R$ ' . number_format(str_replace(',', '', $pix), 2, ',', '.') . '</td>';
                $html .= '        </tr>';
            }

            $html .= '    </tbody>';
            $html .= '</table>';

            $html .= '<div class="divisor"></div>';

            // Valor Total e Referência
            $html .= '<div class="centralizado bold">';
            $html .= '    <span class="bold">VALOR TOTAL</span><br/>';
            $html .= '    <div class="bold valor-destaque">R$ ' . number_format(str_replace(',', '', $vlrPrestacao), 2, ',', '.') . '</div>';
            $html .= '</div>';

            if (!empty($caixa->referente)) {
                $html .= '<div>';
                $html .= '    <span class="bold">Ref:</span> ' . $caixa->referente . '<br/>';
                $html .= '</div>';
                $html .= '<div class="divisor"></div>';
            }

            $html .= $tblPrestacoes;
            // Assinaturas
            $html .= '<br/><br/>';
            $html .= '<div class="centralizado bold">';
            $html .= '    ___________________________________<br/>';
            $html .= '    Assinatura<br/>';
            $html .= '</div>';

            $html .= '<br/><br/>';



            $html .=    '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>'
                        .'<script>'
                        .'    window.onload = function() {'
                        .'        window.print();'
                        .'    }'
                        .'</script>';

            $html .= '</body>';
            $html .= '</html>';

            echo $html;
            exit();

            // Executa a geração do PDF com o tamanho customizado (72mm x altura dinâmica/80mm)
            //$this->pdf->createPDFCupom($html, $file_name, false);

        }     
    }

    public function add_sangria()
    {


     
        $parametros = elements(
            array(
                'referente'    
            ),
            $this->input->post()
        );

        if ($this->input->post('tipo_operador') == 'Vendas') {
            $operador = $this->core_model->get_by_id('vendedores', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'pws' => $this->input->post('pws_sangria_operador')));
            $parametros['operador_nome'] = strtoupper($operador->nome);
            $parametros['operador_controle'] = $operador->controle;
            $parametros['vendedor_id'] = $operador->id;
        }
        if ($this->input->post('tipo_operador') == 'Caixa') {
            $operador = $this->core_model->get_by_id('users', 
                array(
                    'franquia' => $_SESSION['franquia'], 
                    'pws' => $this->input->post('pws_sangria_operador')
                ));
            $parametros['operador_nome'] = strtoupper($operador->first_name . ' ' . $operador->last_name);
            $parametros['operador_controle'] = $operador->id;
            $parametros['supervisor_nome'] = $this->input->post('sangria_supervisor');
        }

        // $supervisor = $this->core_model->get_by_id('operador', array('franquia' => $_SESSION['franquia'], 'pws' => $this->input->post('pws_sangria_supervisor')));

        $parametros['supervisor_controle'] = 0;
        $parametros['supervisor_nome'] = $this->input->post('sangria_supervisor');
        
        $parametros['tipo_sangria'] = $this->input->post('tipo_operador');
        $parametros['franquia'] = $_SESSION['franquia'];
        $parametros['filial_id'] = $_SESSION['idFilial'];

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
        $parametros['dt_mov']  = date('Y-m-d');
        $parametros = html_escape($parametros);

        $this->core_model->insert('sangrias', $parametros);


        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        $parametros['tipo_operador'] = $this->input->post('tipo_operador');
        $parametros['qtde_pgto'] = $qtde_pgto;


        $data = array(
                'parametros' => $parametros,
                'filial'     => $filial,
                'tipo_pgto'  =>  $this->input->post('tipo_pgto'),
                'complemento_pgto' => $this->input->post('complemento_pgto'),
                'vlr_pgto'   => $this->input->post('vlr_pgto'),
                
        );
                
        $this->load->view('financeiro/sangrias/printSangria', $data);



    }

    public function relCCX()
    {

        // parametros do relatorio
        $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia']));

        $parametros = elements(
            array(
                'dt_inicial',
                'dt_final',
                'custo_id'
            ),
            $this->input->get()
        );

        $resumo_op = $this->Caixa_model->resumo_despesas_caixa_operador(array(
            'caixa.franquia' => $_SESSION['franquia'],
            'caixa.filial_id' => $_SESSION['idFilial'],
            'caixa.operador_id' => $this->session->userdata('user_id'),
            'SUBSTR(caixa.dt_mov,1,10) >=' => $parametros['dt_inicial'],
            'SUBSTR(caixa.dt_mov,1,10) <=' => $parametros['dt_final']
        ));

        $resumo_ccusto  = $this->Caixa_model->Resumo_despesas_ccusto(array(
            'caixa.franquia' => $_SESSION['franquia'],
            'caixa.filial_id' => $_SESSION['idFilial'],
            'caixa.operador_id' => $this->session->userdata('user_id'),
            'SUBSTR(caixa.dt_mov,1,10) >=' => $parametros['dt_inicial'],
            'SUBSTR(caixa.dt_mov,1,10) <=' => $parametros['dt_final']
        ));


        echo '<pre>';
        print_r($resumo_op);
    }

    public function buscar_operador_sangria()
    {

       
        $tipo_operador = $this->input->get('tipo_operador');
        $pws = $this->input->get('pws');

      
            if ($tipo_operador == 'Vendas') {

                $dados = $this->core_model->get_by_id('vendedores', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'pws' => $pws));

                if ($dados) {
                    $a = array(
                        'nome' => $dados->nome,
                        'pws' => $dados->pws,
                        'mensagem' => 'Vendedor Localizado'
                    );
                } else {
                    $a = array(
                        'nome' => '',
                        'pws' => '',
                        'mensagem' => 'Vendedor Não Localizado'
                    );
                }

                echo json_encode($a);
            }

            if ($tipo_operador == 'Caixa') {
                
                
                
                    
                $dados = $this->core_model->get_by_id('users', array('franquia' => $_SESSION['franquia'], 'pws' => $pws));

                if ($dados) {
                    $a = array(
                        'nome'        => $dados->first_name . ' ' . $dados->last_name,
                        'operador_id' =>$dados->id,
                        'pws'         => $dados->pws,
                        'mensagem'    => 'Operador de Caixa Localizado'
                    );
                } else {
                    $a = array(
                        'nome'        => '',
                        'operador_id' => '0',
                        'pws'         => '',
                        'mensagem'    => 'Operador de Caixa Não Localizado'
                    );
                }

                echo json_encode($a);
            }
        

      
    }
    
    public function listDespesas (){
        

        $despesas = $this->core_model->get_all('caixa',array(
           'franquia' => $_SESSION['franquia'],
           'filial_id' => $_SESSION['idFilial'],
           'dt_mov' => date('Y-m-d'),
           'tipo_mov' => 'Despesas'
        ));
        
        if($despesas){
            
            foreach($despesas as $ln){
                $aDespesas[] = array(
                    'nome'      => strtoupper($ln->nome),
                    'referente' => $ln->referente,
                    'valor'     => number_format($ln->valor,2),
                    'dinheiro'  => number_format($ln->dinheiro,2),
                    'pix'       => number_format($ln->pix,2),
                    'cartao'    => number_format($ln->cartao,2),
                    'acao'     => "
                                 <button title='Apagar Despesa' value=".$ln->controle." class='btn-remover-despesa btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>
                    
                    "
                );
            };
            
            
        } else {
            $aDespesas = [];
        }

        $aRetorno = [
            'data' => $aDespesas    
        ];


        echo json_encode($aRetorno);
        
    }
    
    public function listSangrias(){
        // Sangrias Caixa
        $qrySangriasCCx = $this->core_model->get_all('sangrias', array(
                    'sangrias.franquia'     => $_SESSION['franquia'],
                    'sangrias.filial_id'    => $_SESSION['idFilial'],
                    'sangrias.tipo_sangria' => 'Caixa',
                    'sangrias.dt_mov'       => date('Y-m-d'),
                  
        ));
        
        
        if($qrySangriasCCx){
        
           foreach($qrySangriasCCx as $ln){
               
               $aSangriasCCx[] = array(
                  'valor'      => number_format( $ln->valor,2),
                  'operador'   => $ln->operador_nome,
                  'supervisor' => strtoupper( $ln->supervisor_nome ),
                  'referente'  => $ln->referente,
                 // 'data'       => formata_data_banco_sem_hora($ln->dt_mov),
                  'horario'    => $ln->horario,
                  'acoes'      => "
                  
                       <button title='Apagar Despesa' value=".$ln->controle." class='btn-remover-sangria btn btn-sm btn-danger'><i class='fas fa-trash-alt'></i></button>

                  
                  "
                  
                  
                );
                
           }    
            
            
        } else {
            $aSangriasCCx = [];
        }
        
        
        $retorno = [
           'data' => $aSangriasCCx    
        ];
        
        echo json_encode($retorno);
        
    }

    
}
