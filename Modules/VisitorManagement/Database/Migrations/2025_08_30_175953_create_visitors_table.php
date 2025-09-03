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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            //full_name, email, phone, organization, identity_doc_type, identity_number
            $table->string('full_name');
            $table->string('email')->unique()->index();
            $table->string('phone')->nullable();
            $table->string('organization')->nullable();
            $table->string('identity_doc_type')->nullable();
            $table->string('identity_number')->unique()->nullable();
            $table->string('status')->nullable();
            //created_by, updated_by
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

            //created_at, updated_at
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
        Schema::dropIfExists('visitors');
    }
};
