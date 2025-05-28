<?php

namespace App\Http\Controllers;

use App\Models\AppRating;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\Article;
use Illuminate\Http\Request;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    public function index() {
        // Mengambil semua data donasi
        $donasi = Donasi::all();
        $kategori = KategoriDonasi::all();
     
        $articles = Article::take(3)->get();

        // Mengambil data statisik
        $JumlahDonasi = DB::table('donations')
                        ->select('donor_name')
                        ->distinct()
                        ->count();
        $Makanan = DB::table('donations')
                        ->select('food_name')
                        ->distinct()
                        ->count();
        $kategorii = DB::table('categories')
                        ->select('name')
                        ->count();
        $claim = DB::table('claims')
                        ->select('status')
                        ->count();
        
        $ratings = AppRating::all();


        // dd($donasi);
        // dd($kategori->toArray());

        // Mengembalikan view donasi.index dengan membawa data donasi
        return view('landingpage.index', compact('donasi', 'kategori',  'JumlahDonasi', 'Makanan', 'kategorii','claim', 'articles', 'ratings'));
        
    }
}
