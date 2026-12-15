<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WaitlistIndexRequest extends FormRequest
{
    /** Aceita também consent=true / consent=false, como se escreve na URL. */
    protected function prepareForValidation(): void
    {
        $consent = $this->query('consent');
        if (is_string($consent) && in_array(strtolower($consent), ['true', 'false'], true)) {
            $this->merge(['consent' => strtolower($consent) === 'true']);
        }
    }

    public function rules(): array
    {
        return [
            /**
             * Primeiro dia do período (data de entrada na lista, horário de Brasília), inclusive.
             *
             * @example 2026-12-01
             */
            'from' => ['nullable', 'date_format:Y-m-d'],
            /**
             * Último dia do período, inclusive.
             *
             * @example 2026-12-31
             */
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            /** Só quem autorizou receber mensagens (`true`) ou só quem não autorizou (`false`). Sem o filtro, todos. */
            'consent' => ['nullable', 'boolean'],
            /**
             * Itens por página, de 1 a 200.
             *
             * @default 50
             */
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
            /**
             * Página.
             *
             * @default 1
             */
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'from.date_format' => 'Use a data no formato AAAA-MM-DD.',
            'to.date_format' => 'Use a data no formato AAAA-MM-DD.',
            'to.after_or_equal' => 'O fim do período precisa ser igual ou depois do início.',
            'consent.boolean' => 'Use true ou false.',
            'per_page.*' => 'Use um número de 1 a 200.',
            'page.*' => 'Use um número de página a partir de 1.',
        ];
    }
}
