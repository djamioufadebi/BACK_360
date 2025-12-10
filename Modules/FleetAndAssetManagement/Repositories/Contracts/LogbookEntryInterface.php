<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface LogbookEntryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?LogbookEntry;
    public function findByUuid(string $uuid): ?LogbookEntry;
    public function create(array $data): LogbookEntry;
    public function update(LogbookEntry $logbook_entry, array $data): LogbookEntry;
    public function delete(LogbookEntry $logbook_entry): bool;
}