<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class editar_alunos
{
   public function index(Request $request)
   {
       return view('EditarAluno');
   }
}
