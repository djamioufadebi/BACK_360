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
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate($permission);
        }
       
    }
}
