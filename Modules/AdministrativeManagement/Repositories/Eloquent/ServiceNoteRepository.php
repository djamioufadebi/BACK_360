<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Modules\AdministrativeManagement\Entities\ServiceNote;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Contracts\ServiceNoteInterface;
use Modules\AdministrativeManagement\Transformers\ServiceNote\ServiceNoteResource;

class ServiceNoteRepository implements ServiceNoteInterface
{
    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        $query = ServiceNote::query();
        $notes = customMultipleResearch(
            $query,
            $request->only([
            'q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'
            ]),
            [
            'title', 'description', 'content', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'
            ],
            'id'
        );

        if ($notes->isEmpty()) {
            Log::warning('Aucune donnée de note de service trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return ServiceNoteResource::collection($notes);
    }

    public function createNote(array $data)
    {
        return ServiceNote::create($data);
    }

    public function findNoteByUuid($uuid)
    {
        return ServiceNote::where('uuid', $uuid)->firstOrFail();
    }

    public function updateNote($uuid, array $data)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update($data);
        return $note;
    }

    public function deleteNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->delete();
    }
}
