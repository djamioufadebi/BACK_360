<?php

namespace Modules\AccessManagement\Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;

class EmployeeSeedeerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

    //    $employee1 = Employee::firstOrCreate([
    //        'uuid' => Str::uuid()->toString(),
    //        'last_name' => 'Folbih',
    //        'first_name' => 'Bd',
    //        'email' => 'afolabibusiness@gmail.com',
    //        'phone' => '0655555555',
    //        'birthday' => Carbon::now(),
    //        'department_id' => 1,
    //        'created_by' => 1,
    //        'updated_by' => 1,
    //        'matricule' => rand(100000, 999999),
    //        'cnss_number' => rand(100000, 999999),
    //        'ifu' => rand(100000, 999999),
    //        'marital_status' => 'Single',
    //        'sex' => 'M',
    //        'address' => 'Cotonou Bénin',
    //        'seniority' => Carbon::now()->format('Y-m-d'),
    //        'picture_path' => 'https://via.placeholder.com/150',
    //        'nationality' => 'Béninois',
    //        'contact_person' => 'Martin ',
    //        'active' => true,
    //        'system_access' => true,
    //    ]);

    //    if($employee1->system_access){
    //         $userEmployee = User::updateOrCreate([
    //             'uuid' => Str::uuid()->toString(),
    //             'last_name' => $employee1->last_name,
    //             'first_name' => $employee1->first_name,
    //             'email' => $employee1->email,
    //             'password' => Hash::make('F@lb1F@lb1'),
    //             'is_true_password' => true,
    //             'email_verified_at' => Carbon::now(),
    //         ]);

    //         $userEmployee->assignRole('employee');
    //    }

    //    $employee2 = Employee::firstOrCreate([
    //        'uuid' => Str::uuid()->toString(),
    //        'last_name' => 'Ilevy',
    //        'first_name' => 'Ganiero',
    //        'email' => 'ilevyganiero@gmail.com',
    //        'phone' => '0655555555',
    //        'birthday' => Carbon::now(),
    //        'department_id' => 2,
    //        'created_by' => 1,
    //        'updated_by' => 1,
    //        'matricule' => rand(100000, 999999),
    //        'cnss_number' => rand(100000, 999999),
    //        'ifu' => rand(100000, 999999),
    //        'marital_status' => 'Single',
    //        'sex' => 'M',
    //        'address' => 'Cotonou Bénin',
    //        'seniority' => Carbon::now()->format('Y-m-d'),
    //        'picture_path' => 'https://via.placeholder.com/150',
    //        'nationality' => 'Béninois',
    //        'contact_person' => 'John Doe',
    //        'active' => true,
    //        'system_access' => true,
    //    ]);

    //    if($employee2->system_access){
    //        $userEmployee2 = User::updateOrCreate([
    //         'uuid' => Str::uuid()->toString(),
    //         'last_name' => $employee2->last_name,
    //         'first_name' => $employee2->first_name,
    //         'email' => $employee2->email,
    //         'password' => Hash::make('F@lb1F@lb1'),
    //         'is_true_password' => true,
    //         'email_verified_at' => Carbon::now(),
    //     ]);

    //     $userEmployee2->assignRole('employee');
    //    }

       $employee3 = Employee::firstOrCreate([
           'uuid' => Str::uuid()->toString(),
           'last_name' => 'Afolabi',
           'first_name' => 'Official',
           'email' => 'afolabiofficiel@gmail.com',
           'phone' => '0655555555',
           'birthday' => Carbon::now(),
           'department_id' => 1,
           'created_by' => 1,
           'updated_by' => 1,
           'matricule' => rand(100000, 999999),
           'cnss_number' => rand(100000, 999999),
           'ifu' => rand(100000, 999999),
           'marital_status' => 'Single',
           'sex' => 'M',
           'address' => 'Cotonou Bénin',
           'seniority' => Carbon::now()->format('Y-m-d'),
           'picture_path' => 'https://via.placeholder.com/150',
           'nationality' => 'Béninois',
           'contact_person' => 'Martin ',
           'active' => true,
           'system_access' => true,
       ]);

       if($employee3->system_access){
            $userEmployee = User::updateOrCreate([
                'uuid' => Str::uuid()->toString(),
                'last_name' => $employee3->last_name,
                'first_name' => $employee3->first_name,
                'email' => $employee3->email,
                'password' => Hash::make('F@lb1F@lb1'),
                'is_true_password' => true,
                'email_verified_at' => Carbon::now(),
            ]);

            $userEmployee->assignRole('employee');
       }

    }
    


}
