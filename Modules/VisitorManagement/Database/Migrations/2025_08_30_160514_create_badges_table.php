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
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            //reference_code
            //$table->string('reference_code')->unique()->index();
            // $table->unsignedBigInteger('visit_id')->nullable();
            // $table->foreign('visit_id')->references('id')->on('visits')->onDelete('set null');
            $table->string('badge_code')->unique()->index();
            $table->string('description')->nullable();                                                                                                                                                                                                                                                                                                                                                                                 
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->string('status')->nullable()->default('active');
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('badges');
    }


};
