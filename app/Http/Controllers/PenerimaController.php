<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\KategoriDonasi;
use Illuminate\Http\Request;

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

        $donations = Donasi::all();
        $categories = KategoriDonasi::all();
        return view('claims.create', compact('donations', 'categories'));

    }

}
