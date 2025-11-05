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
    public function up(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->index(['log_name','event','created_at'], 'activity_composite_idx');
            $table->index(['subject_type','subject_id'], 'activity_subject_idx');
            $table->index(['causer_type','causer_id'], 'activity_causer_idx');
        });
    }
    public function down(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropIndex('activity_composite_idx');
            $table->dropIndex('activity_subject_idx');
            $table->dropIndex('activity_causer_idx');
        });
    }
};
