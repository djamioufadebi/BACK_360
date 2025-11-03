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

            // Gestion des appro
            ['name' => 'create supplies'],
            ['name' => 'edit supplies'],
            ['name' => 'view supplies'],
            ['name' => 'cancel supplies'],
            ['name' => 'store quantity'], // Pour entreproser

             // Gestion des appro
            ['name' => 'create stock removal'],
            ['name' => 'edit stock removal'],
            ['name' => 'delete stock removal'],
            ['name' => 'view stock removal'],
            ['name' => 'process stock removal'],
            ['name' => 'cancel stock removal'],

            // Gestion des étapes de traitement
            ['name' => 'create processing_steps'],
            ['name' => 'edit processing_steps'],
            ['name' => 'delete processing_steps'],
            ['name' => 'view processing_steps'],

            //gestion de courrier :mailitem
            ['name' => 'create mailitem'],
            ['name' => 'edit mailitem'],
            ['name' => 'delete mailitem'],
            ['name' => 'view mailitem'],
            ['name' => 'submit mailitem'],
            ['name' => 'sign mailitem'],
            ['name' => 'assign mailitem'],
            ['name' => 'archive mailitem'],

            //gestion des tâches
            ['name' => 'create tasks'],
            ['name' => 'edit tasks'],
            ['name' => 'delete tasks'],
            ['name' => 'view tasks'],
            ['name' => 'assign tasks'],
            ['name' => 'archive tasks'],

            // Validation de livraison
            ['name' => 'validate delivery'],

            // Paramétrage
            ['name' => 'setting'],

        ];

        try {
            DB::beginTransaction();
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission['name'], 'guard_name' => 'api']);
            }

            // Client
            // $roleClient = Role::firstOrCreate(['label' => 'Client', 'name' => 'client', 'guard_name' => 'api']);
            // $roleClient->givePermissionTo([
            //     'view categories',
            //     'view products',
            //     'view orders',
            //     'generate proforma',
            //     'customize',
            //     'previsualize',
            //     'pay',
            //     'save orders',
            // ]);

            // Commercial
            // $roleMarketing = Role::firstOrCreate(['label' => 'Commercial', 'name' => 'seller', 'guard_name' => 'api']);
            // $roleMarketing->givePermissionTo([
            //     'view orders',
            //     'create tickets',
            //     'edit tickets',
            //     'delete tickets',
            //     'view tickets',
            //     'create appointments',
            //     'edit appointments',
            //     'delete appointments',
            //     'view appointments',
            // ]);

            // RH
            $roleHR = Role::firstOrCreate(['label' => 'Ressources Humaines', 'name' => 'human-resource', 'guard_name' => 'api']);
            $roleHR->givePermissionTo([
                'create employees',
                'edit employees',
                'delete employees',
                'view employees',
                'evaluate employees',
                'create promotions',
                'edit promotions',
                'delete promotions',
                'view promotions',
                'create appointments',
                'edit appointments',
                'delete appointments',
                'view appointments',
            ]);

            // Administrateur
            $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api'], ['label' => 'Administrateur']);
            $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
            //roleEmployee
            $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
            $roleDirectionAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Assistant Direction']);

            $roleDirectionAssistant->givePermissionTo([
                'view orders',
                'create tickets',
                'edit tickets',
                'delete tickets',
                'view tickets',
                'create appointments',
                'edit appointments',
                'delete appointments',
                'view appointments',
                //courriers
                'create mailitem',
                'edit mailitem',
                'delete mailitem',
                'view mailitem',
                'submit mailitem',
                'archive mailitem',
            ]);

            $roleEmployee->givePermissionTo([
                'view orders',
                'create tickets',
                'edit tickets',
                'delete tickets',
                'view tickets',
                'create appointments',
                'edit appointments',
                'delete appointments',
                'view appointments',
                //courriers
                'create mailitem',
                'edit mailitem',
                'delete mailitem',
                'view mailitem'
            ]);

            $roleAdmin->givePermissionTo(Permission::pluck('name')->all()); 
            
            $rolePresident->givePermissionTo(Permission::pluck('name')->all()); 

                Log::info('Rôles et permissions chargés avec succès');
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                Log::error('Erreur lors du chargement des rôles et permissions : ' . $e->getMessage());
            }
    }
}
