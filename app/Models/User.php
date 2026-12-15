<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Usuário da API (um parceiro ou uma pessoa da equipe de marketing). Cadastro, permissões e desativação ficam no
 * painel da bem.me; aqui ele só entra e usa o que foi liberado.
 */
class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'is_active', 'last_login_at', 'permissions'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', 'password_set_at' => 'datetime', 'permissions' => 'array',
            'is_active' => 'boolean', 'last_login_at' => 'datetime',
        ];
    }

    public function canUse(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? [], true);
    }
}
