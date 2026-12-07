<?php

defined('BASEPATH') OR exit('Ação não Permitida');

class Produtos_model extends CI_Model {

    public function get_all($condicao = NULL) {

        $this->db->select([
            'produtos.*',
            'grupos_produtos.grupo_prod_nome as produto_grupo',
            'classes_produtos.classe_nome as produto_classe',
            'marca_produtos.marca_nome as produto_marca'
        ]);

        $this->db->join('classes_produtos', 'classe_id = prod_classe_id and classes_produtos.franquia = produtos.franquia ', 'LEFT');
        $this->db->join('marca_produtos', 'marca_id = prod_marca_id and marca_produtos.franquia = produtos.franquia', 'LEFT');
        $this->db->join('grupos_produtos', 'grupo_prod_id = prod_grupo_id and grupos_produtos.franquia = produtos.franquia ', 'LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        }

        return $this->db->get('produtos')->result();
    }

    public function get_all_order($condicao = NULL, $ordenar = NULL) {
        
        $this->db->select([
            'produtos.*',
            'grupos_produtos.grupo_prod_nome as produto_grupo',
            'classes_produtos.classe_nome as produto_classe',
            'marca_produtos.marca_nome as produto_marca'
        ]);

        $this->db->join('classes_produtos', 'classe_id = prod_classe_id and classes_produtos.franquia = produtos.franquia ', 'LEFT');
        $this->db->join('marca_produtos', 'marca_id = prod_marca_id and marca_produtos.franquia = produtos.franquia', 'LEFT');
        $this->db->join('grupos_produtos', 'grupo_prod_id = prod_grupo_id and grupos_produtos.franquia = produtos.franquia ', 'LEFT');

        $this->db->where($condicao);

        $this->db->order_by($ordenar, 'ASC');
        
        return $this->db->get('produtos')->result();
    }

    public function get_all_prod_grupos_order($condicao = NULL, $ordenar = NULL) {
        
        $this->db->select([
            'produtos.*',
            'grupos_produtos.grupo_prod_nome as produto_grupo',
        ]);

        $this->db->join('grupos_produtos', 'grupo_prod_id = prod_grupo_id and grupos_produtos.franquia = produtos.franquia ', 'LEFT');

        $this->db->where($condicao);
        //$this->db->limit(10);
        $this->db->order_by($ordenar, 'ASC');
        
        return $this->db->get('produtos')->result();
    }
    
    public function estoque_filial($condicao) {

        $this->db->select([
            'estoque.controle',
            'estoque.qtde as qtde',
            'estoque.filial_id    ',
            'filial.filial_nome_fantasia'
        ]);

        $this->db->join('filial', 'filial.filial_id = estoque.filial_id and filial.franquia = estoque.franquia');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        $this->db->group_by(array('estoque.controle','estoque.filial_id', 'filial.filial_nome_fantasia'));

        return $this->db->get('estoque')->result();
    }

    public function tabPrecos($condicao = NULL) {

        $this->db->select([
            'produtos_precos.*',
            'filial.filial_nome_fantasia',
            'produtos.prod_descr'
        ]);

        $this->db->join('filial', 'filial.filial_id = produtos_precos.filial_id and filial.franquia = produtos_precos.franquia');
        $this->db->join('produtos', 'produtos.prod_id = produtos_precos.prod_id and produtos.franquia = produtos_precos.franquia');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        $this->db->group_by(array('produtos_precos.filial_id', 'filial.filial_nome_fantasia'));

        return $this->db->get('produtos_precos')->result();
    }
   
   
   public function tabPrecosGertec($condicao = NULL) {

        $this->db->select([
            'produtos_precos.prod_cod_barra',
            'produtos.prod_descr',
            'produtos_precos.preco_vv'
        ]);

        $this->db->join('produtos', 'produtos.prod_id = produtos_precos.prod_id and produtos.franquia = produtos_precos.franquia and produtos.filial_id = produtos_precos.filial_id');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        return $this->db->get('produtos_precos')->result();
    }
   
    public function ReltabPrecos_order($condicao = NULL, $ordenar = NULL) {

    $this->db->select([
            'produtos.*',
            'grupos_produtos.grupo_prod_nome as produto_grupo',
            'classes_produtos.classe_nome as produto_classe',
            'marca_produtos.marca_nome as produto_marca',
            'produtos_precos.preco_compras',
            'produtos_precos.preco_c',
            'produtos_precos.preco_vv',
            'produtos_precos.preco_vp',
            'produtos_precos.preco_va',
            'produtos_precos.qtde_atacado',
            'produtos_precos.lucro_margem',
            'produtos_precos.lucro_unit',
        ]);

        $this->db->join('classes_produtos', '
                         classes_produtos.classe_id = produtos.prod_classe_id and  
                         classes_produtos.franquia = produtos.franquia and  
                         classes_produtos.filial_id = produtos.filial_id', 'LEFT');
        $this->db->join('marca_produtos', '
                         marca_produtos.marca_id = produtos.prod_marca_id and  
                         marca_produtos.franquia = produtos.franquia and  
                         marca_produtos.filial_id= produtos.filial_id', 'LEFT');
        $this->db->join('grupos_produtos', '
                         grupos_produtos.grupo_prod_id = produtos.prod_grupo_id and  
                         grupos_produtos.franquia = produtos.franquia and 
                         grupos_produtos.filial_id = produtos.filial_id', 'LEFT');
        $this->db->join('produtos_precos', 'produtos_precos.prod_id = produtos.prod_id and 
                         produtos_precos.franquia = produtos.franquia and 
                         produtos_precos.filial_id = produtos.filial_id', 'LEFT');
        $this->db->join('estoque','
                         estoque.prod_id = produtos.prod_id and 
                         estoque.franquia = produtos.franquia and 
                         estoque.filial_id = produtos.filial_id');

        $this->db->where($condicao);

        $this->db->order_by($ordenar, 'ASC');
        
        return $this->db->get('produtos')->result();
    }
    
    public function RelEstoque_order($condicao = NULL, $ordenar = NULL) {

        $this->db->select([
                'produtos.*',
                'grupos_produtos.grupo_prod_nome as produto_grupo',
                'classes_produtos.classe_nome as produto_classe',
                'marca_produtos.marca_nome as produto_marca',
                'estoque.qtde as estoque',
                'produtos_precos.preco_compras',
                'produtos_precos.preco_c',
                'produtos_precos.preco_vv',
                'produtos_precos.preco_vp',
                'produtos_precos.preco_va',
                'produtos_precos.qtde_atacado',
                'produtos_precos.lucro_margem',
                'produtos_precos.lucro_unit',
            ]);

            $this->db->join('classes_produtos', 'classe_id = prod_classe_id and classes_produtos.franquia = produtos.franquia ', 'LEFT');
            $this->db->join('marca_produtos', 'marca_id = prod_marca_id and marca_produtos.franquia = produtos.franquia', 'LEFT');
            $this->db->join('grupos_produtos', 'grupo_prod_id = prod_grupo_id and grupos_produtos.franquia = produtos.franquia ', 'LEFT');
            $this->db->join('estoque', 'estoque.prod_id = produtos.prod_id and estoque.franquia = produtos.franquia ', 'LEFT');
            $this->db->join('produtos_precos', 'produtos_precos.prod_id = produtos.prod_id and 
                                                produtos_precos.franquia = produtos.franquia and
                                                produtos_precos.filial_id = produtos.filial_id
                                                ', 'LEFT');


            $this->db->where($condicao);

            $this->db->order_by($ordenar, 'ASC');

            return $this->db->get('produtos')->result();
    }


    /* query Produtos Históricos*/
    public function Resumo_item_entradas($condicao = NULL){

        $this->db->select([
            'sum(preco_compras) as custo',
            'sum(qtde) as qtde_estoque',
            'COUNT(*) as qtde_lcto',
            'MAX(dt_emissao) as dt_ult_compra '
        ]);

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        return $this->db->get('estoque_ent_itens')->row();

    }
   
    public function Resumo_item_saida($condicao = NULL){

        $this->db->select([
            'sum(total) as total',
            'sum(qtde) as qtde_saida',
            'COUNT(*) as qtde_lcto',
            'MAX(dt_venda) as dt_ult_saida'
        ]);


        if (is_array($condicao)) {

            $this->db->where($condicao);
        };

        return $this->db->get('vendas_produtos')->row();

    }

    public function Entrada_item_entradas($condicao = NULL){

        $this->db->select([
            "estoque_ent_itens.controle",
            "estoque_ent_itens.id_entrada",
            "format(estoque_ent_itens.preco_compras,2,'de_DE') as preco_compras",
            "format(estoque_ent_itens.preco_c,2,'de_DE') as preco_c",
            "format(estoque_ent_itens.preco_vv,2,'de_DE') as preco_vv",
            "format(estoque_ent_itens.preco_vp,2,'de_DE') as preco_vp",
            "format(estoque_ent_itens.preco_va,2,'de_DE') as preco_va",
            "format(estoque_ent_itens.lucro_unit,2,'de_DE') as lucro_unit",
            "format(estoque_ent_itens.qtde,3,'de_DE') as qtde",
            "date_format(estoque_ent_itens.dt_emissao, '%d/%m/%Y') as dt_emissao",
            "fornecedores.fornecedor_nome_fantasia"
        ]);

        $this->db->join('fornecedores', 'fornecedores.fornecedor_id = estoque_ent_itens.fornecedor_id and fornecedores.franquia = estoque_ent_itens.franquia','LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        return $this->db->get('estoque_ent_itens')->result();

    }

    public function Saidas_item_saida($condicao = NULL){

        $this->db->select([
            "vendas_produtos.controle",
            "vendas_produtos.venda_id",
            "date_format(vendas_produtos.dt_venda, '%d/%m/%Y') as dt_venda",
            "format(vendas_produtos.preco_unit,2,'de_DE') as preco_unit",
            "format(vendas_produtos.total,2,'de_DE') as total",
            "format(vendas_produtos.dinheiro,2,'de_DE') as dinheiro",
            "format(vendas_produtos.cartao,2,'de_DE') as cartao",
            "format(vendas_produtos.pix,2,'de_DE') as pix",
            "format(vendas_produtos.duplicata,2,'de_DE') as duplicata",
            "format(vendas_produtos.qtde,3,'de_DE') as qtde",
            "clientes.cliente_nome"
        ]);

        $this->db->join('clientes', 'clientes.cliente_id = vendas_produtos.cliente_id and clientes.franquia = vendas_produtos.franquia','LEFT');

        if (is_array($condicao)) {
            $this->db->where($condicao);
        };

        return $this->db->get('vendas_produtos')->result();

    }
    

    /* Buscar códigos de barra duplicados (tabela produtos) */
    public function get_produtos_duplicados() {
        $this->db->select('prod_cod_barra');
        $this->db->from('produtos');
        $this->db->group_by('prod_cod_barra');
        $this->db->having('COUNT(*) >', 1);

        return $this->db->get()->result();
    }

    /* Buscar todos os produtos de um código de barra
       (mais recente primeiro) */
    public function get_produtos_por_barra($codigo) {
        $this->db->from('produtos');
        $this->db->where('prod_cod_barra', $codigo);
        $this->db->order_by('prod_dt_altera', 'DESC');
        $this->db->order_by('controle', 'DESC'); // desempate

        return $this->db->get()->result();
    }

    /* Deletar produto antigo */
    public function deletar_produto($controle) {
        $this->db->where('controle', $controle);
        $this->db->delete('produtos');
    }
}
