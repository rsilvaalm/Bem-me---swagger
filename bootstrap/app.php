<?php

use App\Http\Middleware\ForceJson;
use App\Http\Middleware\RequirePermission;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [ForceJson::class]);
        $middleware->alias(['permission' => RequirePermission::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*'));

        $exceptions->render(fn (AuthenticationException $e, Request $request) => response()->json([
            'message' => 'Token ausente, inválido ou vencido. Entre de novo em POST /api/v1/auth/login.',
        ], 401));

        // Erros de HTTP (rota inexistente, método errado, excesso de requisições…) sempre em português.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }
            $status = $e->getStatusCode();
            $message = match ($status) {
                403 => 'Acesso negado.',
                404 => 'Endereço não encontrado. Confira a rota na documentação: /docs/api.',
                405 => 'Método não aceito nesta rota. Confira na documentação: /docs/api.',
                429 => 'Muitas requisições. Espere um minuto e tente de novo.',
                503 => 'API em manutenção. Tente de novo em alguns minutos.',
                default => $status >= 500 ? 'Erro no servidor. Tente de novo em alguns instantes.' : 'Não foi possível atender à requisição.',
            };

            return response()->json(['message' => $message], $status, $e->getHeaders());
        });

        // Erro inesperado (fora do modo de depuração): mensagem em português, sem detalhes internos.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') || config('app.debug') || $e instanceof ValidationException || $e instanceof HttpResponseException) {
                return null;
            }

            return response()->json(['message' => 'Erro no servidor. Tente de novo em alguns instantes.'], 500);
        });
    })->create();
