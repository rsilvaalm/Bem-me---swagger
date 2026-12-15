<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * @tags Autenticação
 */
class AuthController extends Controller
{
    /**
     * Login
     *
     * Troca e-mail e senha por um token de acesso. Envie o token em todas as outras requisições, no cabeçalho
     * `Authorization: Bearer {token}`. O token vence em `expires_at`; depois disso, entre de novo.
     *
     * A senha é definida pelo link que a bem.me envia por e-mail ao liberar o acesso.
     *
     * @unauthenticated
     *
     * @response array{token: string, token_type: 'Bearer', expires_at: string, user: array{id: int, name: string, email: string}}
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', mb_strtolower($request->string('email')))->first();

        // Mesma resposta e mesmo custo com ou sem conta: não revela quais e-mails existem.
        $valid = Hash::check($request->string('password'), $user?->password ?? Hash::make(Str::random(32)));
        if (! $user || ! $user->password || ! $valid || ! $user->is_active) {
            throw ValidationException::withMessages(['email' => 'E-mail ou senha incorretos.']);
        }

        $expiresAt = now()->addMinutes(config('partners.token_ttl'));
        $token = $user->createToken('api', ['*'], $expiresAt);
        $user->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->timezone(config('partners.timezone'))->toIso8601String(),
            'user' => $this->profile($user),
        ]);
    }

    /**
     * Logout
     *
     * Invalida o token usado nesta requisição.
     */
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    /** @return array{id: int, name: string, email: string} */
    private function profile(User $user): array
    {
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email];
    }
}
