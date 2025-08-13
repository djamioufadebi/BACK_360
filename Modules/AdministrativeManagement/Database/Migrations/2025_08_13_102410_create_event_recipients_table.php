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
        Schema::create('event_recipients', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_id'); // Utilise uuid comme clé étrangère
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();
            // Clés étrangères
            $table->foreign('event_id')->references('uuid')->on('events')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            // Index unique pour éviter les doublons
            $table->unique(['event_id', 'employee_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_recipients');
    }
};
