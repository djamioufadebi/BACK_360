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
        Schema::create('prospectings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->timestamp('prospect_date');
            $table->string('client_type', 40); 
            $table->string('company_name');
            $table->string('company_ifu', 30)->nullable();
            $table->string('company_phone', 20);
            $table->string('company_email', 100);
            $table->string('company_address');
            $table->string('activity_sector');
            $table->string('representative_last_name', 30);
            $table->string('representative_first_name', 50);
            $table->string('representative_phone', 20);
            $table->longText('discussed_topics');
            $table->longText('conclusion');
            $table->string('follow_up')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prospectings');
    }
};
