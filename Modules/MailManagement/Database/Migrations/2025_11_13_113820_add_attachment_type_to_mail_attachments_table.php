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
        Schema::table('mail_attachments', function (Blueprint $table) {
            $table->string('attachment_type')->nullable();
            $table->string('attachment_type_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mail_attachments', function (Blueprint $table) {
            $table->dropColumn(['attachment_type', 'attachment_type_name']);
            
        });
    }
};
