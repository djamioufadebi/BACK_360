<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\Basket;

class BasketSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run(): void
    {
        Model::unguard();
        $system = [
            [
                'code'=>'indexed',
                'label'=>'Tous les courriers',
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
                'code'=>'draft',
                'label'=>'Brouillon',
                'status'=>'draft',
                'scope'=>'both',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'draft'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'submitted',
                'label'=>'Soumis',
                'status'=>'submitted',
                'scope'=>'both',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'submitted'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'submitted',
                'label'=>'Soumis en attente',
                'status'=>'submitted',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'submitted'
                        ]
                    ]
                ],
            ],
             [
                'code'=>'assigned',
                'label'=>'À traiter ',
                'status'=>'assigned',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'assigned'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'in_progress',
                'label'=>'En cours de traitement',
                'status'=>'in_progress',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'in_progress'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'completed',
                'label'=>'Terminés',
                'status'=>'completed',
                'scope'=>'both',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'completed'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'reassigned',
                'label'=>'Reaffectés',
                'status'=>'reassigned',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'reassigned'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'returned',
                'label'=>'Retournés',
                'status'=>'returned',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'returned'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'archived',
                'label'=>'Archivés',
                'status'=>'archived',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'archived'
                        ]
                    ]
                ],
            ],
            [
                'code'=>'sent',
                'label'=>'Envoyés',
                'status'=>'sent',
                'scope'=>'current',
                'filter_json'=>[
                    'current'=>[
                        [
                            'field'=>'status',
                            'op'=>'=','value'=>'sent'
                        ]
                    ]
                ],
            ],
        ];

        foreach ($system as $i => $row) {
            Basket::updateOrCreate(
                ['code' => $row['code']],
                [
                    'uuid'        => (string) Str::uuid(),
                    'label'       => $row['label'],
                    'type'        => 'system',
                    'filter_mode' => 'json',
                    'filter_json' => $row['filter_json'],
                    'scope'       => $row['scope'],
                    'options'     => ['sort'=>[['field'=>'id','dir'=>'desc']]],
                    'is_active'   => true,
                    'order_index' => $i+1,
                    'created_by'  => 1,
                ]
            );
        }
    }
}
