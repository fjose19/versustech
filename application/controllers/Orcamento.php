<?php

defined('BASEPATH') or exit('Ação Não Permitida');

class Orcamento extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }
        date_default_timezone_set('America/Sao_Paulo');

        $this->load->model('Orcamento_model');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        if ($financeiro->filial_ativo != 0) {
            redirect('alertas/permissaoacesso/6/0');
        }
    }


    public function pdf_orcamento($orca_id = NULL)
    {
        if (!$orca_id || !$this->core_model->get_by_id('orcamento', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'orca_id' => $orca_id))) {
            $this->session->set_flashdata('error', 'Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {

            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $orcamento  = $this->core_model->get_by_id('orcamento',array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'orca_id' => $orca_id));
            $produtos_orcamento = $this->core_model->get_all_order('orcamento_produtos',array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'orca_id' => $orca_id));
            $vendedor = $this->core_model->get_by_id('vendedores', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'id'=>$orcamento->orca_vendedor_id));


            $file_name = 'Orcamento_' . $orca_id . '_' . $_SESSION['franquia'] . '_' . $_SESSION['idFilial'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Orcamento</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px; border:1px solid" colspan="5">'
                . ' <strong>' . $filial->filial_razao_social . '</strong><br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Facebook:&nbsp;' . $filial->filial_facebook . '&nbsp;&nbsp; Instagram: &nbsp;' . $filial->filial_instagran . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=              ' <td style="width: 30%; font-size:14px; border:1px solid" colspan="2"> '
                . '    <strong>Num.. nº ' . $orcamento->orca_id . '</strong><br/>'
                . '    <strong> Data : ' . formata_data_banco_sem_hora($orcamento->orca_dt) . '</strong><br/>'
                . '    <strong> Vend.: ' . $vendedor->nome . ''
                . '</td>';

            $html .=            '</tr>';


            $html .=            '<tr>';
            $html .=                '<td colspan="7" style="text-align:Center; font-size:12px; border:1px solid"> '
                    . '<strong style="font-size:18px !important">ORÇAMENTO</strong><br/>'
                    . '<strong>Cliente: 0 &nbsp;-' . $orcamento->cliente_nome . '</strong><br/>'
                    . 'CPF: ' . $orcamento->cliente_cpf_cnpj . '<br/>'
                    . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">'
                . '<p>'

                . '<p><div style="float:left; width:20%">Obs:</div></p> <br>'
                . '<p><div style="float:left; width:100%">'. $orcamento->orca_obs .'</div></p> <br>'
                . '<p><div style="float:left; width:10%">&nbsp;</div></p> <br>'
                . '<p><div style="float:left; width:10%">&nbsp;</div></p> <br/>'
                . '</p>'

                . '</td>';


            $html .=               '<td colspan="4" style="font-size:14px; border:1px solid">'
                . '<p>'
                . '<p><div style="float:left; width:50%">Total Orçamento..:&nbsp;&nbsp;</div><br>'
                . '<p><div style="float:left; width:100%; font-size:24px; text-align:center">'. number_format($orcamento->orca_total_pagar,2) . '</div></p> <br>'
                . '<p><div style="float:left; width:100%"> &nbsp;</div></p> <br/>'
                . '</p>'
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=               '<td width="4%" style="border:1px solid">Codigo</td>';
            $html .=               '<td width="68%" style="text-align:center; border:1px solid">Descrição</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Und</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">P.Unit.</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Qtde</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Desc.</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">Total</td>';
            $html .=             ' </tr>';


            foreach ($produtos_orcamento as $produtos) {

                $html .=    '<tr>';
                $html .=       '<td width="4%" style="text-align:center; font-size:12px; border:1px solid">' . $produtos->prod_id . '</td>';
                $html .=       '<td width="68%" style="font-size:12px; border:1px solid">' . $produtos->prod_descr . '</td>';
                $html .=       '<td width="4%" style="text-align:center;  font-size:12px; border:1px solid">' . $produtos->prod_und . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px; border:1px solid">' . number_format($produtos->preco_unit,2) . '</td>';
                $html .=       '<td width="4%" style="text-align:right;   font-size:12px; border:1px solid">' . $produtos->qtde . '</td>';
                $html .=       '<td width="4%" style="text-align:right;   font-size:12px; border:1px solid">' . number_format($produtos->desconto,2) . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px; border:1px solid">' . number_format($produtos->total,2) . '</td>';
                $html .=    '</tr>';
            }

            $html .=            '<tr>';
            $html .=               '<td colspan="7" style="font-size:12px; border:1px solid">';
            $html .=                        '<p><div style="float:left; width:100%">Estou ciente e acordado com o prazo de validade deste orcamento com os precos supra relacionados de 7 dias uteis!</div></p><br/><br/><br/><br/><br/><br/>'
                
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            //  echo $html;

            $this->pdf->createPDF($html, $file_name, false);
        }
    }

    // eventos ajax:
    public function buscar_orcamentos(){
        if(!$this->input->is_ajax_request()){
           exit('Ação Não Permitida');   
        } else {

            $orcamento = $this->Orcamento_model->Orcamento_all(array('orcamento.franquia'=>$_SESSION['franquia'],
                                                                      'orcamento.filial_id'=>$_SESSION['idFilial']),
                                                                      'orcamento.orca_dt');
            if($orcamento){

               foreach( $orcamento as $row){
                    $a[] = [
                          $row->orca_id,
                          formata_data_banco_sem_hora($row->orca_dt),
                          $row->vendedor_nome,
                          $row->cliente_nome,
                          number_format($row->orca_total_pagar,2),
                          "
                                    <button title='Utilizar Orcamento' type='button' class='btn-sm btn-usar-orcamento' value='".$row->orca_id."'><i class='fas fa-plus'></i></button>
                                    <button title='Visualizar Orçamento' type='button' class='btn-sm btn-ver-orcamento'><i class='fas fa-search'></i></button>
                                    <button title='Apagar Registro' type='button' class='btn-sm btn-delete-orcamento'><i class='fas fa-user-minus'></i></button>
                        
                          
                          
                          " 
                    ];
                }

            } else {
                $a[] = [
                    '',
                    '',
                    '',
                    '',
                    '', 
                    '-'
                ];
            }

            $aOrcamento = [
                'data' => $a
            ];

            echo json_encode($aOrcamento);

        }

    }

    public function buscar_itens_orcamentos($orca_id = NULL){
        
        if(!$this->input->is_ajax_request()){
           exit('Ação Não Permitida');   
        } else {

            $itens_orcamento = $this->core_model->get_all('orcamento_produtos',array('franquia'=>$_SESSION['franquia'],
                                                                      'filial_id'=>$_SESSION['idFilial'],
                                                                      'orca_id'=>$orca_id));
                                                                      
            if($itens_orcamento){

                foreach($itens_orcamento as $row){

                    $a[] = array(
    
                        'prod_id' => $row->prod_id,
                        'prod_ean'=> $row->prod_ean,
                        'prod_descr' => $row->prod_descr,
                        'prod_und'=> $row->prod_und,
                        'preco_unit'=> number_format($row->preco_unit,2),
                        'tipo_preco'=> $row->tipo_preco,
                        'desconto'=> number_format($row->desconto,2),
                        'qtde' => $row->qtde,
                        'total'=> number_format($row->total,2)
        
                    );
    
                }
            }                                                      

            $_SESSION['orca_id'] = $orca_id;            
            echo json_encode($a);

        }

    }

    public function delete_orcamento($orca_id = NULL){

           if($orca_id){

              $orcamento = $this->core_model->get_by_id('orcamento',array('franquia'=>$_SESSION['franquia'], 
                                                                          'filial_id'=>$_SESSION['idFilial'],
                                                                          'orca_id'=>$orca_id));


              if($orcamento){


                $this->core_model->delete('orcamento_produtos', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));
                $this->core_model->delete('orcamento', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'orca_id'=>$orca_id));

                $a = array(
                    'retorno' => 200
                );

                echo json_encode($a);

              }

           }

    }
    
    public function buscar_alterar_orcamento($orca_id = NULL ){
        


            $orcamento = $this->core_model->get_by_id('orcamento', array(
                'franquia'  =>$_SESSION['franquia'],
                'filial_id' =>$_SESSION['idFilial'],
                'orca_id'   => $orca_id
            ));
            
            $itens_orcamento = $this->core_model->get_all('orcamento_produtos',array('franquia'=>$_SESSION['franquia'],
                                                                      'filial_id'=>$_SESSION['idFilial'],
                                                                      'orca_id'=>$orca_id));
                                                                      
            if($itens_orcamento){

                foreach($itens_orcamento as $row){

                    $a[] = array(
    
                        'prod_id' => $row->prod_id,
                        'prod_ean'=> $row->prod_ean,
                        'prod_descr' => $row->prod_descr,
                        'prod_und'=> $row->prod_und,
                        'preco_unit' => number_format($row->preco_unit, 2, '.', ''),
                        'tipo_preco'=> 'V',
                        'desconto'=> number_format($row->desconto, 2, '.', ''),
                        'qtde' => $row->qtde,
                        'total'=> number_format($row->total, 2, '.', ''),
        
                    );
    
                }
            }                                                      

            $_SESSION['orca_id'] = $orca_id;            
            
            $aRetorno = [
                'orcamento' => $orcamento,
                'itensOrcamento' => $a,
                'sessao' => $_SESSION
            ];
            
            echo json_encode($aRetorno);

        }
    
        
  
}




