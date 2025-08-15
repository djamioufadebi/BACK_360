<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\ServiceNoteRepository;


class ServiceNoteService
{
    protected ServiceNoteRepository $repository;

    public function __construct(ServiceNoteRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllNotes(Request $request): AnonymousResourceCollection
    {
        return $this->repository->getAllNotes($request);
    }

    public function createNote(array $data)
    {
        return $this->repository->createNote($data);
    }

    public function findNoteByUuid($uuid)
    {
        return $this->repository->findNoteByUuid($uuid);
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
        $note->recipients()->detach(); // Supprime les associations
        $note->delete();
    }

    public function publishNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update([
            'published_at' => now(),
            'status' => 'published',
            'is_published' => true
        ]);
        return $note;
    }

    public function disableNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update(['is_active' => false]);
        return $note;
    }

    public function enableNote($uuid)
    {
        $note = $this->findNoteByUuid($uuid);
        $note->update(['is_active' => true]);
        return $note;
    }
}
