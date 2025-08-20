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
        Schema::table('events', function (Blueprint $table) {
            //ajout published_by si non existant
            $table->unsignedBigInteger('published_by')->nullable();
            $table->foreign('published_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamp('published_at')->nullable()->after('published_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('published_at');
            $table->dropColumn('published_by');
        });
    }
};
