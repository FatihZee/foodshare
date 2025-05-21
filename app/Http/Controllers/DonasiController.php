<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\KategoriDonasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WishlistNotifController;

date_default_timezone_set("Asia/Jakarta");

class DonasiController extends Controller
{
    public function index() {
        // Mengambil semua data donasi
        $donasi = Donasi::all();
        $kategori = KategoriDonasi::all();

        // Mengembalikan view donasi.index dengan membawa data donasi
        return view('donasi.datadonasi', compact('donasi', 'kategori'));
    }

    public function getCreateForm() {

        $kategori_makanan = KategoriDonasi::all();

        // Mengembalikan view donasi.create
        return view('donasi.createdonasi', compact('kategori_makanan'));
    }

    public function store(Request $request) {
        // Validasi data yang diterima dari form
        
        $validatedData = $request->validate([
            'donor_name' => 'required',
            'food_name' => 'required',
            'quantity' => 'required|integer',
            'location' => 'required',
            'maps' => 'required',
            'category_id' => 'required|integer',
        ]);

        $add30Minutes = strtotime("+30 minutes");

        $validatedData['expiration'] = date("Y-m-d H:i:s", $add30Minutes);
        $validatedData['donor_id'] = Auth::user()->id;
        $validatedData['status'] = 'available';

        // Menyimpan data donasi ke dalam database
        $donasi = Donasi::create($validatedData);
        
        WishlistNotifController::kirim($donasi);

        // // Redirect ke halaman donasi.index setelah menyimpan data
        return redirect()->route('donasi.index')->with('success', 'Donasi berhasil ditambahkan.');
    }

    public function delete($id) {
        // Mengambil data donasi berdasarkan ID
        $donasi = Donasi::findOrFail($id);

        // Menghapus data donasi
        $donasi->delete();

        // Redirect ke halaman donasi.index setelah menghapus data
        return redirect()->route('donasi.index')->with('success', 'Donasi berhasil dihapus.');
    }

    public function detail(Donasi $donasi) {
        // Mengambil data donasi berdasarkan ID
        $kategori = KategoriDonasi::all();
        // Mengembalikan view donasi.detail dengan membawa data donasi
        return view('donasi.detaildonasi', compact('donasi', 'kategori'));
    }

    public function edit(Donasi $donasi) {

        $kategori = KategoriDonasi::all();
        
        return view('donasi.edit', compact('donasi', 'kategori'));
    }

    public function update (Request $request, Donasi $donasi) {
        $validatedData = $request->validate([
            'donor_name' => 'required',
            'food_name' => 'required',
            'quantity' => 'required|integer',
            'location' => 'required',
            'maps' => 'required',
            'category_id' => 'required|integer',
        ]);

        // dd($validatedData);

        $donasi->update($validatedData);
        $kategori = KategoriDonasi::all();

        return redirect()->route('donasi.detail', compact('donasi', 'kategori'))->with('UpdateDonasi', 'Data updated successfully.');
    }
}