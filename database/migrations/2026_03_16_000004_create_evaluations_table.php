<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->foreignId('evaluateur_id')->constrained('employes')->cascadeOnDelete();
            $table->string('periode'); // ex: '2026-S1'
            $table->date('date_evaluation');
            $table->decimal('note_globale', 4, 2)->nullable();
            $table->tinyInteger('objectifs_atteints')->default(0); // pourcentage 0-100
            $table->tinyInteger('competences_techniques')->nullable(); // note /5
            $table->tinyInteger('competences_comportementales')->nullable();
            $table->tinyInteger('ponctualite')->nullable();
            $table->text('commentaire_evaluateur')->nullable();
            $table->text('commentaire_employe')->nullable();
            $table->enum('statut', ['brouillon', 'soumis', 'valide'])->default('brouillon');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
