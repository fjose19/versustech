<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Delphi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

      

        $this->load->model('Produtos_model');
        $this->load->model('Receber_model');

        date_default_timezone_set('America/Sao_Paulo');

    }
    
       private function sanitize($val)
    {
        return is_string($val) ? trim(html_escape($val)) : $val;
    }
    
    private function retornoErro($mensagem)
    {
        echo json_encode([
            'tem_erro' => true,
            'msg' => $mensagem
        ]);
        exit;
    }

    public function getdelphi(){
        echo json_encode([
            'versao' => '1.0.0.16',
            'vsincronizador' => '1.0.0.10'
        ]);
        exit;
    }
 
  public function dadosTransferencia(){

        $dt_inicial = $this->input->get('inicial');
        $dt_final   = $this->input->get('final');
        $tipo       = $this->input->get('tipo');
        $destino    = $this->input->get('destino');
        $franquia   = $this->input->get('franquia');
        $filialId   = $this->input->get('filial_id');

        $aParam = [
            'franquia' => $franquia
        ];

        if($tipo == '1'){
            if($destino != '0')
            $aParam['filial_destino'] = $destino;
            $aParam['filial_id']      = $filialId;
        }
       
        if($tipo == '2'){
            
            $aParam['filial_destino'] = $filialId;
            
            if($destino != '0')
            $aParam['filial_id']      = $destino;
        }

        if($dt_inicial)
        $aParam['data >='] = $dt_inicial;

        if($dt_final)
        $aParam['data <='] = $dt_final;

       

        $dados = $this->core_model->get_all_order('estoque_transferencia', $aParam, 'data');

        if($dados){

            foreach($dados as $ln){


                if($tipo == '1'){

                
                    $emitente = $this->core_model->get_fields('filial',array(
                    'franquia'=> $franquia,
                    'filial_id'=>$filialId,
                    ),
                    array(
                        'filial_nome_fantasia',
                    ));
        
                    $destinatario = $this->core_model->get_fields('filial',array(
                        'franquia'=> $franquia,
                        'filial_id'=> $ln->filial_destino,
                        ),
                    array(
                        'filial_nome_fantasia',
                    ));   
     
                }  
                
                if($tipo == '2'){

                
                    $destinatario = $this->core_model->get_fields('filial',array(
                    'franquia'=> $franquia,
                    'filial_id'=>$filialId,
                    ),
                    array(
                        'filial_nome_fantasia',
                    ));
        
                    $emitente = $this->core_model->get_fields('filial',array(
                        'franquia'=> $franquia,
                        'filial_id'=> $ln->filial_id,
                        ),
                    array(
                        'filial_nome_fantasia',
                    ));   
     
                }    

                if($tipo == '1'){

                    
                        if($ln->recebido_por != NULL){
                            $recebido = 'Recebida';
                        } else {
                            $recebido = 'Enviadas';
                        }
                    


                    $aDados[] = [
                        'num_fat'  => ($ln->recebido_por != NULL ? '<i class="fas fa-thumbs-up"></i>' : '<i class="fas fa-info-circle"></i>' ) . '&nbsp;&nbsp;'.$ln->num_fat,
                        'data'     => formata_data_banco_sem_hora($ln->data),
                        'tipo'     => $recebido,
                        'emitente' => $emitente[0]->filial_nome_fantasia,
                        'destino'  => $destinatario[0]->filial_nome_fantasia,
                        'valor'    => number_format($ln->valor,2),
                        'acoes' => '
                                   
                           <button title="Imprimir Transferência" class="btn-printTransferencia btn btn-sm btn-success" value="'.$ln->num_fat.'"><i class="fas fa-print"></i></button>
                           <button title="Transferência recebida por" class="btn-viewRecebido btn btn-sm btn-info" value="'.$ln->controle.'"><i class="fas fa-info-circle"></i></button>
                           <button title="Apagar Transferência" class="btn-apagaTransferencia btn btn-sm btn-danger" value="'.$ln->num_fat.'"><i class="fas fa-trash"></i></button></td>
       
                        '
                     ];
                } else {

                    if($tipo == '2'){
                        if($ln->recebido_por != NULL){
                            $recebido = 'Recebida';
                        } else {
                            $recebido = 'A Receber';
                        }
                    }

                    $aDados[] = [
                        'num_fat'  =>  ($ln->recebido_por != NULL ? '<i class="fas fa-thumbs-up"></i>' : '<i class="fas fa-info-circle"></i>' ) . '&nbsp;&nbsp;'.$ln->num_fat,
                        'data'     => formata_data_banco_sem_hora($ln->data),
                        'tipo'     => ($tipo == '1'?'Enviadas':$recebido),
                        'emitente' => $emitente[0]->filial_nome_fantasia,
                        'destino'  => $destinatario[0]->filial_nome_fantasia,
                        'valor'    => number_format($ln->valor,2),
                        'acoes' => '
                                   
                           <button title="Imprimir Transferência" class="btn-printTransferencia btn btn-sm btn-success" value="'.$ln->num_fat.'"><i class="fas fa-print"></i></button>
                           <button title="Transferência recebida por" class="btn-viewRecebido btn btn-sm btn-info" value="'.$ln->controle.'"><i class="fas fa-info-circle"></i></button>
                           <button title="Receber Transferência" class="btn-recebeTransferencia btn btn-sm btn-secondary" value="'.$ln->controle.'"><i class="fas fa-layer-group"></i></button></td>
       
                        '
                     ];
                }
             
            }

            $aRetorno = [
                'data' => $aDados
            ];
        } else {
           
            $aRetorno = [
                'param' => $aParam,
                'data' => []
            ];

        }


        echo json_encode($aRetorno);


    }


    public function Ativapdv(){
        
        // Recebe o JSON do corpo da solicitação POST
        $jsonData = $jsonData = file_get_contents('php://input');
            
        // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
     

        $aAtiva = [
            'franquia'   => $data->franquia,
            'filial_id'  => $data->filial_id,
            'hostname'   => $data->hostname,
            'serial'     => $data->serial,
            'so'         => $data->so,
            'iprede'     => $data->iprede,
            'titulo'     => $data->titulo,
            'situacao'   => 0,
            'ativo'      => 0
         ];
         


          $terminal = $this->core_model->get_by_id('terminal', array(
               'franquia'  => $data->franquia,
               'filial_id' => $data->filial_id,
               'serial'    => $data->serial 
          ));

          if($terminal){

            $aRetorno = [
                'tem_erro' => 'true',
                'erro'     => 'falha ao Ativar Dispositivo Motivo: Este Dispositivo ja está Registrado! Fale com o Administrador do Sistema.'
             ];

             echo json_encode($aRetorno);

          } else {



            try {
                
                $aAtiva = html_escape($aAtiva);
                $this->core_model->insert('terminal', $aAtiva);
                
                $aRetorno = [
                 'tem_erro' => 'false',
                ];
                
                echo json_encode($aRetorno);
                
              } catch (Exception $e) {
                
                   $aRetorno = [
                      'tem_erro' => 'true',
                      'erro'      => 'falha ao Ativar Dispositivo Motivo: ' . $e->getMessage()
                   ];
    
                   echo json_encode($aRetorno);
                  
              }


          }


     
      
    }



public function vendaspdv()
{
    $jsonData = file_get_contents('php://input');

    if (empty($jsonData)) {
        return $this->retornoErro("Requisição vazia ou inválida");
    }

    $data = json_decode($jsonData);

    if (!is_array($data)) {
        return $this->retornoErro("Formato de dados inválido");
    }

    $vendasRecebidas = [];

    foreach ($data as $vendaData) {
        // Sanitização e validação básicas
        $franquia   = $this->sanitize($vendaData->franquia ?? null);
        $filial_id  = $this->sanitize($vendaData->filial_id ?? null);

        
        $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'vendas', [
            'franquia' => $franquia,
            'filial_id' => $filial_id
        ]);

        $num_venda = (!empty($ult_reg)) ? $ult_reg->num_fat + 1 : 1;

        $num_fat_filial = $this->sanitize($vendaData->num_fat ?? 0);
        $qtdeProdutos   = $this->sanitize($vendaData->qtde_itens ?? 0);
        $hostname       = $this->sanitize($vendaData->hostname ?? '');
        $cliente_id     = $this->sanitize($vendaData->cliente_id ?? 0);
        $vendedor_id    = $this->sanitize($vendaData->vendedor_id ?? 0);
        $dt_venda       = $this->sanitize($vendaData->dt_venda ?? date('Y-m-d'));
        $cliente_fidelidade = $this->sanitize($vendaData->cliente_fidelidade ?? 'N');
        $cliente_telefone   = $this->sanitize($vendaData->cliente_telefone ?? '0');
        $situacaoVenda      = $this->sanitize($vendaData->situacao ?? 1);
        $motivoSituacao     = $this->sanitize($vendaData->motivoSituacao ?? '');
        $operadorSituacao   = $this->sanitize($vendaData->operadorSituacao ?? 0);
        $qtdeICancelados    = $this->sanitize($vendaData->qtde_ICancelados ?? 0);
        $hashVenda          = $this->sanitize($vendaData->hash ?? '');

        // Converte valores numéricos (centralizado para reaproveitamento)
        $formatValue = fn($val) => floatval(str_replace(',', '.', str_replace('.', '', $val)));

        $venda = html_escape([
            'franquia'       => $franquia,
            'filial_id'      => $filial_id,
            'num_fat'        => $num_venda,
            'num_fat_filial' => $num_fat_filial,
            'dt_venda'       => $dt_venda,
            'cliente_id'     => $cliente_id,
            'cliente_cpf_cnpj'   => $vendaData->cliente_cpf_cnpj ?? '',
            'cliente_nome'       => $vendaData->cliente_nome ?? '',
            'situacao'           => $situacaoVenda, 
            'status_ccx'         => '1',
            'operador_digitacao' => $vendedor_id,
            'qtde_itens'         => $qtdeProdutos - $qtdeICancelados,
            'origem_fatura'      => '1',
            'tipo_crediario'     => 'Proprio',
            'vendedor_id'        => $vendedor_id,
            'hostname'           => $hostname,
            'total_prod'         => $formatValue($vendaData->total_prod ?? 0),
            'total_desconto'     => $formatValue($vendaData->total_desconto ?? 0),
            'total_pagar'        => $formatValue($vendaData->total_pagar ?? 0),
            'dinheiro_recebido'  => $formatValue($vendaData->dinheiro_recebido ?? 0),
            'troco'              => $formatValue($vendaData->troco ?? 0),
            'dinheiro'           => $formatValue($vendaData->dinheiro ?? 0),
            'cartao'             => $formatValue($vendaData->cartao ?? 0),
            'pix'                => $formatValue($vendaData->pix ?? 0),
            'vlr_duplicata'      => $formatValue($vendaData->vlr_duplicata ?? 0),
            'cliente_fidelidade' => $cliente_fidelidade,
            'cliente_telefone' => $cliente_telefone,
            'qtde_ICancelados' => $qtdeICancelados,
            'motivoSituacao'   => $motivoSituacao,
            'operadorSituacao' => $operadorSituacao,
            'hash'             => $hashVenda
        ]);

        $this->core_model->insert('vendas', $venda);

        $vendasRecebidas[] = [
            'num_fat'     => $num_fat_filial,
            'num_fat_web' => $num_venda
        ];

        // Lançamento dos produtos
        if (!empty($vendaData->produtos) && is_array($vendaData->produtos)) {
            foreach ($vendaData->produtos as $produto) {
                $prodInsert = html_escape([
                    'franquia'  => $franquia,
                    'filial_id' => $filial_id,
                    'venda_id'  => $num_venda,
                    'num_fat_filial' => $num_fat_filial,
                    'dt_venda'    => $dt_venda,
                    'cliente_id'  => $cliente_id,
                    'vendedor_id' => $vendedor_id,
                    'prod_id'    => $produto->prod_id,
                    'prod_descr' => $produto->prod_descr,
                    'prod_und'   => $produto->prod_und,
                    'qtde'       => $formatValue($produto->qtde),
                    'preco_unit' => $formatValue($produto->preco_unit),
                    'total'      => $formatValue($produto->total),
                    'desconto'   => $formatValue($produto->desconto),
                    'entrega'    => '',
                    'grupo_id'   => '1',
                    'hostname'   => $hostname,
                    'situacao'   => $this->sanitize($produto->situacao ?? 0),
                    'motivoSituacao'   => $this->sanitize($produto->motivoSituacao ?? 0),
                    'operadorSituacao' => $this->sanitize($produto->operadorSituacao ?? 0),
                ]);

                $this->core_model->insert('vendas_produtos', $prodInsert);
            }
        }

        // Lançamento do cartão
        if (!empty($vendaData->vendascartao)) {
            foreach ($vendaData->vendascartao as $vcartao) {
                if ($formatValue($vcartao->vlr) > 0) {
                    $this->core_model->insert('vendas_cartao', html_escape([
                        'franquia' => $franquia,
                        'filial_id' => $filial_id,
                        'data' => $dt_venda,
                        'vendedor_id' => $vendedor_id,
                        'num_fat' => $num_venda,
                        'num_fat_filial' => $num_fat_filial,
                        'cartao_id' => $vcartao->cartao_id,
                        'vlr' => $formatValue($vcartao->vlr),
                        'situacao' => '1',
                        'hostname' => $hostname
                    ]));
                }
            }
        }

        // Lançamento de contas a receber
        $vlr_duplicata = $formatValue($vendaData->vlr_duplicata ?? 0);
        if ($vlr_duplicata > 0) {
            $this->core_model->insert('controle_receber', html_escape([
                'franquia' => $franquia,
                'filial_id' => $filial_id,
                'dt_mov' => $dt_venda,
                'dt_vcto' => date('Y-m-d', strtotime($dt_venda . ' +30 days')),
                'tipo_parcela' => 'Crediario',
                'plano' => '0+1',
                'cliente_id' => $cliente_id,
                'num_fat' => $num_venda,
                'num_fat_filial' => $num_fat_filial,
                'vlr_fat' => $formatValue($vendaData->total_pagar ?? 0),
                'vlr_aberto' => $vlr_duplicata,
                'vlr_parcela' => $vlr_duplicata,
                'vlr_juros' => 0,
                'vlr_quitado' => 0,
                'vlr_juros_rec' => 0,
                'situacao' => 1,
                'qtde_parcelas' => 1,
                'parcela' => '1',
                'dias_atraso' => 0,
                'operador_id_lcto' => $vendedor_id,
                'operador_id_quit' => 0,
                'operador_id_vinculado' => 0,
                'nome_comprador' => '---',
                'custo_id' => 0,
                'vendedor_id' => $vendedor_id,
                'hostname' => $hostname
            ]));
        }
    }

    echo json_encode([
        'tem_erro' => false,
        'vendas_recebidas' => $vendasRecebidas,
        'msg' => "Produto exportado com sucesso"
    ]);
}


    
    public function ecf()
    {
 

       // Recebe o JSON do corpo da solicitação POST
       $jsonData = $jsonData = file_get_contents('php://input');
        
       // Decodifica o JSON em um objeto PHP
       $data = json_decode($jsonData);
    

    
       $venda = $this->core_model->get_by_id('vendas', array(
          'franquia'  => $data->franquia,
          'filial_id' => $data->filial_id,
          'num_fat_filial'   => $data->num_fat,
          'vendedor_id'      => $data->vendedor_id
       ));


       // emite se encontrada a venda
       if($venda){
 
             $filial = $this->core_model->get_by_id('filial', array('franquia' => $data->franquia, 'filial_id' => $data->filial_id));
 
             
             $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'nfce', array('franquia' => $data->franquia, 'filial_id' => $data->filial_id));
       
             $nNFCe = $ult_reg->nfce_id + 1;
       
             $aDadosNFe = array(
                "nfe_tipo" => 'saida',
                "nfe_finalidade" => 'venda',
                "nfe_tipo_operacao" => 'interna',
                "nfe_dados_fiscais" => 'Obs:',
                "idNFe" => '0', // -> Deixar a que a APi Gere o numero sequencial
                "nfe_natureza_operacao" => 'Venda Consumidor Final'
             );
       
             $aDestinatario = array(
                "cpf_cnpj"  => $venda->cliente_cpf_cnpj,
                "rg_ie"     => '',
                "name"      => tirarAcentos($venda->cliente_nome),
                "address" => [
                   "xaddress" => $filial->filial_endereco,
                   "zip_code" => $filial->filial_cep,
                   "state"    => $filial->filial_estado,
                   "ibge"     => $filial->filial_ibge,
                   "city"     => tirarAcentos($filial->filial_cidade),
                   "district" => $filial->filial_bairro,
                   "country"  => "BR"
                ]
             );
       
             if ($venda->dinheiro > '0') {
       
                   $aMoeda[] = array(
                      'moeda' => 'dinheiro',
                      'vlr'   =>  $venda->dinheiro
                   );
             }
             if ($venda->cartao > '0') {
       
                   $aMoeda[] = array(
                      'moeda' => 'cartao_credito',
                      'vlr'   =>  $venda->cartao
                   );
             }
             if ($venda->cartao_debito > '0') {
       
                   $aMoeda[] = array(
                      'moeda' => 'cartao_debito',
                      'vlr'   =>  $venda->cartao_debito
                   );
             }
             if ($venda->pix > '0') {
                   $aMoeda[] = array(
                      'moeda' => 'pix',
                      'vlr'   =>  $venda->pix
                   );
             }
             if ($venda->vlr_duplicata > '0') {
                   $aMoeda[] = array(
                      'moeda' => 'duplicata',
                      'vlr'   =>  $venda->duplicata
                   );
             }
          
       
             $aPgto = array(
                "total_products" => number_format($venda->total_prod, 2),
                "total discount" => number_format($venda->total_desconto, 2),
                "total_nfe"    => number_format($venda->total_pagar, 2),
                "type_payents" => 'avista',
                "payment" => $aMoeda,
                "troco" => number_format($venda->troco,2)
             );
       
             $produtos_vendas = $this->core_model->get_all('vendas_produtos', array(
                'franquia'  => $data->franquia,
                'filial_id' => $data->filial_id,
                'venda_id'  => $venda->num_fat,
                'vendedor_id' => $venda->vendedor_id
             ));
       
             foreach ($produtos_vendas as $produtos) {
       
               
                $dadosFiscais = $this->core_model->get_by_id('produtos', array(
                   'franquia' => $data->franquia,
                   'filial_id' => $data->filial_id,
                   'prod_id' => $produtos->prod_id
                ));
       
                if($dadosFiscais){
       
                   $aProdutos[] = array(
                      'prod_id'             => $produtos->prod_id,
                      'prod_descr'          => $produtos->prod_descr,
                      'prod_ean'            => $produtos->prod_id,
                      'prod_unidade'        => $produtos->prod_und,
                      'prod_preco'          => $produtos->preco_unit,
                      'prod_qtde'           => $produtos->qtde,
                      'prod_total'          => $produtos->total + $produtos->desconto,
                      'prod_desconto'       => $produtos->desconto,
                      'prod_vlr_total'      => $produtos->total,
                      'prod_peso_bruto'     => 0,
                      'prod_peso_liquido'   => 0,
                      'prod_cfop'           => $dadosFiscais->prod_cfop,
                      'prod_ncm'            => $dadosFiscais->prod_ncm,
                      'prod_icms'           => $dadosFiscais->prod_cst_icms,
                      'prod_ipi'            => $dadosFiscais->prod_cst_ipi,
                      'prod_pis'            => $dadosFiscais->prod_cst_pis,
                      'prod_cofins'         => $dadosFiscais->prod_cst_cofins,
                      'prod_aliq_icms'      => $dadosFiscais->prod_aliq_icms,
                      'prod_aliq_ipi'       => $dadosFiscais->prod_aliq_ipi,
                      'prod_aliq_pis'       => $dadosFiscais->prod_aliq_pis,
                      'prod_aliq_cofins'    => $dadosFiscais->prod_aliq_cofins,
                      'prod_vlr_icms'       => 0,
                      'prod_vlr_ipi'        => 0,
                      'prod_vlr_pis'        => 0,
                      'prod_vlr_cofins'     => 0,
                      'prod_bc_icms'        => 0,
                      'prod_ibptax_municipal' => 0,
                      'prod_ibptax_estadual'  => 0,
                      'prod_ibptax_nacional'  => 0,
                      'prod_info_adicionais'  => 0,
       
                    );
                    
                } else {
                    
                    
                     $aProdutos[] = array(
                      'prod_id'             => $produtos->prod_id,
                      'prod_descr'          => $produtos->prod_descr,
                      'prod_ean'            => $produtos->prod_id,
                      'prod_unidade'        => $produtos->prod_und,
                      'prod_preco'          => $produtos->preco_unit,
                      'prod_qtde'           => $produtos->qtde,
                      'prod_total'          => $produtos->total + $produtos->desconto,
                      'prod_desconto'       => $produtos->desconto,
                      'prod_vlr_total'      => $produtos->total,
                      'prod_peso_bruto'     => 0,
                      'prod_peso_liquido'   => 0,
                      'prod_cfop'           => '5102',
                      'prod_ncm'            => '00000000',
                      'prod_icms'           => '102',
                      'prod_ipi'            => '',
                      'prod_pis'            => '',
                      'prod_cofins'         => '',
                      'prod_aliq_icms'      => 0,
                      'prod_aliq_ipi'       => 0,
                      'prod_aliq_pis'       => 0,
                      'prod_aliq_cofins'    => 0,
                      'prod_vlr_icms'       => 0,
                      'prod_vlr_ipi'        => 0,
                      'prod_vlr_pis'        => 0,
                      'prod_vlr_cofins'     => 0,
                      'prod_bc_icms'        => 0,
                      'prod_ibptax_municipal' => 0,
                      'prod_ibptax_estadual'  => 0,
                      'prod_ibptax_nacional'  => 0,
                      'prod_info_adicionais'  => 0,
                    );
                }
             }
       
       
             $aNfeSaida = array(
                "dadosNFe" => $aDadosNFe,
                "customer" => $aDestinatario,
                "items"    => $aProdutos,
                "payments" => $aPgto,
             );
             
         
       
             // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
             $host = 'https://versustech.com.br/apifiscal/public/nfce/create';
             $request_headers = array(
                "token:" . $filial->token,
                "franquia:" . $filial->franquia,
                'filial_cnpj:' . preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
                "Content-Type:" . 'application/json',
             );
       
             $ch = curl_init();
             curl_setopt($ch, CURLOPT_URL, $host);
             curl_setopt($ch, CURLOPT_POST, true);
             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
             curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
             curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($aNfeSaida));
       
             $result = curl_exec($ch);
 
       
             if (curl_errno($ch)) {
                print "Error: " . curl_error($ch);
                exit();
             }
       
             curl_close($ch);
       
             // ler retorno da api
             $resultado = json_decode($result);
       
       
             if ($resultado->cstat == 100) {
       
                $dataNFCe['cliente_id'] = 0;
                $dataNFCe['cliente_cpf_cnpj'] = $venda->cliente_cpf_cnpj;
                $dataNFCe['cliente_nome'] = tirarAcentos($venda->cliente_nome);
                $dataNFCe['franquia']    = $data->franquia;
                $dataNFCe['filial_id']   = $data->filial_id;
                $dataNFCe['operador_id'] = $venda->vendedor_id;
                $dataNFCe['dt_emissao']  = date('Y-m-d');
                $dataNFCe['nfe_valor']   = number_format($venda->total_pagar, 2);
                $dataNFCe['chave']       = $resultado->retNFe->chave;
                $dataNFCe['nfe_cstat']   = 100;
                $dataNFCe['nfce_id']     = $nNFCe;
                $dataNFCe['venda_id']    = $venda->num_fat;
                $dataNFCe['protocolo']   = 0;
               
                
       
                $dataNFCe = html_escape($dataNFCe);
       
                $this->core_model->insert('nfce', $dataNFCe);
       
                // atualiza dados da venda com nfce
                $dataVenda['num_nfce'] = $nNFCe;
                $dataVenda['dt_nfce']  = date('Y-m-d');
       
                $dataVenda = html_escape($dataVenda);
       
                $this->core_model->update('vendas', $dataVenda, array('franquia' => $data->franquia, 'filial_id'=>$data->filial_id, 'num_fat' => $venda->num_fat));
       
 
            
                echo  $resultado->retAutoriza->xml;
 
             } else {
                echo '<pre>';
                print_r($result);
                exit();
             }
             
             
 
       }
 
       
       
    }

    
    public function getprodutos($franquia,$filial){
    
          $produtos               = $this->core_model->get_all('produtos',array('franquia'=> $franquia,'filial_id'=>$filial));
          $produtos_grupos        = $this->core_model->get_all('grupos_produtos',array('franquia'=> $franquia,'filial_id'=>$filial));
          $precos                 = $this->core_model->get_all('produtos_precos',array('franquia'=> $franquia,'filial_id'=>$filial));
          $clientes               = $this->core_model->get_all('clientes',array('franquia'=> $franquia,'filial_id'=>$filial));
          $clientes_enderecos     = $this->core_model->get_all('clientes_enderecos',array('franquia'=> $franquia));
          $vendas                 = $this->core_model->get_all('vendas',array('franquia'=> $franquia,'filial_id'=>$filial));
          $vendas_produtos        = $this->core_model->get_all('vendas_produtos',array('franquia'=> $franquia,'filial_id'=>$filial));
          $vendedores             = $this->core_model->get_all('vendedores',array('franquia'=> $franquia,'filial_id'=>$filial));
          $nfce                   = $this->core_model->get_all('nfce',array('franquia'=> $franquia,'filial_id'=>$filial));
          $controle_pagar         = $this->core_model->get_all('controle_pagar',array('franquia'=> $franquia,'filial_id'=>$filial));
          $controle_receber       = $this->core_model->get_all('controle_receber',array('franquia'=> $franquia,'filial_id'=>$filial));
          $controle_receber_haver = $this->core_model->get_all('controle_receber_haver',array('franquia'=> $franquia,'filial_id'=>$filial));
          $fornecedores           = $this->core_model->get_all('fornecedores',array('franquia'=> $franquia));
          
          $a = [
          
             'produtos' => $produtos,
             'produtos_grupos' => $produtos_grupos,
             'produtos_precos' => $precos,
             'clientes'        => $clientes,
             'clientes_enderecos' => $clientes_enderecos,
             'vendas' => $vendas,
             'vendas_produtos' => $vendas_produtos,
             'vendedores' => $vendedores,
             'nfce' => $nfce,
             'controle_pagar' => $controle_pagar,
             'controle_receber' => $controle_receber,
             'controle_receber_haver' => $controle_receber_haver,
             'fornecedores' => $fornecedores
              
          ];
          
          echo json_encode($a);
        
        
    }
    
    public function getprodutospdv(){
    
    
       // Recebe o JSON do corpo da solicitação POST
        $jsonData = file_get_contents('php://input');
        
        // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        
        $franquia =  $data->franquia;
        $filial_id = $data->filial_id;
        $sincronizado_em = $data->sincronizado_em;
      
    
        $produtos = $this->core_model->get_all('produtos',array(
            'franquia'=> $franquia,
            'filial_id'=>$filial_id,
            'prod_dt_altera >=' =>  str_replace('-','/', $sincronizado_em)
        ));
        
        $precos = $this->core_model->get_all('produtos_precos',array(
            'franquia'=> $franquia,
            'filial_id'=>$filial_id,
            'alterado_em >=' => str_replace('-','/', $sincronizado_em)
        ));
        
        $qtde_produtos = count($produtos);
        $qtde_precos   = count($precos);
          
        if($produtos != '' || $precos != ''){
              
               $a = [
          
               'retorno'  => true,
               'qtde_produtos' => $qtde_produtos,
               'qtde_precos'   => $qtde_precos,
               'produtos' => $produtos,
               'precos'   => $precos
               
              
             ]; 
             
          } else {
             $a = [
          
               'retorno' => false,
               'dados'   => [
                   'produtos' => '',
                   'precos'   => '',
                   'qtde_produtos'  => 0,
                    'qtde_precos'   => 0,
                ]
              
             ]; 
          }
          
          echo json_encode($a);
        
        
    }
    
  
    
    public function getprodutospdvsysversus(){
    
    
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
         $sincronizado_em = $data->sincronizado_em;
       
        $produtos = $this->core_model->ajax_tabela_precos_pdv(array(
            'produtos.franquia' => $franquia,
            'produtos.filial_id'=>$filial_id,
            'produtos_precos.alterado_em >=' =>  $sincronizado_em
        ));

         $qtde_produtos = count($produtos);
           
         if($produtos != ''){
               
                $a = [
           
                'retorno'  => true,
                'qtde_produtos' => $qtde_produtos,
                'produtos' => $produtos,
                'sincronizado_em' => $sincronizado_em
               
              ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'dados'   => [
                    'produtos' => '',
                    'qtde_produtos'  => 0,
                    'sincronizado_em' => $sincronizado_em
                 ]
               
              ]; 
           }
           
           echo json_encode($a);
         
         
     }


    public function addprodutos(){
        
        // Recebe o JSON do corpo da solicitação POST
        $jsonData = file_get_contents('php://input');
        
        // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
        
      
       
        $produtos = [
           'franquia' =>  $data->franquia,
           'filial_id' => $data->filial_id,
           'prod_cod_barra'=> $data->prod_cod_barra,
           'prod_descr'=> $data->prod_descr,
           'prod_und_varejo'=> $data->prod_und_varejo,
           'prod_sessao'=> $data->prod_sessao,
           'prod_grupo_id'=> $data->prod_grupo_id,
           'prod_subgrupo_id'=> $data->prod_subgrupo_id,
           'prod_marca_id'=> $data->prod_marca_id,
           'prod_classe_id'=> $data->prod_classe_id,
           'prod_und_atacado'=> $data->prod_und_atacado,
           'prod_altera_descr'=> $data->prod_altera_descr,
           'prod_usa_balanca'=> $data->prod_usa_balanca,
           'prod_ativo'=> $data->prod_ativo,
           'prod_ncm' => $data->prod_ncm,
           'prod_cfop' => $data->prod_cfop,
           'prod_cst_icms' => $data->prod_cst_icms,
           'prod_aliq_icms' => $data->prod_aliq_icms,
           'prod_tipo_cad' => $data->prod_tipo_cad,
           'prod_kit' => $data->prod_kit,
           'prod_usa_serial' => $data->prod_usa_serial,
           'prod_dt_cadastro' => date('Y-m-d'),
           'prod_user_cad' => $data->prod_user_cad,
           'prod_user_altera' => $data->prod_user_altera,
           'prod_dt_altera' =>  date('Y-m-d')
            
        ];
        
         
       
        $chek = $this->core_model->get_by_id('produtos',array('franquia'=>$data->franquia,  'prod_cod_barra'=> $data->prod_cod_barra));
    
        if($chek == ''){
          
            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'produtos', array('franquia' => $data->franquia));
            $dadosfilial = $this->core_model->get_by_id('filial', array('franquia' => $data->franquia, 'filial_id' => $data->filial_id));
    
            
            if ($ult_reg) {
    
                    $produtos['prod_id'] = $ult_reg->prod_id + 1;
                    $codigo = $ult_reg->prod_id + 1;
                    $ean = '';
    
                    if (empty($data->prod_cod_barra) || $data->prod_cod_barra == '') {
    
                        if ($dadosfilial->ean_13 == 'S') {
                            $qtde_string = strlen($codigo);
    
                            switch ($qtde_string):
                                case 12:$ean = '7';break;
                                case 11:$ean = '70';break;
                                case 10:$ean = '700';break;
                                case  9:$ean = '7000';break;
                                case  8:$ean = '70000';break;
                                case  7:$ean = '700000';break;
                                case  6:$ean = '7000000';break;
                                case  5:$ean = '70000000';break;
                                case  4:$ean = '700000000';break;
                                case  3:$ean = '7000000000';break;
                                case  2:$ean = '70000000000';break;
                                case  1:$ean = '700000000000';break;
                            endswitch;
    
                            $ean = $ean . $codigo;
                        } else {
                            $ean = $codigo;
                        }
    
    
                        $produtos['prod_cod_barra'] = $ean;
                    }
                    
            } else {
                    $produtos['prod_id'] = 1;
                    $codigo = 1;
    
                    if (empty($data->prod_cod_barra) || ($data->prod_cod_barra == '')) {
    
                        if ($dadosfilial->ean_13 == 'S') {
                            $ean = '7000000000001';
                        } else {
                            $ean = $codigo;
                        }
    
                        $produtos['prod_cod_barra'] = $ean;
                    }
            }
    
            if (!empty($data->prod_cod_barra)) {
                    $produtos['prod_cod_barra'] = $data->prod_cod_barra;
            }
  
            $produtos = html_escape($produtos);
                
            $estoque = [
                        'franquia' =>$data->franquia,
                        'filial_id' => $data->filial_id,
                        'prod_id' => $codigo,
                        'prod_cod_barra' =>$produtos['prod_cod_barra'],
                        'qtde' => $data->qtde
            ];
            $estoque = html_escape($estoque);
            
            $preco = [
                        'franquia' =>$data->franquia,
                        'filial_id' => $data->filial_id,
                        'prod_id' => $codigo,
                        'prod_cod_barra' =>$produtos['prod_cod_barra'],
                        'preco_c' => str_replace(',', '.', $data->preco_c),
                        'preco_vv'=> str_replace(',', '.', $data->preco_vv),
                        'preco_vp' => str_replace(',', '.', $data->preco_vp),
                        'preco_va' => str_replace(',', '.', $data->preco_va),
                        'lucro_margem' => str_replace(',', '.', $data->lucro_margem),
                        'lucro_unit' => str_replace(',', '.', $data->lucro_margem),
            ];
            $preco = html_escape($preco);

            // bloco inserir array
            
            $ObjRetorno = [];
            
            try {
                
              $this->core_model->insert('produtos', $produtos);
              
              $retorno = [
                 
                  'msg' => "Produto Exportado com Sucesso",
                 
              ];
              
              array_push($ObjRetorno, $retorno);
              
              
              
            } catch (Exception $e) {
              
                 $aRetorno = [
                    'tem_erro' => 'true',
                    'msg'      => 'falha ao exportar produto',
                    'erro'     => $e->getMessage()
                 ];
                 echo json_encode($aRetorno);
                
            }
            
            try {
                
               $this->core_model->insert('estoque', $estoque);
               
                $retorno = [
                
                  'msg' => "Estoque Exportado com Sucesso",
                  
              ];
              
              array_push($ObjRetorno, $retorno);
              
            } catch (Exception $e) {
              
                 $aRetorno = [
                    'tem_erro' => 'true',
                    'msg'      => 'falha ao exportar Estoque do produto',
                    'erro'     => $e->getMessage()
                 ];
                 echo json_encode($aRetorno);
                
            }
            
            try {
                
               $this->core_model->insert('produtos_precos', $preco);
               
                $retorno = [
                  
                  'msg' => "Precos Exportado com Sucesso",
                 
              ];
              
              array_push($ObjRetorno, $retorno);
              
            } catch (Exception $e) {
              
                 $aRetorno = [
                    'tem_erro' => 'true',
                    'msg'      => 'falha ao exportar Estoque do produto',
                    'erro'     => $e->getMessage()
                 ];
                 echo json_encode($aRetorno);
                
            }
            
            echo json_encode($ObjRetorno);     
            
        } else {
            
             $aRetorno = [
                    'tem_erro' => 'true',
                    'msg'      => 'Produto ja exportado'
                 ];
                 
             echo json_encode($aRetorno);
            
            
        }

        
        
        }
        
    public function addprodutos_all(){
        

        // Recebe o JSON do corpo da solicitação POST
       // $jsonData = file_get_contents('php://input');
       
       $jsonData = file_get_contents(($_SERVER['DOCUMENT_ROOT'].'/public/arquivos/produtos.json'));
        
        
       // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
        
        $qtde = count($data);
       
        
        for($i = 0; $i < $qtde; $i++){
       
            $chek = $this->core_model->get_by_id('produtos',array('franquia'=>$data[$i]->franquia,  'prod_cod_barra'=> $data[$i]->prod_cod_barra,  'filial_id'=> $data[$i]->filial_id));
       
            if($chek == ''){
       
                $produtos = [
                   'franquia' =>  $data[$i]->franquia,
                   'filial_id' => $data[$i]->filial_id,
                   'prod_id'   => $data[$i]->prod_id,
                   'prod_cod_barra'=> $data[$i]->prod_cod_barra,
                   'prod_descr'=> $data[$i]->prod_descr,
                   'prod_und_varejo'=> $data[$i]->prod_und_varejo,
                   'prod_sessao'=> $data[$i]->prod_sessao,
                   'prod_grupo_id'=> $data[$i]->prod_grupo_id,
                   'prod_subgrupo_id'=> $data[$i]->prod_subgrupo_id,
                   'prod_marca_id'=> $data[$i]->prod_marca_id,
                   'prod_classe_id'=> $data[$i]->prod_classe_id,
                   'prod_und_atacado'=> $data[$i]->prod_und_atacado,
                   'prod_altera_descr'=> $data[$i]->prod_altera_descr,
                   'prod_usa_balanca'=> $data[$i]->prod_usa_balanca,
                   'prod_ativo'=> $data[$i]->prod_ativo,
                   'prod_ncm' => $data[$i]->prod_ncm,
                   'prod_cfop' => $data[$i]->prod_cfop,
                   'prod_cst_icms' => $data[$i]->prod_cst_icms,
                   'prod_aliq_icms' => $data[$i]->prod_aliq_icms,
                   'prod_tipo_cad' => $data[$i]->prod_tipo_cad,
                   'prod_kit' => $data[$i]->prod_kit,
                   'prod_usa_serial' => $data[$i]->prod_usa_serial,
                   'prod_dt_cadastro' => $data[$i]->dt_cadastro,
                   'prod_user_cad' => $data[$i]->prod_user_cad,
                   'prod_user_altera' => $data[$i]->prod_user_altera,
                   'prod_dt_altera' =>  date('Y-m-d')
                    
                ];
                
                //validando produtos
                if($data[$i]->prod_ncm =="" || strlen($data[$i]->prod_ncm) != 8){
                  $produtos['prod_ncm'] = '00000000';  
                }
                if($data[$i]->prod_cfop =="" || strlen($data[$i]->prod_cfop) != 4){
                   $produtos['prod_cfop'] = '5405';
                   $produtos['prod_cst_icms'] = 500;
                } else {
                    
                    if($data[$i]->prod_cfop == '5405')
                    $produtos['prod_cst_icms'] = 500;
                    
                    if($data[$i]->prod_cfop == '5102')
                    $produtos['prod_cst_icms'] = 102;
                }
                
                 
                
                //fim validacoes
                $produtos = html_escape($produtos);
                
                $estoque = [
                            'franquia' =>$produtos['franquia'],
                            'filial_id' => $produtos['filial_id'],
                            'prod_id' => $produtos['prod_id'],
                            'prod_cod_barra' =>$produtos['prod_cod_barra'],
                            'qtde' => $data[$i]->qtde
                ];
                $estoque = html_escape($estoque);
           
                $preco = [
                            'franquia' =>$produtos['franquia'],
                            'filial_id' => $produtos['filial_id'],
                            'prod_id' => $produtos['prod_id'],
                            'prod_cod_barra' =>$produtos['prod_cod_barra'],
                            'preco_c' => str_replace(',', '.', $data[$i]->preco_c),
                            'preco_vv'=> str_replace(',', '.', $data[$i]->preco_vv),
                            'preco_vp' => str_replace(',', '.', $data[$i]->preco_vp),
                            'preco_va' => str_replace(',', '.', $data[$i]->preco_va),
                            'lucro_margem' => str_replace(',', '.', $data[$i]->lucro_margem),
                            'lucro_unit' => str_replace(',', '.', $data[$i]->lucro_margem),
                ];
                $preco = html_escape($preco);
                
            
            
                try {
                    
                    $this->core_model->insert('produtos', $produtos);
                    $this->core_model->insert('estoque', $estoque);
                    $this->core_model->insert('produtos_precos', $preco);
                  
                } catch (Exception $e) {
                  
                     $aRetorno = [
                        'tem_erro' => 'true',
                        'msg'      => 'falha ao exportar Registro',
                        'erro'     => $e->getMessage()
                     ];
                     echo json_encode($aRetorno);
                    
                }
                
        
            }
        }


        $retorno = [
                 
            'msg' => "Produto Exportado com Sucesso",
                 
        ];
       
        echo json_encode($retorno);  
        
    }  
    
    public function cancelavenda(){
    
        // Recebe o JSON do corpo da solicitação POST
        $jsonData = file_get_contents('php://input');

        // Decodifica o JSON em um objeto PHP
        $res = json_decode($jsonData);

        // Como o JSON vem envelopado em um array [...], pegamos a primeira posição
        if (is_array($res) && isset($res[0])) {
            $data = $res[0];
        } else {
            $data = $res; // Caso envie o objeto direto no futuro
        }

        // Se $data estiver vazio ou não for um objeto, interrompe para evitar novos erros
        if (!$data || !is_object($data)) {
            echo json_encode(['retorno' => false, 'erro' => 'Dados inválidos']);
            return;
        }

        $condicoes = [
        'franquia'   => $data->franquia,
        'filial_id'  => $data->filial_id,
        'dt_venda'   => $data->dt_venda,
        'vendedor_id'=> $data->vendedor_id,
        ];

        $condicoesCtaReceber = [
        'franquia'    => $data->franquia,
        'filial_id'   => $data->filial_id,
        'dt_mov'      => $data->dt_venda,
        'vendedor_id' => $data->vendedor_id,
        ];
        
        if($data->num_fat != 0){
        $condicoes['num_fat_filial'] = $data->num_fat;
        $condicoesCtaReceber['num_fat_filial'] = $data->num_fat;
        }

        // Nota: Corrigido também de qtdeICancelados para qtde_ICancelados para bater com seu JSON
        $aSituacaoVenda = [
            'situacao'         => '0',
            'motivoSituacao'   => $data->motivoSituacao,
            'operadorSituacao' => $data->operadorSituacao,
            'qtde_ICancelados' => $data->qtde_ICancelados 
        ];

        $aSituacaoCtaReceber = [
            'situacao'         => '0',
        ];

        // Executa os updates no banco
        $this->core_model->update('vendas', $aSituacaoVenda, $condicoes);
        $this->core_model->update('controle_receber', $aSituacaoCtaReceber, $condicoesCtaReceber);

        // Retorna dados da venda
        $getVenda = $this->core_model->get_by_id('vendas', array(
                    'franquia'   => $data->franquia,
                    'filial_id'  => $data->filial_id,
                    'dt_venda'   => $data->dt_venda,
                    'vendedor_id'=> $data->vendedor_id,
                    'num_fat_filial' => $data->num_fat
        ));

        echo json_encode([
            'retorno' => true,
            'vendas_recebidas' => $getVenda,
            'msg' => "Cancelamento realizado com sucesso"
        ]);

    }
    
    public function deletevendas(){
      
             // Recebe o JSON do corpo da solicitação POST
             $jsonData = file_get_contents('php://input');
        
             // Decodifica o JSON em um objeto PHP
             $data = json_decode($jsonData);

             $condicoes = [
                'franquia' => $data->franquia,
                'filial_id' => $data->filial_id,
                'dt_venda'  => $data->dt_venda,
                'vendedor_id' => $data->vendedor_id
             ];


             $condicoesCtaReceber = [
                'franquia'  => $data->franquia,
                'filial_id' => $data->filial_id,
                'dt_mov'      => $data->dt_venda,
                'vendedor_id' => $data->vendedor_id
             ];
             
             if($data->num_fat != 0){
               
                $condicoes['num_fat_filial'] = $data->num_fat;
                $condicoesCtaReceber['num_fat_filial'] = $data->num_fat;

             }

             
             // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
             $this->core_model->delete('vendas',$condicoes);
             $this->core_model->delete('vendas_produtos',$condicoes);
             $this->core_model->delete('controle_receber',$condicoesCtaReceber);


            $retorno = [
                'retorno' => true, 
            ];
           
            echo json_encode($retorno);  


    }
    
    public function deletevendashostname(){
      
             // Recebe o JSON do corpo da solicitação POST
             $jsonData = file_get_contents('php://input');
        
             // Decodifica o JSON em um objeto PHP
             $data = json_decode($jsonData);

             $condicoes = [
                'franquia'  => $data->franquia,
                'filial_id' => $data->filial_id,
                'dt_venda'  => $data->dt_venda,
                'hostname'  => $data->hostname,
                'vendedor_id' => $data->operadorid
             ];


             $condicoesCtaReceber = [
                'franquia'  => $data->franquia,
                'filial_id' => $data->filial_id,
                'dt_mov'    => $data->dt_venda,
                'hostname'  => $data->hostname,
                'vendedor_id' => $data->operadorid
             ];
             
             $condicoesVendaCartao = [
                'franquia'  => $data->franquia,
                'filial_id' => $data->filial_id,
                'data'      => $data->dt_venda,
                'hostname'  => $data->hostname,
                'vendedor_id' => $data->operadorid
             ];
             
           
             // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
             $this->core_model->delete('vendas',$condicoes);
             $this->core_model->delete('vendas_produtos',$condicoes);
             $this->core_model->delete('controle_receber',$condicoesCtaReceber);
             $this->core_model->delete('vendas_cartao', $condicoesVendaCartao);


            $retorno = [
                'retorno' => true, 
            ];
           
            echo json_encode($retorno);  


    }
    
    public function addgrupos(){
        

        // Recebe o JSON do corpo da solicitação POST
        $jsonData = file_get_contents('php://input');
        
       // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
        
        $qtde = count($data);
       
        
        for($i = 0; $i < $qtde; $i++){
       
                $grupo = [
                   'franquia' =>  $data[$i]->franquia,
                   'filial_id' => $data[$i]->filial_id,
                   'grupo_prod_id'   => $data[$i]->id,
                   'grupo_prod_nome'=> $data[$i]->nome,
                   'grupo_prod_cfop'=> $data[$i]->cfop,
                   'grupo_prod_icms'=> $data[$i]->icms,
                   'grupo_prod_ncm'=> $data[$i]->ncm,
                ];
                
                //validando produtos
                if($data[$i]->ncm =="" || strlen($data[$i]->ncm) != 8){
                  $grupo['grupo_prod_ncm'] = '00000000';  
                }
                if($data[$i]->cfop =="" || strlen($data[$i]->cfop) != 4){
                   $grupo['grupo_prod_cfop'] = '5405';
                   $grupo['grupo_prod_icms'] = 500;
                } else {
                    
                    if($data[$i]->cfop == '5405')
                    $grupo['grupo_prod_icms'] = 500;
                    
                    if($data[$i]->cfop == '5102')
                    $grupo['grupo_prod_icms'] = 102;
                }
                
                //fim validacoes
                $grupo = html_escape($grupo);
       
            
                try {
                    
                    $this->core_model->insert('grupos_produtos', $grupo);
                  
                } catch (Exception $e) {
                  
                     $aRetorno = [
                        'tem_erro' => 'true',
                        'msg'      => 'falha ao exportar Registro',
                        'erro'     => $e->getMessage()
                     ];
                     echo json_encode($aRetorno);
                    
                }
                
        }


        $retorno = [
                 
            'msg' => "Grupo Exportado com Sucesso",
                 
        ];
       
        echo json_encode($retorno);  
        
    }
    
    
    public function sangriaspdv(){
        
         // Recebe o JSON do corpo da solicitação POST
       $jsonData = $jsonData = file_get_contents('php://input');
        
       // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
        
        $qtde = count($data);

        
        for($i = 0; $i < $qtde; $i++){

                // alterado para contrato global

                $supervisor = $this->core_model->get_by_id('vendedores', array(
                    'franquia' => $data[$i]->franquia,
                    'filial_id' => $data[$i]->filial_id,
                    'id' =>  $data[$i]->supervisorid
                ));

                
                if($supervisor){
                    $supervisor_nome = $supervisor->nome;    
                } else {
                    $supervisor_nome = 'Sup. Invalido';
                }
                   
       
                $sangria = [
                   'franquia'       => $data[$i]->franquia,
                   'filial_id'      => $data[$i]->filial_id,
                   'tipo_sangria'   => 'Vendas',
                   'id_sangria_pdv' => $data[$i]->id,
                   'dt_mov'         => $data[$i]->data,
                   'horario'        => $data[$i]->horario,
                   'valor'          => str_replace(',', '.', str_replace('.', '', $data[$i]->valor)),
                   'dinheiro'       => str_replace(',', '.', str_replace('.', '', $data[$i]->valor)),
                   'operador_controle' => 0,
                   'operador_nome'     => '',
                   'supervisor_controle' => $data[$i]->supervisorid,
                   'supervisor_nome'     => $supervisor_nome,
                   'vendedor_id'         => $data[$i]->operadorid,
                   'referente'           => 'Sangria Caixa ' . $data[$i]->operadorid,
                   'hostname'            => $data[$i]->hostname
                   
                ];
                
                $sangria = html_escape($sangria);
                $this->core_model->insert('sangrias', $sangria);
                    
                    //monta array para devolucao das vendas gravadas, as mesmas serão removidas no terminal do cliente
                    $sangriasRecebidas[] = array(
                        'id' => $data[$i]->id,
                    );
                    
                    
                 


        }

        
            $retorno = [
                'tem_erro' => false, 
                'sangrias_recebidas' => $sangriasRecebidas,   
                'msg' => "Sangrias recebidas com Sucesso",
                 
            ];  
       


        echo json_encode($retorno);  
        
    }
    
    public function sangriaspdvDel(){
        
       // Recebe o JSON do corpo da solicitação POST
       $jsonData = $jsonData = file_get_contents('php://input');
        
       // Decodifica o JSON em um objeto PHP
       $data = json_decode($jsonData);
        
        $condicoes = [
           'franquia'    => $data->franquia,
           'filial_id'   => $data->filial_id,
           'dt_mov'      => $data->data,
           'hostname'    => $data->hostname,
        ];
        
        if(isset($data->id)){
           $condicoes['id_sangria_pdv'] = $data->id;
        }
       
       
           try {
                
              $this->core_model->delete('sangrias',$condicoes);
              
              $aRetorno = [
               'apagou' => true,
              ];
              
              echo json_encode($aRetorno);
              
            } catch (Exception $e) {
              
                 $aRetorno = [
                    'apagou' => 'false',
                    'erro'      => 'falha ao Apagar Sangrias Motivo: ' . $e->getMessage()
                 ];
                 echo json_encode($aRetorno);
                
            }
        
        
    }
    
    public function ncm(){
        

        // Recebe o JSON do corpo da solicitação POST
        $jsonData = file_get_contents('/home3/supe4550/versustech.com.br/public/arquivos/NCM.json');
       
        
        
       // Decodifica o JSON em um objeto PHP
        $aJson = json_decode($jsonData);
        
        $data = $aJson->Nomenclaturas;
        
    
        // Agora você pode acessar os dados do JSON como objetos ou arrays PHP
        
        $qtde = count($data);
   
   
       
   
        for($i = 0; $i < $qtde; $i++){
            
             $dataObjetoI = DateTime::createFromFormat('d/m/Y', $data[$i]->Data_Inicio);
             $dataFormatadaI = $dataObjetoI->format('Y/m/d');
            
             $dataObjetoF = DateTime::createFromFormat('d/m/Y', $data[$i]->Data_Fim);
             $dataFormatadaF = $dataObjetoF->format('Y/m/d');
       
                $ncms = [
                   'ncm' =>  preg_replace('/[^0-9]/', '', $data[$i]->Codigo),
                   'data_inicio' => $dataFormatadaI,
                   'data_fim'    => $dataFormatadaF,
                   'descricao'   => $data[$i]->Descricao,
                ];
                
              
                $ncms = html_escape($ncms);
       
            
                try {
                    
                    $this->core_model->insert('ncm', $ncms);
                  
                } catch (Exception $e) {
                  
                     $aRetorno = [
                        'tem_erro' => 'true',
                        'msg'      => 'falha ao Atualizar tabela NCM',
                        'erro'     => $e->getMessage()
                     ];
                     echo json_encode($aRetorno);
                    
                }
                
        }


        $retorno = [
                 
            'msg' => "NCMs Atualizados com Sucesso!",
                 
        ];
       
        echo json_encode($retorno);  
        
    }
    
    

// Sincroniza: Envia Dados para o PDV
public function getoperador(){

    // Define o cabeçalho de resposta como JSON
    header('Content-Type: application/json');

    // Recebe o JSON do corpo da solicitação POST
    $jsonData = file_get_contents('php://input');
     
    // Decodifica o JSON em um ARRAY PHP (passando true no segundo parâmetro)
    $data = json_decode($jsonData, true);

    
     
    // Valida se o JSON é válido e se as chaves existem
    if (!$data || !isset($data['franquia']) || !isset($data['filial_id'])) {
        echo json_encode([
            'retorno' => false,
            'qtde'    => 0,
            'dados'   => 'JSON inválido ou parâmetros ausentes.',
            'enviados'=> $data
        ]);
        return;
    }

    $franquia  = $data['franquia'];
    $filial_id = $data['filial_id'];
   
    $vendedores = $this->core_model->get_fields('vendedores', array(
        'franquia'  => $franquia,
        'filial_id' => $filial_id,
    ),
    array(
        'id', 'nome', 'pws', 'supervisor', 'apaga_item_pdv', 
        'apaga_pdv', 'acessa_ccx_rel', 'ativo', 'baixactareceber', 
        'acessa_cta_receber', 'venda_desc_atacado', 'venda_desc_varejo',
        'altera_fatura','envia_notificacao',
    ));
     
    // Conta os registros se for um array, senão assume 0
    $qtde = is_array($vendedores) ? count($vendedores) : 0;
     
    // Verifica se retornou resultados do banco
    if (!empty($vendedores)) {
        $a = [
            'retorno' => true,
            'qtde'    => $qtde,
            'dados'   => $vendedores,
        ]; 
    } else {
        $a = [
            'retorno' => false,
            'qtde'    => 0,
            'dados'   => []
        ]; 
    }
 
    echo json_encode($a);
}
    // Sincroniza: Envia Dados para o PDV (Apenas Novos ou Alterados)
    public function getlidesoperacional() {

        header('Content-Type: application/json');

              
        // 2. Captura a data da última sincronização enviada pelo Delphi (ex: '2026-07-15 08:30:00')
        // Se o Delphi nunca sincronizou antes, mandará vazio, então usamos '1970-01-01 00:00:00' para trazer tudo.
        $ultima_sincronizacao = $this->input->get('ultima_sincronizacao') ?? '1970-01-01 00:00:00';

        // 3. Monta os filtros para a consulta
        $filtros = array(
            'dtSituacao >=' => $ultima_sincronizacao // Filtra apenas o que mudou depois dessa data
        );

        // Busca no banco usando os filtros
        $lidesOperacional = $this->core_model->get_all('LidesOperacional', $filtros);
        
        // Conta os registros se for um array, senão assume 0
        $qtde = is_array($lidesOperacional) ? count($lidesOperacional) : 0;
        
        // Verifica se retornou resultados do banco
        if (!empty($lidesOperacional)) {
            $a = [
                'retorno' => true,
                'qtde'    => $qtde,
                // Retornamos também o horário atual do servidor da nuvem. 
                // O Delphi deve guardar ESSA data para usar na próxima sincronização (evita fuso horário local errado).
                'data_sincronizacao' => date('Y-m-d H:i:s'), 
                'dados'   => $lidesOperacional,
            ]; 
        } else {
            $a = [
                'retorno' => false,
                'qtde'    => 0,
                'data_sincronizacao' => date('Y-m-d H:i:s'),
                'dados'   => []
            ]; 
        }
    
        echo json_encode($a);
    }

    public function getcartao(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
       
         $cartao = $this->core_model->get_fields('cartao_bandeira',array(
             'franquia'=> $franquia,
             'filial_id'=>$filial_id,
             ),
             array(
                'bandeira_id',
                'bandeira_descr',
             )
           
         );
         
         $qtde = count($cartao);
         
         if($cartao != ''){
               
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $cartao,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);
    }
    

    public function corrigeXML(){


            /**
             * Script de Migração e Organização de XMLs - NFe
             * Alinha a estrutura antiga à nova regra: {CNPJ}/autorizadas/{ANO}/{MES}
             */

            // Define os caminhos base (Ajuste se o script não rodar na raiz da API)
            define('DIR_ANTIGO_BASE', '/var/www/html/versustech.com.br/api/apifiscal/public/storage/xml/nfe/producao/');
            define('DIR_NOVO_BASE', '/var/www/html/versustech.com.br/api/apifiscal/public/storage/xml/nfe/producao/');

            // Contador para o relatório final
            $estatisticas = ['processados' => 0, 'movidos' => 0, 'erros' => 0];

            echo "Iniciando varredura de arquivos antigos...\n";

            if (!is_dir(DIR_ANTIGO_BASE)) {
                die("Erro: Diretório base antigo não encontrado.\n");
            }

            // Iterator para varrer todas as subpastas em busca de arquivos .xml
            $directory = new RecursiveDirectoryIterator(DIR_ANTIGO_BASE, RecursiveDirectoryIterator::SKIP_DOTS);
            $iterator = new RecursiveIteratorIterator($directory, RecursiveIteratorIterator::LEAVES_ONLY);

            foreach ($iterator as $fileinfo) {
                // Garante que estamos mexendo apenas com arquivos XML
                if ($fileinfo->isFile() && strtolower($fileinfo->getExtension()) === 'xml') {
                    $caminhoCompletoAntigo = $fileinfo->getPathname();
                    $estatisticas['processados']++;

                    // 1. Evitar reprocessar arquivos que já estão na estrutura nova
                    // Se o caminho já contiver "/autorizadas/20", assume que já está na estrutura nova ou migrado
                    if (preg_match('/\/autorizadas\/\d{4}\/\d{2}/', $caminhoCompletoAntigo)) {
                        continue; 
                    }

                    // 2. Ler e parsear o XML da NFe
                    $xmlContent = file_get_contents($caminhoCompletoAntigo);
                    if (empty($xmlContent)) {
                        echo "[-] Arquivo vazio ou ilegível: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                        continue;
                    }

                    // Desativa erros do libxml para tratar internamente se o XML for inválido
                    libxml_use_internal_errors(true);
                    $xml = simplexml_load_string($xmlContent);
                    
                    if ($xml === false) {
                        echo "[-] XML corrompido/inválido: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                        libxml_clear_errors();
                        continue;
                    }

                    // Namespace padrão da NF-e
                    $ns = $xml->getNamespaces(true);
                    
                    // Localiza a tag infNFe (independente de estar envelopada em nfeProc ou direto)
                    $infNFe = null;
                    if (isset($xml->NFe->infNFe)) {
                        $infNFe = $xml->NFe->infNFe;
                    } elseif (isset($xml->infNFe)) {
                        $infNFe = $xml->infNFe;
                    }

                    if (!$infNFe) {
                        echo "[-] Tag <infNFe> não encontrada no arquivo: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                        continue;
                    }

                    // 3. Extrair CNPJ do Emitente e Data de Emissão
                    $cnpj = (string) $infNFe->emit->CNPJ;
                    
                    // A data de emissão pode estar na tag dhEmi (versão 3.10/4.00) ou dEmi (versões bem antigas)
                    $dhEmi = isset($infNFe->ide->dhEmi) ? (string)$infNFe->ide->dhEmi : (string)$infNFe->ide->dEmi;

                    if (empty($cnpj) || empty($dhEmi)) {
                        echo "[-] Dados insuficientes (CNPJ: '$cnpj', Data: '$dhEmi') no arquivo: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                        continue;
                    }

                    // Extrai Ano e Mês da string de data (Formato comum: 2026-07-13T15:00:00-03:00 ou 2026-07-13)
                    $ano = substr($dhEmi, 0, 4);
                    $mes = substr($dhEmi, 5, 2);

                    // Validação rápida dos dados extraídos
                    if (!ctype_digit($cnpj) || !ctype_digit($ano) || !ctype_digit($mes)) {
                        echo "[-] Metadados extraídos inválidos para o arquivo: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                        continue;
                    }

                    // 4. Montar e criar dinamicamente o novo diretório
                    $diretorioDestino = DIR_NOVO_BASE . "{$cnpj}/autorizadas/{$ano}/{$mes}";
                    $caminhoCompletoNovo = $diretorioDestino . '/' . $fileinfo->getFilename();

                    if (!is_dir($diretorioDestino)) {
                        // Cria as pastas recursivamente (0755 ou 0775 dependendo das permissões do seu Apache)
                        if (!mkdir($diretorioDestino, 0755, true)) {
                            echo "[!] Falha ao criar diretório: $diretorioDestino\n";
                            $estatisticas['erros']++;
                            continue;
                        }
                    }

                    // 5. Mover o arquivo para o novo destino
                    if (rename($caminhoCompletoAntigo, $caminhoCompletoNovo)) {
                        echo "[+] Movido: " . $fileinfo->getFilename() . " -> {$cnpj}/autorizadas/{$ano}/{$mes}/\n";
                        $estatisticas['movidos']++;
                    } else {
                        echo "[!] Erro ao mover o arquivo: $caminhoCompletoAntigo\n";
                        $estatisticas['erros']++;
                    }
                }
            }

            echo "\n--- Processo Concluído ---\n";
            echo "Arquivos analisados: {$estatisticas['processados']}\n";
            echo "Arquivos reorganizados: {$estatisticas['movidos']}\n";
            echo "Erros encontrados: {$estatisticas['erros']}\n";


    }
    
    
    public function getclientesResumo(){

           // Recebe o JSON do corpo da solicitação POST
           $jsonData = file_get_contents('php://input');
         
           // Decodifica o JSON em um objeto PHP
           $data = json_decode($jsonData);
           
           
           $franquia =  $data->franquia;
           $filial_id = $data->filial_id;
           $cliente_id = $data->cliente_id;
         
           $clientes = $this->core_model->get_by_id('clientes',array(
               'franquia'  => $franquia,
               'filial_id' => $filial_id,
               'cliente_id'=> $cliente_id
               )
           );

                    // ultima compra
            $ult_compra = $this->core_model->get_by_ultimoregistro('5', 'vendas', array(
                'franquia'   => $franquia, 
                'cliente_id' => $cliente_id
            ));

            if (empty($ult_compra)) {
                $ult_compra = new stdClass();
                $ult_compra->dt_venda = '0000-00-00';
            }

            
            $ult_pgto   = $this->core_model->get_by_ultimoregistro('6', 'controle_receber_haver', array(
                'franquia'   => $franquia, 
                'cliente_id' => $cliente_id
            ));

            if (empty($ult_pgto)) {
                $ult_pgto = new stdClass();
                $ult_pgto->dt_pgto = '0000-00-00';
            }

            if($clientes != ''){
           
                $totais = $this->dashboard_cliente_dados( $cliente_id, $franquia, $filial_id);

                $valor = $totais['vlr_aberto'];

                $valorConvertido = str_replace('.', '', $valor);   // remove ponto (milhar)
                $valorConvertido = str_replace(',', '.', $valorConvertido); // troca vírgula por ponto


                $a = [
               
                    'retorno'  => true,
                    'resumo'   => [
                        'ult_compra' => $ult_compra->dt_venda,
                        'ult_pgto'   => $ult_pgto->dt_pgto,
                        'vlrAberto'  => $valorConvertido
                    ]
                    
                ]; 
                  
               } else {
                  $a = [
               
                    'retorno' => false,
                    'resumo'   => [
                        'ult_compra' => '',
                        'ult_pgto'   => '',
                        'vlrAberto'  => '0',
                    ]
                   
                  ]; 
               }
                  
               echo json_encode($a);
    
        

    }
    
    
    public function dashboard_cliente_dados($cliente_id = NULL, $franquia = NUll, $filial = NULL){

        $resumo = $this->Receber_model->resumo_geral_receber(array('franquia'=>$franquia, 
                                                                   'filial_id'=>$filial,
                                                                   'cliente_id'=>$cliente_id));
        $vencidas = $this->Receber_model->resumo_geral_receber_vencidas(array('franquia'=>$franquia, 
                                                                              'filial_id'=>$filial,
                                                                              'cliente_id'=>$cliente_id, 
                                                                              'situacao' => 1,                                      
                                                                              'dt_vcto <'=>date('Y-m-d')));

        if($vencidas != '' && $resumo != ''){

           if($vencidas->vlr_vencidas > 0 && $resumo->vlr_aberto > 0){
  
              $inadimplencia = round( ($vencidas->vlr_vencidas / $resumo->vlr_aberto)  * 100 );
   
           } else {
               $inadimplencia = '0';
           }
           
           $a = array (
               'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
               'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
               'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
               'vlr_vencidas' => number_format($vencidas->vlr_vencidas,2,",","."),
               'inadimplencia' => $inadimplencia . ' %'
           );

           return $a;


        } else {

         
        
           if($resumo){
              
  
              $a = array (
                  'vlr_parcela' => number_format($resumo->vlr_parcela,2,",","."),
                  'vlr_aberto'  => number_format($resumo->vlr_aberto,2,",","."),
                  'vlr_quitado' => number_format($resumo->vlr_quitado,2,",","."),
                  'vlr_vencidas' => number_format(0,2,",","."),
                  'inadimplencia' => 0 . ' %'
              );
  
           } else {
              $a = array (
                  'vlr_parcela' => 0,
                  'vlr_aberto'  => 0,
                  'vlr_quitado' => 0,
                  'vlr_vencidas' =>0,
                  'inadimplencia' => '0%'
              );
  
          
           }
  
            return $a;
        }
        
   }

    
    public function getclientes(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
       
          $clientes = $this->core_model->get_all('clientes',array(
             'franquia'=> $franquia,
             'filial_id'=>$filial_id,
             )
          
         );
      
         if($clientes){
             
                

            foreach($clientes as $ln ){
                
                if($ln->cliente_credito_liberado != null){
                  
                    if( $ln->cliente_credito_liberado != 0){
                      $credito = $ln->cliente_credito_liberado;
                    } else {
                      $credito = 0;  
                    }
                   
                } else {
                    $credito = 0;
                }
               
                
                $aClientes[] = [
                    'cliente_id'       => $ln->cliente_id,
                    'cliente_cpf_cnpj' => preg_replace('/[^0-9]/', '', $ln->cliente_cpf_cnpj),
                    'cliente_nome'     => $ln->cliente_nome,
                    'cliente_credito_liberado' => $ln->cliente_credito_liberado,
                    'cliente_ativo' => $ln->cliente_ativo,
                    'rg'            => $ln->cliente_rg_ie,
                    'apelido'       => $ln->cliente_apelido,
                    'email'         => $ln->cliente_email,
                    'dt_nascimento' => formata_data_banco_sem_hora($ln->cliente_dt_nascimento),
                    'telefone'      => $ln->cliente_fone,
                    'uf'            => $ln->cliente_uf,
                    'ibge'          => $ln->cliente_cmunicipio,
                    'xmunicipio'    => $ln->cliente_xmunicipio,
                    'cep'           => $ln->cliente_cep,
                    'logradouro'    => $ln->cliente_endereco,
                    'dt_cadastro'   => $ln->cliente_dt_cadastro,
                    'dt_altera'     => $ln->cliente_dt_alteracao,
                    'bairro'        => $ln->cliente_bairro,
                 ];
            }

            $qtde = count($clientes); 

         }
         
        
         
         if($clientes != ''){
             
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $aClientes,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);

    }
    
    public function getclientesCR(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia   =  $data->franquia;
         $filial_id  = $data->filial_id;
         $cliente_id = $data->id;
       
         $resumo = $this->core_model->get_ALL('clientes',array(
             'franquia'=> $franquia,
             'filial_id'=>$filial_id,
             ),
             array(
                'cliente_id',
                'cliente_cpf_cnpj',
                'cliente_nome',
                'cliente_credito_liberado',
                'cliente_ativo'
             )
          
         );
      
         
         $qtde = count($clientes);
         
         if($clientes != ''){
             
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $clientes,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);
    }
   
    public function getclienteslistCR(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia   = $data->franquia;
         $filial_id  = $data->filial_id;
         $cliente_id = $data->id;
       
         $campos = [
                'cliente_id',
                'num_fat',
                'dt_mov',
                'dt_vcto',
                'vlr_parcela',
                'vlr_aberto',
                'vlr_quitado'
         ];

         $condicao = [
            'franquia' => $franquia,
            'filial_id' => $filial_id,
            'cliente_id' => $cliente_id 
         ];

         $contas = $this->core_model->get_fields('controle_receber', $condicao, $campos, 'dt_mov'   );
      
         
         $qtde = count($contas);
         
         if($contas != ''){
             
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $contas,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);
    }

    public function getgrupos(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
      
         
         
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
 
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
       
         $grupos = $this->core_model->get_fields('grupos_produtos',array(
             'franquia'=> $franquia,
             'filial_id'=>$filial_id,
             ),
             array(
                'grupo_prod_id',
                'grupo_prod_nome',
             )
            
         );
         
         $qtde = count($grupos);
         
         if($grupos != ''){
               
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $grupos,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);
    }




    public function getprod(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
        $franquia  = $data->franquia;
        $filial_id = $data->filial_id;
        $grupo     = $data->grupo;

        $produtos = $this->core_model->ajax_tabela_precos_pdv(array(
                   'produtos.franquia' => $franquia,
                   'produtos.filial_id'=>$filial_id,
                   'produtos.prod_grupo_id' => $grupo
        ));


        $qtde = count($produtos);
         
        if($produtos != ''){
         /*             
                 foreach($produtos as $l){
                  
                        $aDados[] = [
                            'prod_id'         =>$l->prod_id,
                            'prod_cod_barra'  =>$l->prod_cod_barra,
                            'prod_descr'      =>$l->prod_descr,
                            'prod_grupo_id'   =>$l->prod_grupo_id,
                            'prod_usa_balanca'=>$l->prod_usa_balanca,
                            'prod_und_varejo' =>$l->prod_und_varejo,
                            'prod_ncm'        =>$l->prod_ncm,
                            'prod_cfop'       =>$l->prod_cfop,
                            'prod_cst_icms'   =>$l->prod_cst_icms,
                            'prod_aliq_icms'  =>$l->prod_aliq_icms,
                            'preco_vv'        => number_format(str_replace(',', '', $l->preco_vv),2), 
                            'preco_vp'        => number_format(str_replace(',', '', $l->preco_vp),2), 
                            'preco_va'        => number_format(str_replace(',', '', $l->preco_va),2), 
                            'preco_c'         => number_format(str_replace(',', '', $l->preco_c),2),
                            'qtde_atacado'    => number_format(str_replace(',', '', $l->qtde_atacado),2),  
                            'lucro_unit'      => number_format(str_replace(',', '', $l->lucro_unit),2)
        
                        ];

                   }

           */       
                      
                   $a = [
                  
                       'retorno'  => true,
                       'qtde'     => $qtde,
                       'dados'    => $produtos,
                   ]; 
                     
        } else {
                     $a = [
                  
                       'retorno' => false,
                       'qtde'    => '0',
                       'dados'   => ''
                      
                     ]; 
        }
                     
        echo json_encode($a);

    }
    
    public function getfilial(){
        // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         $filial_cnpj = $data->filial_cnpj;
       
         $filial = $this->core_model->get_fields('filial',array('filial_cnpj'=>$filial_cnpj),
             array(
                'filial_id',
                'filial_razao_social',
                'filial_nome_fantasia',
                'filial_cnpj',
                'filial_ie',
                'filial_cep',
                'filial_ibge',
                'filial_cidade',
                'filial_endereco',
                'filial_bairro',
                'filial_estado',
                'franquia',
                'filial_ativo' 
             )
            
         );
         
         $qtde = count($filial);
         
         if($filial != ''){
               
            $a = [
           
                'retorno'  => true,
                'qtde'     => $qtde,
                'dados' => $filial,
            ]; 
              
           } else {
              $a = [
           
                'retorno' => false,
                'qtde'    => '0',
                'dados'   => ''
               
              ]; 
           }
              
           echo json_encode($a);
    }

    public function getSaldoCliente(){

          // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
         $cliente_id = $data->cliente_id;
       
         $clientesDevedor = $this->Receber_model->cliente_devedor(array(
             'controle_receber.franquia'=> $franquia,
             'controle_receber.filial_id'=>$filial_id,
             'controle_receber.cliente_id' => $cliente_id,
             )
         );
         
     
   
            if($clientesDevedor != ''){
         
               if($clientesDevedor->vlr_aberto == '')
               $vlr_aberto = 0;
         
               if($clientesDevedor->vlr_aberto == null)
               $vlr_aberto = 0;
         
         
               if($clientesDevedor->limite_credito == '')
               $limiteCredito = 0;
         
               if($clientesDevedor->limite_credito == null)
               $limiteCredito = 0;
         
                $dados = [
                   'franquia'   =>  $clientesDevedor->franquia,
                   'cliente_id' =>  $clientesDevedor->cliente_id,
                   'cliente_nome'   => $clientesDevedor->cliente_nome,
                   'vlr_aberto'     => number_format($clientesDevedor->vlr_aberto,2,",","."),
                   'limite_credito' => number_format($clientesDevedor->limite_credito,2, ",",".") 
                ];
                       
              
            } else {
       
                $clientes = $this->core_model->get_by_id('clientes',array(
                    'franquia'=> $franquia,
                    'filial_id'=>$filial_id,
                    'cliente_id' => $cliente_id,
                ));
       
       
                $dados = [
                    'franquia'   =>  $clientes->franquia,
                    'cliente_id' =>  $clientes->cliente_id,
                    'cliente_nome'   => $clientes->cliente_nome,
                    'vlr_aberto'     => number_format(0,2,",","."),
                    'limite_credito' => number_format($clientes->cliente_credito_liberado,2, ",",".") 
                 ];
                 
           }
            
           $a = [
               
            'retorno'  => true,
            'dados' => $dados,
           ]; 
    

           echo json_encode($a);


        
    }    
    
    
    public function getpdv(){
        
         // Recebe o JSON do corpo da solicitação POST
         $jsonData = file_get_contents('php://input');
         
         // Decodifica o JSON em um objeto PHP
         $data = json_decode($jsonData);
         
         
         $franquia =  $data->franquia;
         $filial_id = $data->filial_id;
         $sincronizado_em = $data->sincronizado_em;
       
       
         $clientes = $this->core_model->get_fields('clientes',array(
             'franquia'=> $franquia,
             'filial_id'=>$filial_id,
             ),
             array(
                'cliente_id',
                'cliente_cpf_cnpj',
                'cliente_nome',
                'cliente_credito_liberado',
                'cliente_ativo'
             )
          
         );
         
        $qtdeClientes = 0;
        $qtdeProdutos = 0;
         
        if($clientes != ''){
        
            $qtdeClientes = count($clientes);
        
            $aClientes = [
                'qtde_clientes'  => $qtdeClientes,
                'clientes' => $clientes,
            ]; 
              
        } else {
            $aClientes = [
                'qtde_clientes'  => $qtdeClientes,
                'clientes' => $clientes,
            ]; 
        }
              
        $produtos = $this->core_model->ajax_tabela_precos_pdv(array(
            'produtos.franquia' => $franquia,
            'produtos.filial_id'=>$filial_id,
            'produtos_precos.alterado_em >=' =>  str_replace('-','/', $sincronizado_em)
        ));

           
        if($produtos != ''){
               
            $qtdeProdutos = count($produtos);

            $aProdutos = [
               'qtde_produtos' => $qtdeProdutos,
               'produtos' => $produtos,
            ]; 
              
        } else {
            $aProdutos = [
               'qtde_produtos' => $qtdeProdutos,
               'produtos' => $produtos, 
            ]; 
        }
           
             
        $aRetorno = [
            'clientes' => $aClientes,
            'produtos' => $aProdutos
        ];
             
        echo json_encode($aRetorno);
        
        
        
    }

    public function getstatuspdv(){
        
        // Recebe o JSON do corpo da solicitação POST
        $jsonData = $jsonData = file_get_contents('php://input');
            
        // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
     
          $terminal = $this->core_model->get_by_id('terminal', array(
               'franquia'  => $data->franquia,
               'filial_id' => $data->filial_id,
               'serial'    => $data->serial 
          ));

          if($terminal){

            $aRetorno = [
                'tem_erro' => 'false',
                'terminal' => $terminal
             ];

             echo json_encode($aRetorno);

          } else {
             $aRetorno = [
                'tem_erro' => 'true',
                'terminal' => mb_convert_encoding("Terminal Nao Localizado", "UTF-8")
             ];

             echo json_encode($aRetorno);
          }


       
    }
    
     public function CtaReceberExport(){

            // Recebe o JSON do corpo da solicitação POST
            $jsonData = file_get_contents('php://input');
                    
            // Decodifica o JSON em um objeto PHP
            $data = json_decode($jsonData);


            $franquia   =  $data->franquia;
            $filial_id  = $data->filial_id;
            
            $aCta = $this->core_model->get_ALL('controle_receber',array(
                'franquia'=> $franquia,
                'filial_id'=>$filial_id,
                )
            );



            if($aCta != ''){
                
                    $a = [
                    
                        'retorno'  => true,
                        'dados' => $aCta,
                    ]; 
                
            } else {
                $a = [
            
                'retorno' => false,
                'dados'   => ''
                
                ]; 
            }
                
            echo json_encode($a);

    }


 
    
  
        
}
