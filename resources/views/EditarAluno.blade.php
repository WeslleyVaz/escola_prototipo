@extends('layouts.app')

@section('title', 'editar aluno(a)')
@section('page-heading', 'Editar aluno(a)')
@section('active-page', 'inicio')
@section('navigation-role', 'coordination')
@section('role-label', 'Coordenação')
@section('role-initial', 'C')

@section('content')
    <section class="section-intro">
        <h2>Editar aluno(a)</h2>
        <p>Preencha os dados para atualizar o aluno(a).</p>
    </section>

    <input type="hidden" id="aluno_id" value="{{ $id }}">
    

    <form id="form-editar-aluno" class="row g-3" novalidate>
        <div class="col-md-6">
            <label for="nome" class="form-label">Nome completo</label>
            <input type="text" class="form-control" id="nome" name="nome" maxlength="255" required>
        </div>
        <div class="col-md-6">
            <label for="nome_responsavel" class="form-label">Responsavel</label>
            <input type="text" class="form-control" id="nome_responsavel" name="nome_responsavel" maxlength="255" required>
        </div>
        <div class="col-md-6">
            <label for="rm" class="form-label">RM</label>
            <input type="text" class="form-control" id="rm" name="rm" inputmode="numeric" maxlength="10" required>
        </div>
        <div class="col-md-6">
            <label for="turma" class="form-label">Turma</label>
            <input type="text" class="form-control" id="turma" name="turma" maxlength="100" required>
        </div>
        <div class="col-md-6">
        <label for="imagem" class="form-label">imagem</label>
        <input class="form-control form-control-sm" type="file" id="imagem" name="imagem">
        </div>
        <div class="col-md-6">
            <label for="numero_responsavel" class="form-label">Numero do responsavel</label>
            <input type="text" class="form-control" id="numero_responsavel" name="numero_responsavel" inputmode="numeric" maxlength="30" required>
        </div>
        <div class="col-12">
            <button type="button" class="btn btn-sesi" id="Salvar">Salvar</button>
        </div>
        <div class="col-12" id="resultado-cadastro" role="status" aria-live="polite"></div>
        
        <div class="form-field">
       
        </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- jQuery Cookie -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>

        
    </form>

    @vite(['resources/js/editar_alunos.js'])
@endsection