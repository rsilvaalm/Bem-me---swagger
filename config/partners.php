<?php

return [
    // Validade do token entregue no login, em minutos (padrão: 24 horas). Depois disso, novo login.
    'token_ttl' => (int) env('PARTNERS_TOKEN_TTL', 1440),

    // Fuso em que as datas são lidas nos filtros e devolvidas nas respostas.
    'timezone' => 'America/Sao_Paulo',

    /*
     * "Como conheceu a bem.me" da lista de espera: valor gravado => texto. Espelha config('site.waitlist.sources')
     * do site (Bem.me---Landing-page); opção nova lá precisa entrar aqui também.
     */
    'waitlist_sources' => [
        'instagram' => 'Instagram',
        'indicacao' => 'Indicação de amigo ou familiar',
        'encontros' => 'Encontros da bem.me',
        'whatsapp' => 'WhatsApp',
        'google' => 'Google',
        'outro' => 'Outro',
    ],
];
