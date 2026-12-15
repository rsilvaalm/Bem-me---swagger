<?php

namespace App\Providers;

use App\Docs\DocumentPermissions;
use App\Docs\TranslateDocs;
use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Nome fixo do dono dos tokens (`personal_access_tokens.tokenable_type`): o painel da bem.me apaga os tokens
        // de um usuário desativado por esse nome, sem depender do nome da classe.
        Relation::enforceMorphMap(['api_user' => User::class]);

        // Usuário desativado perde o acesso na hora, mesmo com token ainda dentro da validade.
        Sanctum::authenticateAccessTokensUsing(
            fn (PersonalAccessToken $token, bool $isValid) => $isValid && (bool) $token->tokenable?->is_active
        );

        // A documentação (/docs/api) é pública: mostra só como usar a API, nenhum dado. Os dados exigem token.
        Gate::define('viewApiDocs', fn ($user = null) => true);

        Scramble::configure()
            ->withOperationTransformers(DocumentPermissions::class)
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(SecurityScheme::http('bearer'));
                (new TranslateDocs)($openApi);
            });
    }
}
