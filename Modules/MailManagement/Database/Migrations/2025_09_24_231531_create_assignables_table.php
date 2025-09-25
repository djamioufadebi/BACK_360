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
        Schema::create('assignables', function (Blueprint $table) {
            $table->unsignedBigInteger('mail_assignment_id')->nullable();
            $table->foreign('mail_assignment_id')->references('id')->on('mail_assignments');
            // Crée `assignable_id` (BIGINT) et `assignable_type` (VARCHAR)
            // assignable_id contiendra l'ID de l'employé ou du département.
            // assignable_type contiendra le nom du modèle (ex: Modules\HRManagement\Entities\Employee).
            $table->morphs('assignable'); 
            $table->primary(['mail_assignment_id', 'assignable_id', 'assignable_type']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assignables');
    }
};
