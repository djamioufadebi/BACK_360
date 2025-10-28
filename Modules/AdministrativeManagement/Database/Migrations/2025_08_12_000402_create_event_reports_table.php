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
        Schema::create('event_reports', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('event_id');
            $table->longText('summary')->nullable();
            $table->json('agenda_items')->nullable();
            $table->json('decisions')->nullable();
            $table->json('participants_list')->nullable();
            $table->integer('satisfaction_rating')->nullable();
            $table->longText('feedback_summary')->nullable();
            $table->json('follow_up_actions')->nullable();
            $table->json('tags')->nullable();
            $table->string('document_path')->nullable();
            $table->string('attendance_sheet')->nullable();
            $table->boolean('validated')->default(false);
            $table->timestamp('validated_at')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->foreign('validated_by')->references('id')->on('users');
            $table->string('status')->nullable();

             // Meeting-specific columns
            $table->text('minutes_details')->nullable();
            $table->json('action_items_status')->nullable();
            $table->float('attendance_percentage')->nullable();

            // Training-specific columns
            $table->text('trainer_feedback')->nullable();
            $table->json('certification_results')->nullable();
            $table->json('training_evaluation')->nullable();
            $table->json('attendance_record')->nullable();

            // Conference-specific columns
            $table->json('speaker_feedback')->nullable();
            $table->json('attendance_statistics')->nullable();
            $table->text('sponsor_feedback')->nullable();
            //Participant
            $table->json('participant_feedback')->nullable();
            $table->json('live_stream_metrics')->nullable();

            // Party-specific columns
            $table->text('guest_feedback')->nullable();
            $table->text('catering_review')->nullable();
            $table->integer('entertainment_rating')->nullable();

            // Others-specific columns
            $table->json('custom_report_data')->nullable();
            $table->text('additional_observations')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('event_id')->references('id')->on('events');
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
        Schema::dropIfExists('event_reports');
    }
};
