<?php

namespace Modules\ProductManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductStore extends Model
{
    use HasFactory;
    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'product_store';
    

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'store_id',
        'stock',
        'created_by',
        'updated_by',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'stock' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
