<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KategoriDonasi;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $categories = KategoriDonasi::all();
        return view('wishlist.wishlist', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        Wishlist::create([
            'category_id' => $request->category_id,
            'user_id' => 1,
        ]);

        return redirect()->route('wishlist.index')->with('success', 'Kategori berhasil disimpan ke wishlist!');
    }

    public function list()
    {
        $wishlists = Wishlist::with('category')->get();

        return view('wishlist.wishlist_list', compact('wishlists'));
    }
}
