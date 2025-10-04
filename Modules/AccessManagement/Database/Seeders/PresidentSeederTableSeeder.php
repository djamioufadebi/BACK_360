<?php

namespace Modules\AccessManagement\Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Entities\Role;

class PresidentSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $presidentEmail = 'djamioufadebi2@gmail.com';
        if (!User::where('email', $presidentEmail)->exists()) {
            $userPresident = User::create([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'President',
                'first_name' => 'System',
                'email' => $presidentEmail,
                'password' => Hash::make('President@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
            $userPresident->assignRole($rolePresident);

            Log::info('Président créé avec succès : ' . $presidentEmail);
        } else {
            Log::info('Président déjà existant : ' . $presidentEmail);
        }

        //president intérimaire
        $presidentInterimEmail = 'florentganiero1@gmail.com';
        if (!User::where('email', $presidentInterimEmail)->exists()) {
            $userPresidentInterim = User::create([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Florent',
                'email' => $presidentInterimEmail,
                'password' => Hash::make('Florent@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $rolePresidentInterim = Role::firstOrCreate(['name' => 'interim-president', 'guard_name' => 'api'], ['label' => 'Président Intérimaire']);
            $userPresidentInterim->assignRole($rolePresidentInterim);

            Log::info('Président intérimaire créé avec succès : ' . $presidentInterimEmail);
        } else {
            Log::info('Président intérimaire déjà existant : ' . $presidentInterimEmail);
        }


        //employé
        $employeeEmail = 'afolabitechnology1@gmail.com';
        if (!User::where('email', $employeeEmail)->exists()) {
            $userEmployee = User::create([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Employee',
                'first_name' => 'Technology',
                'email' => $employeeEmail,
                'password' => Hash::make('F@lb1F@lb1'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
            $userEmployee->assignRole($roleEmployee);

            Log::info('Employé créé avec succès : ' . $employeeEmail);
        } else {
            Log::info('Employé déjà existant : ' . $employeeEmail);
        }

        //employé direction assistant
        $employeeDirectionAssistantEmail = 'employee-direction-assistant1@gmail.com';
        if (!User::where('email', $employeeDirectionAssistantEmail)->exists()) {
            $userEmployeeDirectionAssistant = User::create([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Direction Assistant',
                'first_name' => 'Employee',
                'email' => $employeeDirectionAssistantEmail,
                'password' => Hash::make('EmployeeDirectionAssistant1@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $roleEmployeeDirectionAssistant = Role::firstOrCreate(['name' => 'employee-direction-assistant', 'guard_name' => 'api'], ['label' => 'Employé Direction Assistant']);
            $userEmployeeDirectionAssistant->assignRole($roleEmployeeDirectionAssistant);

            Log::info('Employé Direction Assistant créé avec succès : ' . $employeeDirectionAssistantEmail);
        } else {
            Log::info('Employé Direction Assistant déjà existant : ' . $employeeDirectionAssistantEmail);
        }

    }
}
