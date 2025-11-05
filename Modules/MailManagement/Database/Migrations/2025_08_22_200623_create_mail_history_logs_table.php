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
            $table->unsignedBigInteger('mail_id')->nullable();
            $table->foreign('mail_id')->references('id')->on('mail_items');
            $table->string('action', 100)->nullable(false);
            $table->unsignedBigInteger('done_by')->nullable();
            $table->foreign('done_by')->references('id')->on('users');
            $table->dateTime('done_at')->nullable()->useCurrent();
            $table->text('remarks')->nullable();
            $table->json('details')->nullable();
            $table->string('status')->default('active');
            $table->index(['mail_id', 'action', 'done_at'], 'mail_history_logs_mail_action_doneat_idx');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('mail_history_logs');
    }
};
