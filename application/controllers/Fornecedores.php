<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Fornecedores extends CI_Controller {

    private $usuario_permissoes;

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');
            redirect('login');
        };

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

        if($this->usuario_permissoes->fornecedor_index != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


    }

    public function index() {

        if($this->usuario_permissoes->fornecedor_index != '1'){
                
            redirect('alertas/permissaoacesso/0/0');
           
       }

        $data = array(
            'titulo' => 'Fornecedores Cadastrados',
            'usuario_logado' => $this->core_model->get_by_id('users', array('users.id' => $this->session->userdata('user_id'))),
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/fornecedor/modal-add.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'vendor/js/enter.js',
                'js/demo/datatables-demo.js',
                'js/fornecedor/fornecedor.js',
                'js/endereco.js',
                'js/buscacnpj.js',
            ),
        );
        

        $data['tab_fornecedor'] = $this->core_model->get_all('fornecedores',array('franquia'=>$data['usuario_logado']->franquia));


        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('fornecedores/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function grava_fornecedor() {

        $this->form_validation->set_rules('fornecedor_razao', '', 'required|max_length[200]');
        $this->form_validation->set_rules('fornecedor_nome_fantasia', '', 'required|max_length[145]');
       
        if ($this->form_validation->run()) {

            $data = elements(
                    array(
                        'fornecedor_ie',
                        'fornecedor_email',
                        'fornecedor_cep',
                        'fornecedor_ccidade',
                        'fornecedor_ativo',
                        'fornecedor_obs'
                    ), $this->input->post()
            );

         

            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['fornecedor_cnpj']  = preg_replace('/[^0-9]/', '', $this->input->post('fornecedor_cnpj'));
            $data['fornecedor_razao'] = $this->input->post('fornecedor_razao');
            $data['fornecedor_nome_fantasia'] = $this->input->post('fornecedor_nome_fantasia');
            $data['fornecedor_cidade'] = $this->input->post('fornecedor_cidade');
            $data['fornecedor_endereco'] = $this->input->post('fornecedor_endereco');
            $data['fornecedor_bairro'] = $this->input->post('fornecedor_bairro');
            $data['fornecedor_contato'] = $this->input->post('fornecedor_contato');
            $data['fornecedor_estado'] = strtoupper($this->input->post('fornecedor_estado'));
            $data['fornecedor_telefone'] = substr($this->input->post('fornecedor_telefone'), 0, 20);
            $data['fornecedor_celular'] = substr($this->input->post('fornecedor_celular'), 0, 20);



            
            if($this->input->post('tipo_mov') == 1){ // Adicionar Fornecedor

                $data['fornecedor_data_cadastro']  = date('Y/m/d H:m:s');

                $ult_reg = $this->core_model->get_by_ultimoregistro('3', 'fornecedores', array('franquia'=>$_SESSION['franquia']));
    
                if($ult_reg){
                   $data['fornecedor_id'] = $ult_reg->fornecedor_id + 1;
                } else {
                   $data['fornecedor_id'] = 1;
                }
                
                $data = html_escape($data);

                $existeFornecedor = $this->core_model->get_by_id('fornecedores', array(
                    'franquia' => $_SESSION['franquia'],
                    'fornecedor_cnpj' => preg_replace('/[^0-9]/', '', $this->input->post('fornecedor_cnpj'))
                ));

                if($existeFornecedor == ''){

                    $this->core_model->insert('fornecedores', $data);

                }

    
                
            } else if($this->input->post('tipo_mov') == 2){ // Altera Fornecedor

                $data['fornecedor_data_alteracao']  = date('Y/m/d H:m:s');

                $data = html_escape($data);

                $this->core_model->update('fornecedores', $data, array('controle' => $this->input->post('controle')));

            }

            redirect('fornecedores');
        }
    }

   

    public function del($fornecedor_controle = NULL) {
        if (!$fornecedor_controle || !$this->core_model->get_by_id('fornecedores', array('controle' => $fornecedor_controle))) {
            $this->session->set_flashdata('error', 'Fornecedor não localizado');
            redirect('fornecedores');
        } else {

            if($this->usuario_permissoes->fornecedor_del != '1'){
                redirect('alertas/permissaoacesso/0/0');
            }

            $this->core_model->delete('fornecedores', array('controle' => $fornecedor_controle));
            redirect('fornecedores');
        }
    }

    public function check_email($fornecedor_email) {

        $controle = $this->input->post('controle');

        if ($this->core_model->get_by_id('fornecedor', array('controle' => $controle))) {
            $this->form_validation->set_message('check_email', 'Esse Email ja existe!');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function check_telefone($cliente_fone) {

        $cliente_id = $this->input->post('cliente_id');

        if ($this->core_model->get_by_id('clientes', array('cliente_fone' => $cliente_fone, 'cliente_id !=' => $cliente_id))) {
            $this->form_validation->set_message('check_telefone', 'Esse Telefone ja existe!');
            return FALSE;
        } else {
            return TRUE;
        }
    }
    
    public function pdf_rel_fornecedores(){
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia']));
            
            $fornecedores = $this->core_model->get_all_order('fornecedores',array('franquia'=>$_SESSION['franquia']),'fornecedor_razao');
            
            $file_name = 'Rel_Fornecedor&nbsp;_'.$_SESSION['franquia'].'_'.$_SESSION['idFilial'];
            
            $html = '<html>';
            $html .=   '<head>';  
            $html .=       '<title>Relatorio Fornecedores</title>';  
            $html .=   '</head>';  
            $html .=   '<body>';  

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="6">'
                                  .' <strong>' . $filial->filial_razao_social .'</strong><br/>'
                                  .' CNPJ : &nbsp;'. $filial->filial_cnpj .'&nbsp;&nbsp; IE: '. $filial->filial_ie .'&nbsp;&nbsp; Fone: '. $filial->filial_telefone_movel .'&nbsp;/'.$filial->filial_telefone_fixo.'<br/>'
                                  .' End  : &nbsp;'. $filial->filial_endereco.'&nbsp;&nbsp; - Bairro:&nbsp; '.$filial->filial_bairro.'&nbsp; -&nbsp; Cidade: '.$filial->filial_cidade.'/'.$filial->filial_estado.'<br/>'
                                  .'</td>';
            
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="border-bottom:2px solid; text-align:Center; font-size:12px"> '
                                       .'<strong> RELATÓRIO DE FORNECEDORES</strong><br/>'
                                   .'</td>';

            $html .=            '</tr>';

            
            
            // cabeçalho da vendas
            $html .=    '<tr>';
            $html .=       '<td width="40%" style=" border-bottom:1px solid; font-size:11px">Nome Razão</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Cnpj</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px">Nome Fantasia</td>';
            $html .=       '<td width="5%" style=" border-bottom:1px solid; font-size:11px">Cidade</td>';
            $html .=       '<td width="2%" style=" border-bottom:1px solid; font-size:11px;">Estado</td>';
            $html .=       '<td width="10%" style=" border-bottom:1px solid; font-size:11px;">Fone</td>';
            $html .=    '</tr>';
            
            foreach ($fornecedores as $row){
            
                        // dados do relatório
                        $html .=    '<tr>';
                        $html .=       '<td width="40%" style="font-size:11px">'. $row->fornecedor_id .'&nbsp;-&nbsp;'. $row->fornecedor_razao .'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px;">'. $row->fornecedor_cnpj.'</td>';
                        $html .=       '<td width="10%" style=" font-size:11px">'.  $row->fornecedor_nome_fantasia.'</td>';
                        $html .=       '<td width="5%" style=" font-size:11px">'.  $row->fornecedor_cidade.'</td>';
                        $html .=       '<td width="2%" style=" font-size:11px; width:2% !important">'.  $row->fornecedor_estado.'</td>';
                        $html .=       '<td width="10%" style=" font-size:11px">'.  $row->fornecedor_telefone.'/'.$row->fornecedor_celular.'</td>';
                        $html .=    '</tr>';
                        
            }
            
            $html .= '</table>';
            
            $html .= '</body>';
            $html .= '</html>';
            
            $this->pdf->createPDF($html, $file_name, false);
            
    }

    public function get_fornecedor_edit($controle = NULL){
        
       
            if($controle != ''){
                
                $qry = $this->core_model->get_by_id('fornecedores',array('franquia'=>$_SESSION['franquia'],'controle'=>$controle));
                
                echo json_encode($qry);
                
            }
            
        
    }
    
   
            
    
    /* Verificando se o RG JA EXITE */

    public function check_rg_ie($fornecedor_ie) {

        $fornecedor_id = $this->input->post('fornecedor_id');


        if ($this->core_model->get_by_id('fornecedores', array('fornecedor_ie' => $fornecedor_ie, 'fornecedor_id !=' => $fornecedor_id))) {
            $this->form_validation->set_message('check_rg_ie', 'Esse Documento ja existe!');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function valida_cnpj($cnpj) {

        // Verifica se um número foi informado
        if (empty($cnpj)) {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;
        }

        // Elimina possivel mascara
        $cnpj = preg_replace("/[^0-9]/", "", $cnpj);
        $cnpj = str_pad($cnpj, 14, '0', STR_PAD_LEFT);

        // Verifica se o numero de digitos informados é igual a 11 
        if (strlen($cnpj) != 14) {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;
        }

        // Verifica se nenhuma das sequências invalidas abaixo 
        // foi digitada. Caso afirmativo, retorna falso
        else if ($cnpj == '00000000000000' ||
                $cnpj == '11111111111111' ||
                $cnpj == '22222222222222' ||
                $cnpj == '33333333333333' ||
                $cnpj == '44444444444444' ||
                $cnpj == '55555555555555' ||
                $cnpj == '66666666666666' ||
                $cnpj == '77777777777777' ||
                $cnpj == '88888888888888' ||
                $cnpj == '99999999999999') {
            $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
            return false;

            // Calcula os digitos verificadores para verificar se o
            // CPF é válido
        } else {

            $j = 5;
            $k = 6;
            $soma1 = "";
            $soma2 = "";

            for ($i = 0; $i < 13; $i++) {

                $j = $j == 1 ? 9 : $j;
                $k = $k == 1 ? 9 : $k;

                //$soma2 += ($cnpj{$i} * $k);
                //$soma2 = intval($soma2) + ($cnpj{$i} * $k); //Para PHP com versão < 7.4
                $soma2 = intval($soma2) + ($cnpj[$i] * $k); //Para PHP com versão > 7.4

                if ($i < 12) {
                    //$soma1 = intval($soma1) + ($cnpj{$i} * $j); //Para PHP com versão < 7.4
                    $soma1 = intval($soma1) + ($cnpj[$i] * $j); //Para PHP com versão > 7.4
                }

                $k--;
                $j--;
            }

            $digito1 = $soma1 % 11 < 2 ? 0 : 11 - $soma1 % 11;
            $digito2 = $soma2 % 11 < 2 ? 0 : 11 - $soma2 % 11;

            if (!($cnpj[12] == $digito1) and ( $cnpj[13] == $digito2)) {
                $this->form_validation->set_message('valida_cnpj', 'Por favor digite um CNPJ válido');
                return false;
            } else {
                return true;
            }
        }
    }

    public function valida_cpf($cpf) {

        if ($this->input->post('cliente_id')) {

            $cliente_id = $this->input->post('cliente_id');

            if ($this->core_model->get_by_id('clientes', array('cliente_id !=' => $cliente_id, 'cliente_cpf_cnpj' => $cpf))) {
                $this->form_validation->set_message('valida_cpf', 'Este CPF já existe');
                return FALSE;
            }
        }

        $cpf = str_pad(preg_replace('/[^0-9]/', '', $cpf), 11, '0', STR_PAD_LEFT);
        // Verifica se nenhuma das sequências abaixo foi digitada, caso seja, retorna falso
        if (strlen($cpf) != 11 || $cpf == '00000000000' || $cpf == '11111111111' || $cpf == '22222222222' || $cpf == '33333333333' || $cpf == '44444444444' || $cpf == '55555555555' || $cpf == '66666666666' || $cpf == '77777777777' || $cpf == '88888888888' || $cpf == '99999999999') {

            $this->form_validation->set_message('valida_cpf', 'Por favor digite um CPF válido');
            return FALSE;
        } else {
            // Calcula os números para verificar se o CPF é verdadeiro
            for ($t = 9; $t < 11; $t++) {
                for ($d = 0, $c = 0; $c < $t; $c++) {
                    //$d += $cpf{$c} * (($t + 1) - $c); // Para PHP com versão < 7.4
                    $d += $cpf[$c] * (($t + 1) - $c); // Para PHP com versão < 7.4
                }
                $d = ((10 * $d) % 11) % 10;
                if ($cpf[$c] != $d) {
                    $this->form_validation->set_message('valida_cpf', 'Por favor digite um CPF válido');
                    return FALSE;
                }
            }
            return TRUE;
        }
    }

}
