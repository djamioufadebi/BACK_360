<?php

namespace Modules\AccessManagement\Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Modules\AccessManagement\Entities\Role;

class AdminSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = 'admin@inov360.com';
        if (!User::where('email', $adminEmail)->exists()) {
            $userAdmin = User::create([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Admin',
                'first_name' => 'System',
                'email' => $adminEmail,
                'password' => Hash::make('Admin@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api'], ['label' => 'Administrateur']);
            $userAdmin->assignRole($roleAdmin);

            Log::info('Administrateur créé avec succès : ' . $adminEmail);
        } else {
            Log::info('Administrateur déjà existant : ' . $adminEmail);
        }
    }

    /**
     * Run the database seeds.
     */
    /*public function run(): void
    {
        $user_admin = User::create([
            'uuid' => Str::uuid()->toString(),
             'last_name' => 'Admin',
             'first_name' => 'System',
             'email' => 'admin@inov360.com',
            'password' => Hash::make('Admin@2025'),
             'is_true_password' => true,
            'email_verified_at' => Carbon::now()
         ]);
       //$user_admin = User::find(1);

        $roleAdmin = Role::firstOrCreate(['label' => 'Administrateur', 'name' => 'admin', 'guard_name' => 'api']);

       $user_admin->assignRole($roleAdmin);
       // Log pour confirmation
            Log::info('Administrateur créé : ' . $user_admin);
    }*/
}
