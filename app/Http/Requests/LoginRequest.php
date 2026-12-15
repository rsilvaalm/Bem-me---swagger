<?php

namespace App\Http\Requests;

use Dedoc\Scramble\Attributes\SchemaName;
use Illuminate\Foundation\Http\FormRequest;

#[SchemaName('Login')]
class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            /**
             * E-mail do usuário da API.
             *
             * @example parceiros@bemme.app.br
             */
            'email' => ['required', 'string', 'email', 'max:255'],
            /** Senha do usuário da API. */
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Confira o e-mail.',
            'password.required' => 'Informe a senha.',
        ];
    }
}
