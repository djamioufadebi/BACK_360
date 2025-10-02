<?php

namespace Modules\TaskManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\TaskManagement\Entities\Section;

class SectionSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $section_1 = Section::create([
            'name' => 'A faire aujourd\'hui',
            'description' => 'Section 1',
        ]);

        $section_2 = Section::create([
            'name' => 'A faire dans la semaine',
            'description' => 'Section 2',
        ]);

        $section_3 = Section::create([
            'name' => 'A faire plus tard',
            'description' => 'Section 2',
        ]);

       
    }
}
