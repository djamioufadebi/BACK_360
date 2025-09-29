<?php

namespace Modules\ClientManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Client extends Model
{
    use HasFactory, HasUuid, TrackUser;

    public $table = 'contacts';

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'last_name',
        'first_name',
        'email',
        'address',
        'type_client',
        'ifu',
        'rccm',
        'country',
        'phone1',
        'phone2',
        'social_reason',
        'logo',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
    
   
}
