<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A lista de espera passa a receber também os cadastros das páginas do marketing (POST /api/v1/waitlist): cidade e
 * "como conheceu" ficam opcionais (as páginas podem não perguntar), e cada inscrição guarda de qual página veio, as UTMs e
 * qual usuário da API enviou (nulo = o próprio site). Nova permissão `waitlist.write`, só para gravar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waitlist_entries', function (Blueprint $table) {
            $table->string('city', 120)->nullable()->change();
            $table->string('source', 30)->nullable()->change();
            $table->string('page', 80)->nullable()->after('source');
            $table->json('utm')->nullable()->after('page');
            $table->unsignedBigInteger('api_user_id')->nullable()->after('utm');
        });

        DB::table('api_permissions')->insert([
            'key' => 'waitlist.write',
            'name' => 'Enviar cadastros da lista de espera',
            'description' => 'Gravar na lista de espera os cadastros feitos em páginas externas (ex.: páginas do marketing). Não dá acesso para ler a lista.',
            'endpoints' => 'POST /api/v1/waitlist',
            'position' => 20,
        ]);
    }

    public function down(): void
    {
        DB::table('api_permissions')->where('key', 'waitlist.write')->delete();
        Schema::table('waitlist_entries', function (Blueprint $table) {
            $table->dropColumn(['page', 'utm', 'api_user_id']);
        });
    }
};
