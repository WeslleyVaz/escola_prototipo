
@extends('layouts.auth')

@section('title', 'Login Gestão')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

 @vite('resources/js/login_gestao.js')


    <main class="auth-stage auth-stage-login auth-stage-management">
        <header class="login-brand">
            <img class="auth-logo" src="{{ asset('sesi-logo.png') }}" alt="SESI" width="286" height="286">
        </header>

        <section class="login-panel" aria-labelledby="login-title">
            <span class="login-emblem" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <h1 id="login-title">Login gestão</h1>

            <div class="login-form" id="login-gestao">

                <div class="mb-3">
                    <label class="form-label" for="cpf-gestao">CPF</label>
                    <div class="input-with-icon">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input class="form-control" id="cpf-gestao" type="text" inputmode="numeric" autocomplete="username" placeholder="000.000.000-00">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="senha-gestao">Senha</label>
                    <div class="input-with-icon">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input class="form-control" id="senha-gestao" type="password" autocomplete="current-password" placeholder="Sua senha de acesso">
                        <button class="input-action" type="button" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button>
                    </div>
                </div>

                <div class="mb-3">
                <button class="btn sesi-pill login-submit" id="btnentrargestao" type="button">Entrar</button>
                </div>
            </div>
        </section>
    </main>
@endsection
