<?php

namespace App\Http\Controllers;

use App\Models\KategoriDonasi;
use Illuminate\Http\Request;

class KategoriDonasiController extends Controller
{
    // Menampilkan form untuk membuat kategori
    public function create()
    {
        return view('kategori.create');
    }

    // Menyimpan kategori donasi ke dalam database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        KategoriDonasi::create([
            'name' => $request->name,
        ]);
        
        return redirect()->route('kategori.index')->with('success', 'Kategori Donasi berhasil dibuat!');
    }

    // Menampilkan daftar kategori donasi
    public function indexdonasi()
    {
        // Mengambil semua data kategori donasi
        $kategoriDonasi = KategoriDonasi::all();
        
        // Mengembalikan view kategori.index dengan membawa data kategoriDonasi
        return view('kategori.indexdonasi', compact('kategoriDonasi'));

    }
}
