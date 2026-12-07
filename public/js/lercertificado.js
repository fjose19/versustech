// ------------------------------------------------------------------------------------------
// LacunaWebPKI: first example

var pki = new LacunaWebPKI('AgwAanNmaWRkbGUubmV0QwBpcDQ6MTAuMC4wLjAvOCxpcDQ6MTI3LjAuMC4wLzgsaXA0OjE3Mi4xNi4wLjAvMTIsaXA0OjE5Mi4xNjguMC4wLzE2AgBDQQgAAHjbrxhI3ggAASA0FRAh6BiLMpCqQTjEUe1ZKQQFqNtAszqDuKBJSYh2F1zev3WTM5cybPt85jzWuGdgId8mSGI6RptxuOXDvVyaHX2iQs/slMAFz29VHT+KZD+wrvx4CURv3svwTRQOKw4EIL2WE2oRdTvATIrY8lilrAUkzJ4r3n6S9gLzSkp3A1kMI+lPg4zYZPtoJbgVx8qUb2V8gRJZIcEdMEeR+q0algZl10W2HfKkGWKy6yuTOlRdP1b2Yg549YR/eO4sCRBuWWIemc15yckEUJAdk2X40Hu6QrYzejWAoEDYjjKvVNVzwuHnH8btBQiPYo3buBhtOj0y9vS+Dc5q7N6ECT8=');

function start() {
    log('Initializing component ...');
    pki.init(onWebPkiReady);
}

function onWebPkiReady () {
    log('Component ready, listing certificates ...');
    pki.listCertificates().success(function (certs) {
        log(certs.length + ' certificates found.');
        var select = $('#certificateSelect');
        $.each(certs, function() {
            select.append(
                $('<option />')
                .val(this.thumbprint)
                .text(this.subjectName + ' (issued by ' + this.issuerName + ')')
            );
        });
    });
}

function readCert() {
    var selectedCertThumb = $('#certificateSelect').val();
    log('Reading certificate: ' + selectedCertThumb);
    pki.readCertificate(selectedCertThumb).success(function (certEncoding) {
        log('Result: ' + certEncoding);
    });
}

function signData() {
    var selectedCertThumb = $('#certificateSelect').val();
    log('Signing data with certificate: ' + selectedCertThumb);
    pki.signData({
        thumbprint: selectedCertThumb,
        data: 'SGVsbG8sIFdvcmxkIQ==', // ASCII encoding of the string "Hello, World!", encoded in Base64
        digestAlgorithm: 'SHA-256'
    }).success(function (signature) {
        log('Result: ' + signature);
    });
}

function signHash() {
    var selectedCertThumb = $('#certificateSelect').val();
    log('Signing hash with certificate: ' + selectedCertThumb);
    pki.signHash({
        thumbprint: selectedCertThumb,
        hash: '3/1gIbsr1bCvZ2KQgJ7DpTGR3YHH9wpLKGiKNiGCmG8=', // Base64 encoding of the SHA-256 digest of the ASCII encoding of the string "Hello, World!"
        digestAlgorithm: 'SHA-256'
    }).success(function (signature) {
        log('Result: ' + signature);
    });
}

function log(message) {
    $('#logPanel').append('<p>' + message + '</p>');
    if (window.console) {
        window.console.log(message);
    }    
}

$(function() {
    $('#readCertButton').click(readCert);
    $('#signDataButton').click(signData);
    $('#signHashButton').click(signHash);
    start();
});