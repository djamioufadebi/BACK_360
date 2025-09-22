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
            $table->boolean('is_submitted')->default(false);
            $table->date('submit_date')->nullable();
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->foreign('submitted_by')->references('id')->on('users');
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
            $table->dropColumn(['is_submitted', 'submit_date', 'submitted_by']);
        });
    }
};
