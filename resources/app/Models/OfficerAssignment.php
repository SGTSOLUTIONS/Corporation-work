<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficerAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'zone', 'ward_no'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Check if officer can access a property
    public function canAccessProperty($wardNo)
    {
        return $this->ward_no == $wardNo;
    }
}
