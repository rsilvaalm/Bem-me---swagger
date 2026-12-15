<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WaitlistCountRequest extends FormRequest
{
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
        ];
    }

    public function messages(): array
    {
        return [
            'from.date_format' => 'Use a data no formato AAAA-MM-DD.',
            'to.date_format' => 'Use a data no formato AAAA-MM-DD.',
            'to.after_or_equal' => 'O fim do período precisa ser igual ou depois do início.',
        ];
    }
}
