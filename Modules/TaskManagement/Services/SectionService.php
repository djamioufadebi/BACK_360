<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\SectionRepository;

class SectionService 
{
    public function __construct(
        protected SectionRepository $sectionRepository
    ) {}

    public function getAllSection(Request $request): AnonymousResourceCollection
    {
        return $this->sectionRepository->getAllSection($request);
    }

    public function createSection(array $data): Section
    {
        return $this->sectionRepository->create($data);
    }

    public function updateSection(Section $section, array $data): Section
    {
        return $this->sectionRepository->update($section, $data);
    }

    public function deleteSection(Section $section): bool
    {
        return $this->sectionRepository->delete($section);
    }

    public function getSectionById(int $id): ?Section
    {
        return $this->sectionRepository->getSectionById($id);
    }

    public function getSectionByUuid(string $uuid): ?Section
    {
        return $this->sectionRepository->getSectionByUuid($uuid);
    }
}