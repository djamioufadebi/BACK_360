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

        // Créer un utilisateur
        // $userEmail = 'user@inov360.com';
        // if (!User::where('email', $userEmail)->exists()) {
        //     $user = User::create([
        //         'uuid' => Str::uuid()->toString(),
        //         'last_name' => 'User',
        //         'first_name' => 'System',
        //         'email' => $userEmail,
        //         'password' => Hash::make('User@2025'),
        //         'is_true_password' => true,
        //         'email_verified_at' => Carbon::now(),
        //     ]);

        //     $roleUser = Role::firstOrCreate(['name' => 'assistant', 'guard_name' => 'api'], ['label' => 'Assistant']);
        //     $user->assignRole($roleUser);

        //     Log::info('Assistant créé avec succès : ' . $userEmail);
        // } else {
        //     Log::info('Assistant déjà existant : ' . $userEmail);
        // }

        
    }
}
