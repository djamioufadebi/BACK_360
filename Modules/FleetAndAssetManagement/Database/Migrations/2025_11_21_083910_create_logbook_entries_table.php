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
        Schema::create('logbook_entries', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('equipment_id')->index();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->date('log_date');
            $table->unsignedBigInteger('site_id')->nullable();
            $table->string('destination')->nullable();
            $table->text('work_performed')->nullable();
            $table->integer('odometer_start')->nullable();
            $table->integer('odometer_end')->nullable();
            $table->integer('horameter_start')->nullable();
            $table->integer('horameter_end')->nullable();
            $table->decimal('fuel_added_liters', 8, 2)->nullable();
            $table->decimal('fuel_price_per_liter', 8, 2)->nullable();
            $table->decimal('fuel_cost', 10, 2)->nullable();
            //metadata
            $table->json('metadata')->nullable();
            $table->text('observations')->nullable();
            $table->boolean('anomaly_reported')->default(false);
            $table->longText('signature')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('equipment_id')->references('id')->on('equipments');
            $table->foreign('driver_id')->references('id')->on('employees');
            $table->foreign('site_id')->references('id')->on('sites');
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
        Schema::dropIfExists('logbook_entries');
    }
};
