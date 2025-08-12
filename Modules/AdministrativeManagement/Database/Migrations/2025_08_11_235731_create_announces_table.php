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
            $table->text('content');
            $table->string('priority')->default('medium');
            $table->string('category');
            //evitons les "enum"
            $table->string('visibility_scope')->default('public');
            $table->json('target_departments')->nullable();
            $table->unsignedBigInteger('published_by');
            $table->timestamp('publish_at');
            $table->timestamp('expiration_date')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->string('file_path')->nullable();
            $table->foreign('published_by')->references('id')->on('users')->onDelete('cascade');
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
