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
        Schema::create('mail_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            $table->unsignedBigInteger('mail_id')->nullable();
            $table->foreign('mail_id')->references('id')->on('mail_items');
            $table->text('instructions')->nullable();
            $table->string('status')->default('pending');
            $table->string('priority')->nullable();
            $table->dateTime('deadline')->nullable();
            $table->json('scheduled_reminder_ids')->nullable()->after('deadline');
            $table->text('remarks')->nullable();
            $table->string('action')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mail_assignments');
    }
};
