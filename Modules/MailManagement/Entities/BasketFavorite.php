<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use Modules\MailManagement\Entities\Basket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BasketFavorite extends Model
{
    use HasFactory;

    protected $fillable = ['basket_id', 'user_id', 'order_index'];

    public function basket()
    {
        return $this->belongsTo(Basket::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
