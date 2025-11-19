<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalletMovement extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'movement_date',
        'wallet_id',
        'description',
        'amount',
        'type',
        'balance_after',
        'payment_method',
    ];

    protected $casts = [
        'movement_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
