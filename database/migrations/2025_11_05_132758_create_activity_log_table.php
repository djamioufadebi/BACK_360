<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateActivityLogTable extends Migration
{
    public function up()
    {
        Schema::connection(config('activitylog.database_connection'))->create(config('activitylog.table_name'), function (Blueprint $table) {
            // $table->bigIncrements('id');
            // $table->string('log_name')->nullable();
            // $table->text('description');
            // $table->nullableMorphs('subject', 'subject');
            // $table->nullableMorphs('causer', 'causer');
            // $table->json('properties')->nullable();
            // $table->timestamps();
            // $table->index('log_name');
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');

            // Morphs (PostgreSQL accepte bigint + text)
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_type')->nullable();
            $table->index(['subject_id', 'subject_type']);

            $table->unsignedBigInteger('causer_id')->nullable();
            $table->string('causer_type')->nullable();

            // JSONB pour PostgreSQL
            $table->jsonb('properties')->nullable();

            $table->timestamps();
            $table->index('log_name');
        });
    }

    public function down()
    {
        Schema::connection(config('activitylog.database_connection'))->dropIfExists(config('activitylog.table_name'));
    }
}
