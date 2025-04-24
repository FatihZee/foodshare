<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriDonasi; // Ensure the Category model exists in this namespace

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(KategoriDonasi::class, 'category_id');
    }
}
