<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailItem;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailAssignment extends Model
{
    use HasFactory, HasUuid, TrackUser;


    protected $fillable = ['mail_id', 'assigned_to', 'instructions', 'priority', 'status', 'deadline', 'scheduled_reminder_ids', 'processing_department_id'];

    protected $casts = [
        'deadline' => 'datetime',
        'scheduled_reminder_ids' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function MailItem(): BelongsTo
    {
        return $this->belongsTo(MailItem::class, 'mail_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    public function processingDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'processing_department_id');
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
