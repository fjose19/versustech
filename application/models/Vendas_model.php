<?php

defined('BASEPATH') or exit('Ação Não Permitida');

class Vendas_model extends CI_Model{
 
    public function get_all($condicao = NULL){
          
          $this->db->select([
              'vendas.*',
              'vendedores.nome',
          ]);
          
          $this->db->join('vendedores','vendedores.id = vendas.vendedor_id and
                                        vendedores.franquia = vendas.franquia and
                                        vendedores.filial_id = vendas.filial_id
                                        ','LEFT');

          if(is_array($condicao)){
            $this->db->where($condicao);
          }
          
          return $this->db->get('vendas')->result();
          
    }  

    public function get_all_produtos($condicao = NULL){
          
         
             $this->db->select([
                'vendas_produtos.*',
         //       'FORMAT(REPLACE(preco_unit, ",", ""), 2) as venda_produto_valor_unitario',
         //       'FORMAT(REPLACE(desconto, ",", ""), 2) as total_desconto',
         //       'FORMAT(REPLACE(total, ",", ""), 2) as venda_valor_total'
             ]);
             
             if(is_array($condicao)){
               $this->db->where($condicao);
             }
             return $this->db->get('vendas_produtos')->result();
             
    }  
    
    public function get_by_id($condicao = NULL){
          
          $this->db->select([
              'vendas.*',
              'vendedores.id',
              'vendedores.nome',
              'meios_pgto.id_pgto',
              'meios_pgto.descr_pgto'
          ]);
          
          $this->db->join('vendedores','vendedores.id = vendas.vendedor_id and vendedores.franquia = vendas.franquia','LEFT');
          $this->db->join('meios_pgto','meios_pgto.id_pgto = vendas.centro_custo and meios_pgto.franquia = vendas.franquia','LEFT');
          
          if(is_array($condicao)){
              $this->db->where($condicao);
          }
          
          return $this->db->get('vendas')->row();
          
    }  
    
    public function baixa_estoque($tabela = NULL, $qtde_anterior = NULL, $qtde_baixar = NULL, $condicao = NULL) {
         if ($tabela && $qtde_anterior && $qtde_baixar && is_array($condicao)) {
             
             $baixar = $qtde_anterior - $qtde_baixar;
             
             $this->db->set('qtde', $baixar);
             $this->db->where($condicao);
             $this->db->update($tabela);
                
        } else {
            return FALSE;
        }
    }
    
    public function get_all_produtos_by_venda($venda_id = null){
          
          if($venda_id){
              $this->db->select([
                  'venda_produtos.*',
                  'produtos.prod_descr'
              ]);
              
              $this->db->join('produtos','prod_id = prod_id','LEFT');
              $this->db->where('venda_id',$venda_id);
              
              return $this->db->get('venda_produtos')->result();
          }
          
          
      }
      
    public function total_venda_vendedor($condicao = NULL){
          if($condicao){
              $this->db->select([
                'vendas.vendedor_id',  
                'vendedores.nome',
                'coalesce(FORMAT(SUM(REPLACE(vendas.total_pagar, ",", "")), 2),0) as venda_total',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.dinheiro, ",", "")), 2),0) as venda_dinheiro',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.cartao, ",", "")), 2),0) as venda_cartao',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.cartao_debito, ",", "")), 2),0) as venda_debito',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.pix, ",", "")), 2),0) as venda_bancario',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.vlr_duplicata, ",", "")), 2),0) as venda_duplicata',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.tx_delivery, ",", "")), 2),0) as tx_delivery'  
                
                                
              ]);

                $this->db->join('vendedores','vendedores.id = vendas.vendedor_id and 
                                              vendedores.franquia = vendas.franquia and
                                              vendedores.filial_id = vendas.filial_id
                                              ','INNER');
              
                if (is_array($condicao)) {
                   $this->db->where($condicao);
                }

                $this->db->group_by(array('vendas.vendedor_id','vendedores.nome'));

          }
          
          return $this->db->get('vendas')->result();
      }
      
    public function total_despesas_vendedor($condicao = NULL){
            if($condicao){
              $this->db->select([
                'caixa.custo_id as id',  
                'centro_custo.descricao as descricao',
                'COALESCE(sum(caixa.valor),0) as despesa',  
            ]);

            $this->db->join('centro_custo','centro_custo.cod_reduzido = caixa.custo_controle and centro_custo.franquia = caixa.franquia','INNER');
              
            if (is_array($condicao)) {
               $this->db->where($condicao);
            }

            $this->db->group_by(array('caixa.custo_controle','centro_custo.descricao'));

            }
            
            return $this->db->get('caixa')->result();  
    
          
    }
      
    public function vendas_prod_grupos($condicao = NULL){
        if($condicao){
              $this->db->select([
                'grupos_produtos.grupo_prod_nome',  
                'vendas_produtos.dt_venda',
                'coalesce(SUM(vendas_produtos.qtde),0) as qtde',  
                'coalesce(FORMAT(SUM(REPLACE(vendas_produtos.total, ",", "")), 2),0) as total',  
                'coalesce(FORMAT(SUM(REPLACE(vendas_produtos.dinheiro, ",", "")), 2),0) as dinheiro',  
                'coalesce(FORMAT(SUM(REPLACE(vendas_produtos.cartao, ",", "")), 2),0) as cartao',  
                'coalesce(FORMAT(SUM(REPLACE(vendas_produtos.bancario, ",", "")), 2),0) as bancario',  
                                
              ]);

                $this->db->join('grupos_produtos','grupo_prod_id = vendas_produtos.grupo_id and grupos_produtos.franquia = vendas_produtos.franquia','INNER');
              
                if (is_array($condicao)) {
                   $this->db->where($condicao);
                }

               $this->db->group_by(array('vendas_produtos.dt_venda','grupos_produtos.grupo_prod_nome'));
              
        }
          
          return $this->db->get('vendas_produtos')->result();  
          



    }   
      
    public function total_vendas_grupo($condicao = NULL){
          if($condicao){
              $this->db->select([
                'vendas.vendedor_id',  
                'vendedores.nome',
                'coalesce(FORMAT(SUM(REPLACE(vendas.total_pagar, ",", "")), 2),0) as venda_total',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.dinheiro, ",", "")), 2),0) as venda_dinheiro',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.cartao, ",", "")), 2),0) as venda_cartao',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.bancario, ",", "")), 2),0) as venda_bancario',  
                'coalesce(FORMAT(SUM(REPLACE(vendas.vlr_duplicata, ",", "")), 2),0) as venda_duplicata',  
              ]);

                $this->db->join('vendedores','vendedores.id = vendas.vendedor_id and vendedores.franquia = vendas.franquia','INNER');
              
                if (is_array($condicao)) {
                   $this->db->where($condicao);
                }

                $this->db->group_by(array('vendas.vendedor_id','vendedores.nome'));

          }
          
          return $this->db->get('vendas')->result();
      }
    
    public function delete_old_products($venda_id = null){
          if($venda_id){
              $this->db->delete('venda_produtos',array('venda_id'=>$venda_id));
          }
    }
      
    public function buscar_clientes_por_nome($condicao = null){
        
        if($condicao){

            $this->db->like('cliente_nome',$condicao, 'both');
            
            $this->db->where('franquia',$_SESSION['franquia']);
            $this->db->where('filial_id',$_SESSION['idFilial']);
            
            $this->db->limit(50);
            
            return $this->db->get('clientes')->result();
            
        } else {
            return FALSE;
        }
    }
    
}
