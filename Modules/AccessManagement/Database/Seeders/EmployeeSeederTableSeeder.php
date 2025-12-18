<?php

namespace Modules\AccessManagement\Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Modules\AccessManagement\Entities\Role;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class EmployeeSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $deptPresident = Department::where('code', 'PDG')->first();
        $deptAssemblee = Department::where('code', 'AGA')->first();
        $deptAssistant = Department::where('code', 'AD')->first(); 
        $deptPerformance = Department::where('code', 'DPS')->first(); 
        //PRSI
        $deptPRSI = Department::where('code', 'PRSI')->first();
        //PRSP
        $deptPRSP = Department::where('code', 'PRSP')->first();
        //PPF
        $deptPPF = Department::where('code', 'PPF')->first();
        //PEI
        $deptPEI = Department::where('code', 'PEI')->first();



        $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);
        $roleInterim = Role::firstOrCreate(['name' => 'interim-president', 'guard_name' => 'api'], ['label' => 'Président Intérimaire']);
        $roleAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Direction Assistant']);
        $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);

        $roleAgentPRSI = Role::where('name', 'agent-prsi')->first();
        //Agent PRSP
        $roleAgentPRSP = Role::where('name', 'agent-prsp')->first();
        //Agent PPFP
        $roleAgentPPFP = Role::where('name', 'agent-ppfp')->first();
        //	Agent PID	
        $roleAgentPID = Role::where('name', 'agent-pid')->first();
        //Agent PMSO
        $roleAgentPMSO = Role::where('name', 'agent-pmso')->first();
        //Agent PEI
        $roleAgentPEI = Role::where('name', 'agent-pei')->first();
        //Agent PMSI
        $roleAgentPMSI = Role::where('name', 'agent-pmsi')->first();
        //Responsable PRSI
        $ResponsablePRSI = Role::where('name', 'responsable-prsi')->first();
        //Responsable PRSP
        $ResponsablePRSP = Role::where('name', 'responsable-prsp')->first();
        //Responsable PPFP
        $ResponsablePPFP = Role::where('name', 'responsable-ppfp')->first();
        //Responsable PEI 
        $ResponsablePEI = Role::where('name', 'responsable-pei')->first();

        

         //1- President (sedjro.yehounme@inov2b.com)
        $sedjroEmail = 'sedjro.yehounme@inov2b.com';
        // Création/Mise à jour de l'employé
        $sedjroEmployee = Employee::updateOrCreate(
            ['email' => $sedjroEmail], // Clé de recherche
            [
                'uuid' => Str::uuid()->toString(), // Ne sera mis à jour que si nouveau
                'last_name' => 'Yehounme',
                'first_name' => 'Sedjro',
                'phone' => '019155955655',
                'birthday' => Carbon::now(),
                'department_id' => $deptAssistant?->id,
                'matricule' => 'MAT034997',
                // 'cnss_number' => '1230149700LP',
                'ifu' => '80259875446',
                'marital_status' => 'Single',
                'sex' => 'F',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                // 'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );

        // Création/Récupération User
        $userSedjro = User::firstOrCreate(
            ['email' => $sedjroEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Yehounme',
                'first_name' => 'Sedjro',
                'password' => Hash::make('1e8C4jJv'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $sedjroEmployee->id,
                'target_type' => get_class($sedjroEmployee),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userSedjro->hasRole('president')) {
            $userSedjro->assignRole($rolePresident);
        }
        Log::info('President traité : ' . $sedjroEmail);

        // 2 Responsable PPFP (clarita.hounsinou)
        $claritaEmail = 'clarita.hounsinou@inov2b.com';
        // Création/Mise à jour de l'employé
        $claritaEmployee = Employee::updateOrCreate(
            ['email' => $claritaEmail], // Clé de recherche
            [
                'uuid' => Str::uuid()->toString(), // Ne sera mis à jour que si nouveau
                'last_name' => 'Hounsinou',
                'first_name' => 'Clarita',
                'phone' => '01955555655',
                'birthday' => Carbon::now(),
                'department_id' => $deptPPF?->id,
                'matricule' => 'MAT123499P',
                'ifu' => '7548902558888P',
                'marital_status' => 'Single',
                'sex' => 'F',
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
        $userClarita = User::firstOrCreate(
            ['email' => $claritaEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Hounsinou',
                'first_name' => 'Clarita',
                'password' => Hash::make('Clarita@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $claritaEmployee->id,
                'target_type' => get_class($claritaEmployee),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userClarita->hasRole('responsable-ppfp')) {
            $userClarita->assignRole($ResponsablePPFP);
        }
        Log::info('Clarita responsable ppfp traité : ' . $claritaEmail);



        //HOUNYE Maurice est dans PRSI
        // prsi@inov2b.com
         // Passoword = "BFnfAEx6"
         $mauriceEmail = 'prsi@inov2b.com';

        
        // Création/Mise à jour de l'employé
        $mauriceEmployee = Employee::updateOrCreate(
            ['email' => $mauriceEmail], // Clé de recherche
            [
                'uuid' => Str::uuid()->toString(), // Ne sera mis à jour que si nouveau
                'last_name' => 'HOUNYE',
                'first_name' => 'Maurice',
                'phone' => '019187955655',
                'birthday' => Carbon::now(),
                'department_id' => $deptPRSI?->id,
                'matricule' => 'MAT98734997',
                'ifu' => '4O887690259',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                // 'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );

        // Création/Récupération User
        $userMaurice = User::firstOrCreate(
            ['email' => $mauriceEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'HOUNYE',
                'first_name' => 'Maurice',
                'password' => Hash::make('BFnfAEx6'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $mauriceEmployee->id,
                'target_type' => get_class($mauriceEmployee),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userMaurice->hasRole('agent-prsi')) {
            $userMaurice->assignRole($roleAgentPRSI);
        }
        Log::info('Maurice agent prsi traité : ' . $mauriceEmail);

        //BANI Manihou
        //"manihou.bani@inov2b.com"
         /// password = "HYbFUrxW"
         $manihouEmail = 'manihou.bani@inov2b.com';

         // Création/Mise à jour de l'employé
        $manihouEmployee = Employee::updateOrCreate(
            ['email' => $manihouEmail], // Clé de recherche
            [
                'uuid' => Str::uuid()->toString(), // Ne sera mis à jour que si nouveau
                'last_name' => 'BANI',
                'first_name' => 'Manihou',
                'phone' => '019187955655',
                'birthday' => Carbon::now(),
                'department_id' => $deptPRSP?->id,
                'matricule' => 'MAT9369874997',
                'ifu' => '1234597830259',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                // 'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );
        
        // Création/Récupération User
        $userManihou = User::firstOrCreate(
            ['email' => $manihouEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'BANI',
                'first_name' => 'Manihou',
                'password' => Hash::make('HYbFUrxW'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $manihouEmployee->id,
                'target_type' => get_class($manihouEmployee),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userManihou->hasRole('responsable-prsp')) {
            $userManihou->assignRole($ResponsablePRSP);
        }
        Log::info('Manihou responsable prsp traité : ' . $manihouEmail);


        // GANDOHOUNTO Paul
        /**
         *  paul.gandohounto@inov2b.com
         * password = "C8ZYYMOp"
         * Role = Responsable PEI
         */
         $paulEmail = 'paul.gandohounto@inov2b.com';
        
        $paulGandoEmployee = Employee::firstOrCreate(
            ['email' => $paulEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'GANDOHOUNTO',
                'first_name' => 'Paul',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptPEI?->id,
                'matricule' => '12349988775566P',
                'cnss_number' => '308994975985LP',
                'ifu' => '98765036747',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                // 'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );
        
        // Création/Récupération User
        $userPaul = User::firstOrCreate(
            ['email' => $paulEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'GANDOHOUNTO',
                'first_name' => 'Paul',
                'password' => Hash::make('C8ZYYMOp'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $paulGandoEmployee->id,
                'target_type' => get_class($paulGandoEmployee),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userPaul->hasRole('responsable-pei')) {
            $userPaul->assignRole($ResponsablePEI);
        }
        Log::info('Paul responsable pei traité : ' . $paulEmail);


        //DJISSOU Alexis
        //Agent PRSI
        //adjissou89@gmail.com
        //Password = "6X9X6X9X"
        $alexisEmail = 'adjissou89@gmail.com';
        
        $alexisAgentPRSI = Employee::firstOrCreate(
            ['email' => $alexisEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'DJISSOU',
                'first_name' => 'Alexis',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => $deptPRSI?->id,
                'matricule' => '9734999007',
                'cnss_number' => '3089980054',
                'ifu' => '98765058747',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                // 'contact_person' => 'Florent Ganiero',
                'active' => true,
                'system_access' => true,
                'created_by' => 1,
            ]
        );
        
        // Création/Récupération User
        $userAlexis = User::firstOrCreate(
            ['email' => $alexisEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'DJISSOU',
                'first_name' => 'Alexis',
                'password' => Hash::make('6X9X6X9X'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $alexisAgentPRSI->id,
                'target_type' => get_class($alexisAgentPRSI),
            ]
        );
        
        // Assigner le rôle si pas encore fait
        if (!$userAlexis->hasRole('agent-prsi')) {
            $userAlexis->assignRole($roleAgentPRSI);
        }
        Log::info('Alexis agent prsi traité : ' . $alexisEmail);
    }
}
