<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\SiteInterface;

class SiteRepository implements SiteInterface
{

    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $sites = Site::with(['creator', 'editor', 'equipments', 'manager']);

        $searchable = [
            'code',
            'name',
            'description',
            'address',
            'city',
            'state',
            'zip_code',
            'country',
            'latitude',
            'longitude',
            'is_active'
        ];

        $sites->orderByDesc('created_at');
        $sites = $this->applyDynamicSearch($sites, $request, $searchable);

        $sites = $this->applyDynamicPagination($sites, $request, $searchable);
        return SiteResource::collection($sites);
    }

    public function findById(int $id): ?Site
    {
        return Site::with(['creator', 'editor', 'equipments', 'manager'])->find($id);
    }

    public function findByUuid(string $uuid): ?Site
    {
        return Site::with(['creator', 'editor', 'equipments', 'manager'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): Site
    {
        return Site::create($data);
    }

    public function update(Site $site, array $data): Site
    {
        $site->update($data);
        return $site;
    }

    public function delete(Site $site): bool
    {
        $site->delete();
        return true;
    }

    public function getEquipments(Site $site): AnonymousResourceCollection
    {
        $equipments = $site->equipments;
        return EquipmentResource::collection($equipments);
    }

    public function activate(Site $site): Site
    {
        $site->is_active = !$site->is_active;
        $site->save();
        return $site;
    }
}