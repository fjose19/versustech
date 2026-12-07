<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class ContaCorrente_model extends CI_Model {
    
    public function soma_credito_cc($campo = null, $condicao = NULL){
        
        if($controle){
            
            $this->db->select('coalesce(sum('.$campo.'),0) as total ');
             
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            
            return $this->db->get('controle_conta')->result();
            
        }else {
            return FALSE;
        }
        
        
        
    }

    
    
    
}
