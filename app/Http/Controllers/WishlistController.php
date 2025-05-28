<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KategoriDonasi;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('wishlist.list')->with('success', 'Kategori berhasil disimpan ke wishlist!');
    }

    public function list()
    {
        $wishlists = Wishlist::with('category')->where('user_id', Auth::id())->get();

        return view('wishlist.wishlist_list', compact('wishlists'));
    }

    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->findOrFail($id);
        $wishlist->delete();

    return redirect()->route('wishlist.list')->with('success', 'Wishlist berhasil dihapus!');
    }
}
