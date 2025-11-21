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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('equipment_type_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->unsignedBigInteger('current_holder_id')->nullable();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable()->unique();
            //plate_number
            $table->string('plate_number')->nullable();
            $table->string('registration_number')->nullable();

            //chassis_number, engine_number
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();
            //horameter_start, notes
            $table->decimal('horameter_start', 10, 2)->nullable();
            $table->text('notes')->nullable();
            //color
            $table->string('color')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            //depreciation_rate
            $table->decimal('depreciation_rate', 5, 2)->nullable();
            //available', 'in_maintenance', 'reserved', 'out_of_service', 'rented
            $table->string('status')->default('available');
            $table->date('purchase_date')->nullable();
            $table->date('warranty_until')->nullable();
            $table->decimal('hours_counter', 10, 2)->nullable();
            $table->bigInteger('odometer')->nullable();
            /**odometer_current, horameter_current, fuel_tank_capacity, current_site_id, current_driver_id, qr_code */
            $table->bigInteger('odometer_current')->nullable();
            $table->decimal('horameter_current', 10, 2)->nullable();
            $table->decimal('fuel_tank_capacity', 8, 2)->nullable();
            $table->unsignedBigInteger('current_site_id')->nullable();
            $table->unsignedBigInteger('current_driver_id')->nullable();
            $table->string('qr_code')->nullable();
            
            //horameter_start, notes
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();

            $table->foreign('equipment_type_id')->references('id')->on('equipment_types');
            $table->foreign('location_id')->references('id')->on('locations');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipment');
    }
};
