<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Claim extends Model
{
    protected $fillable = [
        'user_id',
        'donation_id',
        'queue_number',
        'status',
        'claim_time',
    ];

    protected $casts = [
        'claim_time' => 'datetime',
    ];

    public function getClaimTimeAttribute($value)
    {
        return Carbon::parse($value)->timezone('Asia/Jakarta');
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // public function donation()
    // {
    //     return $this->belongsTo(Donation::class);
    // }
}