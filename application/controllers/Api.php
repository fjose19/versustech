<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Api extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('vendas_model');

        date_default_timezone_set('America/Sao_Paulo');

    }
    
    private function sanitize($val)
    {
        return is_string($val) ? trim(html_escape($val)) : $val;
    }
    
    private function retornoErro($mensagem)
    {
        echo json_encode([
            'tem_erro' => true,
            'msg' => $mensagem
        ]);
        exit;
    }

     public function printOrcamentoV2($hashAcesso = NULL){
        if(!$hashAcesso || !$this->core_model->get_by_id('orcamento',array('hash_acesso'=>$hashAcesso))){
            
            $this->session->set_flashdata('error','Orçamento Não Encontrado!');
            
        } else {
        
                $orcamento  = $this->core_model->get_by_id('
                    orcamento',
                    array(
                        'hash_acesso'=>$hashAcesso
                    )
                );
                
                $filial = $this->core_model->get_by_id(
                    'filial',
                    array(
                        'franquia'=>$orcamento->franquia,
                        'filial_id'=>$orcamento->filial_id
                    )
                );

                
                $produtos_orcamento = $this->core_model->get_all_order('orcamento_produtos',array(
                    'franquia' => $orcamento->franquia, 
                    'filial_id' => $orcamento->filial_id, 
                    'orca_id' => $orcamento->orca_id
                ));
                
                $vendedor = $this->core_model->get_by_id('vendedores', array(
                    'franquia' => $orcamento->franquia, 
                    'filial_id' => $orcamento->filial_id, 
                    'id'=>$orcamento->orca_vendedor_id
                ));
                
                $cliente = $this->core_model->get_by_id('clientes',array(
                    'franquia'=>$orcamento->franquia,
                    'cliente_id'=>$orcamento->cliente_id
                ));
                
                $data = array(
                    'orcamento'          => $orcamento,
                    'produtos_orcamento' => $produtos_orcamento,
                    'filial'   => $filial,
                    'vendedor' => $vendedor,
                    'cliente'  => $cliente
                );
                  
                

                $this->load->view('movimentos/balcao/printOrcamento', $data);
            
        

        }
    }

    public function autorizaPromocoes($hashAcesso = NULL){

 
        $this->load->view('clientes/autorizaLides');
        

    }

        public function printFatura($hashAcesso = NULL){
        if(!$venda_id || !$this->core_model->get_by_id('vendas',array('num_fat'=>$venda_id))){
            $this->session->set_flashdata('error','Faturamento Não Encontrado!');
            redirect('Fatura');
        } else {
            
            $filial = $this->core_model->get_by_id('filial',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial']));
            $venda  = $this->vendas_model->get_by_id(array('vendas.franquia'=>$_SESSION['franquia'],'vendas.filial_id'=>$_SESSION['idFilial'],'vendas.num_fat'=>$venda_id));
            $cliente = $this->core_model->get_by_id('clientes',array('franquia'=>$_SESSION['franquia'],'cliente_id'=>$venda->cliente_id)); 
            $produtos_venda = $this->vendas_model->get_all_produtos(array('vendas_produtos.franquia'=>$_SESSION['franquia'],'vendas_produtos.filial_id'=>$_SESSION['idFilial'],'vendas_produtos.venda_id'=>$venda_id));
            $duplicatas = $this->core_model->get_all_order('controle_receber',array('franquia'=>$_SESSION['franquia'],'filial_id'=>$_SESSION['idFilial'],'num_fat'=>$venda_id, 'dt_vcto'));

            $vendedor = $this->core_model->get_by_id('vendedores',array(
               'franquia' => $_SESSION['franquia'],
               'filial_id' => $_SESSION['idFilial'],
               'id' => $venda->vendedor_id
            ));
            
            $entrada = $venda->dinheiro + $venda->cartao + $venda->bancario;
     
            $data = array(
                'venda'          => $venda,
                'produtos_venda' => $produtos_venda,
                'filial'   => $filial,
                'vendedor' => $vendedor,
                'cliente'  => $cliente,
                'duplicatas'  => $duplicatas,
                'entrada'  => $entrada
            );
                
            if($_SESSION['franquia'] == 'KBCA'){
                $this->load->view('movimentos/balcao/printCupom58', $data);
            } else {
                $this->load->view('movimentos/balcao/printCupom', $data);
            }
           
            
        }
    }

}