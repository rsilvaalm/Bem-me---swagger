<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsers extends Command
{
    protected $signature = 'users:list';

    protected $description = 'Lista os usuários da API de parceiros';

    public function handle(): int
    {
        $this->table(['E-mail', 'Nome', 'Ativo', 'Último login'], User::orderBy('email')->get()->map(fn (User $u) => [
            $u->email, $u->name, $u->is_active ? 'sim' : 'não', $u->last_login_at?->timezone(config('partners.timezone'))->format('d/m/Y H:i') ?? '—',
        ]));

        return self::SUCCESS;
    }
}
