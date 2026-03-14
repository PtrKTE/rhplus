<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jours_feries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('entreprises')->cascadeOnDelete();
            $table->date('date');
            $table->string('libelle');
            $table->boolean('recurrent')->default(false);
            $table->timestamps();

            $table->unique(['date', 'company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jours_feries');
    }
};
