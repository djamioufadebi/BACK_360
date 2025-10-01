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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->string('num_invoice', 50)->unique();
            $table->timestamp('invoice_date');
            $table->integer('year');
            $table->integer('number'); // numéro de facture dans l’année
            $table->double('amount_received_from_client')->default(0);
            $table->double('total_amount_ht')->default(0);
            $table->double('taxe_amount')->default(0);
            $table->double('total_amount_ttc')->default(0);
            $table->double('discount')->default(0);
            $table->string('subject', 255)->nullable();
            $table->timestamp('sold_out_date')->nullable();
            $table->boolean('is_sold_out')->default(false);
            $table->json('data');
            $table->double('aib_amount')->default(0);
            $table->double('taib')->nullable()->default(0);
            $table->unsignedBigInteger('cash_box_id');
            $table->string('bl_code')->nullable();
            $table->timestamp('register_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->string('country', 5);
            $table->text('note')->nullable();
            $table->boolean('is_avoir')->default(false);
            $table->boolean('is_normalize')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->string('payment_method', 60)->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            //$table->foreign('order_id')->references('id')->on('orders');
            $table->foreign('cash_box_id')->references('id')->on('cash_boxes');
            $table->foreign('client_id')->references('id')->on('contacts');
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
        Schema::dropIfExists('invoices');
    }
};
