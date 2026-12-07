<?php

defined('BASEPATH') or exit('Ação Não Permitida');

class Entradas_model extends CI_Model{
    
    
        public function entradaexistente($condicao = NULL) {

        $this->db->select([ 
            'coalesce(sum(ccx_receitas.valor),0) as valor',
            'centro_custo.descricao as centro_custo',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('centro_custo', 'centro_custo.controle = ccx_receitas.custo_controle and centro_custo.franquia = ccx_receitas.franquia ', 'LEFT');
        $this->db->join('operador', 'operador.controle = ccx_receitas.operador_id and operador.franquia = ccx_receitas.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('operador.operador_nome', 'centro_custo.descricao'));

        return $this->db->get('ccx_receitas')->result();
    }
    
        public function acrescenta_estoque($tabela = NULL, $qtde_anterior = NULL, $qtde_acrescentar = NULL, $condicao = NULL) {
             if ($tabela && $qtde_anterior && $qtde_acrescentar && is_array($condicao)) {

                 $acrescentar = $qtde_anterior + $qtde_acrescentar;

                 $this->db->set('qtde', $acrescentar);
                 $this->db->where($condicao);
                 $this->db->update($tabela);

            } else {
                return FALSE;
            }
        }
    

        public function get_all_entradas($condicao = NULL){
            if($condicao){
                $this->db->select([
                    'estoque_entradas.*',
                    'fornecedores.fornecedor_nome_fantasia',
                    'fornecedores.fornecedor_razao'
                ]);
                $this->db->join('fornecedores', 'fornecedores.fornecedor_id = estoque_entradas.fornecedor_id and fornecedores.franquia = estoque_entradas.franquia and fornecedores.filial_id = estoque_entradas.filial_id', 'LEFT');

                if (is_array($condicao)) {
                    $this->db->where($condicao);
                }
                $this->db->order_by('dt_emissao','asc');
                return $this->db->get('estoque_entradas')->result();
                
            }
        }

      

       
    
}
