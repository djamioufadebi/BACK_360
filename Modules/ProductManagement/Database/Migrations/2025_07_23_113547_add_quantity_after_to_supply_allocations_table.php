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
        Schema::table('supply_allocations', function (Blueprint $table) {
            $table->decimal('quantity_after', 10, 2)->after('quantity_stored');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('supply_allocations', function (Blueprint $table) {
            $table->dropColumn('quantity_after');
        });
    }
};
