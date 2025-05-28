<?php

namespace App\Http\Controllers;

use App\Models\KategoriDonasi;
use Illuminate\Http\Request;

class KategoriDonasiController extends Controller
{
    // Menampilkan daftar kategori donasi
    public function indexdonasi()
    {
        $kategoriDonasi = KategoriDonasi::all();
        return view('kategori.indexdonasi', compact('kategoriDonasi'));
    }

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
        
        return redirect()->route('kategori.index')->with('success', 'Kategori Donasi berhasil ditambah!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $kategori = KategoriDonasi::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    // Memperbarui data kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $kategori = KategoriDonasi::findOrFail($id);
        $kategori->name = $request->name;
        $kategori->save();

        return redirect()->route('kategori.index')->with('success', 'Kategori Donasi berhasil diperbarui!');
    }

    // Menghapus data kategori
    public function destroy($id)
    {
        $kategori = KategoriDonasi::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori Donasi berhasil dihapus!');
    }
}
