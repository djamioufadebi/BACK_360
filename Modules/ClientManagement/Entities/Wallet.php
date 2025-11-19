<?php

namespace Modules\ClientManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Entities\Config;
use Modules\ClientManagement\Entities\WalletMovement;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'client_id',
        'num_account',
        'balance',
        'status',
    ];

    protected $casts = [
        'balance' => 'double',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }


    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function configs()
    {
        return $this->belongsToMany(Config::class, 'config_wallet')
            ->withPivot('is_active');
    }

    public function wallet_movements()
    {
        return $this->hasMany(WalletMovement::class);
    }
}
