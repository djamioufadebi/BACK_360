<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class BasketSeederTableSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

             // Réinitialiser les caches des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
                        ['name' => 'create_basket', 'label' => 'Créer bannettes', 'guard_name' => 'api'],
            ['name' => 'edit_basket', 'label' => 'Modifier bannettes', 'guard_name' => 'api'],
            ['name' => 'delete_basket', 'label' => 'Supprimer bannettes', 'guard_name' => 'api'],
            ['name' => 'view_basket', 'label' => 'Voir bannettes', 'guard_name' => 'api'],
            ['name' => 'view_indexed_basket', 'label' => 'Voir bannettes indexées', 'guard_name' => 'api'],
            ['name' => 'view_submitted_basket', 'label' => 'Voir bannettes soumises', 'guard_name' => 'api'],
            ['name' => 'view_assigned_basket', 'label' => 'Voir bannettes affectées', 'guard_name' => 'api'],
            ['name' => 'view_in_progress_basket', 'label' => 'Voir bannettes en cours de traitement', 'guard_name' => 'api'],
            ['name' => 'view_sent_basket', 'label' => 'Voir bannettes envoyées', 'guard_name' => 'api'],
            ['name' => 'view_received_basket', 'label' => 'Voir bannettes reçues', 'guard_name' => 'api'],
            ['name' => 'view_archived_basket', 'label' => 'Voir bannettes archivées', 'guard_name' => 'api'],
            ['name' => 'view_treated_basket', 'label' => 'Voir bannettes traitées', 'guard_name' => 'api'],
            ['name' => 'view_draft_basket', 'label' => 'Voir bannettes brouillon', 'guard_name' => 'api'],
            ['name' => 'view_finalized_basket', 'label' => 'Voir bannettes finalisées', 'guard_name' => 'api'],
            ['name' => 'view_completed_basket', 'label' => 'Voir bannettes complétées', 'guard_name' => 'api'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate($permission);
        }
       
    }
}
