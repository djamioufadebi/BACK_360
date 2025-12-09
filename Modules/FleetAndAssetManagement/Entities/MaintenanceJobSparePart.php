<?php

namespace Modules\FleetAndAssetManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;

class MaintenanceJobSparePart extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'maintenance_job_id',
        'spare_part_id',
        'description',
        'quantity',
        'unit_price',
        'total_price',
        'is_active',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    public function getRouteKeyName()
    { 
        return 'uuid'; 
    }

    //$data['total_price'] = $data['quantity'] * $data['unit_price'];
    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->unit_price;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function maintenance_job()
    {
        return $this->belongsTo(MaintenanceJob::class, 'maintenance_job_id');
    }

    public function spare_part()
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }
}
