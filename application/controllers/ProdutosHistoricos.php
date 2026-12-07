<?php

defined('BASEPATH') or exit('Ação não Permitida');

class ProdutosHistoricos extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('info', 'Sua Sessão Expirou. Reconecte para Continuar...');

            redirect('login');
        }

        $this->load->model('vendas_model');
        $this->load->model('Produtos_model');
        $this->load->model('Entradas_model');

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial']));

        if ($financeiro->filial_ativo != 0) {
            redirect('alertas/permissaoacesso/6/0');
        }
    }

    public function index()
    {

        $codprod = $this->input->get('produto');

        $data = array(
            'titulo' => 'Hisórico de Produtos',
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css',
                'css/menu.css',
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/produtos.js',
                'js/historico-produtos.js'
            ),
            'filiais'  => $this->core_model->get_all('filial', array('franquia' => $_SESSION['franquia'])),
            'idFilial' => $this->input->post('idFilial'),
            'produto'  => $this->core_model->get_by_id('produtos', array('franquia' => $_SESSION['franquia'], 'prod_id' => $codprod))
        );

        
     
        $this->load->view('layout/header', $data);
        $this->load->view('layout/header-menu');
        $this->load->view('produtos/historico/index');
        $this->load->view('layout/footer');
    }


    /* Query Ajax */
    public function resumos_historico_itens()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $prod_id   = $this->input->get('prod_id');

            $pInicial = $this->input->get('pInicial');
            $pFinal = $this->input->get('pFinal');

            // Entradas
            $qEntrada = $this->Produtos_model->Resumo_item_entradas(array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'prod_id' => $prod_id,
                'dt_emissao >=' => $pInicial,
                'dt_emissao <=' => $pFinal,
            ));


            if ($qEntrada) {

                $entrada[] = array(
                    'custo' => number_format($qEntrada->custo, 2),
                    'qtde_est' => $qEntrada->qtde_estoque,
                    'qtde_lcto' => $qEntrada->qtde_lcto,
                    'dt_ult_compra' => formata_data_banco_sem_hora($qEntrada->dt_ult_compra),
                );

                

            } else {

                $entrada[] = array(
                    'custo' => 0,
                    'qtde_est' => 0,
                    'qtde_lcto' => 0,
                    'dt_ult_compra' => '',
                );
            }


            // Saidas
            $qSaidas = $this->Produtos_model->Resumo_item_saida(array(
                'franquia' => $_SESSION['franquia'],
                'filial_id' => $_SESSION['idFilial'],
                'prod_id' => $prod_id,
                'situacao' => 1,
                'dt_venda >=' => $pInicial,
                'dt_venda <=' => $pFinal,
            ));


            if ($qSaidas) {

                $saidas[] = array(
                    'total' => number_format($qSaidas->total, 2),
                    'qtde_saida' => $qSaidas->qtde_saida,
                    'qtde_lcto' => $qSaidas->qtde_lcto,
                    'dt_ult_saida' => formata_data_banco_sem_hora($qSaidas->dt_ult_saida),
                );
            } else {

                $saidas[] = array(
                    'total' => 0,
                    'qtde_saida' => 0,
                    'qtde_lcto' => 0,
                    'dt_ult_saida' => '',
                );
    
            }

            $a = array(
                'entradas' => $entrada,
                'saidas'   => $saidas,
            );

            echo json_encode($a);
        }
    }

    public function entradas_historico_itens()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $prod_id   = $this->input->get('prod_id');

            $pInicial =$this->input->get('pInicial');
            $pFinal = $this->input->get('pFinal');

            // Entradas
            $qEntrada = $this->Produtos_model->Entrada_item_entradas(array(
                'estoque_ent_itens.franquia' => $_SESSION['franquia'],
                'estoque_ent_itens.filial_id' => $_SESSION['idFilial'],
                'estoque_ent_itens.prod_id' => $prod_id,
                'estoque_ent_itens.dt_emissao >=' => $pInicial,
                'estoque_ent_itens.dt_emissao <=' => $pFinal,
            ));

            if ($qEntrada) {
                foreach ($qEntrada as $row) {

                    $a[] = [
                        $row->controle,
                        $row->id_entrada,
                        $row->dt_emissao,
                        $row->fornecedor_nome_fantasia,
                        $row->preco_compras,
                        $row->preco_c,
                        $row->preco_vv,
                        $row->preco_vp,
                        $row->preco_va,
                        $row->lucro_unit,
                        $row->qtde,
                    ];
                }
            } else {

                $a[] = [
                    '0',
                    '0',
                    '',
                    '',
                    '',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                ];
            }

            $dadossangria = [
                'data' => $a
            ];

            echo json_encode($dadossangria);
        }
    }

    public function saidas_historico_itens()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Ação Não Permitida');
        } else {

            $prod_id   = $this->input->get('prod_id');

            $pInicial = $this->input->get('pInicial');
            $pFinal = $this->input->get('pFinal');

            // saidas
            $qSaidas = $this->Produtos_model->Saidas_item_saida(array(
                'vendas_produtos.franquia' => $_SESSION['franquia'],
                'vendas_produtos.filial_id' => $_SESSION['idFilial'],
                'vendas_produtos.prod_id' => $prod_id,
                'vendas_produtos.situacao' => 1,
                'vendas_produtos.dt_venda >=' => $pInicial,
                'vendas_produtos.dt_venda <=' => $pFinal,
            ));

            if ($qSaidas) {
                foreach ($qSaidas as $row) {

                    $a[] = [
                        $row->controle,
                        $row->venda_id,
                        $row->dt_venda,
                        $row->cliente_nome,
                        $row->preco_unit,
                        $row->qtde,
                        $row->total,
                    
                    ];
                }
            } else {

                $a[] = [
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                    '0',
                ];
            }

            $dadossangria = [
                'data' => $a
            ];

            echo json_encode($dadossangria);
        }
    }
}
