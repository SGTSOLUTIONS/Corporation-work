<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\RoleEnum;

class ApplicationStatus extends Model
{
    protected $fillable = [
        'application_id',
        'user_id',
        'role',
        'status',
        'file_path',
        'remarks',
    ];

    /**
     * Cast role to enum
     */
    protected $casts = [
        'role' => RoleEnum::class,
    ];

    /**
     * Relationship: belongs to Application
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Relationship: belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Optional: Get role label (nice name)
     */
    public function getRoleLabelAttribute()
    {
        return $this->role?->label();
    }
}
