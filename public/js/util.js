const BASE_URL = "https://superlideronline.com.br/sistema/";


function abrir_url(url = null, param = null){
  // abrir url
    if(param){
        if(param == Array){
            $(location).attr('href', BASE_URL+ url + Array(param));
        }
    } else {
        $(location).attr('href', BASE_URL+ url) 
    }

}

function getTipoPesquisa(valor) {
  if (!valor) return '';

  // Remove espaços extras e caracteres especiais (para CPF/CNPJ)
  let texto = valor.trim();
  let apenasNumeros = texto.replace(/\D/g, '');

  // Verifica se é e-mail
  if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(texto)) {
    return 'email';
  }
  // Verifica se é codigo interno (10 dígitos)
  else if (apenasNumeros.length < 11) {
    return 'codigo';
  }
  // Verifica se é CPF (11 dígitos)
  else if (apenasNumeros.length === 11) {
    return 'cpf';
  }
  // Verifica se é CNPJ (14 dígitos)
  else if (apenasNumeros.length === 14) {
    return 'cnpj';
  }
  // Caso contrário, é nome
  else {
    return 'nome';
  }
}

$(function () {
    function blinker() {
        $('.blink_me').fadeOut(1000);
        $('.blink_me').fadeIn(1000);
    }
    setInterval(blinker, 1000);
});//]]> 