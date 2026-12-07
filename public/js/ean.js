$(document).ready(function () {

    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#camera'),
            constraints: {
                facingMode: "environment" // câmera traseira
            }
        },
        decoder: {
            readers: [
                "ean_reader",
                "ean_8_reader",
                "code_128_reader",
                "upc_reader",
                "upc_e_reader"
            ]
        }
    }, function (err) {
        if (err) {
            console.error(err);
            alert("Erro ao iniciar a câmera");
            return;
        }
        Quagga.start();
    });

    Quagga.onDetected(function (data) {
        let codigo = data.codeResult.code;


        $("#resultado").text("Código lido: " + codigo);
        $('#modalEan').modal('hide');

        buscar_produtos(2, codigo);

        // Para a leitura após encontrar um código
        Quagga.stop();
    });

});