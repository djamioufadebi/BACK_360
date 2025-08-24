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
        Schema::create('announces', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title', 255);
            $table->string('slug')->unique();
            $table->longText('content');
            $table->string('priority')->default('medium');
            $table->string('category');
            //evitons les "enum"
            $table->string('visibility_scope')->default('public');
            $table->json('target_departments')->nullable();
            $table->unsignedBigInteger('published_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamp('publish_at');
            $table->timestamp('expiration_date')->nullable();
            //status
            $table->string('status')->default('draft');
            $table->boolean('is_archived')->default(false);
            //  les nouvelles colonnes avec valeurs par défaut
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(false);
            $table->string('file_path')->nullable();
            $table->foreign('published_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');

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
        Schema::dropIfExists('announces');
    }
};
