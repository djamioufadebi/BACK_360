<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Support\Carbon;
use Modules\MailManagement\Enums\MailStatus;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailItemType;

class MailItemStatRepository
{
    public function getMailStats($user, array $options = []): array
    {
        $limit     = (int) ($options['limit'] ?? config('dashboard.latest_limit', 10));
        $now       = Carbon::now();
        $target     = $user->target()->with('department')->first();
        $employeeId = $target?->id;

        $canViewAll = $user->hasPermissionTo('view_all_mailitems') || $user->hasAnyRole(['admin', 'president']);

        // BASE QUERY UNIQUE 
        $base = MailItem::query();

        if (!$canViewAll && $employeeId) {
            $base->where(function ($q) use ($user, $employeeId) {
                $q->where('created_by', $user->id)
                    ->orWhereHas('assignments.employees', function($q) use ($employeeId) {
                        $q->whereKey($employeeId);
                    })
                    ->orWhereHas('assignments.departments', function($q) use ($employeeId) {
                        $q->where('responsible_id', $employeeId);
                    })
                    ->orWhereHas('assignments.groups.employees', function($q) use ($employeeId) {
                        $q->whereKey($employeeId);
                    });
            });
        }

        // Scope réutilisable pour les retards
        $overdueScope = function($q) use ($now) {
            $q->where('status', '!=', MailStatus::COMPLETED)
                ->whereNotNull('deadline')
                ->where('deadline', '<', $now);
        };

        // Stats en 3 requêtes max (au lieu de 8+)
        $total = $base->count();

        $byStatus = $base->clone()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $counts = [
            'total'                  => $total,
            'indexe'                 => $total,
            'soumis'                 => $byStatus[MailStatus::SUBMITTED] ?? 0,
            'assigne'                => $byStatus[MailStatus::ASSIGNED] ?? 0,
            'termines'               => $byStatus[MailStatus::COMPLETED] ?? 0,
            'a_traiter'              => $base->clone()
                ->whereIn('status', [
                    MailStatus::ASSIGNED,
                ])
                ->whereDoesntHave('assignments', $overdueScope)
                ->count(),

            'en_cours_de_traitement' => $base->clone()
                ->where('status', MailStatus::IN_PROGRESS)
                ->whereDoesntHave('assignments', $overdueScope)
                ->count(),

            'en_retard'              => $base->clone()
                ->where('status', '!=', MailStatus::COMPLETED)
                ->whereHas('assignments', $overdueScope)
                ->count(),
        ];

        // === Liste des courriers (pagination ou limit) ===
        $select = ['uuid', 'subject', 'status', 'mail_type', 'mail_date', 'date_received', 'created_at'];
        $query  = $base->clone()->select($select)->latest('created_at');

        if ($options['paginate'] ?? false) {
            $perPage = $options['per_page'] ?? 25;
            $items   = $query->paginate($perPage);
            $items   = $items->through(function ($item) {
                return $this->transformItem($item);
            });
        } else {
            $items = $query->take($limit)->get()->map(function ($item) {
                return $this->transformItem($item);
            });
        }

        return [
            'counts' => $counts,
            'items'  => $items,
            'meta'   => $options['paginate'] ?? false ? [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'total'        => $items->total(),
                'per_page'     => $items->perPage(),
            ] : null,
        ];
    }

    /**
     * Transforme un MailItem en format API propre
     */
    private function transformItem(MailItem $mail): array
    {
        return [
            'uuid'          => $mail->uuid,
            'subject'       => $mail->subject,
            'status'        => MailStatus::getLabel($mail->status) ?? $mail->status,
            'mail_type'     => MailItemType::getLabel($mail->mail_type) ?? $mail->mail_type,
            'mail_date'     => $mail->mail_date?->toDateTimeString(),
            'date_received' => $mail->date_received?->toDateTimeString(),
            'created_at'    => $mail->created_at->toDateTimeString(),
            'deadline'      => $mail->deadline?->toDateString(),
        ];
    }
}
