<?php

namespace Modules\MailManagement\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\Basket;
use Modules\MailManagement\Entities\MailItem;

class BasketQueryService
{
    public function buildQuery(Basket $basket): Builder
    {
        $query = MailItem::query();
        if ($basket->scope === 'history' || $basket->scope === 'both') {
            $query->whereHas('historyLogs', function (Builder $h) use ($basket) {
                $this->applyHistoryRules($h, $basket);
            });
        }

        if ($basket->scope === 'current' || $basket->scope === 'both') {
            $this->applyCurrentRules($query, $basket);
        }

        $this->applyOptions($query, $basket);

        return $query->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }

    protected function applyCurrentRules(Builder $qb, Basket $basket): void
    {
        if ($basket->filter_mode !== 'json' || ! is_array($basket->filter_json)) {
            return;
        }

        $user = auth()->user();
        // user a la permission view_indexed_basket
        $canSeeIndexed = $user && $user->hasPermissionTo('view_indexed_basket');
        $isPresident = $user && $user->hasAnyRole(['president', 'interim-president']);
        $rules = $basket->filter_json['current'] ?? $basket->filter_json;

        foreach ($rules as $rule) {
            $field = $rule['field'] ?? null;
            $op = $rule['op'] ?? '=';
            $val = $rule['value'] ?? null;
            if (! $field) {
                continue;
            }

            if ($field === 'status') {
                $vals = is_array($val) ? array_values(array_unique($val)) : [$val];

                $user = auth()->user();
                $canSeeIndexed = $user && $user->hasPermissionTo('view_indexed_basket');
                $isPresident = $user && $user->hasAnyRole(['president', 'interim-president']);
                $employeeId = optional($user->target)->id;

                $canSee = [];
                $scopedVals = [];
                $presOnly = ['submitted'];
                $needScope = ['assigned', 'in_progress', 'returned', 'completed'];
                $indexedOnly = in_array('indexed', $vals, true);

                foreach ($vals as $st) {
                    if ($st === 'indexed') {
                        continue;
                    } // traité après
                    if (in_array($st, $presOnly, true)) {
                        if ($isPresident) {
                            $canSee[] = $st;
                        }
                    } elseif (in_array($st, $needScope, true)) {
                        $scopedVals[] = $st;
                    } else {
                        $canSee[] = $st;
                    }
                }

                $qb->where(function ($w) use ($canSee, $scopedVals, $indexedOnly, $isPresident, $user, $canSeeIndexed, $basket, $employeeId) {
                    $hasCondition = false;

                    // === 1. CAS "INDEXED" → on ajoute le filtre mail_type selon la bannette ===
                    if ($indexedOnly) {
                        $w->where('status', 'indexed');

                        // on regarde le code de la bannette
                        if ($basket->code === 'indexed_incoming') {
                            $w->where('mail_type', 'incoming');
                        } elseif ($basket->code === 'indexed_outgoing') {
                            $w->where('mail_type', 'outgoing');
                        }
                        // sinon : les deux (cas par défaut ou ancien code 'indexed')

                        // Permissions : président ou permission spéciale voit tout
                        if (! ($isPresident || $canSeeIndexed)) {
                            $w->where('created_by', $user->id);
                        }

                        $hasCondition = true;
                    }

                    // === 2. Autres statuts (inchangés) ===
                    if (! empty($canSee)) {
                        if ($hasCondition) {
                            $w->orWhereIn('status', $canSee);
                        } else {
                            $w->whereIn('status', $canSee);
                            $hasCondition = true;
                        }
                    }

                    if (! empty($scopedVals)) {
                        $scopedBlock = function ($x) use ($scopedVals, $employeeId, $isPresident, $user) {
                            $x->whereIn('status', $scopedVals)
                                ->where(function ($guard) use ($employeeId, $isPresident, $user) {
                                    if ($employeeId) {
                                        $guard->whereHas('assignments', function ($aq) use ($employeeId) {
                                            $aq->where('status', '!=', 'completed')
                                                ->where(function ($q) use ($employeeId) {
                                                    $q->whereHas('employees', fn ($qq) => $qq->whereKey($employeeId))
                                                        ->orWhereHas('departments', fn ($qq) => $qq->where('responsible_id', $employeeId))
                                                        ->orWhereHas('groups.employees', fn ($qq) => $qq->whereKey($employeeId));
                                                });
                                        });
                                    }

                                    if ($isPresident) {
                                        $guard->orWhereHas('assignments', fn ($aq) => $aq->where('created_by', $user->id));
                                    }
                                });
                        };

                        if ($hasCondition) {
                            $w->orWhere($scopedBlock);
                        } else {
                            $w->where($scopedBlock);
                        }
                    }

                    if (! $hasCondition) {
                        $w->whereRaw('1 = 0');
                    }
                });

                continue;
            }

            // if ($field === 'status') {
            //     $vals = is_array($val) ? array_values(array_unique($val)) : [$val];

            //     $user        = auth()->user();
            //     $canSeeIndexed = $user && $user->hasPermissionTo('view_indexed_basket');
            //     $isPresident = $user && $user->hasAnyRole(['president', 'interim-president']);
            //     $employeeId  = optional($user->target)->id;

            //     // Liste des statuts demandés
            //     $canSee      = []; // visibles sans contrainte
            //     $scopedVals  = []; // exigent une affectation active
            //     $presOnly    = ['submitted'];
            //     $needScope   = ['assigned', 'in_progress', 'returned', 'completed'];
            //     $indexedOnly = in_array('indexed', $vals, true);

            //     foreach ($vals as $st) {
            //         if ($st === 'indexed') {
            //             // "indexed" est un cas spécial : visibilité restreinte à l'auteur (sauf président)
            //             continue; // on traite après
            //         }
            //         if (in_array($st, $presOnly, true)) {
            //             if ($isPresident) $canSee[] = $st;
            //         } elseif (in_array($st, $needScope, true)) {
            //             $scopedVals[] = $st;
            //         } else {
            //             $canSee[] = $st;
            //         }
            //     }

            //     $qb->where(function ($w) use ($canSee, $scopedVals, $indexedOnly, $isPresident, $user, $employeeId, $canSeeIndexed) {
            //         $hasCondition = false;

            //         // 1. Cas "indexed" → visibilité très restreinte
            //         if ($indexedOnly) {
            //             if ($isPresident || $canSeeIndexed) {
            //                 // Président voit TOUS les indexed
            //                 $w->orWhere('status', 'indexed');
            //             } else {
            //                 // Employé ne voit QUE les indexed qu'il a créés lui-même ou s'il a la permission view_indexed_basket
            //                 $w->orWhere(function ($sub) use ($user) {
            //                     $sub->where('status', 'indexed')
            //                         ->where('created_by', $user->id);
            //                 });
            //             }
            //             $hasCondition = true;
            //         }

            //         // 2. Statuts libres (ex: draft, sent, archived, etc.)
            //         if (!empty($canSee)) {
            //             if ($hasCondition) {
            //                 $w->orWhereIn('status', $canSee);
            //             } else {
            //                 $w->whereIn('status', $canSee);
            //                 $hasCondition = true;
            //             }
            //         }

            //         // 3. Statuts à portée (assigned, in_progress, etc.)
            //         if (!empty($scopedVals)) {
            //             $scopedBlock = function ($x) use ($scopedVals, $employeeId, $isPresident, $user) {
            //                 $x->whereIn('status', $scopedVals)
            //                     ->where(function ($guard) use ($employeeId, $isPresident, $user) {
            //                         if ($employeeId) {
            //                             $guard->whereHas('assignments', function ($aq) use ($employeeId) {
            //                                 $aq->where('status', '!=', 'completed')
            //                                     ->where(function ($q) use ($employeeId) {
            //                                         $q->whereHas('employees', fn($qq) => $qq->whereKey($employeeId))
            //                                             ->orWhereHas('departments', fn($qq) => $qq->where('responsible_id', $employeeId))
            //                                             ->orWhereHas('groups.employees', fn($qq) => $qq->whereKey($employeeId));
            //                                     });
            //                             });
            //                         }

            //                         if ($isPresident) {
            //                             $guard->orWhereHas('assignments', fn($aq) => $aq->where('created_by', $user->id));
            //                         }
            //                     });
            //             };

            //             if ($hasCondition) {
            //                 $w->orWhere($scopedBlock);
            //             } else {
            //                 $w->where($scopedBlock);
            //             }
            //         }

            //         // Si aucun statut valide → rien à afficher
            //         if (!$hasCondition) {
            //             $w->whereRaw('1 = 0');
            //         }
            //     });

            //     continue;
            // }

            // --- Filtres classiques ---
            switch ($field) {
                case 'priority':
                case 'confidentiality':
                    $qb->where($field, $op, $val);
                    break;

                case 'assigned_to_me':
                    if ($val) {
                        $employeeId = optional($user->target)->id;
                        if (! $employeeId) {
                            $qb->whereRaw('1=0');
                            break;
                        }
                        $qb->whereHas('assignments', function ($aq) use ($employeeId) {
                            $aq->where('status', '!=', 'completed')->where(function ($q) use ($employeeId) {
                                $q->whereHas('employees', fn ($qq) => $qq->where('employees.id', $employeeId))
                                    ->orWhereHas('departments', fn ($qq) => $qq->where('responsible_id', $employeeId))
                                    ->orWhereHas('groups.employees', fn ($qq) => $qq->where('employees.id', $employeeId));
                            });
                        });
                    }
                    break;

                default:
                    // ajouter ici d’autres colonnes sûres si besoin
                    break;
            }
        }
    }

    protected function applyScopedStatuses(Builder $qb, array $scopedVals, ?int $employeeId, bool $isPresident, $user): void
    {
        $qb->whereIn('status', $scopedVals)
            ->where(function ($guard) use ($employeeId, $isPresident, $user) {
                // A) Je suis effectivement concerné par l’affectation (actuelle) :
                if ($employeeId) {
                    $guard->whereHas('assignments', function ($aq) use ($employeeId) {
                        $aq->where('status', '!=', 'completed')
                            ->where(function ($q) use ($employeeId) {
                                $q->whereHas('employees', fn ($qq) => $qq->where('employees.id', $employeeId))
                                    ->orWhereHas('departments', fn ($qq) => $qq->where('responsible_id', $employeeId))
                                    ->orWhereHas('groups.employees', fn ($qq) => $qq->where('employees.id', $employeeId));
                            });
                    });
                } else {
                    // si pas de profil employé, on rend cette branche impossible
                    $guard->whereRaw('1=0');
                }

                // B) OU : je suis président et c’est **moi** qui ai créé l’affectation (peu importe son état)
                if ($isPresident) {
                    $guard->orWhereHas('assignments', function ($aq) use ($user) {
                        $aq->where('created_by', $user->id);
                    });
                }
            });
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
                if (($r['field'] ?? null) === 'done_at_from') {
                    $h->where('done_at', '>=', $r['value']);
                }
                if (($r['field'] ?? null) === 'done_at_to') {
                    $h->where('done_at', '<=', $r['value']);
                }
            }
        }
    }

    protected function applyOptions(Builder $qb, Basket $basket): void
    {
        $opts = $basket->options ?? [];
        if (! empty($opts['sort'])) {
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
            'current_user_id' => auth()->id(),
            'current_employee_id' => optional(auth()->user()->target)->id,
            'current_department_id' => optional(optional(auth()->user()->target)->department)->id,
        ];
        $ids = collect(DB::select($basket->filter_sql, $bindings))->pluck('id')->take(2000);

        return MailItem::query()->whereIn('id', $ids)->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }
}
