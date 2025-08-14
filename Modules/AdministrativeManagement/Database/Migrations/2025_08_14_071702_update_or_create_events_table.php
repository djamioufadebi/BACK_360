<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Rendre nullable les colonnes existantes
            if (Schema::hasColumn('events', 'start_time')) {
                DB::statement('ALTER TABLE events ALTER COLUMN start_time DROP NOT NULL');
            }
            if (Schema::hasColumn('events', 'end_time')) {
                DB::statement('ALTER TABLE events ALTER COLUMN end_time DROP NOT NULL');
            }

            // Ajouter les nouvelles colonnes uniquement si elles n'existent pas
            if (!Schema::hasColumn('events', 'is_started')) {
                $table->boolean('is_started')->default(false);
            }
            if (!Schema::hasColumn('events', 'is_published')) {
                $table->boolean('is_published')->default(false);
            }
            if (!Schema::hasColumn('events', 'is_active')) {
                $table->boolean('is_active')->default(false);
            }
            if (!Schema::hasColumn('events', 'is_archived')) {
                $table->boolean('is_archived')->default(false);
            }
            if (!Schema::hasColumn('events', 'archived_at')) {
                $table->timestamp('archived_at')->nullable();
            }
            if (!Schema::hasColumn('events', 'archived_by')) {
                $table->unsignedBigInteger('archived_by')->nullable();
                $table->foreign('archived_by')->references('id')->on('employees')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Revenir à l'état précédent
            DB::statement('ALTER TABLE events ALTER COLUMN start_time SET NOT NULL');
            DB::statement('ALTER TABLE events ALTER COLUMN end_time SET NOT NULL');
            // Supprimer les colonnes ajoutées
            $table->dropForeign(['archived_by']);
            $table->dropColumn(['is_started', 'is_published', 'is_active', 'is_archived', 'archived_by']);
        });
    }
};
