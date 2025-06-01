<?php

namespace App\Http\Controllers;

//use App\Http\Controller\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    //
    public function index()
    {
        $articles = Article::where('is_verified', true)->get();

        return view('article.index', compact('articles'));
    }

    public function create()
    {
        return view('article.create');
    }

    public function store (Request $request)
    {
    
        $validateData = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable',
        ]);
        
        if ($request->hasFile('image')) {
            $validateData['image'] = $request->file('image')->store('articles', 'public');
        }

        // Cek role user yang menambahkan
        if (auth()->user()->role === 'admin') {
            // Jika admin, langsung verified
            $validateData['is_verified'] = true;
        } else {
            // User biasa harus verifikasi dulu
            $validateData['is_verified'] = false;
        }
    
        $validateData['user_id'] = auth()->id();
    
        Article::create($validateData);

        // Redirect sesuai role
        if (Auth::user() && Auth::user()->role === 'admin') {
            return redirect()->route('article.verification')->with('success', 'Artikel berhasil dikirim.');
        } else {
            return redirect()->route('article.verification')->with('success', 'Artikel berhasil dikirim untuk diverifikasi.');
        }
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('article.show', compact('article'));
    }
    
    public function edit(Article $article)
    {
        return view('article.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $article->title = $request->title;
    $article->content = $request->content;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('articles', 'public');
        $article->image = $path;
    }

     if (Auth::user()->role !== 'admin') {
        $article->is_verified = false;
    }

    $article->save();

    // Cek role user
    if (Auth::user()->role === 'admin') {
        return redirect()->route('article.verification')->with('success', 'Artikel berhasil diperbarui.');
    } else {
        return redirect()->route('article.usermanage')->with('success', 'Artikel berhasil diperbarui, menunggu verifikasi kembali.');
    }
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('article.verification')->with('Success', 'Article Berhasil Dihapus');
    }

    public function verificationPage()
    {
        $articles = Article::orderBy('created_at', 'desc')->get();

        return view('article.verification', compact('articles'));
    }

    public function verify($id)
    {
        $article = Article::findorFail($id);
        $article->is_verified = true;
        $article->save();


        return redirect()->back()->with('success', 'artikel berhasil diverifikasi.');
    }

    public function userManage() {
    $user = Auth::user();
    $articles = \App\Models\Article::where('user_id', $user->id)
                                   ->where('is_verified', true)
                                   ->get();
    
    return view('article.usermanage', compact('articles'));
    }

}
