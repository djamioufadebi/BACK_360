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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Type MIME du fichier (ex: image/jpeg, application/pdf)
            $table->string('document_type');
            $table->text('document_path');
            $table->string('document_title', 255)->nullable();
            // Taille du fichier en octets
            $table->unsignedBigInteger('file_size');

            $table->morphs('target');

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
        Schema::dropIfExists('documents');
    }
};
