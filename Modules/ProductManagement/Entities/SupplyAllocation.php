<?php

namespace Modules\ProductManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\SupplyDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupplyAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'supply_detail_id',
        'store_id',
        'quantity_stored',
        'quantity_after',
        'ugs'
    ];

    protected $casts = [
        'quantity_stored' => 'decimal:2',
        'quantity_after' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function supply_detail()
    {
        return $this->belongsTo(SupplyDetail::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
}
