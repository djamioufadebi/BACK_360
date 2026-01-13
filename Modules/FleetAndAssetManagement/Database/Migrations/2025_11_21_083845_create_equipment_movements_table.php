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
        Schema::create('equipment_movements', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->unsignedBigInteger('equipment_id');
            $table->unsignedBigInteger('from_site_id')->nullable();
            $table->unsignedBigInteger('to_site_id')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            // purpose : transfer, maintenance, rental, stock, repair, test, other
            $table->string('purpose')->default('transfer');
            $table->bigInteger('odometer_start')->nullable();
            $table->bigInteger('odometer_end')->nullable();
            $table->bigInteger('horameter_start')->nullable();
            $table->bigInteger('horameter_end')->nullable();
            $table->decimal('fuel_used', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            // Foreign keys
            $table->foreign('equipment_id')->references('id')->on('equipments');
            $table->foreign('from_site_id')->references('id')->on('sites');
            $table->foreign('to_site_id')->references('id')->on('sites');
            $table->foreign('driver_id')->references('id')->on('employees');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

            // useful indexes
            $table->index(['from_site_id', 'to_site_id']);
            $table->index('started_at');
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
        Schema::dropIfExists('equipment_movements');
    }
};
