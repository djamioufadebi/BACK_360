<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mail_history_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->foreignId('mail_id')->constrained('mail_items')->onDelete('cascade')->onUpdate('cascade');
            $table->string('action', 100)->nullable(false);
            $table->foreignId('done_by')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->dateTime('done_at')->nullable(false)->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->text('remarks')->nullable();
            $table->json('details')->nullable()->comment('Détails supplémentaires de l\'action');
            $table->string('status', 50)->nullable()->comment('Statut: active, inactive');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mail_history_logs');
    }
};
