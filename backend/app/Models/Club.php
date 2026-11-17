<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $table = 'clubs';

    protected $fillable = [
        'club_name',
        'description',
        'logo_url',
        'established_date',
        'status',
    ];

    public function members()
    {
        return $this->hasMany(ClubMember::class);
    }

    public function funds()
    {
        return $this->hasMany(ClubFund::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}