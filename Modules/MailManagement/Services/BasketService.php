<?php

namespace Modules\MailManagement\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Basket;
use Modules\HRManagement\Entities\Department;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\BasketRepository;

class BasketService
{
    public function __construct(protected BasketRepository $basketRepository) {}

    public function all(Request $request)
    {
        return $this->basketRepository->all($request);
    }
    public function getBasketByUuid(string $uuid): Basket
    {
        return $this->basketRepository->findByUuid($uuid);
    }

    public function getBasketById(int $id): Basket
    {
        return $this->basketRepository->findById($id);
    }

    public function createBasket(array $data): Basket
    {
        return $this->basketRepository->create($data);
    }
    
    public function updateBasket(Basket $basket, array $data): Basket
    {
        return $this->basketRepository->update($basket, $data);
    }

    public function deleteBasket(Basket $basket): bool
    {
        return $this->basketRepository->delete($basket);
    }

    public function getBasketItems(Basket $basket, Request $request)
    {
        return $this->basketRepository->getItems($basket, $request);
    }

    public function toggleFavoriteBasket(Basket $basket): void
    {
        $this->basketRepository->toggleFavorite($basket);
    }
    public function getFavorites(Request $request)
    {
        return $this->basketRepository->favorites($request);
    }

    // public function countForBasket(Basket $basket, User $user): int
    // {
    //     return $this->cachedCount($basket, $user, function () use ($basket, $user) {
    //         return $this->computeCount($basket, $user);
    //     });
    // }

    // public function countersForUser(User $user, bool $onlyFavorites = false): array
    // {
    //     $baskets = $this->queryVisibleBaskets($user, $onlyFavorites);

    //     return $baskets->map(function (Basket $b) use ($user) {
    //         return [
    //             'uuid'  => $b->uuid,
    //             'label' => $b->label,
    //             'type'  => $b->type,
    //             'scope' => $b->scope,
    //             'count' => $this->countForBasket($b, $user),
    //         ];
    //     })->values()->all();
    // }

    // // ----- CORE -----
    // protected function computeCount(Basket $basket, User $user): int
    // {
    //     $scope      = $basket->scope ?? 'current';
    //     $filterMode = $basket->filter_mode ?? 'json';

    //     if ($scope === 'current') {
    //         return $this->countCurrent($basket, $user, $filterMode);
    //     }

    //     if ($scope === 'history') {
    //         return $this->countHistory($basket, $user, $filterMode);
    //     }

    //     // scope=both => union des IDs courriers
    //     $ids1 = $this->idsCurrent($basket, $user, $filterMode);
    //     $ids2 = $this->idsHistory($basket, $user, $filterMode);

    //     return collect($ids1)->merge($ids2)->unique()->count();
    // }

    // // ----- CURRENT -----

    // protected function countCurrent(Basket $basket, User $user, string $filterMode): int
    // {
    //     if ($filterMode === 'sql' && $basket->filter_sql) {
    //         return $this->countFromSql($basket->filter_sql, $user);
    //     }

    //     // JSON mode
    //     $q = $this->baseCurrentQuery($user);
    //     $this->applyJsonFilterToCurrent($q, (array) $basket->filter_json, $user);

    //     return (int) $q->distinct('mail_items.id')->count('mail_items.id');
    // }

    // protected function idsCurrent(Basket $basket, User $user, string $filterMode): array
    // {
    //     if ($filterMode === 'sql' && $basket->filter_sql) {
    //         return $this->idsFromSql($basket->filter_sql, $user);
    //     }

    //     $q = $this->baseCurrentQuery($user);
    //     $this->applyJsonFilterToCurrent($q, (array) $basket->filter_json, $user);

    //     return $q->distinct('mail_items.id')->pluck('mail_items.id')->all();
    // }

    // protected function baseCurrentQuery(User $user)
    // {
    //     return DB::table('mail_items')
    //         ->select('mail_items.id')
    //         ->when(true, function ($q) {
    //             // Ajoute ici tes index-friendly joins si nécessaires
    //         });
    // }

    // protected function applyJsonFilterToCurrent($q, array $filterJson, User $user): void
    // {
    //     $rules       = Arr::get($filterJson, 'current', []);
    //     $isPresident = $user->hasAnyRole(['president', 'interim-president']);

    //     foreach ($rules as $r) {
    //         $field = $r['field'] ?? null;
    //         $op    = $r['op'] ?? '=';
    //         $val   = $r['value'] ?? null;
    //         if (!$field) continue;

    //         if ($field === 'status') {
    //             $vals       = is_array($val) ? array_values(array_unique($val)) : [$val];
    //             $hasIndexed = in_array('indexed', $vals, true);

    //             // --- Cas "Indexés" ---
    //             if ($hasIndexed) {
    //                 if (!$isPresident) {
    //                     $q->where('mail_items.created_by', $user->id)
    //                         ->where('mail_items.status', '!=', 'submitted'); 
    //                 }
    //                 continue; 
    //             }

    //             // --- Cas statuts spécifiques ---
    //             $presOnly   = ['submitted'];
    //             $needScope  = ['assigned', 'in_progress', 'returned', 'completed'];

    //             $canSee     = [];
    //             $scopedVals = [];

    //             foreach ($vals as $st) {
    //                 if (in_array($st, $presOnly, true)) {
    //                     if ($isPresident) $canSee[] = $st;
    //                 } elseif (in_array($st, $needScope, true)) {
    //                     $scopedVals[] = $st;
    //                 } else {
    //                     $canSee[] = $st; 
    //                 }
    //             }

    //             if (empty($canSee) && empty($scopedVals)) {
    //                 $q->whereRaw('1=0');
    //                 continue;
    //             }

    //             $employeeId = optional($user->target)->id;
    //             $deptId     = optional(optional($user->target)->department)->id;

    //             $q->where(function ($w) use ($canSee, $scopedVals, $employeeId, $deptId, $isPresident, $user) {
    //                 // (A) statuts libres
    //                 if (!empty($canSee)) {
    //                     $w->whereIn('mail_items.status', $canSee);
    //                 }

    //                 // (B) statuts à portée
    //                 if (!empty($scopedVals)) {
    //                     $w->when(!empty($canSee), fn($ww) => $ww->orWhere(function ($sc) use ($scopedVals, $employeeId, $deptId, $isPresident, $user) {
    //                         $this->scopeQB($sc, $scopedVals, $employeeId, $deptId, $isPresident, $user);
    //                     }), function ($ww) use ($scopedVals, $employeeId, $deptId, $isPresident, $user) {
    //                         $this->scopeQB($ww, $scopedVals, $employeeId, $deptId, $isPresident, $user);
    //                     });
    //                 }
    //             });

    //             continue;
    //         }

    //         // --- Filtres classiques ---
    //         switch ($field) {
    //             case 'priority':
    //             case 'confidentiality':
    //                 $q->where("mail_items.$field", $op, $val);
    //                 break;

    //             case 'assigned_to_me':
    //                 if ($val) {
    //                     $employeeId = optional($user->target)->id;
    //                     $deptId     = optional(optional($user->target)->department)->id;

    //                     // direct
    //                     $q->whereExists(function ($sub) use ($employeeId) {
    //                         $sub->from('mail_assignments as ma')
    //                             ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                             ->whereColumn('ma.mail_id', 'mail_items.id')
    //                             ->where('ma.status', '!=', 'completed')
    //                             ->where('a.assignable_type', Employee::class)
    //                             ->where('a.assignable_id', $employeeId);
    //                     });

    //                     // responsable de département
    //                     if ($deptId) {
    //                         $q->orWhereExists(function ($sub) use ($deptId) {
    //                             $sub->from('mail_assignments as ma')
    //                                 ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                                 ->whereColumn('ma.mail_id', 'mail_items.id')
    //                                 ->where('ma.status', '!=', 'completed')
    //                                 ->where('a.assignable_type', Department::class)
    //                                 ->whereExists(function ($sub2) use ($deptId) {
    //                                     $sub2->from('departments')
    //                                         ->whereColumn('departments.id', 'a.assignable_id')
    //                                         ->where('departments.responsible_id', $deptId);
    //                                 });
    //                         });
    //                     }

    //                     // membre d’un groupe (adapter le nom du pivot si besoin)
    //                     $q->orWhereExists(function ($sub) use ($employeeId) {
    //                         $sub->from('mail_assignments as ma')
    //                             ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                             ->join('group_employee as ge', function ($j) use ($employeeId) {
    //                                 $j->on('ge.group_id', '=', 'a.assignable_id')
    //                                     ->where('ge.employee_id', $employeeId);
    //                             })
    //                             ->whereColumn('ma.mail_id', 'mail_items.id')
    //                             ->where('ma.status', '!=', 'completed')
    //                             ->where('a.assignable_type', Group::class);
    //                     });
    //                 }
    //                 break;

    //             case 'created_by_me':
    //                 if ($val) $q->where('mail_items.created_by', $user->id);
    //                 break;

    //             case 'date_received_between':
    //                 if (is_array($val) && count($val) === 2) {
    //                     $q->whereBetween('mail_items.date_received', [$val[0], $val[1]]);
    //                 }
    //                 break;

    //             default:
    //                 if (Schema::hasColumn('mail_items', $field)) {
    //                     $q->where("mail_items.$field", $op, $val);
    //                 }
    //                 break;
    //         }
    //     }
    // }

    // /** Sous-fonction pour la portée affectations (QueryBuilder) */
    // protected function scopeQB($sc, array $scopedVals, ?int $employeeId, ?int $deptId, bool $isPresident, User $user): void
    // {
    //     $sc->whereIn('mail_items.status', $scopedVals)
    //         ->where(function ($guard) use ($employeeId, $deptId, $isPresident, $user) {

    //             if ($employeeId) {
    //                 // direct
    //                 $guard->whereExists(function ($sub) use ($employeeId) {
    //                     $sub->from('mail_assignments as ma')
    //                         ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                         ->whereColumn('ma.mail_id', 'mail_items.id')
    //                         ->where('ma.status', '!=', 'completed')
    //                         ->where('a.assignable_type', Employee::class)
    //                         ->where('a.assignable_id', $employeeId);
    //                 });

    //                 // responsable du département
    //                 if ($deptId) {
    //                     $guard->orWhereExists(function ($sub) use ($deptId) {
    //                         $sub->from('mail_assignments as ma')
    //                             ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                             ->whereColumn('ma.mail_id', 'mail_items.id')
    //                             ->where('ma.status', '!=', 'completed')
    //                             ->where('a.assignable_type',  Department::class)
    //                             ->whereExists(function ($sub2) use ($deptId) {
    //                                 $sub2->from('departments')
    //                                     ->whereColumn('departments.id', 'a.assignable_id')
    //                                     ->where('departments.responsible_id', $deptId);
    //                             });
    //                     });
    //                 }

    //                 // membre d’un groupe
    //                 $guard->orWhereExists(function ($sub) use ($employeeId) {
    //                     $sub->from('mail_assignments as ma')
    //                         ->join('assignables as a', 'a.mail_assignment_id', '=', 'ma.id')
    //                         ->join('group_employee as ge', function ($j) use ($employeeId) {
    //                             $j->on('ge.group_id', '=', 'a.assignable_id')
    //                                 ->where('ge.employee_id', $employeeId);
    //                         })
    //                         ->whereColumn('ma.mail_id', 'mail_items.id')
    //                         ->where('ma.status', '!=', 'completed')
    //                         ->where('a.assignable_type', Group::class);
    //                 });
    //             } else {
    //                 $guard->whereRaw('1=0');
    //             }

    //             // Président : tout ce qu’il a affecté (peu importe l’état de l’affectation)
    //             if ($isPresident) {
    //                 $guard->orWhereExists(function ($sub) use ($user) {
    //                     $sub->from('mail_assignments as ma')
    //                         ->whereColumn('ma.mail_id', 'mail_items.id')
    //                         ->where('ma.created_by', $user->id);
    //                 });
    //             }
    //         });
    // }

    // protected function countHistory(Basket $basket, User $user, string $filterMode): int
    // {
    //     if ($filterMode === 'sql' && $basket->filter_sql) {
    //         return $this->countFromSql($basket->filter_sql, $user);
    //     }

    //     $q = $this->baseHistoryQuery($user);
    //     $this->applyJsonFilterToHistory($q, (array) $basket->filter_json, $user);

    //     return (int) $q->distinct('mail_history_logs.mail_id')->count('mail_history_logs.mail_id');
    // }

    // protected function idsHistory(Basket $basket, User $user, string $filterMode): array
    // {
    //     if ($filterMode === 'sql' && $basket->filter_sql) {
    //         return $this->idsFromSql($basket->filter_sql, $user);
    //     }

    //     $q = $this->baseHistoryQuery($user);
    //     $this->applyJsonFilterToHistory($q, (array) $basket->filter_json, $user);

    //     return $q->distinct('mail_history_logs.mail_id')->pluck('mail_history_logs.mail_id')->all();
    // }

    // protected function baseHistoryQuery(User $user)
    // {
    //     return DB::table('mail_history_logs')
    //         ->select('mail_history_logs.mail_id')
    //         ->join('mail_items', 'mail_items.id', '=', 'mail_history_logs.mail_id');
    // }

    // protected function applyJsonFilterToHistory($q, array $filterJson, User $user): void
    // {
    //     $rules = Arr::get($filterJson, 'history', []);

    //     foreach ($rules as $r) {
    //         $field = $r['field'] ?? null;
    //         $val   = $r['value'] ?? null;

    //         if (!$field) continue;

    //         switch ($field) {
    //             case 'action':
    //                 // value peut être string ou array
    //                 if (is_array($val)) $q->whereIn('mail_history_logs.action', $val);
    //                 else $q->where('mail_history_logs.action', $val);
    //                 break;

    //             case 'done_by_me':
    //                 if ($val) $q->where('mail_history_logs.done_by', $user->id);
    //                 break;

    //             case 'done_between':
    //                 if (is_array($val) && count($val) === 2) {
    //                     $q->whereBetween('mail_history_logs.done_at', [$val[0], $val[1]]);
    //                 }
    //                 break;

    //             case 'status':
    //                 $q->where('mail_items.status', $val);
    //                 break;

    //             default:
    //                 // Ajoute ici d'autres règles au besoin
    //                 break;
    //         }
    //     }
    // }

    // protected function countFromSql(string $sql, User $user): int
    // {
    //     [$prepared, $bindings] = $this->prepareSqlWithBindings($sql, $user);

    //     return (int) DB::query()
    //         ->fromSub(DB::raw("($prepared) as t"), 't')
    //         ->setBindings($bindings)
    //         ->count();
    // }

    // protected function idsFromSql(string $sql, User $user): array
    // {
    //     [$prepared, $bindings] = $this->prepareSqlWithBindings($sql, $user);

    //     return DB::query()
    //         ->fromSub(DB::raw("($prepared) as t"), 't')
    //         ->setBindings($bindings)
    //         ->pluck('id')
    //         ->all();
    // }
    
    // protected function prepareSqlWithBindings(string $sql, User $user): array
    // {
    //     $map = [
    //         ':current_user_id'       => $user->id,
    //         ':current_employee_id'   => optional($user->target)->id,
    //         ':current_department_id' => optional(optional($user->target)->department)->id,
    //     ];

    //     $bindings = [];
    //     $prepared = $sql;

    //     foreach ($map as $key => $value) {
    //         if (str_contains($prepared, $key)) {
    //             $prepared = str_replace($key, '?', $prepared);
    //             $bindings[] = $value;
    //         }
    //     }
    //     return [$prepared, $bindings];
    // }

    // protected function queryVisibleBaskets(User $user, bool $onlyFavorites = false)
    // {
    //     $q = Basket::query()
    //         ->where(function ($q) use ($user) {
    //             $q->where('type', 'system')
    //                 ->orWhere(function ($q2) use ($user) {
    //                     $q2->where('type', 'personal')->where('owner_id', $user->id);
    //                 })
    //                 ->orWhereExists(function ($sub) use ($user) {
    //                     $sub->from('basket_visibilities as v')
    //                         ->whereColumn('v.basket_id', 'baskets.id')
    //                         ->where(function ($s) use ($user) {
    //                             $s->where(function ($s2) use ($user) {
    //                                 $s2->where('v.visible_type', 'App\\Models\\User')
    //                                     ->where('v.visible_id', $user->id);
    //                             })
    //                                 ->orWhere(function ($s2) use ($user) {
    //                                     $deptId = optional(optional($user->target)->department)->id;
    //                                     if ($deptId) {
    //                                         $s2->where('v.visible_type', 'Modules\\HRManagement\\Entities\\Department')
    //                                             ->where('v.visible_id', $deptId);
    //                                     }
    //                                 });
    //                             // idem Group/Role si besoin
    //                         });
    //                 });
    //         })
    //         ->orderBy('label');

    //     if ($onlyFavorites) {
    //         $q->whereExists(function ($sub) use ($user) {
    //             $sub->from('basket_favorites as f')
    //                 ->whereColumn('f.basket_id', 'baskets.id')
    //                 ->where('f.user_id', $user->id);
    //         });
    //     }

    //     return $q->get();
    // }

    // protected function cachedCount(Basket $basket, User $user, \Closure $compute): int
    // {
    //     $key = sprintf('basket_count:%s:%s', $basket->uuid, $user->id);

    //     return Cache::remember($key, now()->addSeconds(30), function () use ($compute) {
    //         return (int) $compute();
    //     });
    // }


    //getAssigned
    public function getAssigned(Basket $basket, Request $request): AnonymousResourceCollection
    {
        return $this->basketRepository->getAssigned($basket, $request);
    }
    
    //getSubmitted
    public function getSubmitted(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getSubmitted($basket, $request);

        return $mails;
    }

    public function getInProgress(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getInProgress($basket, $request);
        return $mails;
    }

    //getCompleted
    public function getCompleted(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getCompleted($basket, $request);
        return $mails;
    }

    //getSent
    public function getSent(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getSent($basket, $request);
        return $mails;
    }

    //getReturned
    public function getReturned(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getReturned($basket, $request);
        return $mails;
    }

    //getDraft
    public function getDraft(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getDraft($basket, $request);
        return $mails;
    }
    
    //getFinalised
    public function getFinalised(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getFinalised($basket, $request);
        return $mails;
    }
    
    //getIndexedIncoming
    public function getIndexedIncoming(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getIndexedIncoming($basket, $request);
        return $mails;
    }

    //getIndexedOutgoing
    public function getIndexedOutgoing(Basket $basket, Request $request) :AnonymousResourceCollection
    {
        $mails = $this->basketRepository->getIndexedOutgoing($basket, $request);
        return $mails;
    }

}
