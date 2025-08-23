<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClearTables extends Command
{
    protected $signature = 'tables:clear {tables* : Les tables à vider}';
    protected $description = 'Vide les tables spécifiées dans la base de données';

    public function handle()
    {
        $tables = $this->argument('tables');

        if (empty($tables)) {
            $this->error('Aucune table spécifiée.');
            return 1;
        }

        try {
            DB::transaction(function () use ($tables) {
                DB::statement('SET session_replication_role = replica;');

                foreach ($tables as $table) {
                    $this->info("Vidage de la table : {$table}");
                    DB::table($table)->truncate();
                }

                DB::statement('SET session_replication_role = origin;');
            });

            $this->info('Tables vidées avec succès.');
        } catch (\Exception $e) {
            $this->error('Erreur : ' . $e->getMessage());
            Log::error('Erreur lors du vidage des tables : ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
