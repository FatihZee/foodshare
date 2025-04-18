<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\KategoriDonasi;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index() {
        // Mengambil semua data donasi
        $donasi = Donasi::all();
        $kategori = KategoriDonasi::all();


        // dd($donasi);
        // dd($kategori->toArray());

        // Mengembalikan view donasi.index dengan membawa data donasi
        return view('landingpage.index', compact('donasi', 'kategori'));

    }
}
