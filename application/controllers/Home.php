<?php

defined('BASEPATH') OR exit('Acao Nao Permitida');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }
    }

    public function dispositivo() {
    // Pega o valor enviado pelo jQuery
    $tipo = $this->input->post('tipo_dispositivo');

    $_SESSION['dispositivo'] = $tipo;

     $aTipo = [
        'tipo' => $tipo,
     ];
    
     echo  json_encode($aTipo);
}

    public function index() {

        if ($this->ion_auth->logged_in()) {
            $usuario = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));
            
            if($usuario->manutencao == 0){
                    $data = array(
                      'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                      'styles' => array(
                        'css/filial.css',
                       ),
                      'scripts' => array(
                         'vendor/sweetalert2/sweetalert2.js',
                         'js/home.js'
                       ),   
                    );

                    $data['filiais'] = $this->core_model->get_all('filial', array('franquia' => $data['usuario_logado']->franquia));
                    
                    if(isset($_SESSION['franquia']) && isset($_SESSION['idFilial']) ){
                        $data['idFilial'] = $this->input->post('idFilial');
                        $ProdNcmVencidos = $this->produtosncmvencidos();
                    } 
                    
                    if(isset($ProdNcmVencidos)){
                       if($ProdNcmVencidos['ncmvencidos'] > 0){
                            
                            $data['pendencias'] = true;
                            
                            $tabela[] = [
                                'ocorrencia'   => 'Cad. Produtos',
                                'qtde'         => $ProdNcmVencidos,
                                'motivo'       => 'Ncm Vencidos',
                                'acao'         => '<button type="button" class="btn btn-sm btn-danger btnVPendencia" value="ncmvencido")>Ver</button>'
                            ];
                            
                        } else {
                            $data['pendencias'] = false; 
                        }
                        
                        if( $data['pendencias'] == true){
                            $data['tblPendencias'] = $tabela;
                        }  
                    } else {
                        $data['pendencias'] = false;
                    }
                  
                    $this->load->view('layout/header', $data);
                    $this->load->view('home/index');
                    $this->load->view('layout/footer');
                    
                    } else {
                        $this->load->view('layout/header');
                        $this->load->view('errors/html/manutencao');
                        $this->load->view('layout/footer');
                    }
                    
                } else {
                    redirect('login');
                }
                
           
    }

    public function index_cadastros() {

        $Configuracao = array(
            'styles' => array(
                'css/menu.css',
                'css/cadastros/m-cadastros.css'
            ),
            'scripts' => array(
                'js/home.js'
            ),
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
        );

        
        $Configuracao['filiais'] = $this->core_model->get_all('filial', array('franquia' => $Configuracao['usuario_logado']->franquia));
        $Configuracao['idFilial'] = $this->input->post('idFilial');
       

        if (!is_null($Configuracao['idFilial'])) {


            $filial = $this->core_model->get_by_id('filial', array(
                 'franquia' => $Configuracao['usuario_logado']->franquia, 
                 'filial_id' => $Configuracao['idFilial'],
                 
            ));

            $_SESSION['idFilial']   = $this->input->post('idFilial');
            $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
            $_SESSION['segmento'] = $filial->segmento;                    
            $_SESSION['franquia'] = $Configuracao['usuario_logado']->franquia;

        }

        $this->load->view('layout/header', $Configuracao);
        $this->load->view('layout/header-menu');
        $this->load->view('home/pg_cadastro');
        $this->load->view('layout/footer');
    }

    public function index_auxiliares() {

        $Configuracao = array(
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js'
            ),
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            
        );


        $this->load->view('layout/cadastros/header', $Configuracao);
        $this->load->view('home/pg_auxiliares');
        $this->load->view('layout/cadastros/footer');
    }

    public function selecionaFilial() {

     

        if ($this->ion_auth->logged_in()) {

            $aUsuarioLogado = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));
           

            $filial  = $this->core_model->get_by_id('filial', array(
                'franquia'  => $aUsuarioLogado->franquia, 
                'filial_id' => $this->input->post('idFilial'),
               
            ));

            $aPermissaoUsuario = $this->core_model->get_by_id('users_permissoes', array(
                'franquia' => $aUsuarioLogado->franquia,
                'id'       => $aUsuarioLogado->id,
                'filial'   => $filial->filial_id
            ));

            if($aPermissaoUsuario){
               
                $_SESSION['idFilial']   = $this->input->post('idFilial');
                $_SESSION['nomeFilial'] = $filial->filial_nome_fantasia;
                $_SESSION['segmento']   = $filial->segmento;                    
                $_SESSION['franquia']   = $aUsuarioLogado->franquia;
                $_SESSION['userName']   = $aUsuarioLogado->first_name .' '.$aUsuarioLogado->last_name;
                $_SESSION['perfilUser'] = $aUsuarioLogado->perfil;


                if($aUsuarioLogado->perfil == '1'){ // Acessa o app vendas



                        if ($_SESSION['dispositivo'] == 'mobile') {
                             redirect('BalcaoV2/imobile');
                        } else {
                            redirect('BalcaoV2');
                        }

                     

                } else {

                    redirect('home');

                }
    
                
                
            } else {

                redirect('alertas/permissaoacesso/1/0');

            }

        }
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
                
          } 
         
          if(isset($produtos) ){
              $retorno = [
                  'ncmvencidos' => count($produtos)   
                  
              ];
                 
          } else {
              
            $retorno = [
              'ncmvencidos' => 0   
              
            ];
        
          }
          
        
         return $retorno;     
        
        
        
        
    }

}
