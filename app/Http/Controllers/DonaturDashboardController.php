<?php

namespace App\Http\Controllers;

use App\Models\AppRating;
use App\Models\Article;
use App\Models\Claim;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DonaturDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $donorId = $user->id;
        $dataDonasi = Donasi::count();

        $dataDonasi = Donasi::select('status', DB::raw('COUNT(*) as total'))
            ->where('donor_id', $donorId)
            ->groupBy('status')
            ->get();

        $dataKategori = KategoriDonasi::count();
        $dataArtikel = Article::count();



        // Ambil semua claim lewat relasi user -> data_donasi -> claims
        $countClaims = Claim::whereIn('donation_id', function ($query) use ($donorId) {
            $query->select('id')
                ->from('donations')
                ->where('donor_id', $donorId);
        })->count();

        return view('donatur.dashboard', compact('dataDonasi', 'dataKategori', 'dataArtikel', 'countClaims'));
    }
}
