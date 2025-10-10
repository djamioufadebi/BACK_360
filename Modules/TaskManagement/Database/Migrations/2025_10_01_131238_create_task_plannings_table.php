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
        Schema::create('task_plannings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Le département du projet ou planning
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
            // Le propriétaire du projet ou planning
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status')->default('active'); // ex: active, on_hold, completed, archived
            //is_active
            $table->boolean('is_active')->default(true);
            //is_completed
            $table->boolean('is_completed')->default(false);
            //completed_at
            $table->date('completed_at')->nullable();

            // --- Prévisions ---
            $table->string('color', 7)->nullable();
            $table->boolean('is_private')->default(false); 

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('task_plannings');
    }
};
