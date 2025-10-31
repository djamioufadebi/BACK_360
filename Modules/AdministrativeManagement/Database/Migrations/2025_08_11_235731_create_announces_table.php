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
            $table->longText('content')->nullable();
            $table->string('priority')->default('medium');
            $table->string('category')->nullable();
            //evitons les "enum"
            $table->string('visibility_scope')->default('public');
            $table->json('target_departments')->nullable();
            $table->unsignedBigInteger('published_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('expiration_date')->nullable();
            //status
            $table->string('status')->default('draft');
            $table->boolean('is_archived')->default(false);

            $table->boolean('is_cancelled')->default(false);
            $table->text('observation')->nullable();
            
            //  les nouvelles colonnes avec valeurs par défaut
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(false);
            $table->string('file_path')->nullable();
            $table->foreign('published_by')->references('id')->on('users');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

            $table->timestamps();
            $table->softDeletes();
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
