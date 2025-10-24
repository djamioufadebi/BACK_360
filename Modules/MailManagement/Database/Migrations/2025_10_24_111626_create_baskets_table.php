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
         Schema::create('baskets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();

            $table->string('code')->nullable()->unique();     // ex: inbox_to_process
            $table->string('label');                           // ex: "À traiter"
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->string('icon')->nullable();

            // system/shared/personal
            $table->enum('type', ['system','shared','personal'])->default('system');

            // propriétaire si "personal"
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('users')->nullOnDelete();

            // "current" = mail_items ; "history" = mail_history_logs ; "both" = combine
            $table->enum('scope', ['current','history','both'])->default('current');

            // Deux modes possibles : JSON (préféré) ou SQL (cas avancés)
            $table->enum('filter_mode', ['json','sql'])->default('json');
            $table->json('filter_json')->nullable();      // règles JSON
            $table->longText('filter_sql')->nullable();   // sous-requête mail_ids

            // Options d’UI (tri, colonnes, groupements…)
            $table->json('options')->nullable();

            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->nullable();

            // audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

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
        Schema::dropIfExists('baskets');
    }
};
