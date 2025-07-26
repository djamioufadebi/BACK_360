<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('department_id');
            $table->string('matricule', 100)->unique();
            $table->string('cnss_number', 100)->unique();
            $table->string('last_name', 30);
            $table->string('first_name', 50);
            $table->string('email', 100)->unique();
            $table->string('phone', 20);
            /* ajoute (ifu(unique), marital_status, sex(M, F),
                address, seniority, picture_path,
                nationality, contact_person),
                active ("active" et "inactive"),
                system_acess(boolean : 1 , 0),*/

            $table->date('birthday')->nullable();
            $table->index('email');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        // Définir la valeur d'auto-incrémentation à 2
        //DB::statement('ALTER TABLE employees AUTO_INCREMENT = 2');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
