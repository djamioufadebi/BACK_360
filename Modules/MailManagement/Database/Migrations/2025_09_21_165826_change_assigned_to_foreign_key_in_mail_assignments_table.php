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
        Schema::table('mail_assignments', function (Blueprint $table) {
            //$table->dropForeign(['assigned_to']); 
            $table->dropForeign('mail_assignments_assigned_to_foreign');
            $table->foreign('assigned_to')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mail_assignments', function (Blueprint $table) {
            $table->dropForeign('mail_assignments_assigned_to_foreign');
            $table->foreign('assigned_to')->references('id')->on('users');
        });
    }
};
