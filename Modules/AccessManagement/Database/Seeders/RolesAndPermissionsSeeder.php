<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser les caches des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Gestion des utilisateurs
            ['name' => 'create_users', 'label' => 'Créer utilisateurs'],
            ['name' => 'edit_users', 'label' => 'Modifier utilisateurs'],
            ['name' => 'delete_users', 'label' => 'Supprimer utilisateurs'],
            ['name' => 'view_users', 'label' => 'Voir utilisateurs'],

            // Gestion des rôles
            ['name' => 'create_roles', 'label' => 'Créer rôles'],
            ['name' => 'edit_roles', 'label' => 'Modifier rôles'],
            ['name' => 'delete_roles', 'label' => 'Supprimer rôles'],
            ['name' => 'view_roles', 'label' => 'Voir rôles'],

            // Gestion des permissions
            ['name' => 'create_permissions', 'label' => 'Créer permissions'],
            ['name' => 'edit_permissions', 'label' => 'Modifier permissions'],
            ['name' => 'delete_permissions', 'label' => 'Supprimer permissions'],
            ['name' => 'view_permissions', 'label' => 'Voir permissions'],

            // Gestion des employés
            ['name' => 'create_employees', 'label' => 'Créer employés'],
            ['name' => 'edit_employees', 'label' => 'Modifier employés'],
            ['name' => 'delete_employees', 'label' => 'Supprimer employés'],
            ['name' => 'view_employees', 'label' => 'Voir employés'],

            // Gestion des clients
            ['name' => 'create_clients', 'label' => 'Créer clients'],
            ['name' => 'edit_clients', 'label' => 'Modifier clients'],
            ['name' => 'delete_clients', 'label' => 'Supprimer clients'],
            ['name' => 'view_clients', 'label' => 'Voir clients'],
            ['name' => 'send_notification_clients', 'label' => 'Envoyer notifications clients'],

            // Génération des documents
            ['name' => 'generate_proforma', 'label' => 'Générer un devis proforma'],
            ['name' => 'generate_bl', 'label' => 'Générer un bon de livraison'],
            ['name' => 'generate_invoice', 'label' => 'Générer facture'],
            ['name' => 'normalize_invoice', 'label' => 'Normaliser facture'],
            ['name' => 'generate_invoice_credit_note', 'label' => 'Générer note de crédit'],

            // Gestion des catégories
            ['name' => 'create_categories', 'label' => 'Créer catégories'],
            ['name' => 'edit_categories', 'label' => 'Modifier catégories'],
            ['name' => 'delete_categories', 'label' => 'Supprimer catégories'],
            ['name' => 'view_categories', 'label' => 'Voir catégories'],

            // Gestion des articles et services
            ['name' => 'create_products', 'label' => 'Créer produits/services'],
            ['name' => 'edit_products', 'label' => 'Modifier produits/services'],
            ['name' => 'delete_products', 'label' => 'Supprimer produits/services'],
            ['name' => 'view_products', 'label' => 'Voir produits/services'],

            // Gestion des étiquettes
            ['name' => 'create_tags', 'label' => 'Créer étiquettes'],
            ['name' => 'edit_tags', 'label' => 'Modifier étiquettes'],
            ['name' => 'delete_tags', 'label' => 'Supprimer étiquettes'],
            ['name' => 'view_tags', 'label' => 'Voir étiquettes'],

            // Gestion des magasins
            ['name' => 'create_stores', 'label' => 'Créer magasins'],
            ['name' => 'edit_stores', 'label' => 'Modifier magasins'],
            ['name' => 'delete_stores', 'label' => 'Supprimer magasins'],
            ['name' => 'view_stores', 'label' => 'Voir magasins'],


            // Gestion des courriers
            ['name' => 'create_mailitems', 'label' => 'Créer courriers'],
            ['name' => 'edit_mailitems', 'label' => 'Modifier courriers'],
            ['name' => 'delete_mailitems', 'label' => 'Supprimer courriers'],
            ['name' => 'view_mailitems', 'label' => 'Voir courriers'],
            ['name' => 'submit_mailitems', 'label' => 'Soumettre courriers'],
            ['name' => 'sign_mailitems', 'label' => 'Signer courriers'],
            ['name' => 'assign_mailitems', 'label' => 'Assigner courriers'],
            ['name' => 'archive_mailitems', 'label' => 'Archiver courriers'],
            ['name' => 'finish_mailitems_treatment', 'label' => 'Terminer traitement courriers'],

            // Gestion des tâches
            ['name' => 'create_tasks', 'label' => 'Créer tâches'],
            ['name' => 'edit_tasks', 'label' => 'Modifier tâches'],
            ['name' => 'delete_tasks', 'label' => 'Supprimer tâches'],
            ['name' => 'view_tasks', 'label' => 'Voir tâches'],
            ['name' => 'assign_tasks', 'label' => 'Assigner tâches'],
            ['name' => 'archive_tasks', 'label' => 'Archiver tâches'],

            // Gestion des plannings
            ['name' => 'create_plannings', 'label' => 'Créer plannings'],
            ['name' => 'edit_plannings', 'label' => 'Modifier plannings'],
            ['name' => 'delete_plannings', 'label' => 'Supprimer plannings'],
            ['name' => 'view_plannings', 'label' => 'Voir plannings'],
            ['name' => 'assign_plannings', 'label' => 'Assigner plannings'],

            // Gestion des notes de service
            ['name' => 'create_service_notes', 'label' => 'Créer notes de service'],
            ['name' => 'edit_service_notes', 'label' => 'Modifier notes de service'],
            ['name' => 'view_service_notes', 'label' => 'Voir notes de service'],
            ['name' => 'cancel_service_notes', 'label' => 'Annuler notes de service'],
            ['name' => 'delete_service_notes', 'label' => 'Supprimer notes de service'],
            ['name' => 'publish_service_notes', 'label' => 'Publier notes de service'],

            // Gestion des annonces
            ['name' => 'create_annonces', 'label' => 'Créer annonces'],
            ['name' => 'edit_annonces', 'label' => 'Modifier annonces'],
            ['name' => 'delete_annonces', 'label' => 'Supprimer annonces'],
            ['name' => 'view_annonces', 'label' => 'Voir annonces'],
            ['name' => 'publish_annonces', 'label' => 'Publier annonces'],
            ['name' => 'cancel_annonces', 'label' => 'Annuler annonces'],

            // Gestion des événements
            ['name' => 'create_events', 'label' => 'Créer événements'],
            ['name' => 'edit_events', 'label' => 'Modifier événements'],
            ['name' => 'delete_events', 'label' => 'Supprimer événements'],
            ['name' => 'view_events', 'label' => 'Voir événements'],
            ['name' => 'publish_events', 'label' => 'Publier événements'],
            ['name' => 'cancel_events', 'label' => 'Annuler événements'],


            //gestion des bannettes
            ['name' => 'create_basket', 'label' => 'Créer bannettes'],
            ['name' => 'edit_basket', 'label' => 'Modifier bannettes'],
            ['name' => 'delete_basket', 'label' => 'Supprimer bannettes'],
            ['name' => 'view_basket', 'label' => 'Voir bannettes'],
            ['name' => 'view_indexed_basket', 'label' => 'Voir bannettes indexées'],
            ['name' => 'view_submitted_basket', 'label' => 'Voir bannettes soumises'],
            ['name' => 'view_assigned_basket', 'label' => 'Voir bannettes affectées'],
            ['name' => 'view_in_progress_basket', 'label' => 'Voir bannettes en cours de traitement'],
            ['name' => 'view_sent_basket', 'label' => 'Voir bannettes envoyées'],
            ['name' => 'view_received_basket', 'label' => 'Voir bannettes reçues'],
            ['name' => 'view_archived_basket', 'label' => 'Voir bannettes archivées'],
            ['name' => 'view_treated_basket', 'label' => 'Voir bannettes traitées'],
            ['name' => 'view_draft_basket', 'label' => 'Voir bannettes brouillon'],
            ['name' => 'view_finalized_basket', 'label' => 'Voir bannettes finalisées'],
            ['name' => 'view_completed_basket', 'label' => 'Voir bannettes complétées'],

            // Tableaux de bord général
            ['name' => 'view_module_mailitems', 'label' => 'Voir module courriers'],
            ['name' => 'view_module_administrative', 'label' => 'Voir module administratif'],
            ['name' => 'view_module_tasks', 'label' => 'Voir module tâches'],
            ['name' => 'view_module_stocks', 'label' => 'Voir module stocks'],
            ['name' => 'view_module_parc', 'label' => 'Voir module parc automobile'],
            ['name' => 'view_module_archive', 'label' => 'Voir module archives'],
            ['name' => 'view_module_invoice', 'label' => 'Voir module factures'],
            ['name' => 'view_module_clients', 'label' => 'Voir module clients'],
            ['name' => 'view_module_contracts', 'label' => 'Voir module contrats'],
            ['name' => 'view_module_purchases', 'label' => 'Voir module achats'],
            ['name' => 'view_module_organigram', 'label' => 'Voir module organigramme'],
            ['name' => 'view_module_employees', 'label' => 'Voir module employés'],
            ['name' => 'view_module_careers', 'label' => 'Voir module carrières'],
            ['name' => 'view_module_absences', 'label' => 'Voir module absences'],
            ['name' => 'view_module_payrolls', 'label' => 'Voir module salaires'],
            ['name' => 'view_module_visitors', 'label' => 'Voir module visiteurs'],
            ['name' => 'view_module_projects', 'label' => 'Voir module projets'],
            ['name' => 'view_module_studies', 'label' => 'Voir module études'],
            ['name' => 'view_module_dao', 'label' => 'Voir module DAO'],
            // Paramétrage
            ['name' => 'setting', 'label' => 'Accéder au paramétrage'],

             //voir bannettes courriers indexé
            ['name' => 'view_indexed_basket', 'label' => 'Voir bannettes indexées'],
            //voir bannette "courriers soumis"
            ['name' => 'view_submitted_basket', 'label' => 'Voir bannettes soumises'],
            //voir bannettes courrier affecter/en attente de traitement
            ['name' => 'view_assigned_basket', 'label' => 'Voir bannettes affectées'],
            //voir bannettes en cours de traitement
            ['name' => 'view_in_progress_basket', 'label' => 'Voir bannettes en cours de traitement'],
            //voir bannettes courriers envoyés
            ['name' => 'view_sent_basket', 'label' => 'Voir bannettes envoyées'],
            //voir bannettes courriers reçus
            ['name' => 'view_received_basket', 'label' => 'Voir bannettes reçues'],
            //voir bannettes courriers archivés
            ['name' => 'view_archived_basket', 'label' => 'Voir bannettes archivées'],
            //voir bannettes courriers traités
            ['name' => 'view_treated_basket', 'label' => 'Voir bannettes traitées'],
            //voir bannettes courriers brouillon
            ['name' => 'view_draft_basket', 'label' => 'Voir bannettes brouillon'],
            //voir bannettes courriers finaliser
            ['name' => 'view_finalized_basket', 'label' => 'Voir bannettes finalisées'],
            //voir bannettes courriers complété
            ['name' => 'view_completed_basket', 'label' => 'Voir bannettes complétées'],

        ];


        try {
            DB::beginTransaction();
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission['name']], 
                    [
                        'label' => $permission['label'],
                        'guard_name' => 'api',
                    ]
                );
            }

            $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api'], ['label' => 'Administrateur']);
           // $roleAssistant = Role::firstOrCreate(['name' => 'assistant', 'guard_name' => 'api'], ['label' => 'Assistant']);

            $roleAdmin->givePermissionTo(Permission::pluck('name')->all());


            $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
            $rolePresident->givePermissionTo([
                'create_employees',
                'edit_employees',
                'delete_employees',
                'view_employees',
                'create_mailitems',
                'edit_mailitems',
                'delete_mailitems',
                'view_mailitems',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'view_tasks',
                'create_stocks',
                'edit_stocks',
                'delete_stocks',

                'create_products',
                'edit_products',
                'delete_products',
                'view_products',

                'create_tags',
                'edit_tags',
                'delete_tags',
                'view_tags',

                'create_stores',
                'edit_stores',
                'delete_stores',
                'view_stores',

                'view_submitted_basket',
                'view_sent_basket',
                'view_received_basket',
                'view_archived_basket',
                'view_treated_basket',
                'view_in_progress_basket',
                'view_draft_basket',
                'view_finalized_basket',
                'view_completed_basket',

                'setting',
            ]);

            $rolePresidentInterim = Role::firstOrCreate(['name' => 'interim-president', 'guard_name' => 'api'], ['label' => 'Président Intérimaire']);

            $rolePresidentInterim->givePermissionTo([
                'create_employees',
                'edit_employees',
                'delete_employees',
                'view_employees',
                'create_mailitems',
                'edit_mailitems',
                'delete_mailitems',
                'view_mailitems',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'view_tasks',
                'create_stocks',
                'edit_stocks',
                'delete_stocks',

                'create_products',
                'edit_products',
                'delete_products',
                'view_products',

                'create_tags',
                'edit_tags',
                'delete_tags',
                'view_tags',

                'create_stores',
                'edit_stores',
                'delete_stores',
                'view_stores',
                
                'view_sent_basket',
                'view_received_basket',
                'view_archived_basket',
                'view_treated_basket',
                'view_in_progress_basket',
                'view_draft_basket',
                'view_finalized_basket',
                'view_completed_basket',
                'setting',
            ]);


            $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);

            $roleEmployeeDirectionAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Direction Assistant']);

            $roleEmployeeDirectionAssistant->givePermissionTo([
                'create_employees',
                'edit_employees',
                'delete_employees',
                'view_employees',
                'create_mailitems',
                'edit_mailitems',
                'delete_mailitems',
                'view_mailitems',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'view_tasks',
                'create_stocks',
                'edit_stocks',
                'delete_stocks',

                'create_products',
                'edit_products',
                'delete_products',
                'view_products',

                'create_tags',
                'edit_tags',
                'delete_tags',
                'view_tags',

                'create_stores',
                'edit_stores',
                'delete_stores',
                'view_stores',

                'view_sent_basket',
                'view_received_basket',
                'view_archived_basket',
                'view_treated_basket',
                'view_in_progress_basket',
                'view_draft_basket',
                'view_finalized_basket',
                'view_completed_basket',
            ]);

             $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
             $roleEmployee->givePermissionTo([
                'create_employees',
                'edit_employees',
                'delete_employees',
                'view_employees',
                'create_mailitems',
                'edit_mailitems',
                'delete_mailitems',
                'view_mailitems',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'view_tasks',
                'create_stocks',
                'edit_stocks',
                'delete_stocks',

                'create_products',
                'edit_products',
                'delete_products',
                'view_products',

                'create_tags',
                'edit_tags',
                'delete_tags',
                'view_tags',

                'create_stores',
                'edit_stores',
                'delete_stores',
                'view_stores',

                'view_sent_basket',
                'view_received_basket',
                'view_treated_basket',
                'view_in_progress_basket',
                'view_draft_basket',
                'view_finalized_basket',
                'view_completed_basket',
            ]);

            Log::info('Rôles et permissions chargés avec succès');
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Erreur lors du chargement des rôles et permissions : ' . $e->getMessage());
        }
    }
}
