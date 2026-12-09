@extends('layouts.app')

@section('title', $isManagement ? 'Alunos - Gestão' : 'Alunos')
@section('page-heading', $isManagement ? 'Alunos - Gestão' : 'Alunos')
@section('active-page', 'alunos')
@section('navigation-role', $isManagement ? 'coordination' : 'inspector')
@section('user-name', $isManagement ? 'Gestão Escolar' : 'Amanda Silva')
@section('role-label', $isManagement ? 'Coordenação' : 'Inspetora Escolar')
@section('role-initial', $isManagement ? 'C' : 'A')


@section('content')
    <section class="section-intro">
        <h2>Alunos cadastrados</h2>
        <p>Consulte as informações dos alunos e de seus responsáveis.</p>
    </section>

    <section class="table-section" aria-labelledby="students-table-title">
        <input type="hidden" id="aluno_id">
        <div class="section-heading-row">
            <h2 id="students-table-title"><i class="bi bi-people" aria-hidden="true"></i> Lista de alunos</h2>
            <span class="content-description">{{ $dados->count() }} {{ $dados->count() === 1 ? 'aluno' : 'alunos' }}</span>
        </div>

        <div class="table-responsive data-table-wrap">
            <table class="table data-table">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col">Responsável</th>
                        <th scope="col">RM</th>
                        <th scope="col">Turma</th>
                        <th scope="col">Imagem</th>
                        <th scope="col">Telefone do responsável</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $d)
                        <tr>
                            <td><strong>{{ $d['nome'] }}</strong></td>
                            <td>{{ $d['nome_responsavel'] }}</td>
                            <td>{{ $d['rm'] }}</td>
                            <td>{{ $d['turma'] }}</td>
                            <td>
                                @if (!empty($d['imagem']))
                                    <img class="rounded-circle object-fit-cover" src="{{ Storage::url($d['imagem']) }}" alt="Foto de {{ $d['nome'] }}" width="44" height="44">
                                @else
                                    <span class="text-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $d['numero_responsavel'] }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ url('/EditarAluno/' . $d['id']) }}"class="btn btn-outline-secondary btn-sm">Editar</a>
                                    <button type="button" class="btn btn-soft-red btn-small btn-deletar-aluno" data-aluno-id="{{ $d['id'] }}">Excluir</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="7">Nenhum aluno cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>
     @vite(['resources/js/DeletarAluno.js'])
     @vite(['resources/js/editar_alunos.js'])
@endsection
