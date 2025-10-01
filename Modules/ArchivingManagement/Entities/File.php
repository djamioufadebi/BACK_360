<?php

namespace Modules\ArchivingManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class File extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['department_id', 'folder_id', 'uploaded_by', 'original_name', 'storage_path', 'size_bytes', 'mime_type', 'is_archived', 'archived_at'];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
    
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }


    public function getRouteKeyName(): string
    {
        return 'uuid'; 
    }
}
