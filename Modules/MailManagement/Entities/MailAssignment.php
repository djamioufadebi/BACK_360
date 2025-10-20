<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailTreatment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class MailAssignment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['mail_id', 'instructions', 'priority', 'parent_id', 'status', 'deadline', 'scheduled_reminder_ids', 'action'];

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

    public function treatments(): HasMany
    {
        return $this->hasMany(MailTreatment::class, 'mail_assignment_id');
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

      /**
     * Obtenir l'affectation parente (si elle existe).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(MailAssignment::class, 'parent_id');
    }

    /**
     * Obtenir les affectations enfants (déléguées).
     */
    public function children(): HasMany
    {
        return $this->hasMany(MailAssignment::class, 'parent_id');
    }

    /**
     * Obtenir tous les employés assignés 
     */
    public function employees()
    {
        return $this->morphedByMany(Employee::class, 'assignable');
    }

    public function groups()
    {
        return $this->morphedByMany(Group::class, 'assignable');
    }
    /**
     * Obtenir tous les départements assignés
     */
    public function departments()
    {
        return $this->morphedByMany(Department::class, 'assignable');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    
}
