<?php

defined('BASEPATH') or exit('Ação não Permitida');

class ProdutosSeriais extends CI_Controller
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

        date_default_timezone_set('America/Sao_Paulo');

        $financeiro = $this->core_model->get_by_id('filial', array('franquia'=>$_SESSION['franquia'], 'filial_id'=>$_SESSION['idFilial']));

        if($financeiro->filial_ativo != 0){
            redirect('alertas/permissaoacesso/6/0');
        }

    }



    public function index()
    {

        $codprod = $this->input->get('produto');

        $data = array(
            'titulo' => 'Pesquisa de Cadastrados',
            'styles' => array(
                'vendor/datatables/dataTables.bootstrap4.min.css',
                'vendor/datatables/dataTables.bootstrap4.css'
            ),
            'scripts' => array(
                'vendor/datatables/jquery.dataTables.min.js',
                'vendor/datatables/dataTables.bootstrap4.min.js',
                'vendor/datatables/app.js',
                'js/demo/datatables-demo.js',
                'vendor/mask/jquery.mask.min.js',
                'vendor/mask/app.js',
                'js/produtos.js'
            ),
        );

        if ($codprod) {

            $dados = $this->core_model->get_all('produtos', array('franquia' => $_SESSION['franquia'], 'prod_id' => $codprod));

            if ($dados) {
                $data['produtos'] = $this->core_model->get_all('produtos', array('franquia' => $_SESSION['franquia'], 'prod_id' => $codprod));
                $data['dados_serial'] = $this->core_model->get_all_order('produtos_seriais', array('franquia' => $_SESSION['franquia'], 'filial_id' => $_SESSION['idFilial'], 'prod_id' => $codprod));
            }
        };

        $data['fornecedores'] = $this->core_model->get_fields('fornecedores', array('franquia' => $_SESSION['franquia']), array('fornecedor_id', 'fornecedor_nome_fantasia'));

        $this->load->view('layout/cadastros/header', $data);
        $this->load->view('produtos/seriais/index');
        $this->load->view('layout/cadastros/footer');
    }

    public function add()
    {



        $codprod = $this->input->post('prod_id');

        $this->form_validation->set_rules('serial', '', 'required|max_length[100]');

        if ($this->form_validation->run()) {

            $data = elements(
                array(
                    'prod_id',
                    'ean',
                    'chave_nfe',
                    'fornecedor_id',
                    'num_nfe_compras',
                    'dt_nfe_entrada',
                    'obs'
                ),
                $this->input->post()
            );

            $data['franquia'] = $_SESSION['franquia'];
            $data['filial_id'] = $_SESSION['idFilial'];
            $data['status'] = 'Disponivel';
            $data['user_id_entrada'] = $this->session->userdata('user_id');


            $serial = $this->input->post('serial');
            $linhas = explode("\n", $serial);

            foreach ($linhas as $nome) {

                $data['serial'] = strtoupper($nome);

                $data = html_escape($data);

                $this->core_model->insert('produtos_seriais', $data);
            }

            redirect('ProdutosSeriais/index/?produto=' . $codprod);
        };
    }

    public function del()
    {
        $prod_id = $this->input->get('prod_id');
        $controle = $this->input->get('controle');
        if (!$prod_id || !$this->core_model->get_by_id('produtos_seriais', array('controle' => $controle))) {
            $this->session->set_flashdata('error', 'Serial não localizado');
            redirect('ProdutosSeriais/index/?produto=' . $prod_id);
        } else {

            $this->core_model->delete('produtos_seriais', array('controle' => $controle));
            redirect('ProdutosSeriais/index/?produto=' . $prod_id);
        }
    }

    public function baixa()
    {

        $codprod = $this->input->post('prod_id');

        $this->form_validation->set_rules('tipo_saida', '', 'required');

        if ($this->form_validation->run()) {

            $data = elements(
                array(
                    'chave_nfe_sai',
                    'pedido_id',
                    'tipo_saida',
                ),
                $this->input->post()
            );

            $data['status'] = 'Baixado';
            if($this->input->post('motivo_status') != ''){
                $data['motivo_status'] = strtoupper($this->input->post('motivo_status'));
            } else {

                if($this->input->post('tipo_saida') == 'Venda'){
                    $data['motivo_status'] = strtoupper('Vendido Fatura nº '.$this->input->post('pedido_id'));
                }
                if($this->input->post('tipo_saida') == 'Transferencia'){
                    $data['motivo_status'] = strtoupper('Transferido Transf. nº '.$this->input->post('pedido_id'));
                }

                
            }
            $data['dt_saida'] = date('Y-m-d');
            $data['user_id_saida'] = $this->session->userdata('user_id');

            $data = html_escape($data);

            $this->core_model->update('produtos_seriais', $data, array('controle'=>$this->input->post('controle')));

            redirect('ProdutosSeriais/index/?produto=' . $codprod);
        };
    }
};
