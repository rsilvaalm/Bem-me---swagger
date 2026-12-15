<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Quem consome a API (ex.: o marketing). Cadastrados no painel da bem.me (admin.bemme.app.br → API de parceiros),
 * que manda o link para a pessoa definir a senha. `permissions`: chaves de `api_permissions` que o usuário pode usar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable();          // nulo até a pessoa definir pelo link
            $table->timestamp('password_set_at')->nullable();
            $table->json('permissions');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        // Links de "defina sua senha" (gerados pelo painel; só o hash do token fica aqui).
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
