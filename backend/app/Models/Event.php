<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'club_id',
        'event_name',
        'description',
        'location',
        'start_time',
        'end_time',
        'estimated_budget',
        'criteria_category',
        'points',
        'approval_status',
        'approved_by',
        'checkin_code',
        'checkin_expires_at',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function activityPoints()
    {
        return $this->hasMany(ActivityPoint::class);
    }
}