$(document).ready(function() {
    
    $('#btnGerarSenha').on('click', function(e) {
        e.preventDefault();

        // 1. Gera os primeiros 12 dígitos aleatórios
        let ean12 = '';
        for (let i = 0; i < 12; i++) {
            ean12 += Math.floor(Math.random() * 10).toString();
        }

        // 2. Calcula o 13º dígito verificador (Regra Oficial da GS1 para EAN-13)
        let soma = 0;
        for (let i = 0; i < 12; i++) {
            let numero = parseInt(ean12.charAt(i));
            // Multiplica posições ímpares por 1 e pares por 3
            soma += (i % 2 === 0) ? numero * 1 : numero * 3;
        }

        let resto = soma % 10;
        let digitoVerificador = (resto === 0) ? 0 : 10 - resto;

        // 3. Junta os 12 números com o dígito verificador gerando os 13 dígitos válidos
        let ean13Completo = ean12 + digitoVerificador;

        // Insere no input
        $('#pws').val(ean13Completo);
    });

});