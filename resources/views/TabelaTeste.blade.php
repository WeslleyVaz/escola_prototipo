<div>
<!-- estudar para colocar alunos -->
    @extends('layouts.app')

    @section('title', 'TabelaTeste')

    @section('content')

    <h2 class="text-center">Tabela Alunos</h2>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">Nome</th>
      <th scope="col">Responsavel</th>
      <th scope="col">Rm</th>
      <th scope="col">Turma</th>
      <th scope="col">imagem</th>
      <th scope="col">Numero do responsavel</th>
      <th scope="col">ações</th>
    </tr>
  </thead>
@foreach ($dados as $d)
  <tbody>
    <tr>
        <td>{{ $d['nome'] }}</td>
        <td>{{ $d['nome_responsavel'] }}</td>
        <td>{{ $d['rm'] }}</td>
        <td>{{ $d['turma'] }}</td>
        <td>
          @if(isset($d['imagem']))
              <img src="{{  Storage::url($d['imagem']) }}" alt="imagem" style="max-width: 100px; max-height: 100px;">
          @endif
        </td>
        <td>{{ $d['numero_responsavel'] }}</td>
        <td>
          <a href="#" class="btn btn-primary">Editar</a>
          <a onclick="deletar_aluno({{ $d['id'] }})" class="btn btn-danger">Excluir</a>

    </tr>
  </tbody>
@endforeach



</table>

    @endsection




</div>
