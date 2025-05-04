<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donasi;
use App\Models\User;
use App\Helpers\FonnteHelper;
use Carbon\Carbon;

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
        }

        // Ambil semua user dengan role 'sr'
        $srUsers = User::where('role', 'sr')->get();
        $message = "Ada donasi yang telah selesai otomatis karena melebihi waktu expired.";

        foreach ($srUsers as $user) {
            if (!empty($user->phone)) {
                $sent = FonnteHelper::sendMessage($user->phone, $message);
                $status = $sent ? 'Berhasil' : 'Gagal';
                $this->info("Notifikasi ke {$user->phone}: $status");
            } else {
                $this->warn("User ID {$user->id} tidak memiliki nomor telepon.");
            }
        }

        $this->info("Selesai memperbarui status dan mengirim notifikasi.");
    }
}