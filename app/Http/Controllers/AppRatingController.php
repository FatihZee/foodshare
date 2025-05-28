<?php
namespace App\Http\Controllers;

use App\Models\AppRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppRatingController extends Controller
{
    public function index()
    {
        // $ratings = AppRating::with('user')->latest()->get();
    
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                // Admin can see all ratings
                $ratings = AppRating::all();
            } else {
                // Non-admin users see their own ratings
                $user_id = $user->id;
                $ratings = AppRating::where('user_id', $user_id)->get();
            }
        } 

        // $user_id = Auth::where('id', $ratings->user_id)->get();
        return view('app_rating.index', compact('ratings'));
    }

    public function create()
    {
        return view('app_rating.create');
    }

    public function store(Request $request)
    {
        // dd('Store method is not implemented yet.');
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:255',
        ]);

        $user_id = Auth::check() ? Auth::id() : null;

        AppRating::create([
            'user_id' => $user_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        if ($user_id) {
            return redirect()->route('app_rating.index')->with('success', 'Terima kasih atas rating Anda!');
        } else {
            return redirect()->route('landingpage.index');
        }

    }

    public function destroy($id)
    {
        $rating = AppRating::where('user_id', Auth::id())->findOrFail($id);
        $rating->delete();
        return redirect()->route('app_rating.index')->with('success', 'Rating berhasil dihapus.');
    }
}