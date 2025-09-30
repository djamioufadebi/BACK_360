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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreignId('folder_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploaded_by')->constrained('employees')->onDelete('cascade');

            $table->string('original_name');
            $table->string('storage_path')->unique();
            $table->bigInteger('size_bytes');
            $table->string('mime_type');

            $table->boolean('is_archived')->default(true); // Est-ce une archive (.zip, .rar, etc.)
            $table->timestamp('archived_at')->nullable(); // Date spécifique si l'archivage a un sens métier
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('files');
    }
};
