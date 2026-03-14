<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->date('date_debut')->index();
            $table->date('date_fin');
            $table->decimal('nb_jours', 5, 1)->nullable();
            $table->text('motif')->nullable();
            $table->string('statut')->default('en_attente');
            $table->foreignId('valide_manager_id')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamp('valide_manager_le')->nullable();
            $table->foreignId('valide_rh_id')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamp('valide_rh_le')->nullable();
            $table->text('commentaire_refus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conges');
    }
};
