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
        Schema::table('task_plannings', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
            // Supprime la colonne deleted_at
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('task_plannings', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};
