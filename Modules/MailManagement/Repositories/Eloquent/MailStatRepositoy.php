<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Carbon\Carbon;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Enums\MailItemType;

class MailStatRepositoy 
{
    public function getTasksStats($user, array $options = []): array
    {

       $limit = (int) ($options['limit'] ?? config('dashboard.latest_limit', 10));

       $now        = Carbon::now();
        $employeeId = optional($user->target)->id;

        //L'administrateur quand le role est admin ou president voit tous les courriers peut importe le statut, sinon il voit uniquement ses propres courriers
        // Vérification du rôle de l'utilisateur
        //view_all_mailitems
        $canViewAllMailItems = $user->hasPermissionTo('view_all_mailitems');
        $isAdmin = $user->hasAnyRole(['admin', 'president']);
        
        if ( $canViewAllMailItems) {
            $base = MailItem::query();
        } else {
            // Autres utilisateurs voir uniquement leurs courriers
            $base = MailItem::query()->where(function ($q) use ($user, $employeeId) {
                $q->where('created_by', $user->id);
                if ($employeeId) {
                    $q->orWhereHas('assignments.employees', fn($a) => $a->whereKey($employeeId))
                      ->orWhereHas('assignments.departments', fn($d) => $d->where('departments.responsible_id', $employeeId))
                      ->orWhereHas('assignments.groups', function ($g) use ($employeeId) {
                          $g->whereHas('employees', fn($e) => $e->whereKey($employeeId));
                      });
                }
            });
        }
        
        $base = MailItem::query()->where(function ($q) use ($user, $employeeId, $canViewAllMailItems) {
            $q->where('created_by', $user->id);
            if ($employeeId && !$canViewAllMailItems) {
                $q->orWhereHas('assignments.employees', fn($a) => $a->whereKey($employeeId))
                  ->orWhereHas('assignments.departments', fn($d) => $d->where('departments.responsible_id', $employeeId))
                  ->orWhereHas('assignments.groups', function ($g) use ($employeeId) {
                      $g->whereHas('employees', fn($e) => $e->whereKey($employeeId));
                  });
            }
        });

        $overdueScope = function ($qa) use ($now) {
            $qa->where('status', '!=', 'completed')
               ->whereNotNull('deadline')
               ->where('deadline', '<', $now);
        };

        $total = (clone $base)->count();

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $indexe   = $total;
        $soumis   = (int) ($byStatus['submitted'] ?? 0);
        $assigne  = (int) ($byStatus['assigned']  ?? 0);
        $termines = (int) ($byStatus['completed'] ?? 0);

        // Catégories dérivées
        $entryStatuses = ['indexed', 'submitted', 'pending_validation', 'assigned'];

        $aTraiter = (clone $base)
            ->whereIn('status', $entryStatuses)
            ->whereDoesntHave('assignments', $overdueScope)
            ->count();

        $enCours = (clone $base)
            ->where('status', 'in_progress')
            ->whereDoesntHave('assignments', $overdueScope)
            ->count();

        $enRetard = (clone $base)
            ->where('status', '!=', 'completed')
            ->whereHas('assignments', $overdueScope)
            ->count();

        // Items (liste ou pagination)
        $selectCols = ['uuid','subject','status','mail_type','mail_date','date_received','created_at'];
        $paginate   = (bool)($options['paginate'] ?? false);

        if ($paginate) {
            $perPage   = (int)($options['per_page'] ?? 25);
            $page      = (int)($options['page'] ?? 1);
            $paginator = (clone $base)->select($selectCols)->orderByDesc('created_at')
                ->paginate($perPage, ['*'], 'page', $page);

            $items = collect($paginator->items())->map(fn($m) => [
                'uuid'          => $m->uuid,
                'subject'       => $m->subject,
                'status'        => method_exists(MailStatus::class, 'getLabel') ? MailStatus::getLabel($m->status) : $m->status,
                'mail_type'     => method_exists(MailItemType::class, 'getLabel') ? MailItemType::getLabel($m->mail_type) : $m->mail_type,
                'mail_date'     => optional($m->mail_date)->toDateTimeString(),
                'date_received' => optional($m->date_received)->toDateTimeString(),
                'created_at'    => optional($m->created_at)->toDateTimeString(),
            ])->all();

        } else {
            $items = (clone $base)->select($selectCols)->orderByDesc('created_at')->get()
                ->map(fn($m) => [
                    'uuid'          => $m->uuid,
                    'subject'       => $m->subject,
                    'status'        => method_exists(MailStatus::class, 'getLabel') ? MailStatus::getLabel($m->status) : $m->status,
                    'mail_type'     => method_exists(MailItemType::class, 'getLabel') ? MailItemType::getLabel($m->mail_type) : $m->mail_type,
                    'mail_date'     => optional($m->mail_date)->toDateTimeString(),
                    'date_received' => optional($m->date_received)->toDateTimeString(),
                    'created_at'    => optional($m->created_at)->toDateTimeString(),
                ])->all();
        }

        return [
            'counts' => [
                'indexe'                 => $indexe,  
                'soumis'                 => $soumis,
                'assigne'                => $assigne,
                'a_traiter'              => $aTraiter,
                'en_cours_de_traitement' => $enCours,
                'en_retard'              => $enRetard,
                'termines'               => $termines,
                'total'                  => $total,  
            ],
            'items' => $items,
        ];
    }

    private function zeroStats(int $limit): array
    {
        return [
            'total'     => 0,
            'completed' => 0,
            'pending'   => 0,
            'overdue'   => 0,
            'latest'    => [],
        ];
    }
}