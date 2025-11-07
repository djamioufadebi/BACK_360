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
            $table->unsignedBigInteger('in_response_to_mail_id')->nullable();
            $table->foreign('in_response_to_mail_id')->references('id')->on('mail_items')->onDelete('set null');
            $table->index('in_response_to_mail_id');
            $table->timestamp('send_at')->nullable();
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
            $table->dropForeign(['in_response_to_mail_id']);
            $table->dropColumn('in_response_to_mail_id');
            $table->dropColumn('send_at');
        });
    }
};
