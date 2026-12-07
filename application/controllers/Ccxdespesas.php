<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class CcxDespesas extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');
            redirect('login');
        };
        
          $this->load->model('Caixa_model');

          date_default_timezone_set('America/Sao_Paulo');

          $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
  
          if($financeiro->filial_ativo != 0){
              redirect('alertas/permissaoacesso/6/0');
          }
    
    }
    
    public function index() {

        $data = array(
            'titulo' => 'Despesas do Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
            )
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/caixa/despesas/index');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function pesq() {

        $data = array(
            'titulo' => 'Pesquisa Despesas do Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        $data['operadores'] = $this->core_model->get_all('operador',array('franquia'=>$data['usuario_logado']->franquia, 'situacao'=> 1));

        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/caixa/despesas/pesq');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function dadosdespesas() {
        
        $data = array(
            'titulo' => 'Dados Despesas do Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            ),
                   
        );
            
        
        if ($this->input->post('operador_id') <> ''){
            
            $data['resumo_op'] = $this->Caixa_model->resumo_despesas_caixa_operador(array('ccx_despesas.franquia'=>$data['usuario_logado']->franquia,
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=>$this->input->post('operador_id'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            
            
            
            $data['resumo_ccusto']  = $this->Caixa_model->Resumo_despesas_ccusto(array('ccx_despesas.franquia'=>$data['usuario_logado']->franquia,
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=>$this->input->post('operador_id'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            
            
            
        } else {
            
            $data['resumo_op'] = $this->Caixa_model->resumo_despesas_caixa_operador(array('ccx_despesas.franquia'=>$data['usuario_logado']->franquia,
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            
            
            $data['resumo_ccusto']  = $this->Caixa_model->Resumo_despesas_ccusto(array('ccx_despesas.franquia'=>$data['usuario_logado']->franquia,
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            
        }

        $data['dt_inicial'] = $this->input->post('dt_inicial');
        $data['dt_final'] = $this->input->post('dt_final');
        $data['operador'] = $this->input->post('operador_id');
        
        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/caixa/despesas/dadosdespesa');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('sangrias', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Sangria não localizado');
            redirect('Sangrias');
        } else {

            $this->core_model->delete('sangrias', array('controle' => $controle));
            redirect('Sangrias');
        }
    }
    
    public function add(){

        $data = array(
            'titulo' => 'Lançando Despesas no Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

        $this->form_validation->set_rules('franquia', '', 'required|max_length[30]');
        $this->form_validation->set_rules('filial_id', '', 'required');
        $this->form_validation->set_rules('dt_mov', '', 'required');
        $this->form_validation->set_rules('valor', '', 'required');
        $this->form_validation->set_rules('operador_pws', '', 'required|callback_check_operador');
        $this->form_validation->set_rules('custo_controle', '', 'required');
        $this->form_validation->set_rules('obs', '', 'max_length[400]');

        if ($this->form_validation->run()) {
            
            
            $data = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'dt_mov',
                        'custo_controle',
                        'valor',
                        'obs'
                    ), $this->input->post()
            );

            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];

            
             if($_SESSION['segmento'] != 'FOOD'){
                   $dados_operador = $this->core_model->get_by_id('operador',array('franquia'=>$data['franquia'],'pws'=> $this->input->post('operador_pws')));
                   $data['operador_id'] = $dados_operador->controle;
                   
             };
             
             if($_SESSION['segmento'] = 'FOOD'){
                   $data['operador_id'] = $data['usuario_logado']->vendedor_id;
             };
             

            $data = html_escape($data);

            
            $this->core_model->insert('ccx_despesas', $data);

            redirect('Ccxdespesas');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Lançando Despesas no Caixa',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js'
                )
            );
            
            $data['custos_pai'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$data['usuario_logado']->franquia),'codigo');
            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
            
            $this->load->view('layout/financeiro/header', $data);
            $this->load->view('financeiro/caixa/despesas/add');
            $this->load->view('layout/financeiro/footer');
        }
        
    }
    
    public function addajax(){

        $data = array(
            'titulo' => 'Lançando Despesas no Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
            
            $data_despesas = elements(
                    array(
                        'obs',
                    ), $this->input->post()
            );
            

            $data_despesas['dt_mov'] = date('Y-m-d');
            $data_despesas['valor'] = $this->input->post('vlr-despesas');
            $data_despesas['custo_controle'] = $this->input->post('custo-controle');
            
            $data_despesas['franquia'] = $_SESSION['franquia'];
            $data_despesas['filial_id'] = $_SESSION['idFilial'];
            $data_despesas['operador_id'] = $data['usuario_logado']->vendedor_id;

            $data_despesas = html_escape($data_despesas);

            
            $this->core_model->insert('ccx_despesas', $data_despesas);
        
    }
    
    public function edit($controle = null){

        $data = array(
            'titulo' => 'Alterando Sangrias no Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

        $this->form_validation->set_rules('franquia', '', 'required|max_length[30]');
        $this->form_validation->set_rules('filial_id', '', 'required');
        $this->form_validation->set_rules('valor', '', 'required');
        $this->form_validation->set_rules('operador_pws', '', 'required|callback_check_operador');
        $this->form_validation->set_rules('supervisor_pws', '', 'required|callback_check_supervisor');
        $this->form_validation->set_rules('obs', '', 'max_length[400]');

        if ($this->form_validation->run()) {
    
            
            $data = elements(
                    array(
                        'franquia',
                        'filial_id',
                        'valor',
                        'obs'
                    ), $this->input->post()
            );

            
            $dados_operador = $this->core_model->get_by_id('operador',array('franquia'=>$data['franquia'],'pws'=> $this->input->post('operador_pws')));
            $dados_supervisor = $this->core_model->get_by_id('operador',array('franquia'=>$data['franquia'],'pws'=> $this->input->post('supervisor_pws')));

            $data['operador_id'] = $dados_operador->operador_id;
            $data['supervisor_id'] = $dados_supervisor->operador_id;
            $data['operador_nome'] = $dados_operador->operador_nome;
            $data['supervisor_nome'] = $dados_supervisor->operador_nome;

            $data = html_escape($data);

            $this->core_model->update('sangrias', $data, array('controle'=>$controle));

            redirect('sangrias');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Alterando Sangrias',
                'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
                'styles' => array(
                    'vendor/datatables/dataTables.bootstrap4.min.css',
                    'vendor/datatables/dataTables.bootstrap4.css'
                ),
                'scripts' => array(
                    'vendor/datatables/jquery.dataTables.min.js',
                    'vendor/datatables/dataTables.bootstrap4.min.js',
                    'vendor/datatables/app.js',
                    'js/demo/datatables-demo.js',
                    'js/modaladd.js'
                ),
                'sangria' => $this->core_model->get_by_id('sangrias', array('controle'=>$controle))
            );
            $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));

            $this->load->view('layout/financeiro/header', $data);
            $this->load->view('financeiro/sangrias/edit');
            $this->load->view('layout/financeiro/footer');
        }
        
    }
    
    public function Rel() {

        $data = array(
            'titulo' => 'Relatório Despesas do Caixa',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'js/modaladd.js'
            )
        );
        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        $data['operadores'] = $this->core_model->get_all('operador',array('franquia'=>$data['usuario_logado']->franquia));
        $data['custos_pai'] = $this->core_model->get_all_order('centro_custo',array('franquia'=>$data['usuario_logado']->franquia),'codigo');
        
        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/caixa/despesas/rel');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function RelPDF(){
        
        $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
        
        $parametros = elements(
            array(
                'dt_inicial',
                'dt_final',
                'operador_id',
                'custo_controle'
                ), $this->input->post()
        );
        
        if ( $parametros['operador_id'] <> ''){
            
            $resumo_op = $this->Caixa_model->resumo_despesas_caixa_operador(array('ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=>$parametros['operador_id'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']
                                                        ));
            
            $resumo_ccusto  = $this->Caixa_model->Resumo_despesas_ccusto(array('ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=>$parametros['operador_id'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']
                                                        ));
        } else {
            
            $resumo_op = $this->Caixa_model->resumo_despesas_caixa_operador(array('ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']
                                                        ));
            
            $resumo_ccusto  = $this->Caixa_model->Resumo_despesas_ccusto(array('ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']
                                                        ));
            
        }
        
        if(isset($resumo_op)){
               $file_name = 'Rel_Despesas&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
                $html = '<html>';
                $html .=   '<head>';  
                $html .=       '<title>Relatorio Despesas do Caixa/title>';  
                $html .=   '</head>';  
                $html .=   '<body>';  

                $html .=              ' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                      .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                      .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>';

                $html .=                '<p style="text-align:Center; font-size:12px"> '
                                           .'<strong> RELATÓRIO DESPESAS DO CAIXA</strong>'
                                       .'</p>';

                
                $html .=                '<p style="font-size:12px"> '
                                           .'<strong>Periodo:&nbsp;</strong>'. formata_data_banco_sem_hora($parametros['dt_inicial']) .' a '. formata_data_banco_sem_hora($parametros['dt_final']) 
                                       .'</p>';

                
                               foreach ($resumo_op as $resumo_operador){
                
                                    $html .=        '<table width="50%"> ';
                                    $html .=           '<tr style="border-bottom:1px solid;">';
                                    $html .=                '<td width="70%" style="font-size:12px; border-bottom:1px solid;"><strong>Operador:&nbsp;</strong>'. $resumo_operador->operador.'</td>';
                                    $html .=                '<td width="30%" style="font-size:12px; border-bottom:1px solid; text-align:right"><strong>R$&nbsp;</strong> '. number_format($resumo_operador->valor,2) .'</td>';
                                    $html .=           '</tr>';
                                    $html .=        '</table>';

                                    $dados_despesas = $this->Caixa_model->get_allDespesas_ccx(array(
                                                                                            'ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                                                            'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                                                            'ccx_despesas.operador_id'=>$resumo_operador->operador_id,
                                                                                            'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                                                            'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']),
                                                                                            'ccx_despesas.dt_mov');

                                    $html .=        '<table width="100%"> ';
                                    $html .=           '<tr style="border-bottom:1px solid;">';
                                    $html .=                '<td width="10%" style="font-size:12px; border-bottom:1px solid;">Data</td>';
                                    $html .=                '<td width="10%" style="font-size:12px; border-bottom:1px solid;">Valor</td>';
                                    $html .=                '<td width="8%" style="font-size:12px; border-bottom:1px solid;">Controle</td>';
                                    $html .=                '<td width="25%" style="font-size:12px; border-bottom:1px solid;">Custo</td>';
                                    $html .=                '<td width="40%" style="font-size:12px; border-bottom:1px solid;">Descrição Despesa</td>';
                                    $html .=           '</tr>';
                                    
                                    foreach ($dados_despesas as $despesa){
                                        
                                    $html .=           '<tr style="border-bottom:1px solid;">';
                                    $html .=                '<td width="10%" style="font-size:12px; ">'. formata_data_banco_sem_hora($despesa->dt_mov) .'</td>';
                                    $html .=                '<td width="10%" style="font-size:12px; text-align:right ">'. number_format($despesa->valor,2).'</td>';
                                    $html .=                '<td width="8%" style="font-size:12px; ">'. $despesa->controle .'</td>';
                                    $html .=                '<td width="25%" style="font-size:12px; ">'. $despesa->centro_custo.'</td>';
                                    $html .=                '<td width="40%" style="font-size:12px; ">'. $despesa->obs.'</td>';
                                    $html .=           '</tr>';
                                        
                                    }
                                    
                                    $html .=        '</table>';

                                    $resultado  = $this->Caixa_model->Despesas_ccx(array('ccx_despesas.franquia'=>$_SESSION['franquia'],
                                                        'ccx_despesas.filial_id'=>$_SESSION['idFilial'],
                                                        'ccx_despesas.operador_id'=> $resumo_operador->operador_id,
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) >='=>$parametros['dt_inicial'],
                                                        'SUBSTR(ccx_despesas.dt_mov,1,10) <='=>$parametros['dt_final']
                                                        ));

                                     // Resumo do Operador
                                    $html .=        '<br> ';
                                    $html .=        '<table width="50%"> ';
                                    $html .=           '<tr style="border-bottom:1px solid;">';
                                    $html .=                '<td width="80%" style="font-size:12px; border-bottom:1px solid;">Centro de Custo</td>';
                                    $html .=                '<td width="20%" style="font-size:12px; border-bottom:1px solid;">Valor</td>';
                                    $html .=           '</tr>';
                                    
                                    foreach ($resultado as $desp){
                                        
                                    $html .=           '<tr style="border-bottom:1px solid;">';
                                    $html .=                '<td width="80%" style="font-size:12px; ">'. $desp->centro_custo .'</td>';
                                    $html .=                '<td width="20%" style="font-size:12px; text-align:right ">'. number_format($desp->total,2).'</td>';
                                    $html .=           '</tr>';
                                        
                                    }
                                    
                                    $html .=        '</table>';
                                    
                                    $html .=        '<p align="center"><center>'
                                                    .'<h5>***</h5>'
                                                    .'</center></p>';
  
                                    
                               };

                $html .= '</body>';
                $html .= '</html>';

                $this->pdf->createPDF($html, $file_name, false);
        
        }    
        
    }
    
    public function check_Operador($operador_pws) {

        $operador_pws = $this->input->post('operador_pws');

        if (!$this->core_model->get_by_id('operador', array('pws' => $operador_pws))) {
            $this->form_validation->set_message('check_operador', 'Operador Inexistente!');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    
}

