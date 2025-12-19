<?php

namespace Modules\FleetAndAssetManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\FleetAndAssetManagement\Database\Seeders\PropertiesCategorySeederTableSeeder;

class FleetAndAssetManagementDatabaseSeeder extends Seeder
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
            PropertiesCategorySeederTableSeeder::class,
        ]);
    }
}
