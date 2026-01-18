<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\HRManagement\Database\Seeders\HRManagementDatabaseSeeder;
use Modules\MailManagement\Database\Seeders\MailManagementDatabaseSeeder;
use Modules\TaskManagement\Database\Seeders\TaskManagementDatabaseSeeder;
use Modules\AccessManagement\Database\Seeders\AccessManagementDatabaseSeeder;
use Modules\AccessManagement\Database\Seeders\EmployeeSeederTableSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
           //modules
           AccessManagementDatabaseSeeder::class,
           MailManagementDatabaseSeeder::class,
           HRManagementDatabaseSeeder::class,
           EmployeeSeederTableSeeder::class,
            //taskManagement
            TaskManagementDatabaseSeeder::class,

           //core
           
           
        ]);
    }
}
