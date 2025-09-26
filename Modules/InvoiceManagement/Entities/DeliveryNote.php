<?php

namespace Modules\InvoiceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ClientManagement\Entities\Client;
use Modules\OrderManagement\Entities\Order;

class DeliveryNote extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        
        'client_id',
        'num_delivery_note',
        'delivery_note_date',
        'year',
        'number',
        'data',
        'comment',
        'country',
        'transporter',
        'receiver',
        'created_by',
        'updated_by',
        'is_invoiced'
    ];

    protected $casts = [
        'data' => 'array',
        'delivery_note_date' => 'datetime',
        'is_invoiced' => 'boolean'
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }


    // public function order()
    // {
    //     return $this->belongsTo(Order::class);
    // }


    public function client()
    {
        return $this->belongsTo(Client::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
