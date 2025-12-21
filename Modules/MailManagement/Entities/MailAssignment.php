<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\HRManagement\Entities\Department;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Group;

class MailAssignment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['mail_id', 'instructions', 'delay_hours', 'priority', 'parent_id', 'status', 'deadline', 'scheduled_reminder_ids', 'action'];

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

    public function getRemainingProcessingTimeAttribute(): array
    {
        if (!$this->deadline) {
            return [
                'seconds' => null,
                'human' => null,
                'is_overdue' => false,
            ];
        }

        $now = now();
        $deadline = Carbon::parse($this->deadline);

        $seconds = $now->diffInSeconds($deadline, false); 

        return [
            'seconds' => $seconds,
            'human' => $seconds !== null ? $this->humanize(abs($seconds)) : null,
            'is_overdue' => $seconds < 0,
            'deadline' => $deadline->toDateTimeString(),
        ];
    }

    private function humanize(int $seconds): string
    {
        $days = intdiv($seconds, 86400);
        $seconds %= 86400;
        $hours = intdiv($seconds, 3600);
        $seconds %= 3600;
        $mins = intdiv($seconds, 60);

        $parts = [];
        if ($days) {
            $parts[] = $days.' jour(s)';
        }
        if ($hours) {
            $parts[] = $hours.' h';
        }
        if ($mins) {
            $parts[] = $mins.' min';
        }
        if (! $days && ! $hours && ! $mins) {
            $parts[] = $seconds.' s';
        }

        return implode(' ', $parts);
    }
}
