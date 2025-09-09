<?php

namespace Modules\HRManagement\Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class DepartmentsSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::table('departments')->insertOrIgnore([
            'uuid' => Str::uuid(),
            'name' => 'IT Department',
            'description' => 'IT Department',
            'parent_id' => null,
        ]);

        DB::table('departments')->insertOrIgnore([
            'uuid' => Str::uuid(),
            'name' => 'HR Department',
            'description' => 'HR Department',
            'parent_id' => null,
        ]);
    }
}
