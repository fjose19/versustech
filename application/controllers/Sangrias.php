<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Sangrias extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');
            redirect('login');
        };
        
         $this->load->model('Sangrias_model');

         date_default_timezone_set('America/Sao_Paulo');

         $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));
 
         if($financeiro->filial_ativo != 0){
             redirect('alertas/permissaoacesso/6/0');
         }
 
    }
    
    public function index() {

        $data = array(
            'titulo' => 'Sangrias',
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
        $this->load->view('financeiro/sangrias/index');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function pesq() {

        $data = array(
            'titulo' => 'Sangrias',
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
        
        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/sangrias/pesq');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function dados_sangria() {
        
        $dt_inicial = $this->input->post('dt_inicial');
        $dt_final   = $this->input->post('dt_final');
        $operador   = $this->input->post('operador');
        
        
        $data = array(
            'titulo' => 'Sangrias',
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

        if ($operador = 1) {
            
            $dados_operador = $this->core_model->get_by_id('operador',array('franquia'=>$data['usuario_logado']->franquia,'pws'=> $this->input->post('pws')));
            
            $data['dados']  = $this->core_model->get_all('sangrias',array('franquia'=>$data['usuario_logado']->franquia,
                                                        'filial_id'=>$_SESSION['idFilial'], 
                                                        'operador_id'=>$dados_operador->operador_id,
                                                        'SUBSTR(dt_sangria,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(dt_sangria,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            $data['usuario'] = $dados_operador;
            
        } else {
            
            $dados_operador = $this->core_model->get_by_id('operador',array('franquia'=>$data['usuario_logado']->franquia,'pws'=> $this->input->post('pws')));
            
            $data['dados']  = $this->core_model->get_all('sangrias',array('franquia'=>$data['usuario_logado']->franquia,
                                                        'filial_id'=>$_SESSION['idFilial'],
                                                        'supervisor_id'=>$dados_operador->operador_id,
                                                        'SUBSTR(dt_sangria,1,10) >='=>$this->input->post('dt_inicial'),
                                                        'SUBSTR(dt_sangria,1,10) <='=>$this->input->post('dt_final')
                                                        ));
            $data['usuario'] = $dados_operador;
            
        }
        
        
        $data['dt_inicial'] = $this->input->post('dt_inicial');
        $data['dt_final'] = $this->input->post('dt_final');

        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/sangrias/dadossangria');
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
            'titulo' => 'Lançando Sangrias no Caixa',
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

            $this->core_model->insert('sangrias', $data);

            redirect('sangrias');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Cadastrando Meios de Pagamento',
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
            
            $this->load->view('layout/financeiro/header', $data);
            $this->load->view('financeiro/sangrias/add');
            $this->load->view('layout/financeiro/footer');
        }
        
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
    
    public function rel_sangria() {

        $data = array(
            'titulo' => 'Sangrias',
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
            'operadores' => $this->core_model->get_all_order('operador',array('franquia'=>$_SESSION['franquia'],'operador_nome'))
        );

        $data['usuario_permissoes'] = $this->core_model->get_by_id('users_permissoes',array('franquia'=>$_SESSION['franquia'],'id'=>$data['usuario_logado']->id,'filial'=>$_SESSION['idFilial']));
        
        $this->load->view('layout/financeiro/header', $data);
        $this->load->view('financeiro/sangrias/rel');
        $this->load->view('layout/financeiro/footer');
    }
    
    public function pdf_rel_sangria(){
        
        $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
        
        $parametros = elements(
            array(
                'dt_inicial',
                'dt_final',
                'operador',
                'supervisor'
                ), $this->input->post()
        );
        
        
        if( ($parametros['operador'] > 0) && ($parametros['supervisor'] > 0) ){
            
            $sangria = $this->core_model->get_all_order('sangrias', 
                        array(
                             'franquia'=>$_SESSION['franquia'],
                             'filial_id'=>$_SESSION['idFilial'],
                             'operador_id'=>$parametros['operador'],
                             'supervisor_id'=>$parametros['supervisor'],
                             'SUBSTR(dt_sangria,1,10) >='=>$parametros['dt_inicial'],
                             'SUBSTR(dt_sangria,1,10) <='=>$parametros['dt_final']),
                             'dt_sangria');

        }
        if( ($parametros['operador'] > 0) && ($parametros['supervisor'] == 0) ){
            
            $sangria = $this->core_model->get_all_order('sangrias', 
                        array(
                             'franquia'=>$_SESSION['franquia'],
                             'filial_id'=>$_SESSION['idFilial'],
                             'operador_id'=>$parametros['operador'],
                             'SUBSTR(dt_sangria,1,10) >='=>$parametros['dt_inicial'],
                             'SUBSTR(dt_sangria,1,10) <='=>$parametros['dt_final']),
                             'dt_sangria');

        }
       
        if( ($parametros['operador'] == 0) && ($parametros['supervisor'] > 0) ){
            
            $sangria = $this->core_model->get_all_order('sangrias', 
                        array(
                             'franquia'=>$_SESSION['franquia'],
                             'filial_id'=>$_SESSION['idFilial'],
                             'supervisor_id'=>$parametros['supervisor'],
                             'SUBSTR(dt_sangria,1,10) >='=>$parametros['dt_inicial'],
                             'SUBSTR(dt_sangria,1,10) <='=>$parametros['dt_final']),
                             'dt_sangria');


        }
        
        if(isset($sangria)){
               $file_name = 'Rel_Sangrias&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
                $html = '<html>';
                $html .=   '<head>';  
                $html .=       '<title>Relatorio Sangrias Autorizadas/title>';  
                $html .=   '</head>';  
                $html .=   '<body>';  

                $html .=        '<table width="100%"> ';
                $html .=           '<tr>';
                $html .=              '<td style="width:70%; font-size:14px" colspan="5">'
                                      .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                      .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                      .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                      .'</td>';

                $html .=            '</tr>';

                $html .=            '<tr>';
                $html .=                '<td colspan="5" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                           .'<strong> RELATÓRIO SANGRIAS AUTORIZADAS</strong><br/>'
                                       .'</td>';

                $html .=            '</tr>';



                // cabeçalho do relatório
                $html .=    '<tr>';
                $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">Valor</td>';
                $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Data</td>';
                $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Operador</td>';
                $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Supervisor</td>';
                $html .=       '<td width="50%" style=" border-bottom:1px solid; font-size:11px">Observação</td>';
                $html .=    '</tr>';
                
                $total = 0;
                
                foreach ($sangria as $row){
                    
                        $total += $row->valor;
                    
                            // dados do relatório
                            $html .=    '<tr>';
                            $html .=       '<td width="2%" style="font-size:11px; text-align:right">'. number_format($row->valor,2) .'</td>';
                            $html .=       '<td width="5%" style="font-size:11px">'. formata_data_banco_com_hora($row->dt_sangria) .'</td>';
                            $html .=       '<td width="10%" style=" font-size:11px;">'. $row->operador_nome.'</td>';
                            $html .=       '<td width="10%" style=" font-size:11px">'. $row->supervisor_nome.'</td>';
                            $html .=       '<td width="50%" style=" font-size:11px">'.  $row->obs.'</td>';
                            $html .=    '</tr>';

                }

                            $html .=    '<tr>';
                            $html .=       '<td width="2%" style="font-size:11px; border-top: solid 1px; text-align:right">'. number_format($total,2) .'</td>';
                            $html .=       '<td width="5%" colspan="3" style="font-size:11px">Total </td>';
                            $html .=    '</tr>';

                
                $html .= '</table>';

                $html .= '</body>';
                $html .= '</html>';

                $this->pdf->createPDF($html, $file_name, false);
         
        
        }    
        
        
    }

    
    public function recibo_sangria($controle = NULL){
        
         $sangria = $this->core_model->get_by_id('sangrias', array('controle'=>$controle));
         $filial = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));
         
         
         $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Imprimindo Sangria</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table  border="1px solid #ddd" width="280px"> ';
            $html .=           '<tr>';
            $html .=              '<td width="280px">'
                                  .'<p style="text-align:center"> <strong>' . $filial->filial_razao_social .'</strong></p>'
                                  .'<span style="font-size:14px">' 
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' Facebook:&nbsp;'. $filial->filial_facebook .'<br> Instagram: &nbsp;'. $filial->filial_instagran .'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</span>'
                                  .'</td>';
            $html .=            '</tr>';
            
            $html .=            '<tr>';
            $html .=              ' <td width="280px" font-size:14px"> '
                                 .'    <strong> Data : '. $sangria->dt_sangria .'</strong><br/>'
                                 .'    <strong> Valor: </strong><br>'
                                 .'    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ '. number_format($sangria->valor,2) .'</strong></p>'
                                 .'</td>';
            $html .=            '</tr>';

            
            $html .=            '<tr>';
            $html .=                '<td width="280px"> '
                                           .'<p style="text-align:center"><strong style="text-align:center; font-size: 24px">SANGRIA</strong></p>'
                                       .'</td>';
            $html .=            '</tr>';

            // meio de pagamento
            
            $html .=            '<tr>';
            $html .=                '<td width="280px"> '
                                           .'<strong>Operador:</strong>'.$sangria->operador_nome .'<br/>'
                                           .'<strong>Supervisor:</strong>'.$sangria->supervisor_nome.' <br/>'
                                       .'</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td width="280px"> '
                                           .'<strong>Obs:</strong><br>'
                                           . $sangria->obs
                                    .'</td>';
            $html .=            '</tr>';

            
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            echo $html;
            
        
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

    public function check_Supervisor($supervisor_pws) {

        $supervisor_pws = $this->input->post('supervisor_pws');

        if (!$this->core_model->get_by_id('operador', array('pws' => $supervisor_pws))) {
            $this->form_validation->set_message('check_supervisor', 'Supervisor Inexistente!');
            return FALSE;
        } else {
            return TRUE;
        }
    }

}

