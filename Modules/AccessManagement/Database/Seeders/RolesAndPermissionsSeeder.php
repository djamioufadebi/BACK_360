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
        // Réinitialiser le cache des permissions Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Liste complète des permissions (name, label)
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
            //voir tous les magasins
            ['name' => 'view_all_stores', 'label' => 'Voir tous les magasins'],

            //demande de sortie
            ['name' => 'create_outgoing_requests', 'label' => 'Créer demande de sortie'],
            ['name' => 'edit_outgoing_requests', 'label' => 'Modifier demande de sortie'],
            ['name' => 'delete_outgoing_requests', 'label' => 'Supprimer demande de sortie'],
            ['name' => 'view_outgoing_requests', 'label' => 'Voir demande de sortie'],
            ['name' => 'view_all_outgoing_requests', 'label' => 'Voir toutes les demandes de sortie'],
            //Permission pour afficher les demandes faites dans le/les magasin auxquels l'employé a été affecté
            ['name' => 'view_outgoing_requests_by_store', 'label' => 'Voir demande de sortie des magasins affectés'],
            ['name' => 'archive_outgoing_requests', 'label' => 'Archiver demande de sortie'],

            //initialisation des demandes de sortie
            ['name' => 'initialize_outgoing_requests', 'label' => 'Initialiser une demande de sortie'],

            // Gestion des courriers
            ['name' => 'create_mailitems', 'label' => 'Créer courriers'],
            //Créer sortant
            ['name' => 'create_outgoing_mailitems', 'label' => 'Créer courrier sortant'],
            //Créer entrant
            ['name' => 'create_incoming_mailitems', 'label' => 'Créer courrier entrant'],
            ['name' => 'edit_mailitems', 'label' => 'Modifier courriers'],
            ['name' => 'delete_mailitems', 'label' => 'Supprimer courriers'],
            ['name' => 'view_mailitems', 'label' => 'Voir courriers'],
            ['name' => 'submit_mailitems', 'label' => 'Soumettre courriers'],
            ['name' => 'sign_mailitems', 'label' => 'Signer courriers'],
            ['name' => 'assign_mailitems', 'label' => 'Assigner courriers'],
            ['name' => 'archive_mailitems', 'label' => 'Archiver courriers'],
            ['name' => 'finish_mailitems_treatment', 'label' => 'Terminer traitement courriers'],
            //view_all_mailitems
            ['name' => 'view_all_mailitems', 'label' => 'Voir tous les courriers'],
            //view_all_sent_mailitems
            ['name' => 'view_all_sent_mailitems', 'label' => 'Voir tous les courriers envoyés'],
            //view_all_in_progress_mailitems
            ['name' => 'view_all_in_progress_mailitems', 'label' => 'Voir tous les courriers en cours de traitement'],
            //view_all_finalised_mailitems
            ['name' => 'view_all_finalised_mailitems', 'label' => 'Voir tous les courriers finalisés'],
            //view_all_returned_mailitems
            ['name' => 'view_all_returned_mailitems', 'label' => 'Voir tous les courriers retournés'],
            //view_all_completed_mailitems
            ['name' => 'view_all_completed_mailitems', 'label' => 'Voir tous les courriers terminés'],

            // Gestion des tâches
            ['name' => 'create_tasks', 'label' => 'Créer tâches'],
            ['name' => 'edit_tasks', 'label' => 'Modifier tâches'],
            ['name' => 'delete_tasks', 'label' => 'Supprimer tâches'],
            ['name' => 'view_tasks', 'label' => 'Voir tâches'],
            ['name' => 'assign_tasks', 'label' => 'Assigner tâches'],
            ['name' => 'archive_tasks', 'label' => 'Archiver tâches'],
            //voir tous les tâches
            ['name' => 'view_all_tasks', 'label' => 'Voir tous les tâches'],
            //voir les plannings de mon departement
            ['name' => 'view_entity_plannings', 'label' => 'Voir plannings de mon departement'],

            // Gestion des plannings
            ['name' => 'create_plannings', 'label' => 'Créer plannings'],
            ['name' => 'edit_plannings', 'label' => 'Modifier plannings'],
            ['name' => 'delete_plannings', 'label' => 'Supprimer plannings'],
            ['name' => 'view_plannings', 'label' => 'Voir plannings'],
            ['name' => 'assign_plannings', 'label' => 'Assigner plannings'],
            //voir tous les plannings
            ['name' => 'view_all_plannings', 'label' => 'Voir tous les plannings'],

            // Gestion des notes de service
            ['name' => 'create_service_notes', 'label' => 'Créer notes de service'],
            ['name' => 'edit_service_notes', 'label' => 'Modifier notes de service'],
            ['name' => 'view_service_notes', 'label' => 'Voir notes de service'],
            ['name' => 'cancel_service_notes', 'label' => 'Annuler notes de service'],
            ['name' => 'delete_service_notes', 'label' => 'Supprimer notes de service'],
            ['name' => 'publish_service_notes', 'label' => 'Publier notes de service'],
            //voir toutes les notes de services
            ['name' => 'view_all_service_notes', 'label' => 'Voir toutes les notes de service'],

            // Gestion des annonces
            ['name' => 'create_annonces', 'label' => 'Créer annonces'],
            ['name' => 'edit_annonces', 'label' => 'Modifier annonces'],
            ['name' => 'delete_annonces', 'label' => 'Supprimer annonces'],
            ['name' => 'view_annonces', 'label' => 'Voir annonces'],
            ['name' => 'publish_annonces', 'label' => 'Publier annonces'],
            ['name' => 'cancel_annonces', 'label' => 'Annuler annonces'],
            //voir tous les annonces
            ['name' => 'view_all_annonces', 'label' => 'voir tous les annonces'],

            // Gestion des événements
            ['name' => 'create_events', 'label' => 'Créer événements'],
            ['name' => 'edit_events', 'label' => 'Modifier événements'],
            ['name' => 'delete_events', 'label' => 'Supprimer événements'],
            ['name' => 'view_events', 'label' => 'Voir événements'],
            ['name' => 'publish_events', 'label' => 'Publier événements'],
            ['name' => 'cancel_events', 'label' => 'Annuler événements'],
            //voir tous les évènements
            ['name' => 'view_all_events', 'label' => 'voir tous les évènements'],
            //voir évènements privés de l'entité
            ['name' => 'view_private_entity_events', 'label' => 'voir évènements privés de l\'entité'],

            //Endpoints rapport d'évènement
            //voir liste de rapports
            ['name' => 'view_event_report', 'label' => 'voir rapports d\'événements'],
            ['name' => 'create_event_report', 'label' => 'créer rapports d\'événements'],
            ['name' => 'edit_event_report', 'label' => 'modifier rapports d\'événements'],
            ['name' => 'delete_event_report', 'label' => 'supprimer rapports d\'événements'],
            ['name' => 'export_event_report', 'label' => 'exporter rapports d\'événements'],
            ['name' => 'approve_event_report', 'label' => 'approuver rapports d\'événements'],

            // gestion des bannettes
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

            //voir les bannettes Départ indexées
            ['name' => 'view_outgoing_indexed_basket', 'label' => 'Voir bannettes départ indexées'],

            ['name' => 'view_incoming_indexed_basket', 'label' => 'Voir bannettes arrivées indexées'],
            //

            // Tableaux de bord
            ['name' => 'view_module_mailitems', 'label' => 'Voir module courriers'],
            ['name' => 'view_module_administrative', 'label' => 'Voir module communication interne'],
            ['name' => 'view_module_tasks', 'label' => 'Voir module tâches'],
            ['name' => 'view_module_stocks', 'label' => 'Voir module stocks'],
            ['name' => 'view_module_parc', 'label' => 'Voir module parc et équipements'],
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

            //absences
            ['name' => 'create_absences', 'label' => 'Créer absences'],
            ['name' => 'edit_absences', 'label' => 'Modifier absences'],
            ['name' => 'delete_absences', 'label' => 'Supprimer absences'],
            ['name' => 'view_absences', 'label' => 'Voir absences'],
            ['name' => 'approve_absences', 'label' => 'Approuver absences'],
            ['name' => 'reject_absences', 'label' => 'Refuser absences'],
            ['name' => 'cancel_absences', 'label' => 'Annuler absences'],
            //valider hr
            ['name' => 'approve_hr_absences', 'label' => 'Approuver absences HR'],
            //valider manager
            ['name' => 'approve_manager_absences', 'label' => 'Approuver absences manager'],
            //view_entity_absences
            ['name' => 'view_entity_absences', 'label' => 'Voir les absences de l\'entité'],


            //permissions test
            ['name' => 'permission_test', 'label' => 'Permission test'],

            // Paramétrage
            ['name' => 'setting', 'label' => 'Accéder au paramétrage'],

            // Gestion du portefeuille client
            // ['name' => 'view wallets', 'label' => 'Voir les portefeuilles'],
            // ['name' => 'edit wallets', 'label' => 'Modifier les portefeuilles'],

            // Gestion des tickets
            ['name' => 'create_tickets', 'label' => 'Créer des tickets'],
            ['name' => 'edit_tickets', 'label' => 'Modifier des tickets'],
            ['name' => 'delete_tickets', 'label' => 'Supprimer des tickets'],
            ['name' => 'treat_tickets', 'label' => 'Traiter les tickets'],
            ['name' => 'view_tickets', 'label' => 'Voir les tickets'],

            // Gestion des promotions
            ['name' => 'create_promotions', 'label' => 'Créer des promotions'],
            ['name' => 'edit_promotions', 'label' => 'Modifier des promotions'],
            ['name' => 'delete_promotions', 'label' => 'Supprimer des promotions'],
            ['name' => 'view_promotions', 'label' => 'Voir promotions'],

            // Gestion des rendez-vous
            ['name' => 'create_appointments', 'label' => 'Créer rendez-vous'],
            ['name' => 'edit_appointments', 'label' => 'Modifier rendez-vous'],
            ['name' => 'delete_appointments', 'label' => 'Supprimer rendez-vous'],
            ['name' => 'view_appointments', 'label' => 'Voir rendez-vous'],

            // Gestion des prospections
            ['name' => 'edit_prospections', 'label' => 'Editer fiche de prospection'],
            ['name' => 'view_prospections', 'label' => 'Voir fiche de prospection'],
            ['name' => 'update_prospections', 'label' => 'Mettre à jour fiche de prospection'],
            ['name' => 'publish_prospections', 'label' => 'Publier fiche de prospection'],
            ['name' => 'delete_prospections', 'label' => 'Supprimer fiche de prospection'],

            // Gestion des bannières
            ['name' => 'edit_banners', 'label' => 'Editer bannière'],
            ['name' => 'view_banners', 'label' => 'Voir bannière'],
            ['name' => 'update_banners', 'label' => 'Mettre à jour bannière'],
            ['name' => 'delete_banners', 'label' => 'Supprimer bannière'],

            // Gestion des témoignages
            ['name' => 'edit_testimonials', 'label' => 'Editer témoignage'],
            ['name' => 'view_testimonials', 'label' => 'Voir témoignage'],
            ['name' => 'update_testimonials', 'label' => 'Mettre à jour témoignage'],
            ['name' => 'delete_testimonials', 'label' => 'Supprimer témoignage'],

            // Gestion des contenus
            ['name' => 'edit_contents', 'label' => 'Editer contenu'],
            ['name' => 'view_contents', 'label' => 'Voir contenu'],
            ['name' => 'update_contents', 'label' => 'Mettre à jour contenu'],
            ['name' => 'delete_contents', 'label' => 'Supprimer contenu'],

            // crud segments clients
            ['name' => 'create_segments_client', 'label' => 'Créer segment client'],
            ['name' => 'edit_segments_client', 'label' => 'Modifier segment client'],
            ['name' => 'delete_segments_client', 'label' => 'Supprimer segment client'],
            ['name' => 'view_segments_client', 'label' => 'Voir segment client'],

            // crud message
            ['name' => 'create_messages', 'label' => 'Créer message'],
            ['name' => 'edit_messages', 'label' => 'Modifier message'],
            ['name' => 'delete_messages', 'label' => 'Supprimer message'],
            ['name' => 'view_messages', 'label' => 'Voir message'],
            ['name' => 'publish_messages', 'label' => 'Publier message'],

            //voir le bouton choisir chauffeur
            ['name' => 'view_input_driver', 'label' => 'Voir le bouton choisir chauffeur'],

            //creer type équipement
            ['name' => 'create_type_equipment', 'label' => 'Créer type équipement'],
            ['name' => 'edit_type_equipment', 'label' => 'Modifier type équipement'],
            ['name' => 'delete_type_equipment', 'label' => 'Supprimer type équipement'],
            ['name' => 'view_type_equipment', 'label' => 'Voir type équipement'],

            // voir l'équipement
            ['name' => 'view_equipment', 'label' => 'Voir l\'équipement'],
            ['name' => 'edit_equipment', 'label' => 'Modifier l\'équipement'],
            ['name' => 'delete_equipment', 'label' => 'Supprimer l\'équipement'],
            ['name' => 'create_equipment', 'label' => 'Créer l\'équipement'],

            // voir le site
            ['name' => 'view_site', 'label' => 'Voir le site'],
            ['name' => 'edit_site', 'label' => 'Modifier le site'],
            ['name' => 'delete_site', 'label' => 'Supprimer le site'],
            ['name' => 'create_site', 'label' => 'Créer le site'],

            //faire le mouvement
            ['name' => 'make_movement', 'label' => 'Faire un mouvement'],
            ['name' => 'view_movements', 'label' => 'Voir les mouvements'],
            ['name' => 'edit_movements', 'label' => 'Modifier les mouvements'],
            ['name' => 'delete_movements', 'label' => 'Supprimer les mouvements'],

            //gerer pôles
            ['name' => 'manage_pole', 'label' => 'Gérer pôle'],

            //gerer direction
            ['name' => 'manage_direction', 'label' => 'Gérer direction'],

            //gerer visiteurs
            ['name' => 'manage_visitors', 'label' => 'Gérer visiteurs'],
            //les permissions de visiteurs
            ['name' => 'create_visitors', 'label' => 'Créer visiteurs'],
            ['name' => 'edit_visitors', 'label' => 'Modifier visiteurs'],
            ['name' => 'delete_visitors', 'label' => 'Supprimer visiteurs'],
            ['name' => 'view_visitors', 'label' => 'Voir visiteurs'],
            //les permissions de visites
            ['name' => 'create_visits', 'label' => 'Créer visites'],
            ['name' => 'edit_visits', 'label' => 'Modifier visites'],
            ['name' => 'delete_visits', 'label' => 'Supprimer visites'],
            ['name' => 'view_visits', 'label' => 'Voir visites'],
            //view_entity_visits
            ['name' => 'view_entity_visits', 'label' => 'Voir les visites de l\'entité'],
            //voir toutes les visites
            ['name' => 'view_all_visits', 'label' => 'Voir toutes les visites'],

            //les permissions de badges
            ['name' => 'create_badges', 'label' => 'Créer badges'],
            ['name' => 'edit_badges', 'label' => 'Modifier badges'],
            ['name' => 'delete_badges', 'label' => 'Supprimer badges'],
            ['name' => 'view_badges', 'label' => 'Voir badges'],
            //les permissions de zones d'acces
            ['name' => 'create_access_zones', 'label' => 'Créer zones d\'acces'],
            ['name' => 'edit_access_zones', 'label' => 'Modifier zones d\'acces'],
            ['name' => 'delete_access_zones', 'label' => 'Supprimer zones d\'acces'],
            ['name' => 'view_access_zones', 'label' => 'Voir zones d\'acces'],
            //les permissions de logs d'acces
            ['name' => 'create_access_logs', 'label' => 'Créer logs d\'acces'],
            ['name' => 'edit_access_logs', 'label' => 'Modifier logs d\'acces'],
            ['name' => 'delete_access_logs', 'label' => 'Supprimer logs d\'acces'],
            ['name' => 'view_access_logs', 'label' => 'Voir logs d\'acces'],

        ];

        try {
            DB::beginTransaction();

            // 1) Créer / mettre à jour les permissions
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission['name']],
                    ['label' => $permission['label'], 'guard_name' => 'api']
                );
            }

            // Recuperer toutes les permissions existantes (noms)
            $allPermissionNames = Permission::where('guard_name', 'api')->pluck('name')->toArray();

            // 2) Créer / mettre à jour les rôles puis assigner / synchroniser les permissions
            // ADMIN: tous les droits
            $roleAdmin = Role::updateOrCreate(
                ['name' => 'admin', 'guard_name' => 'api'],
                ['label' => 'Administrateur']
            );
            // donner toutes les permissions disponibles au rôle admin
            $roleAdmin->syncPermissions($allPermissionNames);

            // PRESIDENT
            $rolePresident = Role::updateOrCreate(
                ['name' => 'president', 'guard_name' => 'api'],
                ['label' => 'Président']
            );
             // donner toutes les permissions disponibles au rôle président
            $rolePresident->syncPermissions($allPermissionNames);
            $rolePresident->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_submitted_basket','view_sent_basket','view_received_basket','view_archived_basket',
                'view_treated_basket','view_in_progress_basket','view_draft_basket','view_finalized_basket',
                'view_completed_basket','setting', 'assign_mailitems',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_purchases', 'view_module_organigram',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies', 'view_module_dao',
                'create_absences','edit_absences','delete_absences','view_absences',
                'approve_hr_absences','approve_manager_absences','reject_absences','cancel_absences',
                'view_entity_plannings', 'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_all_stores',
                'view_all_outgoing_requests'
            ]);

            // // DIRECTION ASSISTANT
            $roleDirectionAssistant = Role::updateOrCreate(
                ['name' => 'direction-assistant', 'guard_name' => 'api'],
                ['label' => 'Direction Assistant']
            );
            $roleDirectionAssistant->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_sent_basket','view_received_basket','view_archived_basket','view_treated_basket',
                'view_in_progress_basket','view_draft_basket','view_finalized_basket','view_completed_basket',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies',
                'view_module_dao',
                'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_outgoing_requests_by_store'

            ]);


            $roleResponsablePRSI = Role::updateOrCreate(
                ['name' => 'responsable-prsi', 'guard_name' => 'api'],
                ['label' => 'Responsable PRSI']
            );
            $roleResponsablePRSI->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_sent_basket','view_received_basket','view_archived_basket','view_treated_basket',
                'view_in_progress_basket','view_draft_basket','view_finalized_basket','view_completed_basket',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies',
                'view_module_dao',
                'view_entity_plannings', 'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_outgoing_requests_by_store'

            ]);

            $ResponsablePPFP = Role::updateOrCreate(
                ['name' => 'responsable-ppfp', 'guard_name' => 'api'],
                ['label' => 'Responsable PPFP']
            );
            $ResponsablePPFP->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_sent_basket','view_received_basket','view_archived_basket','view_treated_basket',
                'view_in_progress_basket','view_draft_basket','view_finalized_basket','view_completed_basket',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies',
                'view_module_dao',
                'view_entity_plannings', 'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_outgoing_requests_by_store'

            ]);

            $roleResponsablePEI = Role::updateOrCreate(
                ['name' => 'responsable-pei', 'guard_name' => 'api'],
                ['label' => 'Responsable PEI']
            );
            $roleResponsablePEI->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_sent_basket','view_received_basket','view_archived_basket','view_treated_basket',
                'view_in_progress_basket','view_draft_basket','view_finalized_basket','view_completed_basket',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies',
                'view_module_dao',
                'view_entity_plannings', 'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_outgoing_requests_by_store'

            ]);


            $roleResponsablePMSO = Role::updateOrCreate(
                ['name' => 'responsable-pmso', 'guard_name' => 'api'],
                ['label' => 'Responsable PMSO']
            );
            $roleResponsablePMSO->syncPermissions([
                'create_employees','edit_employees','delete_employees','view_employees',
                'create_mailitems','edit_mailitems','delete_mailitems','view_mailitems',
                'create_tasks','edit_tasks','delete_tasks','view_tasks',
                'create_products','edit_products','delete_products','view_products',
                'create_tags','edit_tags','delete_tags','view_tags',
                'create_stores','edit_stores','delete_stores','view_stores',
                'view_sent_basket','view_received_basket','view_archived_basket','view_treated_basket',
                'view_in_progress_basket','view_draft_basket','view_finalized_basket','view_completed_basket',
                'view_module_mailitems', 'view_module_administrative', 'view_module_tasks',
                'view_module_stocks', 'view_module_parc',
                'view_module_archive', 'view_module_invoice',
                'view_module_clients', 'view_module_contracts',
                'view_module_employees', 'view_module_careers',
                'view_module_absences', 'view_module_payrolls',
                'view_module_visitors', 'view_module_projects',
                'view_module_studies',
                'view_module_dao',
                'view_entity_plannings', 'create_plannings', 'edit_plannings', 'delete_plannings', 'view_plannings',
                'assign_plannings', 'view_all_plannings', 'view_module_tasks', 'view_outgoing_requests_by_store'

            ]);


            Log::info('Rôles et permissions chargés/mis à jour avec succès');
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Erreur lors du chargement des rôles et permissions : ' . $e->getMessage());
            // relancer pour que l'erreur soit visible à l'exécution si tu veux
            throw $e;
        }
    }
}
