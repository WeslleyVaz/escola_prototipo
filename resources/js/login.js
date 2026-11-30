$(document).ready(function() {
    $('#btnentrarinspetora').click(function() {

        var cpf = $('#cpf').val();
        var senha = $('#senha').val();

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
            url: '/api/login_inspetoras',
            type: 'POST',
            data: {
                cpf: $('#cpf').val(),
                senha: $("#senha").val()
            },
            success: function(response) {
                console.log(response);
                if(response.erro === 'n') {

                    $.cookie('inspetora_token', response.token, { expires: 7 });
                    $.cookie('inspetoras_id', response.inspetora.id, { expires: 7 });
                    

                    Swal.fire({
                        icon: 'sucess',
                        title: 'Sucesso!',
                        text: 'Login realizado com sucesso'
                    });

                    setTimeout(function () { 
                        window.location.href = '../dashboard-inspetoras';
                     }, 3000);

                } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Não foi possível realizar o login. Tente novamente.',
                });
                }
            }
        });
    });
    });
    
