  $(document).ready(function() {

     var app = localStorage.getItem("appSelecionado");

  // Se não existir, tenta recuperar da query string
  if (!app) {
    const params = new URLSearchParams(window.location.search);
    app = params.get("app");

    // Regrava no localStorage se vier da URL
    if (app) {
      localStorage.setItem("appSelecionado", app);
    }
  }

  console.log("Aplicativo selecionado:", app);

  var imagens = {
    "vila-sororo": "vila.png",
    "construcao": "construcao.png",
    "santao": "santaobco.jpg",
    "rancho-lider": "rancho.png",
    "itainopolis": "itainopolis.png"
  };

  if (app && imagens[app]) {
    $("#logoApp").attr("src", BASE_URL + "public/img/" + imagens[app]);
  }
  });