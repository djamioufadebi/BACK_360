<?php

namespace Modules\InvoiceManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\OrderManagement\Entities\Order;
use Modules\MailManagement\Entities\Contact;
use Modules\ClientManagement\Entities\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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



    public function client() 
    {
        return $this->belongsTo(Contact::class, 'client_id');
    }




    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
