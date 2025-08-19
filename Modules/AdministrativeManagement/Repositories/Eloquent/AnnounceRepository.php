<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\AnnounceRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Announce\AnnounceResource;
use Modules\AdministrativeManagement\Repositories\Contracts\AnnounceInterface;

class AnnounceRepository implements AnnounceInterface
{
    public function getAllAnnounces(Request $request): AnonymousResourceCollection
    {
        $query = Announce::query();
        $announces = customMultipleResearch(
            $query,
            $request->only([
                'q',
                'filter_by_id',
                'sort_by',
                'sort_order',
                'per_page'
            ]),
            [
                'name',
                'description',
                'department_manager',
                'title',
                'slug',
                'content',
                'priority',
                'category',
                'visibility_scope',
                'target_departments',
                'published_by',
                'publish_at',
                'expiration_date',
                'is_archived',
                'file_path',
                'created_by',
                'updated_by',
                'status'
            ],
            'id'
        );

        if ($announces->isEmpty()) {
            Log::warning('Aucune donnée d\'annonce trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return AnnounceResource::collection($announces);
    }

    public function createAnnounce(array $data)
    {
        return Announce::create($data);
    }

    public function findAnnounceByUuid($uuid)
    {
        return Announce::where('uuid', $uuid)->firstOrFail();
    }

    public function findAnnounceBySlug($slug)
    {
        return Announce::where('slug', $slug)->firstOrFail();
    }

    public function updateAnnounce($uuid, array $data)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->update($data);
        return $announce;
    }

    public function deleteAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->delete();
    }
}
