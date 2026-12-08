$(document).ready(function() {
    $('.btn-deletar-aluno').click(function() {
        const aluno_id = $(this).data('id');
        const token_gestao = $.cookie('token_gestao');
        const gestao_id = $.cookie('gestao_id');
        if($('#tokenGestao').val() == " " || $('#gestao_id').val() == " ") {
            Swal.fire({
                icon: 'error',
                title: 'sessão expirada',
                text: 'Entre novamente para continuar'
            });
            return;
        }
        console.log(aluno_id);

        $.ajax({
            type: "DELETE",
            url: "../api/deletar_aluno",
            data: {
                aluno_id: $('#id_aluno').val(),
                token_gestao: $('#token_gestao').val(),
                gestao_id: $('#gestao_id').val()
            },
            dataType: "json",
        success: function (response) {
            if(response.erro == 'n'){
                Swal.fire({
                    icon: 'sucess',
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