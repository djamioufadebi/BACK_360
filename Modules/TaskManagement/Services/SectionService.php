<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\SectionRepository;

class SectionService 
{
    public function __construct(
        protected SectionRepository $sectionRepository
    ) {}

    public function getAllSection( TaskPlanning $planning, Request $request): AnonymousResourceCollection
    {
        return $this->sectionRepository->getAllSection($planning, $request);
    }

    public function createSection(TaskPlanning $planning, array $data): Section
    {   
        $data['task_planning_id'] = $planning->id;
        return $this->sectionRepository->create($data, $planning);
    }

    public function updateSection(TaskPlanning $planning, Section $section, array $data): Section
    {
        return $this->sectionRepository->update($planning, $section, $data);
    }

    public function deleteSection(TaskPlanning $planning, Section $section): bool
    {
        return $this->sectionRepository->delete($planning, $section);
    }

    public function getSectionById( TaskPlanning $planning, int $id): ?Section
    {
        return $this->sectionRepository->getSectionById($planning , $id);
    }

    public function getSectionByUuid( TaskPlanning $planning, string $uuid): ?Section
    {
        return $this->sectionRepository->getSectionByUuid( $planning, $uuid);
    }
}