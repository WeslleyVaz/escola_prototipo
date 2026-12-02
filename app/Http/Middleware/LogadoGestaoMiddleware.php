<?php

namespace App\Http\Middleware;

use App\Models\Gestao;
use App\Models\GestaoToken;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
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
        $gestao_id = Cookie::get('gestao_id');
        $token_gestao = Cookie::get('token_gestao');

        if ($gestao_id && $token_gestao) {
            $gestaoToken = GestaoToken::where('gestao_id', $gestao_id)
                ->where('token_gestao', $token_gestao)
                ->where('valido_ate', '>', Carbon::now())
                ->first();

            if ($gestaoToken) {
                $gestao = Gestao::find($gestao_id);

                if ($gestao) {
                    $request->gestao_id = $gestao;

                    return $next($request);
                }
            }
        }

        Cookie::queue(Cookie::forget('token_gestao'));
        Cookie::queue(Cookie::forget('gestao_id'));

        return redirect()->route('login-gestao');
    }
}
