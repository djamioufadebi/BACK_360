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
        //On peut aussi group by status? ceux qui sont publishés et ceux qui ne sont pas publishés, actifs et inactifs
        //envoyé la liste en fonction de l'utilisateur connecté : s'il est assigné à la note et qu'il est dans les destinataires
        $query = ServiceNote::with(['recipients', 'document'])
            ->orderBy('created_at', 'desc')
            ->whereHas('recipients', function ($q) {
                $q->where('user_id', auth()->id());
            });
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
        return DB::transaction(function () use ($service_note, $data) {
            // Mise à jour des données de la note de service
            $service_note->update($data);

            // Gestion du document
            $existingDocument = $service_note->document()->first();
            
            if (isset($data['document_path']) && $data['document_path']) {
                $this->document_service->updateDocument(
                    $existingDocument,  
                    $service_note,      
                    $data['document_path'],  
                    'service_notes_attachments'  
                );
            } elseif ($existingDocument) {
                // Suppression du document si aucun fichier n'est spécifié
                $this->document_service->deleteDocument($existingDocument, 'service_notes_attachments');
            }

            return $service_note;
        });
    }

    public function delete(ServiceNote $service_note): bool
    {
        return DB::transaction(function () use ($service_note) {
            $service_note->delete();
            $service_note->recipients()->detach();
            if ($service_note->document()->first()) {
                $this->document_service->deleteDocument($service_note->document()->first(), 'service_notes_attachments');
            }
            return true;
        });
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
