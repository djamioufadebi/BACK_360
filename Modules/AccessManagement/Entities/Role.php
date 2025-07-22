<?php

namespace Modules\AccessManagement\Entities;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = [
        'label',
        'name',
        'guard_name',
    ];
}
