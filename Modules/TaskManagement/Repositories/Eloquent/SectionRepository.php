<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\SectionResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\SectionInterface;

class SectionRepository implements SectionInterface
{
    public function getAllSection(TaskPlanning $planning, Request $request): AnonymousResourceCollection
    {
        $sections = Section::all();
        return SectionResource::collection($sections);
    }

    public function create(array $data, TaskPlanning $planning): Section
    {
        // La section est créée pour ce planning
        $data['task_planning_id'] = $planning->id;
        return Section::create($data);
    }

    public function update(TaskPlanning $planning, Section $section, array $data): Section
    {
        // On s'assure que la section appartient bien au planning
        if ($section->task_planning_id !== $planning->id) {
            throw new ModelNotFoundException("La section ne fait pas partie de ce planning.");
        }
        $section->update($data);
        return $section;
    }

    public function delete(TaskPlanning $planning, Section $section): bool
    {
        // On s'assure que la section appartient bien au planning
        if ($section->task_planning_id !== $planning->id) {
            throw new ModelNotFoundException("La section ne fait pas partie de ce planning.");
        }
        $section->delete();
        return true;
    }

    public function getSectionById( TaskPlanning $planning, int $id): ?Section
    {
        // On s'assure que la section appartient bien au planning
        $section = Section::find($id);
        if ($section->task_planning_id !== $planning->id) {
            throw new ModelNotFoundException("La section ne fait pas partie de ce planning.");
        }
        return $section->fresh(['creator', 'editor', 'planning', 'tasks']);
    }

    public function getSectionByUuid(TaskPlanning $planning, string $uuid): ?Section
    {
        $section = Section::where('uuid', $uuid)->first();
        if ($section->task_planning_id !== $planning->id) {
            throw new ModelNotFoundException("La section ne fait pas partie de ce planning.");
        }
        return $section->fresh(['creator', 'editor', 'planning', 'tasks']);
    }
}
