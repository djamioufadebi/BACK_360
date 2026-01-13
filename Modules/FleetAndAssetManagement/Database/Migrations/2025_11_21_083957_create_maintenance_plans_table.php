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
        Schema::create('maintenance_plans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('equipment_id')->nullable();
            $table->unsignedBigInteger('equipment_type_id')->nullable();

            $table->foreign('equipment_id')->references('id')->on('equipments');
            $table->foreign('equipment_type_id')->references('id')->on('equipment_types');

            $table->string('name');
            // ['kilometric','hourly','calendar']
            $table->string('type');

            $table->integer('every_value')->nullable();
            $table->string('every_unit')->nullable();

            $table->integer('next_due_km')->nullable();
            $table->integer('next_due_hours')->nullable();
            $table->date('next_due_date')->nullable();

            $table->date('last_done_at')->nullable();
            $table->integer('last_done_km')->nullable();
            $table->integer('last_done_hours')->nullable();

            $table->boolean('is_active')->default(true);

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
        Schema::dropIfExists('maintenance_plans');
    }
};
