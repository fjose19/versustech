$(document).ready(function () {
    
    // Inicialização do DataTables
    if ($('#tabelaLides').length) {
        $('#tabelaLides').DataTable({
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.10.21/i18n/Portuguese-Brasil.json"
            },
            "responsive": true
        });
    }

    // Aplicação de máscaras
    var SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
    spOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };
    $('.sp_celulares').mask(SPMaskBehavior, spOptions);


    // AJAX para Criar / Editar Lide
    $('#formLide').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let btn = $('#btnSalvar');

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');

        $.ajax({
            url: BASE_URL + 'LidesOperacional/salvar', // ou baseURL do seu CI3
            type: 'POST',
            dataType: 'JSON',
            data: formData,
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = BASE_URL + 'LidesOperacional';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ops!',
                        html: response.message
                    });
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Salvar Registro');
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro de Servidor',
                    text: 'Não foi possível processar a requisição.'
                });
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Salvar Registro');
            }
        });
    });


    // AJAX para Deletar Lide
// AJAX para Deletar Lide
$(document).on('click', '.btn-deletar', function () {
    let controle = $(this).data('controle');
    let row = $('#linha-' + controle);

    // 1. Força a garantia de que a URL existe antes de abrir o modal
    let urlParaDeletar = (typeof BASE_URL !== 'undefined' ? BASE_URL : '') + 'LidesOperacional/deletar';

    Swal.fire({
        title: 'Você tem certeza?',
        text: "Esta ação não poderá ser revertida!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then(function(result) {
        // Se não disparar nada, o .then original estava quebrando por conta da sintaxe de Arrow Function () => {}
        // Alguns navegadores ou minificadores antigos em CodeIgniter engasgam com Arrow Functions.
        
        console.log("Entrou no .then clássico. Result:", result);

        // Verifica o retorno de qualquer uma das versões do SweetAlert (1 ou 2)
        if (result === true || (result && result.value === true) || (result && result.isConfirmed === true)) {
            
            console.log("Confirmação aceita. Disparando $.ajax para:", urlParaDeletar);

            $.ajax({
                url: urlParaDeletar,
                type: 'POST',
                dataType: 'JSON',
                data: { controle: controle },
                success: function (response) {
                    console.log("Sucesso no servidor:", response);
                    if (response.status === 'success') {
                        Swal.fire('Deletado!', response.message, 'success');
                        row.fadeOut(500, function() {
                            $(this).remove();
                        });
                    } else {
                        Swal.fire('Erro!', response.message, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Erro na requisição:", status, error);
                    console.log("Resposta bruta do servidor:", xhr.responseText);
                    Swal.fire('Erro!', 'Falha de comunicação com o servidor.', 'error');
                }
            });
        } else {
            console.log("Clique de confirmação não detectado.");
        }
    }).catch(function(err) {
        console.error("Erro na Promise do SweetAlert:", err);
    });
});

});