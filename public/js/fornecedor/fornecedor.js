
const SITE = 'http://localhost/xavier/';

function add_fornecedor() {

    var form = document.getElementById("form-add");

    form.reset();

    document.querySelector("[name='tipo_mov']").value = 1;

    $('#modal-add').modal('show');

}

function get_fornecedor_edit(number) {

    var xhr = new XMLHttpRequest();
    xhr.open('GET', SITE + 'fornecedores/get_fornecedor_edit/' + number);
    xhr.send();

    xhr.responseType = "json"
    xhr.onreadystatechange = function () {

        if (xhr.readyState == 4 && xhr.status == 200) {

            console.log(xhr.response);

            document.querySelector("[id='nome']").value = xhr.response['fornecedor_razao'];
            document.querySelector("[id='fantasia']").value = xhr.response['fornecedor_nome_fantasia'];
            document.querySelector("[name='fornecedor_contato']").value = xhr.response['fornecedor_contato'];
            document.querySelector("[name='fornecedor_celular']").value = xhr.response['fornecedor_celular'];
            document.querySelector("[name='fornecedor_cnpj']").value = xhr.response['fornecedor_cnpj'];
            document.querySelector("[name='fornecedor_ie']").value = xhr.response['fornecedor_ie'];
            document.querySelector("[name='fornecedor_email']").value = xhr.response['fornecedor_email'];
            document.querySelector("[name='fornecedor_telefone']").value = xhr.response['fornecedor_telefone'];
            document.querySelector("[name='fornecedor_cep']").value = xhr.response['fornecedor_cep'];
            document.querySelector("[name='fornecedor_estado']").value = xhr.response['fornecedor_estado'];
            document.querySelector("[name='fornecedor_cidade']").value = xhr.response['fornecedor_cidade'];
            document.querySelector("[name='fornecedor_bairro']").value = xhr.response['fornecedor_bairro'];
            document.querySelector("[name='fornecedor_endereco']").value = xhr.response['fornecedor_endereco'];
            document.querySelector("[name='fornecedor_ccidade']").value = xhr.response['fornecedor_ccidade'];
            document.querySelector("[name='fornecedor_obs']").value = xhr.response['fornecedor_obs'];
            document.querySelector("[name='controle']").value = xhr.response['controle'];

            document.querySelector("[name='tipo_mov']").value = 2;

        }

        $('#modal-add').modal('show');

    }

}

