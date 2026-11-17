<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubFund extends Model
{
    use HasFactory;

    protected $table = 'club_funds';

    protected $fillable = [
        'club_id',
        'transaction_type',
        'amount',
        'description',
        'receipt_image_url',
        'created_by',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}