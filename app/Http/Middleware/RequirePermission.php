<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * `->middleware('permission:waitlist.read')`: o usuário do token precisa ter a permissão marcada no painel. Lida a
 * cada requisição, então tirar a permissão no painel vale na hora, mesmo para tokens já emitidos.
 */
class RequirePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (! $request->user()?->canUse($permission)) {
            return response()->json(['message' => 'Seu acesso não inclui esta consulta. Fale com a bem.me para liberar.'], 403);
        }

        return $next($request);
    }
}
