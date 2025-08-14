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
        Schema::table('announces', function (Blueprint $table) {
            // Rendre nullable les colonnes existantes
            // Utilisation d'une approche alternative pour éviter les problèmes avec change()
            DB::statement('ALTER TABLE announces ALTER COLUMN publish_at DROP NOT NULL');
            DB::statement('ALTER TABLE announces ALTER COLUMN category DROP NOT NULL');

            //  les nouvelles colonnes avec valeurs par défaut
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announces', function (Blueprint $table) {
            // Revenir à l'état précédent
            DB::statement('ALTER TABLE announces ALTER COLUMN publish_at SET NOT NULL');
            DB::statement('ALTER TABLE announces ALTER COLUMN category SET NOT NULL');

            // Supprimer les colonnes ajoutées
            $table->dropColumn(['is_published', 'is_active']);
        });
    }
};
