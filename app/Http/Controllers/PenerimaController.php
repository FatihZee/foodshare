<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\KategoriDonasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenerimaController extends Controller
{
    public function index() {
        // Mengambil semua data donasi
        // $donasi = Donasi::all();
        // $kategori = KategoriDonasi::all();


        // // dd($donasi);
        // // dd($kategori->toArray());

        // // Mengembalikan view donasi.index dengan membawa data donasi
        // return view('user.index', compact('donasi', 'kategori'));

        $donations = Donasi::with('category')->where('status', 'available')->get();
        $categories = KategoriDonasi::all();

        $claimedDonationIds = [];
        if (Auth::check()) {
            $claimedDonationIds = \App\Models\Claim::where('user_id', Auth::id())
                ->pluck('donation_id')
                ->map(fn($id) => (int) $id)
                ->toArray();
        }

        return view('claims.create', compact('donations', 'categories', 'claimedDonationIds'));
    }
}