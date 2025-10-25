<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\MailManagement\Entities\Basket;
use Modules\MailManagement\Entities\BasketFavorite;
use Modules\MailManagement\Services\BasketQueryService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Transformers\Basket\BasketResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Repositories\Contracts\BasketRepositoryInterface;

class BasketRepository implements BasketRepositoryInterface
{

    public function __construct(protected BasketQueryService $queryService) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();

        $q = Basket::query()->where('is_active', true)
            ->when($request->filled('search'), function ($qq) use ($request) {
                $s = $request->string('search');
                $qq->where(function ($w) use ($s) {
                    $w->where('label', 'like', "%$s%")
                        ->orWhere('code', 'like', "%$s%");
                });
            })
            ->where(function ($q) use ($user) {
                $q->where('type', 'system')
                    ->orWhere(function ($q) use ($user) {
                        $q->where('type', 'personal')->where('owner_id', $user->id);
                    })
                    ->orWhere(function ($q) use ($user) {
                        $q->where('type', 'shared')
                            ->whereHas('visibilities', function ($v) use ($user) {
                                $v->where(function ($w) use ($user) {
                                    $w->where('visible_type', get_class($user))
                                        ->where('visible_id', $user->id);
                                    // à étendre pour Department/Group/Role si besoin
                                    $w->orWhere(function ($w) use ($user) {
                                        $w->where('visible_type', 'Modules\\HRManagement\\Entities\\Department')
                                            ->where('visible_id', $user->department_id);
                                    });
                                });
                            });
                    });
            })
            ->orderByRaw('order_index is null, order_index asc')
            ->orderBy('label');

        $baskets = $q->paginate($request->integer('per_page', 20));
        return BasketResource::collection($baskets);
    }

    public function findById(int $id): ?Basket
    {
        return Basket::with(['owner', 'visibilities', 'favorites'])->find($id);
    }

    public function findByUuid(string $uuid): Basket
    {
        $basket = Basket::with(['owner', 'visibilities', 'favorites'])->where('uuid', $uuid)->first();
        if (!$basket) throw new ModelNotFoundException("Bannette non trouvée.");
        return $basket;
    }

    public function create(array $data): Basket
    {
        return DB::transaction(function () use ($data) {

            $basket = Basket::create($data);

            // visibilités optionnelles
            if (!empty($data['visibilities'])) {
                foreach ($data['visibilities'] as $v) {
                    $basket->visibilities()->create([
                        'visible_type' => $v['type'], // ex: App\Models\User
                        'visible_id'   => $v['id'],
                        'permission'   => $v['permission'] ?? 'view',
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
                        'visible_id'   => $v['id'],
                        'permission'   => $v['permission'] ?? 'view',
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
        $qb = $basket->filter_mode === 'sql'
            ? $this->queryService->runSql($basket)     
            : $this->queryService->buildQuery($basket); 

        $perPage = $request->integer('per_page', 15);
        $items   = $qb->paginate($perPage); 


        $count   = $items->total();

        return MailItemResource::collection($items)->additional([
            'count' => $count,      
        ]);
    }

    public function toggleFavorite(Basket $basket): void
    {
        $userId = Auth::id();
        $existing = BasketFavorite::where('basket_id', $basket->id)->where('user_id', $userId)->first();
        if ($existing) $existing->delete();
        else BasketFavorite::create(['basket_id' => $basket->id, 'user_id' => $userId]);
    }

    public function favorites(Request $request): AnonymousResourceCollection
    {
        $userId = Auth::id();
        $baskets = Basket::query()
            ->whereHas('favorites', fn($q) => $q->where('user_id', $userId))
            ->orderBy('label')->paginate($request->integer('per_page', 30));
        return BasketResource::collection($baskets);
    }
}
