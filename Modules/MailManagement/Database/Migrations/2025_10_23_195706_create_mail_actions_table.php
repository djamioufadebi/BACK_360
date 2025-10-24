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
        Schema::create('mail_actions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique(); // ex: created, viewed, assigned, reassigned, returned, closed...
            $table->string('label_fr', 150)->nullable();
            $table->string('label_en', 150)->nullable();
            $table->string('category', 50)->nullable(); // ex: system, routing, status, treatment, comment
            $table->unsignedTinyInteger('severity')->default(0); // 0=info, 1=low, 2=med, 3=high
            $table->boolean('is_user_visible')->default(true);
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
        Schema::dropIfExists('mail_actions');
    }
};
