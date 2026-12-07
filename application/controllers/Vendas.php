<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Entities\Associado;
use App\Entities\Venda;
use App\Entities\Vendaprocedimento;
use App\Entities\Clinicafatura;

use Dompdf\Dompdf;

class Vendas extends BaseController
{

    private $associadoModel;
    private $procedimentoModel;
    private $convenioModel;
    private $prospectoModel;
    private $medicoModel;
    private $vendaModel;
    private $vendaprocedimentosModel;
    private $filialModel;
    private $usuarioModel;
    private $clinicaModel;
    private $funcionarioModel;
    private $especialidadesModel;

    public function __construct(){
        $this->associadoModel    = new \App\Models\AssociadosModel();
        $this->procedimentoModel = new \App\Models\ProcedimentosModel();
        $this->filialModel       = new \App\Models\FilialModel();
        $this->convenioModel     = new \App\Models\ConveniosModel();
        $this->prospectoModel    = new \App\Models\ProspectosModel();
        $this->medicoModel       = new \App\Models\MedicosModel();
        $this->vendaModel        = new \App\Models\VendasModel();
        $this->vendaprocedimentosModel = new \App\Models\VendaprocedimentosModel();
        $this->usuarioModel      = new \App\Models\UsuarioModel();
        $this->clinicaModel      = new \App\Models\ClinicaModel();
        $this->funcionarioModel  = new \App\Models\FuncionariosModel();
        $this->especialidadesModel = new \App\Models\EspecialidadesModel();
        $this->clinicasfaturaModel = new \App\Models\ClinicafaturaModel();
        $this->clinicafilialModel = new \App\Models\ClinicasfilialModel();
        
        service('cobranca')->cobranca();
        service('permissaofilial')->permissaofilial();

        $this->session = \Config\Services::session();
    }

    public function index()
    {

        if(permissao_user('acessa_faturas')->acessa_faturas != 1){
            return redirect(    )->to(site_url('alertas/permissaoacesso/1/5'));
        }

        // prepara a view index
             $condicaoUnidade = [
                'franquia' => session()->get('franquia'),
                'filial_id' => session()->get('filial_id')
            ];
    
            $unidade = $this->filialModel->where($condicaoUnidade)->withDeleted(true)->first();
            $configHeader = [
                'style' => [
                    'assets/css/vendas.css',
                ],
                'titulo' => 'Controle de Atendimentos - Faturamento',
                'unidade'=> $unidade
            ];
            $configFooter = [
                'scripts' => [
                    'assets/js/vendas/index.js',
                    'assets/js/vendas/pgto.js',
                    'assets/js/busca-enderecos.js',
                    'assets/js/login/busca-usuario.js',
                    'assets/js/agenda/calendario.js'
            
                ],
            ];


            $condicaoConvenio = [
                'franquia' => session()->get('franquia')
            ];

            $convenios = $this->convenioModel
                             ->where($condicaoConvenio)
                             ->withDeleted(true)
                             ->orderBy('nome', 'ASC')
                             ->findALL();

            $prospecto = $this->prospectoModel
                              ->withDeleted(true)
                              ->findALL();

            $medicos   = $this->medicoModel
                              ->where([
                                'franquia'=>session()->get('franquia'),
                                'filial_id' => session()->get('filial_id')
                              ])
                              ->withDeleted(true)
                              ->findALL();

            $clinicas  = $this->clinicaModel
                              ->select('clinica_id, clinica_fantasia')                  
                              ->where([
                                'franquia'=>session()->get('franquia'),
                                'filial_id'=>session()->get('filial_id')
                              ])
                              ->withDeleted(true)
                              ->orderBy('clinica_fantasia','ASC')
                              ->findALL();                  

            $especialidades = $this->especialidadesModel->findALL();

            $dados = [
                'convenios'  => $convenios,
                'prospectos' => $prospecto,
                'medicos'    => $medicos,
                'clinicas'   => $clinicas,
                'especialidades' => $especialidades,
                'view_custos' => permissao_user('venda_view_custos')->venda_view_custos,
            ];
                    

            $chave = 'orcamento';
            if (array_key_exists($chave, session()->get())) {
                $dados['orcamento'] = session()->get('orcamento');
            } else {
                $dados['orcamento'] = 0;
            }

            return view('Layout/header', $configHeader)
                 . view('vendas/index', $dados)
                 . view('Layout/footer', $configFooter);
    
    
    }

    public function faturarProcedimentos(){
     
        if(!$this->request->isAJAX()){
            return redirect()->back();
        }

        // recebe os dados vindos do front-end
        $post = $this->request->getPOST();


        // retorna o token do Codeigniter
        $retorno['token'] = csrf_hash();

        // Montando Objeto para atualizar ou cadastrar o Associado
        $dados_associado = [];
        $dados_associado['controle']      = $post['associado_controle'];
        $dados_associado['franquia']      = session()->get('franquia');
        $dados_associado['id']            = $post['associado_id'];
        $dados_associado['rg']            = $post['rg'];
        $dados_associado['cpf']           = $post['cpf'];
        $dados_associado['nome']          = strtoupper($post['nome']);
        $dados_associado['dt_nascimento'] = $post['dt_nascimento'];
        $dados_associado['sexo']          = $post['sexo'];
        $dados_associado['email']         = $post['email'];
        $dados_associado['prospecto_id']  = $post['prospecto_id'];
        $dados_associado['cep']           = $post['cep'];
        $dados_associado['cidade']        = $post['cidade'];
        $dados_associado['uf']            = $post['uf'];
        $dados_associado['endereco']      = $post['endereco'];
        $dados_associado['bairro']        = $post['bairro'];
        $dados_associado['ibge']          = $post['ibge'];
        $dados_associado['fone_celular']  = $post['fone_celular'];
        $dados_associado['situacao']      = 1;

        if($dados_associado['controle'] != ''){
            // Atualização de Cadastro de Associado

            $ultId_associado = $post['associado_id'];
            $this->associadoModel->save($dados_associado);

        } else {
            // Cadastrando novo Associado

            $ultId_associado = $this->associadoModel->ultRegistro();
            $ultId_associado = $ultId_associado->id + 1;
    
            $dados_associado['id']       =  $ultId_associado;
            $dados_associado['filial_id'] = session()->get('filial_id');
    
            // criando novo objeto da entindade
            $Associado = new Associado($dados_associado);
    
            $this->associadoModel->save($Associado);

        }


        // extrai quantidades
        $qtde_procedimentos = count($post['procedimento_id']);
        $qtde_parceiros     = count($post['parceiro_id']);

        $tipo_pgto = $post['tipo_pgto'];
        $qtde_pgto = count($tipo_pgto);

        $vlr = $post['vlr'];

        $vpix      = 0;
        $vdinheiro = 0;
        $vcartao   = 0;
        $vcartao_debito = 0;
        $vboleto   = 0;
        $vconvenio = 0;

        for ($i = 0; $i < $qtde_pgto; $i++) {
            if ($tipo_pgto[$i] == 'pix') {
                $vpix += floatval(str_replace(',', '', $vlr[$i]));
            }
            if ($tipo_pgto[$i] == 'dinheiro') {
                $vdinheiro +=  floatval(str_replace(',', '', $vlr[$i]));
            }
            if ($tipo_pgto[$i] == 'boleto') {
                $vboleto += floatval(str_replace(',', '', $vlr[$i]));
            }
            if ($tipo_pgto[$i] == 'cartao-credito') {
                $vcartao += floatval(str_replace(',', '', $vlr[$i]));
            }
            if ($tipo_pgto[$i] == 'cartao-debito') {
                $vcartao_debito += floatval(str_replace(',', '', $vlr[$i]));
            }
            if ($tipo_pgto[$i] == 'convenio') {
                $vconvenio += floatval(str_replace(',', '', $vlr[$i]));
            }
        }

        $proc_total = 0;
        $proc_desc  = 0;
        $proc_total_pagar = 0;

        for($i = 0; $i < $qtde_procedimentos; $i++){
            $proc_total += floatval(str_replace(',', '', $post['total'][$i])) + floatval(str_replace(',', '', $post['vdesconto'][$i])) ;
            $proc_desc  += floatval(str_replace(',', '', $post['vdesconto'][$i]));
            $proc_total_pagar += floatval(str_replace(',', '', $post['total'][$i]));
        }

        // prepara o Objeto de Vendas para Gravar
        $dados_venda = [];
        $dados_venda['controle']     = '';
        $dados_venda['franquia']     = session()->get('franquia');
        $dados_venda['filial_id']    = session()->get('filial_id');
        $dados_venda['user_id']      = $post['user_id']; 
        $dados_venda['associado_id'] = $ultId_associado;
        $dados_venda['convenio_id']  = $post['convenio_id'];
      
        $dados_venda['qtde_procedimentos'] = $qtde_procedimentos;
        $dados_venda['qtde_parceiros']     = $qtde_parceiros;
        $dados_venda['dinheiro']       = $vdinheiro;
        $dados_venda['cartao_credito'] = $vcartao;
        $dados_venda['cartao_debito']  = $vcartao_debito;
        $dados_venda['pix']            = $vpix;
        $dados_venda['convenio']       = $vconvenio;
        $dados_venda['boleto']         = $vboleto;
        $dados_venda['total']          = $proc_total;
        $dados_venda['desconto']       = $proc_desc;
        $dados_venda['total_pagar']    = $proc_total_pagar;

        // gravar dados da venda
        $ultId = $this->vendaModel->ultRegistro();
        $ultId = $ultId->id + 1;
    
        $dados_venda['num_fat']       =  $ultId;
    
        // criando novo objeto da entindade para gravar a Venda
        $Venda = new Venda($dados_venda);

        if($this->vendaModel->save($Venda)){

            // preparando objeto procedimentos para gravar
            for($i = 0; $i < $qtde_procedimentos; $i++){


                $dados_procedimentos = [];
                $dados_procedimentos['franquia']        = session()->get('franquia');
                $dados_procedimentos['filial_id']       = session()->get('filial_id');
                $dados_procedimentos['user_id']         = $post['user_id'];
                $dados_procedimentos['num_fat']         = $ultId;
                $dados_procedimentos['parceiro_id']     = $post['parceiro_id'][$i];
                $dados_procedimentos['associado_id']    = $ultId_associado;
                $dados_procedimentos['convenio_id']     = $post['convenio_id'];
                $dados_procedimentos['procedimento_id'] = $post['procedimento_id'][$i];
                $dados_procedimentos['medico_id']       = $post['medico_id'][$i];
                $dados_procedimentos['qtde']            = $post['qtde'][$i];
                $dados_procedimentos['pfinal']          = $post['pfinal'][$i];
                $dados_procedimentos['pcusto']          = $post['pcusto'][$i];
                $dados_procedimentos['ptotal']          = floatval( $post['pfinal'][$i]) * intval($post['qtde'][$i]);
                $dados_procedimentos['desconto']        = $post['vdesconto'][$i];
                $dados_procedimentos['lucro']           = $post['lucro'][$i];
                $dados_procedimentos['total_pagar']     = floatval($post['total'][$i]);
                $dados_procedimentos['total_custo']     = floatval($post['pcusto'][$i]) * intval($post['qtde'][$i]);
                $dados_procedimentos['total_lucro']     = floatval($post['lucro'][$i]) * intval($post['qtde'][$i]);
                $dados_procedimentos['dt_agenda']       = $post['dt_agenda'][$i];
                $dados_procedimentos['hr_agenda']       = $post['hr_agenda'][$i];
                
                // criando novo objeto da entindade para gravar a Venda
                $Procedimento = new vendaprocedimento($dados_procedimentos);
                    
                $this->vendaprocedimentosModel->save($Procedimento);

                $chave = 'orcamento';
                if (array_key_exists($chave, session()->get())) {

                   // Apaga o Orcamento 

                   $controllerOrcamento = new \App\Controllers\Orcamentos();
                   $removeOrcamento = $controllerOrcamento->delpelavenda(session()->get($chave));

                   $this->session->remove($chave);

                };


            }

            $retorno['tem_erro'] = false;
            $retorno['num_fat'] = $ultId;
            $retorno['msg'] = 'Dados Gravados com Sucesso!';
           
        } else {

            $retorno['tem_erro'] = true;
            $retorno['num_fat'] = 0;
            $retorno['msg'] = 'Erro ao Faturar Procedimento!';
            $retorno['validacao'] = $this->vendaModel->errors();

        }     
      
        return $this->response->setJSON($retorno);

    }

    /**
    * Funcoes de consultas
    */

    public function imprimir(){
        $num_fat = $this->request->getGET('fatura');

        // prepara a view index
        $condicaoUnidade = [
            'franquia' => session()->get('franquia'),
            'filial_id' => session()->get('filial_id')
        ];

        $unidade = $this->filialModel->where($condicaoUnidade)->withDeleted(true)->first();
        $configHeader = [
            'style' => [
                'assets/css/vendas.css',
            ],
            'titulo' => 'Controle de Atendimentos - Faturamento',
            'unidade'=> $unidade
        ];
        $configFooter = [
            'scripts' => [
                'assets/js/vendas/index.js',
                'assets/js/vendas/pgto.js',
                'assets/js/vendas/imprimir.js',
                'assets/js/agenda/calendario.js',
            ],
        ];

        $condicaoVenda = [
            
            'num_fat'   => $num_fat,
        ];


        $venda = $this->vendaModel
                      ->buscar_venda($condicaoVenda);

        $procedimentos = $this->vendaprocedimentosModel->listarprocedimentosvenda($venda->num_fat);


        // gerar guias de atendimento
      
        $this->gerarAtendimento($num_fat);
        $vendaGuias = $this->vendaprocedimentosModel->agruparProcedimentosParceiros($num_fat);

        $dados = [
            'venda'         => $venda,
            'procedimentos' => $procedimentos,
            'guias'         => $vendaGuias
        ];

        
        return view('Layout/header', $configHeader)
             . view('vendas/imprimir', $dados)
             . view('Layout/footer', $configFooter);

    }

    public function buscarprocedimento(){

        $descricao = $this->request->getGET('descricao');


        if($descricao){

            $condicao = [
                'procedimentos.franquia'            => session()->get('franquia'),
                'procedimentos_parceiros.franquia' => session()->get('franquia'),
                'procedimentos.filial_id'           => session()->get('filial_id'), 
                'procedimentos_parceiros.filial_id' => session()->get('filial_id'), 
            ];

            $resultado = $this->procedimentoModel->procedimentos_qtde_parceiros($condicao,$descricao);

            $data = []; 

            foreach($resultado as $ln){
                $data[] = [
                    "id"              => esc($ln->id),
                    "descricao"       => esc($ln->descricao),
                    "acoes"           => 
                                        "<button type ='button' 
                                                 title='Parceiros que Executam este Procedimento' 
                                                 class='btn-pesq-parceiros-procedimentos btn btn-sm btn-success'>
                                                 <i class='fa-solid fa-magnifying-glass'>
                                                 </i>&nbsp;Parceiros&nbsp;
                                        </button>"
                    
                ];
            }

            $retorno = [
                'data' => $data
            ];


            return $this->response->setJSON($retorno); 
        
        }
    }

    public function buscarAssociado(){
        
        $parametro = $this->request->getGET('nome');

        if($parametro){

            $resultado = $this->associadoModel
                            ->where('franquia', session()->get('franquia'))
                            ->like('nome', $parametro, 'both')
                            ->findALL();


                foreach($resultado as $ln){
                    $data[] = [
                    'nome'     => esc($ln->nome),
                    'cpf'     => esc($ln->cpf),
                    'fone_celular'     => esc($ln->fone_celular),
                    'cidade'     => esc($ln->cidade).'/'.esc($ln->uf),
                    'bairro'     => esc($ln->bairro),
                    'situacao' => ($ln->situacao == true ? '<i class="fa fa-unlock text-success" aria-hidden="true"></i>&nbsp;Ativo' : '<i class="fa fa-lock text-danger" aria-hidden="true"></i>&nbsp;<span class="text-warning">Inativo</span>' ),
                    'acoes'    => 
                        "<button title='Usar Registro' class='btn-add-associado-venda' value=".$ln->controle." '><i class='bi bi-database-fill-add'></i>&nbsp;<span class='rotulo_link'>Adicionar</span></button>"
                    ];
                }

        
            $retorno = [
                'data' => $data
            ];

            return $this->response->setJSON($retorno); 

            
        }
    }

    public function gerarAtendimento($num_fat){

        $vendaGuias = $this->vendaprocedimentosModel->agruparProcedimentosParceiros($num_fat);

        foreach($vendaGuias as $linha){
            // se nao houver o atendimento gerar o Atendimento 
            
           if($linha->atendimento == '0'){
      
              $gerarGuia = rand( 10000000, 99999999 );

              $condicaoUpdate = [
                  'franquia'  => session()->get('franquia'),
                  'filial_id' => session()->get('filial_id'), 
                  'num_fat'   => $linha->num_fat, 
                  'parceiro_id' => $linha->parceiro_id 
              ];

              $qryProcedimentos = $this->vendaprocedimentosModel
                                       ->where($condicaoUpdate)
                                       ->withDeleted()
                                       ->findALL();
                           
              foreach($qryProcedimentos as $lnAtualiza){

                
                   $AtualizaProcedimento = $this->vendaprocedimentosModel->where(['controle'=>$lnAtualiza->controle])->withDeleted(true)->first();
                  
                   $AtualizaProcedimento->atendimento =  $gerarGuia;

                    // criando novo objeto da entindade para gravar a Venda
                    $this->vendaprocedimentosModel->save($AtualizaProcedimento);

              }                        
           }

        } 


    }

    public function gerarFaturaParceiro($parceiro_id){

        $faturas = $this->clinicasfaturaModel->where([
            'franquia'   => session()->get('franquia'),
            'filial_id'  => session()->get('filial_id'),
            'clinica_id' => $parceiro_id,
            'situacao'   => '0'
        ])->first();
        
        if($faturas == ''){ // se não encontrou fatura em aberto, abrir... 
           
            $numFatura = rand( 100000000, 999999999 );

            $faturas = $this->clinicasfaturaModel->where([
                'franquia'   => session()->get('franquia'),
                'filial_id'  => session()->get('filial_id'),
                'clinica_id' => $parceiro_id,
                'num_fat'   => $numFatura
            ])->first();
            
            while ($faturas != ''):
                $numFatura = rand( 100000000, 999999999 );
                $faturas = $this->clinicasfaturaModel->where([
                    'franquia'   => session()->get('franquia'),
                    'filial_id'  => session()->get('filial_id'),
                    'clinica_id' => $parceiro_id,
                    'num_fat'   => $numFatura
                ])->first();
            endwhile;

            // prepara objeto para gravar nova fatura
            $aObjFatura = [
                'franquia'   => session()->get('franquia'),
                'filial_id'  => session()->get('filial_id'),
                'clinica_id' => $parceiro_id,
                'num_fat'    => $numFatura,
                'dt_inicial' => date('Y-m-d'),
                'dt_final'   => '0000-00-00',
                'dt_pgto'    => '0000-00-00',
                'qtde_atendimentos' => 0
            ];

            $objFatura = new Clinicafatura($aObjFatura);
    
            $this->clinicasfaturaModel->save($objFatura);

            return $numFatura;

        } else {
            return $faturas->num_fat;
        }

    }

    public function pdfpedido()
    {

        if(permissao_user('venda_imp_pedido')->venda_imp_pedido != 1){

            return redirect()->to(site_url('alertas/permissaoacesso/1/5'));

        }  


        $num_fat = $this->request->getGET('fatura');
  

        $condicaoVenda = [
            'franquia'  => session()->get('franquia'),
            'filial_id' => session()->get('filial_id'),
            'num_fat'   => $num_fat,
        ];


        if (!$num_fat) {
            exit('Faturamento Não localizado!');
        } else {

            $filial = $this->filialModel->where(['franquia'=>session()->get('franquia'), 'filial_id'=>session()->get('filial_id')])->first();

            $condicaoVenda = [
                'num_fat'   => $num_fat,
            ];
    
            $venda = $this->vendaModel
                          ->buscar_venda($condicaoVenda);
    
            $procedimentos = $this->vendaprocedimentosModel->listarprocedimentosvenda($num_fat);

            $convenio = $this->convenioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->convenio_id])->first();

            $cliente = $this->associadoModel
                            ->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->associado_id])
                            ->first();

            $pathlogo = site_url('/assets/img/logo.png');
            // $pathlogo = path_servidor('public/assets/logo.png');

           

           $vendedor = $this->usuarioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->user_id])->first();

            $file_name = 'Fatura&nbsp;' . $num_fat . '_' . $_SESSION['franquia'] . '_' . $_SESSION['filial_id'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Pedido</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table width="100%"> ';
            $html .=           '<tr>';

            $html .=              '<td style="width:60%; font-size:12px; border:1px solid; text-align:center" colspan="5">'
                . '<img src="' . $pathlogo . '"  style="width:150px; margin-top:1%"/><br/><br/>'
                . ' <strong style="font-size:12; !important"> '.$filial->filial_razao_social.'</strong><br/>'
                . ' CNPJ: ' . $filial->filial_cnpj . '<br/>'
                . ' Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' Email: &nbsp;' . $filial->filial_email . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=' <td style="width: 30%; font-size:14px; border:1px solid"> '
                . '    <strong style="font-size:14px;">   ' . $filial->filial_nome_fantasia . '</strong><br/>'
                . '    <strong> Fatura.  ' . $venda->num_fat . '</strong><br/>'
                . '    <strong> Data : ' . data_sem_hora($venda->criado_em) . '</strong><br/>'
                . '    <strong> Vend.: ' . $vendedor->first_name . ' '.$vendedor->last_name 
                . '</td>';

            $html .=            '</tr>';



            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="text-align:Center; font-size:12px; border:1px solid"> '

                . '<strong>Cliente: ' . $cliente->id . '&nbsp;-' . strtoupper($cliente->nome) . '</strong><br/>'
                . 'CPF: ' . $cliente->cpf . '&nbsp; RG:' . $cliente->rg . 'Fone: ' . $cliente->fone_celular . '<br/>'
                . 'End: ' . $cliente->endereco . '&nbsp; Bairro:' . $cliente->bairro . '&nbsp; Cidade:' . $cliente->cidade . '/' . $cliente->uf
                . '</td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">'
                . '<div style="border: 1px solid white">'
                . '<p>'
           
                . '<p><div style="float:left; width:15%">Convênio:</div> <div style="float:left; width:70%; text-align:left; ">'.$convenio->nome.' </div></p><br>'
                . '<p style="margin-top -2%"><div style="float:left; width:10%">Convênio:</div> <div style="float:left; width:30%; text-align:right; "> ' . number_format($venda->convenio,2) . '</div> <div style="float:left; margin-left:10%; width:28%; text-align:left; ">Cartao Debito:</div><div style="float:left; width:25%; text-align:right; margin-left: -5%"> ' . number_format($venda->cartao_debito,2) . '</div></p>'
                . '<p style="margin-top -10%"><div style="float:left; width:10%">Dinheiro:</div> <div style="float:left; width:30%; text-align:right; ">' . number_format($venda->dinheiro,2) . '</div> <div style="float:left; margin-left:10%; width:28%; text-align:left; ">Cartao Credito:</div><div style="float:left; width:25%; text-align:right; margin-left: -5%"> ' . number_format($venda->cartao_credito,2) . '</div></p>'
                . '<p><div style="float:left; width:10%">Pix..........:</div> <div style="float:left; width:30%; text-align:right; "> ' . number_format($venda->pix,2) . '</div> </p><br>'
                . '</p>'
                . '</div>'

                . '</td>';


            $html .=               '<td colspan="3" style="font-size:14px; border:1px solid">'
                . '<div style="border: 1px solid white">'
                . ''
                . '<p><div style="float:left; width:50%">Total Pedido....:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right; " > ' . number_format($venda->total,2) . '</div></p><br>'
                . '<p><div style="float:left; width:50%">Descontos.........:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right; "> ' . number_format($venda->desconto,2) . '</div></p> <br>'
                . '<p><div style="float:left; width:50%">Total a Pagar....:&nbsp;&nbsp;R$</div> <div style="float:left; width:45%; text-align:right;"> ' . number_format($venda->total_pagar,2) . '</div></p> <br/>'
                . ''
                . '</div>'
                . '</td>';
            $html .=            '</tr>';


            $html .=            '<tr>';
            $html .=               '<td width="3%" style="border:1px solid; font-size:12px">Codigo</td>';
            $html .=               '<td width="37%" style="text-align:center; border:1px solid">Exame/Procedimento</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">P.Unit.</td>';
            $html .=               '<td width="4%" style="text-align:center; border:1px solid">Desc.</td>';
            $html .=               '<td width="10%" style="text-align:center; border:1px solid">Total</td>';
            $html .=               '<td width="40%" style="text-align:center; border:1px solid">Agendamento</td>';
            $html .=             ' </tr>';


            foreach ($procedimentos as $produtos) {

                $html .=    '<tr>';
                $html .=       '<td width="4%" style="text-align:center; font-size:12px; border:1px solid">' . $produtos->procedimento_id . '</td>';
                $html .=       '<td width="36%" style="font-size:12px; border:1px solid">' . $produtos->descricao . '</td>';
                $html .=       '<td width="4%" style="text-align:right;  font-size:12px; border:1px solid">' . number_format($produtos->ptotal, 2) . '</td>';
                $html .=       '<td width="10%" style="text-align:right;  font-size:12px; border:1px solid">' . number_format($produtos->desconto, 2) . '</td>';
                $html .=       '<td width="4%" style="text-align:right;   font-size:12px; border:1px solid">' . number_format($produtos->total_pagar, 2) . '</td>';
                $html .=       '<td width="40%" style="text-align:center;  font-size:12px; border:1px solid">' .  $produtos->dt_agenda . '&nbsp;&nbsp;' . $produtos->hr_agenda . '</td>';
                $html .=    '</tr>';
            }

            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">';
            $html .=               '<div style="margin-top: -10%"><strong>Observação:</strong>';
            $html .=                $venda->obs .'</div>';

            $html .=            '</td>';


            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">';
            $html .=                        '<p><div style="float:left; width:100%">Estou ciente e acordado com a aquisição dos procedimentos acima relacionados, forma de pagamento e o Agendamento para realizar o procedimento!</div></p><br/><br/><br/><br/><br/><br/>'
                . '<p><div style="float:left; width:100%; border-top-width:1px; border-top-style:solid; border-top-color:#ddd; text-align:center">Assinatura do Cliente</div></p> <br/>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';



            $dompdf = new Dompdf(['enable_remote'=> true]);
            $dompdf->loadHtml($html);

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4', 'portait');

            // Render the HTML as PDF
            $dompdf->render();

            // Output the generated PDF to Browser
            $dompdf->stream("Fatura-$venda->controle.pdf",['Attachment'=>false]);

            exit();
        
        }
    }


    public function buscar_procedimentos_guia_agendamento(){
        if(!$this->request->isAJAX()){
            return redirect()->back();
        }

        $guia = $this->request->getGET('guia');

        $procedimentos = $this->vendaprocedimentosModel->listarprocedimentosguia($guia);

        $data = []; 

        foreach($procedimentos as $ln){
           $data[] = [
              'descricao'     => esc($ln->descricao),
           ];
        }


        $retorno = [
            'data' => $data
        ];


        return $this->response->setJSON($retorno);    


    }

    public function pdfguias()
    {

        if(permissao_user('venda_imp_contrato')->venda_imp_contrato != 1){

            return redirect()->to(site_url('alertas/permissaoacesso/1/5'));

        }  

        $guia = $this->request->getGET('guia');

        $procedimentos = $this->vendaprocedimentosModel->listarprocedimentosguia($guia);
        
        $num_fat = $procedimentos[0]->num_fat;
        $clinica_id = $procedimentos[0]->parceiro_id;

        $condicaoVenda = [
            'franquia'  => session()->get('franquia'),
            'filial_id' => session()->get('filial_id'),
            'num_fat'   => $num_fat,
        ];


        if (!$num_fat) {
            exit('Atendimento Não localizado!');
        } else {

            $filial = $this->filialModel->where(['franquia'=>session()->get('franquia'), 'filial_id'=>session()->get('filial_id')])->first();

            $condicaoVenda = [
                'num_fat'   => $num_fat,
            ];
    
            $venda = $this->vendaModel
                          ->buscar_venda($condicaoVenda);

            if($venda->situacao_pgto != "2")
            return redirect()->to(site_url('alertas/permissaoacesso/3/0'));
                  
    
            
            $convenio = $this->convenioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->convenio_id])->first();

            $cliente = $this->associadoModel
                            ->where(['franquia'=>session()->get('franquia'), 
                                     'id'=>$venda->associado_id,
                                     'filial_id' => session()->get('filial_id')])
                            ->first();

           $vendedor = $this->usuarioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->user_id])->first();
           $parceiro = $this->clinicaModel->where([
                       'franquia'=>session()->get('franquia'), 
                       'clinica_id'=>$clinica_id,
                       'filial_id'=> session()->get('filial_id')
                       ])->first();


            $file_name = 'Fatura&nbsp;' . $num_fat . '_' . $_SESSION['franquia'] . '_' . $_SESSION['filial_id'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<style>';
            $html .=       ' @page{ '
                  .        ' margin-top: 15%;'
                  .        ' margin-bottom: 40%;'
                  .        '}';
            $html .=       ' table{ '
                    .        ' margin-left: auto;'
                    .        ' margin-right: auto;'
                    .        '}';      
            $html .=       '<style>';    
            $html .=       '<title>Guia de Atendimento</title>';
            $html .=   '</head>';
            $html .=   '<body style="text-align:center">';

            

            if($filial->filial_id == 1){
                $html .=        '<table width="70%"';    
            } else {
                $html .=        '<table width="100%" style="margin-top:15%"> ';
            }
            
            $html .=           '<tr>';

            $html .=              '<td style="width:60%; font-size:12px; border:1px solid; text-align:center" colspan="2">'
            . ' <p align="center" style="font-size:large">GUIA DE ENCAMINHAMENTOS</p>'

            . '<strong>Cliente: ' . $cliente->id . '&nbsp;-' . strtoupper($cliente->nome) . ' Nascido em: '.data_sem_hora($cliente->dt_nascimento).'</strong><br/>'
            . '<span style="font-size:10px">CPF: &nbsp; ' . $cliente->cpf . '&nbsp; RG:&nbsp;' . $cliente->rg . '&nbsp; Fone: ' . $cliente->fone_celular . '<br/>'
            . 'End: &nbsp; ' . $cliente->endereco . '&nbsp; Bairro: &nbsp;' . $cliente->bairro . '&nbsp; Cidade: &nbsp;' . $cliente->cidade . '/' . $cliente->uf . '<br/>'
                . '</span></td>';

            $html .=' <td style="width: 40%; font-size:14px; border:1px solid"> '
                . '    <strong style="font-size:14px;">   ' . $filial->filial_nome_fantasia . '</strong><br/>'
                . '    <strong> Nº Guia: </strong>  <strong style="color:red"> ' . $guia . '</strong><br/>'
                . '    <strong> Data : ' . data_sem_hora($venda->criado_em) . '</strong><br/>'
                . '</td>';

            $html .=            '</tr>';



            $html .=            '<tr>';
            $html .=                '<td colspan="3" style="text-align:Center; font-size:12px; border:1px solid"> '

                . '<strong>Parceiro: ' . strtoupper($parceiro->clinica_razao) .'&nbsp;&nbsp;(' . strtoupper($parceiro->clinica_fantasia) . ')</strong><br/>'
                . '<span style="font-size:10px">End: ' . $parceiro->clinica_endereco . '&nbsp; Bairro:&nbsp;' . $parceiro->clinica_bairro . '&nbsp; Cidade: &nbsp;' . $parceiro->clinica_xmunicipio . '/' . $parceiro->clinica_uf
                . '&nbsp;Fone: ' . $parceiro->clinica_fone . '<br/>'
                . '</span></td>';

            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=               '<td width="3%" style="border:1px solid; font-size:12px">Codigo</td>';
            $html .=               '<td width="60%" style="text-align:center; border:1px solid">Exame/Procedimento</td>';
            $html .=               '<td width="40%" style="text-align:center; border:1px solid">Agendamento</td>';
            $html .=             ' </tr>';


            foreach ($procedimentos as $produtos) {

                $html .=    '<tr>';
                $html .=       '<td width="4%" style="text-align:center; font-size:12px; border:1px solid">' . $produtos->procedimento_id . '</td>';
                $html .=       '<td width="60%" style="font-size:12px; border:1px solid">' . $produtos->descricao . '</td>';
                $html .=       '<td width="40%" style="text-align:center;  font-size:12px; border:1px solid">' . data_sem_hora($produtos->dt_agenda) . ' &nbsp;&nbsp;' . $produtos->hr_agenda . '</td>';
                $html .=    '</tr>';
            }

            $html .=            '<tr>';
            $html .=               '<td colspan="3" style="font-size:12px; border:1px solid">';
            $html .=                        '<p><div style="float:left; width:100%">Estou ciente e acordado com a aquisição dos procedimentos acima relacionados, forma de pagamento e o Agendamento para realizar o procedimento!</div></p><br/><br/><br/>'
                . '<p><div style="float:left; width:100%; margin-left:15%">Assinatura do Cliente</div></p> <br/>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';



            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4', 'portait');

            // Render the HTML as PDF
            $dompdf->render();

            // Output the generated PDF to Browser
            $dompdf->stream("Guia-$venda->controle.pdf",['Attachment'=>false]);

            exit();

          //  $this->pdf->createPDF($html, $file_name, false);
          //  echo $html;

        }
    }

    public function buscaratendimento($controle = NULL){

        $dados = $this->vendaModel->where(['franquia'=>session()->get('franquia'), 'controle'=>$controle])->first();
        $associado = $this->associadoModel->where(['franquia'=>session()->get('franquia'),
                                                   'id'=>$dados->associado_id])
                                          ->first();         


        $retorno = [
            'associado' => strtoupper($associado->nome),
            'total'    => number_format($dados->total_pagar,2),
            'dinheiro' => number_format($dados->dinheiro,2),
            'pix'      => number_format($dados->pix,2),
            'credito'  => number_format($dados->cartao_credito,2),
            'debito'   => number_format($dados->cartao_debito,2),
            'convenio' => number_format($dados->convenio,2),
            'boleto' => number_format($dados->boleto,2)
        ];

        return $this->response->setJSON($retorno); 

    }

    public function recibopgto()
    {

        $num_fat = $this->request->getGET('fatura');

        $filial = $this->filialModel->where(['franquia'=>session()->get('franquia'), 'filial_id'=>session()->get('filial_id')])->first();

        $condicaoVenda = [
            'num_fat'   => $num_fat,
        ];

        $venda = $this->vendaModel
                      ->buscar_venda($condicaoVenda);

        
        if($venda->situacao_pgto != "2")
        return redirect()->to(site_url('alertas/permissaoacesso/3/0'));



        $convenio = $this->convenioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->convenio_id])->first();

        $cliente = $this->associadoModel
                        ->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->associado_id])
                        ->first();

        $pathlogo = path_servidor('/public/assets/img/logo.png');
        // $pathlogo = path_servidor('public/assets/logo.png');

       $vendedor = $this->usuarioModel->where(['franquia'=>session()->get('franquia'), 'id'=>$venda->user_id])->first();


        $parametros = [
            
                'tipo_doc' => 'CPF',
                'doc' => $cliente->cpf,
                'nome_cliente' => $cliente->nome,
                'vlr' => number_format($venda->total_pagar),
                'referente' => 'Faturamento de Procedimetos, Fatura Nº ' . $venda->num_fat . ' Emitida em: '. data_com_hora($venda->criado_em) ,
                'tipoimpressao' => 'A4',
                'usuario' => $vendedor->first_name . ' '. $vendedor->last_name,
                'tipo_recibo' => 'Receitas'
        ];
         
        if ($parametros['tipoimpressao'] == 'A4') {


            $file_name = 'ReciboPgto&nbsp;' . $num_fat . '_' . $_SESSION['franquia'] . '_' . $_SESSION['filial_id'];

            $html = '<html>';
            $html .=   '<head>';
            $html .=       '<title>Imprimindo Recibo</title>';
            $html .=   '</head>';
            $html .=   '<body>';

            $html .=        '<table  border="1px solid #ddd" width="100%"> ';
            $html .=           '<tr>';
            $html .=              '<td style="width:70%; font-size:14px" colspan="5">'
                . ' <strong>' . $filial->filial_razao_social . '</strong> <br/> Unidade: '.$filial->filial_nome_fantasia.'<br/>'
                . ' CNPJ : &nbsp;' . $filial->filial_cnpj . '&nbsp;&nbsp; IE: ' . $filial->filial_ie . '&nbsp;&nbsp; Fone: ' . $filial->filial_telefone_movel . '&nbsp;/' . $filial->filial_telefone_fixo . '<br/>'
                . ' End  : &nbsp;' . $filial->filial_endereco . '&nbsp;&nbsp; - Bairro:&nbsp; ' . $filial->filial_bairro . '&nbsp; -&nbsp; Cidade: ' . $filial->filial_cidade . '/' . $filial->filial_estado . '<br/>'
                . '</td>';

            $html .=              ' <td style="width: 30%; font-size:14px"> '
                . '    <strong> Data : ' . data_sem_hora($venda->criado_em) . '</strong><br/>'
                . '    <strong> Valor: </strong><br>'
                . '    <p style="text-align:center;"> <strong style="text-align:center; font-size: 26px"> R$ ' . number_format($parametros['vlr'], 2) . '</strong><br>'
                . '    (&nbsp;' . $parametros['tipo_recibo'] . ')&nbsp;</p>'
                . '</td>';

            $html .=            '</tr>';


            $html .=            '<tr>';
            $html .=                '<td colspan="6" style="text-align:Center"> '
                . '<strong style="text-align:center; font-size: 24px">RECIBO DE PAGAMENTO</strong><br><br>'

                . '<strong>Tipo Doc:</strong> ' . $parametros['tipo_doc'] . '&nbsp;&nbsp; <strong> Nº Doc.:&nbsp; </strong>' . $parametros['doc'] . '&nbsp;&nbsp; <strong>Cliente:&nbsp;</strong> ' . $parametros['nome_cliente'] . '<br/>'
                . '</td>';
            $html .=            '</tr>';

            // meio de pagamento

            $html .=            '<tr>';
            $html .=                '<td colspan="6"> '
                . '<strong>Meio de Pagamento: </strong>';


                 if($venda->dinheiro != '0'){
            $html .= ' | Dinheiro ' . number_format($venda->dinheiro,2); 
                 }
                 if($venda->convenio != '0'){
            $html .= ' | Convenio ' . number_format($venda->convenio,2); 
                 }
                 if($venda->pix != '0'){
            $html .= ' | Pix ' . number_format($venda->pix,2); 
                 }
                 if($venda->cartao_debito != '0'){
            $html .= ' | Débito ' . number_format($venda->cartao_debito,2); 
                 }
                 if($venda->cartao_credito != '0'){
            $html .= ' | Credito ' . number_format($venda->cartao_credito,2); 
                 }



            $html .= '<br><strong>Correspondente a(ao):</strong>'
                . $parametros['referente'] . '<br/>'
                . '</td>';
            $html .=            '</tr>';

            $html .=            '<tr>';
            $html .=                '<td colspan="4" style="text-align:Center"> '
                . '<br><br><strong>____________________________________</strong><br>'
                . 'Sacado/Cliente<br>'
                . $parametros['nome_cliente']
                . '</td>';
            $html .=                '<td colspan="2" style="text-align:Center"> '
                . '<br><br><strong>_______________________________</strong><br>'
                . 'Favorecido<br>'
                . '</td>';
            $html .=            '</tr>';



            $html .= '</table>';

            $html .= '</body>';
            $html .= '</html>';

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4', 'portait');

            // Render the HTML as PDF
            $dompdf->render();

            // Output the generated PDF to Browser
            $dompdf->stream("Fatura-$venda->controle.pdf",['Attachment'=>false]);

            exit();
          //  $this->pdf->createPDF($html, $file_name, false);
          //  echo $html;

        };

        
    }

    public function agendamento_edit(){

        if(!$this->request->isAJAX()){
            return redirect()->back();
        }

          $post = $this->request->getPOST();
          
          $controle = $post['procedimento_controle'];
          $dt_agenda = $post['dt_agenda_add'];
          $hr_agenda = $post['hr_agenda_add'];

          
          $AtualizaAgendamento = $this->vendaprocedimentosModel->where([ 'controle'=>$controle ])->withDeleted(true)->first();
          
          $AtualizaAgendamento->dt_agenda =  $dt_agenda;
          $AtualizaAgendamento->hr_agenda =  $hr_agenda; 

              // criando novo objeto da entindade para gravar a Venda
          if($this->vendaprocedimentosModel->save($AtualizaAgendamento)){

            $retorno['tem_erro'] = false;
            $retorno['msg']      = 'Dados Gravados com Sucesso!';
            $retorno['token']    = csrf_hash();

          } else {

            $retorno['tem_erro']  = true;
            $retorno['msg']       = 'Erro ao Gravar Agendamento!';
            $retorno['validacao'] = $this->vendaprocedimentosModel->errors();
            $retorno['token']    = csrf_hash();

          }

          return $this->response->setJSON($retorno); 

    }

    public function agendar_guia(){
        if(!$this->request->isAJAX()){
            return redirect()->back();
        }

          $post = $this->request->getPOST();
          
          $atendimento = $post['atendimento'];
          $dt_agenda   = $post['dt_agenda_guia_add'];
          $hr_agenda   = $post['hr_agenda_guia_add'];

          
          $condicaoUpdate = [
            'franquia'  => session()->get('franquia'),
            'filial_id' => session()->get('filial_id'), 
            'atendimento'   => $atendimento, 
          ];

          $qryProcedimentos = $this->vendaprocedimentosModel
                                 ->where($condicaoUpdate)
                                 ->withDeleted()
                                 ->findALL();
                     
          foreach($qryProcedimentos as $lnAtualiza){

          
             $AtualizaProcedimento = $this->vendaprocedimentosModel->where(['controle'=>$lnAtualiza->controle])->withDeleted(true)->first();
            
             $AtualizaProcedimento->dt_agenda =  $dt_agenda;
             $AtualizaProcedimento->hr_agenda =  $hr_agenda;

              // criando novo objeto da entindade para gravar a Venda
              $this->vendaprocedimentosModel->save($AtualizaProcedimento);

          }

            $retorno['tem_erro'] = false;
            $retorno['msg']      = 'Dados Gravados com Sucesso!';
            $retorno['token']    = csrf_hash();
            $retorno['modal']    = 'agendamento_guia';
            $retorno['dados_enviados'] = $post;

            return $this->response->setJSON($retorno); 

    }

    public function acompanhamento(){


        if(permissao_user('venda_rel')->venda_rel != 1){
            return redirect(    )->to(site_url('alertas/permissaoacesso/1/5'));
        }

        // prepara a view index
             $condicaoUnidade = [
                'franquia' => session()->get('franquia'),
                'filial_id' => session()->get('filial_id')
            ];
    
            $unidade = $this->filialModel->where($condicaoUnidade)->withDeleted(true)->first();
            $configHeader = [
                'style' => [
                    'assets/css/m-cadastros.css'        
                ],
                'titulo' => 'Controle de Atendimentos - Faturamento',
                'unidade'=> $unidade
            ];
            $configFooter = [
                'scripts' => [
                    'assets/js/vendas/acompanhamento.js',           
                ],
            ];

            $data = [
                'funcionarios' => $this->funcionarioModel->where(['franquia'=>session()->get('franquia'),
                                                                 'filial_id'=>session()->get('filial_id')])
                                                         ->findALL()        
                                                                 
            ];
                            
            return view('Layout/header', $configHeader)
                 . view('vendas/acompanhamento', $data)
                 . view('Layout/footer', $configFooter);

    }

    public function vendas_pendentes_pgto(){

            
        $dados = $this->vendaModel->vendas_pendentes_pgto();

        $data = [];        

        foreach($dados as $ln){
            $data[] = [
                'controle'  => esc($ln->controle),
                'num_fat'   => esc($ln->num_fat),
                'cliente'   => esc($ln->nome),
                'dt_emissao'   => esc(data_sem_hora($ln->dt_emissao)),
                'total_pagar'   => esc(number_format($ln->total_pagar,2)),
                'acoes'   => 
                   "<button type='button' title='Detalhes' style='color:#778899; font-weight:bold' class='btn-atendimento-pgto' value=".$ln->controle." '><i class='bi bi-search'></i>&nbsp;<span class='rotulo_link'>Ver</span></a>"
            ];
        }
        

    $retorno['data'] = $data; 

    return $this->response->setJSON($retorno); 


    }

    public function d_acompanhamento(){

        $dados = '';

        $get = $this->request->getGET();




        // pesquisar por atendimento ou fatura
        if($get['tipo_pesquisa'] == 1){

            if($get['periodo'] == 0){

                  $condicao = [
                    'num_fat' => $get['nfatura'],
                  ]; 

                  if($get['nguia']){
                    $atendimento = $this->vendaprocedimentosModel->where(['franquia'=>session()->get('franquia'),'filial_id'=>session()->get('filial_id'), 'atendimento'=>$get['nguia']])->first();

                    if($atendimento){
                        $condicaoAtendimento = [
                            'num_fat' => $atendimento->num_fat,
                        ]; 
    
                    } else {
                        $condicaoAtendimento = [
                            'num_fat' => 0,
                        ]; 
     
                    }

                    $condicaoAtendimento['situacao_pgto']        = $get['situacao_pgto'];
                    $condicaoAtendimento['situacao_atendimento'] = $get['situacao_atendimento'];
                    
                    $dados = $this->vendaModel->listarvendas($condicaoAtendimento);

                  } else {

                    $condicao['situacao_pgto']        = $get['situacao_pgto'];
                    $condicao['situacao_atendimento'] = $get['situacao_atendimento'];
               
                    $dados = $this->vendaModel->listarvendas($condicao);
                  }

            } else {

                $condicao = [
                    'dt_inicial'  => $get['dt_inicial'],
                    'dt_final'    => $get['dt_final']
                ]; 

                if($get['nguia'] || $get['nfatura']){

                    if($get['nguia']){

                        $atendimento = $this->vendaprocedimentosModel->where(['franquia'=>session()->get('franquia'),'filial_id'=>session()->get('filial_id'), 'atendimento'=>$get['nguia']])->first();

                        $condicaoAtendimento = [
                            'num_fat' => $atendimento->num_fat,
                        ]; 

                    }
                    if($get['nfatura']){

                        $condicaoAtendimento = [
                            'num_fat' => $get['nfatura'],
                        ]; 

                    }

                    $condicaoAtendimento['situacao_pgto']        = $get['situacao_pgto'];
                    $condicaoAtendimento['situacao_atendimento'] = $get['situacao_atendimento'];
                    
                    $dados = $this->vendaModel->listarvendas($condicaoAtendimento);

                  } else {
               
                    $condicao['situacao_pgto']        = $get['situacao_pgto'];
                    $condicao['situacao_atendimento'] = $get['situacao_atendimento'];
               
                    $dados = $this->vendaModel->listarvendas($condicao);
                  }
                  
            }
       
        };

        // pesquisar por operador
        if($get['tipo_pesquisa'] == 3){

            if($get['periodo'] == 0){

                $condicaoAtendimento = [
                    'user_id' => session()->get('user_id'),
                ]; 
     
                $condicaoAtendimento['situacao_pgto']        = $get['situacao_pgto'];
                $condicaoAtendimento['situacao_atendimento'] = $get['situacao_atendimento'];
                    
                $dados = $this->vendaModel->listarvendas($condicaoAtendimento);


            } else {

                $condicao = [
                    'dt_inicial'  => $get['dt_inicial'],
                    'dt_final'    => $get['dt_final'],
                    'user_id'     => session()->get('user_id')
                ]; 

                $condicao['situacao_pgto']        = $get['situacao_pgto'];
                $condicao['situacao_atendimento'] = $get['situacao_atendimento'];
           

                $dados = $this->vendaModel->listarvendas($condicao);
                  
            }

            $retorno['tipo_pesquisa'] = $get['tipo_pesquisa'];
            $retorno['operador'] = session()->get('user_id');
       
        };
          
          
        $data = [];        

            foreach($dados as $ln){
                $data[] = [
                    'num_fat'   => esc($ln->num_fat),
                    'cliente'   => esc($ln->nome),
                    'dt_emissao'   => esc(data_sem_hora($ln->dt_emissao)),
                    'total_pagar'   => esc(number_format($ln->total_pagar,2)),
                    'acoes'   => 
                       "<button type='button' title='Detalhes' style='color:#778899; font-weight:bold' class='btn-ver-fatura' value=".$ln->num_fat." '><i class='bi bi-search'></i>&nbsp;<span class='rotulo_link'>Ver</span></a>"
                ];
            }
            

        $retorno['data'] = $data; 

        return $this->response->setJSON($retorno); 

    }

    public function del($controle = NULL){

        $retorno = new \stdClass;
        // Verifica se o usuario tem permissao, se não tiver redireciona para pagina alerta
        
        if(permissao_user('apaga_venda')->apaga_venda != 1){

            return redirect()->to(site_url('alertas/permissaoacesso/1/5'));

        }  

        $venda = $this->vendaModel->where(['controle'=>$controle])->first();
        $procedimentos = $this->vendaprocedimentosModel
                         ->where(['franquia'=>session()->get('franquia'),
                                  'filial_id'=>session()->get('filial_id'),
                                  'num_fat' =>$venda->num_fat])->findALL();
                         

        // executa a ação
        if($venda){

            foreach($procedimentos as $ln){
               $this->vendaprocedimentosModel->delete($ln->controle);
            }

            $this->vendaModel->delete($venda->controle);

            return redirect()->to(site_url('vendas/acompanhamento'));

        }

        
    } 

    public function confirma_pgto_atendimento(){

        if(!$this->request->isAJAX()){
            return redirect()->back();
        }

        // recebe os dados vindos do front-end
        $post = $this->request->getPOST();

        $dados = [
            'controle'  => $post['controle_atendimento'],
            'franquia'  => session()->get('franquia'),
            'filial_id' => session()->get('filial_id'),
            'user_pgto' => $post['user_id'],
            'dinheiro'  => str_replace(',','',$post['a-pgto-dinheiro']),
            'pix'       => str_replace(',','',$post['a-pgto-pix']),
            'cartao_credito'  => str_replace(',','',$post['a-pgto-credito']),
            'cartao_debito'   => str_replace(',','',$post['a-pgto-debito']),
            'convenio'        => str_replace(',','',$post['a-pgto-convenio']),
            'boleto'          => str_replace(',','',$post['a-pgto-boleto']),
            'situacao_pgto'   => 2
        ];

        $venda = $this->vendaModel->where(['controle'=>$post['controle_atendimento']])->first();

        $total = floatval($dados['dinheiro']) + floatval($dados['pix']) + floatval($dados['cartao_credito']) + floatval($dados['cartao_debito']) + floatval($dados['convenio'] + floatval($dados['boleto']));
        
        if($total < $venda->total_pagar){

            $retorno['token'] = csrf_hash();
            $retorno['tem_erro'] = true;
            $retorno['msg'] = 'Erro ao Gravar Pagamento!';
            $retorno['validacao'] = 'Somatório de Moedas é menor que o total da Venda';

            return $this->response->setJSON($retorno); 
            exit();

        }
      

        if($this->vendaModel->save($dados)){

         
            // Atualiza situacao pagamento na tabela venda_procedimentos
            $qryProcedimentos = $this->vendaprocedimentosModel
                                       ->where(['franquia'=>session()->get('franquia'),'filial_id'=>session()->get('filial_id'),'num_fat'=>$venda->num_fat])
                                       ->withDeleted()
                                       ->findALL();


                           
              foreach($qryProcedimentos as $lnAtualiza){

                
                    $AtualizaProcedimento = $this->vendaprocedimentosModel->where(['controle'=>$lnAtualiza->controle])->withDeleted(true)->first();
                  
                    $AtualizaProcedimento->situacao_pgto        = 2;
                    $AtualizaProcedimento->user_pgto            = $post['user_id'];
                    $AtualizaProcedimento->situacao_atendimento = 2;


                    // verifica se ha alguma fatura em aberto para relacionar o procedimento pago, 
                    // caso não houver abre nova fatura e relaciona o procedimento
                    
                    $AtualizaProcedimento->clinica_fatura = $this->gerarFaturaParceiro($AtualizaProcedimento->parceiro_id, $AtualizaProcedimento->total_custo);

                    // criando novo objeto da entindade para gravar a Venda
                    $this->vendaprocedimentosModel->save($AtualizaProcedimento);

              }

              // Atualiza valores das faturas do parceiro
              $vendaGuias = $this->vendaprocedimentosModel->agruparProcedimentosParceiros($venda->num_fat);
     
              foreach($vendaGuias as $lnGuias){
                $qryProcGuia = $this->vendaprocedimentosModel
                ->where(['franquia'=>session()->get('franquia'),'atendimento'=>$lnGuias->atendimento])
                ->withDeleted()
                ->findALL();

                $custoAtendimento = array_sum(str_replace(",", "", array_column($qryProcGuia, 'total_custo')));


                    $faturasAtendimento = $this->clinicasfaturaModel->where([
                        'franquia'   => session()->get('franquia'),
                        'filial_id'  => session()->get('filial_id'),
                        'num_fat'    => $qryProcGuia[0]->clinica_fatura
                    ])->first();
    
                    $faturasAtendimento->valor += $custoAtendimento;
                    $faturasAtendimento->qtde_atendimentos += 1; 
                    
                    $this->clinicasfaturaModel->save($faturasAtendimento);
              

              }

              $retorno['tem_erro'] = false;
              $retorno['num_fat']  = $venda->num_fat;
              $retorno['msg'] = 'Dados Gravados com Sucesso!';
             
  

        } else {

            $retorno['token'] = csrf_hash();
            $retorno['tem_erro'] = true;
            $retorno['msg'] = 'Erro ao Gravar Pagamento!';
            $retorno['validacao'] = $this->vendaModel->errors();

        }


        return $this->response->setJSON($retorno); 


    }


    public function buscar_agenda_medico()
    {

        $parceiro_id = $this->request->getGET('parceiro_id'); 

        $data = $this->vendaprocedimentosModel->qtde_procedimentos_agendados([
            'venda_procedimentos.parceiro_id' => $parceiro_id
        ]);

        if ($data) {


            for ($i = 0; $i < count($data); $i++) {

                $array[] = array(
                    'id' => $i +1 ,
                    'title' => $data[$i]->qtde .' Agend.',
                    'start' => data_sem_hora_us($data[$i]->dt_agenda),
                    'end' => data_sem_hora_us($data[$i]->dt_agenda),
                );
    

            };

       
            return $this->response->setJSON($array);

        }
    }

    public function buscar_agenda()
    {


        $parceiro_id = $this->request->getGET('parceiro_id');
        $dataAtual = $this->request->getGET('data');

        $data = $this->vendaprocedimentosModel->agendamento_parceiro([
            'venda_procedimentos.parceiro_id' => $parceiro_id,
            'venda_procedimentos.dt_agenda' => $dataAtual
        ]);

        if ($data) {

            foreach ($data as $row) {

                $a[] = [
                    $row->hr_agenda . ' : ' . strtoupper($row->nome),
                ];
            }
        } else{
            $a[] = [
                '-',
            ];
        }
        $dados = [
            'data' => $a
        ];

        return $this->response->setJSON($dados);
    }
}