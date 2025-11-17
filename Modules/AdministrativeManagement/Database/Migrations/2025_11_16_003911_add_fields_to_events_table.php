<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('organization')->nullable()->after('external_participant');
            $table->string('feedback_link')->nullable()->after('organization');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Vérifier les colonnes avant de tenter de les supprimer
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'organization')) {
                $table->dropColumn('organization');
            }

            if (Schema::hasColumn('events', 'feedback_link')) {
                $table->dropColumn('feedback_link');
            }
        });
    }
};
