$(document).ready(function() {
    $("#Salvar").click(function() {
        if ($('#nome').val() == "" || $('#nome_responsavel').val() == "" || $('#rm').val() == "" || $('#turma').val() == "" || $('#numero_responsavel').val() == "" ) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Por favor, preencha todos os campos.',
            });
            return false;
        }

        const token_gestao = $.cookie('token_gestao');
        const gestao_id = $.cookie('gestao_id');

        if($('#token_gestao').val() == "" || $('#gestao_id').val() == "") {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Entre novamente para continuar'
            });
            setTimeout(function() {
                window.location.href = '../login-gestao';
            }, 3000);
            return;
        }
        let formData = new FormData();
        let file = $("#imagem")[0].files[0];
        if (file && file.size > 100000000) {
            Swal.fire({
                icon: "warning",
                title: "imagem gigantesca slc",
                text: "coloque uma imagem mais magra pfvr"
            })
            return;
        }
        if (file) {
            formData.append("imagem", file);
        }
        formData.append("id", $("#aluno_id").val());
        formData.append("nome", $("#nome").val());
        formData.append("nome_responsavel", $("#nome_responsavel").val());
        formData.append("rm", $("#rm").val());
        formData.append("turma", $("#turma").val());
        formData.append("numero_responsavel", $("#numero_responsavel").val());
        formData.append("gestao_id", gestao_id);
        formData.append("token_gestao", token_gestao);

        $.ajax({
            type: "PUT",
            url: "../api/editar_aluno",
            data: formData,
            processData: false,
            contentType: false,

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
                    text: JSON.stringify(response.responseJSON.msg_erros)
                });
            }
        });
    });
});