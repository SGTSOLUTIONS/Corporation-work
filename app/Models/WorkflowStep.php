<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    use HasFactory;

    protected $fillable = ['application_type', 'step_order', 'role'];

    public static function boot()
    {
        parent::boot();

        static::created(function ($step) {
            // Auto-create workflow for existing applications? (optional)
        });
    }
}
