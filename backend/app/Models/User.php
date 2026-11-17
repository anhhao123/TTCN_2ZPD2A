<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function clubMembers()
    {
        return $this->hasMany(ClubMember::class);
    }

    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activityPoints()
    {
        return $this->hasMany(ActivityPoint::class);
    }

    public function createdFunds()
    {
        return $this->hasMany(ClubFund::class, 'created_by');
    }

    public function approvedEvents()
    {
        return $this->hasMany(Event::class, 'approved_by');
    }
}