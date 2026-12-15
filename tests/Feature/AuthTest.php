<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $attrs = []): User
    {
        return User::create(['name' => 'Parceiros bem.me', 'email' => 'parceiros@bemme.app.br', 'password' => 'Senha-forte-123', 'permissions' => ['waitlist.read']] + $attrs);
    }

    public function test_login_devolve_token_que_abre_as_rotas(): void
    {
        $this->user();

        $login = $this->postJson('/api/v1/auth/login', ['email' => 'PARCEIROS@bemme.app.br', 'password' => 'Senha-forte-123'])
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->assertJsonPath('user.email', 'parceiros@bemme.app.br')
            ->assertJsonMissingPath('user.permissions');

        $this->withToken($login->json('token'))->getJson('/api/v1/waitlist')->assertOk();
    }

    public function test_senha_errada_e_conta_inexistente_dao_a_mesma_resposta(): void
    {
        $this->user();

        $wrong = $this->postJson('/api/v1/auth/login', ['email' => 'parceiros@bemme.app.br', 'password' => 'errada'])->assertStatus(422);
        $missing = $this->postJson('/api/v1/auth/login', ['email' => 'nao@existe.com', 'password' => 'errada'])->assertStatus(422);

        $this->assertSame($wrong->json(), $missing->json());
    }

    public function test_convite_pendente_sem_senha_nao_entra(): void
    {
        User::create(['name' => 'Novo', 'email' => 'novo@bemme.app.br', 'permissions' => []]);

        $this->postJson('/api/v1/auth/login', ['email' => 'novo@bemme.app.br', 'password' => ''])->assertStatus(422);
        $this->postJson('/api/v1/auth/login', ['email' => 'novo@bemme.app.br', 'password' => 'qualquer'])->assertStatus(422);
    }

    public function test_sem_a_permissao_da_rota_da_403_e_vale_na_hora(): void
    {
        $user = $this->user(['permissions' => []]);
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/waitlist')->assertStatus(403)->assertJsonPath('message', 'Seu acesso não inclui esta consulta. Fale com a bem.me para liberar.');

        $user->update(['permissions' => ['waitlist.read']]);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/waitlist')->assertOk();
    }

    public function test_erros_http_em_portugues(): void
    {
        $this->getJson('/api/v1/nao-existe')->assertStatus(404)->assertJsonPath('message', 'Endereço não encontrado. Confira a rota na documentação: /docs/api.');
        $this->getJson('/api/v1/auth/login')->assertStatus(405);
    }

    public function test_sem_token_da_401_em_json(): void
    {
        $this->get('/api/v1/waitlist')->assertStatus(401)->assertJsonStructure(['message']);
    }

    public function test_usuario_desativado_perde_o_acesso_e_nao_entra(): void
    {
        $user = $this->user();
        $token = $user->createToken('api')->plainTextToken;
        $user->update(['is_active' => false]);

        $this->withToken($token)->getJson('/api/v1/waitlist')->assertStatus(401);
        $this->postJson('/api/v1/auth/login', ['email' => 'parceiros@bemme.app.br', 'password' => 'Senha-forte-123'])->assertStatus(422);
    }

    public function test_token_vencido_nao_vale(): void
    {
        $token = $this->user()->createToken('api', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/waitlist')->assertStatus(401);
    }

    public function test_logout_invalida_o_token(): void
    {
        $token = $this->user()->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertNoContent();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/waitlist')->assertStatus(401);
    }
}
