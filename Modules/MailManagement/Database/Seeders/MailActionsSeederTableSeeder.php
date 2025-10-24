<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class MailActionsSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $rows = [
            // MAIL (CRUD + vues + workflow)
            ['code'=>'mail.created','label_fr'=>'Courrier créé','category'=>'system'],
            ['code'=>'mail.updated','label_fr'=>'Courrier mis à jour','category'=>'system'],
            ['code'=>'mail.deleted','label_fr'=>'Courrier supprimé','category'=>'system','is_user_visible'=>false],
            ['code'=>'mail.viewed','label_fr'=>'Courrier consulté','category'=>'audit'],
            ['code'=>'mail.submitted','label_fr'=>'Courrier soumis','category'=>'routing'],
            ['code'=>'mail.returned','label_fr'=>'Courrier retourné','category'=>'routing'],
            ['code'=>'mail.closed','label_fr'=>'Courrier clôturé','category'=>'status'],
            ['code'=>'mail.reopened','label_fr'=>'Courrier réouvert','category'=>'status'],
            ['code'=>'mail.read_status_changed','label_fr'=>'Lecture modifiée','category'=>'audit'],

            // ASSIGNMENT
            ['code'=>'assignment.created','label_fr'=>'Affectation créée','category'=>'routing'],
            ['code'=>'assignment.updated','label_fr'=>'Affectation mise à jour','category'=>'routing'],
            ['code'=>'assignment.deleted','label_fr'=>'Affectation supprimée','category'=>'routing'],
            ['code'=>'assignment.assigned','label_fr'=>'Courrier affecté','category'=>'routing'],
            ['code'=>'assignment.reassigned','label_fr'=>'Courrier réaffecté','category'=>'routing'],
            ['code'=>'assignment.unassigned','label_fr'=>'Désaffectation','category'=>'routing'],
            ['code'=>'assignment.forwarded','label_fr'=>'Affectation transmise','category'=>'routing'],

            // TREATMENT
            ['code'=>'treatment.created','label_fr'=>'Traitement créé','category'=>'treatment'],
            ['code'=>'treatment.updated','label_fr'=>'Traitement mis à jour','category'=>'treatment'],
            ['code'=>'treatment.deleted','label_fr'=>'Traitement supprimé','category'=>'treatment'],
            ['code'=>'treatment.stored','label_fr'=>'Traitement enregistré','category'=>'treatment'],
            ['code'=>'treatment.forwarded','label_fr'=>'Traitement transmis','category'=>'treatment'],
            ['code'=>'treatment.validated','label_fr'=>'Traitement validé','category'=>'treatment'],
            ['code'=>'treatment.returned','label_fr'=>'Traitement retourné','category'=>'treatment'],

            // COMMENT/ATTACHMENT
            ['code'=>'comment.added','label_fr'=>'Commentaire ajouté','category'=>'comment'],
            ['code'=>'comment.deleted','label_fr'=>'Commentaire supprimé','category'=>'comment'],
            ['code'=>'attachment.added','label_fr'=>'Pièce jointe ajoutée','category'=>'document'],
            ['code'=>'attachment.deleted','label_fr'=>'Pièce jointe supprimée','category'=>'document'],

            // TECHNIQUE
            ['code'=>'job.scheduled','label_fr'=>'Tâche planifiée','category'=>'system','is_user_visible'=>false],
            ['code'=>'job.canceled','label_fr'=>'Tâche annulée','category'=>'system','is_user_visible'=>false],
        ];

        // Valeurs par défaut pour les colonnes optionnelles
        $rows = array_map(fn($r) => array_merge([
            'label_en' => null, 'severity'=>0, 'is_user_visible'=> $r['is_user_visible'] ?? true
        ], $r), $rows);

        DB::table('mail_actions')->upsert($rows, ['code']);
    }
}
