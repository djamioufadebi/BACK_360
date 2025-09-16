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
        Schema::table('service_notes', function (Blueprint $table) {
            $table->boolean('is_cancelled')->default(false);
            $table->text('observation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_notes', function (Blueprint $table) {
            $table->dropColumn(['is_cancelled', 'observation']);
        });
    }
};
