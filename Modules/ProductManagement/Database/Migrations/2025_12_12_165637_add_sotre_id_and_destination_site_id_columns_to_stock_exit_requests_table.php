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
        Schema::table('stock_exit_requests', function (Blueprint $table) {
            //,'store_id', 'destination_site_id',
            $table->unsignedBigInteger('store_id')->nullable();
            $table->unsignedBigInteger('destination_site_id')->nullable();
            $table->foreign('store_id')->references('id')->on('stores');
            $table->foreign('destination_site_id')->references('id')->on('sites');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stock_exit_requests', function (Blueprint $table) {

        });
    }
};
