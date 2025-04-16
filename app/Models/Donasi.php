<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    protected $table = 'donations';

    protected $fillable = [
        'donor_id',
        'donor_name',
        'food_name',
        'quantity',
        'location',
        'maps',
        'expiration',
        'status',
        'category_id',
    ];
}
