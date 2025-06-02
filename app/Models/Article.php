<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Article extends Model
{
    use HasFactory;

    protected $table = "articles";

    protected $fillable = [
        'user_id',
        "title",
        "content",
        "image",
        "is_verified"
    ];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
