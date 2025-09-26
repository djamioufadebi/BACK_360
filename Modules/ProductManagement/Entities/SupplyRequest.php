<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\HRManagement\Entities\Employee;

class SupplyRequest extends Model
{
    use HasFactory, HasUuid, TrackUser;
    protected $fillable = [
        'reference',
        'supply_request_date',
        'subject',
        'description',
        'expressed_by',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'expressed_by');
    }

}
