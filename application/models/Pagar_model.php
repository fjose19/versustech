<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Pagar_model extends CI_Model {

    public function rel_cta_pagar($condicao = NULL) {

        $this->db->select([
            'controle_pagar.* ',
            'fornecedores.fornecedor_cnpj',
            'fornecedores.fornecedor_razao',
            'fornecedores.fornecedor_nome_fantasia',
        ]);

        $this->db->join('fornecedores', 'fornecedores.controle = controle_pagar.fornecedor_controle and fornecedores.franquia = controle_pagar.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->order_by('controle_pagar.dt_vcto,fornecedores.fornecedor_razao,fornecedores.fornecedor_nome_fantasia', 'ASC');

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

}
