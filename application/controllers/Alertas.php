<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Alertas extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }
        
    }
    
    public function permissaoacesso($msg_index = NULL, $menu_index = NULL){
        
        
        
        $pathatencao = base_url('/public/img/logos/atencao.fw.png');
        
        if(!isset($msg_index) || !isset($menu_index)){
            
            $msg = "Usuário sem Permissão de Acesso a esta opção";
            $menu = "home";
        } else {
            switch ($msg_index):
                case 0: $msg = "Usuário sem Permissão de Acesso a esta opção";break;
                case 1: $msg = 'Usuário sem Permissão de Acesso a esta Opção'; break;
                case 2: $msg = 'Usuário sem Permissão para Gerar Dados com os Parametros Informados!'; break;
                case 3: $msg = 'Documento Pendente de Pagamento!'; break;
                case 4: $msg = 'Impossível Deletar Agenda com Faturamento [PAGO]!'; break;
                case 6: redirect('alertas/versuscobranca'); break; // $msg = 'Entre em contato com o Financeiro (94) 98407-3503 FLAVIO JOSE'; break;
                case 7: $msg = 'Impossivel apagar Produto. Motivo: este produto contém Lancamentos Compra/Venda';break;
            endswitch;
            
            switch ($menu_index):
                
                // retornos menu Cadastros
                case 0: $menu = "home";break;
                case 1: $menu = 'home/index_cadastros'; break;
                case 11: $menu = 'fornecedores'; break;
                case 12: $menu = 'produtos/pesq';break;
                case 2: $menu = 'home/index_cadastros'; break;
                case 21: $menu = 'pacientes'; break;
                case 3: $menu = 'home/index_cadastros'; break;
                case 30: $menu = 'procedimentos'; break;
                case 31: $menu = 'grupoprocedimentos'; break;
                case 32: $menu = 'clinicas'; break;
                case 33: $menu = 'medicos'; break;
                case 34: $menu = 'planos'; break;
                case 4: $menu = 'home/index_cadastros'; break;
                case 41: $menu = 'vendedores'; break;
                case 5: $menu = 'home/index_cadastros'; break;
                
                // retornos menu Movimentos
                case 6: $menu = 'faturaauxiliares'; break;
                case 7: $menu = 'movimentos'; break;
                
                // retornos menu Financeiro
                case 8: $menu = 'pagar'; break;
                case 81: $menu = 'fontepagadora'; break;
                case 82: $menu = 'cpr'; break;
                
                // retornos Menu Conta Corrente
                case 9: $menu = 'contacorrente'; break;
                case 91: $menu = 'contacorrente/pesq'; break;
                
                // Prontuários
                case 10: $menu = 'prontuarios'; break;
            
                // Prontuários
                case 11: $menu = 'agenda'; break;
            
            endswitch;
        };
        
        
        $html = '<html>';
        $html .=   '<head>';  
        $html .=       '<title>Alerta de Segurança</title>';  
        
        $html .= '   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />';
        $html .= '   <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet"> ';

        $html .='    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">';

        $html .=' <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>';
        $html .=' <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>';
        $html .=' <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>';
        
        
        $html .=   '</head>';  
        $html .=   '<body style="background-color:#EFEFEF">';  
                    
        $html .= ' <div class="mb-4 col-12" style="background-color:#EFEFEF; align-items: center !important; justify-content: center; text-align:center; margin-top: 10% !important">'
        .'         <div class="py-3" style="border: none">'
        .'            <img src="'.$pathatencao.'"  style="margin-top:1%"/><br><br> '  
        .'            <strong style=" font-size: x-large">'.$msg.'</strong><br> '
        .'            <a title="Voltar Menu Anterior" href="'. base_url($menu) .'" class="btn btn-sm btn-warning"><i class="fas fa-arrow-circle-left"></i>&nbsp;&nbsp;Voltar Menu Anterior</a>&nbsp;<br>'        
        .'        </div>'
        .' </div>';   

                    
        $html .= '</body>';
        $html .= '</html>';

        echo $html;
        
    }

    public function versuscobranca(){

            $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));


            $this->load->view('layout/header', $financeiro);
            $this->load->view('home/cobranca-versus');
            $this->load->view('layout/footer');



    }
    
}
