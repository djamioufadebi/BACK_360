<?php

namespace Modules\AbsenceManagement\Services;

use Modules\AbsenceManagement\Repositories\Eloquent\AbsenceStatRepository;

class AbsenceStatService 
{
    
    public function __construct(
        private AbsenceStatRepository $absence_repository,
    ) {}
        

    public function getAbsenceStats($user)
    {
        return $this->absence_repository->getAbsenceStats($user);
    }

}