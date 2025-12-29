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

class Employee2SeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $systemUser = User::first(); 
        $creatorId = $systemUser ? $systemUser->id : null;

        $deptPresident = Department::where('code', 'PDG')->first();
        $deptAssemblee = Department::where('code', 'AGA')->first();
        $deptAssistant = Department::where('code', 'AD')->first(); 
        $deptPerformance = Department::where('code', 'DPS')->first(); 
        //PRSI
        $deptPRSI = Department::where('code', 'PRSI')->first();
        //PRSP
        $deptPMSO = Department::where('code', 'PMSO')->first();
        //PPF
        $deptPPF = Department::where('code', 'PPF')->first();
        //PEI
        $deptPEI = Department::where('code', 'PEI')->first();

        // Rôles
        $rolePresident = Role::where('name', 'president')->first();
        $roleAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Direction Assistant']);

        $roleAgentPRSI = Role::where('name', 'agent-prsi')->first();
        $roleAgentPMSO = Role::where('name', 'agent-pmso')->first();
        $roleAgentPPFP = Role::where('name', 'agent-ppfp')->first();
        $roleAgentPID = Role::where('name', 'agent-pid')->first();
        $roleAgentPEI = Role::where('name', 'agent-pei')->first();
        $roleAgentPMSI = Role::where('name', 'agent-pmsi')->first();
        
        $ResponsablePRSI = Role::where('name', 'responsable-prsi')->first();
        $ResponsablePMSO = Role::where('name', 'responsable-pmso')->first();
        $ResponsablePPFP = Role::where('name', 'responsable-ppfp')->first();
        $ResponsablePEI = Role::where('name', 'responsable-pei')->first();

        
        //1- President (djamioufadebi.yehounme@gmail.com)
        $sedjroEmail = 'djamioufadebi@gmail.com';
        
        $sedjroEmployee = Employee::updateOrCreate(
            ['email' => $sedjroEmail], 
            [
                'uuid' => Str::uuid()->toString(), 
                'last_name' => 'Djamiou',
                'first_name' => 'FADEBI',
                'phone' => '019155955655',
                'birthday' => Carbon::now(),
                'department_id' => $deptAssistant?->id,
                'matricule' => 'MAT034997',
                'ifu' => '80259875446',
                'marital_status' => 'Single',
                'sex' => 'F',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId, // <-- Utilisation de l'ID dynamique ou null
            ]
        );

        $userSedjro = User::firstOrCreate(
            ['email' => $sedjroEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Djamiou',
                'first_name' => 'FADEBI',
                'password' => Hash::make('1e8C4jJv'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $sedjroEmployee->id,
                'target_type' => get_class($sedjroEmployee),
            ]
        );
        
        if ($userSedjro && $rolePresident && !$userSedjro->hasRole('president')) {
            $userSedjro->assignRole($rolePresident);
        }
        Log::info('President traité : ' . $sedjroEmail);

        // 2 Responsable PPFP (clarita.hounsinou)
        $claritaEmail = 'afolabitechnology1@gmail.com';
        
        
        $claritaEmployee = Employee::updateOrCreate(
            ['email' => $claritaEmail], 
            [
                'uuid' => Str::uuid()->toString(), 
                'last_name' => 'AFOLABI',
                'first_name' => 'TECHNOLOGY',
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
                'created_by' => $creatorId,
            ]
        );

        $userClarita = User::firstOrCreate(
            ['email' => $claritaEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'AFOLABI',
                'first_name' => 'TECHNOLOGY',
                'password' => Hash::make('Clarita@2025'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $claritaEmployee->id,
                'target_type' => get_class($claritaEmployee),
            ]
        );
        
        if ($userClarita && $ResponsablePPFP && !$userClarita->hasRole('responsable-ppfp')) {
            $userClarita->assignRole($ResponsablePPFP);
        }
        Log::info('Clarita responsable ppfp traité : ' . $claritaEmail);


        //Florent Ganiero
        $florentEmail = 'florentganiero@gmail.com';

        $florentEmployee = Employee::updateOrCreate(
            ['email' => $florentEmail], 
            [
                'uuid' => Str::uuid()->toString(), 
                'last_name' => 'GANIERO',
                'first_name' => 'FLORENT',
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
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId,
            ]
        );

        $userFlorent = User::firstOrCreate(
            ['email' => $florentEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'GANIERO',
                'first_name' => 'FLORENT',
                'password' => Hash::make('BFnfAEx6'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $florentEmployee->id,
                'target_type' => get_class($florentEmployee),
            ]
        );
        
        if ($userFlorent && $ResponsablePRSI && !$userFlorent->hasRole('responsable-prsi')) {
            $userFlorent->assignRole($ResponsablePRSI);
        }
        Log::info('Florent responsable prsi traité : ' . $florentEmail);

        //Djamiou Fadebi
        $djamiouEmail = 'djamioufadebi1@gmail.com';

        $djamiouEmployee = Employee::updateOrCreate(
            ['email' => $djamiouEmail], 
            [
                'uuid' => Str::uuid()->toString(), 
                'last_name' => 'DJAMIOU 1',
                'first_name' => 'FADEBI',
                'phone' => '019187955655',
                'birthday' => '2000-01-01',
                'department_id' => $deptPMSO?->id,
                'matricule' => 'MAT9369874997',
                'ifu' => '9801597830259',
                'marital_status' => 'Single',
                'sex' => 'M',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId,
            ]
        );
        
        $userDjamiou = User::firstOrCreate(
            ['email' => $djamiouEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'DJAMIOU',
                'first_name' => 'FADEBI',
                'password' => Hash::make('HYbFUrxW'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $djamiouEmployee->id,
                'target_type' => get_class($djamiouEmployee),
            ]
        );
        
        if ($userDjamiou && $ResponsablePMSO && !$userDjamiou->hasRole('responsable-pmso')) {
            $userDjamiou->assignRole($ResponsablePMSO);
        }
        Log::info('Djamiou responsable pmso traité : ' . $djamiouEmail);


        //afolabiaistudio@gmail.com
        $afolabiEmail = 'afolabiaistudio@gmail.com';
        
        $afolabiEmployee = Employee::firstOrCreate(
            ['email' => $afolabiEmail],
            [
                'uuid' => Str::uuid()->toString(),
            'last_name' => 'AFOLABI ',
                'first_name' => 'AI STUDIO',
                'phone' => '0655555555',
                'birthday' => '2000-01-01',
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
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId,
            ]
        );
        
        $userAfolabi = User::firstOrCreate(
            ['email' => $afolabiEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'AFOLABI',
                'first_name' => 'AI STUDIO',
                'password' => Hash::make('C8ZYYMOp'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $afolabiEmployee->id,
                'target_type' => get_class($afolabiEmployee),
            ]
        );
        if ($userAfolabi && $ResponsablePEI && !$userAfolabi->hasRole('responsable-pei')) {
            $userAfolabi->assignRole($ResponsablePEI);
        }
        Log::info('Afolabi responsable pei traité : ' . $afolabiEmail);


        //DJISSOU Alexis
        $alexisEmail = 'adjissou89@gmail.com';
        
        $alexisAgentPRSI = Employee::firstOrCreate(
            ['email' => $alexisEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'DJISSOU',
                'first_name' => 'Alexis',
                'phone' => '0655555555',
                'birthday' => '2000-01-01',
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
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId,
            ]
        );
        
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
        
        if ($userAlexis && $roleAgentPRSI && !$userAlexis->hasRole('agent-prsi')) {
            $userAlexis->assignRole($roleAgentPRSI);
        }
        Log::info('Alexis agent prsi traité : ' . $alexisEmail);


        // B. Aurelle
        $folbihEmail = 'folbihbd@gmail.com';
        
        $folbihEmployee = Employee::firstOrCreate(
            ['email' => $folbihEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'FOLBIH',
                'first_name' => 'B.D',
                'phone' => '0655555555',
                'birthday' => '2000-01-01',
                'department_id' => $deptAssistant?->id,
                'matricule' => '12349988775567',
                'cnss_number' => '308994975900',
                'ifu' => '987612222227',
                'marital_status' => 'Single',
                'sex' => 'F',
                'address' => 'Cotonou Bénin',
                'seniority' => Carbon::now()->format('Y-m-d'),
                'picture_path' => 'https://via.placeholder.com/150',
                'nationality' => 'Béninois',
                'active' => true,
                'system_access' => true,
                'created_by' => $creatorId,
            ]
        );
        
        $userFolbih = User::firstOrCreate(
            ['email' => $folbihEmail],
            [
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'FOLBIH',
                'first_name' => 'B.D',
                'password' => Hash::make('C8ZYYMOp'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
                'target_id' => $folbihEmployee->id,
                'target_type' => get_class($folbihEmployee),
            ]
        );
        
        if ($userFolbih && $roleAssistant && !$userFolbih->hasRole('direction-assistant')) {
            $userFolbih->assignRole($roleAssistant);
        }
        Log::info('Folbih direction assistant traité : ' . $folbihEmail);

    }
}
