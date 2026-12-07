<?php

defined('BASEPATH') or exit('Acao Nao Permitida');



class Nfce extends CI_Controller
{

   public function __construct()
   {
      parent::__construct();

      if (!$this->ion_auth->logged_in()) {
         $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
         redirect('login');
      }

      $this->load->model('NFCe_model');

      date_default_timezone_set('America/Sao_Paulo');

      $financeiro = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

      if ($financeiro->filial_ativo != 0) {
         redirect('alertas/permissaoacesso/6/0');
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
               'scripts' => array(
                  'js/nfce.js'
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


           $data['dados_nfe'] = $this->core_model->get_all('nfe_saida', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

           $this->load->view('layout/header', $data);
           $this->load->view('fiscal/nfce/index');
           $this->load->view('layout/footer');
       } else {
           redirect('login');
       }
   }

   public function gerarNfce()
   {

      $venda_id = $this->input->get('venda_id');

      $venda = $this->core_model->get_by_id('vendas', array(
         'franquia' => $_SESSION['franquia'],
         'filial_id' => $_SESSION['idFilial'],
         'num_fat' => $venda_id
      ));

      // emite se encontrada a venda
      if($venda){

            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            if($venda->num_nfce > 0){

               $nfce = $this->core_model->get_by_id('nfce', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'nfce_id'=>$venda->num_nfce));

               

                              // Imprime Danfe
                              $host = 'https://apifiscal.versustech.com.br/nfce/danfe/' . $nfce->chave;
                              $request_headers = array(
                                 "token:" . $filial->token,
                                 "franquia:" . $_SESSION['franquia'],
                                 'filialCnpj:' .  preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
                                 "Content-Type:" . 'application/json',
                              );
               
                              $ch = curl_init();
                              curl_setopt($ch, CURLOPT_URL, $host);
                              curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                              curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
               
                              $result = curl_exec($ch);
               
                              if (curl_errno($ch)) {
                                    print "Error: " . curl_error($ch);
                                    exit();
                              }
               
                              curl_close($ch);
               
                              // ler retorno da api
                              header("Content-type: application/pdf");
                              
                              echo $result;
                              
               
            } else {
            
                $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'nfce', array('franquia' => $_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
      
                $nNFCe = $ult_reg->nfce_id + 1;
          
                $aDadosNFe = array(
                   "nfe_tipo" => 'saida',
                   "nfe_finalidade" => 'venda',
                   "nfe_tipo_operacao" => 'interna',
                   "nfe_dados_fiscais" => 'Obs:',
                   "idNFe" => $nNFCe,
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
                         'vlr'   =>  str_replace(',','',$venda->dinheiro)
                      );
                }
                if ($venda->cartao > '0') {
          
                      $aMoeda[] = array(
                         'moeda' => 'cartao_credito',
                         'vlr'   =>  str_replace(',','',$venda->cartao)
                      );
                }
                if ($venda->cartao_debito > '0') {
          
                      $aMoeda[] = array(
                         'moeda' => 'cartao_debito',
                         'vlr'   =>  str_replace(',','',$venda->cartao_debito)
                      );
                }
                if ($venda->pix > '0') {
                      $aMoeda[] = array(
                         'moeda' => 'pix',
                         'vlr'   =>  str_replace(',','',$venda->pix)
                      );
                }
                if ($venda->vlr_duplicata > '0') {
                      $aMoeda[] = array(
                         'moeda' => 'credito_loja',
                         'vlr'   =>  str_replace(',','',$venda->vlr_duplicata)
                      );
                }
             
          
                $aPgto = array(
                   "total_products" => number_format($venda->total_prod, 2),
                   "total discount" => number_format($venda->total_desconto, 2),
                   "total_nfe"    => number_format((float)$venda->total_pagar - (float)$venda->total_desconto, 2),
                   "type_payents" => 'avista',
                   "payment" => $aMoeda,
                   "troco" => number_format($venda->troco,2)
                );
          
                $produtos_vendas = $this->core_model->get_all('vendas_produtos', array(
                   'franquia' => $_SESSION['franquia'],
                   'filial_id' => $_SESSION['idFilial'],
                   'venda_id' => $venda_id
                ));
                
                
                // Rateio de Descontos nos produtos
                $totalBruto = (float) $venda->total_prod;
                $descontoTotal = (float) $venda->total_desconto;
                $totalRateado = 0;
                $aProdutos = []; // Inicializa o array para armazenar os produtos com descontos aplicados

                foreach ($produtos_vendas as $produtos) {
          
                   $dadosFiscais = $this->core_model->get_by_id('grupos_produtos', array(
                      'franquia' => $_SESSION['franquia'],
                      'filial_id' => $_SESSION['idFilial'],
                      'grupo_prod_id' => $produtos->grupo_id
                   ));
          
          
                    if($venda->total_desconto > 0){
                            $proporcao = $produtos->total / $totalBruto; // Calcula a propor������o do produto no total bruto
                            $desconto = round($descontoTotal * $proporcao, 2); // Calcula o desconto proporcional ao produto
                            $produtoDesconto = $desconto;         // Atualiza os valores do produto
                            $valorTotalPagar = $produtos->total + $desconto;              
                    } else {
                            $produtoDesconto = 0;
                            $valorTotalPagar = $produtos->total;
                    }
                
          
          
                   if ($dadosFiscais) {
                          
                    
                        
                      $aProdutos[] = array(
                         'prod_id'             => $produtos->prod_id,
                         'prod_descr'          => $produtos->prod_descr,
                         'prod_ean'            => $produtos->prod_id,
                         'prod_unidade'        => $produtos->prod_und,
                         'prod_preco'          => $produtos->preco_unit,
                         'prod_qtde'           => $produtos->qtde,
                         'prod_total'          => $produtos->total,
                         'prod_desconto'       => $produtoDesconto,
                         'prod_vlr_total'      => $produtos->total, //$valorTotalPagar,
                         'prod_peso_bruto'     => 0,
                         'prod_peso_liquido'   => 0,
                         'prod_cfop'           => $dadosFiscais->grupo_prod_cfop,
                         'prod_ncm'            => $dadosFiscais->grupo_prod_ncm,
                         'prod_icms'           => $dadosFiscais->grupo_prod_icms,
                         'prod_ipi'            => $dadosFiscais->grupo_prod_ipi,
                         'prod_pis'            => $dadosFiscais->grupo_prod_pis,
                         'prod_cofins'         => $dadosFiscais->grupo_prod_cofins,
                         'prod_aliq_icms'      => $dadosFiscais->grupo_prod_aliq_icms,
                         'prod_aliq_ipi'       => $dadosFiscais->grupo_prod_aliq_ipi,
                         'prod_aliq_pis'       => $dadosFiscais->grupo_prod_aliq_pis,
                         'prod_aliq_cofins'    => $dadosFiscais->grupo_prod_aliq_cofins,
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
                      
                     
                       if($venda->total_desconto > 0){
                         $totalRateado += $desconto; // Soma os descontos aplicados
                       }
                       
                   } else {
                       
                       
                      $aProdutos[] = array(
                         'prod_id'             => $produtos->prod_id,
                         'prod_descr'          => $produtos->prod_descr,
                         'prod_ean'            => $produtos->prod_id,
                         'prod_unidade'        => $produtos->prod_und,
                         'prod_preco'          => $produtos->preco_unit,
                         'prod_qtde'           => $produtos->qtde,
                         'prod_total'          => $produtos->total,
                         'prod_desconto'       => $produtoDesconto,
                         'prod_vlr_total'      => $produtos->total,// $valorTotalPagar,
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
                      
                      if($venda->total_desconto > 0){
                         $totalRateado += $desconto; // Soma os descontos aplicados
                       }

                   }
                }
                
                // Ajusta qualquer diferen���a devido ao arredondamento
                $diferenca = $descontoTotal - $totalRateado;
                if ($diferenca != 0 && !empty($aProdutos)) {
                    // Corrige no ���ltimo produto
                    $ultimoIndice = count($aProdutos) - 1;
                    $aProdutos[$ultimoIndice]['prod_desconto'] += $diferenca;
                    $aProdutos[$ultimoIndice]['prod_vlr_total'] -= $diferenca;
                }
          
          
                $aNfeSaida = array(
                   "dadosNFe" => $aDadosNFe,
                   "customer" => $aDestinatario,
                   "items"    => $aProdutos,
                   "payments" => $aPgto,
                );
  

                
       
                // Enviar Dados para Api versustech ( Desenvolvida por FLAVIO JOSE )
                $host = 'https://apifiscal.versustech.com.br/nfce/create';
                $request_headers = array(
                   "Token:" . $filial->token,
                   "Franquia:" . $_SESSION['franquia'],
                   'Filialcnpj:' . preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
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

                   $chaveNFCe = $resultado->retorno->xml_retorno->protNFe->infProt->chNFe;
                   $nNFCe     = $resultado->idNFCe;
                   
                   $data['cliente_id'] = 0;
                   $data['cliente_cpf_cnpj'] = $venda->cliente_cpf_cnpj;
                   $data['cliente_nome'] = tirarAcentos($venda->cliente_nome);
                   $data['franquia']    = $_SESSION['franquia'];
                   $data['filial_id']   = $_SESSION['idFilial'];
                   $data['operador_id'] = $this->session->userdata('user_id');
                   $data['dt_emissao']  = date('Y-m-d');
                   $data['nfe_valor']   = str_replace(',','',number_format($venda->total_pagar, 2));
                   $data['chave']       = $chaveNFCe;
                   $data['nfe_cstat']   = 100;
                   $data['nfce_id']     = $nNFCe;
                   $data['venda_id']    = $venda_id;
                
                   $data['protocolo']   = 0;
          
                   $data = html_escape($data);
          
                   $this->core_model->insert('nfce', $data);
          
                   // atualiza dados da venda com nfce
                   $dataVenda['num_nfce'] = $nNFCe;
                   $dataVenda['dt_nfce']  = date('Y-m-d');
          
                   $dataVenda = html_escape($dataVenda);
          
                   $this->core_model->update('vendas', $dataVenda, array('franquia' => $_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial'], 'num_fat' => $venda_id));
          
          
                   // Imprime Danfe
                   $host = 'https://apifiscal.versustech.com.br/nfce/danfe/' . $chaveNFCe;
                   $request_headers = array(
                      "token:" . $filial->token,
                      "franquia:" . $_SESSION['franquia'],
                      'filialCnpj:' . preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
                      "Content-Type:" . 'application/json',
                   );
    
                   $ch = curl_init();
                   curl_setopt($ch, CURLOPT_URL, $host);
                   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                   curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);
    
                   $result = curl_exec($ch);
    
    
    
                   if (curl_errno($ch)) {
                         print "Error: " . curl_error($ch);
                         exit();
                   }
    
                   curl_close($ch);
    
                   // ler retorno da api
                   header("Content-type: application/pdf");
                   echo $result;
    
                } else {
                   echo '<pre>';
                   print_r($result);
                   exit();
                }

            
                
             }

            
            
      }

      
      
   }

   public function gerarNfceTemp()
   {

      $venda_id = $this->input->get('venda_id');

      $venda = $this->core_model->get_by_id('vendas', array(
         'franquia' => $_SESSION['franquia'],
         'filial_id' => $_SESSION['idFilial'],
         'num_fat' => $venda_id
      ));

        
      // emite se encontrada a venda
      if($venda){
          
            $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

            $aDadosNFe = array(
               "nfe_tipo" => 'saida',
               "nfe_finalidade" => 'venda',
               "nfe_tipo_operacao" => 'interna',
               "nfe_dados_fiscais" => 'Obs:',
               "idNFe" => $venda_id,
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
                     'vlr'   =>  $venda->vlr_duplicata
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
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'venda_id' => $venda_id
            ));
      
            //Produtos
            foreach ($produtos_vendas as $produtos) {
      
               $dadosFiscais = $this->core_model->get_by_id('grupos_produtos', array(
                  'franquia' => $_SESSION['franquia'],
                  'filial_id' => $_SESSION['idFilial'],
                  'grupo_prod_id' => $produtos->grupo_id
               ));
      
               if ($dadosFiscais) {
      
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
                     'prod_cfop'           => $dadosFiscais->grupo_prod_cfop,
                     'prod_ncm'            => $dadosFiscais->grupo_prod_ncm,
                     'prod_icms'           => $dadosFiscais->grupo_prod_icms,
                     'prod_ipi'            => $dadosFiscais->grupo_prod_ipi,
                     'prod_pis'            => $dadosFiscais->grupo_prod_pis,
                     'prod_cofins'         => $dadosFiscais->grupo_prod_cofins,
                     'prod_aliq_icms'      => $dadosFiscais->grupo_prod_aliq_icms,
                     'prod_aliq_ipi'       => $dadosFiscais->grupo_prod_aliq_ipi,
                     'prod_aliq_pis'       => $dadosFiscais->grupo_prod_aliq_pis,
                     'prod_aliq_cofins'    => $dadosFiscais->grupo_prod_aliq_cofins,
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
            $host = 'https://apifiscal.versustech.com.br/nfce/createtemp';
            $request_headers = array(
               "token:" . $filial->token,
               "Franquia:" . $_SESSION['franquia'],
               'Filialcnpj:' .     preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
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

               // Imprime Danfe
               $host = 'https://apifiscal.versustech.com.br/nfce/danfetemp/' . $resultado->retorno->chave;
               $request_headers = array(
                  "token:" . $filial->token,
                  "Franquia:" . $_SESSION['franquia'],
                  'Filialcnpj:' . preg_replace('/[^0-9]/', '', $filial->filial_cnpj),
                  "Content-Type:" . 'application/json',
               );

               $ch = curl_init();
               curl_setopt($ch, CURLOPT_URL, $host);
               curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
               curl_setopt($ch, CURLOPT_HTTPHEADER, $request_headers);

               $result = curl_exec($ch);


               if (curl_errno($ch)) {
                     print "Error: " . curl_error($ch);
                     exit();
               }

               curl_close($ch);

               // ler retorno da api
               header("Content-type: application/pdf");
               echo $result;

            } else {
               echo '<pre>';
               print_r($result);
               exit();
            }
      
   }

   public function resumoNFCe(){
   
      $param = $this->input->get();

      $aTotalAutorizado = $this->NFCe_model->resumoNFCe(
          array(
            'franquia' => $_SESSION['franquia'],
            'filial_id'=> $_SESSION['idFilial'],
            'dt_emissao >=' => $param['dt_inicial_nfce'], 
            'dt_emissao <=' => $param['dt_final_nfce'],
            'nfe_cstat' => '100' 
          )
      );      
      $aTotalCancelado = $this->NFCe_model->resumoNFCe(
          array(
            'franquia' => $_SESSION['franquia'],
            'filial_id'=> $_SESSION['idFilial'],
            'dt_emissao >=' => $param['dt_inicial_nfce'], 
            'dt_emissao <=' => $param['dt_final_nfce'],
            'nfe_cstat !=' => '100'  
          )
      );      


      $aRetorno = [
         'Autorizadas' => number_format($aTotalAutorizado->total,2),
         'Canceladas'  => number_format($aTotalCancelado->total,2)
      ];

      echo json_encode($aRetorno);

   }
}
