<?php

namespace App\Http\Resources;

use App\Models\WaitlistEntry;
use Dedoc\Scramble\Attributes\SchemaName;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin WaitlistEntry */
#[SchemaName('InscricaoListaDeEspera')]
class WaitlistEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tz = config('partners.timezone');

        return [
            'id' => $this->id,
            'name' => $this->name,
            /**
             * Celular com DDD, só números.
             *
             * @example 11912345678
             */
            'phone' => $this->phone,
            'email' => $this->email,
            'city' => $this->city,
            /** Como conheceu a bem.me: instagram, indicacao, encontros, whatsapp, google ou outro (nulo se a página não perguntou). */
            'source' => $this->source,
            /**
             * O texto da opção, como a pessoa viu.
             *
             * @example Instagram
             */
            'source_label' => $this->source ? (config('partners.waitlist_sources')[$this->source] ?? $this->source) : null,
            /**
             * De onde veio a inscrição: `site` (formulário do site da bem.me) ou `api` (enviada por um usuário da API, ex.:
             * páginas do marketing).
             */
            'origin' => $this->api_user_id ? 'api' : 'site',
            /**
             * Página ou campanha que enviou (só nas inscrições vindas da API).
             *
             * @example lista-de-espera
             */
            'page' => $this->page,
            /** UTMs da visita, quando enviadas (`source`, `medium`, `campaign`, `content`, `term`). */
            'utm' => $this->utm,
            /** Autorizou receber mensagens por WhatsApp e e-mail. Sem autorização, não envie mensagens. */
            'marketing_consent' => $this->marketing_consent,
            /** Quando autorizou (nulo sem autorização). */
            'consented_at' => $this->consented_at?->timezone($tz)->toIso8601String(),
            /** Texto exato que a pessoa autorizou. */
            'consent_text' => $this->consent_text,
            /** Entrada na lista. */
            'created_at' => $this->created_at->timezone($tz)->toIso8601String(),
            /** Última atualização (quem entra de novo com o mesmo e-mail atualiza os dados). */
            'updated_at' => $this->updated_at->timezone($tz)->toIso8601String(),
        ];
    }
}
