<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\AnnounceRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Announce\AnnounceResource;
use Modules\AdministrativeManagement\Repositories\Contracts\AnnounceInterface;

class AnnounceRepository implements AnnounceInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Announce::query()->orderBy('created_at', 'desc');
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

    public function create(array $data): Announce
    {
        return Announce::create($data);
    }

    public function findByUuid($uuid): Announce
    {
        $announce = Announce::where('uuid', $uuid)->first();
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function findById($id): Announce
    {
        $announce = Announce::find($id);
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function findBySlug(string $slug): Announce
    {
        $announce = Announce::where('slug', $slug)->first();
        if (!$announce) {
            throw new ModelNotFoundException('Annonce non trouvée');
        }
        return $announce;
    }

    public function update(Announce $announce, array $data): Announce
    {
        $announce->update($data);
        return $announce;
    }

    public function delete(Announce $announce): bool
    {
        return $announce->delete();
    }
}
