<?php

defined('BASEPATH') OR exit('Ação Não Permitida');

class Core_Model extends CI_Model {

    public function get_all($tabela = NULL, $condicao = NULL) {
        if ($tabela) {
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            return $this->db->get($tabela)->result();
        } else {
            return FALSE;
        }
    }
	
    public function get_all_like($tabela = NULL, $condicao = NULL, $param_like = NULL, $campo_like = NULL) {
        if ($tabela) {
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            $this->db->like($param_like,$campo_like, 'both');

            return $this->db->get($tabela)->result();
        } else {
            return FALSE;
        }
    }
	
    public function get_all_limite($tabela = NULL, $condicao = NULL) {
        if ($tabela) {
            if (is_array($condicao)) {
                $this->db->where($condicao);
				
            }
			
			$this->db->limit(10);
            return $this->db->get($tabela)->result();
        } else {
            return FALSE;
        }
    }

    public function get_all_order($tabela = NULL, $condicao = NULL, $ordenar = NULL) {
        if ($tabela) {
            
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            
            $this->db->order_by($ordenar, 'ASC');
            
            return $this->db->get($tabela)->result();
        } else {
            return FALSE;
        }
    }
        
    public function auto_complete_produtos($busca = null){
        
        if($busca){
            $this->db->like('prod_descr',$busca, 'both');
            
            $this->db->where('franquia',$_SESSION['franquia']);
            
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }

    public function get_fields($tabela = NULL, $condicao = NULL, $campos = null, $ordenar = null) {

        if ($tabela) {
            
            if (is_array($campos)) {
                $this->db->select($campos);
            }
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            
           // if (is_array($ordenar)){
                $this->db->order_by($ordenar, 'ASC');
         //   }
            return $this->db->get($tabela)->result();
        } else {
            return FALSE;
        }
     
    }

    public function get_by_id($tabela = NULL, $condicao = NULL) {
        if ($tabela && is_array($condicao)) {
            $this->db->where($condicao);
            $this->db->limit(1);

            return $this->db->get($tabela)->row();
        } else {
            return FALSE;
        }
    }

    public function get_increment($coluna = null, $tabela = null, $condicao = null){
        if ($tabela && is_array($condicao)) {
            
            $this->db->select('max('.$coluna.') as id');
            $this->db->where($condicao);
            $this->db->limit(1);

            return $this->db->get($tabela)->row();
        } else {
            return FALSE;
        }
    }

    public function get_by_ultimoregistro($coluna = null, $tabela = NULL, $condicao = NULL) {
        if ($tabela && is_array($condicao)) {
            $this->db->where($condicao);
            $this->db->limit(1);
            $this->db->order_by($coluna, 'DESC');

            return $this->db->get($tabela)->row();
        } else {
            return FALSE;
        }
    }

    public function Insert($tabela = NULL, $data = NULL, $get_last_id = NULL) {
        if ($tabela && is_array($data)) {
            $this->db->insert($tabela, $data);

            if ($get_last_id) {
                $this->session->set_userdata('last_id', $this->db->insert_id());
            }

            if ($this->db->affected_rows() > 0) {
                $_SESSION['last_id'] = $this->db->insert_id();
                $this->session->set_flashdata('sucesso', 'Dados Gravados com Sucesso!');
            } else {
                $this->session->set_flashdata('Error', 'Erro ao Gravar dados');
            }
        } else {
            
        }
    }

    public function insertID($tabela = NULL, $data = NULL, $get_last_id = FALSE) {
        if ($tabela && is_array($data)) {

            $this->db->insert($tabela, $data);

            if ($this->db->affected_rows() > 0) {

                $last_id = $this->db->insert_id(); // Captura o ID gerado

                $this->session->set_flashdata('sucesso', 'Dados Gravados com Sucesso!');

                // Se a flag $get_last_id for TRUE, retorna o ID gerado
                if ($get_last_id) {
                    return $last_id;
                }

                return TRUE;
            } else {
                $this->session->set_flashdata('Error', 'Erro ao Gravar dados');
                return FALSE;
            }
        }

        return FALSE;
    }

    public function update($tabela = NULL, $data = NULL, $condicao = NULL) {
        if ($tabela && is_array($data) && is_array($condicao)) {
            if ($this->db->update($tabela, $data, $condicao)) {
                $this->session->set_flashdata('sucesso', 'Dados Atualizados com sucesso');
            } else {
                $this->session->set_flashdata('error', 'Erro ao Atualizar os dados');
            }
        } else {
            return FALSE;
        }
    }

    public function delete($tabela = NULL, $condicao = NULL) {

        $this->db->db_debug = false;

        if ($tabela && is_array($condicao)) {
            $status = $this->db->delete($tabela, $condicao);
            $error = $this->db->error();
            if (!$status) {
                foreach ($error as $code) {
                    if ($code == 1451) {
                        $this->session->set_flashdata('error', 'esse registro não poderá ser excluido. MOTIVO: Vinculado em outra tabela');
                    }
                }
            } else {
                $this->session->set_flashdata('sucesso', 'Registro Apagado com Sucesso!');
            }

            $this->db->db_debug = true;
        } else {
            return FALSE;
        }
    }
    
    public function soma($tabela = NULL, $campo = NULL, $condicao = NULL){
        
        if($tabela && $campo && is_array( $condicao)){
            
            $this->db->select('coalesce(sum('.$campo.'),0) as total ');
             
            if (is_array($condicao)) {
                $this->db->where($condicao);
            }
            
            return $this->db->get($tabela)->result();
            
        }
        
    }
    
    // query ajax
    
    public function prod_id_ajax($condicao = NULL) {

            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_cod_barra',
               'produtos.prod_und_varejo',
               'produtos.prod_descr',
               'produtos.prod_grupo_id',
               'produtos.prod_marca_id',
               'produtos.prod_sessao',
               'produtos_precos.lucro_margem',
               'produtos_precos.lucro_unit',
               'produtos_precos.preco_compras',
               'produtos_precos.preco_c',
               'produtos_precos.preco_va',
               'produtos_precos.preco_vp',
               'produtos_precos.preco_vv',
               'produtos_precos.qtde_atacado',
               'produtos.vende_sem_estoque',
               'produtos.permite_desconto',
               'produtos.desconto_maximo',
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
            
            if (is_array($condicao)) {
               $this->db->where($condicao);
            };        
            
            return $this->db->get('produtos')->row();
        
        
    }
    
    public function ajax_complete_produtos($busca = null){
        
        if($busca){
            
            
            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_cod_barra',
               'produtos.prod_descr',
               'produtos_precos.*',
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
                        
            $this->db->like('prod_descr',$busca, 'both');
            
            $this->db->where('franquia',$_SESSION['franquia']);
            
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }
    
    public function ajax_busca_produtos($busca = null, $itens_balanca = null, $itens_fornecedor = null){
        
        if($busca){
            
            
            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_cod_barra',
               'produtos.prod_und_varejo',
               'produtos.prod_descr',
               'produtos.prod_grupo_id',
               'produtos.prod_marca_id',
               'produtos.prod_sessao',
               'produtos.vende_sem_estoque',
               'produtos.permite_desconto',
               'produtos.desconto_maximo',
               'produtos_precos.preco_vv',
               'produtos_precos.preco_vp',
               'produtos_precos.preco_va',
               'produtos_precos.preco_c',
               'produtos_precos.preco_compras',
               'produtos_precos.lucro_unit',
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
                        
            if($itens_fornecedor == 1){
            
               $this->db->like('produtos.prod_fornecedor',$busca, 'both');
             
            } else {
                
               $this->db->like('produtos.prod_descr',$busca, 'both');
                
            }         
                        
            
            $this->db->where('produtos.franquia',$_SESSION['franquia']);
            $this->db->where('produtos.filial_id',$_SESSION['idFilial']);
            
            if($itens_balanca == 1){
                $this->db->where('produtos.prod_usa_balanca','S');
            }

            $this->db->limit(1000);
            
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }


    public function ajax_produtos_all(){
        
            
            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_cod_barra',
               'produtos.prod_und_varejo',
               'produtos.prod_descr',
               'produtos.prod_grupo_id',
               'produtos.prod_marca_id',
               'produtos.prod_sessao',
               'produtos.permite_desconto',
               'produtos.desconto_maximo',
               'produtos_precos.preco_vv',
               'produtos_precos.preco_vp',
               'produtos_precos.preco_va',
               'produtos_precos.preco_c',
               'produtos_precos.preco_compras',
               'produtos_precos.lucro_unit',
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
                    
            
            $this->db->where('produtos.franquia',$_SESSION['franquia']);
            $this->db->where('produtos.filial_id',$_SESSION['idFilial']);
            
        
            $this->db->limit(1000);
            
            
            return $this->db->get('produtos')->result();
        
    }


    public function ajax_tabela_precos($busca = null){
        
        if($busca){
            
            
            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_cod_barra',
               'produtos.prod_descr',
               'produtos.prod_grupo_id',
               'produtos.prod_marca_id',
               'FORMAT(produtos_precos.preco_vv, 2, "de_DE") AS preco_vv ', 
               'FORMAT(produtos_precos.preco_vp, 2, "de_DE") AS preco_vp ', 
               'FORMAT(produtos_precos.preco_va, 2, "de_DE") AS preco_va ', 
               'FORMAT(produtos_precos.preco_c, 2, "de_DE") AS preco_c ', 
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = produtos.filial_id','LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = produtos.filial_id','LEFT');
            
            $this->db->where($busca);
            $this->db->limit(1000);
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }
   
    public function ajax_tabela_precos_pdv($busca = null){
        
        if($busca){
            
            $this->db->select([
                'produtos.prod_id',
                'produtos.prod_cod_barra',
                'produtos.prod_descr',
                'coalesce(produtos.prod_grupo_id,0) as prod_grupo_id',
                'produtos.prod_usa_balanca',
                'produtos.prod_und_varejo',
                'produtos.prod_ncm',
                'produtos.prod_cfop',
                'produtos.prod_cst_icms',
                'coalesce(produtos.prod_aliq_icms,0) as prod_aliq_icms',
                'coalesce(produtos_precos.preco_vv,0) as preco_vv', 
                'coalesce(produtos_precos.preco_vp,0) as preco_vp', 
                'coalesce(produtos_precos.preco_va,0) as preco_va', 
                'coalesce(produtos_precos.preco_c,0) as preco_c',
                'coalesce(produtos_precos.qtde_atacado,0) as qtde_atacado',  
                'coalesce(produtos_precos.lucro_unit,0) as lucro_unit'
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = produtos.filial_id','LEFT');
         
            $this->db->where($busca);
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }

    public function ajax_tabela_precos_fiscal($busca = null){
        
        if($busca){
            
            
            $this->db->select([
               'produtos.*',
               'FORMAT(produtos_precos.preco_vv, 2, "de_US") AS preco_vv ', 
               'FORMAT(produtos_precos.preco_vp, 2, "de_DE") AS preco_vp ', 
               'FORMAT(produtos_precos.preco_va, 2, "de_DE") AS preco_va ', 
               'FORMAT(produtos_precos.preco_c, 2, "de_DE") AS preco_c ', 
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
            
            $this->db->where($busca);
            
            return $this->db->get('produtos')->row();
        } else {
            return FALSE;
        }
        
    }
   
    public function ajax_food_busca_produtos($busca = null){
        
        if($busca){
            
            
            $this->db->select([
               'produtos.prod_id',
               'produtos.prod_descr',
               'produtos_precos.*',
               'estoque.qtde',
            ]);
            
            $this->db->join('produtos_precos','produtos_precos.prod_id = produtos.prod_id and produtos_precos.franquia = produtos.franquia and produtos_precos.filial_id = '.$_SESSION['idFilial'],'LEFT');
            $this->db->join('estoque','estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia and estoque.filial_id = '.$_SESSION['idFilial'],'LEFT');
                        
            $this->db->where(array('produtos.franquia'=>$_SESSION['franquia'],'produtos.prod_grupo_id'=>$busca));
            
            $this->db->order_by('produtos.prod_descr', 'ASC');
            
            return $this->db->get('produtos')->result();
        } else {
            return FALSE;
        }
        
    }
}
