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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Relations
            $table->unsignedBigInteger('equipment_type_id')->nullable();
            // $table->unsignedBigInteger('location_id')->nullable();
            $table->unsignedBigInteger('current_site_id')->nullable();
            $table->unsignedBigInteger('current_holder_id')->nullable();

            // Informations de base
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();

            // Identifiants optionnels
            $table->string('serial_number')->nullable()->unique(); 

            // Caractéristiques dynamiques + métadonnées
            $table->json('characteristic')->nullable(); 
            $table->json('metadata')->nullable();       

            // Notes internes
            $table->text('notes')->nullable();

            // Statut
            $table->string('status')->default('available');
            $table->boolean('is_active')->default(true);

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // Lié au type d’équipement
            $table->foreign('equipment_type_id')
                ->references('id')
                ->on('equipment_types');

            // Localisation physique
            // $table->foreign('location_id')
            //     ->references('id')
            //     ->on('locations');

            // Site actuel
            $table->foreign('current_site_id')
                ->references('id')
                ->on('sites');

            // Responsable actuel
            $table->foreign('current_holder_id')
                ->references('id')
                ->on('employees');

            // Audit user
            $table->foreign('created_by')
                ->references('id')
                ->on('users');

            $table->foreign('updated_by')
                ->references('id')
                ->on('users');
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipments');
    }
};
