<?php

namespace Modules\ProductManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\InventoryLine;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    use HasUuid, HasUuid, TrackUser;

    protected $fillable = [
        'title', 
        'description', 
        'inventory_date', 
        'store_id',
        'status', 
        'created_by', 
        'validated_by',
        'started_at',
        'completed_at',
        'validated_at',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'inventory_date' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'validated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function lines()
    {
        return $this->hasMany(InventoryLine::class);
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

}
