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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('last_name', 30);
            $table->string('first_name', 50);
            $table->string('email', 100)->unique();
            $table->string('phone1', 20);
            $table->string('phone2', 20)->nullable();
            $table->string('address', 255)->nullable();
            $table->enum('type_client', ['STANDARD', 'PARTNER']);
            $table->string('ifu', 20)->nullable();
            $table->string('rccm', 25)->nullable();
            $table->string('country', 5)->nullable();
            $table->string('social_reason', 50)->nullable();
            $table->binary('logo', 50)->nullable();
            $table->index('email');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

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
        Schema::dropIfExists('clients');
    }
};
