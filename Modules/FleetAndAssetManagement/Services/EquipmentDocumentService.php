<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentDocument;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentDocumentRepository;

class EquipmentDocumentService 
{
    public function __construct(protected EquipmentDocumentRepository $equipment_document_repository) {}

    public function getAllEquipmentDocuments(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_document_repository->all($request);
    }

    public function createEquipmentDocument(array $payload): EquipmentDocument
    {
        return DB::transaction(function() use ($payload) {
            return $this->equipment_document_repository->create($payload);
        });
    }

    public function updateEquipmentDocument(EquipmentDocument $equipment_document, array $payload): EquipmentDocument
    {
        return DB::transaction(function() use ($equipment_document, $payload){
            return $this->equipment_document_repository->update($equipment_document, $payload);
        });
    }

    public function deleteEquipmentDocument(EquipmentDocument $equipment_document): bool
    {
        return $this->equipment_document_repository->delete($equipment_document);
    }

    public function findByUuid(string $uuid): ?EquipmentDocument
    {
        return $this->equipment_document_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?EquipmentDocument
    {
        return $this->equipment_document_repository->findById($id);
    }
}