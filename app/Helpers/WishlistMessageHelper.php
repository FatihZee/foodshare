<?php

namespace App\Helpers;

use App\Models\Donasi;
use App\Models\User;

class WishlistMessageHelper
{
    public static function generateWishlistMessage(User $user, Donasi $donasi): string
    {
        return "Hai {$user->name}, ada donasi baru untuk kategori yang kamu minati: *{$donasi->food_name}*. Segera cek!\n\n"
            . "🆘 *Ketik 'Halo' jika ingin mendapatkan bantuan lebih lanjut.*";
    }
}