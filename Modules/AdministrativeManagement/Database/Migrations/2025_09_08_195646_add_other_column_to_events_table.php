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
            $table->enum('type', ['meeting', 'training', 'conference', 'party', 'others'])
            ->default('meeting')
            ->after('description');
            //document_path
            $table->string('document_path')->nullable()->after('type');

            // Colonnes spécifiques aux types d'événements
            $table->text('agenda')->nullable()->after('type');
            $table->json('decision_points')->nullable()->after('agenda');
            $table->unsignedBigInteger('trainer_id')->nullable()->after('decision_points');
            $table->unsignedBigInteger('moderator_id')->nullable()->after('trainer_id');

            // Colonnes spécifiques aux formations
            $table->foreign('trainer_id')->references('id')->on('employees');

            $table->foreign('moderator_id')->references('id')->on('employees');

            $table->json('course_materials')->nullable()->after('trainer_id');

            $table->integer('duration_hours')->nullable()->after('course_materials');
            $table->json('speakers')->nullable()->after('duration_hours');
            $table->string('registration_link')->nullable()->after('speakers');
            $table->text('venue_details')->nullable()->after('registration_link');
            $table->string('theme')->nullable()->after('venue_details');
            $table->string('catering_provider')->nullable()->after('theme');
            $table->json('custom_fields')->nullable()->after('catering_provider');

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
            $table->dropForeign(['trainer_id']);
            $table->dropForeign(['moderator_id']);

            $table->dropColumn(['trainer_id', 'moderator_id']);
        });
    }
};
