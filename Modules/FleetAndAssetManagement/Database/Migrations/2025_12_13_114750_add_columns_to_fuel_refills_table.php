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
        Schema::table('fuel_refills', function (Blueprint $table) {
            // Ajout de la colonne quantity (remplaçant de 'liters' pour plus de flexibilité)
            $table->decimal('quantity', 12, 2)->nullable()->after('date');

            // Ajout de la colonne 'unit' pour indiquer l'unité (litres, kwh, kg...)
            $table->string('unit', 20)->nullable()->after('quantity');

            // Ajout de la colonne 'fuel_type' pour le type de carburant (essence, diesel, électricité, etc.)
            $table->string('fuel_type', 50)->nullable()->after('unit');

            // Ajout de la colonne 'unit_price' pour le prix unitaire
            $table->decimal('unit_price', 14, 2)->nullable()->after('fuel_type');

            // Ajout de la colonne 'total_cost' pour le coût total
            $table->decimal('total_cost', 14, 2)->nullable()->after('unit_price');

            // Ajout de la colonne 'currency' pour la devise (par défaut XOF)
            $table->string('currency', 6)->default('XOF')->after('total_cost');

            // Ajout de la colonne 'payment_method' pour la méthode de paiement (carte, comptant, etc.)
            $table->string('payment_method', 30)->nullable()->after('currency');

            // Ajout de la colonne 'vendor_name' pour le nom du fournisseur ou station
            $table->string('vendor_name')->nullable()->after('payment_method');

            // Ajout de la colonne 'receipt_metadata' pour stocker les métadonnées du reçu (transaction, etc.)
            $table->json('receipt_metadata')->nullable()->after('vendor_name');

            // Ajout de la colonne 'is_bulk_purchase' pour indiquer si c'est un achat en gros
            $table->boolean('is_bulk_purchase')->default(false)->after('receipt_metadata');

            // Ajout de la colonne 'notes' pour toute note additionnelle
            $table->text('notes')->nullable()->after('is_bulk_purchase');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fuel_refills', function (Blueprint $table) {
            $table->dropColumn([
                'quantity',
                'unit',
                'fuel_type',
                'unit_price',
                'total_cost',
                'currency',
                'payment_method',
                'vendor_name',
                'receipt_metadata',
                'is_bulk_purchase',
                'notes',
            ]);

        });
    }
};
