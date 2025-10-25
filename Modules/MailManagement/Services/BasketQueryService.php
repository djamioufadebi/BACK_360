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
        if ($basket->filter_mode !== 'json' || !is_array($basket->filter_json)) {
            return;
        }

        $user  = auth()->user();
        $rules = $basket->filter_json['current'] ?? $basket->filter_json;

        foreach ($rules as $r) {
            $field = $r['field'] ?? null;
            $op    = $r['op'] ?? '=';
            $val   = $r['value'] ?? null;
            if (!$field) continue;

            // --- gestion spéciale des statuts (visibilité par rôle/affectation) ---
            if ($field === 'status') {
                // 1) normaliser en array
                $vals = is_array($val) ? array_values(array_unique($val)) : [$val];

                // 2) séparer selon les règles
                $presOnly    = ['submitted'];
                $needScope   = ['assigned', 'in_progress', 'completed'];

                $canSee      = [];     // statuts visibles sans contrainte d’affectation
                $scopedVals  = [];     // statuts qui exigent l’affectation

                foreach ($vals as $st) {
                    if (in_array($st, $presOnly, true)) {
                        if ($user && $user->hasAnyRole(['president', 'interim-president'])) {
                            $canSee[] = $st;
                        }
                        // sinon on ne l’ajoute pas (donc invisible)
                    } elseif (in_array($st, $needScope, true)) {
                        $scopedVals[] = $st;
                    } elseif ($st === 'indexed') {
                        // "indexed" = pas de filtre de statut -> on ne met rien ici
                    } else {
                        // tout autre statut "classique"
                        $canSee[] = $st;
                    }
                }

                // 3) appliquer les contraintes
                if (!empty($canSee) || !empty($scopedVals)) {
                    $employeeId = optional($user->target)->id;

                    $qb->where(function ($w) use ($canSee, $scopedVals, $employeeId) {
                        // (A) statuts libres
                        if (!empty($canSee)) {
                            $w->whereIn('status', $canSee);
                        }

                        // (B) statuts qui exigent que l’utilisateur soit dans l’affectation
                        if (!empty($scopedVals)) {
                            $scopeClause = function ($q) use ($scopedVals, $employeeId) {
                                $q->whereIn('status', $scopedVals);

                                // si pas de profil employé, on rend impossible
                                if (!$employeeId) {
                                    $q->whereRaw('1=0');
                                    return;
                                }

                                $q->whereHas('assignments', function ($aq) use ($employeeId) {
                                    // on considère les affectations actives/non terminées
                                    $aq->where('status', '!=', 'completed')
                                        ->where(function ($qq) use ($employeeId) {
                                            $qq->whereHas('employees', fn($x) => $x->where('employees.id', $employeeId))
                                                ->orWhereHas('departments', fn($x) => $x->where('responsible_id', $employeeId))
                                                ->orWhereHas('groups.employees', fn($x) => $x->where('employees.id', $employeeId));
                                        });
                                });
                            };

                            if (!empty($canSee)) {
                                $w->orWhere($scopeClause);
                            } else {
                                $w->where($scopeClause);
                            }
                        }
                    });
                } else {
                    // rien d’autorisable -> 0 résultat
                    $qb->whereRaw('1=0');
                }

                // on passe au rule suivant (ne pas re-appliquer un where('status',...) générique)
                continue;
            }

            // --- filtres "classiques" ---
            switch ($field) {
                case 'priority':
                case 'confidentiality':
                    $qb->where($field, $op, $val);
                    break;

                case 'assigned_to_me':
                    if ($val) {
                        $employeeId = optional($user->target)->id;
                        if ($employeeId) {
                            $qb->whereHas('assignments', function ($aq) use ($employeeId) {
                                $aq->where('status', '!=', 'completed')->where(function ($q) use ($employeeId) {
                                    $q->whereHas('employees', fn($qq) => $qq->where('employees.id', $employeeId))
                                        ->orWhereHas('departments', fn($qq) => $qq->where('responsible_id', $employeeId))
                                        ->orWhereHas('groups.employees', fn($qq) => $qq->where('employees.id', $employeeId));
                                });
                            });
                        } else {
                            $qb->whereRaw('1=0');
                        }
                    }
                    break;

                default:
                    // si tu veux whitelister d’autres champs, tu peux les ajouter ici
                    break;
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
