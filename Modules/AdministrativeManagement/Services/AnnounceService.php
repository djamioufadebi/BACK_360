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

    public function findAnnounceBySlug($slug)
    {
        return $this->repository->findAnnounceBySlug($slug);
    }

    public function updateAnnounce($slug, array $data)
    {
        $announce = $this->findAnnounceBySlug($slug);
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $announce->update($data);
        return $announce;
    }

    public function deleteAnnounce($slug)
    {
        $announce = $this->findAnnounceBySlug($slug);
        $announce->delete();
    }

    public function publishAnnounce($slug)
    {
        $announce = $this->findAnnounceBySlug($slug);
        $announce->update(['publish_at' => now(), 'status' => 'published']);
        return $announce;
    }

    public function disableAnnounce($slug)
    {
        $announce = $this->findAnnounceBySlug($slug);
        $announce->update(['is_active' => false]);
        return $announce;
    }

    public function archiveAnnounce($slug)
    {
        $announce = $this->findAnnounceBySlug($slug);
        $announce->update(['is_archived' => true]);
        return $announce;
    }
}
