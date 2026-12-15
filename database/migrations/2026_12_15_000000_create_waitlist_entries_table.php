<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lista de espera do app. Quem grava é o site (Bem.me---Landing-page, /lista-de-espera); esta aplicação só lê.
 * Um registro por e-mail: quem entra de novo atualiza os dados e a autorização.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlist_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 11);
            $table->string('email', 160)->unique();
            $table->string('city', 120);
            $table->string('source', 30);
            $table->boolean('marketing_consent')->default(false);
            $table->timestamp('consented_at')->nullable();
            $table->string('consent_text')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlist_entries');
    }
};
