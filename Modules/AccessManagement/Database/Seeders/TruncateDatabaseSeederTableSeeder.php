<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class TruncateDatabaseSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Liste des tables par module (plus facile à maintenir)
        $tables = [
            // Mail Management
            'mail_natures',
            'mail_actions',
            'mail_attachments',
            'assignables',
            'mail_treatment_attachments',
            'mail_treatments',
            'mail_assignments',
            'mail_history_logs',
            'mail_items',
            'contacts',

            // Administration
            'message_attachments',
            'service_notes',
            'messages',
            'employee_discussion',
            'discussions',
            'announces',
            'event_reports',
            'event_recipient',
            'events',

            // AbsenceManagement
            'absence_types',
            'absence_attachments',
            'absences',

            // TaskManagement
            'employee_task',
   
            'comments',
            'task_tags',
            'task_dependencies',
            'tasks',
            'sections',
            'task_plannings',
            'taggables',

        ];

        DB::beginTransaction();

        try {
            Schema::disableForeignKeyConstraints();

            foreach ($tables as $table) {
                if (!Schema::hasTable($table)) {
                    throw new \Exception("La table {$table} n'existe pas.");
                }

                DB::table($table)->delete(); 
                $this->command->info("Table {$table} nettoyée.");
            }

            Schema::enableForeignKeyConstraints();

            DB::commit();
            $this->command->info('Nettoyage terminé avec succès (transaction validée).');

        } catch (Throwable $e) {
            DB::rollBack();
            Schema::enableForeignKeyConstraints();

            $this->command->error('Erreur détectée. Aucune table n’a été nettoyée.');
            $this->command->error($e->getMessage());

            throw $e; 
        }
    
        // // Désactiver les clés étrangères pour éviter les erreurs de contrainte
        // Schema::disableForeignKeyConstraints();

        // foreach ($tables as $table) {
        //     // Vérifie si la table existe avant de faire quoi que ce soit
        //     if (Schema::hasTable($table)) {
        //         DB::table($table)->truncate();
        //         $this->command->info("Table [{$table}] tronquée avec succès.");
        //     } else {
        //         // Affiche un avertissement plutôt que de bloquer tout le processus
        //         $this->command->warn("Table [{$table}] ignorée : elle n'existe pas dans la base de données.");
        //     }
        // }

        // // Réactiver les clés étrangères
        // Schema::enableForeignKeyConstraints();

        // $this->command->info('Nettoyage terminé.');

    }
}
