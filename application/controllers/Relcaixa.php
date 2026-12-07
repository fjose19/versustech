<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Relcaixa extends CI_Controller {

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
  
    
    public function pdf_listagem_venda_vendedor(){

        $vendedor_id = $this->input->get('vendedor_id');
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
 
        $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $vendedor = $this->core_model->get_by_id('vendedores',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'], 'id'=>$vendedor_id));
      
    
        $dados = $this->vendas_model->get_all(array('vendas.franquia'=>$_SESSION['franquia'],
                                                                                     'vendas.filial_id'=>$_SESSION['idFilial'],
                                                                                     'vendedor_id'=> $vendedor_id,
                                                                                     'dt_venda >=' => $dt_inicial,
                                                                                     'dt_venda <=' => $dt_final 
                                                                                     ));
    
        $file_name = 'Listagem_Vendedor'.$vendedor_id.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
        $html = '<html>';
        $html .=   '<head>';  
        $html .=       '<title>Imprimindo Listagem Vendas Vendedor</title>';  
        $html .=   '</head>';  
        $html .=   '<body>';  

        $html .= '<p align="center">';
        
        $html .=              '<span style="font-size:12px; text-align:center">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</span><br>';

        $html .=              ' <span style="font-size:14px; text-align:center"> '
                                 .'    <strong> Listagem Vendas </strong><br/>'
                                 .'    <strong> Vendedor ('.$vendedor->nome.') </strong> <br>'
                                 .'    <strong> Periodo : '.formata_data_banco_sem_hora($dt_inicial).' a '. formata_data_banco_sem_hora($dt_final) .'</strong><br/>'
                                 
                                 .'</span>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        $html .=            '<tr>';
        $html .=               '<td width="40%" style="font-size:12px; font-weight: bold;">Cliente</td>';
        $html .=               '<td width="5%" style="text-align:center; font-size:12px;  font-weight: bold;">Fatura</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Dt.Venda</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Plano</td>';
        $html .=               '<td width="4%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Duplicata</td>';
        $html .=             ' </tr>';
        
        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $total_venda = 0;
        $total_dinheiro = 0;
        $total_cartao = 0;
        $total_pix = 0;
        $total_duplicata = 0;
                

            foreach ($dados as $venda){

                $total_venda += $venda->total_pagar;
                $total_dinheiro += $venda->dinheiro;
                $total_cartao += $venda->cartao;
                $total_pix += $venda->pix;
                $total_duplicata += $venda->vlr_duplicata;
            
            $html .=    '<tr>';
            $html .=       '<td width="40%" style="font-size:12px;">'.$venda->cliente_nome.'</td>';
            $html .=       '<td width="5%" style="font-size:12px;">'.$venda->num_fat.'</td>';
            $html .=       '<td width="4%" style="text-align:center;  font-size:12px;">'.formata_data_banco_sem_hora($venda->dt_venda).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.$venda->plano_duplicata.'</td>';
            $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">'.number_format($venda->total_pagar,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($venda->dinheiro,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($venda->cartao,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($venda->pix,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($venda->vlr_duplicata,2).'</td>';
            $html .=    '</tr>';
                
            }
            
            $html .=            '<tr>';
            $html .=               '<td width="100%" colspan="9"><hr></td>';
            $html .=             ' </tr>';

            $html .=    '<tr>';
            $html .=       '<td width="40%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="5%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="4%" style="text-align:center;  font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="4%" style="text-align:right;   font-size:12px;">'.number_format($total_venda,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_dinheiro,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_cartao,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_pix,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_duplicata,2).'</td>';
            $html .=    '</tr>';

            
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
         // echo $html;
            
          $this->pdf->createPDF($html, $file_name, false);
            
    }
    
    public function pdf_sangria_listagem_vendedor(){

        $vendedor_id = $this->input->get('vendedor_id');
        $dt_inicial = $this->input->get('dt_inicial');
        $dt_final = $this->input->get('dt_final');
 
        $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
        $vendedor = $this->core_model->get_by_id('vendedores',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'], 'id'=>$vendedor_id));
      
    
        $dados = $this->core_model->get_all_order('sangrias', array('franquia' => $_SESSION['franquia'],
        'filial_id'=>$_SESSION['idFilial'],
        'vendedor_id'=>$vendedor_id,
        'SUBSTR(sangrias.dt_mov,1,10) >=' => $dt_inicial,
        'SUBSTR(sangrias.dt_mov,1,10) <=' => $dt_final), 'dt_mov');

        $file_name = 'Listagem_Sangria_Vendedor'.$vendedor_id.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
        $html = '<html>';
        $html .=   '<head>';  
        $html .=       '<title>Imprimindo Listagem Sangrias Vendedor</title>';  
        $html .=   '</head>';  
        $html .=   '<body>';  

        $html .= '<p align="center">';
        
        $html .=              '<span style="font-size:12px; text-align:center">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</span><br>';

        $html .=              ' <span style="font-size:14px; text-align:center"> '
                                 .'    <strong> Listagem Sangrias do Vendedor </strong><br/>'
                                 .'    <strong> Vendedor ('.$vendedor->nome.') </strong> <br>'
                                 .'    <strong> Periodo : '.formata_data_banco_sem_hora($dt_inicial).' a '. formata_data_banco_sem_hora($dt_final) .'</strong><br/>'
                                 
                                 .'</span>';

        $html .= '</p>';

        $html .=        '<table width="100%"> ';
        $html .=            '<tr>';
        $html .=               '<td width="25%" style="font-size:12px; font-weight: bold;">Operador</td>';
        $html .=               '<td width="25%" style="font-size:12px; font-weight: bold;">Supervisor</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px;  font-weight: bold;">Dt.Sangria</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px;  font-weight: bold;">Total</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Dinheiro</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Cartão</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Pix</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Transf.</td>';
        $html .=               '<td width="10%" style="text-align:center; font-size:12px; font-weight: bold;">Deposito.</td>';
        $html .=             ' </tr>';
        
        $html .=            '<tr>';
        $html .=               '<td width="100%" colspan="9"><hr></td>';
        $html .=             ' </tr>';

        $total_sangria = 0;
        $total_dinheiro = 0;
        $total_cartao = 0;
        $total_pix = 0;
        $total_transf = 0;
        $total_deposito = 0;
                

            foreach ($dados as $sangria){

                $total_sangria += $sangria->valor;
                $total_dinheiro += $sangria->dinheiro;
                $total_cartao += $sangria->cartao;
                $total_pix += $sangria->pix;
                $total_transf += $sangria->transferencia;
                $total_deposito += $sangria->deposito;
            
            $html .=    '<tr>';
            $html .=       '<td width="20%" style="font-size:12px;">'.$sangria->operador_nome.'</td>';
            $html .=       '<td width="20%" style="font-size:12px;">'.$sangria->supervisor_nome.'</td>';
            $html .=       '<td width="15%" style="text-align:center;  font-size:12px;">'.formata_data_banco_sem_hora($sangria->dt_mov). ' '. $sangria->horario .'</td>';
            $html .=       '<td width="10%" style="text-align:right;   font-size:12px;">'.number_format($sangria->valor,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($sangria->dinheiro,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($sangria->cartao,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($sangria->pix,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($sangria->transferencia,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($sangria->deposito,2).'</td>';
            $html .=    '</tr>';
                
            }
            
            $html .=            '<tr>';
            $html .=               '<td width="100%" colspan="9"><hr></td>';
            $html .=             ' </tr>';

            $html .=    '<tr>';
            $html .=       '<td width="20%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="20%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="15%" style="font-size:12px;">&nbsp;</td>';
            $html .=       '<td width="10%" style="text-align:right;   font-size:12px;">'.number_format($total_sangria,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_dinheiro,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_cartao,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_pix,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_transf,2).'</td>';
            $html .=       '<td width="10%" style="text-align:right;  font-size:12px;">'.number_format($total_deposito,2).'</td>';
            $html .=    '</tr>';

            
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
         // echo $html;
            
          $this->pdf->createPDF($html, $file_name, false);
            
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
       
  
}    