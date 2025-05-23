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
            'video_url' => 'nullable|url',
            'image' => 'nullable',
        ]);
        
        if ($request->hasFile('image')) {
            $validateData['image'] = $request->file('image')->store('articles', 'public');
        }

        $validateData['is_verified'] = false;
        
        if(Auth::id() == null) {
            $validateData['user_id'] = null;
        } else {
            $validateData['user_id'] = Auth::id();
        }

        Article::create($validateData);

        return redirect()->route('article.index')->with('success', 'Artikel berhasil dikirim untuk diverifikasi.');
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

    public function update(request $request, Article $article)
    {
        $validateData = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string'
        ]);

        $article->update($validateData);

        return redirect()->route('article.index')->with('success', 'Article Berhasil Diperbarui.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('article.index')->with('Success', 'Article Berhasil Dihapus');
    }

    public function verificationPage()
    {
        $articles = Article::all();

        return view('article.verification', compact('articles'));
    }

    public function verify($id)
    {
        $article = Article::findorFail($id);
        $article->is_verified = true;
        $article->save();


        return redirect()->back()->with('success', 'artikel berhasil diverifikasi.');
    }

}
