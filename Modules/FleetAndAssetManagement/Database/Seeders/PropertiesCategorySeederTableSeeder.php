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
                    'code' => 'MAB',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Matériel informatique',
                    'code' => 'MAI',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Mobilier de bureau',
                    'code' => 'MOB',
                    'parent' => 'BIENS_DURABLES',
                ],

                //aménagement de bureau (AMAG), logiciel (LOG), matériels et outillages (MAO) et terrain (TER)
                [
                    'name' => 'Logiciel',
                    'code' => 'LOG',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Aménagement de bureau',
                    'code' => 'AMAG',
                    'parent' => 'BIENS_DURABLES',
                ],
                //matériels et outillages
                [
                    'name' => 'Matériels et outillages',
                    'code' => 'MAO',
                    'parent' => 'BIENS_DURABLES',
                ],
                [
                    'name' => 'Terrain',
                    'code' => 'TER',
                    'parent' => 'BIENS_DURABLES',
                ],

                // FOURNITURES CONSOMMABLES
                // [
                //     'name' => 'Papier',
                //     'code' => 'PAPIER',
                //     'parent' => 'FOURNITURES_CONSOMMABLES',
                // ],
                // [
                //     'name' => 'Encres',
                //     'code' => 'ENCRES',
                //     'parent' => 'FOURNITURES_CONSOMMABLES',
                // ],
                // [
                //     'name' => 'Stylos et blocs-notes',
                //     'code' => 'STYLOS_BLOCS_NOTES',
                //     'parent' => 'FOURNITURES_CONSOMMABLES',
                // ],
                [
                    'name' => 'Matériel de transport',
                    'code' => 'MATR',
                    'parent' => 'FOURNITURES_CONSOMMABLES',
                ],
                [
                    'name' => 'Matériel audiovisuel',
                    'code' => 'MAAV',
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
