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
                senha: $('#senha-gastao').val()
            },
            sucess: function (response) {  
                console.log(response);
                if (response.erro == 'n') {

                    $.Cookie('token_gestao', response.token_gestao,{expires:7});
                    $.Cookie('gestao_id', response.gestao_id,{expires:7});

                    Swal.fire({
                        icon: 'sucess',
                        title: 'Sucesso!',
                        text: 'Login realizado com sucesso!'
                    });

                    setTimeout(function() {
                        window.location.href = "../dashboard-coordenacao";
                    }, 3000);
                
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