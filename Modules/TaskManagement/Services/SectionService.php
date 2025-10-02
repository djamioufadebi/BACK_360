<?php

namespace Modules\TaskManagement\Services;

class SectionService 
{
    public function __construct(
        protected SectionInterface $sectionInterface
    ) {}

    public function create($data)
    {
        return $this->sectionInterface->create($data);
    }

    public function update($data)
    {
        return $this->sectionInterface->update($data);
    }

    public function delete($data)
    {
        return $this->sectionInterface->delete($data);
    }
}