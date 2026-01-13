<?php

namespace Modules\AdministrativeManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class TruncateDatabaseAdministrativeManagementTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tables = [
            'message_attachments',
            'service_note_recipient',
            'service_notes',
            'messages',
            'employee_discussion',
            'discussions',
            'announces',
            'event_reports',
            'event_recipient',
            'events',
        ];

        DB::beginTransaction();

        try {
            Schema::disableForeignKeyConstraints();

            foreach ($tables as $table) {
                // Vérifie si la table existe avant de faire quoi que ce soit
                if (Schema::hasTable($table)) {
                    DB::table($table)->truncate();
                    $this->command->info("Table [{$table}] tronquée avec succès.");
                } else {
                    // Affiche un avertissement plutôt que de bloquer tout le processus
                    $this->command->warn("Table [{$table}] ignorée : elle n'existe pas dans la base de données.");
                }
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
    }
}
