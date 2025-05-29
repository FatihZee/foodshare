<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\Article;
use App\Models\Claim; // tambahkan jika klaim disimpan di model Claim
use Illuminate\Support\Facades\Auth;

class SRDashboardController extends Controller
{
    public function index()
    {
        // Data chart: donasi tersedia
        $dataDonasi = Donasi::selectRaw('status, COUNT(*) as total')
            ->where('status', 'available')
            ->groupBy('status')
            ->get();

        // Statistik
        $countClaims = Donasi::where('status', 'claimed')->count();
        $dataKategori = KategoriDonasi::count();
        $dataArtikel = Article::count();

        // Semua makanan tersedia
        $donations = Donasi::where('status', 'available')->latest()->get();

        // Ambil ID donasi yang sudah diklaim oleh user saat ini (jika pakai auth SR)
        $claimedDonationIds = [];
        if (Auth::check()) {
            $claimedDonationIds = Claim::where('user_id', Auth::id())
                ->pluck('donation_id')
                ->toArray();
        }

        return view('sr.dashboard', compact(
            'dataDonasi',
            'countClaims',
            'dataKategori',
            'dataArtikel',
            'donations',
            'claimedDonationIds'
        ));
    }
}