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

        // Créer au moins deux utilisateurs
        // $users = [
        //     ['email' => 'user1@inov360.com', 'last_name' => 'User1', 'first_name' => 'System', 'role' => 'human-resource', 'password' => 'User1Inov360@2025'],
        //     ['email' => 'user2@inov360.com', 'last_name' => 'User2', 'first_name' => 'System', 'role' => 'human-resource', 'password' => 'User2Inov360@2025'],
        //     ['email' => 'user3@inov360.com', 'last_name' => 'User3', 'first_name' => 'System', 'role' => 'client', 'password' => 'User3Inov360@2025'],
        // ];

        // foreach ($users as $user) {
        //     $userModel = User::firstOrCreate([
        //         'email' => $user['email'],
        //     ], [
        //         'uuid' => Str::uuid()->toString(),
        //         'last_name' => $user['last_name'],
        //         'first_name' => $user['first_name'],
        //         'password' => Hash::make($user['password']),
        //         'is_true_password' => true,
        //         'email_verified_at' => Carbon::now()
        //     ]);
        //     $userModel->assignRole($user['role']);
        //     Log::info('Utilisateur créé avec succès : ' . $user['email']);
        // }

    }
}
