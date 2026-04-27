<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'step_order', 'role', 'officer_id',
        'status', 'remarks', 'action_date', 'deadline_date'
    ];

    protected $casts = [
        'action_date' => 'datetime',
        'deadline_date' => 'date'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}
