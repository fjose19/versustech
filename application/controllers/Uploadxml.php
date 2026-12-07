<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Uploadxml extends CI_Controller {

    public function __construct() {
        parent::__construct();

        date_default_timezone_set('America/Sao_Paulo');
        $this->load->helper(array('form', 'url'));

    }

    public function index() {

            $data = array(
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                    'css/indexupload.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                    
                ),
            );

            $this->load->view('layout/header', $data);
            $this->load->view('movimentos/entradas/uploadxml');
            $this->load->view('layout/footer');
    }

    public function enviar(){


        $config['upload_path'] =   './public/assets/xml_compras/lider/'; // Diretório de destino para salvar o arquivo
        $config['allowed_types'] = 'xml'; // Tipos de arquivo permitidos
      //  $config['max_size'] = 2048; // Tamanho máximo do arquivo em KB


      
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('userfile')){

            print_r($this->upload->display_errors());
        } else  {

            $dados = $this->lerxmluploaded($this->upload->data()['file_name']);

            // gravar dados recebidos
                $data = [
                   'chave' => $dados['chave'],
                   'emitente' => $dados['emitente'],
                   'dt_emissao' => formata_data_banco_sem_hora_us($dados['dhEmi']),
                   'situacao'    => 'Pendente',
                   'path'       => $dados['path']
                ];
                
                $data = html_escape($data);

                $this->core_model->insert('xml_recebidos', $data);


            $data = array(
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css',
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                ),
                'dados' => $dados
            );

            $this->load->view('layout/header', $data);
            $this->load->view('movimentos/entradas/retornoupload');
            $this->load->view('layout/footer');

        }

    }

    public function lerxmluploaded($name = null){
                
        $path = './public/assets/xml_compras/lider/';

        // Carregue o arquivo XML
        $xmlString = file_get_contents($path . $name);

        // Converta o XML em um objeto SimpleXML
        $xml = simplexml_load_string($xmlString);

        // Extrair informações da NF-e
        $chaveAcesso  = (string)$xml->protNFe->infProt->chNFe;
        $emitenteNome = (string)$xml->NFe->infNFe->emit->xNome;
        $emitenteCNPJ = (string)$xml->NFe->infNFe->emit->CNPJ;
        $dhEmi        = (string)$xml->NFe->infNFe->ide->dhEmi;
        $valor        = (float)$xml->NFe->infNFe->total->ICMSTot->vNF;

        $aRetorno = [
            'chave'        => $chaveAcesso,
            'emitente'     => $emitenteNome,
            'emitenteCNPJ' => $emitenteCNPJ,
            'dhEmi'        => $dhEmi,
            'valor'        => $valor,
            'path'         => $path . $name

        ];

        return $aRetorno;
    }

    public function obterxml(){

        echo 'aqui';
        exit();

        $url_wsdl = 'https://www.sefazvirtual.fazenda.gov.br/NFeConsultaProtocolo4/NFeConsultaProtocolo4.asmx?wsdl';
        $url_endpoint = 'https://www.sefazvirtual.fazenda.gov.br/NFeConsultaProtocolo4/NFeConsultaProtocolo4.asmx';

        $cnpj = '47323552000102'; // Substitua pelo seu CNPJ
        $chave_acesso = '15230920733129000116550010000089771887754768'; // Substitua pela chave de acesso da NF-e que você deseja consultar

        $soap_request = '<?xml version="1.0" encoding="UTF-8"?>
                        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
                            xmlns:cons="http://www.portalfiscal.inf.br/nfe/wsdl/NFeConsultaProtocolo4">
                            <soapenv:Header />
                            <soapenv:Body>
                                <cons:nfeConsultaNF>
                                    <cons:consulta>
                                        <cons:CNPJ>'.$cnpj.'</cons:CNPJ>
                                        <cons:chaveConsulta>'.$chave_acesso.'</cons:chaveConsulta>
                                    </cons:consulta>
                                </cons:nfeConsultaNF>
                            </soapenv:Body>
                        </soapenv:Envelope>';

        $headers = array(
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($soap_request)
        );

        $ch = curl_init($url_endpoint);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $soap_request);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);


        echo '<pre>';
        print_r($response);

        // O $response agora contém a resposta XML da consulta. Você pode processá-la conforme necessário.

    }
    
}    



