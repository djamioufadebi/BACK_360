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
    // public function run()
    // {
    //     Model::unguard();

    //     // 1) À traiter (courant)
    //     Basket::create([
    //         'uuid'        => (string) Str::uuid(),
    //         'code'        => 'in_process',
    //         'label'       => 'À traiter',
    //         'type'        => 'system',
    //         'scope'       => 'current',
    //         'filter_mode' => 'json',
    //         'filter_json' => [
    //             'current' => [
    //                 ['field' => 'status', 'op' => '=', 'value' => 'assigned'],
    //                 ['field' => 'assigned_to_me', 'op' => '=', 'value' => true],
    //             ]
    //         ],
    //         'options'     => ['sort' => [['field' => 'priority', 'dir' => 'desc'], ['field' => 'id', 'dir' => 'desc']]],
    //         'created_by'  => 1,
    //     ]);

    //     // 2) Courriers que j’ai traités (historique)
    //     Basket::create([
    //         'uuid'        => (string) Str::uuid(),
    //         'code'        => 'processed_by_me',
    //         'label'       => 'Courriers que j’ai traités',
    //         'type'        => 'system',
    //         'scope'       => 'history',
    //         'filter_mode' => 'json',
    //         'filter_json' => [
    //             'history' => [
    //                 ['field' => 'action', 'value' => ['TREATMENT_STORED', 'VALIDATED', 'CLOSED']], // tes codes
    //                 ['field' => 'done_by_me', 'value' => true],
    //             ]
    //         ],
    //         'options'     => ['sort' => [['field' => 'id', 'dir' => 'desc']]],
    //         'created_by'  => 1,
    //     ]);

    //     // 3) Variante SQL (avancée)
    //     Basket::create([
    //         'uuid'        => (string) Str::uuid(),
    //         'code'        => 'processed_by_me_sql',
    //         'label'       => 'Traités par moi (SQL)',
    //         'type'        => 'system',
    //         'scope'       => 'history',
    //         'filter_mode' => 'sql',
    //         'filter_sql'  => "
    //             SELECT DISTINCT m.id
    //             FROM mail_items m
    //             JOIN mail_history_logs h ON h.mail_id = m.id
    //             WHERE h.done_by = :current_user_id
    //               AND h.action_code IN ('VALIDATED','CLOSED','TREATMENT_STORED')
    //             ORDER BY h.done_at DESC
    //             LIMIT 2000
    //         ",
    //         'options'     => ['sort' => [['field' => 'id', 'dir' => 'desc']]],
    //         'created_by'  => 1,
    //     ]);
    // }
    public function run(): void
    {
        Model::unguard();
        $system = [
            ['code'=>'all_indexed','label'=>'Tous les courriers','status'=>'indexed'],
            ['code'=>'submitted','label'=>'Soumis','status'=>'submitted'],
            ['code'=>'assigned','label'=>'Affectés','status'=>'assigned'],
            ['code'=>'in_progress','label'=>'En cours','status'=>'in_progress'],
            ['code'=>'pending_validation','label'=>'En validation','status'=>'pending_validation'],
            ['code'=>'completed','label'=>'Clôturés','status'=>'completed'],
            ['code'=>'reassigned','label'=>'Reaffectés','status'=>'reassigned'],
            ['code'=>'returned','label'=>'Retournés','status'=>'returned'],
            ['code'=>'closed','label'=>'Clôturés','status'=>'closed'],
            ['code'=>'archived','label'=>'Archivés','status'=>'archived'],
        ];

        foreach ($system as $i => $row) {
            Basket::updateOrCreate(
                ['code' => $row['code']],
                [
                    'uuid'        => (string) Str::uuid(),
                    'label'       => $row['label'],
                    'type'        => 'system',
                    'scope'       => 'current',
                    'filter_mode' => 'json',
                    'filter_json' => [
                        'current' => [
                            ['field'=>'status','op'=>'=','value'=>$row['status']],
                        ]
                    ],
                    'options'     => ['sort'=>[['field'=>'id','dir'=>'desc']]],
                    'is_active'   => true,
                    'order_index' => $i+1,
                    'created_by'  => 1,
                ]
            );
        }

        Basket::updateOrCreate(
            ['code' => 'to_process_me'],
            [
                'uuid'        => (string) Str::uuid(),
                'label'       => 'À traiter (moi)',
                'type'        => 'system',
                'scope'       => 'current',
                'filter_mode' => 'json',
                'filter_json' => [
                    'current' => [
                        ['field'=>'status','op'=>'=','value'=>'assigned'],
                        ['field'=>'assigned_to_me','op'=>'=','value'=>true],
                    ]
                ],
                'options'     => ['sort'=>[['field'=>'priority','dir'=>'desc'],['field'=>'id','dir'=>'desc']]],
                'is_active'   => true,
                'order_index' => 10,
                'created_by'  => 1,
            ]
        );

        Basket::updateOrCreate(
            ['code' => 'processed_by_me'],
            [
                'uuid'        => (string) Str::uuid(),
                'label'       => 'Traités par moi',
                'type'        => 'system',
                'scope'       => 'history',
                'filter_mode' => 'json',
                'filter_json' => [
                    'history' => [
                        ['field'=>'action','value'=>['TREATMENT_STORED','TREATMENT_VALIDATED','CLOSED','REASSIGNED','ASSIGNED']],
                        ['field'=>'done_by_me','value'=>true],
                    ]
                ],
                'options'     => ['sort'=>[['field'=>'id','dir'=>'desc']]],
                'is_active'   => true,
                'order_index' => 20,
                'created_by'  => 1,
            ]
        );
    }
}
