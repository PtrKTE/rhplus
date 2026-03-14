<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertes_contrat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('contrat_id')->constrained('contrats')->cascadeOnDelete();
            $table->string('type_alerte');
            $table->timestamp('envoyee_le')->nullable();
            $table->boolean('is_traitee')->default(false);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertes_contrat');
    }
};
