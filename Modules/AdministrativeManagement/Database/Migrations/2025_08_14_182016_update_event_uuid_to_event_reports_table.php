<?php

use Illuminate\Support\Facades\DB;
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
       // Vérifier si la table events existe
        if (!Schema::hasTable('events')) {
            throw new \Exception('La table events n\'existe pas. Veuillez exécuter la migration de la table events en premier.');
        }

        Schema::table('event_reports', function (Blueprint $table) {
            $table->uuid('event_uuid')->after('event_id')->nullable();
        });

        // Migrer les données existantes avec une jointure sécurisée
        DB::statement('UPDATE event_reports SET event_uuid = (SELECT uuid FROM events WHERE events.id = event_reports.event_id) WHERE event_reports.event_id IS NOT NULL');

        Schema::table('event_reports', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropColumn('event_id');
            $table->foreign('event_uuid')->references('uuid')->on('events')->onDelete('cascade')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('event_reports', function (Blueprint $table) {
            $table->dropForeign(['event_uuid']);
            $table->dropColumn('event_uuid');
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }
};
