<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Section extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'name',
        'description',
        'status',
        'is_active',
    ];


    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    protected $dates = [
        'created_at',
        'updated_at',
    ];


    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
    
}
