<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use App\Models\User;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\HRManagement\Entities\Department;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Group;
use Modules\MailManagement\Entities\Assignable;
use Modules\MailManagement\Entities\Basket;
use Modules\MailManagement\Entities\BasketFavorite;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Repositories\Contracts\BasketRepositoryInterface;
use Modules\MailManagement\Services\BasketQueryService;
use Modules\MailManagement\Transformers\Basket\BasketResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;

class BasketRepository implements BasketRepositoryInterface
{
    use DynamicQueryTrait;

    public function __construct(protected BasketQueryService $queryService) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $withCounts = $request->boolean('with_counts', false);
        $withItems = $request->boolean('with_items', false);
        $itemsLimit = max(1, min(50, $request->integer('items_limit', 5)));

        $query = Basket::where('is_active', true)->orderBy('order_index');

        $baskets = $query->paginate($request->integer('per_page', 20));

        // si l'utilisateur n'a pas permission de voir une banette, on ne la retourne pas

        // vérifier si on veut les counts et les items
        if ($withCounts) {
            foreach ($baskets as $key => $basket) {
                // par status de bannettes et courrier
                $basketCode = $basket->code;
                // countMailItemsByIncomingIndexed
                if ($basketCode == 'indexed_incoming') {
                    $basketCountAndItems = $this->queryService->countMailItemsByIncomingIndexed();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // countMailItemsByOutgoingIndexed
                elseif ($basketCode == 'indexed_outgoing') {
                    $basketCountAndItems = $this->queryService->countMailItemsByOutgoingIndexed();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // countMailItemsBySubmitted
                elseif ($basketCode === 'submitted') {
                    $basketCountAndItems = $this->queryService->countMailItemsBySubmitted();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // countMailItemsByInTreatment
                elseif ($basketCode === 'in_progress') {
                    $basketCountAndItems = $this->queryService->countMailItemsByInTreatment();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // assigned
                elseif ($basketCode === 'assigned') {
                    $basketCountAndItems = $this->queryService->countMailItemsByAssigned();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // completed
                elseif ($basketCode === 'completed') {
                    $basketCountAndItems = $this->queryService->countMailItemsByCompleted();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }
                // sent
                elseif ($basketCode === 'sent') {
                    $basketCountAndItems = $this->queryService->countMailItemsBySent();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                } elseif ($basketCode === 'draft') {
                    $basketCountAndItems = $this->queryService->countMailItemsByDraft();
                    $basket->setAttribute('_count', $basketCountAndItems['count']);
                    if ($withItems) {
                        $basket->setAttribute('_items', $basketCountAndItems['items']);
                    }
                }

            }
        }

        // Retourne TOUJOURS une ResourceCollection comme avant
        return BasketResource::collection($baskets)->additional([
            'meta' => [
                'with_counts' => $withCounts,
                'with_items' => $withItems,
                'items_limit' => $itemsLimit,
            ],
        ]);
    }

    public function getAll(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $withCounts = $request->boolean('with_counts', false);
        $withItems = $request->boolean('with_items', false);
        $itemsLimit = max(1, min(50, $request->integer('items_limit', 5)));

        $query = Basket::where('is_active', true)->orderBy('order_index');
        // $query = Basket::query()->where('is_active', true)->orderBy('order_index');
        // ->where(function ($q) use ($user) {
        //     $q->where('type', 'system')
        //       ->orWhere(function ($q) use ($user) {
        //           $q->where('type', 'personal')->where('owner_id', $user->id);
        //       })
        //       ->orWhere(function ($q) use ($user) {
        //           $q->where('type', 'shared')
        //             ->whereHas('visibilities', function ($v) use ($user) {
        //                 $v->where(function ($w) use ($user) {
        //                     $w->where('visible_type', get_class($user))
        //                       ->where('visible_id', $user->id)
        //                       ->orWhere(function ($w) use ($user) {
        //                           $w->where('visible_type', Department::class)
        //                             ->where('visible_id', $user->department_id);
        //                       });
        //                 });
        //             });
        //       });
        // })->orderBy('order_index');

        $baskets = $query->paginate($request->integer('per_page', 20));

        // Enrichissement léger et optionnel
        if ($withCounts || $withItems) {
            // $collection = $baskets->getCollection();

            $enriched = $baskets->map(function (Basket $basket) use ($withItems, $itemsLimit) {

                // Compteur (cache 30s)
                // if ($withCounts) {
                //     $count = Cache::remember(
                //         sprintf('basket_count:%s:%s', $basket->uuid, $user->id),
                //         now()->addSeconds(30),
                //         function () use ($basket) {
                //             if ($basket->filter_mode === 'sql') {
                //                 $qb = $this->queryService->runSql($basket);
                //             } else {
                //                 $qb = $this->queryService->buildQuery($basket);
                //             }
                //             return (int) (clone $qb)->count('id');
                //         }
                //     );
                //     $basket->setAttribute('_count', $count);
                // }
                // Aperçu des items
                if ($withItems) {
                    if ($basket->filter_mode === 'sql') {
                        $qb = $this->queryService->runSql($basket);
                    } else {
                        $qb = $this->queryService->buildQuery($basket);
                    }

                    $preview = $qb->limit($itemsLimit)->get();
                    $basket->setAttribute('_items', $preview);
                }

                return $basket;
            });

            $baskets->setCollection($enriched);
        }

        // Retourne TOUJOURS une ResourceCollection comme avant
        return BasketResource::collection($baskets)->additional([
            'meta' => [
                'with_counts' => $withCounts,
                'with_items' => $withItems,
                'items_limit' => $itemsLimit,
            ],
        ]);
    }

    public function findById(int $id): ?Basket
    {
        return Basket::with(['owner', 'visibilities', 'favorites'])->find($id);
    }

    public function findByUuid(string $uuid): Basket
    {
        $basket = Basket::with(['owner', 'visibilities', 'favorites'])->where('uuid', $uuid)->first();
        if (! $basket) {
            throw new ModelNotFoundException('Bannette non trouvée.');
        }

        return $basket;
    }

    public function create(array $data): Basket
    {
        return DB::transaction(function () use ($data) {

            $basket = Basket::create($data);

            // visibilités optionnelles
            if (! empty($data['visibilities'])) {
                foreach ($data['visibilities'] as $v) {
                    $basket->visibilities()->create([
                        'visible_type' => $v['type'], // ex: App\Models\User
                        'visible_id' => $v['id'],
                        'permission' => $v['permission'] ?? 'view',
                    ]);
                }
            }

            return $basket->fresh(['owner', 'visibilities', 'favorites']);
        });
    }

    public function update(Basket $basket, array $data): Basket
    {
        return DB::transaction(function () use ($basket, $data) {
            $basket->update($data);

            if (array_key_exists('visibilities', $data)) {
                $basket->visibilities()->delete();
                foreach ($data['visibilities'] ?? [] as $v) {
                    $basket->visibilities()->create([
                        'visible_type' => $v['type'],
                        'visible_id' => $v['id'],
                        'permission' => $v['permission'] ?? 'view',
                    ]);
                }
            }

            return $basket->fresh(['owner', 'visibilities', 'favorites']);
        });
    }

    public function delete(Basket $basket): bool
    {
        return DB::transaction(function () use ($basket) {
            $basket->visibilities()->delete();
            $basket->favorites()->delete();

            return (bool) $basket->delete();
        });
    }

    public function getItems(Basket $basket, Request $request): AnonymousResourceCollection
    {
        if ($basket->filter_mode === 'sql') {
            $query = $this->queryService->runSql($basket);
        } else {
            $query = $this->queryService->buildQuery($basket);
        }

        $perPage = $request->integer('per_page', 15);
        $items = $query->paginate($perPage);
        $count = $items->total();

        return MailItemResource::collection($items)->additional([
            'count' => $count,
        ]);
    }

    public function toggleFavorite(Basket $basket): void
    {
        $userId = Auth::id();
        $existing = BasketFavorite::where('basket_id', $basket->id)->where('user_id', $userId)->first();
        if ($existing) {
            $existing->delete();
        } else {
            BasketFavorite::create(['basket_id' => $basket->id, 'user_id' => $userId]);
        }
    }

    public function favorites(Request $request): AnonymousResourceCollection
    {
        $userId = Auth::id();
        $baskets = Basket::query()
            ->whereHas('favorites', fn ($q) => $q->where('user_id', $userId))
            ->orderBy('label')->paginate($request->integer('per_page', 30));

        return BasketResource::collection($baskets);
    }

    // getIndexedIncoming
    public function getIndexedIncoming(Basket $basket, Request $request) : AnonymousResourceCollection
    {
        return $this->getMailItemsByIncomingIndexed($basket, $request);
    }

    // Arrivé indexé
    public function getMailItemsByIncomingIndexed(Basket $basket, Request $request): AnonymousResourceCollection
    {

        $basketStatus = "indexed";

        $basketMailType = 'incoming';

        // Récupérer les courriers
        $mailItems = MailItem::where('status', $basketStatus)->where('mail_type', $basketMailType)->with('assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature','sender', 'recipient', 'creator', 'editor')->orderBy('id', 'desc')->get();

        // $searchableColumns = [
        //     'subject',
        //     'reference_code',
        //     'mail_type',
        //     'priority',
        //     'confidentiality',
        //     'sender_id',
        //     'recipient_id',
        //     'date_sent',
        //     'date_received',
        //     'content',
        //     'created_by',
        //     'updated_by',
        //     'status',
        //     'is_started',
        //     'is_published',
        //     'is_active',
        //     'is_archived',
        //     'archived_by',
        //     'archived_at',
        // ];

        // $query = $this->applyDynamicSearch($mailItems, $request, $searchableColumns);

        // $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        // retourner les courriers et le count

        return MailItemResource::collection($mailItems);

    }

    // getIndexedOutgoing
    public function getIndexedOutgoing(Basket $basket, Request $request) : AnonymousResourceCollection
    {
        return $this->getMailItemsByOutgoingIndexed($basket, $request);
    }

    // Départ indexé
    public function getMailItemsByOutgoingIndexed(Basket $basket, Request $request): AnonymousResourceCollection
    {

       $basketStatus = "indexed";

        $basketMailType = 'outgoing';

        // Récupérer les courriers
        $mailItems = MailItem::where('status', $basketStatus)->where('mail_type', $basketMailType)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature','creator', 'editor', 'sender', 'recipient')->orderBy('id', 'desc')->get();

        // $searchableColumns = [
        //     'subject',
        //     'reference_code',
        //     'mail_type',
        //     'priority',
        //     'confidentiality',
        //     'sender_id',
        //     'recipient_id',
        //     'date_sent',
        //     'date_received',
        //     'content',
        //     'created_by',
        //     'updated_by',
        //     'status',
        //     'is_started',
        //     'is_published',
        //     'is_active',
        //     'is_archived',
        //     'archived_by',
        //     'archived_at',
        // ];

        // $query = $this->applyDynamicSearch($mailItems, $request, $searchableColumns);

        // $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mailItems);

    }

    /**
     * recuperer les mail items assignés de la bannette en fonction de l'utilisateur : l'employé affecté au courrier
     */
    public function getAssigned(Basket $basket, Request $request)
    {
        return $this->getMailItemsByAssigned($basket, $request);
    }

    public function getMailItemsByAssigned(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        $employee = getConnectedEmployee();
        $user = getConnectedUser();

        if (! $employee || ! $user) {
            return MailItemResource::collection(collect());
        }

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyEmployeeInDept = getEmployeesCountOfDepartment($departmentId) === 1;

        // On part d'un Builder propre
        $query = MailItem::query()->where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $items = collect();

        // 1. Affectations directes à l'employé
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', function ($q) use ($assignmentIds) {
                        $q->whereIn('id', $assignmentIds);
                    })->get()
                );
            }
        }

        // 2. Affectations au département (si responsable ou seul employé)
        if ($departmentId && ($isResponsible || $isOnlyEmployeeInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', fn ($q) => $q->whereIn('id', $assignmentIds))->get()
                );
            }
        }

        // 3. Affectations aux groupes de l'employé
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $query->clone()->whereHas('assignments', fn ($q) => $q->whereIn('id', $assignmentIds))->get()
                );
            }
        }

        // Suppression des doublons (un courrier peut être affecté à plusieurs niveaux)
        $uniqueItems = $items->unique('id');

        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at',
        ];

        // Construire un Builder à partir des IDs uniques pour respecter la signature attendue
        $ids = $uniqueItems->pluck('id')->all();
        $baseQuery = MailItem::query()
            ->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
                'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')
            ->whereIn('id', $ids)->orderBy('id', 'desc');

        $query = $this->applyDynamicSearch($baseQuery, $request, $searchableColumns);

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mails);
    }

    public function getCompleted(Basket $basket, Request $request)
    {
        return $this->getMailItemsByCompleted($basket, $request);
    }

    // Terminé
    public function getMailItemsByCompleted(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        $user = auth()->user();
        $canSeeAllCompleted = $user->hasPermissionTo('view_all_completed_mailitems');
        if ($canSeeAllCompleted) {
            $mailItems = MailItem::query()->where('status', 'completed')->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();
            return MailItemResource::collection($mailItems);
        }

        $employee = getConnectedEmployee();

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        // Base : courriers terminés
        $mailItems = MailItem::query()->where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $items = collect();

        // 1. Courriers que l'employé a personnellement traités
        $items = $items->merge(
            $mailItems->clone()
                ->whereHas('treatments', function ($q) use ($user) {
                    $q->where('created_by', $user->id);
                })
                ->get()
        );

        // 2. Courriers assignés directement à l'employé (même s'il n'a pas traité)
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function ($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        // 3. Courriers assignés au département (si responsable ou seul)
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function ($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        // 4. Courriers assignés à un groupe dont il fait partie
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $items = $items->merge(
                    $mailItems->clone()
                        ->whereHas('assignments', function ($q) use ($assignmentIds) {
                            $q->whereIn('id', $assignmentIds);
                        })
                        ->get()
                );
            }
        }

        $uniqueItems = $items->unique('id');

        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at',
        ];

        // Construire un Builder à partir des IDs uniques pour respecter la signature attendue
        $ids = $uniqueItems->pluck('id')->all();
        $baseQuery = MailItem::query()
            ->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
                'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')
            ->whereIn('id', $ids)->orderBy('id', 'desc');

        $query = $this->applyDynamicSearch($baseQuery, $request, $searchableColumns);

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mails);
    }

    public function getSent(Basket $basket, Request $request)
    {
        return $this->getMailItemsBySent($basket, $request);
    }

    // Envoyé
    public function getMailItemsBySent(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        $user = Auth::user();

        $canSeeAllSent = $user->hasPermissionTo('view_all_sent_mailitems');
        if ($canSeeAllSent) {
            $mailItems = MailItem::query()->where('status', 'sent')->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();
            return MailItemResource::collection($mailItems);
        }

        $employee = getConnectedEmployee();

        $departmentId = $employee->department_id;
        // Récupération de tous les départements fils
        $departmentIds = $this->getDepartmentTreeIds($departmentId);
        // Récupération de tous les employés de ces départements
        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        // les user_ids de ces employees
        $userOfEmployeeOfDepartmentIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();
        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        $canSeeAllSent = $user->hasPermissionTo('view_all_sent_mailitems');

        // Base : tous les courriers envoyés
        $mailItems = MailItem::query()->where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $items = collect();

        // 1. Toujours : les courriers que l'utilisateur a créés ou traités
        $items = $items->merge(
            $mailItems->clone()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('treatments', function ($t) use ($user) {
                            $t->where('created_by', $user->id);
                        });
                })
                ->get()
        );

        // 2. Si responsable de département : courriers créés par les membres du département
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $items = $items->merge(
                $mailItems->clone()
                    ->whereIn('created_by', $userOfEmployeeOfDepartmentIds)
                    ->get()
            );
        }

        $uniqueItems = $items->unique('id');

        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at',
        ];

        // Construire un Builder à partir des IDs uniques pour respecter la signature attendue
        $ids = $uniqueItems->pluck('id')->all();
        $baseQuery = MailItem::query()
            ->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
                'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')
            ->whereIn('id', $ids)->orderBy('id', 'desc');

        $query = $this->applyDynamicSearch($baseQuery, $request, $searchableColumns);

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mails);
    }

    public function getReturned(Basket $basket, Request $request): AnonymousResourceCollection
    {
        return $this->getMailItemsByReturned($basket, $request);
    }

    public function getMailItemsByReturned(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        $user = Auth::user();

        $employee = getConnectedEmployee();

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;
        // Récupération de tous les départements fils
        $departmentIds = $this->getDepartmentTreeIds($departmentId);
        // Récupération de tous les employés de ces départements
        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        // les user_ids de ces employees
        $userOfEmployeeOfDepartmentIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();
        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        $canSeeAllReturned = $user->hasPermissionTo('view_all_returned_mailitems');

        // Base : tous les courriers envoyés
        $mailItems = MailItem::query()->where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $items = collect();

        // 1. Toujours : les courriers que l'utilisateur a créés ou traités
        $items = $items->merge(
            $mailItems->clone()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('treatments', function ($t) use ($user) {
                            $t->where('created_by', $user->id);
                        });
                })
                ->get()
        );

        // 2. Si responsable de département : courriers créés par les membres du département
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $items = $items->merge(
                $mailItems->clone()
                    ->whereIn('created_by', $userOfEmployeeOfDepartmentIds)
                    ->get()
            );
        }

        // 3. Si permission spéciale ou superviseur : TOUT voir
        if ($canSeeAllReturned) {
            $items = $mailItems->clone()->get();
        }

        $uniqueItems = $items->unique('id');

        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at',
        ];

        // Construire un Builder à partir des IDs uniques pour respecter la signature attendue
        $ids = $uniqueItems->pluck('id')->all();
        $baseQuery = MailItem::query()
            ->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
                'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')
            ->whereIn('id', $ids);

        $query = $this->applyDynamicSearch($baseQuery, $request, $searchableColumns);

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mails);
    }

    // getFinalised
    public function getFinalised(Basket $basket, Request $request): AnonymousResourceCollection
    {
        return $this->getMailItemsByFinalised($basket, $request);
    }

    public function getMailItemsByFinalised(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        $user = Auth::user();

        //view_all_finalised_mailitems
        $canSeeAllFinalised = $user->hasPermissionTo('view_all_finalised_mailitems');
        if ($canSeeAllFinalised) {
            $mailItems = MailItem::query()->where('status', 'finalised')->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();
            return MailItemResource::collection($mailItems);
        }

        $employee = getConnectedEmployee();

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;
        // Récupération de tous les départements fils
        $departmentIds = $this->getDepartmentTreeIds($departmentId);
        // Récupération de tous les employés de ces départements
        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        // les user_ids de ces employees
        $userOfEmployeeOfDepartmentIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();
        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        $canSeeAllFinalised = $user->hasPermissionTo('view_all_finalised_mailitems');

        // Base : tous les courriers envoyés
        $mailItems = MailItem::query()->where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $items = collect();

        // 1. Toujours : les courriers que l'utilisateur a créés ou traités
        $items = $items->merge(
            $mailItems->clone()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('treatments', function ($t) use ($user) {
                            $t->where('created_by', $user->id);
                        });
                })
                ->get()
        );

        // 2. Si responsable de département : courriers créés par les membres du département
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $items = $items->merge(
                $mailItems->clone()
                    ->whereIn('created_by', $userOfEmployeeOfDepartmentIds)
                    ->get()
            );
        }

        $uniqueItems = $items->unique('id');

        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at',
        ];

        // Construire un Builder à partir des IDs uniques pour respecter la signature attendue
        $ids = $uniqueItems->pluck('id')->all();
        $baseQuery = MailItem::query()
            ->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
                'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')
            ->whereIn('id', $ids)->orderBy('id', 'desc');

        $query = $this->applyDynamicSearch($baseQuery, $request, $searchableColumns);

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mails);
    }

    public function getSubmitted(Basket $basket, Request $request)
    {
        return $this->getMailItemsBySubmitted($basket, $request);
    }

    public function getMailItemsBySubmitted(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;

        $basketStatus = $basketCode;

        // Récupérer les courriers
        $mailItems = MailItem::where('status', $basketStatus)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();

        // $searchableColumns = [
        //     'subject',
        //     'reference_code',
        //     'mail_type',
        //     'priority',
        //     'confidentiality',
        //     'sender_id',
        //     'recipient_id',
        //     'date_sent',
        //     'date_received',
        //     'content',
        //     'created_by',
        //     'updated_by',
        //     'status',
        //     'is_started',
        //     'is_published',
        //     'is_active',
        //     'is_archived',
        //     'archived_by',
        //     'archived_at',
        // ];

        // $query = $this->applyDynamicSearch($mailItems, $request, $searchableColumns);

        // $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mailItems);

    }

    public function getInProgress(Basket $basket, Request $request): AnonymousResourceCollection
    {
        return $this->getMailItemsByInProgress($basket, $request);
    }

    public function getMailItemsByInProgress(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $employee = getConnectedEmployee();
        $user     = auth()->user();
        $canSeeAllInProgress = $user->hasPermissionTo('view_all_in_progress_mailitems');
        if ($canSeeAllInProgress) {
            $mailItems = MailItem::query()->where('status', 'in_progress')->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();
            return MailItemResource::collection($mailItems);
        }

        $employeeId     = $employee->id;
        $departmentId   = $employee->department_id;
        $employeeGroups = $employee->groups ?? collect();

        $isResponsible = $employee->is_responsible ?? false;
        $isOnlyInDept  = $departmentId && getEmployeesCountOfDepartment($departmentId) === 1;

        // Tous les courriers en cours de traitement
        $mailItems = MailItem::query()->where('status', 'in_progress')->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
        'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc');

        $itemsByEmployee    = collect();
        $itemsByDepartment  = collect();
        $itemsByGroup       = collect();

        // 1. Affectation directe à l'employé + il a déjà traité
        if ($employeeId) {
            $assignmentIds = Assignable::where('assignable_type', Employee::class)
                ->where('assignable_id', $employeeId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByEmployee = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // 2. Affectation au département (responsable ou seul employé) + il a déjà traité
        if ($departmentId && ($isResponsible || $isOnlyInDept)) {
            $assignmentIds = Assignable::where('assignable_type', Department::class)
                ->where('assignable_id', $departmentId)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByDepartment = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // 3. Affectation via un groupe dont il fait partie + il a déjà traité
        if ($employeeGroups->isNotEmpty()) {
            $groupIds = $employeeGroups->pluck('id');

            $assignmentIds = Assignable::where('assignable_type', Group::class)
                ->whereIn('assignable_id', $groupIds)
                ->pluck('mail_assignment_id');

            if ($assignmentIds->isNotEmpty()) {
                $itemsByGroup = $mailItems->clone()
                    ->whereHas('assignments', function($query) use ($assignmentIds) {
                        $query->whereIn('id', $assignmentIds);
                    })
                    ->whereHas('treatments', function($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->get();
            }
        }

        // Fusion et suppression des doublons
        $allItems = $itemsByEmployee
            ->merge($itemsByDepartment)
            ->merge($itemsByGroup)
            ->unique('id');

        return MailItemResource::collection($allItems);
    }


    public function getDraft(Basket $basket, Request $request)
    {
        return $this->getMailItemsByDraft($basket, $request);
    }

    public function getMailItemsByDraft(Basket $basket, Request $request): AnonymousResourceCollection
    {
        $basketCode = $basket->code;
        $user = getConnectedUser();
        $basketStatus = $basketCode;
        // Récupérer les courriers
        $mailItems = MailItem::where('status', $basketStatus)->where('created_by', $user->id)->with('sender', 'recipient', 'assignments.employees', 'assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature', 'creator', 'editor')->orderBy('id', 'desc')->get();

        // $searchableColumns = [
        //     'subject',
        //     'reference_code',
        //     'mail_type',
        //     'priority',
        //     'confidentiality',
        //     'sender_id',
        //     'recipient_id',
        //     'date_sent',
        //     'date_received',
        //     'content',
        //     'created_by',
        //     'updated_by',
        //     'status',
        //     'is_started',
        //     'is_published',
        //     'is_active',
        //     'is_archived',
        //     'archived_by',
        //     'archived_at',
        // ];

        // $query = $this->applyDynamicSearch($mailItems, $request, $searchableColumns);

        // $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailItemResource::collection($mailItems);

    }

    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }

        return array_unique($ids);
    }
}
