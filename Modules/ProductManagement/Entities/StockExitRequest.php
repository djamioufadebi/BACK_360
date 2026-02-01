<?php

namespace Modules\ProductManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Store;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ProductManagement\Entities\StockExitRequestItem;

class StockExitRequest extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'beneficiary_id', 
        'stock_exit_request_id',
        'observations',
        'reason', 
        'project_code', 
        'decision', 
        'beneficiary_name', 
        'approved_at', 
        'reference',
        'destination', 
        'approved_by', 
        'rejected_by', 
        'rejected_at',  
        'status', 
        'rejection_reason', 
        'created_by', 
        'updated_by',
        'store_id', 
        'destination_site_id',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'rejected_at' => 'datetime',
        'approved_at' => 'datetime',
        'executed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function beneficiary()
    {
        return $this->belongsTo(Employee::class, 'beneficiary_id');
    }

    // beneficiary, approver, items, creator, editor
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    //store destination site
    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    //destination site
    public function destinationSite()
    {
        return $this->belongsTo(Site::class, 'destination_site_id');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
    
    public function parentRequest()
    {
        return $this->belongsTo(StockExitRequest::class, 'stock_exit_request_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockExitRequestItem::class, 'stock_exit_request_id');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
