<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface SectionInterface
{
    public function getAllSection(Request $request): AnonymousResourceCollection;
    public function create(array $data): Section;
    public function update(Section $section, array $data): Section;

    public function getSectionById(int $id): ?Section;
    public function getSectionByUuid(string $uuid): ?Section;
    public function delete(Section $section): bool;
}