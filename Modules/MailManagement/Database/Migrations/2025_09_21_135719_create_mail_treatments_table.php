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
        Schema::create('mail_treatments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('mail_assignment_id')->nullable();
            $table->string('status')->default('pending');
            $table->text('comment');
            $table->unsignedBigInteger('mail_item_id')->nullable();
            $table->foreign('mail_assignment_id')->references('id')->on('mail_assignments');
            $table->foreign('mail_item_id')->references('id')->on('mail_items');

            $table->boolean('is_returned')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->text('return_comment')->nullable();
            //Validation
            $table->boolean('is_validated')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_comment')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mail_treatments');
    }
};
