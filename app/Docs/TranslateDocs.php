<?php

namespace App\Docs;

use Dedoc\Scramble\Support\Generator\OpenApi;
use SplObjectStorage;

/**
 * Troca as frases que o Scramble escreve sozinho em inglês ("Validation error", "Paginated set of…") por português.
 * Percorre o documento inteiro antes de ele virar a página /docs/api e o /docs/api.json.
 */
class TranslateDocs
{
    private const TEXTS = [
        'Too many requests' => 'Muitas requisições (limite por minuto)',
        'Error overview.' => 'Mensagem do erro.',
        'Errors overview.' => 'Mensagem do erro.',
        'No content' => 'Sem conteúdo',
        'Validation error' => 'Dados inválidos',
        'A detailed description of each field that failed validation.' => 'Mensagens de cada campo com erro.',
        'Unauthenticated' => 'Token ausente, inválido ou vencido',
        'Authorization error' => 'Sem permissão',
        'Not found' => 'Não encontrado',
        'Paginated set' => 'Lista paginada',
        'Generated paginator links.' => 'Links da paginação.',
        'Base path for paginator generated URLs.' => 'Endereço base dos links da paginação.',
        'Number of items shown per page.' => 'Itens por página.',
        'Number of the first item in the slice.' => 'Posição do primeiro item desta página.',
        'Number of the last item in the slice.' => 'Posição do último item desta página.',
        'Total number of items being paginated.' => 'Total de itens no período filtrado.',
    ];

    public function __invoke(OpenApi $openApi): void
    {
        $this->walk($openApi, new SplObjectStorage);
    }

    private function walk(mixed $node, SplObjectStorage $seen): void
    {
        if (is_array($node)) {
            foreach ($node as $item) {
                $this->walk($item, $seen);
            }

            return;
        }
        if (! is_object($node) || $seen->contains($node)) {
            return;
        }
        $seen->attach($node);

        foreach (get_object_vars($node) as $property => $value) {
            if ($property === 'description' && is_string($value)) {
                $node->description = $this->translate($value);
            } else {
                $this->walk($value, $seen);
            }
        }
    }

    private function translate(string $text): string
    {
        if (preg_match('/^Paginated set of `(.+)`$/', $text, $m)) {
            return "Lista paginada de `{$m[1]}`";
        }

        return self::TEXTS[$text] ?? $text;
    }
}
