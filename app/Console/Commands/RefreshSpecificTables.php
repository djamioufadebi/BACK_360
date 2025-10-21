<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class RefreshSpecificTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tables:refresh 
                            {tables* : La liste des tables à supprimer et remigrer} 
                            {--force : Forcer l\'exécution sans demande de confirmation (TRÈS DANGEREUX)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprime et remigre les tables spécifiées de manière sécurisée';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $tables = $this->argument('tables');
        
        if (empty($tables)) {
            $this->error('Veuillez spécifier au moins une table à rafraîchir.');
            return Command::FAILURE;
        }
        
        // ÉTAPE DE SÉCURITÉ : Demander confirmation avant toute action destructive.
        if (!$this->option('force')) {
            if ($this->laravel->environment('production')) {
                $this->error('ATTENTION : VOUS ÊTES EN ENVIRONNEMENT DE PRODUCTION.');
            }
            if (!$this->confirm('Êtes-vous sûr de vouloir SUPPRIMER et REMIGRER les tables suivantes : ' . implode(', ', $tables) . ' ? TOUTES LES DONNÉES SERONT PERDUES.')) {
                $this->info('Opération annulée.');
                return Command::SUCCESS;
            }
        }

        $driver = DB::connection()->getDriverName();
        
        try {
            // 1. Désactiver les contraintes de clés étrangères
            $this->info('Désactivation des contraintes de clés étrangères...');
            switch ($driver) {
                case 'mysql':
                    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                    break;
                case 'pgsql':
                    DB::statement('SET session_replication_role = \'replica\';');
                    break;
                case 'sqlite':
                    DB::statement('PRAGMA foreign_keys = OFF;');
                    break;
            }

            // 2. Supprimer les tables
            foreach ($tables as $table) {
                if (!Schema::hasTable($table)) {
                    $this->warn("La table '{$table}' n'existe pas. Elle a été ignorée.");
                    continue;
                }
                $this->info("Suppression de la table : {$table}...");
                Schema::dropIfExists($table);
                $this->info("Table '{$table}' supprimée.");
            }

        } catch (Exception $e) {
            $this->error('Une erreur est survenue lors de la suppression des tables : ' . $e->getMessage());
            Log::error('Erreur lors de la suppression des tables : ' . $e->getMessage());
            // Le bloc finally s'exécutera quand même pour réactiver les contraintes
            return Command::FAILURE;
        } finally {
            // 3. Toujours réactiver les contraintes, même en cas d'erreur
            switch ($driver) {
                case 'mysql':
                    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                    break;
                case 'pgsql':
                    DB::statement('SET session_replication_role = \'origin\';');
                    break;
                case 'sqlite':
                    DB::statement('PRAGMA foreign_keys = ON;');
                    break;
            }
            $this->info('Contraintes de clés étrangères réactivées.');
        }

        // 4. Exécuter la commande de migration standard de Laravel
        $this->info('Lancement des migrations pour recréer les tables...');
        Artisan::call('migrate', ['--force' => true]);
        $this->line(Artisan::output());

        $this->info('Tables rafraîchies avec succès.');
        return Command::SUCCESS;
    }
}
