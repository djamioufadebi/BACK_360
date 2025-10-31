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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title', 255);
            $table->string('subject', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('type')->default('meeting');
            $table->string('status')->default('draft');
            $table->string('location')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->integer('participants_limit')->nullable();
            $table->boolean('is_started')->default(false);
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedBigInteger('published_by')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->unsignedBigInteger('archived_by')->nullable();
            $table->unsignedBigInteger('host_id')->nullable();
            $table->json('event_tags')->nullable();
            $table->boolean('is_cancelled')->default(false);
            $table->text('observation')->nullable();
            $table->string('document_path')->nullable();

            //points à l'ordre du jour
            $table->json('agenda_items')->nullable();

            //Périodes de l'événement
            $table->json('event_schedule')->nullable();
            $table->string('schedule_option')->nullable(); 

            // Colonnes spécifiques aux types d'événements
            $table->text('agenda')->nullable();
            $table->json('decision_points')->nullable();

            //redacteur du rapport
            $table->unsignedBigInteger('report_writer_id')->nullable();
            $table->foreign('report_writer_id')->references('id')->on('employees');

            //animateur interne
            $table->unsignedBigInteger('moderator_id')->nullable();
            $table->foreign('moderator_id')->references('id')->on('employees');
            //animateur externe
            $table->json('external_moderator')->nullable();

            // Colonnes spécifiques aux formations
            //formateur interne
            $table->unsignedBigInteger('trainer_id')->nullable();
            $table->foreign('trainer_id')->references('id')->on('employees');
            //formateur externe
            $table->json('external_trainer')->nullable();

            //participant externe
            $table->json('external_participant')->nullable();

            $table->json('course_materials')->nullable();

            $table->integer('duration_hours')->nullable();
            $table->json('speakers')->nullable();
            $table->string('registration_link')->nullable();
            $table->text('venue_details')->nullable();
            $table->string('theme')->nullable();
            $table->string('catering_provider')->nullable();
            $table->json('custom_fields')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('host_id')->references('id')->on('users');
            $table->foreign('published_by')->references('id')->on('users');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
    }
};
