<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('reference', 255)->unique();
            $table->string('name', 250)->unique();
            $table->string('slug')->nullable()->unique();
            $table->integer('price')->nullable();
            $table->string('config_code', 50)->nullable();
            $table->integer('partner_price')->nullable();
            $table->longText('description')->nullable();
            $table->longText('meta_title', 250)->nullable();
            $table->longText('meta_description', 250)->nullable();
            $table->text('image_path')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            // Pour identifier les produits mis en avant
            $table->boolean('is_highlighted_product')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_customizable')->default(true);
            $table->index('name');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
