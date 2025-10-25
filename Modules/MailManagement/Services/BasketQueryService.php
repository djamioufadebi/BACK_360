<?php

namespace Modules\MailManagement\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Modules\MailManagement\Entities\Basket;
use Modules\MailManagement\Entities\MailItem;

class BasketQueryService
{
    public function buildQuery(Basket $basket): Builder
    {
        $qb = MailItem::query();

        if ($basket->scope === 'history' || $basket->scope === 'both') {
            $qb->whereHas('historyLogs', function (Builder $h) use ($basket) {
                $this->applyHistoryRules($h, $basket);
            });
        }

        if ($basket->scope === 'current' || $basket->scope === 'both') {
            $this->applyCurrentRules($qb, $basket);
        }

        $this->applyOptions($qb, $basket);
        return $qb->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }

    protected function applyCurrentRules(Builder $qb, Basket $basket): void
    {
        if ($basket->filter_mode === 'json' && is_array($basket->filter_json)) {
            $rules = $basket->filter_json['current'] ?? $basket->filter_json;
            foreach ($rules as $r) {
                $field = $r['field'] ?? null;
                $op    = $r['op'] ?? '=';
                $val   = $r['value'] ?? null;

                if ($field === 'status')           $qb->where('status', $op, $val);
                if ($field === 'priority')         $qb->where('priority', $op, $val);
                if ($field === 'confidentiality')  $qb->where('confidentiality', $op, $val);

                if ($field === 'assigned_to_me' && $val) {
                    $employeeId = optional(auth()->user()->target)->id;
                    if ($employeeId) {
                        $qb->whereHas('assignments', function ($aq) use ($employeeId) {
                            $aq->where('status', '!=', 'completed')->where(function ($q) use ($employeeId) {
                                $q->whereHas('employees', fn($qq) => $qq->where('employees.id', $employeeId))
                                    ->orWhereHas('departments', fn($qq) => $qq->where('responsible_id', $employeeId))
                                    ->orWhereHas('groups.employees', fn($qq) => $qq->where('employees.id', $employeeId));
                            });
                        });
                    }
                }
            }
        }
    }

    protected function applyHistoryRules(Builder $h, Basket $basket): void
    {
        if ($basket->filter_mode === 'json' && is_array($basket->filter_json)) {
            $rules = $basket->filter_json['history'] ?? [];
            foreach ($rules as $r) {
                if (($r['field'] ?? null) === 'action') {
                    $h->whereIn('action_code', (array) $r['value']);
                }
                if (($r['field'] ?? null) === 'done_by_me' && $r['value']) {
                    $h->where('done_by', auth()->id());
                }
                if (($r['field'] ?? null) === 'done_at_from') $h->where('done_at', '>=', $r['value']);
                if (($r['field'] ?? null) === 'done_at_to')   $h->where('done_at', '<=', $r['value']);
            }
        }
    }

    protected function applyOptions(Builder $qb, Basket $basket): void
    {
        $opts = $basket->options ?? [];
        if (!empty($opts['sort'])) {
            foreach ($opts['sort'] as $s) {
                $qb->orderBy($s['field'], $s['dir'] ?? 'asc');
            }
        } else {
            $qb->latest('id');
        }
    }

    /** Mode SQL avancé. $basket->filter_sql doit retourner des "id" de mail_items. */
    public function runSql(Basket $basket)
    {
        $bindings = [
            'current_user_id'      => auth()->id(),
            'current_employee_id'  => optional(auth()->user()->target)->id,
            'current_department_id' => optional(optional(auth()->user()->target)->department)->id,
        ];
        $ids = collect(DB::select($basket->filter_sql, $bindings))->pluck('id')->take(2000);

        return MailItem::query()->whereIn('id', $ids)->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }
}
