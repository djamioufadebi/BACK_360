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
            $table->uuid('uuid')->unique();

            $table->unsignedBigInteger('department_id')->nullable();

            $table->string('matricule', 100)->unique();

            $table->string('cnss_number', 100)->unique();

            $table->string('last_name', 30);

            $table->string('first_name', 50);

            $table->string('email', 100)->unique();

            $table->string('phone', 30);

            $table->string('ifu', 50)->unique();

            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();

            $table->enum('sex', ['M', 'F'])->nullable();

            $table->text('address')->nullable();

            $table->date('seniority')->nullable();

            $table->string('picture_path', 255)->nullable();

            $table->string('nationality', 50)->nullable();

            $table->string('contact_person', 100)->nullable();

            $table->boolean('active')->default(true);

            $table->boolean('system_access')->default(true);

            $table->date('birthday')->nullable();

            $table->index('matricule');
            $table->index('cnss_number');
            $table->index('ifu');
            $table->index('email');

            $table->unsignedBigInteger('created_by')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('restrict');

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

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
