<?php

namespace App\Http\Controllers;

use App\Models\DonationCategory;
use App\Http\Controllers\Controller;

class WishlistController extends Controller
{
    
public function create()
{
    $categories = DonationCategory::all();
    return view('wishlist.create', compact('categories'));
}
}