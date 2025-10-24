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
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
        // Schema::create('mail_history_logs', function (Blueprint $table) {
        //     $table->id();
        //     $table->uuid('uuid')->unique();

        //     // Courrier parent (quand action liée à un courrier)
        //     $table->unsignedBigInteger('mail_id')->nullable()->index();
        //     $table->foreign('mail_id')->references('id')->on('mail_items')->nullOnDelete();

        //     // Action
        //     $table->foreignId('action_id')->nullable()->constrained('mail_actions')->nullOnDelete();
        //     $table->string('action_code', 100)->index(); // copie lisible & robuste

        //     // Qui a fait ? (acteur générique + raccourci user)
        //     $table->nullableMorphs('actor'); // actor_type, actor_id (user, job, system…)
        //     $table->unsignedBigInteger('done_by_user_id')->nullable()->index(); // si acteur = user
        //     $table->foreign('done_by_user_id')->references('id')->on('users')->nullOnDelete();
        //     $table->unsignedBigInteger('impersonator_user_id')->nullable();     // admin agissant "pour"
        //     $table->foreign('impersonator_user_id')->references('id')->on('users')->nullOnDelete();

        //     // Quoi a changé ? (ressource principale) + cible secondaire éventuelle
        //     $table->nullableMorphs('subject'); // subject_type, subject_id (MailItem, MailAssignment, MailTreatment…)
        //     $table->nullableMorphs('target');  // target_type, target_id  (Employee, Department, Group, Contact…)

        //     // Contexte
        //     $table->string('channel', 20)->default('ui');    // ui, api, job, system, email
        //     $table->ipAddress('ip_address')->nullable();
        //     $table->string('user_agent', 512)->nullable();

        //     // Message & métadonnées
        //     $table->text('message')->nullable();
        //     $table->json('details')->nullable(); // payload libre (diffs, anciennes/nouvelles valeurs…)
        //     $table->json('dims')->nullable();    // dimensions pour filtres/bannettes
        //     $table->json('tags')->nullable();    // étiquettes libres

        //     // Snapshots utiles (si l’objet évolue ou est supprimé)
        //     $table->string('mail_reference', 60)->nullable();
        //     $table->string('mail_priority', 20)->nullable();
        //     $table->string('mail_type', 20)->nullable();

        //     // Corrélation (chaînage d’événements)
        //     $table->unsignedBigInteger('parent_log_id')->nullable()->index();
        //     $table->foreign('parent_log_id')->references('id')->on('mail_history_logs')->nullOnDelete();

        //     // Datation réelle de l’événement
        //     $table->timestampTz('occurred_at')->useCurrent();

        //     // Visibilité/statut
        //     $table->string('visibility', 20)->default('public'); // public, internal, admin
        //     $table->string('status', 20)->default('active');     // active, hidden

        //     // Traçabilité (création du log)
        //     $table->unsignedBigInteger('created_by')->nullable();
        //     $table->unsignedBigInteger('updated_by')->nullable();
        //     $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        //     $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

        //     $table->timestamps();
        //     $table->softDeletes();

        //     // Index usuels
        //     $table->index(['mail_id', 'occurred_at']);
        //     $table->index(['actor_type', 'actor_id']);
        //     $table->index(['subject_type', 'subject_id']);
        //     $table->index(['target_type', 'target_id']);
        // });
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
