<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('matricule')->unique();
            $table->string('nom')->index();
            $table->string('prenoms');
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('nationalite')->default('Ivoirienne');
            $table->string('situation_familiale')->nullable();
            $table->tinyInteger('nb_enfants')->default(0);
            $table->decimal('nb_parts_igr', 3, 1)->default(1.0);
            $table->string('cni_numero')->unique()->nullable();
            $table->date('cni_date')->nullable();
            $table->string('num_cnps')->nullable();
            $table->string('num_cmu')->nullable();
            $table->integer('nb_personnes_cmu')->nullable();
            $table->string('couverture_maladie')->nullable();
            $table->string('telephone')->nullable();
            $table->string('telephone2')->nullable();
            $table->string('email_perso')->nullable();
            $table->string('email_pro')->nullable();
            $table->text('adresse')->nullable();
            $table->string('filiation_pere')->nullable();
            $table->string('filiation_mere')->nullable();
            $table->string('contact_urgence_nom')->nullable();
            $table->string('contact_urgence_lien')->nullable();
            $table->string('contact_urgence_tel')->nullable();
            $table->string('banque_code')->nullable();
            $table->string('banque_guichet')->nullable();
            $table->string('banque_compte')->nullable();
            $table->string('banque_cle')->nullable();
            $table->string('banque_nom')->nullable();
            $table->foreignId('poste_id')->nullable()->constrained('postes')->nullOnDelete();
            $table->unsignedBigInteger('direction_id')->nullable();
            $table->string('site_travail')->nullable();
            $table->string('statut')->default('actif');
            $table->date('date_embauche')->nullable();
            $table->date('date_sortie')->nullable();
            $table->string('motif_sortie')->nullable();
            $table->decimal('solde_tout_compte', 12, 2)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('genre')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
