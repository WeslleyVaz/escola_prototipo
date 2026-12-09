<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class editar_alunos
{

    public function pagina_editar_aluno(Request $request, $id)
    {
        return view('EditarAluno', compact('id'));
    }
    
}
