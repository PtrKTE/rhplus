<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins_paie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->foreignId('contrat_id')->constrained('contrats')->cascadeOnDelete();
            $table->tinyInteger('periode_mois')->index();
            $table->smallInteger('periode_annee')->index();
            $table->decimal('salaire_base', 12, 2);
            $table->decimal('anciennete', 12, 2)->default(0);
            $table->decimal('sursalaire', 12, 2)->default(0);
            $table->decimal('primes', 12, 2)->default(0);
            $table->decimal('deduction_absence', 12, 2)->default(0);
            $table->decimal('total_brut', 12, 2);
            $table->decimal('retenue_its', 12, 2)->default(0);
            $table->decimal('retenue_ricf', 12, 2)->default(0);
            $table->decimal('retenue_cr', 12, 2)->default(0);
            $table->decimal('total_retenues', 12, 2)->default(0);
            $table->decimal('premier_net', 12, 2)->default(0);
            $table->decimal('indemnite_transport', 12, 2)->default(30000);
            $table->decimal('salaire_net', 12, 2);
            $table->decimal('cnps_patronal', 12, 2)->default(0);
            $table->string('pdf_path')->nullable();
            $table->string('statut')->default('brouillon');
            $table->timestamp('valide_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins_paie');
    }
};
