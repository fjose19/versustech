<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Site extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

      
        date_default_timezone_set('America/Sao_Paulo');

    }


    public function teste(){
    
         echo json_encode('Teste OK');
    
    
    }
    public function AtivaEmailNovidades(){
        
        // Recebe o JSON do corpo da solicitação POST
        $jsonData = $jsonData = file_get_contents('php://input');
            
        // Decodifica o JSON em um objeto PHP
        $data = json_decode($jsonData);
        
        if($data->email == ''){
        
            $aRetorno = [
                'tem_erro' => 'true',
                'erro'     => 'informe um Email válido!'
             ];

             echo json_encode($aRetorno);

        
        }
     

         $aAtiva = [
            'site'    => $data->site,
            'email'   => $data->email
         ];
         

          // verifica se o email ja está cadastrado
          $emailNovidades = $this->core_model->get_by_id('site_novidades', array(
               'site'      => $data->site,
               'email'     => $data->email,
          ));

          if($emailNovidades){

            $aRetorno = [
                'tem_erro' => 'true',
                'erro'     => 'Este Email ja está Registrado em nossa base de dados!'
             ];

             echo json_encode($aRetorno);

          } else {



            try {
                
                $aAtiva = html_escape($aAtiva);
                $this->core_model->insert('site_novidades', $aAtiva);
                
                $aRetorno = [
                 'tem_erro' => 'false',
                ];
                
                echo json_encode($aRetorno);
                
              } catch (Exception $e) {
                
                   $aRetorno = [
                      'tem_erro' => 'true',
                      'erro'      => 'falha ao Ativar Registrar seu Email. Motivo: ' . $e->getMessage()
                   ];
    
                   echo json_encode($aRetorno);
                  
              }


          }


     
      
    }
   
    
 

 
    
  
        
}
