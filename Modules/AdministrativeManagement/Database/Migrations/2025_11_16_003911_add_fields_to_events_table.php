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
            $table->string('conference_objective')->nullable()->after('organization');
            $table->string('conference_results')->nullable()->after('conference_objective');
            $table->string('conference_recommandation')->nullable()->after('conference_results');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('organization');
            $table->dropColumn('conference_objective');
            $table->dropColumn('conference_results');
            $table->dropColumn('conference_recommandation');
        });
    }
};
