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
        Schema::create('cash_box_operations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->text('description');
            $table->timestamp('operation_date');
            $table->double('amount')->default(0);
            $table->unsignedBigInteger('cash_box_id');
            $table->unsignedBigInteger('operation_category_id');
            $table->string('type', 30);
            $table->double('after_balance')->default(0);
            $table->string('payment_method', 60);
            $table->text('justify_document_path')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('cash_box_id')->references('id')->on('cash_boxes');
            $table->foreign('operation_category_id')->references('id')->on('operation_categories');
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
        Schema::dropIfExists('cash_box_operations');
    }
};
