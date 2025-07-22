<?php

namespace Modules\AccessManagement\Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\AccessManagement\Entities\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $user_admin = User::create([
        //     'uuid' => Str::uuid()->toString(),
        //     'last_name' => 'Admin',
        //     'first_name' => 'System',
        //     'email' => 'admin@gmail.com',
        //     'password' => Hash::make('Admin@2025'),
        //     'is_true_password' => true,
        //     'email_verified_at' => Carbon::now()
        // ]);
       $user_admin = User::find(1);

        $roleAdmin = Role::firstOrCreate(['label' => 'Administrateur', 'name' => 'admin', 'guard_name' => 'api']);

       $user_admin->assignRole($roleAdmin);
    }
}
