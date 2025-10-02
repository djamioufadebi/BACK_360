<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Modules\TaskManagement\Repositories\Contracts\SectionInterface;
use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Transformers\SectionResource;

class SectionRepository implements SectionInterface 
{
    public function getAllSection(Request $request): AnonymousResourceCollection
    {
        $sections = Section::all();
        return SectionResource::collection($sections);
    }

    public function create(array $data): Section
    {
        return Section::create($data);
    }

    public function update(Section $section, array $data): Section
    {
        $section->update($data);
        return $section;
    }

    public function delete(Section $section): bool
    {
        $section->delete();
        return true;
    }

    public function getSectionById(int $id): ?Section
    {
        return Section::find($id);
    }

    public function getSectionByUuid(string $uuid): ?Section
    {
        return Section::where('uuid', $uuid)->first();
    }
}