<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\Basket;
use App\Models\User; // N'oubliez pas d'importer le modèle User

class BasketSeederTableSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        
        // Récupération d'un utilisateur existant
        $user = User::first();
        $creatorId = $user ? $user->id : null;

        $system = [
            [
                'code'=>'indexed_incoming',
                'label'=>'Arrivé indexés',
                'scope'=>'both',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'indexed'
                        ]
                    ]
                ],
                'status'=>'indexed'
            ],
            [
                'code' => 'assigned',
                'label' => 'À traiter ',
                'status' => 'assigned',
                'scope' => 'current',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'assigned'
                        ]
                    ]
                ],
            ],
            [
                'code' => 'submitted',
                'label' => 'Soumis',
                'status' => 'submitted',
                'scope' => 'both',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'submitted'
                        ]
                    ]
                ],
            ],
            [
                'code' => 'in_progress',
                'label' => 'En traitement',
                'status' => 'in_progress',
                'scope' => 'current',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'in_progress'
                        ]
                    ]
                ],
            ],
            [
                'code' => 'completed',
                'label' => 'Terminés',
                'status' => 'completed',
                'scope' => 'both',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'completed'
                        ]
                    ]
                ],
            ],
            [
                'code' => 'draft',
                'label' => 'Départ Brouillon',
                'status' => 'draft',
                'scope' => 'both',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'draft'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'indexed_outgoing',
                'label'=>'Départ indexés',
                'scope'=>'both',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'indexed'
                        ]
                    ]
                ],
                'status'=>'indexed'
            ],
            [
                'code' => 'sent',
                'label' => 'Envoyés',
                'status' => 'sent',
                'scope' => 'current',
                'filter_json' => [
                    'current' => [
                        [
                            'field' => 'status',
                            'op' => '=',
                            'value' => 'sent'
                        ]
                    ]
                ],
            ],
        ];

        foreach ($system as $i => $row) {
            // Utilisation de updateOrCreate pour éviter les doublons si on relance le seed
            Basket::updateOrCreate(
                ['code' => $row['code']], // Critère de recherche unique
                [
                    'uuid'        => (string) Str::uuid(),
                    'label'       => $row['label'],
                    'type'        => 'system',
                    'scope'       => $row['scope'],
                    'filter_mode' => 'json',
                    'filter_json' => $row['filter_json'],
                    'options'     => ['sort' => [['field' => 'id', 'dir' => 'desc']]],
                    'is_active'   => true,
                    'order_index' => $i + 1,
                    'created_by'  => $creatorId, 
                ]
            );
        }
    }
}