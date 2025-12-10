<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\LogbookEntryRepository;

class LogbookEntryService 
{
    public function __construct(protected LogbookEntryRepository $logbook_entry_repository) {}

    public function getAllLogbookEntries(Request $request): AnonymousResourceCollection
    {
        return $this->logbook_entry_repository->all($request);
    }

    public function createLogbookEntry(array $payload): LogbookEntry
    {
        return DB::transaction(function () use ($payload) {
            return $this->logbook_entry_repository->create($payload);
        });
    }

    public function updateLogbookEntry(LogbookEntry $logbook_entry, array $payload): LogbookEntry
    {
        return DB::transaction(function () use ($logbook_entry, $payload) {
            return $this->logbook_entry_repository->update($logbook_entry, $payload);
        });
    }

    public function deleteLogbookEntry(LogbookEntry $logbook_entry): bool
    {
        return $this->logbook_entry_repository->delete($logbook_entry);
    }

    public function findByUuid(string $uuid): ?LogbookEntry
    {
        return $this->logbook_entry_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?LogbookEntry
    {
        return $this->logbook_entry_repository->findById($id);
    }
}