<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WaitlistTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::create(['name' => 'Parceiros bem.me', 'email' => 'parceiros@bemme.app.br', 'password' => 'Senha-forte-123', 'permissions' => ['waitlist.read']]);
        $this->withToken($user->createToken('api')->plainTextToken);
    }

    /** Grava como o site grava: horário em UTC. */
    private function entry(string $email, string $createdAtBrasilia, bool $consent = true): void
    {
        $at = Carbon::parse($createdAtBrasilia, 'America/Sao_Paulo')->utc();
        DB::table('waitlist_entries')->insert([
            'name' => 'Pessoa', 'phone' => '11912345678', 'email' => $email, 'city' => 'Recife', 'source' => 'instagram',
            'marketing_consent' => $consent, 'consented_at' => $consent ? $at : null,
            'consent_text' => $consent ? 'Autorizo…' : null, 'created_at' => $at, 'updated_at' => $at,
        ]);
    }

    public function test_periodo_usa_os_dias_no_horario_de_brasilia_com_os_dois_limites(): void
    {
        $this->entry('antes@x.com', '2026-11-30 23:59:00');
        $this->entry('inicio@x.com', '2026-12-01 00:00:00');
        $this->entry('fim@x.com', '2026-12-31 23:59:00');   // em UTC já é 01/01
        $this->entry('depois@x.com', '2027-01-01 00:00:00');

        $this->getJson('/api/v1/waitlist?from=2026-12-01&to=2026-12-31')->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.email', 'fim@x.com')
            ->assertJsonPath('data.0.created_at', '2026-12-31T23:59:00-03:00')
            ->assertJsonPath('data.1.email', 'inicio@x.com');
    }

    public function test_filtro_de_autorizacao_aceita_true_e_false(): void
    {
        $this->entry('sim@x.com', '2026-12-10 10:00:00', true);
        $this->entry('nao@x.com', '2026-12-10 11:00:00', false);

        $this->getJson('/api/v1/waitlist?consent=true')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.email', 'sim@x.com');
        $this->getJson('/api/v1/waitlist?consent=false')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.consented_at', null);
        $this->getJson('/api/v1/waitlist')->assertJsonPath('meta.total', 2)->assertJsonPath('data.0.source_label', 'Instagram');
    }

    public function test_quantidade_no_periodo_com_a_divisao_por_autorizacao(): void
    {
        $this->entry('antes@x.com', '2026-11-30 23:59:00');
        $this->entry('inicio@x.com', '2026-12-01 00:00:00', false);
        $this->entry('fim@x.com', '2026-12-31 23:59:00');
        $this->entry('depois@x.com', '2027-01-01 00:00:00');

        $this->getJson('/api/v1/waitlist/count?from=2026-12-01&to=2026-12-31')->assertOk()
            ->assertExactJson(['from' => '2026-12-01', 'to' => '2026-12-31', 'total' => 2, 'with_consent' => 1, 'without_consent' => 1]);
        $this->getJson('/api/v1/waitlist/count')->assertJsonPath('total', 4)->assertJsonPath('from', null);
        $this->getJson('/api/v1/waitlist/count?from=2026-12-31&to=2026-12-01')->assertStatus(422)->assertJsonValidationErrors('to');
    }

    public function test_paginacao_e_filtros_invalidos(): void
    {
        foreach (range(1, 3) as $i) {
            $this->entry("p{$i}@x.com", "2026-12-1{$i} 10:00:00");
        }

        $this->getJson('/api/v1/waitlist?per_page=2&page=2')->assertJsonCount(1, 'data')->assertJsonPath('meta.last_page', 2);
        $this->getJson('/api/v1/waitlist?from=2026-12-31&to=2026-12-01')->assertStatus(422)->assertJsonValidationErrors('to');
        $this->getJson('/api/v1/waitlist?per_page=500&from=31/12/2026')->assertStatus(422)->assertJsonValidationErrors(['per_page', 'from']);
    }
}
