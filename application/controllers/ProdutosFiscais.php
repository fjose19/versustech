<?php

defined('BASEPATH') or exit('Ação não Permitida');

class ProdutosFiscais extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('vendas_model');
        $this->load->model('Produtos_model');
        $this->load->model('Entradas_model');

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        if ($financeiro->filial_ativo != 0) {
            redirect('alertas/permissaoacesso/6/0');
        }
    }

    public function index()
    {

        $codprod = $this->input->get('produto');

        $data = array(
            'titulo' => 'Hisórico de Produtos',
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/produtosfiscais.js',
               
            ),
        );


        $data['produto'] = $this->core_model->get_by_id('produtos', array('franquia' => $_SESSION['franquia'], 
                                                                          'prod_id' => $codprod,
                                                                          'filial_id' => $_SESSION['idFilial']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('produtos/fiscal/index');
        $this->load->view('layout/cadastros/footer');
    }
    
    public function add(){
        
           $data =  $this->input->post();
           
           unset($data['prod_cod_barra']);
           unset($data['prod_descr']);
           unset($data['prod_und_varejo']);
          

           $data = html_escape($data);
           
           $this->core_model->update('produtos', $data, array('controle' => $data['controle']));

           redirect('produtos/detalhes/?produto='.$data['prod_id']);
        
        
    }

    public function buscarncm(){
     
        $ncm = $this->input->get('ncm');
        
        $aNCM = $this->core_model->get_by_id('ncm', array('ncm' => $ncm));
        
        if($aNCM){
            $retorno = [
                'tem_erro'    => false,
                'ncm'         => $aNCM->ncm,
                'descricao'   => $aNCM->descricao,
                'data_inicio' => formata_data_banco_sem_hora($aNCM->data_inicio),
                'data_fim'    => formata_data_banco_sem_hora($aNCM->data_fim)
            
            ];
            
        } else {
            $retorno = [
                'tem_erro' => true    
            ];
        }
        
        echo json_encode($retorno);
        
    }
    
     public function produtosncmvencidos(){
    
        
        
          $ncmVencidos = $this->core_model->get_all('ncm',array('data_fim !='=>'9999-12-31'));
          
          $campos = [
             'prod_id',
             'prod_cod_barra',
             'prod_descr'
          ];
          
          if($ncmVencidos){
              
             foreach($ncmVencidos as $ln){
          
                $condicao = [
                     'franquia'  => $_SESSION['franquia'],
                     'filial_id' => $_SESSION['idFilial'],
                     'prod_ncm'  => $ln->ncm
                ];
                
                
                $dados = $this->core_model->get_fields('produtos',$condicao,$campos);
                
                if($dados){
                    
                    foreach($dados as $lnVencida){
                
                        $produtos[] = [
                          'prod_id' => $lnVencida->prod_id,  
                          'prod_cod_barra' => $lnVencida->prod_cod_barra,  
                          'prod_descr' => $lnVencida->prod_descr,  
                          'motivo'     => 'NCM Vencido ou Inexistente'
                        ];
                        
                    }
            
                } 
          
              
          }
                
          } else {
              
              $produtos = [];
          }
         
          
          $retorno = [
              'data' => $produtos   
              
          ];
        
          
        
         echo json_encode($retorno) ;   
        
        
        
        
    }
    
    
     public function pdf_produtosncmvencidos(){
       
           
           $ncmVencidos = $this->core_model->get_all('ncm',array('data_fim !='=>'9999-12-31'));
          
          $campos = [
             'prod_id',
             'prod_cod_barra',
             'prod_descr'
          ];
          
          if($ncmVencidos){
              
             foreach($ncmVencidos as $ln){
          
                $condicao = [
                     'franquia'  => $_SESSION['franquia'],
                     'filial_id' => $_SESSION['idFilial'],
                     'prod_ncm'  => $ln->ncm
                ];
                
                
                $dados = $this->core_model->get_fields('produtos',$condicao,$campos);
                
                if($dados){
                    
                    foreach($dados as $lnVencida){
                
                        $produtos[] = [
                          'prod_id' => $lnVencida->prod_id,  
                          'prod_cod_barra' => $lnVencida->prod_cod_barra,  
                          'prod_descr' => $lnVencida->prod_descr,  
                          'motivo'     => 'NCM Vencido ou Inexistente'
                        ];
                        
                    }
            
                } 
          
              
          }
                
          } else {
              
              $produtos = [];
          }
           
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));

            
            $file_name = 'ProdNCMVencido'.'_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            
            $html  = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Pendencias</title>';  
            
            $html .=   '<style type="text/css">'
                    
                    . '@page{margin: 0.0in 0.0in 0.0in 0.0in;}' 
                    
                    .'</stile>';  
            
            
            $html .=   '</head>';  
            $html .=   '<body width="300px">';  
            $html .=   ' <p  align="center"><strong>' . $filial->filial_nome_fantasia .'</strong>'
               
                        .'<br/>'                         
                        
                        .'<strong> Emissão : '. formata_data_banco_com_hora(date('Y-m-d')).'</strong>'
                                 
                        .'</p>';
                         
            $aDados = $produtos; 


            if($aDados != ''){
            
                
                    $html .=        '<table width="265px"> ';
                    
                    
                    $html .=            '<tr>';
                    $html .=               '<td  width="90%" style=" font-size:10px; font-family: sans-serif; border-bottom:1px solid;">Codigo&nbsp;&nbsp; C. Barra&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Descrição '. str_repeat("&nbsp;", 4).str_repeat("&nbsp;", 4).'Motivo </td>';
                    $html .=            '</tr>';
                    
                    foreach ($aDados as $ln){
                        
                       
                    
                        $html .=    '   <tr>';
                        $html .=          '<td  width="90%" style="text-align:right; font-family: sans-serif; font-size:10px;">'
                                           .'<div style="text-align:left">'.$ln['prod_id'].'&nbsp;&nbsp;'.$ln['prod_cod_barra'].'&nbsp;&nbsp;'.$ln['prod_descr'].'</div>'
                                           . $ln['motivo']
                                           .'</td>';
                                
                        $html .=        '</tr>';
                            
                    }
        
                   
                    $html .=         '</table>';
                    
            }
            
          
            
            $html .= '<strong>'. str_repeat('&nbsp;',20).'Fim Pendencias...</strong>';
            
            
            
            
            $html .= '</body>';
            $html .= '</html>';
            
            //echo $html;
            
            $this->pdf->createPDFCupom($html, $file_name, false);
            
        
    }
    

    
    

}
