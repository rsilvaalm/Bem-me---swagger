<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogo das permissões da API: o que o painel oferece para marcar em cada usuário. Rota nova que exija permissão
 * nova = migração nova inserindo a linha aqui + `->middleware('permission:<chave>')` na rota. A chave não muda.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_permissions', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->string('name', 120);
            $table->string('description')->nullable();
            $table->string('endpoints')->nullable(); // só para mostrar no painel
            $table->unsignedSmallInteger('position')->default(0);
        });

        DB::table('api_permissions')->insert([
            'key' => 'waitlist.read',
            'name' => 'Lista de espera do app',
            'description' => 'Consultar quem entrou na lista de espera e quantos são, com filtro por período e por autorização de mensagens.',
            'endpoints' => 'GET /api/v1/waitlist, GET /api/v1/waitlist/count',
            'position' => 10,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('api_permissions');
    }
};
