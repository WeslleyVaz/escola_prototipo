<?php

namespace App\Http\Middleware;

use App\Models\gestao;
use App\Models\GestaoToken;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class LogadoGestaoMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $gestao_id = $request->cookie('gestao_id');
        $token_gestao = $request->cookie('token_gestao');

        if ($gestao_id && $token_gestao) {
            $gestao_token = GestaoToken::where('gestao_id', $gestao_id)
                ->where('valido_ate', '>', Carbon::now())
                ->get()
                ->first(fn (GestaoToken $gestaoToken): bool => Hash::check($gestao->id . $gestao->cpf . $gestaoToken->created_at, $gestaoToken->token_gestao));

            $gestao = gestao::find($gestao_id);

            if ($gestao_token && $gestao) {
                $request->gestao = $gestao;

                return $next($request);
            }
        }

        Cookie::queue(Cookie::forget('gestao_id'));
        Cookie::queue(Cookie::forget('token_gestao'));

        return redirect()->route('login-gestao');
    }
}
