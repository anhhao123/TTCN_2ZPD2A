<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityPoint extends Model
{
    use HasFactory;

    protected $table = 'activity_points';

    protected $fillable = [
        'user_id',
        'event_id',
        'points_earned',
        'semester',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}