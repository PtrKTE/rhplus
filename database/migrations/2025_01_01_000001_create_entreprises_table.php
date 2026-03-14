<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('raison_sociale');
            $table->string('sigle')->nullable();
            $table->string('forme_juridique')->nullable();
            $table->string('capital_social')->nullable();
            $table->string('rccm')->unique();
            $table->string('num_contribuable')->nullable();
            $table->string('siege_social')->nullable();
            $table->string('adresse_postale')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('representant_legal')->nullable();
            $table->string('qualite_representant')->nullable();
            $table->string('convention_collective')->nullable();
            $table->string('secteur_activite')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};
