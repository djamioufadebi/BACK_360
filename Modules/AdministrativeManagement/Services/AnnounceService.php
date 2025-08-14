<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\AnnounceRepository;

class AnnounceService
{
    protected AnnounceRepository $repository;

    public function __construct(AnnounceRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAnnounces(Request $request): AnonymousResourceCollection
    {
        return $this->repository->getAllAnnounces($request);
    }

    public function createAnnounce(array $data)
    {
        $data['slug'] = Str::slug($data['title']);
        return $this->repository->createAnnounce($data);
    }

    public function findAnnounceByUuid($uuid)
    {
        return $this->repository->findAnnounceByUuid($uuid);
    }

    public function updateAnnounce($uuid, array $data)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $announce->update($data);
        return $announce;
    }

    public function deleteAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->delete();
    }

    public function publishAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->update([
            'published_by' => auth()->id(),
            'is_published' => true,
            'is_active' => true,
            'publish_at' => now(),
            'status' => 'published'
        ]);
        return $announce;
    }

    public function disableAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->update([
            'is_active' => false,
            'status' => 'disabled'
        ]);
        return $announce;
    }

    public function enableAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
        $announce->update([
            'is_active' => true,
            'status' => 'enabled'
        ]);
        return $announce;
    }

    public function archiveAnnounce($uuid)
    {
        $announce = $this->findAnnounceByUuid($uuid);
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
