<?php

namespace Modules\ProductManagement\Entities;

use Illuminate\Database\Eloquent\Relations\Pivot;

class StockExitRequestItem extends Pivot
{
    protected $table = 'stock_exit_request_items';

    protected $fillable = [
        'product_id',
        'requested_quantity',
        'delivered_quantity',
        'comment',
        'batch_number',
        'expiry_date',
    ];

    protected $casts = [
        'expiry_date' => 'datetime'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function request()
    {
        return $this->belongsTo(StockExitRequest::class, 'stock_exit_request_id');
    }
}