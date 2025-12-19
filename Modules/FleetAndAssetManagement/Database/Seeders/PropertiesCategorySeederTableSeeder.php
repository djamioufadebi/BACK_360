<?php

namespace Modules\FleetAndAssetManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Str;

class PropertiesCategorySeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::transaction(function () {

            $parents = [
                'BIENS_DURABLES' => [
                    'name' => 'Les biens durables',
                    'code' => 'BIENS_DURABLES',
                ],
                'FOURNITURES_CONSOMMABLES' => [
                    'name' => 'Fournitures consommables',
                    'code' => 'FOURNITURES_CONSOMMABLES',
                ],
                'CARBURANT' => [
                    'name' => 'Le carburant',
                    'code' => 'CARBURANT',
                ],
            ];

            $parentIds = [];

            foreach ($parents as $key => $parent) {
                $category = DB::table('properties_categories')->updateOrInsert(
                    ['code' => $parent['code']],
                    [
                        'uuid' => Str::uuid(),
                        'name' => $parent['name'],
                        'description' => null,
                        'type' => null,
                        'parent_id' => null,
                        'status' => 'active',
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $parentIds[$key] = DB::table('properties_categories')
                    ->where('code', $parent['code'])
                    ->value('id');
            }

           

            $children = [
                // BIENS DURABLES
                [
                    'name' => 'Matériel de bureau',
                    'code' => 'MATERIEL_BUREAU',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Matériel informatique',
                    'code' => 'MATERIEL_INFORMATIQUE',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Matériel bureautique',
                    'code' => 'MATERIEL_BUREAUTIQUE',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Mobilier de bureau',
                    'code' => 'MOBILIER_BUREAU',
                    'parent' => 'BIENS_DURABLES',
                ],

                // FOURNITURES CONSOMMABLES
                [
                    'name' => 'Papier',
                    'code' => 'PAPIER',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
                [
                    'name' => 'Encres',
                    'code' => 'ENCRES',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
                [
                    'name' => 'Stylos et blocs-notes',
                    'code' => 'STYLOS_BLOCS_NOTES',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
                [
                    'name' => 'Matériel de transport',
                    'code' => 'MATERIEL_TRANSPORT',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
                [
                    'name' => 'Matériel audiovisuel',
                    'code' => 'MATERIEL_AUDIOVISUEL',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
            ];

            foreach ($children as $child) {
                DB::table('properties_categories')->updateOrInsert(
                    ['code' => $child['code']],
                    [
                        'uuid' => Str::uuid(),
                        'name' => $child['name'],
                        'description' => null,
                        'type' => null,
                        'parent_id' => $parentIds[$child['parent']],
                        'status' => 'active',
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });
    }
}
