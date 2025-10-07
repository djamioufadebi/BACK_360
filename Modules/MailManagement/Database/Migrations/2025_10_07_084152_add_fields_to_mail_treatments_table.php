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
            //Return 
            $table->boolean('is_returned')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->text('return_comment')->nullable();
            //Validation
            $table->boolean('is_validated')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_comment')->nullable();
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

        });
    }
};
