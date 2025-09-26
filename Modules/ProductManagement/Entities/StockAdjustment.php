<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockAdjustment extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'reference',
        'adjustment_date',
        'reason',
        'observations',
        'store_id',
        'data',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'adjustment_date' => 'date',
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid'; 
    }

    public function store()
    {
        $this->belongsTo(Store::class);
    }

}
