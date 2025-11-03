<?php

namespace Modules\DashboardManagement\Providers;

use App\Models\User;
use Carbon\Carbon;
use Modules\MailManagement\Entities\MailItem;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class MailStatsProvider implements DashboardStatsProviderInterface
{
    public function key(): string
    {
        return 'mails';
    }

    public function supports(User $user): bool
    {
        return (bool) $user;
    }

    public function stats(User $user, array $options = []): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);
        $now   = Carbon::now();

        // l'employé rattaché à l'utilisateur (peut être null)
        $employeeId = optional($user->target)->id;

        // Visibilité : créés par l'utilisateur OU assignés à l'employé OU
        // départements dont l'employé est responsable (via assignments)
        $base = MailItem::query()->where(function ($q) use ($user, $employeeId) {
            $q->where('created_by', $user->id);

            if ($employeeId) {
                $q->orWhereHas('assignments.employees', function ($a) use ($employeeId) {
                    $a->where('employees.id', $employeeId);
                })
                ->orWhereHas('assignments.departments', function ($d) use ($employeeId) {
                    $d->where('departments.responsible_id', $employeeId);
                });
            }
        });

        $total      = (clone $base)->count();
        $completed  = (clone $base)->where('status', 'completed')->count();
        $inProgress = (clone $base)->where('status', 'in_progress')->count();

        // "A traiter" = états d’attente / file d’entrée (ajuste si besoin)
        $toProcess  = (clone $base)->whereIn('status', [
            'indexed','submitted','pending_validation','assigned'
        ])->count();

        // "En retard" = au moins UNE assignment non terminée dont la deadline est passée
        $overdue = (clone $base)
            ->where('status', '!=', 'completed')
            ->whereHas('assignments', function ($qa) use ($now) {
                $qa->where('status', '!=', 'completed')
                   ->whereNotNull('deadline')
                   ->where('deadline', '<', $now);
            })
            ->count();

        $latest = (clone $base)
            ->select(['uuid','subject','status','date_received','created_at'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn ($m) => [
                'uuid'          => $m->uuid,
                'subject'       => $m->subject,
                'status'        => $m->status,
                'date_received' => optional($m->date_received)->toDateTimeString(),
                'created_at'    => optional($m->created_at)->toDateTimeString(),
            ])
            ->all();

        // Ordre demandé par le front (camembert "Courriers")
        $chartLabels = ['Terminés','En cours','En retard','A traiter'];
        $chartSeries = [$completed, $inProgress, $overdue, $toProcess];

        return [
            'counts' => [
                'total'       => $total,
                'completed'   => $completed,
                'in_progress' => $inProgress,
                'overdue'     => $overdue,
                'to_process'  => $toProcess,
            ],
            'chart' => [
                'labels' => $chartLabels,
                'series' => $chartSeries,
            ],
            'latest' => $latest,
        ];
    }
}
