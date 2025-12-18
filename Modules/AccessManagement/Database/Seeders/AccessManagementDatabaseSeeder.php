<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\AccessManagement\Database\Seeders\GroupSeedeerTableSeeder;
use Modules\AccessManagement\Database\Seeders\EmployeeSeederTableSeeder;
use Modules\AccessManagement\Database\Seeders\EmployeeSeedeerTableSeeder;
use Modules\AccessManagement\Database\Seeders\PresidentSeederTableSeeder;
use Modules\AccessManagement\Database\Seeders\DepartmentSeedeerTableSeeder;
use Modules\AccessManagement\Database\Seeders\BasketSeederTableSeederTableSeeder;
//use Modules\AccessManagement\Database\Seeders\PresidentSeederTableSeeder;

class AccessManagementDatabaseSeeder extends Seeder
{
    
    public function run()
    {
         Model::unguard();

        $this->call([
            RolesAndPermissionsSeeder::class,
            AuditPermissionTableSeeder::class,
            AdminSeeder::class,
            //DepartmentSeedeerTableSeeder::class,
            //PresidentSeederTableSeeder::class,
            EmployeeSeederTableSeeder::class,

            //GroupSeedeerTableSeeder::class,
            //PresidentSeederTableSeeder2::class,
        ]);
    }
}
