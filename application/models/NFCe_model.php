<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class NFCe_model extends CI_Model {

    public function resumoNFCe($condicao = NULL){
        
        $this->db->select([
            'coalesce(sum(nfe_valor),0) as total',
        ]);
        
        if (is_array($condicao)) {
            $this->db->where($condicao);
        }
   
        return $this->db->get('nfce')->row();
        
    }

}
