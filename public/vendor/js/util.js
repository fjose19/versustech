const BASE_URL = "https://www.versustech.com.br/";


function getTipoPesquisa(valor) {
  if (!valor) return '';

  // Remove espaços extras e caracteres especiais
  let texto = valor.trim();
  let apenasNumeros = texto.replace(/\D/g, '');

  // Verifica se é e-mail
  if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(texto)) {
    return 'email';
  }

  // Verifica se é apenas números
  if (/^\d+$/.test(texto)) {

    // Código interno (menos de 11 dígitos)
    if (apenasNumeros.length < 11) {
      return 'codigo';
    }

    // CPF (11 dígitos)
    if (apenasNumeros.length === 11) {
      return 'cpf';
    }

    // CNPJ (14 dígitos)
    if (apenasNumeros.length === 14) {
      return 'cnpj';
    }
  }

  // Se não for email nem numérico → nome
  return 'nome';
}



function abrir_url(url = null, param = null){

    if(param){
        if(param == Array){
            $(location).attr('href', BASE_URL+ url + Array(param));
        }
    } else {
        $(location).attr('href', BASE_URL+ url) 
    }

}

$(function () {
    function blinker() {
        $('.blink_me').fadeOut(1000);
        $('.blink_me').fadeIn(1000);
    }
    setInterval(blinker, 1000);
});//]]> 