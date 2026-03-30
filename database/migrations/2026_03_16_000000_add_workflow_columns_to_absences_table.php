<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->foreignId('valide_manager_id')
                ->nullable()
                ->after('created_by')
                ->constrained('utilisateurs')
                ->nullOnDelete();

            $table->timestamp('valide_manager_le')->nullable()->after('valide_manager_id');

            $table->foreignId('valide_rh_id')
                ->nullable()
                ->after('valide_manager_le')
                ->constrained('utilisateurs')
                ->nullOnDelete();

            $table->timestamp('valide_rh_le')->nullable()->after('valide_rh_id');

            $table->text('commentaire_refus')->nullable()->after('valide_rh_le');
        });
    }

    public function down(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->dropConstrainedForeignId('valide_manager_id');
            $table->dropConstrainedForeignId('valide_rh_id');
            $table->dropColumn(['valide_manager_le', 'valide_rh_le', 'commentaire_refus']);
        });
    }
};
