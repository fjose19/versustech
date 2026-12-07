
    var altura = window.screen.height;
    var largura = window.screen.width;

    var screen = 'Screen: ' + altura + 'x' + largura;

    var tipo = (largura < 768) ? 'mobile' : 'desktop';

    console.log(tipo);

    $.ajax({
        url: BASE_URL + 'home/dispositivo',
        method: "POST",
        data: { tipo_dispositivo: tipo },
        success: function(response) {

 

            console.log("PHP agora sabe que você é " + response);
        }
    });

    
