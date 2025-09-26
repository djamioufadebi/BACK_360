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
        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('reference', 50)->unique();
            $table->date('supply_date');
            $table->string('supplier', 255);
            // PENDING Ce statut indique que la demande d'approvisionnement a été initiée mais qu'elle nécessite une approbation interne avant de pouvoir être traitée
            // ORDERED Une fois la demande validée, l'approvisionnement passe au statut "commandé"
            // RECEIVED La marchandise a été réceptionnée
            // CANCELED Ce statut signifie que la demande d'approvisionnement ou la commande a été annulée avant que les articles ne soient reçus
            // PARTIAL_STORED Ce statut signifie que les produits ont été partiellement entreposés dans les magasins
            // STORED Ce statut signifie que les produits ont été entreposés dans les magasins
            $table->enum('status', ['PENDING', 'ORDERED', 'RECEIVED', 'CANCELED', 'PARTIAL_STORED', 'STORED']);
            $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('supplies');
    }
};
