<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Receber_model extends CI_Model {

    public function resumo_receber_num_fat($condicao = NULL){
        $this->db->select([
            'controle_receber.num_fat',
            'controle_receber.dt_mov',
            'controle_receber.cliente_id',
            'coalesce(sum(controle_receber.vlr_parcela),0) as valor',
            'coalesce(sum(controle_receber.vlr_aberto),0) as aberto',
            'coalesce(sum(controle_receber.vlr_quitado),0) as pago',
            'clientes.cliente_nome'
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = controle_receber.cliente_id and clientes.franquia = controle_receber.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('controle_receber.num_fat','controle_receber.dt_mov','clientes.cliente_nome'));

        return $this->db->get('controle_receber')->result();
                
    }
    
    public function rel_cta_pagar($condicao = NULL) {

        $this->db->select([
            'controle_pagar.* ',
            'fornecedores.fornecedor_cnpj',
            'fornecedores.fornecedor_razao'
        ]);

        $this->db->join('fornecedores', 'fornecedores.controle = controle_pagar.fornecedor_controle and fornecedores.franquia = controle_pagar.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->order_by('controle_pagar.dt_vcto,fornecedores.fornecedor_razao', 'ASC');

        return $this->db->get('controle_pagar')->result();
       
    }
    
    public function resumo_pagar_pagador($condicao = NULL){
        $this->db->select([
            'controle_pagar.fonte_pagadora_id',
            'coalesce(sum(controle_pagar.valor),0) as valor',
            'fonte_pagadora.nome_fonte as fonte_pagador'
        ]);

        $this->db->join('fonte_pagadora', 'fonte_pagadora.controle = controle_pagar.fonte_pagadora_id and fonte_pagadora.franquia = controle_pagar.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('controle_pagar.fonte_pagadora_id','fonte_pagadora.nome_fonte'));

        return $this->db->get('controle_pagar')->result();
                
    }

    public function Resumo_pagar_fornecedor($condicao = NULL) {

        $this->db->select([
            'coalesce(sum(controle_pagar.valor),0) as valor',
            'fornecedores.fornecedor_cnpj',
            'fornecedores.fornecedor_razao'
        ]);

        $this->db->join('fornecedores', 'fornecedores.controle = controle_pagar.fornecedor_controle and fornecedores.franquia = controle_pagar.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('fornecedores.fornecedor_cnpj','fornecedores.fornecedor_razao'));

        return $this->db->get('controle_pagar')->result();
        
    }
    
    public function Rel_resumo_pagar($condicao = NULL) {

        $this->db->select([
            'coalesce(sum(controle_pagar.valor),0) as valor'
        ]);


        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        

        return $this->db->get('controle_pagar')->result();
        
    }

    public function cta_receber_pagas_moedas($condicao = NULL){
       
        $this->db->select([
            'coalesce(sum(controle_receber_haver.vlr_quitado),0) as vlr_quitado',
            'coalesce(sum(controle_receber_haver.dinheiro),0) as dinheiro',
            'coalesce(sum(controle_receber_haver.cartao),0) as cartao',
            'coalesce(sum(controle_receber_haver.pix),0) as pix',
            'coalesce(sum(controle_receber_haver.deposito),0) as deposito',
            'coalesce(sum(controle_receber_haver.transferencia),0) as transferencia',
            'controle_receber_haver.cliente_id ',
            'controle_receber_haver.num_fat ',
            'controle_receber_haver.dt_pgto',
            'clientes.cliente_nome as cliente_nome',
            'controle_receber_haver.custo_id',
            'centro_custo.descricao',
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = controle_receber_haver.cliente_id and clientes.franquia = controle_receber_haver.franquia ', 'LEFT');
        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = controle_receber_haver.custo_id and centro_custo.franquia = controle_receber_haver.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('controle_receber_haver.cliente_id','controle_receber_haver.num_fat','controle_receber_haver.dt_pgto','clientes.cliente_nome','controle_receber_haver.custo_id','centro_custo.descricao'));

        $this->db->order_by('clientes.cliente_nome', 'ASC');

        return $this->db->get('controle_receber_haver')->result();



    }
   
    public function cta_receber_pagas($condicao = NULL){
       
        $this->db->select([
            'coalesce(sum(controle_receber_haver.vlr_quitado),0) as vlr_quitado',
            'coalesce(sum(controle_receber_haver.dinheiro),0) as dinheiro',
            'coalesce(sum(controle_receber_haver.cartao),0) as cartao',
            'coalesce(sum(controle_receber_haver.pix),0) as pix',
            'coalesce(sum(controle_receber_haver.deposito),0) as deposito',
            'coalesce(sum(controle_receber_haver.transferencia),0) as transferencia',
            'controle_receber_haver.cliente_id ',
            'controle_receber_haver.dt_pgto',
            'clientes.cliente_nome as cliente_nome',
            'controle_receber_haver.custo_id',
            'centro_custo.descricao',
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = controle_receber_haver.cliente_id and clientes.franquia = controle_receber_haver.franquia ', 'LEFT');
        $this->db->join('centro_custo', 'centro_custo.cod_reduzido = controle_receber_haver.custo_id and centro_custo.franquia = controle_receber_haver.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->group_by(array('controle_receber_haver.cliente_id','controle_receber_haver.dt_pgto','clientes.cliente_nome','controle_receber_haver.custo_id','centro_custo.descricao'));

        $this->db->order_by('clientes.cliente_nome', 'ASC');

        return $this->db->get('controle_receber_haver')->result();



    }

    public function resumo_geral_receber($condicao = NULL){

        $this->db->select([
            'controle_receber.franquia',
            'coalesce(sum(controle_receber.vlr_parcela),0) as vlr_parcela',
            'coalesce(sum(controle_receber.vlr_aberto),0) as vlr_aberto',
            'coalesce(sum(controle_receber.vlr_quitado),0) as vlr_quitado',
        ]);

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
    
        $this->db->group_by(array('controle_receber.franquia'));

        return $this->db->get('controle_receber')->row();

    }    
    
    public function resumo_geral_receber_vencidas($condicao = NULL){

        $this->db->select([
            'controle_receber.franquia',
            'coalesce(sum(controle_receber.vlr_aberto),0) as vlr_vencidas',
        ]);

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
    
        $this->db->group_by(array('controle_receber.franquia'));

        return $this->db->get('controle_receber')->row();

    }  
   
    public function resumo_geral_receber_vencidas_periodo($condicao = NULL){

        $this->db->select([
            'controle_receber.franquia',
            'count(controle_receber.num_fat) as qtde',
            'coalesce(sum(controle_receber.vlr_aberto),0) as vlr_vencidas',
        ]);

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
    
        $this->db->group_by(array('controle_receber.franquia'));

        return $this->db->get('controle_receber')->row();

    }  
    
    public function cliente_devedor($condicao = NULL){

        $this->db->select([
            'controle_receber.franquia',
            'clientes.cliente_id',
            'clientes.cliente_nome',
            'coalesce(sum(controle_receber.vlr_aberto),0) as vlr_aberto',
            'coalesce(clientes.cliente_credito_liberado,0) as limite_credito',
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = controle_receber.cliente_id and 
                                     clientes.franquia = controle_receber.franquia and
                                     clientes.filial_id = controle_receber.filial_id', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
    
        $this->db->group_by(array('controle_receber.franquia','clientes.cliente_id','clientes.cliente_nome','clientes.cliente_credito_liberado'));

        return $this->db->get('controle_receber')->row();

    }

    public function cliente_devedor_ctaReceber($condicao = NULL){

        $this->db->select([
            'controle_receber.franquia',
            'controle_receber.cliente_id',
            'clientes.cliente_nome',
            'coalesce(sum(controle_receber.vlr_aberto),0) as vlr_aberto',
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = controle_receber.cliente_id and 
                                     clientes.franquia = controle_receber.franquia and
                                     clientes.filial_id = controle_receber.filial_id', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
    
        $this->db->group_by(array('controle_receber.franquia','controle_receber.cliente_id','clientes.cliente_nome'));

        return $this->db->get('controle_receber')->result();

    }

  

}
