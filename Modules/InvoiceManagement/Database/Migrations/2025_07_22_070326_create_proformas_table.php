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
        Schema::create('proformas', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            // $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->string('num_proforma', 50)->unique();
            $table->timestamp('date_proforma');
            $table->integer('year');
            $table->integer('number'); // numéro de facture dans l’année
            $table->string('status', 30);
            $table->double('total_amount_ht');
            $table->double('total_amount_ttc');
            $table->double('discount')->default(0);
            //Conditions de paiement précisées (ex. 30 jours)
            $table->integer('condition_payment')->default(0)->nullable();
            $table->text('notes')->nullable();
            // Remarques ou notes additionnelles.
            $table->string('subject', 255)->nullable();
            $table->json('data');
            $table->double('taib')->nullable();
            $table->double('aib_amount')->default(0);
            $table->double('taxe_amount')->default(0);
            $table->string('country', 5);
            $table->string('access_token')->unique();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamp('token_used_at')->nullable();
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
        Schema::dropIfExists('treatment_logs');

        // Schema::dropIfExists('order_details');

        Schema::dropIfExists('invoices_mecefs');

        Schema::dropIfExists('payments');

        Schema::dropIfExists('invoices');
        
        Schema::dropIfExists('comments');

        Schema::dropIfExists('proformas');
    }
};
