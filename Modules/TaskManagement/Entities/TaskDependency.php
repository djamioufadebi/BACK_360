<?php

namespace Modules\TaskManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;

class TaskDependency extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'blocking_task_id',
        'blocked_task_id',
        'created_at',
        'updated_at',
    ];
    
}
