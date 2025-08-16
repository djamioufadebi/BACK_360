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
        Schema::table('departments', function (Blueprint $table) {
            // Add code column
            $table->string('code')->nullable()->after('description');

            // Remove department_manager column
            if (Schema::hasColumn('departments', 'department_manager')) {
                $table->dropColumn('department_manager');
            }

            // Add unique constraint on code column
            $table->unique('code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('departments', function (Blueprint $table) {
            // Remove unique constraint on code column
            $table->dropUnique(['code']);

            // Add department_manager column back
            if (!Schema::hasColumn('departments', 'department_manager')) {
                $table->string('department_manager')->nullable()->after('code');
            }

            // Drop code column
            $table->dropColumn('code');
        });
    }
};
