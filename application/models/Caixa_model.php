<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Caixa_model extends CI_Model {

    public function duplicatas_recebidas($condicao = NULL){
        
        $this->db->select([
            'controle',
            'cliente_id',
            'nome',
            'users.first_name as operador',
            'coalesce(sum(Valor),0) as total',
            'coalesce(sum(dinheiro),0) as dinheiro',
            'coalesce(sum(cartao),0) as cartao',
            'coalesce(sum(pix),0) as pix',
        ]);
        
        $this->db->join('users', 'users.id = caixa.operador_id and users.franquia = caixa.franquia ', 'LEFT');


        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        $this->db->group_by(array('cliente_id','nome', 'users.first_name'));   
        $this->db->order_by('nome', 'ASC');

        return $this->db->get('caixa')->result();
        
        
    }

    public function Receitas_ccx($condicao = NULL) {

        $this->db->select([ 
            'coalesce(sum(ccx_receitas.valor),0) as valor',
            'centro_custo.descricao as centro_custo',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = ccx_receitas.custo_id and centro_custo.franquia = ccx_receitas.franquia ', 'LEFT');
        $this->db->join('operador', 'operador.controle = ccx_receitas.operador_id and operador.franquia = ccx_receitas.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('operador.operador_nome', 'centro_custo.descricao'));

        return $this->db->get('ccx_receitas')->result();
    }
    
    public function resumo_receitas_caixa_operador($condicao = NULL){
        $this->db->select([
            'ccx_receitas.operador_id',
            'coalesce(sum(ccx_receitas.valor),0) as valor',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('operador', 'operador.controle = ccx_receitas.operador_id and operador.franquia = ccx_receitas.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('ccx_receitas.operador_id','operador.operador_nome'));

        return $this->db->get('ccx_receitas')->result();
                
    }
    
    public function resumo_receitas_caixa_vendedor($condicao = NULL){
        $this->db->select([
            'vendas.vendedor_id',
            'coalesce(sum(vendas.total_pagar),0) as total_pagar',
            'coalesce(sum(vendas.dinheiro),0) as dinheiro',
            'coalesce(sum(vendas.cartao),0) as cartao',
            'coalesce(sum(vendas.vlr_duplicata),0) as duplicata',
            'coalesce(sum(vendas.pix),0) as pix',
            'coalesce(sum(vendas.deposito),0) as deposito',
            'coalesce(sum(vendas.transferencia),0) as transferencia',

           
            'vendedores.nome as vendedor_nome',
            'count(vendas.num_fat) as qtde',
            
        ]);

        $this->db->join('vendedores', 'vendedores.id = vendas.vendedor_id and vendedores.franquia = vendas.franquia and vendedores.filial_id = vendas.filial_id ', 'LEFT');
       

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('vendas.vendedor_id','vendedores.nome',));

        return $this->db->get('vendas')->result();
                
    }
  
    public function resumo_sangria_vendedor($condicao = NULL){
        $this->db->select([
            'sangrias.vendedor_id',
            'coalesce(sum(sangrias.Valor),0) as sangria',
        ]);

      
        $this->db->where($condicao);
        
        
        $this->db->group_by('sangrias.vendedor_id');

        return $this->db->get('sangrias')->result();
       // return $condicao;
                
    }
   
    public function resumo_sangria_moedas($condicao = NULL){
        $this->db->select([
            'coalesce(sum(sangrias.Valor),0) as total',
            'coalesce(sum(sangrias.dinheiro),0) as dinheiro',
            'coalesce(sum(sangrias.cartao),0) as cartao',
            'coalesce(sum(sangrias.pix),0) as pix',
            'coalesce(sum(sangrias.deposito),0) as deposito',
            'coalesce(sum(sangrias.transferencia),0) as transferencia',
        ]);

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }

        return $this->db->get('sangrias')->result();
                
    }

    public function Resumo_receitas_ccusto($condicao = NULL) {

        $this->db->select([
            'coalesce(sum(ccx_receitas.valor),0) as valor',
            'centro_custo.descricao as centro_custo',
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = ccx_receitas.custo_controle and centro_custo.franquia = ccx_receitas.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('centro_custo.descricao'));

        return $this->db->get('ccx_receitas')->result();
    }
    
    public function get_allReceitas_ccx($condicao = NULL, $ordenar = NULL) {

        $this->db->select([
            'ccx_receitas.*',
            'centro_custo.descricao as centro_custo',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = ccx_receitas.custo_id and centro_custo.franquia = ccx_receitas.franquia ', 'LEFT');
        $this->db->join('operador', 'operador.controle = ccx_receitas.operador_id and operador.franquia = ccx_receitas.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->order_by($ordenar, 'ASC');
        
        return $this->db->get('ccx_receitas')->result();
    }

    public function Despesas_ccx($condicao = NULL) {

        $this->db->select([
            'coalesce(sum(valor),0) as total',
            'centro_custo.descricao as centro_custo',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = caixa.custo_id and centro_custo.franquia = caixa.franquia ', 'LEFT');
        $this->db->join('operador', 'operador.controle = caixa.operador_id and operador.franquia = caixa.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('operador.operador_nome', 'centro_custo.descricao'));

        return $this->db->get('caixa')->result();
    }

    public function get_allDespesas_ccx($condicao = NULL, $ordenar = NULL) {

        $this->db->select([
            'caixa.*',
            'centro_custo.descricao as centro_custo',
            'users.first_name as operador'
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = caixa.custo_id and centro_custo.franquia = caixa.franquia ', 'LEFT');
        $this->db->join('users', 'users.id = caixa.operador_id and users.franquia = caixa.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->order_by($ordenar, 'ASC');
        
        return $this->db->get('caixa')->result();
    }

    public function resumo_despesas_caixa_operador($condicao = NULL){
        $this->db->select([
            'caixa.operador_id',
            'coalesce(sum(caixa.valor),0) as valor',
            'operador.operador_nome as operador'
        ]);

        $this->db->join('operador', 'operador.controle = caixa.operador_id and operador.franquia = caixa.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('caixa.operador_id','operador.operador_nome'));

        return $this->db->get('caixa')->result();
                
    }
    
    public function Resumo_despesas_ccusto($condicao = NULL) {

        $this->db->select([
            'caixa.tipo_mov',
            'coalesce(sum(caixa.valor),0) as valor',
            'coalesce(sum(caixa.dinheiro),0) as dinheiro',
            'coalesce(sum(caixa.cartao),0) as cartao',
            'coalesce(sum(caixa.deposito),0) as deposito',
            'coalesce(sum(caixa.pix),0) as pix',
            'coalesce(sum(caixa.transferencia),0) as transferencia',
            'centro_custo.descricao as centro_custo',
            'caixa.custo_id as custo_id'
        ]);

        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = caixa.custo_id and centro_custo.franquia = caixa.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('centro_custo.descricao','caixa.custo_id','caixa.tipo_mov'));

        return $this->db->get('caixa')->result();
    }
    

}
