<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class cadastro_alunos
{
    public function index(Request $request)
    {
        return view('SalvarAluno');
    }
}
