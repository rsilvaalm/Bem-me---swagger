<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/** Desativa um usuário da API e apaga os tokens dele (perde o acesso na hora). Reativar: no painel (Site → API de parceiros). */
class DeactivateUser extends Command
{
    protected $signature = 'users:deactivate {email}';

    protected $description = 'Desativa um usuário da API de parceiros e revoga os tokens';

    public function handle(): int
    {
        $user = User::where('email', mb_strtolower(trim($this->argument('email'))))->first();
        if (! $user) {
            $this->error('Usuário não encontrado.');

            return self::FAILURE;
        }

        $user->update(['is_active' => false]);
        $revoked = $user->tokens()->delete();
        $this->info("Desativado: {$user->email} ({$revoked} token(s) revogado(s)).");

        return self::SUCCESS;
    }
}
