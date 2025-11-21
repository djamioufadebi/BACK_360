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
        Schema::create('equipment_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('equipment_id');
            $table->foreign('equipment_id')->references('id')->on('equipments');

            // polymorphic target (site / employee / warehouse)
            $table->morphs('assignable');
            $table->index(['assignable_type', 'assignable_id']);

            $table->timestamp('assigned_at')->nullable();

            $table->unsignedBigInteger('returned_by')->nullable();
            $table->foreign('returned_by')->references('id')->on('employees');
            $table->timestamp('returned_at')->nullable();

            $table->bigInteger('horameter_start')->nullable();
            $table->bigInteger('horameter_end')->nullable();
            $table->bigInteger('odometer_start')->nullable();
            $table->bigInteger('odometer_end')->nullable();

            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

             // indexes helpful for search/filter
            $table->index(['assignable_type','assignable_id']);
            $table->index('assigned_at');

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
        Schema::dropIfExists('equipment_assignments');
    }
};
