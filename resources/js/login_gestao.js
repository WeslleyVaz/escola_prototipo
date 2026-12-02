$(document).ready(function() {
    $('#btnentrargestao').click(function() {

        var cpf = $('#cpf-gestao').val();
        var senha = $('#senha-gestao').val();

        if(cpf === '' || senha === '') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Preencha todos os campos!',
            });
            return;
        }

        if(senha.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'A senha deve ter pelo menos 6 caracteres!',
            });
            return;
        }

        $.ajax({

            url: "../api/Login_gestao",
            method: "POST",
            data: {
                cpf: $('#cpf-gestao').val(),
                senha: $('#senha-gestao').val()
            },
            success: function (response) {  
                console.log(response);
                if (response.erro == 'n') {

                    $.cookie('token_gestao', response.token, { expires: 7, path: '/' });
                    $.cookie('gestao_id', response.gestao.id, { expires: 7, path: '/' });

                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: 'Login realizado com sucesso!'
                    });
                    console.log("Cheguei aqui");
                    setTimeout(function() {
                        window.location.href = "../dashboard-coordenacao";
                    }, 5000);
                
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: 'Não foi possível realizar o login. Tente novamente.'
                    });
                }
            }
            
        })
    });
});
