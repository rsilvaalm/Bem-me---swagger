<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Inscrição na lista de espera do app, gravada pelo site ou por um usuário da API (`api_user_id`, ex.: páginas do marketing). */
class WaitlistEntry extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'city', 'source', 'page', 'utm', 'api_user_id', 'marketing_consent', 'consented_at', 'consent_text'];

    protected function casts(): array
    {
        return ['marketing_consent' => 'boolean', 'consented_at' => 'datetime', 'utm' => 'array'];
    }
}
