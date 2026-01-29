<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\AdministrativeManagement\Repositories\Contracts\ServiceNoteInterface;
use Modules\AdministrativeManagement\Transformers\ServiceNote\ServiceNoteResource;

class ServiceNoteRepository implements ServiceNoteInterface
{
    public function __construct(protected DocumentService $document_service) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $userId = $user->id;

        $employee = $user->target;
        $employeeId = $employee?->id;

        // Permission globale : voit absolument tout
        $canViewAll = $user->hasPermissionTo('view_all_service_notes');

        $query = ServiceNote::query()
            ->with([
                'recipients', 
                'document',
                'creator'
            ])
            ->select('service_notes.*')
            ->orderBy('created_at', 'desc');

        if ($canViewAll) {
            // Admin RH ou DG → voit tout (brouillon, publié, privé, public)
        } else {
            // Utilisateur standard → visibilité restreinte
            $query->where(function ($q) use ($employeeId, $userId) {
                // 1. Notes publiques + publiées → visibles par tous
                $q->where('audience_type', 'public')
                    ->where('is_published', true)
                     ->where('status', 'published');

                // 2. Notes privées dont MON EMPLOYEE est destinataire (quel que soit le statut)
                if ($employeeId) {
                    $q->orWhere(function ($sub) use ($employeeId) {
                        $sub->where('audience_type', 'private')
                            ->whereHas('recipients', fn($r) => $r->where('employee_id', $employeeId))
                         ->where('is_published', true)
                         ->where('status', 'published');
                    });
                }

                // 3. Toutes les notes créées par moi 
                $q->orWhere('created_by', $userId);
            });
        }

        // Recherche, filtres, tri, pagination
        $notes = customMultipleResearch(
            $query,
            $request->only([
                'q',
                'filter_by_id',
                'filter_by_status',
                'filter_by_audience',
                'sort_by',
                'sort_order',
                'per_page'
            ]),
            [
                'title',
                'description',
                'content',
                'status',
                'audience_type',
                'created_by',
                'updated_by'
            ],
            'id'
        );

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

    public function synchronizeRecipients(ServiceNote $service_note, array $employees): ServiceNote
    {
        $service_note->recipients()->sync($employees);
        return $service_note;
    }

    public function detachRecipients(ServiceNote $service_note, array $employees): ServiceNote
    {
        $service_note->recipients()->detach($employees);
        return $service_note;
    }
}
