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

    protected function applyCurrentRules(Builder $query, Basket $basket): void
    {
        $user = auth()->user();

        $employeeId = $user->target?->id;

        $isPresident = $user->hasAnyRole(['president', 'interim-president']);
        $isAdmin = $user->hasAnyRole(['admin', 'super-admin']);
        $canSeeAllIndexed = $user->hasPermissionTo('view_indexed_basket');
        $canSeeIncomingIndexed = $user->hasPermissionTo('view_incoming_indexed_basket');
        $canSeeOutgoingIndexed = $user->hasPermissionTo('view_outgoing_indexed_basket');
        //peut voir courrier envoyé
        $canSeeSentBasket = $user->hasPermissionTo('view_sent_basket');
        //peut tous les courriers envoyés
        $canSeeAllSentMailitems = $user->hasPermissionTo('view_all_sent_mailitems');

        $isIncomingBasket = $basket->code === 'indexed_incoming';
        $isOutgoingBasket = $basket->code === 'indexed_outgoing';

        $rules = $basket->filter_json['current'] ?? $basket->filter_json ?? [];
        foreach ($rules as $rule) {
            // recuperer les statuts demandés
            if (is_array($rule['value'])) {
                $requestedStatuses = array_values(array_unique($rule['value']));
            } else {
                $requestedStatuses = [$rule['value']];
            }

            $hasIndexed = in_array('indexed', $requestedStatuses, true);

            foreach ($requestedStatuses as $status) {
                // statut indexé
                if ($status === 'indexed') {
                    if ($hasIndexed) {
                        $query->where('status', 'indexed');

                        if ($isIncomingBasket) {
                            $query->where('mail_type', 'incoming');
                        } elseif ($isOutgoingBasket) {
                            $query->where('mail_type', 'outgoing');
                        }

                        $canSeeThisIndexed = $isPresident || $isAdmin || $canSeeAllIndexed;

                        if ($isIncomingBasket) {
                            $canSeeThisIndexed = $canSeeThisIndexed || $canSeeIncomingIndexed;
                        } elseif ($isOutgoingBasket) {
                            $canSeeThisIndexed = $canSeeThisIndexed || $canSeeOutgoingIndexed;
                        }

                        if (!$canSeeThisIndexed) {
                            $query->where('created_by', $user->id);
                        }
                    }
                }
                // statut soumis uniquement par le président ou admin
                elseif (in_array('submitted', $requestedStatuses, true)) {
                    if ($isPresident || $isAdmin) {
                        $query->where('status', 'submitted');
                    }
                }
                // statut brouillon, c'est le créateur qui le voit/ ou admin
                elseif (in_array('draft', $requestedStatuses, true)) {
                    if($isAdmin){
                        $query->where('status', 'draft');
                    }else{
                        $query->where('status', 'draft')->where('created_by', $user->id);
                    }
                }
                // statut nécessitant une affectation active
                elseif (in_array($status, ['assigned', 'in_progress', 'returned', 'completed', 'archived', 'sent'], true)) {
                    $query->orWhere(function ($sub) use ($status, $employeeId, $isPresident, $user, $isAdmin) {
                        $sub->whereIn('status', [$status])
                            ->whereHas('assignments', function ($assign) use ($employeeId, $isPresident, $user, $isAdmin) {
                                $assign->where('status', '!=', 'completed')
                                    ->where(function ($target) use ($employeeId) {
                                        $target->whereHas('employees', fn ($empl) => $empl->where('id', $employeeId))
                                            ->orWhereHas('departments', fn ($department) => $department->where('responsible_id', $employeeId))
                                            ->orWhereHas('groups.employees', fn ($groupEmployee) => $groupEmployee->where('employee_id', $employeeId));
                                    });
                                if ($isPresident || $isAdmin) {
                                    $assign->orWhere('created_by', $user->id);
                                }
                            });
                    });
                }
                // ceux qui ont la permission de voir les "sent" ou le président ou admin
                else if (($isPresident || $isAdmin ) || $canSeeAllSentMailitems) {
                    if (in_array('sent', $requestedStatuses, true)) {
                        $query->where('status', 'sent');
                    }elseif($canSeeSentBasket){
                        //c'est le créateur de sent qui le voit
                        $query->where('status', 'sent')->where('created_by', $user->id);
                    }
                }
            }
        }
    }

    // protected function applyCurrentRules(Builder $query, Basket $basket): void
    // {
    //     $user = auth()->user();
    //     $employeeId = $user->target?->id ?? null;
    //     // Toutes les permissions et rôles
    //     $isPresident = $user->hasAnyRole(['president', 'interim-president']);
    //     $isAdmin = $user->hasAnyRole(['admin', 'super-admin']);
    //     $canSeeAllIndexed = $user->hasPermissionTo('view_indexed_basket');
    //     $canSeeIncomingIndexed = $user->hasPermissionTo('view_incoming_indexed_basket');
    //     $canSeeOutgoingIndexed = $user->hasPermissionTo('view_outgoing_indexed_basket');
    //     // Filtre par type de courrier selon la bannette
    //     $isIncomingBasket = $basket->code === 'indexed_incoming';
    //     $isOutgoingBasket = $basket->code === 'indexed_outgoing';

    //     $rules = $basket->filter_json['current'] ?? $basket->filter_json ?? [];

    //     foreach ($rules as $rule) {
    //         if (($rule['field'] ?? null) !== 'status') {
    //             // On traite uniquement le filtre status ici
    //             continue;
    //         }

    //         if (!is_array($rule['value'])) {
    //             $requestedStatuses = [$rule['value']];
    //         } else {
    //             $requestedStatuses = array_values(array_unique($rule['value']));
    //         }

    //         // Classification des statuts
    //         // statuts visibles librement
    //         $freeStatuses = [];
    //         // statuts nécessitant une affectation active
    //         $scopedStatuses = [];
    //         // statuts visibles uniquement par le président
    //         $presidentOnly = ['submitted'];
    //         // statuts nécessitant une affectation active
    //         $scopedRequired = ['assigned', 'in_progress', 'returned', 'completed'];
    //         // statuts indexés
    //         $hasIndexed = in_array('indexed', $requestedStatuses, true);

    //         foreach ($requestedStatuses as $status) {
    //             if ($status === 'indexed') {
    //                 continue;
    //             }

    //             if (in_array($status, $presidentOnly, true)) {
    //                 if ($isPresident || $isAdmin) {
    //                     $freeStatuses[] = $status;
    //                 }
    //             } elseif (in_array($status, $scopedRequired, true)) {
    //                 $scopedStatuses[] = $status;
    //             } else {
    //                 $freeStatuses[] = $status;
    //             }
    //         }

    //         $query->where(function ($q) use (
    //             $freeStatuses, $scopedStatuses, $hasIndexed,
    //             $isPresident, $isAdmin, $canSeeAllIndexed,
    //             $canSeeIncomingIndexed, $canSeeOutgoingIndexed,
    //             $user, $basket, $employeeId, $isIncomingBasket, $isOutgoingBasket,
    //         ) {
    //             $hasCondition = false;

    //             // === 1. CAS INDEXED : visibilité très contrôlée ===
    //             if ($hasIndexed) {
    //                 $q->where('status', 'indexed');

    //                 // Filtre par type de courrier selon la bannette
    //                 if ($isIncomingBasket) {
    //                     $q->where('mail_type', 'incoming');
    //                 } elseif ($isOutgoingBasket) {
    //                     $q->where('mail_type', 'outgoing');
    //                 }
    //                 // Qui peut voir les indexés ?
    //                 $canSeeThisIndexed = $isPresident || $isAdmin || $canSeeAllIndexed;

    //                 if ($isIncomingBasket) {
    //                     $canSeeThisIndexed = $canSeeThisIndexed || $canSeeIncomingIndexed;
    //                 } elseif ($isOutgoingBasket) {
    //                     $canSeeThisIndexed = $canSeeThisIndexed || $canSeeOutgoingIndexed;
    //                 }

    //                 if (!$canSeeThisIndexed) {
    //                     // Seulement ceux créés par lui
    //                     $q->where('created_by', $user->id);
    //                 }
    //                 $hasCondition = true;
    //             }

    //             // Statuts visibles librement (draft, sent, archived)
    //             if (!empty($freeStatuses)) {
    //                 if ($hasCondition) {
    //                     $q->orWhereIn('status', $freeStatuses);
    //                 } else {
    //                     $q->whereIn('status', $freeStatuses);
    //                 }
    //                 $hasCondition = true;
    //             }

    //             // Statuts à portée : affectations actives
    //             if (!empty($scopedStatuses) && $employeeId) {
    //                 $q->orWhere(function ($sub) use ($scopedStatuses, $employeeId, $isPresident, $user, $isAdmin) {
    //                     $sub->whereIn('status', $scopedStatuses)
    //                         ->whereHas('assignments', function ($assign) use ($employeeId, $isPresident, $user, $isAdmin) {
    //                             $assign->where('status', '!=', 'completed')
    //                                 ->where(function ($target) use ($employeeId) {
    //                                     $target->whereHas('employees', fn ($empl) => $empl->where('id', $employeeId))
    //                                         ->orWhereHas('departments', fn ($department) => $department->where('responsible_id', $employeeId))
    //                                         ->orWhereHas('groups.employees', fn ($groupEmployee) => $groupEmployee->where('employee_id', $employeeId));
    //                                 });

    //                             // Président voit aussi ceux qu'il a créés
    //                             if ($isPresident || $isAdmin) {
    //                                 $assign->orWhere('created_by', $user->id);
    //                             }
    //                         });
    //                 });
    //                 $hasCondition = true;
    //             }

    //             // Sécurité par défaut
    //             if (! $hasCondition) {
    //                 $q->whereRaw('1 = 0');
    //             }
    //         });
    //     }
    // }

    private function getrequestedStatuses(Basket $basket): array
    {
        $rules = $basket->filter_json['current'] ?? $basket->filter_json ?? [];
        $rules = (array) $rules;
        if (is_array($rules['value'])) {
            $requestedStatuses = array_values(array_unique($rules['value']));
        } else {
            $requestedStatuses = [$rules['value']];
        }
        return $requestedStatuses;
    }

    protected function applyHistoryRules(Builder $h, Basket $basket): void
    {
        if ($basket->filter_mode === 'json' && is_array($basket->filter_json)) {
            $rules = $basket->filter_json['history'] ?? [];
            foreach ($rules as $rule) {
                if (($rule['field'] ?? null) === 'action') {
                    $h->whereIn('action_code', (array) $rule['value']);
                }
                if (($rule['field'] ?? null) === 'done_by_me' && $rule['value']) {
                    $h->where('done_by', auth()->id());
                }
                if (($rule['field'] ?? null) === 'done_at_from') {
                    $h->where('done_at', '>=', $rule['value']);
                }
                if (($rule['field'] ?? null) === 'done_at_to') {
                    $h->where('done_at', '<=', $rule['value']);
                }
            }
        }
    }

    protected function applyOptions(Builder $queryBuilder, Basket $basket): void
    {
        $options = $basket->options ?? [];
        if (! empty($options['sort'])) {
            foreach ($options['sort'] as $s) {
                $queryBuilder->orderBy($s['field'], $s['dir'] ?? 'asc');
            }
        } else {
            $queryBuilder->latest('id');
        }
    }

    /** Mode SQL avancé. $basket->filter_sql doit retourner des "id" de mail_items. */
    public function runSql(Basket $basket)
    {
        $bindings = [
            'basket_id' => $basket->id,
            'current_user_id' => auth()->user()->id,
            'current_employee_id' => (auth()->user()->target?->id ?? null),
            'current_department_id' => (auth()->user()->target?->department?->id ?? null),
        ];
        $ids = collect(DB::select($basket->filter_sql, $bindings))->pluck('id')->take(2000);

        return MailItem::query()->whereIn('id', $ids)->with(['sender', 'recipient', 'assignments', 'historyLogs']);
    }

}
