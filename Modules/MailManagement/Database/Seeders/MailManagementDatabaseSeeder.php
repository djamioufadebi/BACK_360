<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Database\Seeders\BasketSeederTableSeeder;
use Modules\MailManagement\Database\Seeders\MailNatureSeederTableSeeder;
use Modules\MailManagement\Database\Seeders\MailActionsSeederTableSeeder;

class MailManagementDatabaseSeeder extends Seeder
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
            MailNatureSeederTableSeeder::class,
            MailActionsSeederTableSeeder::class,
            BasketSeederTableSeeder::class,
        ]);

    }
}
