<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Modules\AdministrativeManagement\Repositories\Contracts\ServiceNoteInterface;
use Modules\AdministrativeManagement\Transformers\ServiceNote\ServiceNoteResource;

class ServiceNoteRepository implements ServiceNoteInterface
{
    public function __construct(protected DocumentService $document_service) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = ServiceNote::with(['recipients', 'document'])->orderBy('created_at', 'desc');
        $notes = customMultipleResearch(
            $query,
            $request->only([
                'q',
                'filter_by_id',
                'sort_by',
                'sort_order',
                'per_page'
            ]),
            [
                'title',
                'description',
                'content',
                'status',
                'created_by',
                'updated_by',
                'created_at',
                'updated_at'
            ],
            'id'
        );

        if ($notes->isEmpty()) {
            Log::warning('Aucune donnée de note de service trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return ServiceNoteResource::collection($notes);
    }

    public function create(array $data): ServiceNote
    {
        return DB::transaction(function () use ($data) {
            $service_note = ServiceNote::create($data);
            if (isset($data['document_path']) && $data['document_path']) {
               $this->document_service->createDocument($service_note, $data['document_path'], 'service_notes_attachments');
            }
            return $service_note;
        });
    }

    public function findByUuid($uuid): ServiceNote
    {
        $service_note = ServiceNote::where('uuid', $uuid)->first();
        if (!$service_note) {
            throw new ModelNotFoundException('Note de service non trouvée');
        }
        return $service_note;
    }

    public function findById($id): ServiceNote
    {
        $service_note = ServiceNote::find($id);
        if (!$service_note) {
            throw new ModelNotFoundException('Note de service non trouvée');
        }
        return $service_note;
    }

    public function update(ServiceNote $service_note, array $data): ServiceNote
    {
        $service_note->update($data);
        return $service_note;
    }

    public function delete(ServiceNote $service_note): bool
    {
        return $service_note->delete();
    }


    public function attachRecipients(ServiceNote $service_note, array $employees): ServiceNote
    {
        $service_note->recipients()->attach($employees);
        return $service_note;
    }

    public function detachRecipients(ServiceNote $service_note, array $employees): ServiceNote
    {
        $service_note->recipients()->detach($employees);
        return $service_note;
    }
}
