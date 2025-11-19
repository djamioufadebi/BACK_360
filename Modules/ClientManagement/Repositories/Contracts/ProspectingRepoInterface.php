<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Prospecting;

interface ProspectingRepoInterface
{
    public function getAll(Request $request);

    public function getEmployeeProspectings(Request $request): AnonymousResourceCollection;

    public function create($data): Prospecting;

    public function findByUUid($uuid): Prospecting;

    public function findById($id): Prospecting;

    public function update(Prospecting $prospecting, $data): Prospecting;

    public function delete(Prospecting $prospecting): bool;
}