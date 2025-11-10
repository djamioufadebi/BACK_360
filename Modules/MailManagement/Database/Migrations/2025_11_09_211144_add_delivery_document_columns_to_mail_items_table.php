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
        Schema::table('mail_items', function (Blueprint $table) {
            $table->unsignedBigInteger('delivery_document_attachment_id')->nullable()->after('decision');
            $table->string('delivery_document_ref', 255)->nullable()->after('delivery_document_attachment_id');
            $table->timestamp('delivery_document_date')->nullable()->after('delivery_document_ref');
            $table->string('delivery_document_note', 500)->nullable()->after('delivery_document_date');
            
            $table->unsignedBigInteger('finalized_by')->nullable()->after('delivery_document_note');
            $table->boolean('is_finalized')->default(false);
            $table->timestamp('finalized_at')->nullable();

            $table->foreign('delivery_document_attachment_id')->references('id')->on('mail_attachments')->nullOnDelete();
            $table->foreign('finalized_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['delivery_document_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mail_items', function (Blueprint $table) {
            $table->dropForeign(['delivery_document_attachment_id']);
            $table->dropForeign(['finalized_by']);
            $table->dropIndex(['delivery_document_date']);
            $table->dropColumn([
                'delivery_document_attachment_id',
                'delivery_document_ref',
                'delivery_document_date',
                'delivery_document_note',
                'finalized_by',
                'is_finalized',
                'finalized_at'
            ]);
        });
    }
};
