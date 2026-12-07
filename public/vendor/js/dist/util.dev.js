"use strict";

var BASE_URL = "http://localhost/xavier/";

function abrir_url() {
  var url = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : null;
  var param = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : null;

  if (param) {
    if (param == Array) {
      $(location).attr('href', BASE_URL + url + Array(param));
    }
  } else {
    $(location).attr('href', BASE_URL + url);
  }
}

$(function () {
  function blinker() {
    $('.blink_me').fadeOut(1000);
    $('.blink_me').fadeIn(1000);
  }

  setInterval(blinker, 1000);
}); //]]>