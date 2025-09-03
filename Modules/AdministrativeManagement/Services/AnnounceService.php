<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\AnnounceRepository;

class AnnounceService
{

    public function __construct(protected AnnounceRepository $repository) {}

    public function getAllAnnounces(Request $request): AnonymousResourceCollection
    {
        return $this->repository->all($request);
    }

    public function createAnnounce(array $data): Announce
    {
        $data['slug'] = Str::slug($data['title']);
        return $this->repository->create($data);
    }

    public function findById($id): Announce
    {
        return $this->repository->findById($id);
    }

    public function updateAnnounce(Announce $announce, array $data): Announce
    {
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $announce->update($data);
        return $announce;
    }

    public function deleteAnnounce(Announce $announce): bool
    {
        return $announce->delete();
    }

    public function publishAnnounce(Announce $announce)
    {
        if (!$announce->is_published) {
            $announce->update([
                'published_by' => auth()->id(),
                'is_published' => true,
                'is_active' => true,
                'publish_at' => now(),
                'status' => 'published'
            ]);
        } else {
            $announce->update([
                'published_by' => null,
                'is_published' => false,
                'publish_at' => null,
                'status' => 'unpublished'
            ]);
        }
        return $announce;
    }

    public function disableAnnounce(Announce $announce)
    {
        if ($announce->is_active) {
            $announce->update([
                'is_active' => false,
                'status' => 'disabled'
            ]);
        }
        else {
            $announce->update([
                'is_active' => true,
                'status' => 'enabled'
            ]);
        }

        return $announce;
    }

    public function archiveAnnounce(Announce $announce)
    {
        $announce->update([
            'is_archived' => true,
            'archived_by' => auth()->id(),
            'archived_at' => now(),
            'is_active' => false,
            'is_published' => false,
            'status' => 'archived'
        ]);
        return $announce;
    }
}
