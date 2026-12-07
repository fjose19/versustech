$(document).ready(function(){

  var vTipo   = 0; 
  var qtdeCta = 0;
  $('#tabReceber').hide();
  

  $("#Select-Inadimplencia").change(function(){
  
              var tipo = $("#Select-Inadimplencia").val();
              vTipo = $("#Select-Inadimplencia").val();
      


              $.ajax({
                  url: BASE_URL + 'receber/resumo_devedor_periodo_ajax/' + tipo,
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
          "ajax": BASE_URL + "receber/contas_devedor_ajax/?tipo="+vTipo,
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