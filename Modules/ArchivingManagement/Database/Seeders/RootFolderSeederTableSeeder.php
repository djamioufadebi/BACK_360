<?php

namespace Modules\ArchivingManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Department;
use Modules\ArchivingManagement\Entities\Folder;

class RootFolderSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // On crée un dossier racine global (option 1)
        Folder::firstOrCreate(
            ['name' => 'Dossier Racine Global', 'parent_id' => null],
            ['created_by' => 1] // Mettez l'ID d'un utilisateur admin
        );

        // OU on crée un dossier racine par département (option 2, plus flexible)
        $departments = Department::all();
        foreach ($departments as $department) {
            Folder::firstOrCreate(
                [
                    'name' => 'Racine - ' . $department->name, 
                    'parent_id' => null,
                    'department_id' => $department->id
                ],
                ['created_by' => 1] // Mettez l'ID d'un utilisateur admin
            );
        }
    }
}
