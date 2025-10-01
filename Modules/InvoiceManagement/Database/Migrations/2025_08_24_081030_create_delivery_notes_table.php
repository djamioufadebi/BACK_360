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
        Schema::create('delivery_notes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->string('num_delivery_note', 50)->unique();
            $table->timestamp('delivery_note_date');
            $table->integer('year');
            $table->integer('number'); // numéro de facture dans l’année
            $table->json('data'); 
            $table->string('country', 5);        
            $table->text('comment')->nullable();
            $table->string('transporter', 200)->nullable();
            $table->string('receiver', 200)->nullable();

            $table->boolean('is_invoiced')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            // $table->foreign('order_id')->references('id')->on('orders');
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
        Schema::dropIfExists('delivery_notes');
    }
};
