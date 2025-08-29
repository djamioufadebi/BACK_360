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
        Schema::create('service_note_recipient', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('note_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamp('seen_at')->nullable();
            $table->foreign('note_id')->references('id')->on('service_notes');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->unique(['note_id', 'employee_id']);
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
        Schema::dropIfExists('service_note_recipient');
    }
};
