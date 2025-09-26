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
        Schema::table('stock_removals', function (Blueprint $table) {
            $table->dropColumn('receiver');
            $table->morphs('receiver');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stock_removals', function (Blueprint $table) {
            $table->dropMorphs('receiver');
        });
    }
};
