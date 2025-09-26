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
        Schema::create('invoices_mecefs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id')->unique();
            $table->string('emcef_qrCode')->nullable();
            $table->string('emcef_dateTime')->nullable();
            $table->string('emcef_codeMECeFDGI')->nullable();
            $table->string('emcef_counters')->nullable();
            $table->string('emcef_nim')->nullable();
            $table->timestamps();
            
            $table->foreign('invoice_id')->references('id')->on('invoices');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices_mecefs');
    }
};
