<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    protected $fillable = [
        'application_id',
        'document_type',
        'file_path'
    ];

    // Relationship
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
     // Accessor to get full URL
    public function getFileUrlAttribute()
    {
        return asset($this->file_path);
    }
}
