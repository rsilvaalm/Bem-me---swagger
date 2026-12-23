<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WaitlistEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WaitlistStoreTest extends TestCase
{
    use RefreshDatabase;

    private const CONSENT = 'Autorizo a bem.me a me enviar o convite e mensagens sobre o app por WhatsApp e e-mail. Posso cancelar quando quiser.';

    private User $marketing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->marketing = User::create(['name' => 'Marketing', 'email' => 'mkt@agencia.com', 'password' => 'Senha-forte-123', 'permissions' => ['waitlist.write']]);
        $this->withToken($this->marketing->createToken('api')->plainTextToken);
    }

    private function payload(array $extra = []): array
    {
        return $extra + [
            'name' => ' Ana Souza ', 'phone' => '+55 (11) 91234-5678', 'email' => 'Ana@Email.com', 'city' => '',
            'marketing_consent' => true, 'consent_text' => self::CONSENT, 'page' => 'Lista-de-Espera',
            'utm' => ['source' => 'instagram', 'campaign' => 'lancamento'],
        ];
    }

    public function test_grava_um_cadastro_da_pagina_do_marketing(): void
    {
        $this->postJson('/api/v1/waitlist', $this->payload())->assertCreated()
            ->assertJsonPath('data.email', 'ana@email.com')
            ->assertJsonPath('data.name', 'Ana Souza')
            ->assertJsonPath('data.phone', '11912345678')
            ->assertJsonPath('data.city', null)
            ->assertJsonPath('data.source', null)
            ->assertJsonPath('data.origin', 'api')
            ->assertJsonPath('data.page', 'lista-de-espera')
            ->assertJsonPath('data.utm.campaign', 'lancamento')
            ->assertJsonPath('data.consent_text', self::CONSENT);

        $this->assertSame($this->marketing->id, WaitlistEntry::sole()->api_user_id);
        $this->assertNotNull(WaitlistEntry::sole()->consented_at);
    }

    public function test_mesmo_email_atualiza_sem_duplicar_e_mantem_o_que_nao_veio(): void
    {
        DB::table('waitlist_entries')->insert([
            'name' => 'Ana', 'phone' => '11900000000', 'email' => 'ana@email.com', 'city' => 'Recife', 'source' => 'instagram',
            'marketing_consent' => false, 'created_at' => now()->subDay(), 'updated_at' => now()->subDay(),
        ]);

        $this->postJson('/api/v1/waitlist', $this->payload())->assertOk()
            ->assertJsonPath('data.city', 'Recife')
            ->assertJsonPath('data.source', 'instagram')
            ->assertJsonPath('data.origin', 'site')
            ->assertJsonPath('data.phone', '11912345678')
            ->assertJsonPath('data.marketing_consent', true);

        $this->assertSame(1, WaitlistEntry::count());
    }

    public function test_sem_autorizacao_grava_sem_data_nem_texto_e_com_autorizacao_exige_o_texto(): void
    {
        $this->postJson('/api/v1/waitlist', $this->payload(['marketing_consent' => true, 'consent_text' => '']))
            ->assertUnprocessable()->assertJsonValidationErrors('consent_text');

        $this->postJson('/api/v1/waitlist', $this->payload(['marketing_consent' => false]))->assertCreated()
            ->assertJsonPath('data.consented_at', null)->assertJsonPath('data.consent_text', null);
    }

    public function test_valida_os_campos(): void
    {
        $this->postJson('/api/v1/waitlist', ['phone' => '1234', 'email' => 'x', 'page' => 'com espaço', 'utm' => ['outro' => 'x']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email', 'marketing_consent', 'page', 'utm']);
    }

    public function test_quem_grava_nao_le_e_quem_le_nao_grava(): void
    {
        $this->getJson('/api/v1/waitlist')->assertForbidden();

        $reader = User::create(['name' => 'Leitura', 'email' => 'ler@x.com', 'password' => 'Senha-forte-123', 'permissions' => ['waitlist.read']]);
        $this->app['auth']->forgetGuards(); // o guarda guarda o usuário da requisição anterior
        $this->withToken($reader->createToken('api')->plainTextToken)->postJson('/api/v1/waitlist', $this->payload())->assertForbidden();
    }
}
