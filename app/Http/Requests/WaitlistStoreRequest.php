<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WaitlistStoreRequest extends FormRequest
{
    public const UTM = ['source', 'medium', 'campaign', 'content', 'term'];

    /** Aceita o celular com máscara e com +55, o e-mail em qualquer caixa e a página com espaços nas pontas. */
    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D/', '', (string) $this->input('phone'));
        if (strlen($phone) === 13 && str_starts_with($phone, '55')) {
            $phone = substr($phone, 2);
        }

        $this->merge([
            'phone' => $phone,
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'name' => trim((string) $this->input('name')),
            'city' => $this->filled('city') ? trim((string) $this->input('city')) : null,
            'page' => $this->filled('page') ? mb_strtolower(trim((string) $this->input('page'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            /**
             * Nome, como a pessoa escreveu.
             *
             * @example Ana Souza
             */
            'name' => ['required', 'string', 'max:120'],
            /**
             * WhatsApp com DDD. Aceita com máscara e com +55; é gravado só com os números.
             *
             * @example (11) 91234-5678
             */
            'phone' => ['required', 'regex:/^[1-9]{2}9\d{8}$/'],
            /**
             * E-mail. É a chave da inscrição: o mesmo e-mail de novo atualiza a inscrição existente, em vez de criar outra.
             *
             * @example ana@email.com
             */
            'email' => ['required', 'email', 'max:160'],
            /**
             * Cidade (opcional).
             *
             * @example Recife
             */
            'city' => ['nullable', 'string', 'max:120'],
            /** Autorizou receber o convite e mensagens por WhatsApp e e-mail (a caixa de autorização da página). */
            'marketing_consent' => ['required', 'boolean'],
            /**
             * O texto exato da autorização que a pessoa viu na página. Obrigatório quando `marketing_consent` é verdadeiro.
             *
             * @example Autorizo a bem.me a me enviar o convite e mensagens sobre o app por WhatsApp e e-mail. Posso cancelar quando quiser.
             */
            'consent_text' => ['required_if:marketing_consent,true', 'nullable', 'string', 'max:255'],
            /**
             * Identificação da página ou campanha, em letras minúsculas, números e hífen. Cada página manda a sua.
             *
             * @example lista-de-espera
             */
            'page' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9][a-z0-9-]*$/'],
            /** Como conheceu a bem.me, se a página perguntar: instagram, indicacao, encontros, whatsapp, google ou outro. */
            'source' => ['nullable', Rule::in(array_keys(config('partners.waitlist_sources')))],
            /** UTMs da visita, se houver: `utm.source`, `utm.medium`, `utm.campaign`, `utm.content`, `utm.term`. */
            'utm' => ['nullable', 'array:'.implode(',', self::UTM)],
            'utm.*' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome.',
            'name.max' => 'Use no máximo 120 caracteres.',
            'phone.required' => 'Informe o WhatsApp com DDD.',
            'phone.regex' => 'Confira o número: DDD e celular, como (11) 91234-5678.',
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Confira o e-mail.',
            'email.max' => 'Use no máximo 160 caracteres.',
            'city.max' => 'Use no máximo 120 caracteres.',
            'marketing_consent.required' => 'Informe se a pessoa autorizou receber mensagens (true ou false).',
            'marketing_consent.boolean' => 'Use true ou false.',
            'consent_text.required_if' => 'Com a autorização marcada, envie o texto que a pessoa autorizou.',
            'consent_text.max' => 'Use no máximo 255 caracteres.',
            'page.regex' => 'Use letras minúsculas, números e hífen (ex.: lista-de-espera).',
            'page.max' => 'Use no máximo 80 caracteres.',
            'source.in' => 'Use instagram, indicacao, encontros, whatsapp, google ou outro.',
            'utm.array' => 'Use só utm.source, utm.medium, utm.campaign, utm.content e utm.term.',
            'utm.*.max' => 'Use no máximo 120 caracteres.',
        ];
    }
}
