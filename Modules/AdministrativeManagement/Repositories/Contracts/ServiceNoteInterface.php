<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface ServiceNoteInterface
{
    public function create(array $data): ServiceNote;
    public function all(Request $request): AnonymousResourceCollection;
    public function findByUuid($uuid): ServiceNote;
    public function findById($id): ServiceNote;
    public function update(ServiceNote $serviceNote, array $data): ServiceNote;
    public function delete(ServiceNote $serviceNote): bool;
}
