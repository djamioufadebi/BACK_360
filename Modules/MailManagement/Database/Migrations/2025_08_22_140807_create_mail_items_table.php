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
        Schema::create('mail_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->string('subject', 255)->nullable();
            $table->string('reference_code', 50)->nullable()->index();
            $table->string('internal_reference', 40)->nullable();
            $table->string('mail_type')->default('incoming');
            $table->string('priority')->default('low');
            $table->string('confidentiality')->default('official');
            $table->unsignedBigInteger('assigne_to_id')->nullable();

            $table->unsignedBigInteger('mail_nature_id')->nullable();
            $table->foreign('mail_nature_id')->references('id')->on('mail_natures');

            $table->foreign('assigne_to_id')->references('id')->on('employees');
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->foreign('sender_id')->references('id')->on('contacts');
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->foreign('recipient_id')->references('id')->on('contacts');
            $table->date('mail_date')->nullable();

            $table->dateTime('date_sent')->nullable();
            $table->dateTime('date_received')->nullable();
            $table->longText('content')->nullable();
            $table->string('status', 50)->nullable()->default('indexed');
            $table->longText('decision')->nullable();
            $table->boolean('is_submitted')->default(false);
            $table->date('submit_date')->nullable();

            $table->timestamp('submission_deadline')->nullable(); 
            $table->date('treatment_date')->nullable();
            $table->boolean('is_treated')->default(false);
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->foreign('submitted_by')->references('id')->on('users');
            $table->unsignedBigInteger('returned_by')->nullable();
            $table->foreign('returned_by')->references('id')->on('users');
            $table->date('returned_at')->nullable();
            $table->integer('year')->nullable();
            $table->integer('number')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->softDeletes();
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
        Schema::dropIfExists('mail_items');
    }
};
