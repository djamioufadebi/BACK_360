<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;

class AuditPermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $permissions = [
            ['name' => 'view_logs', 'label' => 'Voir les logs'],
            ['name' => 'view_logs_stats', 'label' => 'Voir les stats des logs'],
            
        ];

        try {
            DB::beginTransaction();
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission['name'], 'label' => $permission['label'], 'guard_name' => 'api']);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création des permissions: ' . $e->getMessage());
        }
    }
}
