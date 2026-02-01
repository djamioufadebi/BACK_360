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
            $table->unsignedBigInteger('stock_exit_request_id')->nullable();
            $table->foreign('stock_exit_request_id')->references('id')->on('stock_exit_requests');
            //observations
            $table->text('observations')->nullable();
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
            $table->dropForeign(['stock_exit_request_id']);
            $table->dropColumn('stock_exit_request_id');
            $table->dropColumn('observations');
        });
    }
};
