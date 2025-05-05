<?php

namespace App\Console\Commands;

use App\Models\Donasi;
use App\Models\User;
use App\Helpers\FonnteHelper;
use App\Helpers\MessageFormatterHelper;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateDonationStatus extends Command
{
    protected $signature = 'donasi:update-status';
    protected $description = 'Update status donasi menjadi completed jika sudah melewati waktu expired dan kirim notifikasi ke semua anggota dengan role sr';

    public function handle()
    {
        Carbon::setLocale('id');
        $now = Carbon::now('Asia/Jakarta');

        $this->info("Current time: " . $now);

        $expiredDonasi = Donasi::where('expiration', '<=', $now)
                            ->where('status', 'available')
                            ->get();

        $this->info("Found " . $expiredDonasi->count() . " expired donations");

        if ($expiredDonasi->isEmpty()) {
            $this->info("No expired donations to update.");
            return;
        }

        foreach ($expiredDonasi as $donasi) {
            $donasi->status = 'completed';
            $donasi->save();
            $this->info("Updated Donasi #{$donasi->id} to completed");

            if ($donasi->quantity > 0) {
                $message = MessageFormatterHelper::formatDonasiCompletedMessage($donasi);
                $srUsers = User::where('role', 'sr')->get();

                foreach ($srUsers as $user) {
                    if (!empty($user->phone)) {
                        FonnteHelper::sendMessage($user->phone, $message);
                        $this->info("Notifikasi dikirim ke {$user->phone}");
                    } else {
                        $this->warn("User ID {$user->id} tidak memiliki nomor telepon.");
                    }
                }
            }
        }

        $this->info("Selesai memperbarui status dan mengirim notifikasi.");
    }
}