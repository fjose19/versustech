<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class GrupoProdutos extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou... Reconecte Novamente!');
            redirect('login');
        }

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

    }

    public function index() {

        $data = array(
            'titulo' => 'grupos de Produtos Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/sweetalert2/sweetalert2.js',
                'js/demo/datatables-demo.js',
                'js/prod-grupos.js',
            ),
            'tab_grupo' => $this->core_model->get_all('grupos_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id'=> $_SESSION['idFilial'])),
        );

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('produtos/grupoProdutos/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function del($controle = NULL) {
        if (!$controle || !$this->core_model->get_by_id('grupos_produtos', array('controle' => $controle))) {
            $this->session->flashdata('error', 'Grupo não Localizado!');
            redirect('grupoProdutos');
        } else {

            $this->core_model->delete('grupos_produtos', array('controle' => $controle));
            redirect('grupoProdutos');
        }
    }

    public function edit($controle) {
        if (!$controle || !$this->core_model->get_by_id('grupos_produtos', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Grupo não Localizado');
            redirect('classeprodutos');
        } else {

            $data = array(
                'titulo' => 'Alterando Grupo do Protudo',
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
                    'js/modaladd.js',
                    'vendor/js/enter.js'
                )
            );


            $this->form_validation->set_rules('grupo_prod_nome', '', 'required|max_length[30]');
            $this->form_validation->set_rules('grupo_prod_ncm', '', 'required|exact_length[8]');
            $this->form_validation->set_rules('grupo_prod_aliq_cofins', '', 'required');
            $this->form_validation->set_rules('grupo_prod_aliq_pis', '', 'required');
            $this->form_validation->set_rules('grupo_prod_aliq_ipi', '', 'required');
            $this->form_validation->set_rules('grupo_prod_aliq_icms', '', 'required');
            $this->form_validation->set_rules('grupo_prod_cfop', '', 'required');


            if ($this->form_validation->run()) {

                $data = elements(
                        array(
                            'grupo_prod_nome',
                            'grupo_prod_ncm',
                            'grupo_prod_cfop',
                            'grupo_prod_aliq_cofins',
                            'grupo_prod_aliq_pis',
                            'grupo_prod_aliq_ipi',
                            'grupo_prod_aliq_icms',
                            'grupo_prod_icms',
                            'grupo_prod_ipi',
                            'grupo_prod_cofins',
                            'grupo_prod_pis',
                            'grupo_prod_lucro'
                        ), $this->input->post()
                );

                $data = html_escape($data);

                $this->core_model->update('grupos_produtos', $data, array('controle' => $controle));

                // atualizar produtos
                $grupo    = $this->core_model->get_by_id('grupos_produtos', array('controle' => $controle));
                $produtos = $this->core_model->get_all('produtos', array('franquia'=>$_SESSION['franquia'], 'prod_grupo_id'=>$grupo->grupo_prod_id));

                foreach($produtos as $prod){

                    $a = array(
                        'prod_ncm' => $grupo->grupo_prod_ncm,
                        'prod_cfop'=> $grupo->grupo_prod_cfop,
                        'prod_cst_icms' => $grupo->grupo_prod_icms,
                        'prod_aliq_icms' => $grupo->grupo_prod_aliq_icms,
                        'prod_cst_ipi'   => $grupo->grupo_prod_ipi,
                        'prod_aliq_ipi'  => $grupo->grupo_prod_aliq_ipi,
                        'prod_cst_pis'   => $grupo->grupo_prod_pis,
                        'prod_aliq_pis'  => $grupo->grupo_prod_aliq_pis,
                        'prod_cst_cofins'=> $grupo->grupo_prod_cofins,
                        'prod_aliq_cofins' => $grupo->grupo_prod_aliq_cofins,
                    );

                    $this->core_model->update('produtos', $a, array('franquia'=>$_SESSION['franquia'], 'prod_id'=>$prod->prod_id));

                }

                redirect('grupoProdutos');
            } else {

                //erro de validacao
                $data = array(
                    'titulo' => 'Alterando Grupo de Produtos',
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
                        'js/modaladd.js',
                        'vendor/js/enter.js'
                    ),
                    'tab_grupo' => $this->core_model->get_by_id('grupos_produtos', array('controle' => $controle)),
                   
                );

                $data['produtos'] = $this->core_model->get_all('produtos', array('franquia'=>$_SESSION['franquia'], 'prod_grupo_id'=>$data['tab_grupo']->grupo_prod_id));

                $this->load->view('layout/cadastros/header', $data);
                $this->load->view('produtos/grupoProdutos/edit');
                $this->load->view('layout/cadastros/footer');
            }
        }
    }

    public function add() {

        $data = array(
            'titulo' => 'Alterando Grupo do Protudo',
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
                'js/modaladd.js',
                'js/prod-grupos.js',
                'vendor/js/enter.js'
            )
        );


        $this->form_validation->set_rules('grupo_prod_nome', '', 'required|max_length[30]');
        $this->form_validation->set_rules('grupo_prod_ncm', '', 'required|exact_length[8]');

        $this->form_validation->set_rules('grupo_prod_aliq_cofins', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_pis', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_ipi', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_icms', '', 'required');
        $this->form_validation->set_rules('grupo_prod_cfop', '', 'required');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'grupo_prod_ncm',
                        'grupo_prod_cfop',
                        'grupo_prod_aliq_cofins',
                        'grupo_prod_aliq_pis',
                        'grupo_prod_aliq_ipi',
                        'grupo_prod_aliq_icms',
                        'grupo_prod_icms',
                        'grupo_prod_ipi',
                        'grupo_prod_cofins',
                        'grupo_prod_pis',
                        'grupo_prod_lucro',
                        'grupo_prod_dt_cad'
                    ), $this->input->post()
            );

            $data['grupo_prod_nome'] = strtoupper($this->input->post('grupo_prod_nome'));
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['grupo_prod_dt_cad']  = date('Y/m/d H:m:s');
            
            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'grupos_produtos',array('franquia'=>$_SESSION['franquia']));

            if($ult_reg){
                $data['grupo_prod_id'] = $ult_reg->grupo_prod_id + 1;    
            } else {
                $data['grupo_prod_id'] = 1;
            }
            
            $data = html_escape($data);

            $this->core_model->insert('grupos_produtos', $data);

            redirect('grupoProdutos');
        } else {

            //erro de validacao
            $data = array(
                'titulo' => 'Alterando Grupo de Produtos',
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
                    'vendor/js/enter.js',
                    'js/modaladd.js',
                    'js/prod-grupos.js',
                ),
            );

            $this->load->view('layout/cadastros/header', $data);
            $this->load->view('produtos/grupoProdutos/add');
            $this->load->view('layout/cadastros/footer');
        }
    }
 
    public function add_ajax() {

        $this->form_validation->set_rules('grupo_prod_nome', '', 'required|max_length[30]');
        $this->form_validation->set_rules('grupo_prod_ncm', '', 'required|exact_length[8]');

        $this->form_validation->set_rules('grupo_prod_aliq_cofins', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_pis', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_ipi', '', 'required');
        $this->form_validation->set_rules('grupo_prod_aliq_icms', '', 'required');
        $this->form_validation->set_rules('grupo_prod_cfop', '', 'required');


        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'grupo_prod_ncm',
                        'grupo_prod_cfop',
                        'grupo_prod_aliq_cofins',
                        'grupo_prod_aliq_pis',
                        'grupo_prod_aliq_ipi',
                        'grupo_prod_aliq_icms',
                        'grupo_prod_icms',
                        'grupo_prod_ipi',
                        'grupo_prod_cofins',
                        'grupo_prod_pis',
                        'grupo_prod_lucro',
                        'grupo_prod_dt_cad'
                    ), $this->input->post()
            );

            $data['grupo_prod_nome'] = strtoupper($this->input->post('grupo_prod_nome'));
            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['grupo_prod_dt_cad']  = date('Y/m/d H:m:s');
            
            $ult_reg = $this->core_model->get_by_ultimoregistro('4', 'grupos_produtos',array('franquia'=>$_SESSION['franquia']));

            if($ult_reg){
                $data['grupo_prod_id'] = $ult_reg->grupo_prod_id + 1;    
            } else {
                $data['grupo_prod_id'] = 1;
            }
            
            $data = html_escape($data);

            $this->core_model->insert('grupos_produtos', $data);

            $a= [
               'tem_erro' => 'false'     
            ];
            
            echo json_encode($a);
        
        } else {

            $a= [
               'tem_erro' => 'true'     
            ];
            
            echo json_encode($a);
        
        }
    }
 
    
    public function pdf_rel_grupos(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $grupo = $this->core_model->get_all_order('grupos_produtos',array('franquia'=>$_SESSION['franquia']),'grupo_prod_nome');
            
            $file_name = 'Rel_Grupos&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio de Grupos</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="9">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</td>';
            
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="9" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                       .'<strong> RELATÓRIO DE GRUPOS - PRODUTOS</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="40%" style=" border-bottom:1px solid; font-size:11px">Descrição</td>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px">NCM</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">CFOP</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">CST-Icms</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Aliq.</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">CST-Pis</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Aliq.</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">CST-Cofins</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Aliq.</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Lucro</td>';
            $html .=    '</tr>';
            
            foreach ($grupo as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="40%" style="font-size:11px">'. $row->grupo_prod_id .'&nbsp;-&nbsp;'. $row->grupo_prod_nome .'</td>';
                        $html .=       '<td width="2%" style=" font-size:11px;">'. $row->grupo_prod_ncm.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">'. $row->grupo_prod_cfop.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">'.  $row->grupo_prod_icms.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->grupo_prod_aliq_icms, 2) .'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">'.  $row->grupo_prod_pis.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->grupo_prod_aliq_pis, 2) .'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">'.  $row->grupo_prod_cofins.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->grupo_prod_aliq_cofins, 2) .'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;  text-align:right">'. number_format($row->grupo_prod_lucro, 2) .'</td>';
                        
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }
    
    public function carregarselect(){
        
        $grupos_produtos = $this->core_model->get_fields('grupos_produtos', array('franquia' => $_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']), array('grupo_prod_id', 'grupo_prod_nome'));

        echo json_encode($grupos_produtos);
    }

}
