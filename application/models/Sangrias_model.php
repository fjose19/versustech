<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Sangrias_model extends CI_Model {

    public function sangrias_operador($franquia, $filial_cnpj, $dt_inicial, $dt_final, $operador_id) {

        $sql = 'select * from sangrias where franquia = ? and filial_cnpj = ? and operador_id = ? and dt_sangria between ? and ?';
        
        $this->db->query($sql, array($franquia, $filial_cnpj, $operador_id, $dt_inicial, $dt_final));
      
        return $this->db->get('sangrias')->result();
    }

 
}
