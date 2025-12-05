<?php

namespace Modules\AccessManagement\Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Modules\AccessManagement\Entities\Role;
use Modules\HRManagement\Entities\Employee;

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

        //president djamiou fadebi : djamioufadebi2@gmail.com password : President@Inov360@2025 : president //levyganiero@gmail.com
            $presidentEmail = 'djamioufadebi2@gmail.com';

            $rolePresident = Role::firstOrCreate(['name' => 'president', 'guard_name' => 'api'], ['label' => 'Président']);

            $employee1 = Employee::firstOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'System',
                'first_name' => 'President',
                'email' => $presidentEmail,
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => 2,
                'created_by' => 1,
                'updated_by' => 1,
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
            ]);


            if (!User::where('email', $presidentEmail)->exists()) {
                $userPresident = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'last_name' => 'President',
                    'first_name' => 'System',
                    'email' => $presidentEmail,
                    'password' => Hash::make('President@Inov360@2025'),
                    'is_true_password' => true,
                    'target_id' => $employee1->id,
                    'target_type' => get_class($employee1),
                    'email_verified_at' => Carbon::now(),
                ]);

                $userPresident->assignRole($rolePresident);

                Log::info('Président créé avec succès : ' . $presidentEmail);
            } else {
                Log::info('Président déjà existant : ' . $presidentEmail);
            }


        //president intérimaire Florent Ganiero //florentganiero1@gmail.com , password : President@Inov360@2025
            $presidentInterimEmail = 'florentganiero1@gmail.com';
            $employee2 = Employee::firstOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Florent',
                'email' => 'florentganiero1@gmail.com',
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => 1,
                'created_by' => 1,
                'updated_by' => 1,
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
            ]);
            if (!User::where('email', $presidentInterimEmail)->exists()) {
                $userPresidentInterim = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'last_name' => 'Ganiero',
                    'first_name' => 'Florent',
                    'email' => $presidentInterimEmail,
                    'password' => Hash::make('Florent@Inov360@2025'),
                    'is_true_password' => true,
                    'email_verified_at' => Carbon::now(),
                    'target_id' => $employee2->id,
                    'target_type' => get_class($employee2),
                ]);


                $rolePresidentInterim = Role::firstOrCreate(['name' => 'interim-president', 'guard_name' => 'api'], ['label' => 'Président Intérimaire']);
                $userPresidentInterim->assignRole($rolePresidentInterim);

                Log::info('Président intérimaire créé avec succès : ' . $presidentInterimEmail);
            } else {
                Log::info('Président intérimaire déjà existant : ' . $presidentInterimEmail);
            }


        //employee technology employee //adechinaganiero1@gmail.com //afolabitechnology1@gmail.com

            $employee4Email = 'adechinaganiero1@gmail.com';
            $employee4 = Employee::firstOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Ganiero',
                'first_name' => 'Adechina',
                'email' => $employee4Email,
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => 5,
                'created_by' => 1,
                'updated_by' => 1,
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
            ]);

            if (!User::where('email', $employee4Email)->exists()) {
                $userEmployee4 = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'last_name' => 'Ganiero',
                    'first_name' => 'Adechina',
                    'email' => $employee4Email,
                    'password' => Hash::make('F@lb1F@lb1'),
                    'is_true_password' => true,
                    'email_verified_at' => Carbon::now(),
                    'target_id' => $employee4->id,
                    'target_type' => get_class($employee4),
                ]);
                $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
                $userEmployee4->assignRole($roleEmployee);

            Log::info('Employé créé avec succès : ' . $employee4Email);
            }

        //saliou aboudou direction assistant
            //employé direction assistant // aboudousaliou284@gmail.com password : Aboudou@Inov360@2025
            $employeeDirectionAssistantEmail = 'aboudousaliou284@gmail.com';
            $employee5 = Employee::firstOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'Saliou',
                'first_name' => 'Aboudou',
                'email' => $employeeDirectionAssistantEmail,
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => 3,
                'created_by' => 1,
                'updated_by' => 1,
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
            ]);

            if (!User::where('email', $employeeDirectionAssistantEmail)->exists()) {
                $userEmployeeDirectionAssistant = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'last_name' => 'ebusiness',
                    'first_name' => 'Afolabi',
                    'email' => $employeeDirectionAssistantEmail,
                    'password' => Hash::make('Aboudou@Inov360@2025'),
                    'is_true_password' => true,
                    'email_verified_at' => Carbon::now(),
                    'target_id' => $employee5->id,
                    'target_type' => get_class($employee5),
                ]);

                $roleEmployeeDirectionAssistant = Role::firstOrCreate(['name' => 'direction-assistant', 'guard_name' => 'api'], ['label' => 'Direction Assistant']);
                $userEmployeeDirectionAssistant->assignRole($roleEmployeeDirectionAssistant);

                Log::info('Assistant de direction créé avec succès : ' . $employeeDirectionAssistantEmail);

            }

            $employee6Email = 'afolabiebusiness@gmail.com';

            $employee6 = Employee::firstOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => 'ebusiness',
                'first_name' => 'Afolabi employee',
                'email' => $employee6Email,
                'phone' => '0655555555',
                'birthday' => Carbon::now(),
                'department_id' => 3,
                'created_by' => 1,
                'updated_by' => 1,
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
            ]);

            if (!User::where('email', $employee6Email)->exists()) {
                $UserEmployee6 = User::create([
                    'uuid' => Str::uuid()->toString(),
                    'last_name' => 'Afolabi',
                    'first_name' => 'ebusiness (Employé)',
                    'email' => $employee6Email,
                    'password' => Hash::make('F@lb1F@lb1'),
                    'is_true_password' => true,
                    'email_verified_at' => Carbon::now(),
                    'target_id' => $employee6->id,
                    'target_type' => get_class($employee6),
                ]);

                $roleEmployee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'api'], ['label' => 'Employé']);
                $UserEmployee6->assignRole($roleEmployee);

                Log::info('Employé créé avec succès : ' . $employee6Email);

            }



    }
}
