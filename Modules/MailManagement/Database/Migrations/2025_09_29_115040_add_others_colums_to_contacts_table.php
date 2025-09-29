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
        Schema::table('contacts', function (Blueprint $table) {
            // Champs pour une personne physique (client ou autre)
            $table->string('first_name')->nullable()->after('full_name');
            $table->string('last_name')->nullable()->after('first_name');

            // Champs spécifiques aux clients
            $table->string('type_client')->nullable()->after('type'); 
            $table->string('ifu')->nullable()->after('country');
            $table->string('rccm')->nullable()->after('ifu');
            $table->string('social_reason')->nullable()->after('rccm'); 
            $table->string('phone2')->nullable()->after('social_reason');
            $table->string('phone3')->nullable()->after('phone2');
            $table->string('logo')->nullable()->after('phone3');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['phone2', 'phone3', 'rccm', 'social_reason', 'logo', 'first_name', 'last_name', 'ifu']);
        });
    }
};
