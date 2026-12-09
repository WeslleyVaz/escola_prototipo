<?php

namespace App\Http\Controllers;

use App\Models\aluno;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class AlunoController
{
    // criar aluno
    public function salvar_aluno(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:aluno,nome',
            'nome_responsavel' => 'required|string|max:255',
            'rm' => 'required|string|max:10|unique:aluno,rm',
            'turma' => 'required|string|max:10',
            'numero_responsavel' => 'required|string|max:30',
            'imagem' => 'nullable|image|max:100000000',
        ]);

        try {
            $aluno = new aluno;
            if ($request->hasFile('imagem')) {
                $aluno->imagem = $request->file('imagem')->store('imagens', 'public');
            }
            $aluno->nome = $request->nome;
            $aluno->nome_responsavel = $request->nome_responsavel;
            $aluno->rm = $request->rm;
            $aluno->turma = $request->turma;
            $aluno->numero_responsavel = $request->numero_responsavel;

            $aluno->save();

            return response()->json(['message' => 'Aluno cadastrado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao cadastrar aluno!', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function tabela_html(Request $request){
        
        $dados = Aluno::select('aluno.nome, aluno.nome_responsavel, aluno.rm, aluno.turma, aluno.numero_responsavel')
        ->join('alunos', '=', 'aluno.id')
        ->get();
        
        return view('TabelaTeste');

    }

    
    public function listar_alunos(Request $request){
            $dados_alunos = Aluno::all();
            $isManagement = (bool) $request->route('isManagement', false);

            return view('alunos', [
                'dados' => $dados_alunos,
                'isManagement' => $isManagement,
            ]);
    }

    //public function TabelaTeste(Request $request){
       // $dados_alunos = Aluno::all();
      //  return view('TabelaTeste')->with('dados',$dados_alunos);

  //  }

    public function deletar_aluno(Request $request)
{
    $request->validate([
        'aluno_id' => 'required|integer|exists:aluno,id',
    ]);

    try {
        $aluno = Aluno::findOrFail($request->aluno_id);
        $aluno->delete();

        return response()->json([
            'message' => 'Aluno deletado com sucesso!',
            'erro' => 'n'
        ], 200);

    } catch (\Throwable $th) {
        return response()->json([
            'message' => 'Erro ao deletar aluno!',
            'erro' => 's',
            'msg_erro' => $th->getMessage()
        ], 500);
    }
    }

    
    public function editar_aluno(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:aluno,id',
            'nome' => 'required|string|max:255',
            'nome_responsavel' => 'required|string|max:255',
            'rm' => 'required|string|max:10',
            'turma' => 'required|string|max:10',
            'numero_responsavel' => 'required|string|max:30',
            'imagem' => 'nullable|image|max:100000000',
        ]);

        try {
            $aluno = Aluno::findOrFail($request->id);

            if ($request->hasFile('imagem')) {
                $aluno->imagem = $request->file('imagem')->store('imagens', 'public');
            }

            $aluno->nome = $request->nome;
            $aluno->nome_responsavel = $request->nome_responsavel;
            $aluno->rm = $request->rm;
            $aluno->turma = $request->turma;
            $aluno->numero_responsavel = $request->numero_responsavel;

            $aluno->save();

            return response()->json(['message' => 'Aluno atualizado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao atualizar aluno!', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

}   
