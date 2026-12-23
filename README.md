# bem.me — API de parceiros

Dados da bem.me para parceiros, em `parceiros.bemme.app.br`. Projeto Laravel 12 só de API:
sem painel, sem sessão, sem cookies. Documentação Swagger (OpenAPI) gerada do próprio código pelo
[Scramble](https://scramble.dedoc.co) em **`/docs/api`** (JSON em `/docs/api.json`).

## Banco: `site_bemme`

Banco próprio, com usuário do MySQL que só enxerga ele. **Nunca** aponte esta aplicação para o banco do app (`bemme`):
uma chave vazada aqui não pode chegar aos membros.

| Tabela | Quem grava | O quê |
|---|---|---|
| `waitlist_entries` | o site (`Bem.me---Landing-page`, `/lista-de-espera`) e `POST /api/v1/waitlist` (páginas do marketing) | lista de espera do app; um registro por e-mail; `api_user_id` nulo = veio do site |
| `users` | o painel (admin.bemme.app.br → Site → API de parceiros) | quem consome a API e as permissões (`permissions`) |
| `password_reset_tokens` | o painel | links de "defina sua senha" (7 dias, uso único) |
| `api_permissions` | as migrações daqui | catálogo do que pode ser liberado; o painel lê para montar as opções |
| `personal_access_tokens` | login | tokens (Sanctum; só o hash fica no banco; dono `api_user`) |

As migrações de todo o banco moram **aqui**; o site e o painel só leem e gravam. Publicar esta aplicação (com `migrate`) antes do site e do painel.

`tokenable_type` dos tokens é `api_user` (morph map no `AppServiceProvider`): o painel apaga os tokens por esse nome ao desativar ou excluir alguém. Não mudar.

## Autenticação

Toda requisição exige token, menos o login. O cadastro é no painel, que gera um link para a pessoa definir a senha (forte); sem senha definida, o login recusa.

1. `POST /api/v1/auth/login` `{email, password}` → `{token, token_type: "Bearer", expires_at, user}`
2. Demais chamadas com `Authorization: Bearer {token}`. O token vale `PARTNERS_TOKEN_TTL` minutos (padrão 24 h).
3. `POST /api/v1/auth/logout` invalida o token.

**Permissões por rota.** Cada rota de dados tem `->middleware('permission:<chave>')`; a chave precisa estar em `users.permissions` (marcada no painel), senão `403`. É lida a cada requisição: tirar a permissão no painel vale na hora. Rota nova com permissão nova: migração que insere a linha em `api_permissions` (chave, nome, descrição, rotas) + o middleware na rota. A documentação mostra o `403` sozinha (`App\Docs\DocumentPermissions`), sem citar a chave da permissão: não escreva "Exige a permissão…" nas descrições.

Login com 10 tentativas por minuto por IP; demais rotas, 120/min. Usuário desativado perde o acesso na hora.

## Endpoints

| Endpoint | Função |
|---|---|
| `GET /api/v1/waitlist?from=&to=&consent=&per_page=&page=` (`waitlist.read`) | lista de espera, mais recente primeiro, paginada (50 por página, até 200). `from`/`to` (`AAAA-MM-DD`, inclusive) filtram pela data de entrada no horário de Brasília; `consent=true` só quem autorizou mensagens |
| `GET /api/v1/waitlist/count?from=&to=` (`waitlist.read`) | quantidade de inscritos no período (mesmas regras de data): `{from, to, total, with_consent, without_consent}` |
| `POST /api/v1/waitlist` (`waitlist.write`, 60/min) | grava um cadastro de página externa: `name`, `phone` (com máscara ou +55), `email`, `city?`, `marketing_consent`, `consent_text` (obrigatório com autorização), `page?` (identificação da página), `source?`, `utm?` (`source, medium, campaign, content, term`). O e-mail é a chave: de novo, atualiza (`200`) sem apagar o que não veio; novo, `201`. Quem só grava não lê a lista |

Datas saem em ISO 8601 no horário de Brasília; no banco ficam em UTC.

## Textos em português

Tudo o que a API responde está em português: validação (`lang/pt_BR/validation.php` e mensagens nos FormRequests), erros de HTTP e "não autenticado" (`bootstrap/app.php`), paginação (`lang/pt_BR/pagination.php`). Na documentação, as frases que o Scramble gera em inglês são trocadas em `App\Docs\TranslateDocs`; nomes de esquema com `#[SchemaName]`. Os textos fixos da página `/docs/api` (Stoplight Elements: "Overview", "Send API Request"…) são do componente, sem opção de idioma: `resources/views/vendor/scramble/docs.blade.php` (cópia da view do Scramble) troca na tela os que aparecem, pelo mapa no fim do arquivo. A mesma view aplica a marca (cores do painel, Inter e Fraunces, logo horizontal de `resources/brand/logo.svg` no topo do menu, ícone de `resources/brand/icone.svg` na aba, caixas escuras em marrom escuro) e esconde o selo "powered by Stoplight". Atualizou o Scramble? Compare a view com a de `vendor/dedoc/scramble/resources/views/docs.blade.php`.

## Usuários

Cadastro, permissões, novo link de senha, desativação e exclusão: **no painel** (Site → API de parceiros). No terminal ficam só a consulta e o corte de emergência:

```bash
php artisan users:list
php artisan users:deactivate parceiros@bemme.app.br   # corta o acesso e os tokens
```

## Versões

A versão aparece na documentação (`config/scramble.php`, `info.version`, ou `API_VERSION` no `.env`) e o histórico fica só aqui. Cada ajuste ganha uma versão: **mudança nos endpoints** sobe o número do meio (1.3.0 → 1.4.0); **customização** (textos, aparência) sobe o último (1.4.0 → 1.4.1). Atualize a versão e esta tabela.

| Versão | Tipo | O que mudou |
|---|---|---|
| 1.5.1 | Customização | a documentação não cita mais as permissões exigidas (o 403 continua descrito) |
| 1.5.0 | Endpoints | `POST /waitlist` (cadastros das páginas do marketing, permissão `waitlist.write`); a inscrição traz `origin`, `page` e `utm`, e `city`/`source` podem ser nulos |
| 1.4.3 | Customização | caixas escuras em marrom escuro, logo horizontal no topo do menu, ícones (inclusive os do menu) em marrom escuro; logo centralizada; nome "API de parceiros"; histórico de versões saiu da visão geral |
| 1.4.2 | Customização | cores, fontes e ícone da bem.me na documentação; sem o selo "powered by Stoplight" |
| 1.4.1 | Customização | apresentação revista ("começando pelo marketing" saiu) e textos fixos da documentação em português |
| 1.4.0 | Endpoints | `GET /waitlist/count` (quantidade de inscritos no período) |
| 1.3.0 | Endpoints | saiu `GET /auth/me`; rotas de acesso chamadas Login e Logout |
| 1.2.0 | Endpoints | login só com `email` e `password` (sem `device_name`) e sem `permissions` na resposta; exemplos genéricos |
| 1.1.0 | Endpoints | permissão por rota liberada no painel (`403` sem ela); mensagens e documentação em português |
| 1.0.0 | — | primeira versão: login, logout e lista de espera com filtro por período |

## Desenvolvimento (Docker em `../Bem-me---Docker`)

Container `bemme_swagger`, host `http://parceiros.bem.me.local` (precisa estar no `hosts` do Windows).

```bash
docker compose exec bemme_swagger composer install
docker compose exec -u www-data bemme_swagger php artisan migrate

# testes: sempre com SQLite em memória (as DB_* do compose apontam para o site_bemme)
docker compose exec -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: bemme_swagger php artisan test
```

Rode o artisan como `www-data` (`-u www-data`): como root, os arquivos criados em `storage/` ficam do root e o PHP para de gravar.
