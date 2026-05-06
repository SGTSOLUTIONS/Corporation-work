<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertiesMaster extends Model
{
    protected $table = 'properties_master';

    protected $fillable = [
        'assessment',
        'zone',
        'ward_no',
        'old_assessment',
        'road_name',
        'owner_name',
        'old_door_no',
        'new_door_no',
        'phone_number',
        'plot_area',
        'half_year_tax',
        'balance',
        'corporation'
    ];

    // Add indexes for better performance
    protected $casts = [
        'plot_area' => 'decimal:2',
        'half_year_tax' => 'decimal:2',
        'balance' => 'decimal:2',
    ];
}
