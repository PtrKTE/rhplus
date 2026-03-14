<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->foreignId('type_absence_id')->constrained('types_absence')->cascadeOnDelete();
            $table->date('date_debut')->index();
            $table->date('date_fin');
            $table->decimal('nb_jours', 5, 1)->nullable();
            $table->text('motif')->nullable();
            $table->string('justificatif_path')->nullable();
            $table->string('statut')->default('valide');
            $table->foreignId('created_by')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
