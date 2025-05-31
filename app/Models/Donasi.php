<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriDonasi;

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
    
    public function category()
    {
        return $this->belongsTo(KategoriDonasi::class, 'category_id');
    }
}