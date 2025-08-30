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
            $table->string('subject', 255)->nullable(false);
            $table->string('reference_code', 50)->nullable()->index();
            $table->string('mail_type')->default('internal');
            $table->string('priority')->default('low');
            $table->string('confidentiality')->default('public');

            $table->unsignedBigInteger('sender_id')->nullable();
            $table->foreign('sender_id')->references('id')->on('contacts');

            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->foreign('recipient_id')->references('id')->on('contacts');

            $table->dateTime('date_sent')->nullable();
            $table->dateTime('date_received')->nullable();
            $table->longText('content')->nullable(false);
            // Futures améliorations
            $table->string('status', 50)->nullable()->default('draft');
            /*$table->dateTime('deadline')->nullable();
            $table->boolean('is_active')->nullable()->default(true);*/
            $table->json('metadata')->nullable();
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
