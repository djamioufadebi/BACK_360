<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\Basket;
use Modules\MailManagement\Entities\BasketFavorite;
use Modules\MailManagement\Repositories\Contracts\BasketRepositoryInterface;
use Modules\MailManagement\Services\BasketQueryService;
use Modules\MailManagement\Transformers\Basket\BasketResource;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;

class BasketRepository implements BasketRepositoryInterface
{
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
}
