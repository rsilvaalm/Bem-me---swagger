<?php

// Mensagens padrão das regras usadas na API (as específicas de cada campo ficam nos FormRequests).
return [
    'after_or_equal' => 'O campo :attribute precisa ser uma data igual ou depois de :date.',
    'array' => 'O campo :attribute precisa ser uma lista.',
    'boolean' => 'O campo :attribute precisa ser true ou false.',
    'date' => 'O campo :attribute não é uma data válida.',
    'date_format' => 'O campo :attribute precisa estar no formato :format.',
    'email' => 'O campo :attribute precisa ser um e-mail válido.',
    'in' => 'O valor de :attribute não é aceito.',
    'integer' => 'O campo :attribute precisa ser um número inteiro.',
    'max' => [
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute aceita no máximo :max caracteres.',
        'array' => 'O campo :attribute aceita no máximo :max itens.',
    ],
    'min' => [
        'numeric' => 'O campo :attribute precisa ser pelo menos :min.',
        'string' => 'O campo :attribute precisa ter pelo menos :min caracteres.',
        'array' => 'O campo :attribute precisa ter pelo menos :min itens.',
    ],
    'numeric' => 'O campo :attribute precisa ser um número.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute precisa ser um texto.',

    'attributes' => [
        'email' => 'e-mail',
        'password' => 'senha',
        'from' => 'início do período',
        'to' => 'fim do período',
        'consent' => 'autorização',
        'per_page' => 'itens por página',
        'page' => 'página',
    ],
];
