$(document).ready(function() {
    $('.btn-deletar-aluno').click(function() {
        $('#aluno_id').val($(this).data('aluno-id'));
        const token_gestao = $.cookie('token_gestao');
        const gestao_id = $.cookie('gestao_id');
        if(!token_gestao || !gestao_id) {
            Swal.fire({
                icon: 'error',
                title: 'sessão expirada',
                text: 'Entre novamente para continuar'
            });
            return;
        }
        $.ajax({
            type: "DELETE",
            url: "../api/deletar_aluno",
            data: {
                aluno_id: $('#aluno_id').val(),
                token_gestao: token_gestao,
                gestao_id: gestao_id
            },
            dataType: "json",
        success: function (response) {
            if(response.erro == 'n'){
                Swal.fire({
                    icon: 'success',
                    title: 'sucesso',
                    text: 'mensagem de sucesso',
                })
            }
        },
        error: function(response) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'mensagem de erro'
            });
        }

        });
    });
});
