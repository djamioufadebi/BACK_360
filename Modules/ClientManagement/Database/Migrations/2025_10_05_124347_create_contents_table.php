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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->enum('type', ['FAQ', 'NEWS'])->comment('Type de contenu : FAQ ou News');
            $table->string('title')->nullable()->comment('Titre pour les news, optionnel pour FAQ');
            $table->json('content')->nullable()->comment('Contenu principal');
            $table->text('summary')->nullable()->comment('Résumé pour les news, optionnel pour FAQ');
            $table->string('image_path')->nullable()->comment('Image pour les news, optionnel pour FAQ');
            $table->string('url_link')->nullable()->comment('Lien pour les news, optionnel pour FAQ');
            $table->json('tags')->nullable()->comment('Mots-clés pour faciliter la recherche');
            $table->string('status')->default('DRAFT')->comment('Statut du contenu');
            $table->unsignedBigInteger('created_by')->nullable()->comment('ID de l’auteur ou créateur');
            $table->unsignedBigInteger('updated_by')->nullable()->comment('ID de l’auteur ou créateur');
            $table->unsignedBigInteger('views_count')->default(0)->comment('Nombre de vues');
            $table->timestamp('published_at')->nullable()->comment('Date de publication pour les news, optionnel pour FAQ');
            $table->timestamps(); 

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
        Schema::dropIfExists('contents');
    }
};
