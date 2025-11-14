<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\Basket;

class BasketSeederTableSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();
        DB::statement('TRUNCATE TABLE baskets RESTART IDENTITY CASCADE');
        $system = [
            // [
            //     'code'=>'indexed',
            //     'label'=>'Tous les courriers',
            //     'scope'=>'both',
            //     'filter_json'=>[
            //         'current'=>[
            //             [
            //                 'field'=>'status',
            //                 'op'=>'=','value'=>'indexed'
            //             ]
            //         ]
            //     ],
            //     'status'=>'indexed'
            // ],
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
                'code' => 'submitted',
                'label' => 'Soumis en attente',
                'status' => 'submitted',
                'scope' => 'current',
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
                'label' => 'En cours de traitement',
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
                'code' => 'draft',
                'label' => 'Départ en attente',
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

            // [
            //     'code'=>'returned',
            //     'label'=>'Retournés',
            //     'status'=>'returned',
            //     'scope'=>'current',
            //     'filter_json'=>[
            //         'current'=>[
            //             [
            //                 'field'=>'status',
            //                 'op'=>'=','value'=>'returned'
            //             ]
            //         ]
            //     ],
            // ],
            // [
            //     'code'=>'archived',
            //     'label'=>'Archivés',
            //     'status'=>'archived',
            //     'scope'=>'current',
            //     'filter_json'=>[
            //         'current'=>[
            //             [
            //                 'field'=>'status',
            //                 'op'=>'=','value'=>'archived'
            //             ]
            //         ]
            //     ],
            // ],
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
            Basket::create([
                'uuid'        => (string) Str::uuid(),
                'code'        => $row['code'],
                'label'       => $row['label'],
                'status'      => $row['status'],
                'type'        => 'system',
                'scope'       => $row['scope'],
                'filter_mode' => 'json',
                'filter_json' => $row['filter_json'],
                'options'     => ['sort' => [['field' => 'id', 'dir' => 'desc']]],
                'is_active'   => true,
                'order_index' => $i + 1,
                'created_by'  => 1,
            ]);
        }
    }
}
