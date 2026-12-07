<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Transferencias extends CI_Controller {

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



        $this->usuario_permissoes = $this->core_model->get_by_id('users_permissoes', 
            array(
                'franquia' => $_SESSION['franquia'], 
                'id' => $this->session->userdata('user_id'), 
                'filial' => $_SESSION['idFilial']
            )
        );

        if($this->usuario_permissoes->romaneio_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


    }

    public function index()
    {

 

        $data = array(
            'titulo' => 'Entradas',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),

            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/cadastros/m-cadastros.css',
                
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'vendor/sweetalert2/sweetalert2.js',
                'vendor/js/enter.js',
                'js/transferencia.js'
            ),
            'destinos' => $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia'], 'filial_id !=' => $_SESSION['idFilial'])),
            'usuario_permissoes' => $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $this->session->userdata('user_id'), 'filial' => $_SESSION['idFilial']))
        );



        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('movimentos/transferencias/index');
        $this->load->view('layout/cadastros/footer');
    }
    
    public function indexTransferencia (){
        
        
        $data = array(
            'titulo' => 'Transferencia',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'filial' => $this->core_model->get_by_id('filial', array('filial_id' => $_SESSION['idFilial'], 'franquia' => $_SESSION['franquia']) ),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                
                
            ),
            'scripts' => array(
              'vendor/datatables/jquery.dataTables.min.js',
              'vendor/datatables/dataTables.bootstrap4.min.js',
              'vendor/datatables/app.js',
              'vendor/mask/jquery.mask.min.js',
              'vendor/mask/app.js',
              'js/demo/datatables-demo.js',  
              'vendor/sweetalert2/sweetalert2.js',
              'js/transferencia.js'
            ),
             
            
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        $data['destino'] = $this->core_model->get_all_order('filial',array('franquia'=>$_SESSION['franquia'], 'filial_id !='=>$_SESSION['idFilial']),'filial_nome_fantasia');


        if($_SESSION['franquia'] == 'LIDER' || $_SESSION['franquia'] == 'DAMIAO' ){
            if($_SESSION['franquia'] == 'LIDER' ){
                if($_SESSION['idFilial'] == '1')
                $data['logo'] = base_url('public/img/logos/liderconstrucao.jpg');

                if($_SESSION['idFilial'] != '1')
                $data['logo'] = base_url('public/img/logos/Lider.jpeg');


            }
            if($_SESSION['franquia'] == 'DAMIAO' ){
                $data['logo'] = base_url('public/img/logos/damiao.jpeg');
            }
        } else {
            $data['logo'] = base_url('public/img/index/versus_200x100.fw.png');
        }

        $this->load->view('layout/movimentos/header', $data);
        $this->load->view('movimentos/transferencias/transferencia');
        $this->load->view('layout/movimentos/footer');         
           
    }

    public function add_transferencia() {


        $this->form_validation->set_rules('obs', '', 'max_length[400]');

        if ($this->form_validation->run()) {

                    $data = elements(array(
                        'filial_destino',
                        ), $this->input->post()
                    );
                    
                    $data['user_id']       = $this->session->userdata('user_id');
                    $data['valor']         = floatVAl(str_replace(',','', $this->input->post('total_compra')));
                    $data['motorista']     = strtoupper($this->input->post('motorista'));
                    $data['franquia']      = $_SESSION['franquia'];
                    $data['filial_id']     = $_SESSION['idFilial'];
                    $data['data']          = date('Y-m-d');
                    $data['hora']          = date('H:i:s');
                    $data['obs']           =  substr($this->input->post('txt_obs'), 0, 399);
    
            
                    // prepara lancamentos tabela produtos
                    
                    $qtde_itens = count($this->input->post('prod_id'));
                    
                    $data['itens_num'] = $qtde_itens;
                    $data['itens_qtde'] = '0';
                    
                     $ult_reg = $this->core_model->get_by_ultimoregistro(
                        '4', 
                        'estoque_transferencia', 
                        array(
                             'franquia'=>$_SESSION['franquia'], 
                             'filial_id'=>$_SESSION['idFilial']
                        ));
     
                    if(!empty($ult_reg)){
                       $num_fat = $ult_reg->num_fat + 1; 
                    } else {
                       $num_fat = 1;
                    }
                    
                    $data['num_fat'] = $num_fat;
                    
                    $data = html_escape($data);

                    $this->core_model->insert('estoque_transferencia', $data);
                  
                   
                    // gravar produtos da Venda
                    $prod_id    = $this->input->post('prod_id');
                    $prod_descr = $this->input->post('prod_descr');
                    $prod_und   = $this->input->post('prod_und');
                    $prod_ean   = $this->input->post('prod_ean'); 
                    $prod_preco = $this->input->post('prod_preco');
                    $prod_qtde  = $this->input->post('prod_qtde');
                    $desconto   = $this->input->post('prod_desconto');
                    $total      = $this->input->post('prod_vlr_total');
                    
                    for($i = 0; $i < $qtde_itens; $i++){ 
                        $data = array(
                            'franquia'  => $_SESSION['franquia'],
                            'filial_id' => $_SESSION['idFilial'],
                            'filial_destino' => $this->input->post('filial_destino'),
                            'num_fat'   => $num_fat,
                            'user_id'   => $this->session->userdata('user_id'),
                            'motorista' => strtoupper($this->input->post('motorista')),
                            'data'      => date('Y-m-d'),
                            'prod_id'   => $prod_id[$i],
                            'prod_descr'=> $prod_descr[$i],
                            'prod_ean'  => $prod_ean[$i],
                            'prod_und'  => $prod_und[$i],
                            'preco_unit'=> floatVal( str_replace(',','',$prod_preco[$i])),
                            'qtde'      => floatVal( str_replace(',','',$prod_qtde[$i])),
                            'total'     => floatVal( str_replace(',','',$total[$i])),
                            'grupo_id'  => '0'
                        );
                        
                        $data = html_escape($data);
                        
                        $this->core_model->insert('transferencia_produtos', $data);
                        
                        // Atualiza o estoque
                        $tem_estoque = $this->core_model->get_by_id('estoque',array('franquia'=>$_SESSION['franquia'],
                                                                                    'filial_id'=>$_SESSION['idFilial'],
                                                                                    'prod_id'=>$data['prod_id']));
                        
                        if($tem_estoque){
                            
                            
                            $this->vendas_model->baixa_estoque('estoque', 
                                                               $tem_estoque->qtde, 
                                                               $data['qtde'], 
                                                               array('franquia'=>$_SESSION['franquia'],
                                                                    'filial_id'=>$_SESSION['idFilial'],
                                                                    'prod_id'=>$data['prod_id'])
                            ); 
    

                        };
                
                    }


            
                    redirect('Transferencias/imprimirTransferencia/?num_fat='.$num_fat);
          
        
    
        } else {
            echo '<strong>deu Erro. os Dados Entrega é maior que o permitido!</strong';
            
        }; 
    
    
    }

    public function imprimirTransferencia($num_fat = NULL)
    {


        $data = array(
            'titulo' => 'Imprimir Fatura',
            'num_fat' => $this->input->get('num_fat'),
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),

            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/demo/datatables-demo.js',
                'js/transferencia.js',
                
            ),

        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes', array('franquia' => $_SESSION['franquia'], 'id' => $data['usuario_logado']->id, 'filial' => $_SESSION['idFilial']));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('movimentos/transferencias/imprimirTransferencia');
        $this->load->view('layout/cadastros/footer');
    }

    public function printTransferencia($num_fat){

        if(!$num_fat || !$this->core_model->get_by_id('estoque_transferencia',array(
               'franquia'=>$_SESSION['franquia'],
               'filial_id'=>$_SESSION['idFilial'],
               'num_fat'=>$num_fat
            ))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            $transferencia  = $this->core_model->get_by_id('estoque_transferencia',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$num_fat));
            $destino  = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$transferencia->filial_destino)); 
            $produtos = $this->core_model->get_all('transferencia_produtos',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$num_fat));


            $usuario_logado = $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id')));


            $data = array(
                'transferencia' => $transferencia,
                'produtos' => $produtos,
                'filial'   => $filial,
                'destino'  => $destino,
                'operador' => $usuario_logado->first_name. ' '.$usuario_logado->last_name
            );
                

                $this->load->view('movimentos/transferencias/printTransferencia', $data);
        }

    }

    public function dadosTransferencia(){

        $dt_inicial = $this->input->get('inicial');
        $dt_final   = $this->input->get('final');
        $tipo       = $this->input->get('tipo');
        $destino    = $this->input->get('destino');

        $aParam = [
            'franquia' => $_SESSION['franquia'],
        ];

        if($tipo == '1'){
            if($destino != '0')
            $aParam['filial_destino'] = $destino;
            $aParam['filial_id']      = $_SESSION['idFilial'];
        }
       
        if($tipo == '2'){
            
            $aParam['filial_destino'] = $_SESSION['idFilial'];
            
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
                    'franquia'=> $_SESSION['franquia'],
                    'filial_id'=>$_SESSION['idFilial'],
                    ),
                    array(
                        'filial_nome_fantasia',
                    ));
        
                    $destinatario = $this->core_model->get_fields('filial',array(
                        'franquia'=> $_SESSION['franquia'],
                        'filial_id'=> $ln->filial_destino,
                        ),
                    array(
                        'filial_nome_fantasia',
                    ));   
     
                }  
                
                if($tipo == '2'){

                
                    $destinatario = $this->core_model->get_fields('filial',array(
                    'franquia'=> $_SESSION['franquia'],
                    'filial_id'=>$_SESSION['idFilial'],
                    ),
                    array(
                        'filial_nome_fantasia',
                    ));
        
                    $emitente = $this->core_model->get_fields('filial',array(
                        'franquia'=> $_SESSION['franquia'],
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
   
    public function receberTransferencia(){

        $recebido_em   = $this->input->post('recebido_em');
        $recebido_hora = $this->input->post('recebido_hora');
        $controle       = $this->input->post('controle');

        $aParam = [
            'recebido_em'   => $recebido_em,
            'recebido_hora' => $recebido_hora,
            'recebido_por'  => $this->session->userdata('user_id'),
        ];

     

       $this->core_model->update('estoque_transferencia', $aParam, array('controle' => $controle));

            $aRetorno = [
                'tem_erro' => false,
                'msg'      => 'Transferência recebida com sucesso!',
            ];

   
       
            
       
        echo json_encode($aRetorno);


    }

    public function recebidoPor(){

        
        $controle = $this->input->post('controle');
        
        $aArray = $this->core_model->get_fields('estoque_transferencia',array(
            'controle'=> $controle,
        ),
        array(
            'recebido_em',
            'recebido_hora',
            'recebido_por',
            'motorista',
        ));   
       
        $usuario = $this->core_model->get_fields('users',array(
            'id'=> $aArray[0]->recebido_por,
        ),
        array(
            'last_name',
            'first_name',
        ));   


        $dados[] = [
            'recebido_em'   => $aArray[0]->recebido_em,
            'recebido_hora' => $aArray[0]->recebido_hora,
            'recebido_por'  => $usuario[0]->first_name. ' '.$usuario[0]->last_name,
            'motorista'     => $aArray[0]->motorista,
        ];

        echo json_encode($dados);

    }

    public function del(){

           $num_fat = $this->input->post('num_fat');

            if($num_fat != ''){

                

                $transferencia = $this->core_model->get_by_id('estoque_transferencia', 
                                                    array(
                                                        'franquia' => $_SESSION['franquia'],
                                                        'filial_id' => $_SESSION['idFilial'],
                                                        'num_fat'   => $num_fat
                                                    ));

                if($transferencia->recebido_por != NULL){
                    $a =[
                        'tem_erro' => true,
                        'msg'      =>'Transferencia não pode ser apagado. Motivo: ja foi recebida pelo Destinatário'
                    ];

                    echo json_encode($a);
                    exit();
                }                                    


                $produtos      = $this->core_model->get_all('transferencia_produtos', 
                                                    array(
                                                        'franquia' => $_SESSION['franquia'],
                                                        'filial_id' => $_SESSION['idFilial'],
                                                        'num_fat'   => $num_fat
                                                    ));
    
                if ($produtos) {
    
                    foreach ($produtos as $ln) {
    
                        $est_atual = $this->core_model->get_by_id('estoque', 
                                                        array(
                                                            'franquia'  => $ln->franquia, 
                                                            'filial_id' => $ln->filial_id, 
                                                            'prod_id'   => $ln->prod_id
                                                        ));
    
    
                        if ($est_atual) {
    
                            $est_novo = $est_atual->qtde + $ln->qtde;
    
                            $data['qtde'] = $est_novo;
    
                            $data = html_escape($data);
    
                            $this->core_model->update('estoque', $data, array('controle' => $est_atual->controle));
                        }
    
                        $this->core_model->delete('transferencia_produtos', array('controle' => $ln->controle));
                    }
                }
    
  
    
                $this->core_model->delete('estoque_transferencia', array('controle' => $transferencia->controle));
               

                $a =[
                    'tem_erro' => false,
                    'msg'      =>'Transferencia Apagada com Sucesso',
                    'transferencia' => $transferencia
                ];

            } else {
                $a =[
                    'tem_erro' => true,
                    'msg'      =>'Transferencia não localizada '
                ];
            }

            echo json_encode($a);
      
    }

 

}    