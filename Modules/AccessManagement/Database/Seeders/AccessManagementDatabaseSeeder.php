<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class AccessManagementDatabaseSeeder extends Seeder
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
            RolesAndPermissionsSeeder::class,
            AdminSeeder::class,
            PresidentSeederTableSeeder::class,
        ]);

        Model::reguard();
    }
}
