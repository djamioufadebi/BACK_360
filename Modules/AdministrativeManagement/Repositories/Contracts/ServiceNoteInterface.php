<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface ServiceNoteInterface
{
    public function getAllNotes(Request $request): AnonymousResourceCollection;
    public function createNote(array $data);
    public function findNoteByUuid($uuid);
    public function updateNote($uuid, array $data);
    public function deleteNote($uuid);
}
