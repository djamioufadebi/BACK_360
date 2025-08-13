<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AnnounceInterface
{
    public function getAllAnnounces(Request $request): AnonymousResourceCollection;
    public function createAnnounce(array $data);
    public function findAnnounceByUuid($uuid);
    public function findAnnounceBySlug($slug);
    public function updateAnnounce($uuid, array $data);
    public function deleteAnnounce($uuid);
}
