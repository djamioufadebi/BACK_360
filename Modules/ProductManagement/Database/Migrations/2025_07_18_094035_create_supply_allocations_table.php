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
        Schema::create('supply_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supply_detail_id');
            $table->unsignedBigInteger('store_id');
            $table->decimal('quantity_stored', 10, 2);
            $table->timestamps();

            $table->foreign('supply_detail_id')->references('id')->on('supply_details');
            $table->foreign('store_id')->references('id')->on('stores');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('supply_allocations');
    }
};
