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
            //Rendre nullable destination
            $table->string('destination')->nullable()->change();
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
            // Rendre destination nullable
            $table->string('destination')->nullable(false)->change();
        });
        
    }
};
