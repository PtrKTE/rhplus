<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contrats', function (Blueprint $table) {
            $table->decimal('prime_responsabilite', 12, 2)->default(0)->after('autres_primes');
            $table->decimal('prime_logement', 12, 2)->default(0)->after('prime_responsabilite');
            $table->decimal('prime_fonction', 12, 2)->default(0)->after('prime_logement');
        });
    }

    public function down(): void
    {
        Schema::table('contrats', function (Blueprint $table) {
            $table->dropColumn(['prime_responsabilite', 'prime_logement', 'prime_fonction']);
        });
    }
};
