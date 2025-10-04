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
        Schema::table('mail_treatments', function (Blueprint $table) {
            $table->unsignedBigInteger('mail_item_id')->nullable();
            $table->foreign('mail_item_id')->references('id')->on('mail_items')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mail_treatments', function (Blueprint $table) {
            $table->dropForeign(['mail_item_id']);
            $table->dropIndex(['mail_item_id']);
            $table->dropColumn('mail_item_id');
        });
    }
};
