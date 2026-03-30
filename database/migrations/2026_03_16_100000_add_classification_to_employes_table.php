<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->string('qualification')->nullable()->after('site_travail');
            $table->string('categorie_professionnelle')->nullable()->after('qualification');
            $table->string('laboratoire')->nullable()->after('categorie_professionnelle');
        });
    }

    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            $table->dropColumn(['qualification', 'categorie_professionnelle', 'laboratoire']);
        });
    }
};
