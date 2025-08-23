<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class RefreshSpecificTables extends Command
{
    protected $signature = 'tables:refresh {tables* : Les tables à remigrer}';
    protected $description = 'Supprime et remigre les tables spécifiées';

    public function handle()
    {
        $tables = $this->argument('tables');

        if (empty($tables)) {
            $this->error('Aucune table spécifiée.');
            return 1;
        }

        // Valider que les tables existent
        $existingTables = Schema::getTableListing();
        foreach ($tables as $table) {
            if (!in_array($table, $existingTables)) {
                $this->error("La table {$table} n'existe pas.");
                return 1;
            }
        }

        try {
            DB::transaction(function () use ($tables) {
                // Désactiver les contraintes de clés étrangères
                DB::statement('SET session_replication_role = replica;');

                // Supprimer les tables
                foreach ($tables as $table) {
                    $this->info("Suppression de la table : {$table}");
                    Schema::dropIfExists($table);
                }

                // Réactiver les contraintes
                DB::statement('SET session_replication_role = origin;');
            });

            // Trouver et exécuter les migrations correspondantes
            $migrationFiles = $this->getMigrationFiles($tables);

            if (empty($migrationFiles)) {
                $this->error('Aucune migration trouvée pour les tables spécifiées.');
                return 1;
            }

            foreach ($migrationFiles as $migration) {
                $this->info("Exécution de la migration : {$migration}");
                Artisan::call('migrate', [
                    '--path' => "database/migrations/{$migration}",
                    '--force' => true, // Forcer en production si nécessaire
                ]);
            }

            $this->info('Tables remigrées avec succès.');
            return 0;
        } catch (\Exception $e) {
            $this->error('Erreur : ' . $e->getMessage());
            Log::error('Erreur lors du remigrage des tables : ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Récupère les fichiers de migration correspondant aux tables.
     *
     * @param array $tables
     * @return array
     */
    protected function getMigrationFiles(array $tables)
    {
        $migrations = [];
        $files = glob(database_path('migrations/*.php'));

        foreach ($files as $file) {
            $filename = basename($file);
            foreach ($tables as $table) {
                if (stripos($filename, "create_{$table}_table") !== false) {
                    $migrations[] = $filename;
                }
            }
        }

        return $migrations;
    }
}
