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
            'mail_actions',
            'mail_attachments',
            'assignables',
            'mail_treatment_attachments',
            'mail_treatments',
            'mail_assignments',
            'mail_history_logs',
            'mail_items',
            'mail_natures',
            // 'contacts',

            // AdministrationManagement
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

            // AbsenceManagement
            'absence_attachments',
            'absences',
            'absence_types',

            // TaskManagement
            'employee_task',
            'comments',
            'task_tags',
            'task_dependencies',
            'tasks',
            'sections',
            'task_plannings',
            'taggables',

            // VisitorManagement
            'access_logs',
            'access_zones',
            'visits',
            'badges',
            'visitors',

            // ProductManagement
            'product_tag',
            'tags',

            'supply_requests',
            'supply_allocations',
            'supply_details',
            'supplies',
            'other_caracteristics',
            'product_store',

            'stock_removal_details',
            'stock_exit_request_id',
            'products',
            'categories',

            'stock_removals',
            'stock_adjustments',
            'stock_exit_requests',
            'inventory_lines',
            'inventories',

            // invoiceManagement
            'proformas',
            'cash_box_operations',
            'operation_categories',
            'payments',
            'invoices_mecefs',
            'invoices',
            'cash_boxes',
            'delivery_notes',

            // ClientManagement
            'testimonials',
            'banners',
            'config_wallet',
            'configs',
            'wallet_movements',
            'wallets',
            'client_messages',
            'segments',
            'contents',

            'tickets',
            'clients',
            'appointments',
            'prospectings',

            // ArchivingManagement
            'files',
            'folders',

            // FleetAndAssetManagement
            'equipment_entry_lines',
            'equipment_entries',
            'equipment_documents',
            'fuel_refills',
            'maintenance_job_spare_parts',
            'spare_parts',
            'maintenance_jobs',
            'maintenance_plans',
            'anomalies',
            'logbook_entries',
            'equipment_movements',
            'equipment_assignments',
            'equipment_stocks',
            'equipments',
            'equipment_types',
            'properties_categories',

            // Tables partagées par les modules
            'stores',
            'sites',
            // 'contacts',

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

        // pour Florent : debut
        // foreach ($tables as $table) {
        //     if (! Schema::hasTable($table)) {
        //         throw new \Exception("La table {$table} n'existe pas.");
        //     }
        //     DB::table($table)->delete();
        //     $this->command->info("Table {$table} nettoyée.");
        // }
        // Fin pour Florent

    }
}
