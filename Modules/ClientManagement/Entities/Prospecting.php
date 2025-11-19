<?php

namespace Modules\ClientManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prospecting extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'prospect_date',
        'client_type',
        'company_name',
        'company_ifu',
        'company_phone',
        'company_email',
        'company_address',
        'activity_sector',
        'representative_last_name',
        'representative_first_name',
        'representative_phone',
        'discussed_topics',
        'conclusion',
        'follow_up',
        'follow_up_date',
        'created_by',
        'updated_by',
    ];
    
    protected $casts = [
        'prospect_date' => 'datetime',
        'follow_up_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

   
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
}
