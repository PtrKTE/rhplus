<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->foreignId('partner_id')->nullable()->constrained('partenaires')->nullOnDelete();
            $table->string('type_contrat');
            $table->string('numero_contrat')->unique();
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->tinyInteger('num_renouvellement')->default(0);
            $table->string('statut')->default('actif')->index();
            $table->string('motif_fin')->nullable();
            $table->foreignId('superviseur_id')->nullable()->constrained('employes')->nullOnDelete();
            $table->tinyInteger('categorie')->nullable();
            $table->decimal('salaire_base', 12, 2)->nullable();
            $table->decimal('anciennete', 12, 2)->nullable();
            $table->decimal('sursalaire', 12, 2)->nullable();
            $table->decimal('autres_primes', 12, 2)->nullable();
            $table->decimal('total_brut', 12, 2)->nullable();
            $table->decimal('nb_parts_igr', 3, 1)->nullable();
            $table->decimal('retenue_its', 12, 2)->nullable();
            $table->decimal('retenue_ricf', 12, 2)->nullable();
            $table->decimal('retenue_cr', 12, 2)->nullable();
            $table->decimal('total_retenues', 12, 2)->nullable();
            $table->decimal('premier_net', 12, 2)->nullable();
            $table->decimal('indemnite_transport', 12, 2)->default(30000);
            $table->decimal('salaire_net', 12, 2)->nullable();
            $table->decimal('objectif_mensuel', 15, 2)->nullable();
            $table->decimal('indemnite_stage', 12, 2)->nullable();
            $table->string('ecole_nom')->nullable();
            $table->string('ecole_adresse')->nullable();
            $table->string('ecole_representant')->nullable();
            $table->string('encadrant_pedagogique')->nullable();
            $table->string('encadrant_technique')->nullable();
            $table->string('contact_encadrant')->nullable();
            $table->string('docx_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->date('signe_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
