<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Libraries\NFCe\NFCeServices;
use CodeIgniter\HTTP\Response;
use PhpParser\Node\Stmt\Catch_;
use App\Entities\Filial;

class NFCe extends ResourceController
{

   private $filialModel;
   private $nfeSaidaModel;
   private $token;

   private $sequencialNFCe;

   private $franquia;
   private $cnpj;

   public function __construct()
   {
      $this->filialModel = new \App\Models\FilialModel();
      
   }

   // valindando o token
   private function _validaToken()
   {

      $cabecalho = getallheaders();
      
      $this->franquia = strtoupper($cabecalho['Franquia']);
      $this->cnpj     = $cabecalho['Filialcnpj'];

      $dados_token = $this->filialModel->where('filial_cnpj', $cabecalho['Filialcnpj'])->first();

      $this->token = $dados_token->token;
    
      $this->sequencialNFCe = $dados_token->sequencia_nfce;

      return $cabecalho['Token'] == $this->token;
  
   }


   
   
   
   /* NOVA ESTRUTURAÇÃO */
   
    private function prepararNotaFiscal()
    {
        // Cria o objeto $aNota
        $aNota = new \stdClass;
        
        // Recupera o emitente a partir da filial (empresa)
        $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
        
        // Decodifica os dados do corpo da requisição
        $aNota->dados = json_decode($this->request->getBody());
    
        // Garante que idNFe é gerado corretamente
        $aNota->idNFe = $this->gerarIdNFe();  // Certifique-se que a função gerarIdNFe esteja sendo chamada corretamente
    
        return $aNota;
        
    }
    
    private function gerarIdNFe()
    {
        return intVal($this->sequencialNFCe) + 1;
    }
    
    private function getApiResponse()
    {
        return [
            'packet' => 'received',
            'code' => 200,
        ];
    }
    
    private function ProcessaResposta($statusCode, $idNFe, $retorno)
    {
        return $this->response->setJSON([
            'cstat' => $statusCode,
            'idNFCe' => $idNFe,
            'retorno' => $retorno,
        ]);
    }
    
    private function atualizarSequencialNFCe()
    {
        $this->filialModel
            ->where('filial_cnpj', $this->cnpj)
            ->set(['sequencia_nfce' => intVal($this->sequencialNFCe) + 1])
            ->update();
    }

   
   public function create()
   {
   

   


       if (!$this->_validaToken()) {
            return $this->response->setJSON([
                'response' => 'error',
                'msg' => 'Token Vencido ou é Invalido',
                'token' => $this->token,
            ]);
        }
   
        $response = new \stdClass;
       

        try {
   


            $aNota = $this->prepararNotaFiscal();
            $idNFe = $this->gerarIdNFe();
    
            $response->retAPi = $this->getApiResponse();
    
            

            // Gerar XML
            $xml = NFCeServices::gerarNFCe($aNota);
            if ($xml->tem_erro) {
                return $this->respostaComErro(500, $idNFe, $xml);
            }
    

            

            
            // Assinar XML
            $xmlAssinado = NFCeServices::assinaXML($xml->xml, $xml->chave, $aNota->emitente);
            if ($xmlAssinado->tem_erro) {
                return $this->processaResposta(500, $idNFe, $xmlAssinado);
            }
    
            // Enviar XML
            $recibo = NFCeServices::enviarXML($xmlAssinado->xml, $xml->chave, $aNota->emitente, $idNFe);
    
            
            if ($recibo->tem_erro) {
                return $this->processaResposta(500, $idNFe, $recibo);
            }
    
            // Atualizar sequencia de NFCe
            if ($recibo->codigo == 104) {
             
               $response->cstat = $recibo->xml_retorno->protNFe->infProt->cStat;    
               
               if ($response->cstat == 100)
               $this->atualizarSequencialNFCe();
                
               if($response->cstat != 100)
                return $this->processaResposta($response->cstat, $idNFe, $recibo);
    
            } else {
                
                // deu erro
                
                return $this->processaResposta(0, $idNFe, $recibo);
    
            }
           
           
            //Autorizar
            $protocolo = NFCeServices::autorizaXML($xmlAssinado->xml, $xml->chave, $aNota->emitente);
    
            return $this->processaResposta($response->cstat, $idNFe, $recibo);
    
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'packet' => 'error',
                'code' => 100,
                'msg' => 'Esta instrução contém erros: ' . $e->getMessage(),
            ]);
        }
    }
    
   
   
   /* FIM ESTRUTURAÇÃO */


   public function create_bkp()
   {

      
      if ($this->_validaToken() == true) {

         try {

            $aNota = new \stdClass;
            $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
            $aNota->dados    = json_decode($this->request->getBody());
           
            $idNFe           = intVal($this->sequencialNFCe) + 1;
            $aNota->idNFe    = $idNFe;
           


            // Retorno da função
            $dados = [
               'packet' => 'received',
               'code' => 200,
            ];


            $response = new \stdClass;
            $response->retAPi = $dados;

            $xml = NFCeServices::gerarNFCe($aNota);


            if (!$xml->tem_erro) {
               $xmlAssinado = NFCeServices::assinaXML(
                  $xml->xml,
                  $xml->chave,
                  $aNota->emitente
               );

               $response->cstat = 500;
               $response->retNFe = $xml;

               if (!$xmlAssinado->tem_erro) {

                  $recibo = NFCeServices::enviarXML(
                     $xmlAssinado->xml,
                     $xml->chave,
                     $aNota->emitente,
                     $idNFe
                  );

     
                  if (!$recibo->tem_erro) {

                     $protocolo = NFCeServices::autorizaXML(
                        $xmlAssinado->xml,
                        $xml->chave,
                        $aNota->emitente
                     );

                    
                     $response->tem_erro              = false;
                     $response->cstat                 = 100;
                     $response->retAutoriza           = $protocolo;
                     $response->retAutoriza->chaveNFe = $xml->chave;
                     $response->retEnvio              = $recibo->erro;
                     $response->erro                  = $protocolo->xml;
                     
                     
                     //atualizar sequencia de NFCe
                     if ($recibo->codigo == 100){
                         
                         $this->filialModel
                         ->where(
                                'filial_cnpj', $this->cnpj
                         )
                         ->set([
                                'sequencia_nfce' => intVal($this->sequencialNFCe) + 1
                         ])
                         ->update();
                         
                         
                     }
                     

                    
                  } else {
                     $response->cstat       = 500;
                     $response->reciboSefaz = $recibo;
                     $response->erro        = $recibo->erro;
                  }
               } else {
                  $response->tem_erro= true;
                  $response->cstat   = 500;
                  $response->signNFe = $xmlAssinado;
               }
            } else {
               $response->cstat  = 500;
               $response->retNFe = $xml;
            }

          
         } catch (\Exception $e) {

            // Retorno da função
            $response = [
               'packet' => 'error',
               'code' => 100,
               'msg' => 'esta instrução contém erros : ' . $e,
            ];

            return $this->response->setJSON($response);
         }
      } else {
          
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token

         ];
      }

      return $this->response->setJSON($response);
   }


   public function cancelaNFE()
   {

      if ($this->_validaToken() == true) {

         try {

            $aNota = new \stdClass;
            $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
            $aNota->dados = json_decode($this->request->getBody());

            $retornoCancelaNFe = NFCeServices::cancelaNFE(
               $aNota->dados,
               $aNota->emitente
            );
   
            $response = new \stdClass;
            $response->tem_erro = $retornoCancelaNFe->tem_erro;
            $response->xml      = $retornoCancelaNFe->xml->retEvento->infEvento;
            $response->xmlAutoriza = $retornoCancelaNFe->xmlAutoriza;

            return $this->response->setJSON($response);

         } catch (\Exception $e) {

            // Retorno da função
            $response = [
               'packet' => 'error',
               'code' => 100,
               'msg'  => 'esta instrução contém erros : ' . $e,
            ];

            return $this->response->setJSON($response);
         }
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token
         ];
      }

      return $this->response->setJSON($response);
   }


   public function list_all()
   {
      if ($this->_validaToken() == true) {
         $data = $this->filialModel->where('franquia', $this->franquia, 'filial_cnpj', $this->cnpj)->findAll();
         return $this->response->setJSON($data);
      }
   }



   public function danfe($chave)
   {


      // valida token
      if ($this->_validaToken() == true) {

         $aNota = new \stdClass;
         $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();

         $danfe = NFCeServices::danfeNFCe(
            $chave,
            $aNota->emitente
         );




         if (!$danfe->tem_erro) {

            return $this->response->setJSON($danfe->pdf);
            
         } else {
            return $this->response->setJSON("Nao foi possivel gerar o DANFE");
         }
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token

         ];
      }

      return $this->response->setJSON($response);
   }

   public function consultarNFCe($chave)
   {

      // valida token
      if ($this->_validaToken() == true) {

         $aNota = new \stdClass;
         $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
         $aNota->dados = json_decode($this->request->getBody());


         $retornoConsultaNFCe = NFCeServices::consultarNFCe(
            $chave,
            $aNota->emitente
         );

         if (!$retornoConsultaNFCe->tem_erro) {

            return $this->response->setJSON($retornoConsultaNFCe->xml);
         } else {
            return $this->response->setJSON("Nao foi possivel gerar o DANFE");
         }
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token
         ];

         return $this->response->setJSON($response);
      }
   }
   
   public function consultaRecibo($protocolo)
   {

      // valida token
      if ($this->_validaToken() == true) {

         $aNota = new \stdClass;
         $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
         $aNota->dados = $protocolo;


         $retornoConsultaNFCe = NFCeServices::consultaRecibo(
            $protocolo,
            $aNota->emitente
         );

         if (!$retornoConsultaNFCe->tem_erro) {

            return $this->response->setJSON($retornoConsultaNFCe->xml);
         } else {
            return $this->response->setJSON("Nao foi possivel gerar o DANFE");
         }
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token
         ];

         return $this->response->setJSON($response);
      }
   }

   public function danfeTemp($chave)
   {


      // valida token
      if ($this->_validaToken() == true) {

         $aNota = new \stdClass;
         $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();

     

         $danfe = NFCeServices::danfeNFCeTemp(
            $chave,
            $aNota->emitente
         );

       

         if (!$danfe->tem_erro) {

            return $this->response->setJSON($danfe->pdf);
            
         } else {
             
             
             $retorno = new \stdClass;
             $retorno->titulo = $danfe->titulo;
             $retorno->erro   = $danfe->erro;
             
             return $this->response->setJSON($retorno);
         }
         
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token

         ];
      }

      return $this->response->setJSON($response);
   }
   
   public function createtemp()
   {


  

      if ($this->_validaToken() == true) {

         try {

            $aNota = new \stdClass;
            $aNota->emitente = $this->filialModel->where('filial_cnpj', $this->cnpj)->first();
            $aNota->dados    = json_decode($this->request->getBody());
            $idNFe           = $aNota->dados->dadosNFe->idNFe;

             
            // Retorno da função
            $dados = [
               'packet' => 'received',
               'code' => 200,
            ];


            $response = new \stdClass;
            $response->retAPi = $dados;

            $xml = NFCeServices::gerarNFCe($aNota);
            
            
            $response->chave = $xml->chave;
    

            if (!$xml->tem_erro) {
               $xmlAssinado = NFCeServices::assinaXML(
                  $xml->xml,
                  $xml->chave,
                  $aNota->emitente
               );

               $response->cstat = 102;
               $response->xml = $xml;
               $response->chave = $xml->chave;

            } else {
               $response->cstat  = 500;
               $response->retNFe = $xml;
            }

          
         } catch (\Exception $e) {

            // Retorno da função
            $response = [
               'packet' => 'error',
               'code' => 100,
               'msg' => 'esta instrução contém erros : ' . $e,
            ];

            return $this->response->setJSON($response);
         }
      } else {
         $response = [
            'response' => 'error',
            'msg' => 'Token Vencido ou é Invalido',
            'token' => $this->token

         ];
      }

      return $this->response->setJSON($response);
   }   

}
