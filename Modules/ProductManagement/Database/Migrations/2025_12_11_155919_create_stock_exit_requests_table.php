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
        Schema::create('stock_exit_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('beneficiary_id')->constrained('employees'); 
            //beneficiary_name
            $table->string('beneficiary_name')->nullable();
            $table->text('reason'); 
            $table->string('project_code')->nullable(); 
            $table->string('destination'); 
            $table->foreignId('approved_by')->nullable()->constrained('users');

            $table->string('status')->default('pending');
            $table->string('decision')->nullable();

            $table->dateTime('requested_at')->useCurrent();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('executed_at')->nullable();

            $table->text('rejection_reason')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
           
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
        Schema::dropIfExists('stock_exit_requests');
    }
};
