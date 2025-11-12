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
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();

            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('absence_type_id');
            $table->foreign('absence_type_id')->references('id')->on('absence_types');

            $table->date('start_date');
            $table->date('end_date');
            $table->json('periods')->nullable();       
            $table->unsignedInteger('business_days')->nullable();

            $table->string('reason',255)->nullable();  
            $table->text('comment')->nullable();
            $table->string('contact_phone',30)->nullable();
            $table->string('destination',255)->nullable();           
            $table->string('address_during_absence',255)->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('requested_at')->nullable();

            $table->unsignedBigInteger('manager_id')->nullable();
            $table->foreign('manager_id')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('manager_approved_at')->nullable();

            $table->unsignedBigInteger('hr_id')->nullable();
            $table->foreign('hr_id')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('hr_approved_at')->nullable();

            $table->unsignedBigInteger('replacement_id')->nullable();
            $table->foreign('replacement_id')->references('id')->on('employees')->nullOnDelete();

            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->foreign('rejected_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejected_reason')->nullable();

            $table->unsignedBigInteger('canceled_by')->nullable();
            $table->foreign('canceled_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('canceled_at')->nullable();

            $table->boolean('justification_required')->default(false);
            $table->timestamp('justification_received_at')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

            $table->timestamps();

            $table->index(['employee_id','status']);
            $table->index(['start_date','end_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('absences');
    }
};
