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
            ['name' => 'create_users', 'label' => 'Créer des utilisateurs'],
            ['name' => 'edit_users', 'label' => 'Modifier des utilisateurs'],
            ['name' => 'delete_users', 'label' => 'Supprimer des utilisateurs'],
            ['name' => 'view_users', 'label' => 'Voir les utilisateurs'],

            // Gestion des rôles
            ['name' => 'create_roles', 'label' => 'Créer des rôles'],
            ['name' => 'edit_roles', 'label' => 'Modifier des rôles'],
            ['name' => 'delete_roles', 'label' => 'Supprimer des rôles'],
            ['name' => 'view_roles', 'label' => 'Voir les rôles'],

            // Gestion des permissions
            ['name' => 'create_permissions', 'label' => 'Créer des permissions'],
            ['name' => 'edit_permissions', 'label' => 'Modifier des permissions'],
            ['name' => 'delete_permissions', 'label' => 'Supprimer des permissions'],
            ['name' => 'view_permissions', 'label' => 'Voir les permissions'],

            // Gestion des employés
            ['name' => 'create_employees', 'label' => 'Créer des employés'],
            ['name' => 'edit_employees', 'label' => 'Modifier des employés'],
            ['name' => 'delete_employees', 'label' => 'Supprimer des employés'],
            ['name' => 'view_employees', 'label' => 'Voir les employés'],

            // Gestion des clients
            ['name' => 'create_clients', 'label' => 'Créer des clients'],
            ['name' => 'edit_clients', 'label' => 'Modifier des clients'],
            ['name' => 'delete_clients', 'label' => 'Supprimer des clients'],
            ['name' => 'view_clients', 'label' => 'Voir les clients'],
            ['name' => 'send_notification_clients', 'label' => 'Envoyer des notifications aux clients'],

            // Génération des documents
            ['name' => 'generate_proforma', 'label' => 'Générer un devis proforma'],
            ['name' => 'generate_bl', 'label' => 'Générer un bon de livraison'],
            ['name' => 'generate_invoice', 'label' => 'Générer une facture'],
            ['name' => 'normalize_invoice', 'label' => 'Normaliser une facture'],
            ['name' => 'generate_invoice_credit_note', 'label' => 'Générer une note de crédit'],

            // Gestion des catégories
            ['name' => 'create_categories', 'label' => 'Créer des catégories'],
            ['name' => 'edit_categories', 'label' => 'Modifier des catégories'],
            ['name' => 'delete_categories', 'label' => 'Supprimer des catégories'],
            ['name' => 'view_categories', 'label' => 'Voir les catégories'],

            // Gestion des articles et services
            ['name' => 'create_products', 'label' => 'Créer des produits/services'],
            ['name' => 'edit_products', 'label' => 'Modifier des produits/services'],
            ['name' => 'delete_products', 'label' => 'Supprimer des produits/services'],
            ['name' => 'view_products', 'label' => 'Voir les produits/services'],

            // Gestion des étiquettes
            ['name' => 'create_tags', 'label' => 'Créer des étiquettes'],
            ['name' => 'edit_tags', 'label' => 'Modifier des étiquettes'],
            ['name' => 'delete_tags', 'label' => 'Supprimer des étiquettes'],
            ['name' => 'view_tags', 'label' => 'Voir les étiquettes'],

            // Gestion des magasins
            ['name' => 'create_stores', 'label' => 'Créer des magasins'],
            ['name' => 'edit_stores', 'label' => 'Modifier des magasins'],
            ['name' => 'delete_stores', 'label' => 'Supprimer des magasins'],
            ['name' => 'view_stores', 'label' => 'Voir les magasins'],

            // Gestion des commandes
            ['name' => 'create_orders', 'label' => 'Créer des commandes'],
            ['name' => 'edit_orders', 'label' => 'Modifier des commandes'],
            ['name' => 'view_orders', 'label' => 'Voir les commandes'],
            ['name' => 'delete_orders', 'label' => 'Supprimer des commandes'],
            ['name' => 'save_orders', 'label' => 'Sauvegarder des commandes'],
            ['name' => 'close_orders', 'label' => 'Clôturer des commandes'],
            ['name' => 'caracteristic_orders', 'label' => 'Définir les caractéristiques des commandes'],

            // Gestion des tickets
            ['name' => 'create_tickets', 'label' => 'Créer des tickets'],
            ['name' => 'edit_tickets', 'label' => 'Modifier des tickets'],
            ['name' => 'delete_tickets', 'label' => 'Supprimer des tickets'],
            ['name' => 'treat_tickets', 'label' => 'Traiter des tickets'],
            ['name' => 'view_tickets', 'label' => 'Voir les tickets'],

            // Évaluation des employés
            ['name' => 'evaluate_employees', 'label' => 'Évaluer les employés'],

            // Gestion des courriers
            ['name' => 'create_mailitems', 'label' => 'Créer des courriers'],
            ['name' => 'edit_mailitems', 'label' => 'Modifier des courriers'],
            ['name' => 'delete_mailitems', 'label' => 'Supprimer des courriers'],
            ['name' => 'view_mailitems', 'label' => 'Voir les courriers'],
            ['name' => 'submit_mailitems', 'label' => 'Soumettre des courriers'],
            ['name' => 'sign_mailitems', 'label' => 'Signer des courriers'],
            ['name' => 'assign_mailitems', 'label' => 'Assigner des courriers'],
            ['name' => 'archive_mailitems', 'label' => 'Archiver des courriers'],

            // Gestion des tâches
            ['name' => 'create_tasks', 'label' => 'Créer des tâches'],
            ['name' => 'edit_tasks', 'label' => 'Modifier des tâches'],
            ['name' => 'delete_tasks', 'label' => 'Supprimer des tâches'],
            ['name' => 'view_tasks', 'label' => 'Voir les tâches'],
            ['name' => 'assign_tasks', 'label' => 'Assigner des tâches'],
            ['name' => 'archive_tasks', 'label' => 'Archiver des tâches'],

            // Gestion des plannings
            ['name' => 'create_plannings', 'label' => 'Créer des plannings'],
            ['name' => 'edit_plannings', 'label' => 'Modifier des plannings'],
            ['name' => 'delete_plannings', 'label' => 'Supprimer des plannings'],
            ['name' => 'view_plannings', 'label' => 'Voir les plannings'],
            ['name' => 'assign_plannings', 'label' => 'Assigner des plannings'],

            // Gestion des notes de service
            ['name' => 'create_service_notes', 'label' => 'Créer des notes de service'],
            ['name' => 'edit_service_notes', 'label' => 'Modifier des notes de service'],
            ['name' => 'view_service_notes', 'label' => 'Voir les notes de service'],
            ['name' => 'cancel_service_notes', 'label' => 'Annuler des notes de service'],
            ['name' => 'delete_service_notes', 'label' => 'Supprimer des notes de service'],
            ['name' => 'publish_service_notes', 'label' => 'Publier des notes de service'],

            // Gestion des annonces
            ['name' => 'create_annonces', 'label' => 'Créer des annonces'],
            ['name' => 'edit_annonces', 'label' => 'Modifier des annonces'],
            ['name' => 'delete_annonces', 'label' => 'Supprimer des annonces'],
            ['name' => 'view_annonces', 'label' => 'Voir les annonces'],
            ['name' => 'publish_annonces', 'label' => 'Publier des annonces'],
            ['name' => 'cancel_annonces', 'label' => 'Annuler des annonces'],

            // Gestion des événements
            ['name' => 'create_events', 'label' => 'Créer des événements'],
            ['name' => 'edit_events', 'label' => 'Modifier des événements'],
            ['name' => 'delete_events', 'label' => 'Supprimer des événements'],
            ['name' => 'view_events', 'label' => 'Voir les événements'],
            ['name' => 'publish_events', 'label' => 'Publier des événements'],
            ['name' => 'cancel_events', 'label' => 'Annuler des événements'],

            // Tableaux de bord
            ['name' => 'view_dashboard_mailitems', 'label' => 'Voir le tableau de bord des courriers'],
            ['name' => 'view_dashboard_administrative', 'label' => 'Voir le tableau de bord administratif'],
            ['name' => 'view_dashboard_tasks', 'label' => 'Voir le tableau de bord des tâches'],
            ['name' => 'view_dashboard_stocks', 'label' => 'Voir le tableau de bord des stocks'],
            ['name' => 'view_dashboard_parc', 'label' => 'Voir le tableau de bord du parc automobile'],
            ['name' => 'view_dashboard_archive', 'label' => 'Voir le tableau de bord des archives'],
            ['name' => 'view_dashboard_invoice', 'label' => 'Voir le tableau de bord des factures'],
            ['name' => 'view_dashboard_clients', 'label' => 'Voir le tableau de bord des clients'],
            ['name' => 'view_dashboard_contracts', 'label' => 'Voir le tableau de bord des contrats'],
            ['name' => 'view_dashboard_purchases', 'label' => 'Voir le tableau de bord des achats'],
            ['name' => 'view_dashboard_organigram', 'label' => 'Voir le tableau de bord de l’organigramme'],
            ['name' => 'view_dashboard_employees', 'label' => 'Voir le tableau de bord des employés'],
            ['name' => 'view_dashboard_careers', 'label' => 'Voir le tableau de bord des carrières'],
            ['name' => 'view_dashboard_absences', 'label' => 'Voir le tableau de bord des absences'],
            ['name' => 'view_dashboard_payrolls', 'label' => 'Voir le tableau de bord des salaires'],
            ['name' => 'view_dashboard_visitors', 'label' => 'Voir le tableau de bord des visiteurs'],
            ['name' => 'view_dashboard_projects', 'label' => 'Voir le tableau de bord des projets'],
            ['name' => 'view_dashboard_studies', 'label' => 'Voir le tableau de bord des études'],
            ['name' => 'view_dashboard_dao', 'label' => 'Voir le tableau de bord DAO'],

            // Paramétrage
            ['name' => 'setting', 'label' => 'Accéder au paramétrage'],

            ['name' => 'admin', 'label' => 'admin'],
            ['name' => 'manager', 'label' => 'manager'],
            ['name' => 'employee', 'label' => 'employee'],
            ['name' => 'direction-assistant', 'label' => 'direction-assistant'],
            ['name' => 'interim-president', 'label' => 'interim-president'],
            ['name' => 'president', 'label' => 'president'],


            
        ];



        try {
            DB::beginTransaction();
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission['name'], 'label' => $permission['label'], 'guard_name' => 'api']);
            }


            $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api'], ['label' => 'Administrateur']);

            $roleAdmin->givePermissionTo(Permission::pluck('name')->all());

            Log::info('Rôles et permissions chargés avec succès');
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Erreur lors du chargement des rôles et permissions : ' . $e->getMessage());
        }
    }
}
