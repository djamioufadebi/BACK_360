<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\TaskPlanning;

interface SectionInterface
{
    public function getAllSection(TaskPlanning $planning, Request $request): AnonymousResourceCollection;
    public function create(array $data, TaskPlanning $planning): Section;
    public function update(TaskPlanning $planning, Section $section, array $data): Section;

    public function getSectionById( TaskPlanning $planning, int $id): ?Section;
    public function getSectionByUuid(TaskPlanning $planning, string $uuid): ?Section;
    public function delete(TaskPlanning $planning, Section $section): bool;
}