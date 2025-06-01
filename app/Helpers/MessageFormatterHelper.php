<?php

namespace App\Helpers;

use App\Models\Donasi;

class MessageFormatterHelper
{
    public static function formatDonasiCompletedMessage(Donasi $donasi): string
    {
        return "Halo! Donasi berikut telah selesai otomatis karena melewati batas waktu:\n\n"
            . "*Nama Makanan:* {$donasi->food_name}\n"
            . "*Stok:* {$donasi->quantity}\n"
            . "*Lokasi:* {$donasi->location}\n"
            . "*Maps:* {$donasi->maps}\n"
            . "*Kategori ID:* {$donasi->category_id}\n"
            . "*Donatur:* {$donasi->donor_name}\n\n"
            . "Silakan segera ditindaklanjuti jika masih tersedia.\n\n"
            . "🆘 *Ketik 'Halo' jika ingin mendapatkan bantuan lebih lanjut.*";
    }
}