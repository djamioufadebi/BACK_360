<?php

namespace Modules\AdministrativeManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventRecipient extends Model
{
    use HasFactory;

    protected $table = 'event_recipients';
    protected $fillable = ['event_id', 'employee_id', 'seen_at'];
    public $timestamps = true;

    protected $casts = [
        'seen_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'uuid');
    }


}
