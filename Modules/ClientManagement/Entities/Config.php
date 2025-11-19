<?php

namespace Modules\ClientManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Config extends Model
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

    public function wallets()
    {
        return $this->belongsToMany(Wallet::class, 'config_wallet')
                    ->withPivot('is_active');
    }
}
