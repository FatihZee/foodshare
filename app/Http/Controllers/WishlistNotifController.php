<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Donasi;
use Illuminate\Support\Facades\Log;
use App\Helpers\FonnteHelper;

class WishlistNotifController extends Controller
{
    public static function kirim(Donasi $donasi)
    {
        $categoryId = $donasi->category_id;

        Log::info("WishlistNotif: Mulai cek wishlist untuk kategori ID $categoryId");

        $wishlists = Wishlist::with('user')->where('category_id', $categoryId)->get();

        if ($wishlists->isEmpty()) {
            Log::info("WishlistNotif: Tidak ada user dengan wishlist kategori ini.");
            return;
        }

        foreach ($wishlists as $wishlist) {
            $user = $wishlist->user;

            if (!$user) {
                Log::warning("WishlistNotif: Wishlist ID {$wishlist->id} tidak punya user.");
                continue;
            }

            if (!$user->phone) {
                Log::warning("WishlistNotif: User ID {$user->id} tidak punya nomor WA.");
                continue;
            }

            $phone = preg_replace('/^0/', '62', $user->phone);
            $message = "Hai {$user->name}, ada donasi baru untuk kategori yang kamu minati: *{$donasi->food_name}*. Segera cek!";

            Log::info("WishlistNotif: Kirim WA ke {$user->name} ({$phone})");

            FonnteHelper::sendMessage($phone, $message);
        }
    }
}