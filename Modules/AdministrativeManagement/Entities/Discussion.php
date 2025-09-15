<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\FileManagement\Entities\Document;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\Message;

class Discussion extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'created_by',
        'description',
        'status',
        'is_active',
        'disabled_at',
        'is_disabled',
        'updated_by',
        'archived_at',
        'is_archived',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_disabled' => 'boolean',
        'disabled_at' => 'datetime',
        'is_archived' => 'boolean',
        'archived_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_discussion', 'discussion_id', 'employee_id')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
