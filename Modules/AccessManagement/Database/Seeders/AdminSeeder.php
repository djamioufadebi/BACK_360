<?php

namespace Modules\AccessManagement\Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Modules\AccessManagement\Entities\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'admin@inov360.com';

        // Créer ou récupérer l’admin
        $userAdmin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Admin',
                'first_name' => 'System',
                'password' => Hash::make('Admin@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]
        );

        // Créer ou récupérer le rôle admin
        $roleAdmin = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'api'],
            ['label' => 'Administrateur']
        );

        // 3Assigner le rôle à l’utilisateur (si pas déjà fait)
        if (!$userAdmin->hasRole($roleAdmin->name)) {
            $userAdmin->assignRole($roleAdmin);
        }

        // 4Synchroniser toutes les permissions existantes avec le rôle admin
        $allPermissions = Permission::pluck('name')->toArray();
        $roleAdmin->syncPermissions($allPermissions);

        Log::info('Administrateur et rôle admin synchronisés avec toutes les permissions.');
    }
}
