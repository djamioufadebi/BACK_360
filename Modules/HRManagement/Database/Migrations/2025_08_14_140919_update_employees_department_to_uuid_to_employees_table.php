<?php

use Illuminate\Support\Facades\DB;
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
       Schema::table('employees', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère existante
            $table->dropForeign(['department_id']);

            // Ajouter la nouvelle colonne department_uuid
            $table->uuid('department_uuid')->nullable()->after('department_id');
        });

        // Vérifier si la table departments existe et a un uuid unique avant la migration
        if (Schema::hasTable('departments') && Schema::hasColumn('departments', 'uuid')) {
            // Migrer les données existantes avec une requête SQL explicite
            DB::statement('UPDATE employees SET department_uuid = departments.uuid FROM departments WHERE employees.department_id = departments.id');
        } else {
            throw new \Exception('La table departments ou la colonne uuid est manquante.');
        }

        Schema::table('employees', function (Blueprint $table) {
            // Supprimer la colonne department_id
            $table->dropColumn('department_id');

            // Ajouter la nouvelle contrainte de clé étrangère sur department_uuid
            $table->foreign('department_uuid')
                  ->references('uuid')
                  ->on('departments')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère sur department_uuid
            $table->dropForeign(['department_uuid']);

            // Ajouter la colonne department_id
            $table->unsignedBigInteger('department_id')->nullable()->after('department_uuid');

            // Restaurer les données existantes
            if (Schema::hasTable('departments') && Schema::hasColumn('departments', 'id')) {
                DB::statement('UPDATE employees SET department_id = departments.id FROM departments WHERE employees.department_uuid = departments.uuid');
            }

            // Supprimer la colonne department_uuid
            $table->dropColumn('department_uuid');

            // Restaurer la contrainte de clé étrangère sur department_id
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('restrict');
        });
    }
};
