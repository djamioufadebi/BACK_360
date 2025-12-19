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
        Schema::table('equipment_types', function (Blueprint $table) {
            $table->unsignedBigInteger('properties_category_id')->nullable();
            $table->foreign('properties_category_id')->references('id')->on('properties_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('equipment_types', function (Blueprint $table) {
            $table->dropForeign(['properties_category_id']);
            $table->dropIndex(['properties_category_id']);
            $table->dropColumn('properties_category_id');
        });
    }
};
