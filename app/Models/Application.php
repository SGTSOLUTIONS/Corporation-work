<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_no',
        'user_id',
        'property_id',
        'type',

        'current_owner_name',
        'new_owner_name',

        // ✅ NEW (usage change)
        'current_usage',
        'new_usage',
        'usage_reason',

        'mobile',
        'status',
        'current_step',
        'submitted_at',
        'expected_completion_date',
        'approved_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'expected_completion_date' => 'date'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(PropertiesMaster::class, 'property_id');
    }

    public function documents()
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function flows()
    {
        return $this->hasMany(ApplicationFlow::class)->orderBy('step_order');
    }

    public function currentFlow()
    {
        return $this->hasOne(ApplicationFlow::class)->where('step_order', $this->current_step);
    }
    public function applicationStatuses()
    {
        return $this->hasMany(ApplicationStatus::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the latest status
     */
    public function getLatestStatusAttribute()
    {
        return $this->applicationStatuses->first();
    }

    /**
     * Get status history with user details
     */
    public function getStatusHistoryAttribute()
    {
        return $this->applicationStatuses()->with('user')->get();
    }
    // Helper Methods
    public function isDelayed()
    {
        $currentFlow = $this->currentFlow;
        if ($currentFlow && $currentFlow->status == 'pending') {
            return now() > $currentFlow->deadline_date;
        }
        return false;
    }

    public function approve($officerId, $remarks = null)
    {
        $currentFlow = $this->currentFlow;
        $currentFlow->update([
            'status' => 'approved',
            'officer_id' => $officerId,
            'remarks' => $remarks,
            'action_date' => now()
        ]);

        if ($this->current_step == $this->flows->count()) {
            // Final approval
            $this->update([
                'status' => 'approved',
                'approved_at' => now()
            ]);

            // Update property owner
            $this->property->update(['owner_name' => $this->new_owner_name]);
        } else {
            // Move to next step
            $this->increment('current_step');
            $this->update(['status' => 'under_review']);
        }
    }

    public function reject($officerId, $remarks)
    {
        $currentFlow = $this->currentFlow;
        $currentFlow->update([
            'status' => 'rejected',
            'officer_id' => $officerId,
            'remarks' => $remarks,
            'action_date' => now()
        ]);

        $this->update(['status' => 'rejected']);
    }
  public function citizen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
