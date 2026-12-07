$(document).ready(function () {

  $(".cardListagem").hide();
  $(".acoesCliente").hide();

  Swal.fire({
    title: 'Atenção!',
    html: 'Estamos em manutenção',
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading(); // ícone de loading
    }
  });


  $('.btn-compras').click(function(){
    alert(this.value)
  })

  const aPesqClientes = [];

  // Detecta se é dispositivo mobile
  const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i
                    .test(navigator.userAgent);

  /**
   * Exibição condicional do conteúdo
   * - Em mobile: mostra cardListagem (versão simplificada)
   * - Em desktop: mostra tabela DataTable
   */
  if (isMobile) {
    $(".cardListagem").show();
    $("#tblClientes").closest(".card").hide(); // esconde o DataTable se houver
  } else {
    $(".cardListagem").hide();
    $("#tblClientes").closest(".card").show(); // mostra o DataTable somente no PC
  }

  // Ao clicar no botão PESQUISAR
  $(".btnPesquisar").click(function () {
    let txtPesqCliente = $("#txtPesqCliente").val();
    let tipo = getTipoPesquisa(txtPesqCliente); // (email | cpf | cnpj | nome)
    let pathUrl = BASE_URL + "clientes/buscar_cliente_Ajax?tipo=" + tipo + "&txtpesquisa=" + txtPesqCliente;

    $.ajax({
      url: pathUrl,
      dataType: "json",
      type: "GET",

       beforeSend: function () {
            Swal.fire({
              title: 'Processando...',
              html: 'Aguarde um momento enquanto buscamos o cliente.',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading(); // ícone de loading
              }
            });
      },
      success: function (dados) {

        aPesqClientes.length = 0; // limpa o array antes de popular

        $.each(dados.data, function (index, data) {
          aPesqClientes.push([
            data.cliente_id,
            data.cliente_cpf_cnpj,
            data.cliente_nome,
            data.cliente_email,
            ""
          ]);
        });

        // Exibe tabela apenas se NÃO for mobile
        if (!isMobile) {
          listarClientes(aPesqClientes);
        } else {
          listarClientesMobile(aPesqClientes);
        }

        
        Swal.close(); // Fecha o loading

      },
      error: function () {
        Swal.fire({
          icon: "error",
          width: 300,
          title: "Opss!",
          html: "Erro ao buscar dados",
        });
      },
    });
  });

  // Função: Listar clientes com DataTable (somente desktop)
  function listarClientes(dados) {

    $('.cardListagem').show();

    $("#tblClientes").DataTable({
      destroy: true,
      language: {
        url: "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json",
      },
      data: dados,
      columns: [
        { title: "Id", createdCell: (td) => $(td).css("text-align", "left") },
        { title: "CPF/CNPJ", createdCell: (td) => $(td).css("text-align", "left") },
        { title: "Nome", createdCell: (td) => $(td).css("text-align", "left") },
        { title: "Email", createdCell: (td) => $(td).css("text-align", "left") },
         // Coluna dos botões
        {
          title: "Ações",
          data: null, // não vem do dataset, é criada manualmente
          orderable: false,
          createdCell: (td) => $(td).css("text-align", "right"),
          render: function (data, type, row) {
            return `
              <button class="btn btn-sm btn-primary btn-alterar" data-id="${row[0]}"><i class="fas fa-edit"></i>&nbsp; Alterar</button>
              <button class="btn btn-sm btn-danger btn-apagar" data-id="${row[0]}"><i class="fas fa-trash"></i>&nbsp;Apagar</button>
              <button class="btn btn-sm btn-warning btn-compras" data-id="${row[0]}"><i class="fas fa-shopping-cart"></i>&nbsp;Compras</button>
              <button class="btn btn-sm btn-success btn-financeiro" data-id="${row[0]}"><i class="fas fa-dollar-sign"></i>&nbsp;Financeiro</button>
            `;
          },
        },
      ],
      "filter": false,
      "paging": true,
      "info": false,
      "deferRender":true,
      "responsive":true,
      "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",

    });
  }

  //Função para listar em modo mobile
  function listarClientesMobile(dados) {
  $('.cardListagem').show(); // mostra a div de listagem
  const container = $('.cardListagem');
  container.empty(); // limpa listagem anterior, se houver

  $.each(dados, function(index, cliente) {
    const [id, cpfCnpj, nome, email] = cliente;

    const card = `
      <fieldset class="cliente-card" style="border:1px solid #ccc; border-radius:8px; padding:12px; margin-bottom:10px; background:#fff;">
        <legend style="font-size:1rem; font-weight:bold; color:#333;background-color:136497">${nome}</legend>
        
        <div><strong>ID:</strong> ${id}</div>
        <div><strong>CPF/CNPJ:</strong> ${cpfCnpj}</div>
        <div><strong>Email:</strong> ${email}</div>
        
        <div class="botoes-acoes" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:6px;">
          <button class="btn btn-sm btn-primary btn-alterarImobile" data-id="${id}">
            <i class="fas fa-edit"></i> Alterar
          </button>
          <button class="btn btn-sm btn-danger btn-apagar" data-id="${id}">
            <i class="fas fa-trash"></i> Apagar
          </button>
          <button class="btn btn-sm btn-warning btn-comprasImobile" data-id="${id}">
            <i class="fas fa-shopping-cart"></i> Compras
          </button>
          <button class="btn btn-sm btn-success btn-financeiro" data-id="${id}">
            <i class="fas fa-dollar-sign"></i> Financeiro
          </button>
        </div>
      </fieldset>
    `;

    container.append(card);
  });
}

 

  // Botões de ação do cliente
  $("#btnNovo").click(function () {
    $(this).hide();
    $(".acoesCliente").fadeIn();
    $("#compBusca").hide();
    $('.cardListagem').hide();
    $('#btnGravar').val('add');

    limparFormulario();

  });

  $("#btnVoltar").click(function () {
    $(".acoesCliente").fadeOut(function () {
      $("#btnNovo").fadeIn();
      $("#compBusca").fadeIn();
      
    });
  });

  // btn apagar cliente
  $('#d-tblClientes').on('click', '.btn-alterar', function () {

    
      var cliente_id = $(this).data('id');
      
  
      $.ajax({
        url: BASE_URL + 'clientes/buscar_cliente_id?cliente_id='+cliente_id,
        dataType: "json",
        type: 'GET',
        beforeSend: function () {
            Swal.fire({
              title: 'Processando...',
              html: 'Aguarde um momento enquanto buscamos o cliente.',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading(); // ícone de loading
              }
            });
          },
        success: function (response) {

           Swal.close(); // Fecha o loading

           $('#cliente_apelido').val(response.cliente_apelido);        
           $('#cliente_nome').val(response.cliente_nome);        
           $('#cliente_fone').val(response.cliente_fone);        
           $('#cliente_email').val(response.cliente_email);        
           $('#cliente_cpf').val(response.cliente_cpf_cnpj);        
           $('#cliente_rg').val(response.cliente_rg_ie);        
           $('#cliente_dt_nascimento').val(response.cliente_dt_nascimento);        
           $('#cliente_est_civil').val(response.cliente_est_civil);        
           $('#cliente_pai').val(response.cliente_pai);        
           $('#cliente_mae').val(response.cliente_mae);        
           $('#cep').val(response.cliente_cep);        
           $('#uf').val(response.cliente_uf);        
           $('#cidade').val(response.cliente_xmunicipio);        
           $('#ibge').val(response.cliente_cmunicipio);        
           $('#bairro').val(response.cliente_bairro);        
           $('#rua').val(response.cliente_endereco);        
           $('#tipo_endereco').val(response.cliente_tipo_endereco);        
           $('#complemento').val(response.cliente_endereco_compl);        
           $('#referencia').val(response.cliente_endereco_referencia);        
           $('#cliente_ativo').val(response.cliente_ativo);        
           $('#cliente_motivo_credito').val(response.cliente_motivo_credito);        
           $('#cliente_credito_liberado').val(response.cliente_credito_liberado);        
           $('#cliente_dt_credito').val(response.cliente_dt_credito);        
           $('#cliente_tabela_preco').val(response.cliente_tabela_preco);        

           $('#btnGravar').val('edit-'+ cliente_id);
           $(".acoesCliente").fadeIn();
           $("#compBusca").hide();
           $('.cardListagem').hide();
           $('#btnNovo').hide();

        },
      });        

  });
  
  // btn apagar cliente
  $('#d-tblClientes').on('click', '.btn-apagar', function () {

    
      var cliente_id = $(this).data('id');
      
      $.ajax({
        url: BASE_URL + 'clientes/delAjax/'+cliente_id,
        dataType: "json",
        type: 'POST',
        beforeSend: function () {
            Swal.fire({
              title: 'Processando...',
              html: 'Aguarde um momento enquanto removemos o cliente.',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading(); // ícone de loading
              }
            });
          },
        success: function (dados) {
        
          if(dados.tem_erro == false){

              
              removerPorId(aPesqClientes, cliente_id);

              listarClientes(aPesqClientes);


          } else {

            let temVendas = '';
            if (dados.temVendas == '1'){
              temVendas = '<div style="background-color:#DCDCDC">Este Cliente Possui Vendas</div>';
            }

            let permissao = '';
            if(dados.permissao == '0'){
              permissao = '<div style="background-color:#DCDCDC">Este Usuário não tem permissão para Remover</div>';
            }
            
            Swal.fire({
              icon: "error",
              width: 300,
              title: "Opss!",
              html: 'Não Foi Possivel Apagar este Registro <br>' + temVendas + '<br>' + permissao,
            });


          }
        },
      });        

       
       

  });


$('#cliente_cpf').on('input', function() {
  var cpfCnpj = $(this).val().replace(/\D/g, ''); // remove tudo que não for número

  if (cpfCnpj.length > 13) {
    // Se for CNPJ
    $('.cliente_est_civil').hide();
    $('.filiacao').hide();
  } else {
    // Se for CPF (ou menor que 14 dígitos)
    $('.cliente_est_civil').show();
    $('.filiacao').show();
  }
});

 // Clique no botão "Gravar"
  $("#btnGravar").on("click", function(e) {
    e.preventDefault();

    let acao = this.value;

    if(acao == 'add'){
       AddCliente()
    } else {

        var valor = $(this).val(); // pega o valor do botão, ex: "edit-145"
        var partes = valor.split('-'); // separa pelo hífen

        var id = partes[1];   // "145"

        EditCliente(id);

    }

   
  });


 
  // eventos imobile
  $(document).on('click', '.btn-alterarImobile', function () {
    const id = $(this).data('id'); // pega o ID do botão clicado
    alert("Alterar cliente ID:" + id);
  });

  
  // ebentos botão Compras Imobile
  $(document).on('click', '.btn-comprasImobile', function () {
    const id = $(this).data('id'); // pega o ID do botão clicado

    $url = BASE_URL + 'clientes/compras?cliente=' + id;
        
    window.open($url);
    
  });




  function AddCliente(){

   // Cria o objeto com os dados do formulário
    let formData = $("#formCliente").serialize();

    // Mostra modal de carregamento
    Swal.fire({
      title: 'Processando...',
      html: 'Aguarde enquanto os dados são enviados.',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // Envia para o backend
    $.ajax({
      url: BASE_URL + "clientes/add_ajax", // <-- ajuste sua rota aqui
      type: "POST",
      data: formData,
      dataType: "json",

      success: function(response) {
        Swal.close(); // Fecha o loading

        if (response.status === 'CADASTRADO') {
          
          limparFormulario();
          
          Swal.fire({
            icon: "success",
            title: "Sucesso!",
            text: "Cliente salvo com sucesso.",
            timer: 1500,
            showConfirmButton: false
          });

       

          $(".acoesCliente").fadeOut(function () {
            $("#btnNovo").fadeIn();
            $("#compBusca").fadeIn();
            
          });
          
        } else {
          Swal.fire({
            icon: "warning",
            title: "Atenção",
            html: "Não foi possível salvar os dados.",
          });
        }
      },

      error: function(xhr, status, error) {
        Swal.close();
        Swal.fire({
          icon: "error",
          title: "Erro de conexão",
          text: "Tente novamente mais tarde.",
        });
      }
    });

  }
  
  function EditCliente(id){

   // Cria o objeto com os dados do formulário
    let formData = $("#formCliente").serialize();
    formData += '&cliente_id=' + encodeURIComponent(id);

    // Mostra modal de carregamento
    Swal.fire({
      title: 'Processando...',
      html: 'Aguarde enquanto os dados são enviados.',
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });

    // Envia para o backend
    $.ajax({
      url: BASE_URL + "clientes/editAjax", // <-- ajuste sua rota aqui
      type: "POST",
      data: formData,
      dataType: "json",

      success: function(response) {
        Swal.close(); // Fecha o loading


        if (response.status === 'ATUALIZADO') {
          
          limparFormulario();
          
          Swal.fire({
            icon: "success",
            title: "Sucesso!",
            text: "Cliente salvo com sucesso.",
            timer: 1500,
            showConfirmButton: false
          });

       

          $(".acoesCliente").fadeOut(function () {
            $("#btnNovo").fadeIn();
            $("#compBusca").fadeIn();
            
          });
          
        } else {
          Swal.fire({
            icon: "warning",
            title: "Atenção",
            html: "Não foi possível salvar os dados.",
          });
        }
      },

      error: function(xhr, status, error) {
        Swal.close();
        Swal.fire({
          icon: "error",
          title: "Erro de conexão",
          text: "Tente novamente mais tarde.",
        });
      }
    });

  }

  function removerPorId(array, chave) {

      // Encontrar os itens que correspondem à chave
      var result = array.filter(function(el) {
        return el[0] == chave; // o ID está na posição 0
      });

      // Remover os itens encontrados
      for (var elemento of result) {
        var index = array.indexOf(elemento);
        if (index !== -1) {
          array.splice(index, 1);
        }
      }

      // Retornar o array atualizado (opcional)
      return array;
  }

  function limparFormulario() {
  // percorre todos os elementos com a classe .txtForm
    $('.txtForm').each(function() {
      var tipo = $(this).attr('type');

      // verifica o tipo do campo e limpa conforme o caso
      if (tipo === 'text' || tipo === 'email' || tipo === 'number' || tipo === 'tel' || tipo === 'password') {
        $(this).val('');
      } else if ($(this).is('textarea')) {
        $(this).val('');
      } else if (tipo === 'checkbox' || tipo === 'radio') {
        $(this).prop('checked', false);
      } else if ($(this).is('select')) {
        $(this).prop('selectedIndex', 0);
      }
    });
  }

  function getTipoPesquisa(valor) {
    // Remove espaços em branco nas extremidades
    valor = valor.trim();

    // Regex para E-mail
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailRegex.test(valor)) return 'email';

    // Remove caracteres não numéricos para testar CPF/CNPJ
    const apenasNumeros = valor.replace(/\D/g, '');

    if (apenasNumeros.length === 11) return 'cpf';
    if (apenasNumeros.length === 14) return 'cnpj';

    // Se não for nenhum dos acima e tiver conteúdo, assume que é nome
    return 'nome';
}


});
