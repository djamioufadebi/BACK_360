<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_jobs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->unsignedBigInteger('equipment_id');
            $table->unsignedBigInteger('maintenance_plan_id')->nullable();

            $table->foreign('equipment_id')->references('id')->on('equipments');
            $table->foreign('maintenance_plan_id')->references('id')->on('maintenance_plans');

            $table->string('title');
            // ['preventive','corrective']
            $table->string('type')->default('corrective');

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();

            // ['internal','external']
            $table->string('workshop')->default('internal');

            $table->unsignedBigInteger('technician_id')->nullable();
            $table->foreign('technician_id')->references('id')->on('contacts');

            $table->decimal('cost', 15, 2)->nullable();
            $table->decimal('downtime_hours', 10, 2)->nullable();

            $table->text('description')->nullable();

            // ['planned','in_progress','completed','cancelled']
            $table->string('status')->default('planned');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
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
        Schema::dropIfExists('maintenance_jobs');
    }
};
