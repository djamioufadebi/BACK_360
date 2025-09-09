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
        Schema::table('event_reports', function (Blueprint $table) {
            // Meeting-specific columns
            $table->text('minutes_details')->nullable()->after('follow_up_actions');
            $table->json('action_items_status')->nullable()->after('minutes_details');
            $table->float('attendance_percentage')->nullable()->after('action_items_status');

            // Training-specific columns
            $table->text('trainer_feedback')->nullable()->after('attendance_percentage');
            $table->json('certification_results')->nullable()->after('trainer_feedback');
            $table->json('training_evaluation')->nullable()->after('certification_results');
            $table->json('attendance_record')->nullable()->after('training_evaluation');

            // Conference-specific columns
            $table->json('speaker_feedback')->nullable()->after('attendance_record');
            $table->json('attendance_statistics')->nullable()->after('speaker_feedback');
            $table->text('sponsor_feedback')->nullable()->after('attendance_statistics');
            //Participant
            $table->json('participant_feedback')->nullable()->after('sponsor_feedback');
            $table->json('live_stream_metrics')->nullable()->after('participant_feedback');

            // Party-specific columns
            $table->text('guest_feedback')->nullable()->after('live_stream_metrics');
            $table->text('catering_review')->nullable()->after('guest_feedback');
            $table->integer('entertainment_rating')->nullable()->after('catering_review');

            // Others-specific columns
            $table->json('custom_report_data')->nullable()->after('entertainment_rating');
            $table->text('additional_observations')->nullable()->after('custom_report_data');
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
            $table->dropColumn(['minutes_details', 
            'action_items_status',
             'attendance_percentage', 'trainer_feedback', 
             'certification_results', 'training_evaluation', 
             'attendance_record', 'speaker_feedback', 
             'attendance_statistics', 'sponsor_feedback', 
             'participant_feedback', 'live_stream_metrics', 'guest_feedback', 
             'catering_review', 'entertainment_rating', 
             'custom_report_data', 
             'additional_observations']);
        });
    }
};
