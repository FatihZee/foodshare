<?php

namespace App\Http\Controllers;

//use App\Http\Controller\Controller;
use App\Models\Article;
use Illuminate\Http\Request;


class ArticleController extends Controller
{
    //
    public function index()
    {
        $articles = Article::latest()->get();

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
            'image' => 'required' 
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('image', 'public');
        }

        $validateData['image'] = $imagePath;
        $validateData['user_id'] = 1;

        Article::create($validateData);
        return redirect()->route('article.index')->with('success', 'article berhasil ditambahkan');

    }

    public function show(Article $article)
    {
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
}
