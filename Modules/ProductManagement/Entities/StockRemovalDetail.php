<?php

namespace Modules\ProductManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Entities\StockRemoval;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockRemovalDetail extends Model
{
     use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'stock_removal_id',
        'product_id',
        'quantity',
        'unit_price',
        'sub_total',
        'ugs',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function stock_removal()
    {
        return $this->belongsTo(StockRemoval::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
