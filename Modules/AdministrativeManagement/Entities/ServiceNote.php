<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceNote extends Model
{

    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'content',
        'status',
        'audience_type',
        'published_at',
        'expiration_date',
        'created_by',
        'updated_by',
        'status'
    ];

    public function recipients()
    {
        return $this->belongsToMany(Employee::class, 'services_note_recipients', 'note_id', 'employee_id')
                    ->withPivot('seen_at');
    }

}
