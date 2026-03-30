<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('contrat_id')->constrained('contrats')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->string('numero_avenant', 50)->unique();
            $table->enum('type_avenant', [
                'changement_poste',
                'changement_salaire',
                'prolongation',
                'autres',
            ]);
            $table->date('date_effet');
            $table->foreignId('nouveau_poste_id')->nullable()->constrained('postes')->nullOnDelete();
            $table->decimal('nouveau_salaire_base', 10, 2)->nullable();
            $table->date('nouvelle_date_fin')->nullable();
            $table->text('motif')->nullable();
            $table->enum('statut', ['brouillon', 'valide', 'annule'])->default('brouillon');
            $table->foreignId('valide_par')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamp('valide_le')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avenants');
    }
};
