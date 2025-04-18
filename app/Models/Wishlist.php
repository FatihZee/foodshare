<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
    ];

    public function category()
    {
        return $this->belongsTo(KategoriDonasi::class);
    }
}
