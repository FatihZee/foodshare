<?php

namespace App\Http\Controllers;

use App\Models\KategoriDonasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KategoriDonasiController extends Controller
{
    //menaruh function yang diperlukan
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
    try {
        $kategori = KategoriDonasi::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'kategori berhasil dihapus.');
    } catch (QueryException $e) {
        // Cek jika error-nya karena constraint (kode 1451 = foreign key constraint)
        if ($e->errorInfo[1] == 1451) {
            return back()->withErrors(['error' => 'Donasi tidak dapat dihapus karena masih memiliki relasi dengan data lain.']);
        }

        // Jika error lain, lempar lagi
        throw $e;
    }
}

}
