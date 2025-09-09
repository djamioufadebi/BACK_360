<?php

namespace Modules\HRManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\AccessManagement\Entities\Role;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Modules\HRManagement\Database\Factories\EmployeeFactory;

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

        // Create a single employee with specific attributes
        EmployeeFactory::new()->create([
            'last_name' => 'Doe',
            'first_name' => 'John',
            'phone' => '+212666666666',
            'birthday' => '1990-01-01',
            'email' => 'john.doe@inov360.com',
            'department_id' => 1,
            'roles' => [Role::where('name', 'human-resource')->first()->id],
            'created_by' => 1,
            'updated_by' => 1,
            'matricule' => '1000',
            'cnss_number' => '1000',
            'ifu' => '1000',
            'marital_status' => 'single',
            'sex' => 'male',
            'address' => 'Address',
            'seniority' => '1000',
            'picture_path' => 'picture_path',
            'nationality' => 'Moroccan',
            'contact_person' => 'Contact Person',
            'active' => 1,
            'system_access' => 1,
        ]);
        
        // Create additional random employees
        EmployeeFactory::new()->count(4)->create();
    }
}
