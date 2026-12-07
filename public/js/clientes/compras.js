$(document).ready(function(){

  // Envio do formulário de filtro
  $("#btn-buscarDados").on("click", function(e){
    

    const cliente = this.value;
    const dataIni = $("#dataInicial").val();
    const dataFim = $("#dataFinal").val();

   

    $.ajax({
      url: BASE_URL + 'clientes/comprasAjax', // <- Seu endpoint PHP que retorna JSON
      type: "GET",
      data: { cliente: cliente, data_inicial: dataIni, data_final: dataFim },
      dataType: "json",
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

        console.log(response);

        $('#qtdeCompras').text(response.qtdeCompras);
        $('#totalCompras').text('R$ ' + response.totalCompras.toLocaleString('pt-BR', {minimumFractionDigits:2}));
        


        if($(window).width() >= 768){
          listarContratos(response.faturas);
        } else {
          listarContratosMobile(response.faturas);
          
          
        }
      },
      error: function() {
        alert("Erro ao buscar dados. Verifique o servidor.");
      }
    });
  });

  // Função: listar com DataTable (somente desktop)
  function listarContratos(dados) {
    $('.cardListagem').show();

    $("#tblContratos").DataTable({
      destroy: true,
      language: {
        url: "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"
      },
      data: dados,
      columns: [
        { title: "Contrato", data: "num_fat" },
        { title: "Faturado em", data: "dt_mov" },
        { title: "Original", data: "valor", render: d => parseFloat(d).toFixed(2) },
        { title: "Pago", data: "pago", render: d => parseFloat(d).toFixed(2) },
        { title: "Aberto", data: "aberto", render: d => parseFloat(d).toFixed(2) },
        { title: "Vencido", data: "vencido", render: d => parseFloat(d).toFixed(2) },
        {
          title: "Ações",
          data: null,
          orderable: false,
          render: function (data, type, row) {
            return `
              <a title="Ver Fatura" href="fatura/pdf_venda/${row.num_fat}" target="_blank" class="btn btn-sm btn-dark">
                <i class="fas fa-search"></i>
              </a>
              <button title="Parcelas" class="btn btn-sm btn-primary btn-pgto-fatura" data-id="${row.num_fat}">
                <i class="fas fa-dollar-sign"></i>
              </button>
              <button title="Imprimir Carnê" class="btn btn-sm btn-info btn-imprimir-carne" data-id="${row.num_fat}">
                <i class="fas fa-print"></i>
              </button>`;
          }
        }
      ],
      filter: false,
      paging: true,
      info: false,
      responsive: true,
      pagingType: $(window).width() < 768 ? "simple" : "simple_numbers"
    });
  }


  // Função: listar modo mobile (com marca d'água QUITADO)
  function listarContratosMobile(dados) {
    $('.cardListagem').show();
    const container = $('.cardListagem');
    container.empty();

    $.each(dados, function(index, c) {
        const valorAberto = parseFloat(c.aberto);
        const cor = valorAberto > 0
        ? (parseFloat(c.vencido) > 0 ? 'red' : 'black')
        : 'green';

        // Se estiver quitado (aberto = 0), adiciona a marca d'água
        const marcaDagua = valorAberto === 0
        ? `<div class="marca-dagua">QUITADO</div>`
        : "";

        const card = `
        <fieldset class="card-mobile position-relative" style="border:1px solid #0099cc; border-radius:8px; padding:10px; background:#fff; overflow:hidden;">
            ${marcaDagua}
            <legend style="background-color:#0099cc;color:#fff;padding:5px 10px;border-radius:4px;">
            Contrato #${c.num_fat}
            </legend>
            <div><strong>Faturado em:</strong> ${c.dt_mov}</div>
            <div><strong>Original:</strong> <span style="color:${cor}">${parseFloat(c.valor).toFixed(2)}</span></div>
            <div><strong>Pago:</strong> <span style="color:${cor}">${parseFloat(c.pago).toFixed(2)}</span></div>
            <div><strong>Aberto:</strong> <span style="color:${cor}">${parseFloat(c.aberto).toFixed(2)}</span></div>
            <div><strong>Vencido:</strong> <span style="color:${cor}">${parseFloat(c.vencido).toFixed(2)}</span></div>
            <div class="mt-2 d-flex flex-wrap gap-2">
            <a href="fatura/pdf_venda/${c.num_fat}" target="_blank" class="btn btn-sm btn-dark">
                <i class="fas fa-search"></i> Ver
            </a>
            <button class="btn btn-sm btn-primary btn-pgto-fatura" data-id="${c.num_fat}">
                <i class="fas fa-dollar-sign"></i> Parcelas
            </button>
            <button class="btn btn-sm btn-info btn-imprimir-carne" data-id="${c.num_fat}">
                <i class="fas fa-print"></i> Carnê
            </button>
            </div>
        </fieldset>
        `;
        container.append(card);
    });
}


});