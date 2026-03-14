<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objectifs_commerciaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->string('periode', 10)->index();
            $table->tinyInteger('mois')->nullable();
            $table->smallInteger('annee');
            $table->string('produit')->nullable();
            $table->string('zone')->nullable();
            $table->decimal('objectif_fcfa', 15, 2);
            $table->decimal('realise_fcfa', 15, 2)->default(0);
            $table->decimal('taux_realisation', 6, 2)->nullable();
            $table->boolean('alerte_faute')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objectifs_commerciaux');
    }
};
