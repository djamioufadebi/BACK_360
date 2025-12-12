<?php

namespace Modules\ProductManagement\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Entities\Inventory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id', 'product_id', 'system_quantity',
        'physical_quantity', 'difference', 'comment', 'is_adjusted'
    ];

    protected $casts = [
        'is_adjusted' => 'boolean',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }


    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    
}
