<?php

namespace Modules\AccessManagement\Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Modules\AccessManagement\Entities\Role;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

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

        // --- 1. RÉCUPÉRATION DYNAMIQUE DES DÉPARTEMENTS (Par Code) ---
        // On récupère les IDs réels depuis la base de données au lieu de mettre 1, 2, 3...
        $deptPresident = Department::where('code', 'PDG')->first();
        $deptAssemblee = Department::where('code', 'AGA')->first(); // Anciennement ID 1
        $deptAssistant = Department::where('code', 'AD')->first();  // Anciennement ID 3
        $deptPerformance = Department::where('code', 'DPS')->first(); // Anciennement ID 5 (selon l'ordre d'insertion)

        // --- 2. CRÉATION DES RÔLES ---
        $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
        $roleInterim = Role::firstOrCreate(['name' => 'interim-president', 'guard_name' => 'api'], ['label' => 'Président Intérimaire']);
        $roleAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Direction Assistant']);
        $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);


        // ==========================================
        // 1. PRESIDENT (Djamiou Fadebi)
        // ==========================================
        $presidentEmail = 'djamioufadebi2@gmail.com';

        // Création/Mise à jour de l'employé
        $employee1 = Employee::updateOrCreate(
            ['email' => $presidentEmail], // Clé de recherche
            [
                'uuid' => Str::uuid()->toString(), // Ne sera mis à jour que si nouveau
                'last_name' => 'System',
                'first_name' => 'President',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptPresident?->id, // ID Dynamique (PDG)
                'matricule' => '12349974P',
                'cnss_number' => '1230149700MLP',
                'ifu' => '1234OIUE025P',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );

        // Création/Récupération User
        $userPresident = User::firstOrCreate(
            ['email' => $presidentEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'President',
                'first_name' => 'System',
                'password' => Hash::make('President@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $employee1->id,
                'target_type' => get_class($employee1),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userPresident->hasRole('president')) {
            $userPresident->assignRole($rolePresident);
        }

        Log::info('Président traité : ' . $presidentEmail);


        // ==========================================
        // 2. PRESIDENT INTÉRIMAIRE (Florent Ganiero)
        // ==========================================
        $presidentInterimEmail = 'florentganiero1@gmail.com';

        $employee2 = Employee::updateOrCreate(
            ['email' => $presidentInterimEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Florent',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptAssemblee?->id, // ID Dynamique (AGA - Anciennement ID 1)
                'matricule' => '123456MLK',
                'cnss_number' => '12300000LK',
                'ifu' => '1234569706YZZE',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );

        $userPresidentInterim = User::firstOrCreate(
            ['email' => $presidentInterimEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Florent',
                'password' => Hash::make('Florent@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $employee2->id,
                'target_type' => get_class($employee2),
            ]
        );

        if (!$userPresidentInterim->hasRole('interim-president')) {
            $userPresidentInterim->assignRole($roleInterim);
        }

        Log::info('Président intérimaire traité : ' . $presidentInterimEmail);


        // ==========================================
        // 3. EMPLOYÉ TECH (Adechina Ganiero)
        // ==========================================
        $employee4Email = 'adechinaganiero1@gmail.com';

        $employee4 = Employee::updateOrCreate(
            ['email' => $employee4Email],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Adechina',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptPerformance?->id, // ID Dynamique (DPS - Anciennement ID 5)
                'matricule' => '123456MLJE',
                'cnss_number' => '12300000MLJE',
                'ifu' => '12345697896443MLJE',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'is_responsible' => true,
                'created_by' => 1,
            ]
        );

        $userEmployee4 = User::firstOrCreate(
            ['email' => $employee4Email],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Adechina',
                'password' => Hash::make('F@lb1F@lb1'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $employee4->id,
                'target_type' => get_class($employee4),
            ]
        );

        if (!$userEmployee4->hasRole('employee')) {
            $userEmployee4->assignRole($roleEmployee);
        }


        // ==========================================
        // 4. ASSISTANT DIRECTION (Saliou Aboudou)
        // ==========================================
        $employeeDirectionAssistantEmail = 'aboudousaliou284@gmail.com';

        $employee5 = Employee::updateOrCreate(
            ['email' => $employeeDirectionAssistantEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Saliou',
                'first_name' => 'Aboudou',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptAssistant?->id, // ID Dynamique (AD - Anciennement ID 3)
                'matricule' => 'MATR000001',
                'cnss_number' => '12300BBGZE',
                'ifu' => '50006978964',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'is_responsible' => true,
                'created_by' => 1,
            ]
        );

        $userAssistant = User::firstOrCreate(
            ['email' => $employeeDirectionAssistantEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'ebusiness',
                'first_name' => 'Afolabi',
                'password' => Hash::make('Aboudou@Inov360@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $employee5->id,
                'target_type' => get_class($employee5),
            ]
        );

        if (!$userAssistant->hasRole('direction-assistant')) {
            $userAssistant->assignRole($roleAssistant);
        }


        // ==========================================
        // 5. EMPLOYÉ DIVERS (Afolabi)
        // ==========================================
        $employee6Email = 'afolabiebusiness@gmail.com';

        $employee6 = Employee::updateOrCreate(
            ['email' => $employee6Email],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'ebusiness',
                'first_name' => 'Afolabi employee',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptAssistant?->id, // ID Dynamique (AD - Anciennement ID 3)
                'matricule' => 'MATR009341',
                'cnss_number' => '123ERABBGZE',
                'ifu' => '50009393078964',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );

        $userEmployee6 = User::firstOrCreate(
            ['email' => $employee6Email],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Afolabi',
                'first_name' => 'ebusiness (Employé)',
                'password' => Hash::make('F@lb1F@lb1'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $employee6->id,
                'target_type' => get_class($employee6),
            ]
        );

        if (!$userEmployee6->hasRole('employee')) {
            $userEmployee6->assignRole($roleEmployee);
        }

        Log::info('Seed Employees & Users terminé avec succès.');
    }
}