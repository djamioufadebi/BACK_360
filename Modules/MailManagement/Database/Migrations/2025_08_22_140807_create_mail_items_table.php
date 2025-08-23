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
            $table->foreignId('sender_id')->constrained('contacts')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('recipient_id')->constrained('contacts')->onDelete('restrict')->onUpdate('cascade');
            $table->dateTime('date_sent')->nullable();
            $table->dateTime('date_received')->nullable();
            $table->text('content')->nullable(false);
            $table->softDeletes();
            $table->timestamps();

            // Futures améliorations
            $table->string('status', 50)->nullable()->comment('État du courriel: draft, sent, archived');
            $table->json('metadata')->nullable()->comment('Données supplémentaires comme tags ou custom fields');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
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
