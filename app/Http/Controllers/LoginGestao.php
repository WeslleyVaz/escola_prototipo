<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginGestao
{
    public function LoginGestao(Request $request)
    {
        return view('login-gestao');
    }
}
