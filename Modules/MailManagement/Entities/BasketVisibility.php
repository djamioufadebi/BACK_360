<?php

namespace Modules\MailManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\MailManagement\Entities\Basket;

class BasketVisibility extends Model
{
    use HasFactory;

    protected $fillable = ['basket_id', 'visible_id', 'visible_type', 'permission'];

    public function basket()
    {
        return $this->belongsTo(Basket::class);
    }

    public function visible()
    {
        return $this->morphTo();
    } // User / Department / Group / Role


}
