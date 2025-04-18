<?php

namespace App\Helpers;

class NotificationHelper
{
    public static function formatShortNotification($name, $food, $queue)
    {
        return "Halo $name! Kamu berhasil klaim makanan *$food*. Nomor antrian kamu: $queue.";
    }
}