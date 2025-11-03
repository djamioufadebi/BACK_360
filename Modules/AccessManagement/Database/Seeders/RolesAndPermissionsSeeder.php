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
            ['name' => 'create users'],
            ['name' => 'edit users'],
            ['name' => 'delete users'],
            ['name' => 'view users'],

            // Gestion des rôles
            ['name' => 'create roles'],
            ['name' => 'edit roles'],
            ['name' => 'delete roles'],
            ['name' => 'view roles'],

            // Gestion des permissions
            ['name' => 'create permissions'],
            ['name' => 'edit permissions'],
            ['name' => 'delete permissions'],
            ['name' => 'view permissions'],

            // Gestion des employés
            ['name' => 'create employees'],
            ['name' => 'edit employees'],
            ['name' => 'delete employees'],
            ['name' => 'view employees'],

            // Gestion des clients
            ['name' => 'create clients'],
            ['name' => 'edit clients'],
            ['name' => 'delete clients'],
            ['name' => 'view clients'],
            ['name' => 'send notification clients'],


            // Génération des diverses sortes de documents
            ['name' => 'generate proforma'],
            ['name' => 'generate bl'],
            ['name' => 'generate invoice'],
            ['name' => 'normalize invoice'],
            ['name' => 'generate invoice credit note'],

            // Gestion des catégories
            ['name' => 'create categories'],
            ['name' => 'edit categories'],
            ['name' => 'delete categories'],
            ['name' => 'view categories'],

            // Gestion des articles et services
            ['name' => 'create products'],
            ['name' => 'edit products'],
            ['name' => 'delete products'],
            ['name' => 'view products'],

            // Gestion des étiquettes
            ['name' => 'create tags'],
            ['name' => 'edit tags'],
            ['name' => 'delete tags'],
            ['name' => 'view tags'],

            // Gestion des magasins
            ['name' => 'create stores'],
            ['name' => 'edit stores'],
            ['name' => 'delete stores'],
            ['name' => 'view stores'],

            // Gestion des commandes et sauvegarde
            ['name' => 'create orders'],
            ['name' => 'edit orders'],
            ['name' => 'view orders'],
            ['name' => 'delete orders'],
            ['name' => 'save orders'],
            ['name' => 'close orders'],
            ['name' => 'caracteristic orders'],

            // Gestion du portefeuille client
            ['name' => 'view wallets'],
            ['name' => 'edit wallets'],

            // Gestion des tickets
            ['name' => 'create tickets'],
            ['name' => 'edit tickets'],
            ['name' => 'delete tickets'],
            ['name' => 'treat tickets'],
            ['name' => 'view tickets'],

            // Evaluation des employés
            ['name' => 'evaluate employees'],

            // Gestion des courriers
            ['name' => 'create mailitems'],
            ['name' => 'edit mailitems'],
            ['name' => 'delete mailitems'],
            ['name' => 'view mailitems'],
            ['name' => 'submit mailitems'],
            ['name' => 'sign mailitems'],
            ['name' => 'assign mailitems'],
            ['name' => 'archive mailitems'],

            // Gestion des tâches
            ['name' => 'create tasks'],
            ['name' => 'edit tasks'],
            ['name' => 'delete tasks'],
            ['name' => 'view tasks'],
            ['name' => 'assign tasks'],
            ['name' => 'archive tasks'],

            // Gestion des plannings
            ['name' => 'create plannings'],
            ['name' => 'edit plannings'],
            ['name' => 'delete plannings'],
            ['name' => 'view plannings'],
            ['name' => 'assign plannings'],

            // Gestion des notes de service
            ['name' => 'create service notes'],
            ['name' => 'edit service notes'],
            ['name' => 'view service notes'],
            ['name' => 'cancel service notes'],
            ['name' => 'delete service notes'],
            ['name' => 'publish service notes'],

             // Gestion des annonces
            ['name' => 'create annonces'],
            ['name' => 'edit annonces'],
            ['name' => 'delete annonces'],
            ['name' => 'view annonces'],
            ['name' => 'publish annonces'],
            ['name' => 'cancel annonces'],

             // Gestion des events
            ['name' => 'create events'],
            ['name' => 'edit events'],
            ['name' => 'delete events'],
            ['name' => 'view events'],
            ['name' => 'publish events'],
            ['name' => 'cancel events'],

            // Pour les vues du tableau de bord principal
            ['name' => 'view dashboard mailitems'],
            ['name' => 'view dashboard administrative'],
            ['name' => 'view dashboard tasks'],
            ['name' => 'view dashboard stocks'],
            ['name' => 'view dashboard parc'],
            ['name' => 'view dashboard archive'],
            ['name' => 'view dashboard invoice'],
            ['name' => 'view dashboard clients'],
            ['name' => 'view dashboard contracts'],
            ['name' => 'view dashboard purchases'],
            ['name' => 'view dashboard organigram'],
            ['name' => 'view dashboard employees'],
            ['name' => 'view dashboard careers'],
            ['name' => 'view dashboard absences'],
            ['name' => 'view dashboard payrolls'],
            ['name' => 'view dashboard visitors'],
            ['name' => 'view dashboard projects'],
            ['name' => 'view dashboard studies'],
            ['name' => 'view dashboard dao'],
          

            // Paramétrage
            ['name' => 'setting'],

        ];

        try {
            DB::beginTransaction();
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission['name'], 'guard_name' => 'api']);
            }

         
            // // RH
            // $roleHR = Role::firstOrCreate(['label' => 'Ressources Humaines', 'name' => 'human-resource', 'guard_name' => 'api']);
            // $roleHR->givePermissionTo([
            //     'create employees',
            //     'edit employees',
            //     'delete employees',
            //     'view employees',
            //     'evaluate employees',
            //     'create promotions',
            //     'edit promotions',
            //     'delete promotions',
            //     'view promotions',
            //     'create appointments',
            //     'edit appointments',
            //     'delete appointments',
            //     'view appointments',
            // ]);

            // Administrateur
            $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api'], ['label' => 'Administrateur']);
            $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
            //roleEmployee
            // $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
            // $roleDirectionAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Assistant Direction']);

            // $roleDirectionAssistant->givePermissionTo([
            //     'view orders',
            //     'create tickets',
            //     'edit tickets',
            //     'delete tickets',
            //     'view tickets',
            //     'create appointments',
            //     'edit appointments',
            //     'delete appointments',
            //     'view appointments',
            //     //courriers
            //     'create mailitem',
            //     'edit mailitem',
            //     'delete mailitem',
            //     'view mailitem',
            //     'submit mailitem',
            //     'archive mailitem',
            // ]);

            // $roleEmployee->givePermissionTo([
            //     'view orders',
            //     'create tickets',
            //     'edit tickets',
            //     'delete tickets',
            //     'view tickets',
            //     'create appointments',
            //     'edit appointments',
            //     'delete appointments',
            //     'view appointments',
            //     //courriers
            //     'create mailitem',
            //     'edit mailitem',
            //     'delete mailitem',
            //     'view mailitem'
            // ]);

            $roleAdmin->givePermissionTo(Permission::pluck('name')->all()); 
            
            //$rolePresident->givePermissionTo(Permission::pluck('name')->all()); 

                Log::info('Rôles et permissions chargés avec succès');
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error('Erreur lors du chargement des rôles et permissions : ' . $e->getMessage());
            }
    }
}
