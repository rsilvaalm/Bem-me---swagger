<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Inscrição na lista de espera do app (gravada pelo site). */
class WaitlistEntry extends Model
{
    protected function casts(): array
    {
        return ['marketing_consent' => 'boolean', 'consented_at' => 'datetime'];
    }
}
