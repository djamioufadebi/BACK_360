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

        DB::table('departments')->insert([
            'uuid' => Str::uuid(),
            'name' => 'IT Department',
            'description' => 'Département en charge des technologies de l\'information.',
            'department_manager' => 'Alice Smith',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
