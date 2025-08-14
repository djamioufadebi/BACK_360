<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Discussion extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['uuid', 'title', 'created_by'];

    protected $casts = [
        'uuid' => 'string',
        'created_by' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employees_discussions', 'discussion_id', 'employee_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'discussion_id', 'uuid');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
