<?php

   defined('BASEPATH') OR exit('Ação não Permitida');
   
   class Usuarios extends CI_Controller {
       
       public function __construct(){
           parent::__construct();
           
           if (!$this->ion_auth->logged_in())
		{
	            $this->session->set_flashdata('info','Sua Sessão Expirou. Reconecte para Continuar...');
                    redirect('login');
		}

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

        if($this->usuario_permissoes->acessa_user != 1){
            redirect('alertas/permissaoacesso/0/0'); 
        }


       }
       
       public function index(){
           /*
            if($this->usuario_permissoes->acessa_user != '1'){
                
                redirect('alertas/permissaoacesso/0/0');
               
            }
           */
           $data = array(
               'titulo'=> 'Usuários Cadastrados',
               'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
               
               'styles'=> array(
                 'vendor/datatables/dataTables.bootstrap4.min.css',
                  'vendor/datatables/dataTables.bootstrap4.css'   
               ),
               
               'scripts'=> array(
                   'vendor/datatables/jquery.dataTables.min.js',
                   'vendor/datatables/dataTables.bootstrap4.min.js',
                   'vendor/datatables/app.js',
                   'js/demo/datatables-demo.js',
                   'js/usuarios.js'

               ),
             
               'usuarios'=> $this->core_model->get_all('users',array('franquia'=>$_SESSION['franquia'])),  
               
           );
           
           
           $this->load->view('layout/cadastros/header', $data);
           $this->load->view('usuarios/index');
           $this->load->view('layout/cadastros/footer');
       }

       public function permissoes($usuario_id = NULL){
    
        if(isset($_POST['acessa_user'])){$acessa_user = 1;} else {$acessa_user = 0;}
        if(isset($_POST['acessa_guias'])){$acessa_guias = 1;} else {$acessa_guias = 0;}
        if(isset($_POST['acessa_faturas'])){$acessa_faturas = 1;} else {$acessa_faturas = 0;}
        if(isset($_POST['preco_altera'])){$preco_altera = 1;} else {$preco_altera = 0;}
        if(isset($_POST['acessa_filial'])){$acessa_filial = 1;} else {$acessa_filial = 0;}
        if(isset($_POST['apaga_venda'])){$apaga_venda = 1;} else {$apaga_venda = 0;}
        if(isset($_POST['venda_imp_pedido'])){$venda_imp_pedido = 1;} else {$venda_imp_pedido = 0;}
        if(isset($_POST['venda_imp_contrato'])){$venda_imp_contrato = 1;} else {$venda_imp_contrato = 0;}
        if(isset($_POST['venda_imp_guias'])){$venda_imp_guias = 1;} else {$venda_imp_guias = 0;}
        if(isset($_POST['venda_pgto_add'])){$venda_pgto_add = 1;} else {$venda_pgto_add = 0;}
        if(isset($_POST['venda_pgto_edit'])){$venda_pgto_edit = 1;} else {$venda_pgto_edit = 0;}
        if(isset($_POST['venda_edit_vendedor'])){$venda_edit_vendedor = 1;} else {$venda_edit_vendedor = 0;}
        
        // Fornecedores
        if(isset($_POST['fornecedor_index'])){$fornecedor_index = 1;} else {$fornecedor_index = 0;}
        if(isset($_POST['fornecedor_add'])){$fornecedor_add = 1;} else {$fornecedor_add = 0;}
        if(isset($_POST['fornecedor_edit'])){$fornecedor_edit = 1;} else {$fornecedor_edit = 0;}
        if(isset($_POST['fornecedor_del'])){$fornecedor_del = 1;} else {$fornecedor_del = 0;}
        if(isset($_POST['fornecedor_rel'])){$fornecedor_rel = 1;} else {$fornecedor_rel = 0;}
       
        // Associados
        if(isset($_POST['associados_index'])){$associados_index = 1;} else {$associados_index = 0;}
        if(isset($_POST['associados_add'])){$associados_add = 1;} else {$associados_add = 0;}
        if(isset($_POST['associados_edit'])){$associados_edit = 1;} else {$associados_edit = 0;}
        if(isset($_POST['associados_del'])){$associados_del = 1;} else {$associados_del = 0;}
        if(isset($_POST['associados_rel'])){$associados_rel = 1;} else {$associados_rel = 0;}
        
        // Prontuarios
        if(isset($_POST['prontuario_index'])){$prontuario_index = 1;} else {$prontuario_index = 0;}
        if(isset($_POST['prontuario_add'])){$prontuario_add = 1;} else {$prontuario_add = 0;}
        if(isset($_POST['prontuario_imp'])){$prontuario_imp = 1;} else {$prontuario_imp = 0;}
        if(isset($_POST['prontuario_del'])){$prontuario_del = 1;} else {$prontuario_del = 0;}
        if(isset($_POST['prontuario_edit'])){$prontuario_edit = 1;} else {$prontuario_edit = 0;}
        
        // Especialidades
        if(isset($_POST['especialidade_index'])){$especialidade_index = 1;} else {$especialidade_index = 0;}
        if(isset($_POST['especialidade_add'])){$especialidade_add = 1;} else {$especialidade_add = 0;}
        if(isset($_POST['especialidade_del'])){$especialidade_del = 1;} else {$especialidade_del = 0;}
        if(isset($_POST['especialidade_edit'])){$especialidade_edit = 1;} else {$especialidade_edit = 0;}
        
        
        
        // Vendedores
        if(isset($_POST['vendedores_index'])){$vendedores_index = 1;} else {$vendedores_index = 0;}
        if(isset($_POST['vendedores_add'])){$vendedores_add = 1;} else {$vendedores_add = 0;}
        if(isset($_POST['vendedores_edit'])){$vendedores_edit = 1;} else {$vendedores_edit = 0;}
        if(isset($_POST['vendedores_del'])){$vendedores_del = 1;} else {$vendedores_del = 0;}
        if(isset($_POST['vendedores_rel'])){$vendedores_rel = 1;} else {$vendedores_rel = 0;}
        
        // Classificação de Procedimentos
        if(isset($_POST['proc_classe_index'])){$proc_classe_index = 1;} else {$proc_classe_index = 0;}
        if(isset($_POST['proc_classe_add'])){$proc_classe_add = 1;} else {$proc_classe_add = 0;}
        if(isset($_POST['proc_classe_edit'])){$proc_classe_edit = 1;} else {$proc_classe_edit = 0;}
        if(isset($_POST['proc_classe_del'])){$proc_classe_del = 1;} else {$proc_classe_del = 0;}
        if(isset($_POST['proc_classe_rel'])){$proc_classe_rel = 1;} else {$proc_classe_rel = 0;}

        // Procedimentos
        if(isset($_POST['procedimento_index'])){$procedimento_index = 1;} else {$procedimento_index = 0;}
        if(isset($_POST['procedimento_add'])){$procedimento_add = 1;} else {$procedimento_add = 0;}
        if(isset($_POST['procedimento_edit'])){$procedimento_edit = 1;} else {$procedimento_edit = 0;}
        if(isset($_POST['procedimento_del'])){$procedimento_del = 1;} else {$procedimento_del = 0;}
        if(isset($_POST['procedimento_rel'])){$procedimento_rel = 1;} else {$procedimento_rel = 0;}
        
        // relacionar procedimentos Rede Médica x/x
        if(isset($_POST['proc_clinica'])){
            $proc_clinica = 1;
        } else {
            $proc_clinica = 0;
        }
        
        // Rede Médica
        if(isset($_POST['redemedica_index'])){
            $redemedica_index = 1;
        } else {
            $redemedica_index = 0;
        }
        if(isset($_POST['redemedica_add'])){
            $redemedica_add = 1;
        } else {
            $redemedica_add = 0;
        }
        if(isset($_POST['redemedica_edit'])){
            $redemedica_edit = 1;
        } else {
            $redemedica_edit = 0;
        }
        if(isset($_POST['redemedica_del'])){
            $redemedica_del = 1;
        } else {
            $redemedica_del = 0;
        }
        if(isset($_POST['redemedica_rel'])){
            $redemedica_rel = 1;
        } else {
            $redemedica_rel = 0;
        }
       
        // Permissoes Medicos
        if(isset($_POST['medico_index'])){$medico_index = 1;} else {$medico_index = 0;}
        if(isset($_POST['medico_add'])){$medico_add = 1;} else {$medico_add = 0;}
        if(isset($_POST['medico_edit'])){$medico_edit = 1;} else {$medico_edit = 0;}
        if(isset($_POST['medico_del'])){$medico_del = 1;} else {$medico_del = 0;}
        if(isset($_POST['medico_rel'])){$medico_rel = 1;} else {$medico_rel = 0;}
        if(isset($_POST['medico_comissao'])){$medico_comissao = 1;} else {$medico_comissao = 0;}
        
        // Permissoes Planos Assistencial
        if(isset($_POST['plano_proc_index'])){
            $plano_proc_index = 1;
        } else {
            $plano_proc_index = 0;
        }
        if(isset($_POST['plano_proc_add'])){
            $plano_proc_add = 1;
        } else {
            $plano_proc_add = 0;
        }
        if(isset($_POST['plano_proc_edit'])){
            $plano_proc_edit = 1;
        } else {
            $plano_proc_edit = 0;
        }
        if(isset($_POST['plano_proc_del'])){
            $plano_proc_del = 1;
        } else {
            $plano_proc_del = 0;
        }
        if(isset($_POST['plano_proc_rel'])){
            $plano_proc_rel = 1;
        } else {
            $plano_proc_rel = 0;
        }

        // permissoes tabelas auxiliares faturamento
        if(isset($_POST['acessa_tp_operacao'])){
            $acessa_tp_operacao = 1;
        } else {
            $acessa_tp_operacao = 0;
        }
        if(isset($_POST['acessa_status_pedido'])){
            $acessa_status_pedido = 1;
        } else {
            $acessa_status_pedido = 0;
        }
        if(isset($_POST['acessa_canal_vendas'])){
            $acessa_canal_vendas = 1;
        } else {
            $acessa_canal_vendas = 0;
        }

        //permissoes de vendas/pedidos
        if(isset($_POST['venda_edit'])){$venda_edit = 1;} else {$venda_edit = 0;}
        if(isset($_POST['venda_edit_vendedor'])){$venda_edit_vendedor = 1;} else {$venda_edit_vendedor = 0;}

        // permissoes relatório de Vendas
        if(isset($_POST['venda_rel'])){$venda_rel = 1;} else {$venda_rel = 0;};
        if(isset($_POST['venda_rel_periodo'])){$venda_rel_periodo = 1;} else {$venda_rel_periodo = 0;}
        if(isset($_POST['venda_rel_vendedor'])){$venda_rel_vendedor = 1;} else {$venda_rel_vendedor = 0;}
        if(isset($_POST['venda_rel_split'])){$venda_rel_split = 1;} else {$venda_rel_split = 0;}
        
        // permissoes Fonte Pagadora
        if(isset($_POST['pagar_fonte_index'])){$pagar_fonte_index = 1;} else {$pagar_fonte_index = 0;};
        if(isset($_POST['pagar_fonte_add'])){$pagar_fonte_add = 1;} else {$pagar_fonte_add = 0;};
        if(isset($_POST['pagar_fonte_edit'])){$pagar_fonte_edit = 1;} else {$pagar_fonte_edit = 0;}
        if(isset($_POST['pagar_fonte_del'])){$pagar_fonte_del = 1;} else {$pagar_fonte_del = 0;}
        if(isset($_POST['pagar_fonte_rel'])){$pagar_fonte_rel = 1;} else {$pagar_fonte_rel = 0;}
        
        // permissoes Faturas Clinicas
        if(isset($_POST['pagar_fatura_index'])){$pagar_fatura_index = 1;} else {$pagar_fatura_index = 0;};
        if(isset($_POST['pagar_fatura_rel'])){$pagar_fatura_rel = 1;} else {$pagar_fatura_rel = 0;}
    
        // permissoes Contas a Pagar
        if(isset($_POST['pagar_add'])){$pagar_add = 1;} else {$pagar_add = 0;}
        if(isset($_POST['pagar_edit'])){$pagar_edit = 1;} else {$pagar_edit = 0;}
        if(isset($_POST['pagar_del'])){$pagar_del = 1;} else {$pagar_del = 0;}
        if(isset($_POST['pagar_rel'])){$pagar_rel = 1;} else {$pagar_rel = 0;}
        if(isset($_POST['pagar_index'])){$pagar_index = 1;} else {$pagar_index = 0;}
        if(isset($_POST['pagar_baixar'])){$pagar_baixar = 1;} else {$pagar_baixar = 0;}
        
        // permissoes Contas a Pagar
        if(isset($_POST['cta_corrente_index'])){$cta_corrente_index = 1;} else {$cta_corrente_index = 0;}
        if(isset($_POST['cta_corrente_add'])){$cta_corrente_add = 1;} else {$cta_corrente_add = 0;}
        if(isset($_POST['cta_corrente_edit'])){$cta_corrente_edit = 1;} else {$cta_corrente_edit = 0;}
        if(isset($_POST['cta_corrente_del'])){$cta_corrente_del = 1;} else {$cta_corrente_del = 0;}
        if(isset($_POST['cta_corrente_rel'])){$cta_corrente_rel = 1;} else {$cta_corrente_rel = 0;}
        if(isset($_POST['cta_corrente_extrato'])){$cta_corrente_extrato = 1;} else {$cta_corrente_extrato = 0;}
        if(isset($_POST['cta_corrente_lancar'])){$cta_corrente_lancar = 1;} else {$cta_corrente_lancar = 0;}
        if(isset($_POST['cta_corrente_transf'])){$cta_corrente_transf = 1;} else {$cta_corrente_transf = 0;}
        
        // permissoes Caixa
        if(isset($_POST['ccx_lancar_despesas'])){$ccx_lancar_despesas = 1;} else {$ccx_lancar_despesas = 0;}
        if(isset($_POST['ccx_lcto_desp_outro_vendedor'])){$ccx_lcto_desp_outro_vendedor = 1;} else {$ccx_lcto_desp_outro_vendedor = 0;}
        
        
        $arr = [
            'acessa_user'    => $acessa_user,
            'acessa_guias'   => $acessa_guias,
            'preco_altera'   => $preco_altera,
            'acessa_filial'  => $acessa_filial,
            
            'acessa_faturas' => $acessa_faturas,
            'apaga_venda'    => $apaga_venda,
            'venda_edit'     => $venda_edit,
            'venda_imp_pedido'   => $venda_imp_pedido,
            'venda_imp_contrato' => $venda_imp_contrato,
            'venda_imp_guias'    => $venda_imp_guias,
            'venda_pgto_add'     => $venda_pgto_add,
            'venda_pgto_edit'    => $venda_pgto_edit,
            'venda_edit_vendedor'    => $venda_edit_vendedor,

            'fornecedor_index' => $fornecedor_index,
            'fornecedor_add'   => $fornecedor_add,
            'fornecedor_edit'  => $fornecedor_edit,
            'fornecedor_del'   => $fornecedor_del,
            'fornecedor_rel'   => $fornecedor_rel,
            
            'associados_index' => $associados_index,
            'associados_add'   => $associados_add,
            'associados_edit'  => $associados_edit,
            'associados_del'   => $associados_del,
            'associados_rel'   => $associados_rel,
            
            'prontuario_index' => $prontuario_index,
            'prontuario_add' => $prontuario_add,
            'prontuario_imp' => $prontuario_imp,
            'prontuario_del' => $prontuario_del,
            'prontuario_edit' => $prontuario_edit,
            
            'especialidade_index' => $especialidade_index,
            'especialidade_add' => $especialidade_add,
            'especialidade_del' => $especialidade_del,
            'especialidade_edit' => $especialidade_edit,
            
            'vendedores_index' => $vendedores_index,
            'vendedores_add'   => $vendedores_add,
            'vendedores_edit'  => $vendedores_edit,
            'vendedores_del'   => $vendedores_del,
            'vendedores_rel'   => $vendedores_rel,
            
            'procedimento_index' => $procedimento_index,
            'procedimento_add'   => $procedimento_add,
            'procedimento_edit'  => $procedimento_edit,
            'procedimento_del'   => $procedimento_del,
            'procedimento_rel'   => $procedimento_rel,
            
            'proc_classe_index' => $proc_classe_index,
            'proc_classe_add'   => $proc_classe_add,
            'proc_classe_edit'  => $proc_classe_edit,
            'proc_classe_del'   => $proc_classe_del,
            'proc_classe_rel'   => $proc_classe_rel,
            
            'proc_clinica'     => $proc_clinica,
            
            'redemedica_index' => $redemedica_index,
            'redemedica_add'   => $redemedica_add,
            'redemedica_edit'  => $redemedica_edit,
            'redemedica_del'   => $redemedica_del,
            'redemedica_rel'   => $redemedica_rel,
            
            'medico_index' => $medico_index,
            'medico_add'   => $medico_add,
            'medico_edit'  => $medico_edit,
            'medico_del'   => $medico_del,
            'medico_rel'   => $medico_rel,
            'medico_comissao'   => $medico_comissao,
            
            'plano_proc_index' => $plano_proc_index,
            'plano_proc_add'   => $plano_proc_add,
            'plano_proc_edit'  => $plano_proc_edit,
            'plano_proc_del'   => $plano_proc_del,
            'plano_proc_rel'   => $plano_proc_rel,
            
            'acessa_tp_operacao'   => $acessa_tp_operacao,
            'acessa_status_pedido' => $acessa_status_pedido,
            'acessa_canal_vendas'  => $acessa_canal_vendas,
            
            'venda_rel'   => $venda_rel,
            'venda_rel_periodo' => $venda_rel_periodo,
            'venda_rel_vendedor'  => $venda_rel_vendedor,
            'venda_rel_split'  => $venda_rel_split,
                
            'pagar_fonte_index' => $pagar_fonte_index,
            'pagar_fonte_add'   => $pagar_fonte_add,
            'pagar_fonte_edit'  => $pagar_fonte_edit,
            'pagar_fonte_del'   => $pagar_fonte_del,
            'pagar_fonte_rel'   => $pagar_fonte_rel,
                
            'pagar_fatura_index' => $pagar_fatura_index,
            'pagar_fatura_rel'   => $pagar_fatura_rel,
            
            'pagar_index'   => $pagar_index,
            'pagar_add'   => $pagar_add,
            'pagar_edit'   => $pagar_edit,
            'pagar_del'   => $pagar_del,
            'pagar_rel'   => $pagar_rel,
            'pagar_baixar' => $pagar_baixar,
            
            'cta_corrente_index' =>  $cta_corrente_index,
            'cta_corrente_add'   =>  $cta_corrente_add,
            'cta_corrente_edit'   =>  $cta_corrente_edit,
            'cta_corrente_del'    =>  $cta_corrente_del,
            'cta_corrente_rel'    =>   $cta_corrente_rel,
            'cta_corrente_extrato' => $cta_corrente_extrato,
            'cta_corrente_lancar'  => $cta_corrente_lancar,
            'cta_corrente_transf'  => $cta_corrente_transf,
            
            'ccx_lancar_despesas' => $ccx_lancar_despesas,
            'ccx_lcto_desp_outro_vendedor' => $ccx_lcto_desp_outro_vendedor,
                
        ];
        
        $arr = html_escape($arr);
        
        if($this->core_model->get_by_id('users_permissoes',array('id'=>$usuario_id))){
        
           $this->core_model->update('users_permissoes', $arr, array('id' => $usuario_id));

        } else {
             
            $usuario_logado = $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id')));
            
            $arr['franquia']       = $usuario_logado->franquia;
            $arr['id']             = $usuario_id;
            $arr['filial']         = 1;
            
            $this->core_model->insert('users_permissoes', $arr);

        }
        redirect('usuarios');
        
    }
    
    public function permissoes_get(){
      
         $usuario_id = $this->input->post('usuario_id');
        
         if(!$this->input->is_ajax_request()){
           exit('Ação Não Permitida');
         } else {
             
             if($this->core_model->get_by_id('users_permissoes',array('id'=>$usuario_id))){
             
                 $permissao = $this->core_model->get_by_id('users_permissoes',array('id'=>$usuario_id));
                 echo json_encode($permissao);

             } else {

                $usuario_logado = $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id')));

                $arr['franquia'] = $usuario_logado->franquia;
                $arr['id'] = $usuario_id;
                $arr['filial'] = 1;
                $arr['preco_altera'] = 0;
                $arr['acessa_filial'] = 0;
                $arr['apaga_venda'] = 0;

                 echo json_encode($arr);

            }

         }
    }
       
    public function add(){
           
               $data = array(
                   'titulo'=> 'Cadastrando Usuário',
                   'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
               );
             
               $this->load->view('layout/header', $data);
               $this->load->view('usuarios/add');
               $this->load->view('layout/footer');


             
               
    }

    public function gravarUser(){


        $this->form_validation->set_rules('first_name','campo nome','trim|required');
        $this->form_validation->set_rules('last_name','','trim|required');
        $this->form_validation->set_rules('email', '', 'trim|required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('username','','trim|required|is_unique[users.username]');
        $this->form_validation->set_rules('password','','trim|required|min_length[5]|max_length[50]');
        $this->form_validation->set_rules('confirm_password','','matches[password]');
        
        if($this->form_validation->run()){
         
             $username = $this->security->xss_clean($this->input->post('username'));
             $password = $this->security->xss_clean($this->input->post('password'));
             $email = $this->security->xss_clean($this->input->post('email'));
             $additional_data = array(
                                     'username' => $this->input->post('username'),
                                     'first_name' => $this->input->post('first_name'),
                                     'last_name' => $this->input->post('last_name'),
                                     'active' => $this->input->post('active'),
                                     'franquia' => strtoupper($this->input->post('franquia'))
                                     );
             $group = array($this->input->post('perfil_usuario'));
             
             $additional_data = $this->security->xss_clean($additional_data);
             $group = $this->security->xss_clean($group);
             
             if($this->ion_auth->register($username, $password, $email, $additional_data, $group)){
                 $this->session->set_flashdata('sucesso','Usuario Cadastrado com sucesso');
             } else {
                 $this->session->set_flashdata('error','Erro ao Cadastrar Usuário');
             }        
             
             redirect('usuarios');
             
        }



    }
       
       public function del($usuario_id = NULL){
    
           if(!$usuario_id || !$this->ion_auth->user($usuario_id)->row()){
               $this->session->set_flashdata('error','Usuário inexistente!');
               redirect('usuarios');
           }

           if($this->ion_auth->is_admin($usuario_id)){
               $this->session->set_flashdata('error','Sem permissão para excluir usuairo com perfil de Administrador!');
               redirect('usuarios');
           }
           
           if($this->ion_auth->delete_user($usuario_id)){
               $this->session->set_flashdata('Usuario Removido com sucesso!');
               redirect('usuarios');
           } else {
               $this->session->set_flashdata('Usuário não encontrado!');
               redirect('usuarios');
           }
       
       } 

       public function edit($usuario_id = NULL){
           
           if(!$usuario_id || !$this->ion_auth->user($usuario_id)->row()){
               $this->session->set_flashdata('error','Usuário Não Encontrado');
               redirect('usuarios');
           } else {
               
               $this->form_validation->set_rules('first_name','campo nome','trim|required');
               $this->form_validation->set_rules('last_name','','trim|required');
               $this->form_validation->set_rules('email', '', 'trim|required|valid_email|callback_email_check');
               $this->form_validation->set_rules('username','','trim|required|callback_username_check');
               $this->form_validation->set_rules('password','','min_length[5]|max_length[50]');
               $this->form_validation->set_rules('confirm_password','','matches[password]');
               $this->form_validation->set_rules('franquia','','trim|required');
               
               if($this->form_validation->run()){
                   
                   $data = elements(
                           
                           array(
                               'first_name',
                               'last_name',
                               'franquia',
                               'username',
                               'active',
                               'password'                             
                               
                            ), $this->input->post()
                    );
                   
                    $data = $this->security->xss_clean($data);
                           
                    /* Verifica se foi informado a senha*/ 
                    $password = $this->input->post('password');
                    if(!$password){
                        unset($data['password']);
                    }

                          
//                           echo '<pre>';
//                           print_r($data);
//                           exit();

                    if($this->ion_auth->update($usuario_id, $data)){
                        $perfil_usuario_db   = $this->ion_auth->get_users_groups($usuario_id)->row();  
                        $perfil_usuario_post = $this->input->post('perfil_usuario');
                           
//                      /* se for diferente atualiza o grupo*/
                        if($perfil_usuario_post != $perfil_usuario_db->id){
                            $this->ion_auth->remove_from_group($perfil_usuario_db->id,$usuario_id);
                            $this->ion_auth->add_to_group($perfil_usuario_post,$usuario_id);                                    }
                           
                            $this->session->set_flashdata('sucesso','Registro atualizado com sucesso');

                        } else {

                               $this->session->set_flashdata('error','Erro ao atualizar dados');

                        }        
                           
                           redirect('usuarios');
               } else {
                    $data = array(
                        'titulo'=> 'Alterando Usuário',
                        'usuario'=>  $this->ion_auth->user($usuario_id)->row(),
                        'perfil_usuario'=>  $this->ion_auth->get_users_groups($usuario_id)->row(),
                        'usuario_logado'=> $this->core_model->get_by_id('users', array('users.id'=>$this->session->userdata('user_id'))),
                    );

                    $this->load->view('layout/header', $data);
                    $this->load->view('usuarios/edit');
                    $this->load->view('layout/footer');

               }
                 
           }
           
       }
       
       public function email_check($email){
           $usuario_id = $this->input->post('usuario_id');
           if($this->core_model->get_by_id('users',array('email' => $email,'id !='=>$usuario_id))){
               $this->form_validation->set_message('email_check','Esse email ja existe');
               return FALSE;
               
           } else {
               
             return TRUE;  
           }
       }
       
       public function username_check($username){
           $usuario_id = $this->input->post('usuario_id');
           if($this->core_model->get_by_id('users',array('username'=>$username,'id !='=>$usuario_id))){
               $this->form_validation->set_message('username_check','Esse usuario ja existe');
               return false;
               
           } else {
               
             return true;  
           }
       }
       
   }

    
    
    
