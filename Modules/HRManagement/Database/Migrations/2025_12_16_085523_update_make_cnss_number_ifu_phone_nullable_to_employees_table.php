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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('cnss_number', 100)->nullable()->change();
            $table->string('ifu', 50)->nullable()->change();
            $table->string('phone', 30)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('cnss_number', 100)->unique()->change();
            $table->string('ifu', 50)->unique()->change();
            $table->string('phone', 30)->change();
        });
    }
};
