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
        Schema::create('absence_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->string('name');
            $table->string('code')->unique(); 
            $table->text('description')->nullable();

            $table->boolean('requires_manager_approval')->default(true);
            $table->boolean('requires_hr_approval')->default(true);

            //,['none','optional','required','required_after_h']
            $table->string('justification_policy')->default('optional');
            $table->unsignedInteger('justification_threshold_hours')->nullable();

            $table->boolean('affects_leave_balance')->default(false);
            $table->boolean('allow_fraction')->default(false);
            $table->boolean('exclude_weekends')->default(true);
            $table->boolean('exclude_holidays')->default(true);
            $table->boolean('requires_replacement')->default(false);

            $table->unsignedInteger('default_duration_days')->nullable();
            $table->unsignedInteger('max_days_per_request')->nullable();
            $table->unsignedInteger('max_days_per_year')->nullable();

            $table->boolean('is_active')->default(true);
            // natures des pièces jointes
            $table->json('attachments_natures')->nullable();
            $table->json('metadata')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('created_by')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('absence_types');
    }
};
