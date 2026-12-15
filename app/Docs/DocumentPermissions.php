<?php

namespace App\Docs;

use Dedoc\Scramble\Contracts\OperationTransformer;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\RouteInfo;

/** Rotas com `permission:<chave>`: a documentação mostra a permissão exigida e a resposta 403. */
class DocumentPermissions implements OperationTransformer
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        foreach ($routeInfo->route->gatherMiddleware() as $middleware) {
            if (! is_string($middleware) || ! str_starts_with($middleware, 'permission:')) {
                continue;
            }

            $body = (new ObjectType)
                ->addProperty('message', (new StringType)->setDescription('Mensagem do erro.')->example('Seu acesso não inclui esta consulta. Fale com a bem.me para liberar.'))
                ->setRequired(['message']);

            $operation->addResponse(Response::make(403)
                ->setDescription('Sem a permissão `'.substr($middleware, 11).'` no cadastro do usuário')
                ->setContent('application/json', Schema::fromType($body)));
        }
    }
}
