$(document).ready(function(){

  var vTipo   = 0; 
  var qtdeCta = 0;
  $('#tabReceber').hide();

  $('#DashCliente').show();
  $('#ctaCliente').hide();
  $('#comprasCliente').hide();

  $('.btnVoltarDashCliente').click(function(){
    $('#ctaCliente').hide();
    $('#comprasCliente').hide();

    $('#DashCliente').show();
  });
  
 

  $('#btnCtaAbertas').click(function(){

    $('#ctaCliente').show();
    $('#DashCliente').hide();

    vTipo = this.value;

    parcelasCliente(vTipo);
   

  });

  $('#btnCtaVencidas').click(function(){

    $('#ctaCliente').show();
    $('#DashCliente').hide();

    vTipo = this.value;

    parcelasCliente(vTipo);
   

  });

  $('#btnCtaQuitadas').click(function(){

    $('#ctaCliente').show();
    $('#DashCliente').hide();

    vTipo = this.value;

    parcelasCliente(vTipo);
   

  });

  $('#btnViewComprasCliente').click(function(){
    $('#ctaCliente').hide();
    $('#DashCliente').hide();
    $('#comprasCliente').show();
  });
  

  $("#Select-Inadimplencia").change(function(){
  
              var tipo = $("#Select-Inadimplencia").val();
              vTipo = $("#Select-Inadimplencia").val();
      


              $.ajax({
                  url: BASE_URL + 'receber/resumo_devedor_periodo_ajax_cliente/' + tipo + '/'+$('#input_cliente_id').val(),
                  dataType: "json",
                  type: 'POST',
                  success: function (data) {
                    
                    
                    $('#spanQtdeVencidas').text(' '+data['qtde']).update;
                    $('#spanVencidas').text(data['vlr_vencidas']).update;

                    qtdeCta = data['qtde'];
                 
                   // $('#spanQtdeVencidas').update();
                   // $('#spanVencidas').update();
                 
                  },
                  error: function(data){

                          Swal.fire({
                                  icon: 'error',
                                  width: 300,
                                  title: 'Opss!',
                                  html: 'Erro ao buscar Dados no Servidor, Entre em contato com o Administrador do sistema!',
                              });

                          return false;

                  }
              });

  })



  // Açoes do Botão ver
  $('#btn-ver-ctaReceber').click(function(){


      if(qtdeCta != '0' ){
        $('#tabReceber').show();

        $('#tblCtaReceber').DataTable({
          "destroy": true,
          "ajax": BASE_URL + "receber/contas_devedor_ajax_cliente/?tipo="+vTipo+'&cliente_id='+this.value,
          "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
          "columns":[
              {"data":"nome",
                  createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'left');
                  $(td).css('width', '800px');
                  }
              },
              {"data":"valor",
                createdCell: function (td, cellData, rowData, row, col) {
                $(td).css('text-align', 'right');
                }
              },
              {"data":"acoes"} 
          ],
          "deferRender":true,
          "responsive":true,
          "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
        });

      } else {
        $('#tabReceber').hide();
      }

         

  });

  $('#enviar_frm_baixa_parcela').click(function(){

  

    parcelasCliente(vTipo)

  });





  function parcelasCliente(vtipo){

    var url = window.location.href;

    // Cria um objeto URLSearchParams com a URL
    var params = new URLSearchParams(new URL(url).search);

    // Obtém o valor do parâmetro 'cliente_id'
    var cliente_id = params.get('cliente_id');

    $('#tbl_parcelasReceberDashboarda tbody').empty();

    let ultimaFatura = ''; // Para armazenar a última fatura
    let corAlternada = true; // Para alternar as cores
  

    $('#tbl_parcelasReceberDashboarda').DataTable({
      "destroy": true,
      "ajax": BASE_URL + 'receber/busca_parcelas_cliente?tipo='+vtipo+'&cliente_id='+cliente_id,
      "language":{"url":"//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Portuguese-Brasil.json"},
      "columns":[
      {"data":"num_fat",
          createdCell: function (td, cellData, rowData, row, col) {

            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
            }

            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"parcela",
          createdCell: function (td, cellData, rowData, row, col) {
             
            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'green'); // Ou qualquer cor desejada
            }
            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"dt_vcto",
          createdCell: function (td, cellData, rowData, row, col) {
              
            if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'green'); // Ou qualquer cor desejada
            }
            if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
              $(td).css('color', 'red'); // Ou qualquer cor desejada
            }
          },
      },
      {"data":"vlr_parcela",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"vlr_quitado",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"vlr_aberto",
      
          createdCell: function (td, cellData, rowData, row, col) {
                  $(td).css('text-align', 'right');
              
                  if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'green'); // Ou qualquer cor desejada
                  }
                  if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                    $(td).css('color', 'red'); // Ou qualquer cor desejada
                  }
              
          },
      },
      {"data":"dias_atraso",
        createdCell: function (td, cellData, rowData, row, col) {
          $(td).css('text-align', 'center');
           
          if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
            $(td).css('color', 'green'); // Ou qualquer cor desejada
          }
          if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
            $(td).css('color', 'red'); // Ou qualquer cor desejada
          }
        },
      },
      {"data":"vlr_juros",
      
        createdCell: function (td, cellData, rowData, row, col) {
                $(td).css('text-align', 'right');
            
                if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'red'); // Ou qualquer cor desejada
                }
            
        },
      },
      {"data":"vlr_pagar",
      
        createdCell: function (td, cellData, rowData, row, col) {
                $(td).css('text-align', 'right');
            
                if(rowData['vlr_aberto'] <= 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'green'); // Ou qualquer cor desejada
                }
                if(rowData['vlr_aberto'] > 0 && rowData['dias_atraso'] > 0) { // Supondo que vlr_pago esteja na posição [4]
                  $(td).css('color', 'red'); // Ou qualquer cor desejada
                }
            
        },
      },
      {"data":"acoes"}
      ],
      "createdRow": function(row, data, dataIndex) {
        // Se o num_fat for diferente do anterior, alterna a cor
        if (data.num_fat !== ultimaFatura) {
          corAlternada = !corAlternada; // Alterna a cor
        }
  
        // Aplica a cor de fundo alternada
        if (corAlternada) {
          $(row).css('background-color', '#f2f2f2'); // Cor para linhas alternadas
        } else {
          $(row).css('background-color', '#ffffff'); // Cor padrão
        }
  
        // Atualiza a última fatura processada
        ultimaFatura = data.num_fat;
      },
      "deferRender":true,
      "responsive":true,
      "ordering": false,
      "pagingType":$(window).width() < 768 ? "simple" : "simple_numbers",
    });

  };

});






// funcao  Chart

const ctx = document.getElementById('chart_resumo_receber');

let inputAbertas = document.querySelector("#lbl-totalAbertos");
let inputVencidas = document.querySelector("#lbl-totalVencidos");


//let ctaAbertas =  inputAbertas.value;
let ctaAbertas =  inputAbertas.value.replace(".","");
let ctaVencidas = inputVencidas.value.replace(".","");

ctaAbertas = ctaAbertas.replace(",",".");
ctaVencidas = ctaVencidas.replace(",",".");

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Abertas', 'Vencidas'],
    datasets: [{
      label: 'Gráfico Contas Receber',
      
      data: [ctaAbertas, ctaVencidas],
      backgroundColor: [
        'rgb(54, 162, 235)',
        'rgb(255, 99, 132)'
      ],
      borderWidth: 1,
      
    }]
  },
  options: {
    plugins: {
      legend: {
          display: false,
      },
      responsive:true
  },
    scales:{
      x:{
        grid:{
          display:false,
        }
       },
      y:{
        beginAtZero:true,
        display:false,
        padding:false,
        grid:{
          display:false,
        }
       }
    }
     

  }
});