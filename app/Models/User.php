<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'city',
        'phone',
        'date_of_birth',
        'role',
        'profile',
        'status',
        'gender',
        'storage_path'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->storage_path)) {
                $nameSlug = Str::slug($user->name);
                $emailPart = Str::before($user->email, '@');
                $user->storage_path = "user_{$nameSlug}_{$emailPart}_" . time();
            }
        });
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
// Add to existing User model
public function officerAssignments()
{
    return $this->hasOne(OfficerAssignment::class);
}

public function canAccessWard($wardNo)
{
    if ($this->role == 'admin') return true;
    return $this->officerAssignments && $this->officerAssignments->ward_no == $wardNo;
}

public function getAssignedApplications()
{
    if ($this->role == 'admin') {
        return Application::with(['user', 'property']);
    }

    $wardNo = $this->officerAssignments?->ward_no;

    return Application::whereHas('property', function($q) use ($wardNo) {
        $q->where('ward_no', $wardNo);
    })->whereHas('flows', function($q) {
        $q->where('role', $this->role)
          ->where('status', 'pending');
    });
}
}
