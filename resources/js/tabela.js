$(document).ready(function(){


});

function deletar_usuario(gestao_id){ ;
    let usuario_id = $.cookie('gestao_id');
    let token = $.cookie('token');

    $.ajax({
        type: "delete",
        url: "/api/deletar_usuario",
        data: {
            id_aluno: $('#id_aluno'),
            gestao_id: $('$gestao_id'),
            token: $('#token'),
        },
        dataType: "json",
        success: function (response) {
            if(response.erro == 'n'){
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: 'Usuario deletado com sucesso'
                 }).then(()=> {
                    location.reload();
                 });
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Ocorreu um erro ao deletar o usuario'
                    
                });
            }
        }
    });
}

window.deletar_usuario = deletar_usuario;