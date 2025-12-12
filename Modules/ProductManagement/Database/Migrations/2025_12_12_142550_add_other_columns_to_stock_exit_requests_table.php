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
            //reference
            $table->string('reference')->nullable();
            //rejected_at
            $table->dateTime('rejected_at')->nullable();
            //validated_by
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->foreign('rejected_by')->references('id')->on('users');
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
            $table->dropColumn('rejected_at');
            $table->dropColumn('reference');
            $table->dropForeign('stock_exit_requests_rejected_by_foreign');
            $table->dropColumn('rejected_by');
        });
    }
};
