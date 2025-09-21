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
        Schema::table('mail_items', function (Blueprint $table) {
            $table->unsignedBigInteger('assigne_to_id')->nullable();
            $table->foreign('assigne_to_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mail_items', function (Blueprint $table) {
            $table->dropForeign(['assigne_to_id']);
            $table->dropColumn('assigne_to_id');    
        });
    }
};
