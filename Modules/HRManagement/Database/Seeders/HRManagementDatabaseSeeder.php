<?php

namespace Modules\HRManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Database\Seeders\DepartmentsSeederTableSeeder;
use Modules\HRManagement\Database\Seeders\EmployeeSeederTableSeeder;

class HRManagementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call([
            DepartmentsSeederTableSeeder::class,
           // EmployeeSeederTableSeeder::class,
        ]);
    }
}
