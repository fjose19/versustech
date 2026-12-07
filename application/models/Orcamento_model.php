<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Orcamento_model extends CI_Model {

    public function Orcamento_all($condicao = NULL, $ordenar = NULL) {

        $this->db->select([ 
            'orcamento.*',
            'vendedores.nome as vendedor_nome',
        ]);

        $this->db->join('vendedores', 'vendedores.id = orcamento.orca_id and vendedores.franquia = orcamento.franquia and vendedores.filial_id = orcamento.filial_id', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
        
        $this->db->order_by($ordenar, 'ASC');
        return $this->db->get('orcamento')->result();
    }

}